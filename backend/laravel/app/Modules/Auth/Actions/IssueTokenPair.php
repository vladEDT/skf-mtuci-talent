<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Data\TokenPair;
use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IssueTokenPair
{
    public const string API_ABILITY = 'api';

    public const string REFRESH_ABILITY = 'refresh';

    private const int ACCESS_TTL_SECONDS = 900;

    private const int REFRESH_TTL_SECONDS = 2_592_000;

    public function handle(User $user, ?string $sessionName = null): TokenPair
    {
        return DB::transaction(function () use ($user, $sessionName): TokenPair {
            $user = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $sessionName ??= 'session:'.Str::uuid();

            return new TokenPair(
                accessToken: $user->createToken(
                    $sessionName,
                    [self::API_ABILITY],
                    now()->addSeconds(self::ACCESS_TTL_SECONDS),
                )->plainTextToken,
                refreshToken: $user->createToken(
                    $sessionName,
                    [self::REFRESH_ABILITY],
                    now()->addSeconds(self::REFRESH_TTL_SECONDS),
                )->plainTextToken,
                expiresIn: self::ACCESS_TTL_SECONDS,
                refreshExpiresIn: self::REFRESH_TTL_SECONDS,
            );
        });
    }
}
