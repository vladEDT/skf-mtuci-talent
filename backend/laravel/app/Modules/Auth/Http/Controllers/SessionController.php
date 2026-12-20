<?php

namespace App\Modules\Auth\Http\Controllers;

use App\Modules\Auth\Actions\ChangeEmail;
use App\Modules\Auth\Actions\IssueTokenPair;
use App\Modules\Auth\Actions\LoginCode;
use App\Modules\Auth\Actions\PasswordLogin;
use App\Modules\Auth\Actions\RefreshTokenPair;
use App\Modules\Auth\Actions\RevokeSession;
use App\Modules\Auth\Actions\SaveStaffProfile;
use App\Modules\Auth\Actions\SetPassword;
use App\Modules\Auth\Enums\CodePurpose;
use App\Modules\Auth\Http\Requests\ChangeEmailRequest;
use App\Modules\Auth\Http\Requests\SetPasswordRequest;
use App\Modules\Auth\Http\Requests\StaffProfileRequest;
use App\Modules\Auth\Http\Resources\TokenPairResource;
use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\ModerationSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

final class SessionController
{
    private function account(User $user): array
    {
        $profile = $user->profile;

        return ['id' => $user->id, 'name' => $user->isStaff() ? trim($user->first_name.' '.$user->last_name) : $profile?->name, 'avatar' => $user->isStaff() ? $user->avatar : $profile?->avatar,
            'first_name' => $user->first_name, 'last_name' => $user->last_name, 'position' => $user->position, 'department' => $user->department, 'has_password' => filled($user->password), 'email' => $user->email, 'role' => $user->role, 'show_vacancies' => ModerationSetting::showVacancies(), 'can_moderate' => $user->canModerate(), 'can_manage_vacancies' => $user->managesVacancies()] + $user->profileAccess();
    }

    public function staffProfile(StaffProfileRequest $request, SaveStaffProfile $save): JsonResponse
    {
        $save->handle($request->user(), $request->validated());

        return $this->me($request);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->account($request->user())])->header('Cache-Control', 'private, no-store');
    }

    public function send(Request $request, LoginCode $codes): JsonResponse
    {
        $data = $request->validate(['email' => 'required|email|max:254', 'role' => 'prohibited']);
        $codes->send(mb_strtolower($data['email']));

        return response()->json(['sent' => true]);
    }

    public function verify(Request $request, LoginCode $codes, IssueTokenPair $issue): JsonResponse
    {
        $data = $request->validate(['email' => 'required|email|max:254', 'code' => 'required|digits:6', 'role' => 'prohibited']);
        $email = mb_strtolower($data['email']);
        $codes->consume($email, $data['code']);
        $user = User::firstOrCreate(['email' => $email])->refresh();

        return $this->authenticated($user, $issue);
    }

    public function password(Request $request, PasswordLogin $login, IssueTokenPair $issue): JsonResponse
    {
        $data = $request->validate(['email' => 'required|email|max:254', 'password' => 'required|string|max:72', 'role' => 'prohibited']);

        return DB::transaction(fn () => $this->authenticated($login->handle(mb_strtolower($data['email']), $data['password']), $issue));
    }

    public function passwordCode(Request $request, LoginCode $codes): Response
    {
        $data = $request->validate(['email' => 'required|email|max:254', 'role' => 'prohibited']);
        $codes->send(mb_strtolower($data['email']), CodePurpose::Password);

        return response()->noContent();
    }

    public function resetPassword(SetPasswordRequest $request, SetPassword $reset): Response
    {
        $data = $request->validated();
        $reset->handle(mb_strtolower($data['email']), $data['code'], $data['password']);

        return response()->noContent();
    }

    public function accountPassword(SetPasswordRequest $request, SetPassword $reset, IssueTokenPair $issue): JsonResponse
    {
        $actor = $request->user();
        $data = $request->validated();
        abort_unless(mb_strtolower($data['email']) === $actor->email, 403);

        return DB::transaction(function () use ($actor, $data, $reset, $issue) {
            $user = User::whereKey($actor->id)->where('email', $actor->email)->lockForUpdate()->firstOrFail();
            $reset->handle($user->email, $data['code'], $data['password']);

            return $this->authenticated($user->refresh(), $issue);
        });
    }

    public function emailCode(ChangeEmailRequest $request, ChangeEmail $change): Response
    {
        $change->handle($request->user(), $request->validated('email'), $request->validated('password'));

        return response()->noContent();
    }

    public function changeEmail(ChangeEmailRequest $request, ChangeEmail $change, IssueTokenPair $issue): JsonResponse
    {
        return DB::transaction(function () use ($request, $change, $issue) {
            $user = $request->user();
            $change->handle($user, $request->validated('email'), $request->validated('password'), $request->validated('code'));

            return $this->authenticated($user->refresh(), $issue);
        });
    }

    private function authenticated(User $user, IssueTokenPair $issue): JsonResponse
    {
        return response()->json(['user' => $this->account($user), 'tokens' => new TokenPairResource($issue->handle($user))])->header('Cache-Control', 'private, no-store');
    }

    private function token(Request $request): string
    {
        return $request->validate(['refresh_token' => ['required', 'string', 'max:256', 'regex:/^[0-9]{1,18}[|][a-zA-Z0-9]+$/']])['refresh_token'];
    }

    public function refresh(Request $request, RefreshTokenPair $refresh): JsonResponse
    {
        return response()->json(['data' => new TokenPairResource($refresh->handle($this->token($request)))])->header('Cache-Control', 'private, no-store');
    }

    public function logout(Request $request, RevokeSession $revoke): Response
    {
        $revoke->handle($this->token($request));

        return response()->noContent();
    }
}
