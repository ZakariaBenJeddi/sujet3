<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Evaluation;
use Illuminate\Http\Request;

class EvaluationController extends HrController
{
    public function index(Request $request)
    {
        $employeeId = $request->filled('employee_id') ? (int) $request->query('employee_id') : null;
        $search = trim((string) $request->query('q', ''));

        $evaluations = Evaluation::query()
            ->with('employee')
            ->when($employeeId, fn ($query) => $query->where('employee_id', $employeeId))
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('employee', function ($employee) use ($search) {
                    $employee->where('last_name', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('matricule', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('evaluation_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $employees = Employee::query()->orderBy('last_name')->orderBy('first_name')->get();

        return view('evaluations.index', compact('evaluations', 'employees', 'employeeId', 'search'));
    }

    public function create(Request $request)
    {
        $employees = Employee::query()->orderBy('last_name')->orderBy('first_name')->get();
        $selectedEmployee = $request->integer('employee_id') ?: null;

        return view('evaluations.create', compact('employees', 'selectedEmployee'));
    }

    public function store(Request $request)
    {
        $evaluation = Evaluation::query()->create($this->validated($request));

        return redirect()
            ->route('evaluations.show', $evaluation)
            ->with('success', 'Évaluation enregistrée. Note globale : '.$evaluation->global_score.'/20.');
    }

    public function show(Evaluation $evaluation)
    {
        $evaluation->load('employee');
        $history = Evaluation::query()
            ->where('employee_id', $evaluation->employee_id)
            ->orderByDesc('evaluation_date')
            ->get();

        return view('evaluations.show', compact('evaluation', 'history'));
    }

    public function edit(Evaluation $evaluation)
    {
        $employees = Employee::query()->orderBy('last_name')->orderBy('first_name')->get();

        return view('evaluations.edit', compact('evaluation', 'employees'));
    }

    public function update(Request $request, Evaluation $evaluation)
    {
        $evaluation->update($this->validated($request));

        return redirect()
            ->route('evaluations.show', $evaluation)
            ->with('success', 'Évaluation mise à jour. Note globale : '.$evaluation->global_score.'/20.');
    }

    public function destroy(Evaluation $evaluation)
    {
        $evaluation->delete();

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'Évaluation supprimée.');
    }

    private function validated(Request $request): array
    {
        $score = ['required', 'numeric', 'min:0', 'max:20'];

        return $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'evaluator_name' => ['required', 'string', 'max:150'],
            'evaluation_date' => ['required', 'date', 'before_or_equal:today'],
            'work_quality' => $score,
            'productivity' => $score,
            'punctuality' => $score,
            'teamwork' => $score,
            'comments' => ['required', 'string', 'min:10', 'max:2000'],
            'recommendations' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
