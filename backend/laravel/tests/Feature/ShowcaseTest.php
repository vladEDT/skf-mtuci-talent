<?php

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use App\Modules\Vacancy\Models\Vacancy;
use App\Modules\Vacancy\Models\VacancyApplication;
use Database\Seeders\ShowcaseSeeder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;

it('installs a complete showcase once, without mail or replacing accounts', function () {
    Storage::fake('local');
    Mail::fake();
    $demo = app(ShowcaseSeeder::class);
    $this->artisan('talent:demo --check')->assertSuccessful();
    expect($demo->existing())->toBe(0);
    $demo->install(Str::random(24), Str::random(24));
    expect($demo->existing())->toBe(7)
        ->and(Student::withTrashed()->count())->toBe(9)
        ->and(VacancyApplication::distinct()->count('status'))->toBe(5);
    $student = User::whereEmail('student@showcase.test')->firstOrFail();
    $profile = Student::whereUserId($student->id)->firstOrFail();
    expect($profile->avatar)->toStartWith('data:image/jpeg;base64,');
    expect(Vacancy::whereNotNull('logo')->count())->toBe(8);
    expect($profile->projects)->toHaveCount(5);
    foreach ($profile->projects as $project) {
        expect($project['url'])->toStartWith('https://example.com/');
    }
    Storage::disk('local')->assertExists([$profile->resume, $profile->diplomaPath($profile->events[0]['diploma'])]);
    Sanctum::actingAs($student, ['api']);
    $this->getJson('/api/v1/students/dashboard')->assertOk()->assertJsonPath('data.totals.shortlist', 2);
    foreach (['student' => 'approved', 'pending' => 'pending', 'revision' => 'rejected', 'new' => null] as $account => $status) {
        Sanctum::actingAs(User::whereEmail($account.'@showcase.test')->firstOrFail(), ['api']);
        $this->getJson('/api/v1/notifications')->assertOk()->assertJsonPath('permissions.profile_status', $status);
    }
    expect(fn () => $demo->install(Str::random(24), Str::random(24)))->toThrow(RuntimeException::class);
    expect($student->fresh()->password)->toBe($student->password);
    Storage::disk('local')->assertExists($profile->resume);
    $pending = Student::whereModerationStatus('pending')->firstOrFail();
    $pending->moderation_status = 'approved';
    $pending->saveOrFail();
    Mail::assertNothingSent();
    Mail::assertNothingQueued();
});

it('only reuses the blank student on explicit local installation', function () {
    Storage::fake('local');
    $user = new User(['email' => 'student@showcase.test']);
    $user->role = 'student';
    $user->saveOrFail();
    $demo = app(ShowcaseSeeder::class);
    $this->artisan('talent:demo --check')->assertFailed();
    $this->artisan('talent:demo --reuse-student --check')->assertSuccessful();
    expect($user->fresh()->profile)->toBeNull();
    $demo->install(Str::random(24), Str::random(24), true);
    expect($user->fresh()->profile->name)->toBe('Васильева Полина Андреевна')
        ->and($demo->existing())->toBe(7)
        ->and($demo->canReuseStudent())->toBeFalse();
});
