<?php

use App\Modules\Auth\Models\User;
use App\Modules\Notification\Models\Notification;
use App\Modules\Shortlist\Models\Shortlist;
use App\Modules\Student\Models\Student;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Storage::fake('local');
    $this->seed();
    $this->staff = User::where('role', 'staff')->firstOrFail();
    $this->other = User::create(['email' => 'another@mtuci.test']);
    $this->other->role = 'staff';
    $this->other->save();
    $this->student = User::where('role', 'student')->firstOrFail();
});
it('limits the staff profile to its owner and accepts a cropped avatar', function () {
    $url = '/api/v1/auth/account/profile';
    $data = ['first_name' => 'Михаил', 'last_name' => 'Зотов', 'department' => 'Кафедра', 'position' => 'Методист'];
    Sanctum::actingAs($this->student, ['api']);
    $this->postJson($url, $data)->assertForbidden();
    Sanctum::actingAs($this->staff, ['api']);
    $this->postJson($url, $data + ['email' => 'some@mtuci.test'])->assertUnprocessable();
    $this->postJson($url, $data + ['avatar' => UploadedFile::fake()->image('photo.png', 240, 210)])->assertOk()->assertJsonPath('data.name', 'Михаил Зотов');
    expect($this->staff->fresh()->avatar)->toStartWith('data:image/jpeg;base64,');
    $this->postJson($url, $data + ['remove_avatar' => 1])->assertJsonPath('data.avatar', null);
});
it('isolates private subscriptions, inboxes, read markers and moderation alerts', function () {
    $url = '/api/v1/notifications';
    $this->getJson($url)->assertUnauthorized();
    Sanctum::actingAs($this->staff, ['api']);
    $this->postJson("$url/subscribe", ['socket_id' => '123.123', 'channel_name' => 'private-inbox.'.$this->other->id])->assertForbidden();
    $this->postJson("$url/subscribe", ['socket_id' => '123.123', 'channel_name' => 'private-inbox.'.$this->staff->id])->assertOk()->assertJsonStructure(['auth']);
    $student = Student::firstOrFail();
    $student->moderation_status = 'pending';
    $student->save();
    $student->save();
    $id = $this->getJson($url)->assertJsonPath('unread', 1)->assertJsonPath('data.0.path', "/moderation/$student->id")->json('data.0.id');
    Sanctum::actingAs($this->other, ['api']);
    $this->postJson("$url/$id/read")->assertNotFound();
    $this->postJson("$url/read")->assertNoContent();
    $this->getJson($url)->assertJsonPath('unread', 0);
    Sanctum::actingAs($this->staff, ['api']);
    $this->getJson($url)->assertJsonPath('unread', 1);
    $this->postJson("$url/$id/read")->assertNoContent();
    $this->getJson($url)->assertJsonPath('unread', 0);
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson($url)->assertJsonCount(0, 'data');
});
it('shares read only with selected staff, then copies once without hidden profiles', function () {
    $url = '/api/v1/shortlists';
    Sanctum::actingAs($this->staff, ['api']);
    $id = $this->postJson($url, ['title' => 'Программисты', 'company' => 'Кампус', 'ids' => [1, 2]])->json('data.id');
    $this->getJson("$url/recipients?q=another")->assertJsonCount(1, 'data');
    foreach ([$this->student, $this->staff] as $user) {
        $this->postJson("$url/$id/share", ['recipient_id' => $user->id])->assertUnprocessable();
    }
    $this->postJson("$url/$id/share", ['recipient_id' => $this->other->id])->assertNoContent();
    $share = Notification::where('user_id', $this->other->id)->firstOrFail();
    $path = $url.$share->path;
    $this->getJson($path)->assertNotFound();
    Sanctum::actingAs($this->student, ['api']);
    $this->getJson($path)->assertForbidden();
    Sanctum::actingAs($this->other, ['api']);
    $this->patchJson("$url/$id", [])->assertForbidden();
    $this->getJson($path)->assertJsonCount(2, 'data.students');
    Student::whereKey(1)->update(['moderation_status' => 'rejected']);
    $copy = $this->postJson("$path/copy")->assertSuccessful()->assertJsonCount(1, 'data.students')->json('data.id');
    $this->postJson("$path/copy")->assertJsonPath('data.id', $copy);
    Shortlist::findOrFail($id)->delete();
    $this->getJson($path)->assertNotFound();
    $this->getJson($url)->assertJsonPath('data.0.id', $copy);
});
