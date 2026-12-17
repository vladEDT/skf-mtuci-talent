<?php

namespace App\Modules\Auth\Data;

readonly class TokenPair
{
    public function __construct(
        public string $accessToken,
        public string $refreshToken,
        public int $expiresIn,
        public int $refreshExpiresIn,
    ) {}
}
