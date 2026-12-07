<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends HrController
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $departmentId = $request->filled('department_id') ? (int) $request->query('department_id') : null;
        $status = $request->query('status');

        $employees = Employee::query()
            ->with('department')
            ->filter($search !== '' ? $search : null, $departmentId, $status ?: null)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        $departments = Department::query()->orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments', 'search', 'departmentId', 'status'));
    }

    public function create()
    {
        $departments = Department::query()->orderBy('name')->get();
        $suggestedMatricule = $this->suggestedMatricule();

        return view('employees.create', compact('departments', 'suggestedMatricule'));
    }

    public function store(Request $request)
    {
        $employee = Employee::query()->create($this->validated($request));

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Employé ajouté avec succès.');
    }

    public function show(Employee $employee)
    {
        $employee->load([
            'department',
            'schedules' => fn ($query) => $query->orderBy('day_of_week'),
            'leaveRequests' => fn ($query) => $query->orderByDesc('start_date'),
            'evaluations' => fn ($query) => $query->orderByDesc('evaluation_date'),
        ]);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::query()->orderBy('name')->get();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $employee->update($this->validated($request, $employee));

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Informations de l\'employé mises à jour.');
    }

    public function destroy(Employee $employee)
    {
        try {
            $name = $employee->full_name;
            $employee->delete();
        } catch (QueryException) {
            return back()->with('error', 'Impossible de supprimer cet employé.');
        }

        return redirect()
            ->route('employees.index')
            ->with('success', "L'employé {$name} a été supprimé.");
    }

    private function validated(Request $request, ?Employee $employee = null): array
    {
        return $request->validate([
            'matricule' => ['required', 'string', 'max:20', Rule::unique('employees', 'matricule')->ignore($employee)],
            'last_name' => ['required', 'string', 'max:80'],
            'first_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150', Rule::unique('employees', 'email')->ignore($employee)],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(array_keys(Employee::GENDERS))],
            'birth_date' => ['required', 'date', 'before:today'],
            'hire_date' => ['required', 'date', 'after:birth_date', 'before_or_equal:today'],
            'position' => ['required', 'string', 'max:120'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'salary' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'status' => ['required', Rule::in(array_keys(Employee::STATUSES))],
            'leave_balance' => ['required', 'numeric', 'min:0', 'max:365'],
        ]);
    }

    private function suggestedMatricule(): string
    {
        $max = Employee::query()->pluck('matricule')->map(function (string $matricule) {
            return (int) preg_replace('/\D/', '', $matricule);
        })->max();

        return 'EMP'.str_pad((string) (($max ?? 0) + 1), 3, '0', STR_PAD_LEFT);
    }
}
