<?php

use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

it('applies IDs, participation, text, dictionary tags and sorting on the server', function () {
    Storage::fake('local');
    $this->seed();
    Sanctum::actingAs(User::where('role', 'staff')->firstOrFail(), ['api']);
    $this->getJson('/api/v1/students?activity=hackathon&sort=experience_desc&facets=1')->assertOk()->assertJsonCount(3, 'data')->assertJsonPath('data.0.id', 1)->assertJsonStructure(['facets' => ['course', 'program', 'study_group', 'tags']]);
    $this->postJson('/api/v1/students/search', ['ids' => [1, 2, 3], 'tags' => ['SQL'], 'sort' => 'experience_desc'])->assertOk()->assertJsonCount(2, 'data')->assertJsonPath('data.0.id', 2);
    $this->getJson('/api/v1/students?activity[]=hackathon&activity[]=contest&job_status[]=internship&job_status[]=open')->assertOk()->assertJsonCount(4, 'data');
    $this->postJson('/api/v1/students/search', ['ids' => [1, 2, 3], 'job_status' => ['internship', 'open']])->assertOk()->assertJsonCount(2, 'data');
    $this->getJson('/api/v1/students?course[]=1&course[]=8')->assertUnprocessable();
    $this->getJson('/api/v1/students?activity[]=invalid')->assertUnprocessable();
    $this->getJson('/api/v1/students?q=%25')->assertJsonCount(0, 'data');
    $this->getJson('/api/v1/students?sort=bad')->assertUnprocessable();
    $this->postJson('/api/v1/shortlists', ['ids' => [1], 'company' => 'МТУСИ', 'title' => 'Лето']);
    $this->getJson('/api/v1/shortlists?q='.urlencode('мтуси'))->assertJsonCount(1, 'data');
    $this->getJson('/api/v1/shortlists?q=abc')->assertJsonCount(0, 'data');
});
