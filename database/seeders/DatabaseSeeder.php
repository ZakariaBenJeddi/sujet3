<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@emsi.ma'],
            [
                'name' => 'Administrateur RH',
                'password' => 'password',
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        );

        $this->call([
            DepartmentSeeder::class,
            EmployeeSeeder::class,
            WorkScheduleSeeder::class,
            LeaveRequestSeeder::class,
            EvaluationSeeder::class,
        ]);
    }
}
