<?php

use App\Modules\Auth\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Storage::fake('local');
    $this->seed();
    Sanctum::actingAs(User::where('role', 'staff')->firstOrFail(), ['api']);
});

it('matches every term across skills, tools, projects and interests', function () {
    $url = '/api/v1/students?';
    $this->getJson($url.http_build_query(['q' => 'PYTHON, SQL веб-разработка']))->assertOk()->assertJsonCount(2, 'data');
    $this->getJson($url.http_build_query(['q' => 'КОНСУЛЬТАЦИИ аналитика', 'tags' => ['python', 'FastAPI'], 'course' => 3, 'study_group' => 'БПИ-31']))->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', 1);
    $this->getJson($url.http_build_query(['tags' => ['Python', 'Java']]))->assertJsonCount(0, 'data');
});

it('checks consent before streaming downloads', function () {
    $this->get('/api/v1/students/2/resume?download=1')->assertForbidden();
    $this->get('/api/v1/students/2/resume')->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get('/api/v1/students/1/resume?download=1')->assertDownload('resume-1.pdf');
});

it('creates, edits and archives a profile with its private resume', function () {
    $url = '/api/v1/students';
    $owner = User::create(['email' => 'sample@mtuci.test'])->refresh();
    Sanctum::actingAs($owner, ['api']);
    $data = ['name' => 'Тест', 'study_group' => 'Т-21', 'course' => 2, 'program' => 'Программирование', 'skills' => ['Go'], 'download_allowed' => false];
    $this->postJson($url, $data)->assertUnprocessable();
    $file = UploadedFile::fake()->createWithContent('cv.pdf', file_get_contents(database_path('seeders/pdf/0.pdf')));
    $id = $this->postJson($url, $data + ['resume' => $file])->assertCreated()->json('data.id');
    $data['skills'] = ['Rust'];
    $this->putJson("$url/$id", $data)->assertOk()->assertJsonPath('data.skills.0', 'Rust');
    $this->get("$url/$id/resume")->assertOk();
    $owner->profile()->firstOrFail()->delete();
    $this->getJson("$url/$id")->assertNotFound();
    $this->getJson("$url/$id/resume")->assertNotFound();
});
