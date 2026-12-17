<?php

namespace App\Modules\Auth\Http\Resources;

use App\Modules\Auth\Data\TokenPair;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin TokenPair
 */
class TokenPairResource extends JsonResource
{
    public const array EXAMPLE = [
        'access_token' => '1|Vb8cK1mZ0xYtR7sN4pLwE9uHgD6aJ2iOeTyUFq3v',
        'refresh_token' => '2|Fq3vVb8cK1mZ0xYtR7sN4pLwE9uHgD6aJ2iOeTyU',
        'token_type' => 'Bearer',
        'expires_in' => 900,
        'refresh_expires_in' => 2592000,
    ];

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'access_token' => $this->accessToken,
            'refresh_token' => $this->refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => $this->expiresIn,
            'refresh_expires_in' => $this->refreshExpiresIn,
        ];
    }
}
