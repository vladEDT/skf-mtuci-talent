<?php

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\DirectoryEntry;
use App\Modules\Student\Models\ModerationSetting;
use App\Modules\Student\Models\Student;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use MoonShine\Laravel\Models\MoonshineUser;

beforeEach(function () {
    Storage::fake('local');
    $this->admin = MoonshineUser::create(['name' => 'Test', 'email' => 'admin@example.test', 'password' => bcrypt('test'), 'moonshine_user_role_id' => 1]);
});
it('keeps the admin guard separate from staff access tokens', function () {
    $user = User::create(['email' => 'demo@example.test']);
    $user->role = 'staff';
    $user->save();
    Sanctum::actingAs($user, ['api']);
    $this->get('/admin')->assertRedirect();
    $this->getJson('/admin/student-documents/1/resume')->assertUnauthorized();
});
it('manages suggestions through MoonShine and serves them to students', function () {
    $this->actingAs($this->admin, 'moonshine');
    $url = '/admin/resource/directory-entry-resource/crud';
    $this->post($url, ['kind' => 'skills', 'label' => 'Графика'])->assertSessionHasNoErrors();
    $this->post($url, ['kind' => 'tools', 'label' => 'Git,Docker'])->assertRedirect();
    $this->assertDatabaseMissing('directory_entries', ['label' => 'Git,Docker']);
    $item = DirectoryEntry::where('label', 'Графика')->firstOrFail();
    $this->put("$url/$item->id", ['kind' => 'skills', 'label' => 'Графика 3D'])->assertSessionHasNoErrors();
    $this->assertDatabaseHas('directory_entries', ['label' => 'Графика 3D']);
    Sanctum::actingAs(User::create(['email' => 'test@example.test']), ['api']);
    $this->getJson('/api/v1/students/directory?kind=skills&q='.urlencode('граф'))->assertOk()->assertJsonPath('data.0', 'Графика 3D');
    $this->actingAs($this->admin, 'moonshine');
    $this->delete("$url/$item->id")->assertSessionHasNoErrors();
    $this->assertDatabaseMissing('directory_entries', ['id' => $item->id]);
});
it('creates an admin profile with a private document and restores the archive', function () {
    $this->actingAs($this->admin, 'moonshine');
    $url = '/admin/resource/student-resource/crud';
    $fields = ['moderation_status' => 'approved', 'name' => 'Тест', 'study_group' => 'БПИ-31', 'program' => 'Программирование', 'course' => 3, 'skill_names' => 'SQL, Python', 'tool_names' => 'Git', 'experience_months' => 5, 'contest' => 1, 'hackathon' => 0, 'in_archive' => 0];
    $file = UploadedFile::fake()->createWithContent('cv.pdf', file_get_contents(database_path('seeders/pdf/0.pdf')));
    $this->post($url, $fields + ['upload_pdf' => $file])->assertSessionHasNoErrors();
    $student = Student::firstOrFail();
    expect($student->skills)->toBe(['SQL', 'Python'])->and($student->resume)->not->toBeNull();
    Storage::disk('local')->assertExists($student->resume);
    $fields['revision'] = $student->revision;
    $fields['in_archive'] = 1;
    $this->put("$url/$student->id", $fields)->assertSessionHasNoErrors();
    $this->assertSoftDeleted($student);
    $fields['revision'] = $student->fresh()->revision;
    $fields['in_archive'] = 0;
    $this->put("$url/$student->id", $fields)->assertSessionHasNoErrors();
    expect(Student::count())->toBe(1);
});

it('opens structured portfolio rows in MoonShine', function () {
    $this->actingAs($this->admin, 'moonshine');
    $this->seed();
    $this->get('/admin/resource/student-resource/student-form-page/1')->assertOk()->assertSee('Места работы');
});

it('controls review from the settings and queue in MoonShine', function () {
    $this->actingAs($this->admin, 'moonshine');
    $this->seed();
    $base = '/admin/resource';
    $this->get("$base/setting-resource/setting-index-page")->assertOk()->assertSee('Модерация студентов');
    $this->get("$base/setting-resource/setting-form-page/1")->assertOk()->assertSee('Модерация студентов');
    $this->put("$base/setting-resource/crud/1", ['enabled' => 0])->assertSessionHasNoErrors();
    expect(ModerationSetting::enabled())->toBeFalse();
    $this->putJson('/admin/update-field/column/setting-resource/1', ['field' => 'enabled', 'value' => '1'])->assertNoContent();
    expect(ModerationSetting::enabled())->toBeTrue();
    $this->putJson('/admin/update-field/column/setting-resource/1', ['field' => 'enabled', 'value' => '0'])->assertNoContent();
    expect(ModerationSetting::enabled())->toBeFalse();
    $student = Student::firstOrFail();
    $student->moderation_status = 'pending';
    $student->save();
    $this->get("$base/moderation-resource/student-index-page")->assertOk()->assertSee($student->name);
    $this->get("$base/moderation-resource/student-form-page/$student->id")->assertOk()->assertSee('Причина отклонения')->assertSee('Открыть резюме');
    $this->get("/admin/student-documents/$student->id/resume")->assertOk();
    $this->get("/admin/student-documents/$student->id/resume?download=1")->assertForbidden();
    $fields = ['user_id' => $student->user_id, 'name' => 'Тест', 'study_group' => 'Т-21', 'program' => 'Программирование', 'course' => 2, 'skill_names' => 'SQL', 'moderation_status' => 'rejected', 'moderation_reason' => 'Проверьте группу', 'revision' => $student->revision];
    $this->put("$base/moderation-resource/crud/$student->id", $fields)->assertSessionHasNoErrors();
    expect($student->fresh()->moderation_status)->toBe('rejected');
    expect(Mail::mailer()->getSymfonyTransport()->messages()->sole()->getOriginalMessage()->getHtmlBody())->toContain('Проверьте группу');
});

it('uses the university identity on login and dashboard', function () {
    $this->get('/admin/login')->assertOk()->assertSee('mtuci-light.svg')->assertSee('Вход в панель управления');
    $this->actingAs($this->admin, 'moonshine');
    $this->followingRedirects()->get('/admin')->assertOk()->assertSee('mtuci-light.svg')->assertDontSeeText('MoonShine');
});
