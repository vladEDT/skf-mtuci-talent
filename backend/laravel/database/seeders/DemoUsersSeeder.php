<?php

namespace Database\Seeders;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use Illuminate\Database\Seeder;

final class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $staff = User::firstOrNew(['email' => 'staff@mtuci.test']);
        if (! $staff->exists) {
            $staff->role = 'staff';
            $staff->can_moderate = true;
            $staff->can_manage_vacancies = true;
            $staff->first_name = 'Мария';
            $staff->last_name = 'Соколова';
            $staff->position = 'Специалист';
            $staff->department = 'Центр карьеры';
            $staff->save();
        }
        $user = User::firstOrCreate(['email' => 'student@mtuci.test']);
        if (! $user->profile()->exists()) {
            Student::where('resume', 'resumes/demo-0.pdf')->whereNull('user_id')->update(['user_id' => $user->id]);
        }
    }
}
