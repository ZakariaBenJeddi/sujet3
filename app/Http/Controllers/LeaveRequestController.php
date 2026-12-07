<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Services\LeaveService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LeaveRequestController extends HrController
{
    public function index(Request $request)
    {
        $employeeId = $request->filled('employee_id') ? (int) $request->query('employee_id') : null;
        $status = $request->query('status');

        $leaves = LeaveRequest::query()
            ->with('employee')
            ->when($employeeId, fn ($query) => $query->where('employee_id', $employeeId))
            ->when($status && isset(LeaveRequest::STATUSES[$status]), fn ($query) => $query->where('status', $status))
            ->orderByDesc('requested_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $employees = Employee::query()->orderBy('last_name')->orderBy('first_name')->get();
        $balances = Employee::query()
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name', 'matricule', 'leave_balance']);

        return view('leaves.index', compact('leaves', 'employees', 'balances', 'employeeId', 'status'));
    }

    public function create(Request $request)
    {
        $employees = Employee::query()->where('status', 'actif')->orderBy('last_name')->orderBy('first_name')->get();
        $selectedEmployee = $request->integer('employee_id') ?: null;

        return view('leaves.create', compact('employees', 'selectedEmployee'));
    }

    public function store(Request $request, LeaveService $leaves)
    {
        $data = $this->validated($request);
        $employee = Employee::query()->findOrFail($data['employee_id']);
        $days = $leaves->prepare(
            $employee,
            $data['type'],
            Carbon::parse($data['start_date']),
            Carbon::parse($data['end_date']),
        );

        $leave = LeaveRequest::query()->create([
            ...$data,
            'days_count' => $days,
            'requested_at' => now()->toDateString(),
            'status' => 'en_attente',
        ]);

        return redirect()
            ->route('leaves.show', $leave)
            ->with('success', 'Demande de congé enregistrée. '.$days.' jour(s) ouvré(s) calculé(s).');
    }

    public function show(LeaveRequest $leave)
    {
        $leave->load('employee');

        return view('leaves.show', compact('leave'));
    }

    public function edit(LeaveRequest $leave)
    {
        if ($redirect = $this->pendingOrRedirect($leave)) {
            return $redirect;
        }

        $employees = Employee::query()->orderBy('last_name')->orderBy('first_name')->get();

        return view('leaves.edit', compact('leave', 'employees'));
    }

    public function update(Request $request, LeaveRequest $leave, LeaveService $leaves)
    {
        if ($redirect = $this->pendingOrRedirect($leave)) {
            return $redirect;
        }

        $data = $this->validated($request);
        $employee = Employee::query()->findOrFail($data['employee_id']);
        $days = $leaves->prepare(
            $employee,
            $data['type'],
            Carbon::parse($data['start_date']),
            Carbon::parse($data['end_date']),
            $leave,
        );

        $leave->update([
            ...$data,
            'days_count' => $days,
        ]);

        return redirect()
            ->route('leaves.show', $leave)
            ->with('success', 'Demande mise à jour. '.$days.' jour(s) ouvré(s).');
    }

    public function approve(LeaveRequest $leave, LeaveService $leaves)
    {
        return $this->runAction(
            fn () => $leaves->approve($leave),
            'Demande approuvée. Le solde a été mis à jour si le type de congé le prévoit.',
        );
    }

    public function reject(LeaveRequest $leave, LeaveService $leaves)
    {
        return $this->runAction(
            fn () => $leaves->reject($leave),
            'Demande refusée.',
        );
    }

    public function cancel(LeaveRequest $leave, LeaveService $leaves)
    {
        return $this->runAction(
            fn () => $leaves->cancel($leave),
            'Demande annulée.',
        );
    }

    public function destroy(LeaveRequest $leave, LeaveService $leaves)
    {
        try {
            $leaves->cancel($leave);
        } catch (ValidationException $exception) {
            $message = collect($exception->errors())->flatten()->first() ?? 'Annulation impossible.';

            return redirect()->route('leaves.index')->with('error', $message);
        }

        return redirect()
            ->route('leaves.index')
            ->with('success', 'Demande annulée. L\'historique est conservé.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'type' => ['required', Rule::in(array_keys(LeaveRequest::TYPES))],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'min:10', 'max:2000'],
        ]);
    }

    private function pendingOrRedirect(LeaveRequest $leave): ?RedirectResponse
    {
        if ($leave->status === 'en_attente') {
            return null;
        }

        return redirect()
            ->route('leaves.show', $leave)
            ->with('error', 'Seule une demande en attente peut être modifiée.');
    }

    private function runAction(callable $action, string $success): RedirectResponse
    {
        try {
            $action();
        } catch (ValidationException $exception) {
            $message = collect($exception->errors())->flatten()->first() ?? 'Opération impossible.';

            return back()->with('error', $message);
        }

        return back()->with('success', $success);
    }
}
