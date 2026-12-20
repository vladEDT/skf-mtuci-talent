<?php

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\ModerationSetting;
use App\Modules\Student\Models\Student;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->withoutDefer();
    Storage::fake('local');
    config(['talent.frontend_url' => 'https://campus.test/']);
    $this->seed();
    $this->messages = fn () => Mail::mailer()->getSymfonyTransport()->messages();
});

it('renders a single copyable code in html and plain text', function ($path, $title) {
    $this->postJson('/api/v1/auth/'.$path, ['email' => 'login@mtuci.test'])->assertSuccessful();
    $message = ($this->messages)()->sole()->getOriginalMessage();
    expect(preg_match('/\b\d{6}\b/', $message->getTextBody(), $match))->toBe(1);
    expect($message->getHtmlBody())->toContain($title, '5 минут', 'cid:', '>'.$match[0].'<')
        ->and($message->getTextBody())->toContain($title, '5 минут')
        ->and($message->getSubject())->not->toContain($match[0]);
})->with([['code', 'Код для входа'], ['password/code', 'Код для установки пароля']]);

it('notifies only the owner once per decision and escapes reviewer input', function () {
    Sanctum::actingAs(User::where('role', 'staff')->firstOrFail(), ['api']);
    $student = Student::whereNotNull('user_id')->firstOrFail();
    $student->moderation_status = 'pending';
    $student->save();
    expect(($this->messages)()->sole()->getOriginalMessage()->getTo()[0]->getAddress())->toBe('staff@mtuci.test');
    Mail::mailer()->getSymfonyTransport()->flush();
    $url = '/api/v1/students/moderation/'.$student->id;
    $reason = "Уточните группу <БПИ> & курс.\nЗамените резюме.";
    $this->postJson($url, ['revision' => $student->revision, 'status' => 'rejected', 'reason' => $reason])->assertNoContent();
    $mail = ($this->messages)()->sole()->getOriginalMessage();
    expect($mail->getTo()[0]->getAddress())->toBe($student->owner->email)
        ->and($mail->getHtmlBody())->toContain('Профиль отклонён', '&lt;БПИ&gt; &amp; курс.', 'Замените резюме.', 'https://campus.test/profile')->not->toContain('<БПИ>')
        ->and($mail->getTextBody())->toContain($reason);
    $student->refresh();
    $student->name = 'Анна';
    $student->save();
    expect(($this->messages)())->toHaveCount(1);
    $this->postJson($url, ['revision' => $student->revision, 'status' => 'approved'])->assertNoContent();
    expect(($this->messages)())->toHaveCount(2);
    $mail = ($this->messages)()->last()->getOriginalMessage();
    expect($mail->getHtmlBody())->toContain('Профиль подтверждён', 'https://campus.test/profile')->not->toContain('Уточните группу')
        ->and($mail->getTextBody())->toContain('Профиль подтверждён');
});

it('does not send decisions from rolled back transactions', function () {
    DB::beginTransaction();
    $student = Student::whereNotNull('user_id')->firstOrFail();
    $student->moderation_status = 'rejected';
    $student->moderation_reason = 'Тест';
    $student->save();
    DB::rollBack();
    expect(($this->messages)())->toHaveCount(0);
});

it('mails only authorized reviewers privately when a profile enters the queue', function () {
    $limited = User::create(['email' => 'limited@mtuci.test']);
    $limited->role = 'staff';
    $limited->save();
    $staff = User::create(['email' => 'reviewer@mtuci.test']);
    $staff->role = 'staff';
    $staff->can_moderate = true;
    $staff->save();
    $owner = User::create(['email' => 'author@mtuci.test']);
    Sanctum::actingAs($owner, ['api']);
    $fields = ['name' => 'Тестовая анкета', 'study_group' => 'Т-21', 'course' => 2, 'program' => 'Программирование', 'skills' => ['Go']];
    $resume = UploadedFile::fake()->createWithContent('cv.pdf', file_get_contents(database_path('seeders/pdf/0.pdf')));
    $id = $this->postJson('/api/v1/students', $fields + ['resume' => $resume])->assertCreated()->json('data.id');
    $messages = ($this->messages)();
    expect($messages)->toHaveCount(2);
    $addresses = [];
    foreach ($messages as $sent) {
        $mail = $sent->getOriginalMessage();
        $addresses[] = $mail->getTo()[0]->getAddress();
        expect($mail->getTo())->toHaveCount(1)
            ->and($mail->getCc())->toBeEmpty()
            ->and($mail->getHtmlBody())->toContain('Перейти к проверке', 'href="https://campus.test/moderation/'.$id.'"', 'cid:')->not->toContain($owner->email)
            ->and($mail->getTextBody())->toContain("https://campus.test/moderation/$id");
    }
    expect($addresses)->toEqualCanonicalizing(['staff@mtuci.test', $staff->email]);
    $this->putJson("/api/v1/students/$id", $fields)->assertOk();
    expect(($this->messages)())->toHaveCount(2);
    $student = Student::findOrFail($id);
    $student->moderation_status = 'rejected';
    $student->moderation_reason = 'Уточните курс';
    $student->save();
    Mail::mailer()->getSymfonyTransport()->flush();
    $this->putJson("/api/v1/students/$id", $fields)->assertOk();
    expect(($this->messages)())->toHaveCount(2);
});

it('skips staff messages on rollback and with automatic approval', function () {
    $student = Student::whereNotNull('user_id')->firstOrFail();
    DB::beginTransaction();
    $student->moderation_status = 'pending';
    $student->save();
    DB::rollBack();
    expect(($this->messages)())->toBeEmpty();
    ModerationSetting::query()->update(['enabled' => false]);
    $student->refresh();
    $student->moderation_status = 'pending';
    $student->save();
    expect(($this->messages)())->toBeEmpty();
});
