<?php

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Storage::fake('local');
    $this->seed();
    $this->owner = User::whereEmail('student@mtuci.test')->firstOrFail();
    $this->staff = User::where('role', 'staff')->firstOrFail();
    $this->base = '/api/v1/students';
});

it('isolates analytics, counts unique employees and deduplicates visits by Moscow day', function () {
    $url = $this->base;
    $this->travelTo(now()->setDate(2026, 12, 10)->setTime(20, 59));
    $this->getJson("$url/dashboard")->assertUnauthorized();
    Sanctum::actingAs($this->owner, ['api']);
    $this->getJson("$url/1")->assertOk();
    $this->get("$url/1/resume")->assertOk();
    $this->getJson("$url/dashboard")->assertJsonPath('data.totals.profile', 0)->assertJsonPath('data.totals.resume', 0)->assertJsonCount(30, 'data.series');
    Sanctum::actingAs($this->staff, ['api']);
    $this->getJson("$url/dashboard")->assertForbidden();
    foreach ([1, 2] as $i) {
        $this->getJson("$url/1")->assertOk();
        $this->get("$url/1/resume")->assertOk();
        $this->get("$url/1/resume?download=1")->assertOk();
    }
    $this->travel(2)->minutes();
    $this->getJson("$url/1")->assertOk();
    $list = $this->postJson('/api/v1/shortlists', ['company' => 'Закрыто', 'title' => 'Стажёры', 'ids' => [1, 2]])->assertCreated()->json('data.id');
    $this->postJson("/api/v1/shortlists/$list/students", ['ids' => [1]])->assertOk();
    Sanctum::actingAs($this->owner, ['api']);
    $this->getJson("$url/dashboard?days=7")->assertJsonPath('data.totals.profile', 2)->assertJsonPath('data.visitors', 1)->assertJsonPath('data.totals.shortlist', 1)->assertJsonPath('data.totals.resume', 1)->assertJsonPath('data.totals.download', 1)->assertJsonPath('data.series.5.profile', 1)->assertJsonPath('data.series.6.profile', 1)->assertDontSee('actor_id')->assertDontSee('Закрыто');
    $this->travel(7)->days();
    $this->getJson("$url/dashboard?days=7")->assertJsonPath('data.totals.profile', 0)->assertJsonPath('data.previous.profile', 2);
    $this->getJson("$url/dashboard?days=90")->assertJsonCount(90, 'data.series')->assertJsonPath('data.totals.profile', 2);
    $this->getJson("$url/dashboard?days=8")->assertUnprocessable();
    Sanctum::actingAs(User::create(['email' => 'empty@mtuci.test']), ['api']);
    $this->getJson("$url/dashboard?student_id=1")->assertJsonPath('data', null);
});

it('updates availability independently of moderation and supports server filtering', function () {
    $url = $this->base;
    Sanctum::actingAs($this->owner, ['api']);
    $this->patchJson("$url/job-status", ['job_status' => 'unknown'])->assertUnprocessable();
    $this->patchJson("$url/job-status", ['job_status' => 'active', 'user_id' => 999])->assertNoContent();
    $this->getJson("$url/dashboard")->assertJsonPath('data.job_status', 'active')->assertJsonPath('data.moderation_status', 'approved')->assertJsonPath('data.completion.score', 100);
    Sanctum::actingAs($this->staff, ['api']);
    $this->patchJson("$url/job-status", ['job_status' => 'closed'])->assertForbidden();
    $this->getJson("$url?job_status=active")->assertJsonFragment(['id' => 1])->assertJsonMissing(['job_status' => 'closed']);
    $profile = Student::firstOrFail();
    $profile->moderation_status = 'pending';
    $profile->save();
    $this->getJson("$url/moderation/1")->assertOk();
    $this->get("$url/moderation/1/resume")->assertOk();
    Sanctum::actingAs($this->owner, ['api']);
    $this->patchJson("$url/job-status", ['job_status' => 'open'])->assertNoContent();
    $this->getJson("$url/dashboard")->assertJsonPath('data.moderation_status', 'pending')->assertJsonCount(0, 'data.recent');
});
