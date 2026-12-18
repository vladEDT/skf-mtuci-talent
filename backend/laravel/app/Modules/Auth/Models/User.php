<?php

namespace App\Modules\Auth\Models;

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

    protected $hidden = ['password'];

    public function setEmailAttribute(string $email): void
    {
        $this->attributes['email'] = mb_strtolower(trim($email));
    }

    protected static function booted(): void
    {
        self::updating(function (self $user) {
            if ($user->isDirty(['email', 'role'])) {
                $user->password = null;
            }
        });
        self::updated(function (self $u) {
            if ($u->wasChanged(['email', 'role'])) {
                $u->tokens()->delete();
            }
        });
        self::deleting(function (self $u) {
            if ($u->profile()->exists()) {
                throw ValidationException::withMessages(['email' => 'Сначала отвяжите анкету студента.']);
            }
            $u->tokens()->delete();
        });
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Student::class)->withTrashed();
    }
}
