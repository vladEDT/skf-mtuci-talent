<?php

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\ModerationSetting;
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

it('validates and stores portfolio rows, counts overlapping months once and keeps the PDF', function () {
    Sanctum::actingAs($this->student, ['api']);
    $url = '/api/v1/students/1';
    $jobs = [['company' => 'Campus', 'position' => 'Backend', 'start' => '2024-01', 'end' => '2024-04'], ['company' => 'Labs', 'position' => 'QA', 'start' => '2024-03', 'end' => '2024-06']];
    $this->putJson($url, $this->fields + ['projects' => [['title' => 'Тест', 'url' => 'javascript:alert(1)']], 'jobs' => [array_replace($jobs[0], ['end' => '2023-12'])]])->assertJsonValidationErrors(['projects.0.url', 'jobs.0.end']);
    $result = $this->post($url, $this->fields + ['_method' => 'PUT', 'avatar' => UploadedFile::fake()->image('photo.png', 240, 210), 'projects' => json_encode([['title' => 'Portal', 'url' => 'https://example.org']]), 'jobs' => json_encode($jobs), 'events' => json_encode([['type' => 'contest', 'title' => 'Кубок']])], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('data.experience_months', 6)->assertJsonPath('data.hackathon', false)->assertJsonPath('data.contest', true);
    expect($result->json('data.avatar'))->toStartWith('data:image/jpeg;base64,');
    $this->get($url.'/resume')->assertOk();
    Sanctum::actingAs($this->staff, ['api']);
    $this->postJson('/api/v1/students/moderation/1', ['status' => 'approved', 'revision' => $result->json('data.revision')])->assertNoContent();
    $this->getJson('/api/v1/students?q=portal%20campus&activity=contest')->assertJsonCount(1, 'data');
    Sanctum::actingAs($this->student, ['api']);
    $this->putJson($url, $this->fields + ['jobs' => [], 'events' => [], 'projects' => []])->assertOk()->assertJsonPath('data.experience_months', null)->assertJsonPath('data.contest', false);
});

it('protects diplomas and keeps them attached to the right event', function () {
    $url = '/api/v1/students/1';
    $event = ['type' => 'contest', 'title' => 'Кубок'];
    $pdf = fn () => UploadedFile::fake()->createWithContent('award.pdf', file_get_contents(database_path('seeders/pdf/0.pdf')));
    Sanctum::actingAs($this->student, ['api']);
    $save = fn ($events, $files = []) => $this->post($url, $this->fields + ['_method' => 'PUT', 'events' => json_encode($events), 'diplomas' => $files], ['Accept' => 'application/json']);
    $save([$event], [UploadedFile::fake()->createWithContent('invalid.pdf', 'not a document')])->assertJsonValidationErrors('diplomas.0');
    $save([$event], [1 => $pdf()])->assertJsonValidationErrors('events');
    $save([$event + ['diploma' => fake()->uuid()]])->assertJsonValidationErrors('events');
    $saved = $save([['type' => 'hackathon', 'title' => 'ИТ'], $event], [1 => $pdf()])->assertOk()->json('data.events.1');
    $uri = $url.'/diplomas/'.$saved['diploma'];
    expect($saved['diploma_name'])->toBe('award.pdf');
    $save([['diploma_name' => 'spoofed.pdf'] + $saved])->assertOk()->assertJsonPath('data.events.0.diploma_name', 'award.pdf');
    $this->get($uri)->assertOk()->assertHeader('content-type', 'application/pdf');
    Sanctum::actingAs(User::firstOrCreate(['email' => 'second@mtuci.test']), ['api']);
    $this->get($uri)->assertForbidden();
    Sanctum::actingAs($this->staff, ['api']);
    $this->get($uri)->assertForbidden();
    $this->get(str_replace('/students/', '/students/moderation/', $uri))->assertOk();
    Sanctum::actingAs($this->student, ['api']);
    $replacement = $save([$saved], [UploadedFile::fake()->image('scan.png')])->assertOk()->assertJsonPath('data.events.0.diploma_name', 'scan.png')->json('data.events.0.diploma');
    $this->get($uri)->assertNotFound();
    $this->get("$url/diplomas/$replacement")->assertOk()->assertHeader('content-type', 'image/png');
    $save([])->assertOk();
    $this->get("$url/diplomas/$replacement")->assertNotFound();
});

it('keeps new submissions outside the catalog until reviewed and protects decisions', function () {
    $base = '/api/v1/students';
    $queue = "$base/moderation";
    $user = User::create(['email' => 'review@mtuci.test']);
    Sanctum::actingAs($user, ['api']);
    $file = UploadedFile::fake()->createWithContent('cv.pdf', file_get_contents(database_path('seeders/pdf/0.pdf')));
    $data = $this->postJson($base, $this->fields + ['resume' => $file])->assertCreated()->assertJsonPath('data.moderation_status', 'pending')->json('data');
    $id = $data['id'];
    $this->putJson("$base/$id", $this->fields + ['moderation_status' => 'approved'])->assertUnprocessable();
    $this->getJson($queue)->assertForbidden();
    $this->postJson("$queue/$id", ['status' => 'approved', 'revision' => 1])->assertForbidden();
    $this->getJson("$base/$id")->assertOk();
    Sanctum::actingAs($this->staff, ['api']);
    $this->getJson($queue)->assertJsonPath('data.0.id', $id);
    $this->getJson("$queue/$id")->assertOk();
    $this->get("$queue/$id/resume")->assertOk();
    $this->get("$queue/$id/resume?download=1")->assertForbidden();
    $this->getJson("$base/$id")->assertForbidden();
    $this->get("$base/$id/resume")->assertForbidden();
    $this->getJson("$base?facets=1")->assertJsonMissing(['study_group' => 'Т-21'])->assertDontSee('Т-21', false);
    $this->postJson("$base/search", ['ids' => [$id]])->assertJsonCount(0, 'data');
    $this->postJson("$base/export", ['ids' => [$id]])->assertUnprocessable();
    $list = ['company' => 'Вуз', 'title' => 'Стажёры', 'ids' => [$id]];
    $this->postJson('/api/v1/shortlists', $list)->assertUnprocessable();
    $this->postJson("$queue/$id", ['status' => 'rejected', 'revision' => 1])->assertJsonValidationErrors('reason');
    $this->postJson("$queue/$id", ['status' => 'rejected', 'reason' => 'Исправьте группу', 'revision' => $data['revision']])->assertNoContent();
    $this->getJson("$queue?status=rejected")->assertJsonPath('data.0.id', $id);
    $this->getJson("$base/$id")->assertForbidden();
    Sanctum::actingAs($user, ['api']);
    $this->getJson("$base/$id")->assertJsonPath('data.moderation_reason', 'Исправьте группу');
    $revision = $this->putJson("$base/$id", $this->fields)->assertJsonPath('data.moderation_status', 'pending')->assertJsonPath('data.moderation_reason', null)->json('data.revision');
    Sanctum::actingAs($this->staff, ['api']);
    $this->postJson("$queue/$id", ['status' => 'approved', 'revision' => $data['revision']])->assertConflict();
    $this->postJson("$queue/$id", ['status' => 'approved', 'revision' => $revision])->assertNoContent();
    $this->getJson("$base/$id")->assertOk();
    $this->postJson('/api/v1/shortlists', $list)->assertSuccessful();
    Sanctum::actingAs($user, ['api']);
    $this->putJson("$base/$id", $this->fields)->assertJsonPath('data.moderation_status', 'pending');
    Sanctum::actingAs($this->staff, ['api']);
    $this->getJson('/api/v1/shortlists')->assertJsonCount(0, 'data.0.students');
    ModerationSetting::query()->update(['enabled' => false]);
    $this->getJson("$base/$id")->assertForbidden();
    Sanctum::actingAs($user, ['api']);
    $this->putJson("$base/$id", $this->fields)->assertJsonPath('data.moderation_status', 'approved');
});

it('publishes the first submission immediately when moderation is disabled', function () {
    ModerationSetting::query()->update(['enabled' => false]);
    Sanctum::actingAs(User::create(['email' => 'auto@mtuci.test']), ['api']);
    $file = UploadedFile::fake()->createWithContent('cv.pdf', file_get_contents(database_path('seeders/pdf/0.pdf')));
    $id = $this->postJson('/api/v1/students', $this->fields + ['resume' => $file])->assertCreated()->assertJsonPath('data.moderation_status', 'approved')->json('data.id');
    Sanctum::actingAs($this->staff, ['api']);
    $this->getJson("/api/v1/students/$id")->assertOk();
    $this->getJson('/api/v1/students/moderation')->assertJsonCount(0, 'data');
});
