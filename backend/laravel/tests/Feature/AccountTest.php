<?php

use App\Modules\Auth\Actions\IssueTokenPair;
use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

function lastAccountCode(): string
{
    $mail = Mail::mailer()->getSymfonyTransport()->messages()->last()->getOriginalMessage();
    preg_match('/\b\d{6}\b/', $mail->getTextBody(), $matches);

    return $matches[0];
}

it('requires a password and a dedicated email code and retains the profile and password', function () {
    Storage::fake('local');
    $this->seed();
    $user = User::whereEmail('student@mtuci.test')->firstOrFail();
    $id = $user->profile->id;
    $auth = '/api/v1/auth';
    $email = 'new@mtuci.test';
    $password = 'correct-password-456';
    $fields = compact('email', 'password');
    $this->postJson("$auth/account/email/code", $fields)->assertUnauthorized();
    $tokens = app(IssueTokenPair::class)->handle($user);
    $this->withToken($tokens->accessToken);
    $this->getJson("$auth/me")->assertOk()->assertJsonPath('data.has_password', false);
    $this->postJson("$auth/account/email/code", $fields)->assertForbidden();
    $this->postJson("$auth/account/email", $fields + ['code' => '123456'])->assertForbidden();
    $this->postJson("$auth/password/code", ['email' => $user->email])->assertNoContent();
    $payload = ['email' => $user->email, 'code' => lastAccountCode(), 'password' => $password, 'password_confirmation' => $password];
    $this->postJson("$auth/account/password", array_replace($payload, ['email' => $email]))->assertForbidden();
    $result = $this->postJson("$auth/account/password", $payload)->assertOk()->assertJsonPath('user.has_password', true);
    $this->assertDatabaseMissing('personal_access_tokens', ['id' => explode('|', $tokens->accessToken)[0]]);
    $this->withToken($result->json('tokens.access_token'));
    $this->app['auth']->forgetGuards();
    $this->postJson("$auth/account/email/code", ['password' => 'wrong', 'email' => $email])->assertUnprocessable();
    $this->postJson("$auth/account/email/code", ['email' => 'STAFF@mtuci.test', 'password' => $password])->assertJsonValidationErrors('email');
    $this->postJson("$auth/account/email/code", $fields)->assertNoContent();
    $code = lastAccountCode();
    $mail = Mail::mailer()->getSymfonyTransport()->messages()->last()->getOriginalMessage();
    expect($mail->getTo()[0]->getAddress())->toBe($email);
    expect($mail->getHtmlBody())->toContain('Подтверждение новой почты');
    $this->postJson("$auth/verify", compact('email', 'code'))->assertUnprocessable();
    $this->postJson("$auth/account/email", ['email' => 'different@mtuci.test', 'code' => $code, 'password' => $password])->assertUnprocessable();
    $this->postJson("$auth/account/email", $fields + ['code' => '000000'])->assertUnprocessable();
    expect($user->fresh()->email)->toBe($user->email);
    $changed = $this->postJson("$auth/account/email", $fields + compact('code'))->assertOk()
        ->assertJsonPath('user.email', $email)->assertJsonPath('user.profile_id', $id)->assertJsonPath('user.has_password', true);
    $this->postJson("$auth/refresh", ['refresh_token' => $result->json('tokens.refresh_token')])->assertUnauthorized();
    $this->app['auth']->forgetGuards();
    $this->withToken($changed->json('tokens.access_token'))->getJson("$auth/me")->assertJsonPath('data.email', $email);
    $this->getJson('/api/v1/notifications')->assertJsonPath('data.0.kind', 'email')->assertJsonPath('data.1.kind', 'password');
    $this->postJson("$auth/password", $fields)->assertOk()->assertJsonPath('user.profile_id', $id);
});

it('binds email verification to the requesting account', function () {
    $fields = ['email' => 'new@mtuci.test', 'password' => 'valid-password-123'];
    foreach (['first', 'second'] as $name) {
        $user = User::create(['email' => $name.'@mtuci.test']);
        $user->password = Hash::make($fields['password']);
        $user->save();
        Sanctum::actingAs($user, ['api']);
        if ($name === 'first') {
            $this->postJson('/api/v1/auth/account/email/code', $fields)->assertNoContent();
        }
    }
    $this->postJson('/api/v1/auth/account/email', $fields + ['code' => lastAccountCode()])->assertUnprocessable();
    expect($user->refresh()->email)->toBe('second@mtuci.test');
});
