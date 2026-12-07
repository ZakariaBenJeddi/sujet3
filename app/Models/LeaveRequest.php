<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'employee_id',
    'type',
    'start_date',
    'end_date',
    'days_count',
    'reason',
    'requested_at',
    'status',
    'reviewed_at',
])]
class LeaveRequest extends Model
{
    public const TYPES = [
        'annuel' => 'Congé annuel',
        'maladie' => 'Congé maladie',
        'sans_solde' => 'Congé sans solde',
        'maternite' => 'Congé maternité',
        'exceptionnel' => 'Congé exceptionnel',
    ];

    public const BALANCE_TYPES = [
        'annuel',
        'exceptionnel',
    ];

    public const STATUSES = [
        'en_attente' => 'En attente',
        'approuve' => 'Approuvé',
        'refuse' => 'Refusé',
        'annule' => 'Annulé',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function affectsBalance(): bool
    {
        return in_array($this->type, self::BALANCE_TYPES, true);
    }

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'requested_at' => 'date',
            'reviewed_at' => 'datetime',
            'days_count' => 'decimal:1',
        ];
    }
}
