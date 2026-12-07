<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\WorkSchedule;
use Illuminate\Database\Seeder;

class WorkScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $hoursByDepartment = [
            'Ressources Humaines' => ['09:00', '17:00'],
            'Informatique' => ['09:00', '17:30'],
            'Finance et comptabilité' => ['08:30', '16:30'],
            'Marketing' => ['08:30', '17:00'],
            'Commercial' => ['08:30', '17:00'],
        ];

        $skipDays = [
            'EMP007' => [4, 5],
        ];

        $employees = Employee::query()->with('department')->where('status', 'actif')->get();

        foreach ($employees as $employee) {
            [$start, $end] = $hoursByDepartment[$employee->department->name];
            $excluded = $skipDays[$employee->matricule] ?? [];

            foreach (range(1, 5) as $day) {
                if (in_array($day, $excluded, true)) {
                    continue;
                }

                WorkSchedule::query()->create([
                    'employee_id' => $employee->id,
                    'day_of_week' => $day,
                    'start_time' => $start,
                    'end_time' => $end,
                    'effective_date' => '2026-01-05',
                ]);
            }
        }

        foreach (['EMP005', 'EMP011'] as $matricule) {
            $employee = Employee::query()->where('matricule', $matricule)->firstOrFail();

            WorkSchedule::query()->create([
                'employee_id' => $employee->id,
                'day_of_week' => 6,
                'start_time' => '09:00',
                'end_time' => '13:00',
                'effective_date' => '2026-01-05',
            ]);
        }
    }
}
