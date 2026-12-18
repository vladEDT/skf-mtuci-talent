<?php

namespace App\Modules\Auth\Http\Controllers;

use App\Modules\Auth\Actions\IssueTokenPair;
use App\Modules\Auth\Actions\LoginCode;
use App\Modules\Auth\Actions\PasswordLogin;
use App\Modules\Auth\Actions\RefreshTokenPair;
use App\Modules\Auth\Actions\RevokeSession;
use App\Modules\Auth\Actions\SetPassword;
use App\Modules\Auth\Enums\CodePurpose;
use App\Modules\Auth\Http\Requests\SetPasswordRequest;
use App\Modules\Auth\Http\Resources\TokenPairResource;
use App\Modules\Auth\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

final class SessionController
{
    private function account(User $user): array
    {
        $profile = $user->profile;

        return ['email' => $user->email, 'role' => $user->role, 'profile_id' => $profile?->id, 'archived' => $profile?->trashed() ?? false];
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
