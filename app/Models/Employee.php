<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'department_id',
    'matricule',
    'first_name',
    'last_name',
    'email',
    'phone',
    'address',
    'gender',
    'birth_date',
    'hire_date',
    'position',
    'salary',
    'status',
    'leave_balance',
])]
class Employee extends Model
{
    public const GENDERS = [
        'homme' => 'Homme',
        'femme' => 'Femme',
    ];

    public const STATUSES = [
        'actif' => 'Actif',
        'inactif' => 'Inactif',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(WorkSchedule::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function scopeFilter(Builder $query, ?string $search, ?int $departmentId, ?string $status): Builder
    {
        return $query
            ->when($search, function (Builder $query, string $search) {
                $words = preg_split('/\s+/', $search) ?: [];

                $query->where(function (Builder $query) use ($search, $words) {
                    $query->where('matricule', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%");

                    if (count($words) > 1) {
                        $query->orWhere(function (Builder $query) use ($words) {
                            foreach ($words as $word) {
                                $query->where(function (Builder $query) use ($word) {
                                    $query->where('first_name', 'like', "%{$word}%")
                                        ->orWhere('last_name', 'like', "%{$word}%");
                                });
                            }
                        });
                    }
                });
            })
            ->when($departmentId, fn (Builder $query) => $query->where('department_id', $departmentId))
            ->when($status && isset(self::STATUSES[$status]), fn (Builder $query) => $query->where('status', $status));
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'hire_date' => 'date',
            'salary' => 'decimal:2',
            'leave_balance' => 'decimal:1',
        ];
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => "{$this->first_name} {$this->last_name}");
    }

    protected function initials(): Attribute
    {
        return Attribute::get(function () {
            return mb_strtoupper(mb_substr($this->first_name, 0, 1).mb_substr($this->last_name, 0, 1));
        });
    }

    public function genderLabel(): string
    {
        return self::GENDERS[$this->gender] ?? $this->gender;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
