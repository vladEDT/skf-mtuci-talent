<?php

namespace App\Modules\Auth\Models;

use App\Modules\Notification\Actions\Notify;
use App\Modules\Student\Models\Student;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['email'])]
final class User extends Authenticatable
{
    use HasApiTokens;

    protected $casts = ['can_moderate' => 'boolean', 'can_manage_vacancies' => 'boolean'];

    public function canModerate(): bool
    {
        return $this->isStaff() && $this->can_moderate;
    }

    public function managesVacancies(): bool
    {
        return $this->isStaff() && $this->can_manage_vacancies;
    }

    private bool $verifiedEmailChange = false;

    public function changeVerifiedEmail(string $email): void
    {
        $this->verifiedEmailChange = true;
        try {
            $this->email = $email;
            $this->saveOrFail();
        } finally {
            $this->verifiedEmailChange = false;
        }
    }

    protected $hidden = ['password'];

    public function setEmailAttribute(string $email): void
    {
        $this->attributes['email'] = mb_strtolower(trim($email));
    }

    protected static function booted(): void
    {
        self::saving(function (self $user) {
            if (! $user->isStaff()) {
                $user->can_moderate = false;
                $user->can_manage_vacancies = false;
            }
        });
        self::updating(function (self $user) {
            if ($user->isDirty('role') || ($user->isDirty('email') && ! $user->verifiedEmailChange)) {
                $user->password = null;
            }
        });
        self::updated(function (self $u) {
            if ($u->wasChanged(['can_moderate', 'can_manage_vacancies'])) {
                app(Notify::class)->refresh($u->id);
            }
            if ($u->wasChanged(['email', 'role'])) {
                $u->tokens()->delete();
            }
            if ($u->wasChanged('email')) {
                app(Notify::class)->handle($u->id, 'email', 'Почта изменена', 'Теперь для входа используется новый адрес.', '/profile');
            }
            if ($u->wasChanged('password') && $u->password) {
                app(Notify::class)->handle($u->id, 'password', $u->getOriginal('password') ? 'Пароль изменён' : 'Пароль установлен', 'Если это сделали не вы, восстановите доступ через почту.', '/profile');
            }
        });
        self::deleting(function (self $u) {
            if ($u->profile()->exists()) {
                throw ValidationException::withMessages(['email' => 'Сначала отвяжите анкету студента.']);
            }
            $u->tokens()->delete();
        });
    }

    public function hasShowcaseAddress(): bool
    {
        return str_ends_with(strtolower($this->email), '@showcase.test');
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function profileAccess(): array
    {
        $profile = $this->isStaff() ? null : $this->profile;

        return ['profile_id' => $profile?->id, 'archived' => $profile?->trashed() ?? false, 'profile_status' => $profile?->moderation_status, 'profile_reason' => $profile?->moderation_status === 'rejected' ? $profile->moderation_reason : null];
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Student::class)->withTrashed();
    }
}
