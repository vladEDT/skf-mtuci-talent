<?php

use App\Modules\Auth\Actions\IssueTokenPair;
use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\Auth;

it('rotates tokens with ten seconds of grace and revokes just the replayed session', function () {
    $user = User::create(['email' => 'test@example.test']);
    $pair = app(IssueTokenPair::class)->handle($user);
    $other = app(IssueTokenPair::class)->handle($user);
    $me = function ($token) {
        Auth::forgetGuards();

        return $this->getJson('/api/v1/auth/me', ['Authorization' => 'Bearer '.$token]);
    };
    $me($pair->accessToken)->assertOk();
    $me($pair->refreshToken)->assertForbidden();
    $rotate = fn ($token) => $this->postJson('/api/v1/auth/refresh', ['refresh_token' => $token]);
    $rotate($pair->accessToken)->assertUnauthorized();
    $next = $rotate($pair->refreshToken)->assertOk()->json('data');
    $me($pair->accessToken)->assertUnauthorized();
    $rotate($pair->refreshToken)->assertOk();
    $me($next['access_token'])->assertOk();
    $this->travel(11)->seconds();
    $rotate($pair->refreshToken)->assertUnauthorized();
    $me($next['access_token'])->assertUnauthorized();
    $me($other->accessToken)->assertOk();
    $this->travel(16)->minutes();
    $me($other->accessToken)->assertUnauthorized();
    $last = $rotate($other->refreshToken)->assertOk()->json('data');
    $this->postJson('/api/v1/auth/logout', ['refresh_token' => $last['refresh_token']])->assertNoContent();
    $me($last['access_token'])->assertUnauthorized();
});
