<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Services\LeaveService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LeaveRequestSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(LeaveService::class);

        $rows = [
            ['EMP001', 'annuel', '2026-03-02', '2026-03-06', 'Congé annuel pour convenances personnelles.', 'approuve', '2026-02-10'],
            ['EMP001', 'annuel', '2026-12-14', '2026-12-18', 'Fermeture de fin d\'année demandée.', 'en_attente', '2026-11-20'],
            ['EMP002', 'maladie', '2026-01-12', '2026-01-13', 'Arrêt de travail transmis par le médecin.', 'approuve', '2026-01-12'],
            ['EMP002', 'annuel', '2026-06-01', '2026-06-05', 'Demande de congé d\'été refusée pour charge de projet.', 'refuse', '2026-05-04'],
            ['EMP003', 'annuel', '2026-07-06', '2026-07-17', 'Congé annuel d\'été.', 'approuve', '2026-05-18'],
            ['EMP003', 'annuel', '2026-09-07', '2026-09-11', 'Demande retirée par la salariée.', 'annule', '2026-08-12'],
            ['EMP004', 'exceptionnel', '2026-12-21', '2026-12-23', 'Déplacement familial urgent.', 'en_attente', '2026-12-01'],
            ['EMP005', 'annuel', '2026-04-06', '2026-04-10', 'Congé annuel de printemps.', 'approuve', '2026-03-09'],
            ['EMP005', 'sans_solde', '2026-09-14', '2026-09-15', 'Absence personnelle sans solde.', 'approuve', '2026-09-01'],
            ['EMP006', 'maladie', '2026-02-02', '2026-02-03', 'Justificatif incomplet, demande refusée.', 'refuse', '2026-02-02'],
            ['EMP007', 'maternite', '2026-11-02', '2026-11-13', 'Première période de congé maternité.', 'en_attente', '2026-10-06'],
            ['EMP008', 'annuel', '2026-05-04', '2026-05-08', 'Congé annuel.', 'approuve', '2026-04-02'],
            ['EMP010', 'annuel', '2026-08-03', '2026-08-07', 'Demande annulée avant décision.', 'annule', '2026-07-15'],
            ['EMP011', 'exceptionnel', '2026-10-05', '2026-10-07', 'Mariage d\'un proche.', 'approuve', '2026-09-20'],
        ];

        foreach ($rows as [$matricule, $type, $start, $end, $reason, $status, $requestedAt]) {
            $employee = Employee::query()->where('matricule', $matricule)->firstOrFail();
            $startDate = Carbon::parse($start);
            $endDate = Carbon::parse($end);

            $leave = LeaveRequest::query()->create([
                'employee_id' => $employee->id,
                'type' => $type,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'days_count' => $service->workingDays($startDate, $endDate),
                'reason' => $reason,
                'requested_at' => $requestedAt,
                'status' => 'en_attente',
            ]);

            if ($status === 'approuve') {
                $service->approve($leave->fresh());
            } elseif ($status === 'refuse') {
                $service->reject($leave->fresh());
            } elseif ($status === 'annule') {
                $service->cancel($leave->fresh());
            }
        }
    }
}
