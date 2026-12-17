<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Data\TokenPair;
use App\Modules\Auth\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class RefreshTokenPair
{
    private const int GRACE_SECONDS = 10;

    public function __construct(private readonly IssueTokenPair $issueTokenPair) {}

    public function handle(string $refreshToken): TokenPair
    {
        $tokens = DB::transaction(function () use ($refreshToken): ?TokenPair {
            $found = PersonalAccessToken::findToken($refreshToken);
            $owner = $found?->tokenable;
            $user = $owner instanceof User ? User::query()->whereKey($owner->id)->lockForUpdate()->first() : null;
            $token = $found === null
                ? null
                : PersonalAccessToken::query()->whereKey($found->getKey())->lockForUpdate()->first();

            if ($token === null || ! $user instanceof User || ! $token->can(IssueTokenPair::REFRESH_ABILITY)) {
                return null;
            }

            $sessionTokens = $user->tokens()->where('name', $token->name);
            $expiresAt = $token->expires_at;

            if ($expiresAt === null || $expiresAt->isPast()) {
                $sessionTokens->delete();

                return null;
            }

            if ($expiresAt->isAfter(now()->addSeconds(self::GRACE_SECONDS))) {
                $sessionTokens->whereKeyNot($token->getKey())->delete();
                $token->forceFill(['expires_at' => now()->addSeconds(self::GRACE_SECONDS)])->save();
            }

            return $this->issueTokenPair->handle($user, $token->name);
        });

        if ($tokens === null) {
            throw new AuthenticationException;
        }

        return $tokens;
    }
}
