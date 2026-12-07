<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Règles métier des congés : jours ouvrés, anti-chevauchement et solde.
 */
class LeaveService
{
    public function workingDays(Carbon $start, Carbon $end): int
    {
        if ($end->copy()->startOfDay()->lt($start->copy()->startOfDay())) {
            return 0;
        }

        $days = 0;
        $cursor = $start->copy()->startOfDay();
        $last = $end->copy()->startOfDay();

        while ($cursor->lte($last)) {
            if ($cursor->isWeekday()) {
                $days++;
            }

            $cursor->addDay();
        }

        return $days;
    }

    public function prepare(Employee $employee, string $type, Carbon $start, Carbon $end, ?LeaveRequest $ignore = null): int
    {
        if ($end->copy()->startOfDay()->lt($start->copy()->startOfDay())) {
            throw ValidationException::withMessages([
                'end_date' => 'La date de fin doit être postérieure ou égale à la date de début.',
            ]);
        }

        $days = $this->workingDays($start, $end);

        if ($days < 1) {
            throw ValidationException::withMessages([
                'start_date' => 'La période sélectionnée ne contient aucun jour ouvré.',
            ]);
        }

        $overlaps = LeaveRequest::query()
            ->where('employee_id', $employee->id)
            ->where('status', 'approuve')
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
            ->whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->exists();

        if ($overlaps) {
            throw ValidationException::withMessages([
                'start_date' => 'Cette période chevauche un congé déjà approuvé pour cet employé.',
            ]);
        }

        if ($this->affectsBalance($type) && $days > (float) $employee->leave_balance) {
            throw ValidationException::withMessages([
                'end_date' => 'Solde insuffisant : '.$this->formatDays($employee->leave_balance).' disponible(s), '.$days.' jour(s) demandé(s).',
            ]);
        }

        return $days;
    }

    public function approve(LeaveRequest $leave): void
    {
        DB::transaction(function () use ($leave) {
            $leave->refresh();

            if ($leave->status !== 'en_attente') {
                throw ValidationException::withMessages([
                    'status' => 'Seule une demande en attente peut être approuvée.',
                ]);
            }

            $employee = Employee::query()->whereKey($leave->employee_id)->lockForUpdate()->firstOrFail();
            $days = $this->prepare(
                $employee,
                $leave->type,
                $leave->start_date->copy(),
                $leave->end_date->copy(),
                $leave,
            );

            if ($this->affectsBalance($leave->type)) {
                $employee->leave_balance = round((float) $employee->leave_balance - $days, 1);
                $employee->save();
            }

            $leave->days_count = $days;
            $leave->status = 'approuve';
            $leave->reviewed_at = now();
            $leave->save();
        });
    }

    public function reject(LeaveRequest $leave): void
    {
        if ($leave->status !== 'en_attente') {
            throw ValidationException::withMessages([
                'status' => 'Seule une demande en attente peut être refusée.',
            ]);
        }

        $leave->update([
            'status' => 'refuse',
            'reviewed_at' => now(),
        ]);
    }

    public function cancel(LeaveRequest $leave): void
    {
        DB::transaction(function () use ($leave) {
            $leave->refresh();

            if (! in_array($leave->status, ['en_attente', 'approuve'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Cette demande ne peut plus être annulée.',
                ]);
            }

            if ($leave->status === 'approuve' && $this->affectsBalance($leave->type)) {
                $employee = Employee::query()->whereKey($leave->employee_id)->lockForUpdate()->firstOrFail();
                $employee->leave_balance = round((float) $employee->leave_balance + (float) $leave->days_count, 1);
                $employee->save();
            }

            $leave->status = 'annule';
            $leave->reviewed_at = now();
            $leave->save();
        });
    }

    public function affectsBalance(string $type): bool
    {
        return in_array($type, LeaveRequest::BALANCE_TYPES, true);
    }

    private function formatDays(mixed $value): string
    {
        return rtrim(rtrim(number_format((float) $value, 1, ',', ' '), '0'), ',');
    }
}
