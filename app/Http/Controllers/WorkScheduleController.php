<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkScheduleController extends HrController
{
    public function index(Request $request)
    {
        $employeeId = $request->filled('employee_id') ? (int) $request->query('employee_id') : null;
        $departmentId = $request->filled('department_id') ? (int) $request->query('department_id') : null;

        $schedules = WorkSchedule::query()
            ->with('employee.department')
            ->when($employeeId, fn ($query) => $query->where('employee_id', $employeeId))
            ->when($departmentId, fn ($query) => $query->whereHas(
                'employee',
                fn ($employee) => $employee->where('department_id', $departmentId)
            ))
            ->orderBy('employee_id')
            ->orderBy('day_of_week')
            ->paginate(12)
            ->withQueryString();

        $hours = WorkSchedule::query()
            ->select('employee_id')
            ->selectRaw('SUM(duration_hours) as hours')
            ->when($employeeId, fn ($query) => $query->where('employee_id', $employeeId))
            ->when($departmentId, fn ($query) => $query->whereHas(
                'employee',
                fn ($employee) => $employee->where('department_id', $departmentId)
            ))
            ->groupBy('employee_id')
            ->with('employee:id,first_name,last_name,matricule')
            ->get()
            ->sortBy(fn (WorkSchedule $schedule) => $schedule->employee?->last_name)
            ->values();

        $employees = Employee::query()->orderBy('last_name')->orderBy('first_name')->get();
        $departments = Department::query()->orderBy('name')->get();

        return view('schedules.index', compact(
            'schedules',
            'hours',
            'employees',
            'departments',
            'employeeId',
            'departmentId',
        ));
    }

    public function planning(Request $request)
    {
        $departmentId = $request->filled('department_id') ? (int) $request->query('department_id') : null;

        $employees = Employee::query()
            ->with(['department', 'schedules'])
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $departments = Department::query()->orderBy('name')->get();

        return view('schedules.planning', compact('employees', 'departments', 'departmentId'));
    }

    public function create(Request $request)
    {
        $employees = Employee::query()->orderBy('last_name')->orderBy('first_name')->get();
        $selectedEmployee = $request->integer('employee_id') ?: null;

        return view('schedules.create', compact('employees', 'selectedEmployee'));
    }

    public function store(Request $request)
    {
        WorkSchedule::query()->create($this->validated($request));

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Horaire attribué à l\'employé.');
    }

    public function edit(WorkSchedule $schedule)
    {
        $employees = Employee::query()->orderBy('last_name')->orderBy('first_name')->get();

        return view('schedules.edit', compact('schedule', 'employees'));
    }

    public function update(Request $request, WorkSchedule $schedule)
    {
        $schedule->update($this->validated($request, $schedule));

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Horaire mis à jour.');
    }

    public function destroy(WorkSchedule $schedule)
    {
        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Horaire supprimé.');
    }

    private function validated(Request $request, ?WorkSchedule $schedule = null): array
    {
        return $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'day_of_week' => [
                'required',
                'integer',
                'between:1,7',
                Rule::unique('work_schedules', 'day_of_week')
                    ->where(fn ($query) => $query->where('employee_id', $request->input('employee_id')))
                    ->ignore($schedule),
            ],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'effective_date' => ['required', 'date'],
        ], [
            'day_of_week.unique' => 'Cet employé a déjà un horaire pour ce jour.',
            'end_time.after' => 'L\'heure de fin doit être postérieure à l\'heure de début.',
        ]);
    }
}
