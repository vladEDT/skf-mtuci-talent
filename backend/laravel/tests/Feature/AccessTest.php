<?php

use App\Modules\Auth\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Storage::fake('local');
    config(['mail.default' => 'array']);
    $this->seed();
    $this->staff = User::where('role', 'staff')->firstOrFail();
    $this->student = User::where('email', 'student@mtuci.test')->firstOrFail();
    $this->fields = ['name' => 'Тест', 'study_group' => 'Т-21', 'course' => 2, 'program' => 'Программирование', 'skills' => ['Go']];
});
function requestLoginCode(string $email): string
{
    test()->postJson('/api/v1/auth/code', compact('email'))->assertOk();
    $text = Mail::mailer()->getSymfonyTransport()->messages()->last()->getOriginalMessage()->getTextBody();
    preg_match('/[0-9]{6}/', $text, $matches);

    return $matches[0];
}
it('blocks unauthenticated access including file URLs', function () {
    foreach (['', '/1', '/1/resume', '/1/resume?download=1'] as $path) {
        $this->get('/api/v1/students'.$path)->assertUnauthorized();
    }
    $this->postJson('/api/v1/students')->assertUnauthorized();
});
it('verifies a code once, rejects role escalation and ends the session', function () {
    $email = 'new@mtuci.test';
    $this->postJson('/api/v1/auth/code', ['email' => $email, 'role' => 'staff'])->assertUnprocessable();
    $code = requestLoginCode($email);
    $this->postJson('/api/v1/auth/verify', ['email' => $email, 'code' => '000000'])->assertUnprocessable();
    $this->postJson('/api/v1/auth/verify', ['email' => $email, 'code' => $code, 'role' => 'staff'])->assertUnprocessable();
    $result = $this->postJson('/api/v1/auth/verify', compact('email', 'code'))->assertOk()->assertJsonPath('user.role', 'student');
    $this->postJson('/api/v1/auth/logout', ['refresh_token' => $result->json('tokens.refresh_token')])->assertNoContent();
    $this->getJson('/api/v1/students')->assertUnauthorized();
    $this->postJson('/api/v1/auth/verify', compact('email', 'code'))->assertUnprocessable();
});
it('expires codes and limits guesses', function () {
    $code = requestLoginCode($email = 'expire@mtuci.test');
    $this->travel(6)->minutes();
    $this->postJson('/api/v1/auth/verify', compact('email', 'code'))->assertUnprocessable();
    $code = requestLoginCode($email = 'attempts@mtuci.test');
    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/v1/auth/verify', ['email' => $email, 'code' => '000000'])->assertUnprocessable();
    }
    $this->postJson('/api/v1/auth/verify', compact('email', 'code'))->assertUnprocessable();
});
it('lets students edit only their own profile and consent', function () {
    Sanctum::actingAs($this->student, ['api']);
    $url = '/api/v1/students';
    $this->getJson($url)->assertForbidden();
    $this->getJson("$url/1")->assertOk();
    $this->getJson("$url/2")->assertForbidden();
    $this->getJson("$url/2/resume")->assertForbidden();
    $this->getJson("$url/1/resume")->assertOk();
    $this->putJson("$url/2", $this->fields)->assertForbidden();
    $this->deleteJson("$url/1")->assertStatus(405);
    $this->postJson($url, $this->fields)->assertForbidden();
    $this->putJson("$url/1", $this->fields + ['user_id' => 8])->assertUnprocessable();
    $this->putJson("$url/1", $this->fields + ['download_allowed' => false])->assertOk()->assertJsonPath('data.download_allowed', false);
    Sanctum::actingAs($this->staff, ['api']);
    $this->putJson("$url/1", $this->fields + ['download_allowed' => true])->assertForbidden();
});
it('assigns the first profile to the current student', function () {
    $user = User::create(['email' => 'first@mtuci.test'])->refresh();
    Sanctum::actingAs($user, ['api']);
    $file = UploadedFile::fake()->createWithContent('cv.pdf', file_get_contents(database_path('seeders/pdf/0.pdf')));
    $this->postJson('/api/v1/students', $this->fields + ['owner_email' => 'other@mtuci.test', 'resume' => $file])->assertUnprocessable();
    $this->postJson('/api/v1/students', $this->fields + ['resume' => $file])->assertCreated()->assertJsonPath('data.owner_email', $user->email);
    $this->postJson('/api/v1/students', $this->fields)->assertForbidden();
});
it('reserves staff profile writes for the admin panel', function () {
    Sanctum::actingAs($this->staff, ['api']);
    $url = '/api/v1/students';
    $this->postJson($url, $this->fields)->assertForbidden();
    $this->putJson("$url/2", $this->fields)->assertForbidden();
    $this->deleteJson("$url/2")->assertStatus(405);
    $this->postJson("$url/2/restore")->assertNotFound();
    $this->student->profile()->firstOrFail()->delete();
    $this->getJson("$url?archived=1")->assertJsonMissingPath('data.7');
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson("$url/1")->assertNotFound();
    $this->postJson($url, $this->fields)->assertForbidden();
});
