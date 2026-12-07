<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Evaluation;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['EMP001', '2026-03-20', 'Salma Bennouna', 16, 15, 18, 17, 'Travail soigné, dossiers du personnel tenus à jour.', 'Confier le tutorat des nouvelles recrues.'],
            ['EMP001', '2026-09-18', 'Salma Bennouna', 17, 16, 18, 18, 'Progression nette sur le second semestre.', 'Préparer une évolution vers responsable adjointe.'],
            ['EMP002', '2026-06-12', 'Karim El Idrissi', 15, 17, 14, 16, 'Bon niveau technique, retards occasionnels le matin.', 'Stabiliser les horaires de présence.'],
            ['EMP003', '2026-05-22', 'Salma Bennouna', 18, 17, 19, 16, 'Clôtures mensuelles tenues sans écart significatif.', 'Aucune action corrective.'],
            ['EMP004', '2026-04-15', 'Karim El Idrissi', 14, 15, 16, 17, 'Campagnes livrées dans les délais convenus.', 'Renforcer le suivi des indicateurs de campagne.'],
            ['EMP005', '2026-07-09', 'Salma Bennouna', 13, 16, 12, 15, 'Résultats commerciaux corrects, ponctualité à améliorer.', 'Mettre en place un point hebdomadaire sur les rendez-vous.'],
            ['EMP006', '2026-02-27', 'Karim El Idrissi', 16, 15, 17, 14, 'Infrastructure stable sur la période.', 'Documenter les procédures de sauvegarde.'],
            ['EMP006', '2026-10-08', 'Karim El Idrissi', 17, 16, 18, 16, 'Meilleure coordination avec l\'équipe projet.', 'Maintenir le rythme de documentation.'],
            ['EMP008', '2026-08-21', 'Salma Bennouna', 15, 14, 16, 15, 'Analyses utiles, parfois remises tardivement.', 'Anticiper le calendrier de reporting.'],
            ['EMP010', '2026-11-06', 'Karim El Idrissi', 18, 18, 17, 17, 'Excellent niveau de qualité logicielle.', 'Proposer un rôle de référent technique.'],
            ['EMP011', '2026-09-03', 'Salma Bennouna', 16, 17, 15, 18, 'Bonne animation de l\'équipe commerciale.', 'Formaliser le plan de prospection du trimestre.'],
            ['EMP012', '2025-11-14', 'Karim El Idrissi', 11, 12, 10, 13, 'Objectifs non atteints avant la mise en inactivité.', 'Accompagnement déjà clos.'],
        ];

        foreach ($rows as [$matricule, $date, $evaluator, $quality, $productivity, $punctuality, $teamwork, $comments, $recommendations]) {
            $employee = Employee::query()->where('matricule', $matricule)->firstOrFail();

            Evaluation::query()->create([
                'employee_id' => $employee->id,
                'evaluation_date' => $date,
                'evaluator_name' => $evaluator,
                'work_quality' => $quality,
                'productivity' => $productivity,
                'punctuality' => $punctuality,
                'teamwork' => $teamwork,
                'comments' => $comments,
                'recommendations' => $recommendations,
            ]);
        }
    }
}
