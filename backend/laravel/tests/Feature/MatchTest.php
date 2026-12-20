<?php

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use App\Modules\Vacancy\Models\Vacancy;
use Database\Seeders\DemoVacanciesSeeder;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Storage::fake('local');
    $this->seed();
    $this->staff = User::where('role', 'staff')->firstOrFail();
    $this->owner = User::where('email', 'student@mtuci.test')->firstOrFail();
});
it('ranks both sides by unique skills including tools and respects visibility', function () {
    $this->seed(DemoVacanciesSeeder::class);
    $url = '/api/v1/vacancies';
    $job = Vacancy::firstOrFail();
    $path = "$url/$job->id/candidates";
    Sanctum::actingAs($this->owner, ['api']);
    $this->getJson($path)->assertForbidden();
    $this->getJson("$url?recommended=1")->assertJsonPath('data.0.match.percent', 100)->assertJsonPath('data.1.match.percent', 67)->assertJsonPath('data.1.match.missing.0', 'Power BI');
    $job->skill_names = ' Python,python, GIT, ВЕБ-разработка, Go ';
    $job->save();
    $job2 = Vacancy::findOrFail(2);
    $job2->visible_to_students = false;
    $job2->save();
    $this->getJson("$url?recommended=1")->assertJsonPath('total', 2)->assertJsonPath('data.0.match.percent', 75)->assertJsonPath('data.0.match.missing.0', 'Go');
    Sanctum::actingAs($this->staff, ['api']);
    $this->getJson($path)->assertOk()->assertJsonPath('data.0.id', $this->owner->profile->id)->assertJsonPath('data.0.match.percent', 75)->assertJsonMissingPath('data.0.email');
    $this->getJson("$url?recommended=1")->assertForbidden();
    Student::whereKey($this->owner->profile->id)->update(['job_status' => 'closed']);
    expect(collect($this->getJson($path)->json('data'))->pluck('id'))->not->toContain($this->owner->profile->id);
    Student::whereKey($this->owner->profile->id)->update(['job_status' => 'active', 'moderation_status' => 'pending']);
    expect(collect($this->getJson($path)->json('data'))->pluck('id'))->not->toContain($this->owner->profile->id);
    $job->skill_names = '';
    $job->save();
    $this->getJson($path)->assertJsonPath('total', 0);
});
it('generates a private PDF without replacing an uploaded file', function () {
    $url = '/api/v1/students/resume.pdf';
    $this->getJson($url)->assertUnauthorized();
    Sanctum::actingAs($this->staff, ['api']);
    $this->getJson($url)->assertForbidden();
    Sanctum::actingAs($this->owner, ['api']);
    $original = $this->owner->profile->resume;
    $file = $this->get($url)->assertOk()->assertHeader('Content-Type', 'application/pdf')->getContent();
    expect($file)->toStartWith('%PDF-')->toContain('%%EOF');
    expect($this->owner->profile->fresh()->resume)->toBe($original);
});

it('edits requirements via the web contract and searches skills in both languages', function () {
    Sanctum::actingAs($this->staff, ['api']);
    $fields = ['company' => 'Тест', 'title' => 'Практикант', 'description' => 'Сервис университета', 'kind' => 'internship', 'format' => 'office', 'published' => true];
    $url = '/api/v1/vacancies';
    $this->postJson($url, $fields + ['skill_names' => str_repeat('я', 71)])->assertUnprocessable();
    $id = $this->postJson($url, $fields + ['skill_names' => 'Дизайн, SQL, sql'])->assertCreated()->assertJsonPath('data.required_skills', ['Дизайн', 'SQL'])->json('data.id');
    $this->putJson("$url/$id", $fields + ['skill_names' => 'SQL, Веб-разработка'])->assertOk();
    Sanctum::actingAs($this->owner, ['api']);
    $this->getJson("$url?recommended=1&q=".urlencode('Веб-разработка'))->assertJsonPath('data.0.match.percent', 100);
    $this->getJson("$url?q=sql")->assertJsonPath('total', 1);
    $this->getJson("$url?q=".urlencode('Дизайн'))->assertJsonPath('total', 0);
});
