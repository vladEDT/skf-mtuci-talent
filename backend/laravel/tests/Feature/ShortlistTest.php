<?php

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use PhpOffice\PhpSpreadsheet\IOFactory;

beforeEach(function () {
    Storage::fake('local');
    $this->seed();
    $this->staff = User::where('role', 'staff')->firstOrFail();
    $this->payload = ['company' => 'МТУСИ', 'title' => 'Стажировка', 'ids' => [1, 2]];
});
it('keeps company lists private and excludes archived candidates', function () {
    $url = '/api/v1/shortlists';
    $this->getJson($url)->assertUnauthorized();
    Sanctum::actingAs(User::where('role', 'student')->firstOrFail(), ['api']);
    $this->postJson($url, $this->payload)->assertForbidden();
    $this->postJson('/api/v1/students/export', ['ids' => [1]])->assertForbidden();
    Sanctum::actingAs($this->staff, ['api']);
    $id = $this->postJson($url, $this->payload)->assertCreated()->json('data.id');
    $this->postJson("$url/$id/students", ['ids' => [1, 3]])->assertOk()->assertJsonCount(3, 'data.students');
    $this->patchJson("$url/$id", ['company' => 'А', 'title' => 'Дизайн'])->assertOk()->assertJsonPath('data.title', 'Дизайн');
    $other = User::create(['email' => 'other@mtuci.test']);
    $other->role = 'staff';
    $other->save();
    Sanctum::actingAs($other, ['api']);
    $this->getJson($url)->assertJsonCount(0, 'data');
    $this->deleteJson("$url/$id")->assertForbidden();
    $this->postJson("$url/$id/students", ['ids' => [4]])->assertForbidden();
    Sanctum::actingAs($this->staff, ['api']);
    $this->deleteJson("$url/$id/students/2")->assertNoContent();
    Student::findOrFail(1)->delete();
    $this->getJson($url)->assertJsonCount(1, 'data.0.students');
    $this->postJson('/api/v1/students/export', ['ids' => [1]])->assertUnprocessable();
    $this->deleteJson("$url/$id")->assertNoContent();
    $this->assertDatabaseCount('shortlist_student', 0);
});
it('exports only requested students in order with literal text and numeric courses', function () {
    Sanctum::actingAs($this->staff, ['api']);
    Student::whereKey(3)->update(['name' => '=1+1']);
    $response = $this->postJson('/api/v1/students/export', ['ids' => [3, 1]])->assertOk()->assertDownload('students.xlsx');
    $file = tempnam(sys_get_temp_dir(), 'xlsx');
    try {
        file_put_contents($file, $response->streamedContent());
        $sheet = IOFactory::load($file)->getActiveSheet();
        expect($sheet->getHighestDataRow())->toBe(3)
            ->and($sheet->getCell('A2')->getDataType())->toBe('s')
            ->and($sheet->getCell('A2')->getValue())->toBe('=1+1')
            ->and($sheet->getCell('A3')->getValue())->toBe(Student::find(1)->name)
            ->and($sheet->getCell('C3')->getDataType())->toBe('n');
    } finally {
        unlink($file);
    }
});
