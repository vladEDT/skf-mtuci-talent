<?php

namespace App\Modules\Auth\Actions;

use Laravel\Sanctum\PersonalAccessToken;

class RevokeSession
{
    public function handle(string $refreshToken): void
    {
        $token = PersonalAccessToken::findToken($refreshToken);

        if ($token === null || ! $token->can(IssueTokenPair::REFRESH_ABILITY)) {
            return;
        }

        PersonalAccessToken::query()
            ->where('tokenable_type', $token->tokenable_type)
            ->where('tokenable_id', $token->tokenable_id)
            ->where('name', $token->name)
            ->delete();
    }
}
