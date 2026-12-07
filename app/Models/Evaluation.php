<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'employee_id',
    'evaluator_name',
    'evaluation_date',
    'work_quality',
    'productivity',
    'punctuality',
    'teamwork',
    'comments',
    'recommendations',
])]
class Evaluation extends Model
{
    public const CRITERIA = [
        'work_quality' => 'Qualité du travail',
        'productivity' => 'Productivité',
        'punctuality' => 'Ponctualité',
        'teamwork' => 'Esprit d\'équipe',
    ];

    protected static function booted(): void
    {
        static::saving(function (Evaluation $evaluation) {
            $evaluation->global_score = round((
                (float) $evaluation->work_quality
                + (float) $evaluation->productivity
                + (float) $evaluation->punctuality
                + (float) $evaluation->teamwork
            ) / 4, 2);
        });
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    protected function casts(): array
    {
        return [
            'evaluation_date' => 'date',
            'work_quality' => 'decimal:1',
            'productivity' => 'decimal:1',
            'punctuality' => 'decimal:1',
            'teamwork' => 'decimal:1',
            'global_score' => 'decimal:2',
        ];
    }
}
