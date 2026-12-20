<?php

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use App\Modules\Vacancy\Models\Vacancy;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use MoonShine\Laravel\Models\MoonshineUser;

beforeEach(function () {
    Storage::fake('local');
    $this->seed();
    $this->manager = User::where('role', 'staff')->firstOrFail();
    $this->student = User::where('role', 'student')->firstOrFail();
    $this->url = '/api/v1/vacancies';
    $this->fields = ['title' => 'PHP Developer', 'company' => 'Тест', 'url' => 'https://example.test/jobs', 'kind' => 'internship', 'format' => 'remote', 'description' => 'Laravel', 'published' => false];
});
it('grants independent staff capabilities via MoonShine and revokes them', function () {
    $admin = MoonshineUser::create(['name' => 'Test', 'email' => 'admin@example.test', 'password' => bcrypt('test'), 'moonshine_user_role_id' => 1]);
    $this->actingAs($admin, 'moonshine');
    $url = '/admin/resource/user-resource/crud';
    $account = ['email' => 'worker@example.test', 'role' => 'staff'];
    $this->post($url, $account + ['can_moderate' => 1, 'can_manage_vacancies' => 0])->assertSessionHasNoErrors();
    $user = User::where('email', $account['email'])->firstOrFail();
    Sanctum::actingAs($user, ['api']);
    $this->getJson('/api/v1/auth/me')->assertJsonPath('data.can_moderate', true)->assertJsonPath('data.can_manage_vacancies', false);
    $this->getJson('/api/v1/students/moderation')->assertOk();
    $this->getJson($this->url)->assertForbidden();
    $this->actingAs($admin, 'moonshine');
    $this->put("$url/$user->id", $account + ['can_moderate' => 0, 'can_manage_vacancies' => 1])->assertSessionHasNoErrors();
    Sanctum::actingAs($user->fresh(), ['api']);
    $this->getJson($this->url)->assertOk();
    $this->getJson('/api/v1/notifications')->assertJsonPath('permissions.can_moderate', false)->assertJsonPath('permissions.can_manage_vacancies', true);
    $this->getJson('/api/v1/students')->assertOk();
    $queue = '/api/v1/students/moderation';
    $id = Student::firstOrFail()->id;
    Student::whereKey($id)->update(['moderation_status' => 'pending']);
    foreach (['', "/$id", "/$id/resume"] as $path) {
        $this->getJson($queue.$path)->assertForbidden();
    }
    $this->postJson("$queue/$id", ['status' => 'approved'])->assertForbidden();
});
it('protects unpublished vacancies and limits writes to managers', function () {
    $url = $this->url;
    $this->getJson($url)->assertUnauthorized();
    Sanctum::actingAs($this->manager, ['api']);
    $this->postJson($url, ['url' => 'javascript:alert(1)'] + $this->fields)->assertUnprocessable();
    $id = $this->postJson($url, $this->fields)->assertCreated()->json('data.id');
    $this->getJson("$url?status=draft")->assertJsonPath('total', 1);
    $restricted = User::create(['email' => 'limited@example.test']);
    $restricted->role = 'staff';
    $restricted->save();
    foreach ([$this->student, $restricted] as $u) {
        Sanctum::actingAs($u, ['api']);
        $this->getJson("$url?status=draft")->assertForbidden();
        $this->postJson($url, $this->fields)->assertForbidden();
        $this->putJson("$url/$id", $this->fields)->assertForbidden();
        $this->deleteJson("$url/$id")->assertForbidden();
    }
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson($url)->assertJsonPath('total', 0);
    Sanctum::actingAs($this->manager, ['api']);
    $this->putJson("$url/$id", ['published' => true] + $this->fields)->assertOk();
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson("$url?q=php&format=remote&kind=internship")->assertJsonPath('total', 1);
    $this->getJson("$url?format=office")->assertJsonPath('total', 0);
    Sanctum::actingAs($this->manager, ['api']);
    $this->putJson("$url/$id", $this->fields)->assertOk();
    $this->getJson($url)->assertJsonPath('total', 0);
    $this->deleteJson("$url/$id")->assertNoContent();
    $this->assertDatabaseMissing('vacancies', ['id' => $id]);
});

it('accepts one application per student and only notifies vacancy managers', function () {
    $url = $this->url;
    $limited = User::create(['email' => 'another@example.test']);
    $limited->role = 'staff';
    $limited->save();
    Sanctum::actingAs($this->manager, ['api']);
    $id = $this->postJson($url, ['published' => true, 'url' => null] + $this->fields)->assertCreated()->json('data.id');
    $path = "$url/$id/applications";
    $this->postJson($path)->assertForbidden();
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson($url)->assertJsonPath('can_apply', true)->assertJsonPath('data.0.applied', false);
    $this->postJson($path, ['student_id' => 1])->assertUnprocessable();
    $this->postJson($path, ['message' => str_repeat('я', 1001)])->assertUnprocessable();
    $this->postJson($path, ['message' => 'Мой проект на PHP'])->assertNoContent();
    $this->postJson($path)->assertConflict();
    $this->getJson($url)->assertJsonPath('data.0.applied', true)->assertJsonMissingPath('data.0.applications_count');
    $this->getJson($path)->assertForbidden();
    Sanctum::actingAs($limited, ['api']);
    $this->getJson($path)->assertForbidden();
    $this->assertDatabaseCount('notifications', 1);
    Sanctum::actingAs($this->manager, ['api']);
    $this->getJson('/api/v1/notifications')->assertJsonPath('data.0.kind', 'application')->assertJsonPath('data.0.path', "/vacancies/$id/applications");
    $this->getJson($url)->assertJsonPath('data.0.applications_count', 1);
    $this->getJson($path)->assertJsonPath('data.0.student.id', $this->student->profile->id)->assertJsonPath('data.0.message', 'Мой проект на PHP')->assertJsonMissingPath('data.0.student.email');
    $this->putJson("$url/$id", $this->fields)->assertOk();
    $this->getJson($path)->assertJsonPath('total', 1);
    Sanctum::actingAs($this->student, ['api']);
    $this->postJson($path)->assertNotFound();
    Sanctum::actingAs($this->manager, ['api']);
    $this->deleteJson("$url/$id")->assertNoContent();
    $this->assertDatabaseCount('vacancy_applications', 0);
});
it('hides applications during re-moderation or archive and blocks unapproved students', function () {
    Sanctum::actingAs($this->manager, ['api']);
    $url = $this->url;
    $id = $this->postJson($url, ['published' => true] + $this->fields)->json('data.id');
    $path = "$url/$id/applications";
    Sanctum::actingAs($this->student, ['api']);
    $this->postJson($path)->assertNoContent();
    $profile = $this->student->profile;
    foreach (['pending', 'rejected', 'archived'] as $state) {
        if ($state === 'archived') {
            Student::whereKey($profile->id)->update(['moderation_status' => 'approved', 'deleted_at' => now()]);
        } else {
            Student::whereKey($profile->id)->update(['moderation_status' => $state]);
        }
        Sanctum::actingAs($this->student, ['api']);
        $this->getJson($url)->assertJsonPath('can_apply', false);
        $this->postJson($path)->assertForbidden();
        Sanctum::actingAs($this->manager, ['api']);
        $this->getJson($path)->assertJsonPath('total', 0);
        $this->getJson($url)->assertJsonPath('data.0.applications_count', 0);
    }
});

it('combines the MoonShine visibility switch with each publication without losing applications', function () {
    $admin = MoonshineUser::create(['name' => 'Test', 'email' => 'admin@example.test', 'password' => bcrypt('test'), 'moonshine_user_role_id' => 1]);
    $this->actingAs($admin, 'moonshine');
    $crud = '/admin/resource/vacancy-resource/crud';
    $this->post($crud, ['skill_names' => 'SQL, sql, Git', 'published' => 1, 'visible_to_students' => 0] + $this->fields)->assertSessionHasNoErrors();
    $job = Vacancy::firstOrFail();
    expect($job->required_skills)->toBe(['SQL', 'Git']);
    expect($job->published)->toBeTrue()->and($job->visible_to_students)->toBeFalse();
    $this->get('/admin/resource/vacancy-resource/vacancy-form-page')->assertOk()->assertSee('Показывать студентам')->assertSee('Опубликовать');
    $this->get('/admin/resource/vacancy-resource/vacancy-index-page')->assertOk()->assertSee('Показывать студентам');
    $url = $this->url;
    $path = "$url/$job->id/applications";
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson($url)->assertJsonPath('total', 0);
    $this->postJson($path)->assertNotFound();
    $this->actingAs($admin, 'moonshine');
    $this->put("$crud/$job->id", ['published' => 1, 'visible_to_students' => 1] + $this->fields)->assertSessionHasNoErrors();
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson($url)->assertJsonPath('total', 1);
    $this->postJson($path)->assertNoContent();
    $this->actingAs($admin, 'moonshine');
    $setting = '/admin/update-field/column/setting-resource/1';
    $this->putJson($setting, ['field' => 'show_vacancies', 'value' => '0'])->assertNoContent();
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson('/api/v1/auth/me')->assertJsonPath('data.show_vacancies', false);
    $this->getJson($url)->assertForbidden();
    $this->postJson($path)->assertForbidden();
    Sanctum::actingAs($this->manager, ['api']);
    $this->getJson($url)->assertJsonPath('data.0.visible_to_students', true)->assertJsonPath('show_vacancies', false);
    $this->getJson($path)->assertJsonPath('total', 1);
    $this->postJson($url, ['published' => true, 'visible_to_students' => false] + $this->fields)->assertCreated()->assertJsonPath('data.visible_to_students', false);
    $this->actingAs($admin, 'moonshine');
    $this->putJson($setting, ['field' => 'show_vacancies', 'value' => '1'])->assertNoContent();
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson($url)->assertJsonPath('total', 1)->assertJsonPath('data.0.applied', true);
});

it('keeps decisions private, requires a refusal reason and sends one notification per change', function () {
    $url = $this->url;
    $mine = "$url/applications/mine";
    $this->getJson($mine)->assertUnauthorized();
    Sanctum::actingAs($this->manager, ['api']);
    $id = $this->postJson($url, ['published' => true] + $this->fields)->json('data.id');
    $path = "$url/$id/applications";
    $this->getJson($mine)->assertForbidden();
    Sanctum::actingAs($this->student, ['api']);
    $this->postJson($path, ['message' => 'Мой проект'])->assertNoContent();
    $this->getJson("$mine?status[]=submitted&status[]=accepted")->assertOk()->assertJsonPath('total', 1);
    $this->getJson("$mine?status[]=accepted&status[]=invited")->assertOk()->assertJsonPath('total', 0);
    $this->getJson("$mine?status[]=invalid")->assertUnprocessable();
    $this->getJson("$url?kind[]=full&kind[]=internship&format[]=remote&format[]=hybrid")->assertOk()->assertJsonPath('total', 1);
    $this->getJson("$url?kind[]=part&kind[]=full")->assertOk()->assertJsonPath('total', 0);
    $item = $this->getJson($mine)->assertJsonPath('data.0.status', 'submitted')->assertJsonPath('data.0.job_title', 'PHP Developer')->assertJsonMissingPath('data.0.user_id')->json('data.0.id');
    $endpoint = "$path/$item";
    $decision = ['status' => 'rejected', 'revision' => 1];
    $this->patchJson($endpoint, $decision)->assertForbidden();
    $other = User::create(['email' => 'limited2@example.test']);
    Sanctum::actingAs($other, ['api']);
    $this->getJson("$mine?application=$item")->assertJsonPath('total', 0);
    $other->role = 'staff';
    $other->save();
    $this->patchJson($endpoint, $decision)->assertForbidden();
    Sanctum::actingAs($this->manager, ['api']);
    $this->patchJson("$url/999/applications/$item", ['status' => 'reviewing', 'revision' => 1])->assertNotFound();
    $this->patchJson($endpoint, $decision + ['rejection_reason' => '  '])->assertUnprocessable();
    $this->patchJson($endpoint, ['status' => 'invalid', 'revision' => 1])->assertUnprocessable();
    $this->patchJson($endpoint, ['status' => 'reviewing', 'revision' => 1])->assertNoContent();
    $this->patchJson($endpoint, ['status' => 'reviewing', 'revision' => 2])->assertNoContent();
    $reason = 'Требуется опыт с PostgreSQL';
    $this->patchJson($endpoint, $decision + ['rejection_reason' => $reason])->assertConflict();
    $this->patchJson($endpoint, ['status' => 'rejected', 'revision' => 2, 'rejection_reason' => $reason])->assertNoContent();
    $this->getJson($path)->assertJsonPath('data.0.status', 'rejected')->assertJsonPath('data.0.rejection_reason', $reason);
    $this->putJson("$url/$id", ['title' => 'Новая должность'] + $this->fields)->assertOk();
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson("$mine?status=reviewing")->assertJsonPath('total', 0);
    $this->getJson("$mine?application=$item")->assertJsonPath('data.0.rejection_reason', $reason)->assertJsonPath('data.0.job_title', 'PHP Developer');
    $this->getJson('/api/v1/notifications')->assertJsonPath('unread', 2)->assertJsonPath('data.0.kind', 'application_status')->assertJsonPath('data.0.path', "/applications?application=$item")->assertJsonPath('data.0.body', fn ($text) => str_contains($text, $reason));
    Sanctum::actingAs($this->manager, ['api']);
    $this->patchJson($endpoint, ['status' => 'invited', 'revision' => 3])->assertNoContent();
    $this->assertDatabaseHas('vacancy_applications', ['id' => $item, 'status' => 'invited', 'rejection_reason' => null]);
    Student::whereKey($this->student->profile->id)->update(['moderation_status' => 'pending']);
    $this->patchJson($endpoint, ['status' => 'accepted', 'revision' => 4])->assertNotFound();
});

it('validates company logos and keeps, replaces and removes a thumbnail', function () {
    Sanctum::actingAs($this->manager, ['api']);
    $url = $this->url;
    $this->postJson($url, $this->fields + ['logo' => 'not an image'])->assertUnprocessable();
    $this->postJson($url, $this->fields + ['logo' => UploadedFile::fake()->image('big.png')->size(2049)])->assertUnprocessable();
    $res = $this->postJson($url, $this->fields + ['logo' => UploadedFile::fake()->image('company.png', 300, 100)])->assertCreated();
    $logo = $res->json('data.logo');
    expect($logo)->toStartWith('data:image/jpeg;base64,');
    $path = $url.'/'.$res->json('data.id');
    $this->putJson($path, $this->fields)->assertOk()->assertJsonPath('data.logo', $logo);
    $this->post($path, $this->fields + ['_method' => 'PUT', 'logo' => UploadedFile::fake()->image('second.jpg', 140, 140)], ['Accept' => 'application/json'])->assertOk()->assertJsonStructure(['data' => ['logo']]);
    expect(Vacancy::findOrFail($res->json('data.id'))->logo)->not->toBe($logo);
    $this->putJson($path, $this->fields + ['remove_logo' => true])->assertOk()->assertJsonPath('data.logo', null);
});

it('supports logo uploads from the administrator form', function () {
    $admin = MoonshineUser::create(['name' => 'Test', 'email' => 'admin@example.test', 'password' => bcrypt('test'), 'moonshine_user_role_id' => 1]);
    $this->actingAs($admin, 'moonshine');
    $url = '/admin/resource/vacancy-resource/crud';
    $this->post($url, ['published' => 1, 'visible_to_students' => 1, 'logo_upload' => UploadedFile::fake()->image('company.png')] + $this->fields)->assertSessionHasNoErrors();
    $job = Vacancy::firstOrFail();
    expect($job->logo)->toStartWith('data:image/jpeg;base64,');
    $this->put("$url/$job->id", ['published' => 1, 'remove_logo' => 1] + $this->fields)->assertSessionHasNoErrors();
    expect($job->fresh()->logo)->toBeNull();
});
