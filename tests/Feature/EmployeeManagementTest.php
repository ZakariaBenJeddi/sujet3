<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/employees')->assertRedirect('/login');
    }

    public function test_hr_modules_persist_and_enforce_leave_rules(): void
    {
        $this->seed();

        $user = User::query()->where('email', 'admin@emsi.ma')->firstOrFail();
        $employee = Employee::query()->where('matricule', 'EMP001')->firstOrFail();
        $balance = (float) $employee->leave_balance;

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tableau de bord')
            ->assertSee('Amina');

        foreach ([
            'employees.index',
            'employees.create',
            'employees.show',
            'schedules.index',
            'schedules.planning',
            'schedules.create',
            'leaves.index',
            'leaves.create',
            'evaluations.index',
            'evaluations.create',
            'departments.index',
        ] as $route) {
            $parameters = $route === 'employees.show' ? $employee : [];
            $this->actingAs($user)->get(route($route, $parameters))->assertOk();
        }

        $this->actingAs($user)->post(route('schedules.store'), [
            'employee_id' => $employee->id,
            'day_of_week' => 7,
            'start_time' => '10:00',
            'end_time' => '12:30',
            'effective_date' => '2026-01-05',
        ])->assertRedirect(route('schedules.index'));

        $this->assertDatabaseHas('work_schedules', [
            'employee_id' => $employee->id,
            'day_of_week' => 7,
            'duration_hours' => 2.5,
        ]);

        $this->actingAs($user)
            ->post(route('leaves.store'), [
                'employee_id' => $employee->id,
                'type' => 'annuel',
                'start_date' => '2026-03-04',
                'end_date' => '2026-03-04',
                'reason' => 'Cette période chevauche un congé déjà validé.',
            ])
            ->assertSessionHasErrors('start_date');

        $this->actingAs($user)
            ->post(route('leaves.store'), [
                'employee_id' => $employee->id,
                'type' => 'annuel',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-02',
                'reason' => 'Congé de fin d\'année complémentaire.',
            ])
            ->assertRedirect();

        $leave = $employee->leaveRequests()->whereDate('start_date', '2026-12-01')->firstOrFail();
        $this->assertSame('2.0', number_format((float) $leave->days_count, 1, '.', ''));

        $this->actingAs($user)
            ->post(route('leaves.approve', $leave))
            ->assertRedirect();

        $this->assertSame('approuve', $leave->fresh()->status);
        $this->assertEquals($balance - 2, (float) $employee->fresh()->leave_balance);

        $this->actingAs($user)
            ->post(route('leaves.store'), [
                'employee_id' => $employee->id,
                'type' => 'annuel',
                'start_date' => '2026-12-02',
                'end_date' => '2026-12-02',
                'reason' => 'Deuxième demande sur la même journée.',
            ])
            ->assertSessionHasErrors('start_date');

        $this->actingAs($user)
            ->post(route('employees.store'), [
                'matricule' => 'EMP099',
                'last_name' => 'Testeur',
                'first_name' => 'Yassine',
                'email' => 'yassine.testeur@entreprise.ma',
                'phone' => '0600000099',
                'address' => '1 rue du Test, Casablanca',
                'gender' => 'homme',
                'birth_date' => '1999-01-15',
                'hire_date' => '2024-02-01',
                'position' => 'Analyste',
                'department_id' => $employee->department_id,
                'salary' => 10000,
                'status' => 'actif',
                'leave_balance' => 18,
            ])
            ->assertRedirect();

        $created = Employee::query()->where('matricule', 'EMP099')->firstOrFail();

        $this->actingAs($user)
            ->get(route('employees.index', ['q' => 'Yassine']))
            ->assertOk()
            ->assertSee('EMP099');

        $this->actingAs($user)
            ->delete(route('employees.destroy', $created))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', ['matricule' => 'EMP099']);

        $this->actingAs($user)
            ->post(route('evaluations.store'), [
                'employee_id' => $employee->id,
                'evaluator_name' => 'Jury POD',
                'evaluation_date' => '2026-12-01',
                'work_quality' => 14,
                'productivity' => 16,
                'punctuality' => 18,
                'teamwork' => 12,
                'comments' => 'Évaluation de contrôle du calcul de la moyenne.',
                'recommendations' => 'RAS',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('evaluations', [
            'employee_id' => $employee->id,
            'evaluator_name' => 'Jury POD',
            'global_score' => 15,
        ]);
    }
}
