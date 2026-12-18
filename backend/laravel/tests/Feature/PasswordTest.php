<?php

use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    config(['mail.default' => 'array']);
    $this->email = 'test-password@mtuci.test';
});
function passwordCodeForTest(string $email): string
{
    test()->postJson('/api/v1/auth/password/code', compact('email'))->assertNoContent();
    $text = Mail::mailer()->getSymfonyTransport()->messages()->last()->getOriginalMessage()->getTextBody();
    preg_match('/[0-9]{6}/', $text, $matches);

    return $matches[0];
}
it('sets a first password only with a dedicated code and keeps OTP login', function () {
    $url = '/api/v1/auth/';
    $email = $this->email;
    $password = 'Test-password-123';
    $payload = compact('email', 'password') + ['password_confirmation' => $password];
    $this->postJson($url.'password', $payload)->assertUnprocessable();
    $code = passwordCodeForTest($email);
    $this->postJson($url.'verify', compact('email', 'code'))->assertUnprocessable();
    $this->postJson($url.'password/reset', ['password_confirmation' => 'invalid', 'code' => $code] + $payload)->assertUnprocessable();
    $this->postJson($url.'password/reset', ['role' => 'staff', 'code' => $code] + $payload)->assertUnprocessable();
    $this->postJson($url.'password/reset', ['code' => $code] + $payload)->assertNoContent();
    $this->postJson($url.'password/reset', ['code' => $code] + $payload)->assertUnprocessable();
    $user = User::firstOrFail();
    expect(Hash::check($password, $user->password))->toBeTrue()->and($user->toArray())->not->toHaveKey('password');
    $this->postJson($url.'password', compact('email', 'password'))->assertOk()->assertJsonPath('user.role', 'student')->assertJsonMissingPath('user.password')->assertJsonStructure(['tokens' => ['access_token', 'refresh_token']]);
    $code = requestLoginCode($email);
    $this->postJson($url.'password/reset', ['code' => $code] + $payload)->assertUnprocessable();
    $this->postJson($url.'verify', compact('email', 'code'))->assertOk();
});
it('rotates a staff password and revokes existing sessions', function () {
    $url = '/api/v1/auth/';
    $email = $this->email;
    $user = User::create(compact('email'));
    $user->role = 'staff';
    $user->save();
    $user->password = Hash::make('old-password');
    $user->save();
    $old = ['email' => $email, 'password' => 'old-password'];
    $login = $this->postJson($url.'password', $old)->assertOk();
    $code = passwordCodeForTest($email);
    $password = 'new-password';
    $this->postJson($url.'password/reset', compact('email', 'code', 'password') + ['password_confirmation' => $password])->assertNoContent();
    expect($user->tokens()->count())->toBe(0);
    $this->postJson($url.'refresh', ['refresh_token' => $login->json('tokens.refresh_token')])->assertUnauthorized();
    $this->postJson($url.'password', $old)->assertUnprocessable();
    $this->postJson($url.'password', compact('email', 'password'))->assertOk()->assertJsonPath('user.role', 'staff');
});
it('expires recovery codes and limits guesses by address', function () {
    $email = $this->email;
    $code = passwordCodeForTest($email);
    $this->travel(6)->minutes();
    $password = 'my-test-password';
    $this->postJson('/api/v1/auth/password/reset', compact('email', 'code', 'password') + ['password_confirmation' => $password])->assertUnprocessable();
    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/v1/auth/password', compact('email', 'password'))->assertUnprocessable();
    }
    $this->postJson('/api/v1/auth/password', compact('email', 'password'))->assertTooManyRequests();
});
