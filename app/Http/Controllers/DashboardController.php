<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Evaluation;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends HrController
{
    public function index()
    {
        $stats = [
            'employees' => Employee::query()->count(),
            'active' => Employee::query()->where('status', 'actif')->count(),
            'inactive' => Employee::query()->where('status', 'inactif')->count(),
            'departments' => Department::query()->count(),
            'pending_leaves' => LeaveRequest::query()->where('status', 'en_attente')->count(),
            'approved_leaves' => LeaveRequest::query()->where('status', 'approuve')->count(),
            'average_score' => Evaluation::query()->avg('global_score'),
        ];

        $departments = Department::query()
            ->withCount('employees')
            ->orderBy('name')
            ->get();

        $leaveEvolution = LeaveRequest::query()
            ->orderBy('requested_at')
            ->get(['requested_at'])
            ->groupBy(fn (LeaveRequest $leave) => $leave->requested_at->format('Y-m'))
            ->map(fn (Collection $group, string $period) => [
                'label' => Carbon::createFromFormat('Y-m-d', $period.'-01')->translatedFormat('M Y'),
                'total' => $group->count(),
            ])
            ->values();

        $evaluationAverages = Employee::query()
            ->withAvg('evaluations', 'global_score')
            ->whereHas('evaluations')
            ->orderBy('last_name')
            ->get()
            ->map(fn (Employee $employee) => [
                'label' => $employee->first_name.' '.mb_strtoupper(mb_substr($employee->last_name, 0, 1)).'.',
                'value' => round((float) $employee->evaluations_avg_global_score, 2),
            ])
            ->values();

        $recentLeaves = LeaveRequest::query()
            ->with('employee')
            ->latest('requested_at')
            ->latest('id')
            ->limit(6)
            ->get();

        $charts = [
            'departments' => [
                'labels' => $departments->pluck('name')->all(),
                'values' => $departments->pluck('employees_count')->map(fn ($count) => (int) $count)->all(),
            ],
            'statuses' => [
                'labels' => ['Actifs', 'Inactifs'],
                'values' => [$stats['active'], $stats['inactive']],
            ],
            'leaves' => [
                'labels' => $leaveEvolution->pluck('label')->all(),
                'values' => $leaveEvolution->pluck('total')->all(),
            ],
            'evaluations' => [
                'labels' => $evaluationAverages->pluck('label')->all(),
                'values' => $evaluationAverages->pluck('value')->all(),
            ],
        ];

        return view('dashboard', compact('stats', 'charts', 'recentLeaves'));
    }
}
