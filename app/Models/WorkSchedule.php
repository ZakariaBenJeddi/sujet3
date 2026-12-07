<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'employee_id',
    'day_of_week',
    'start_time',
    'end_time',
    'effective_date',
])]
class WorkSchedule extends Model
{
    public const DAYS = [
        1 => 'Lundi',
        2 => 'Mardi',
        3 => 'Mercredi',
        4 => 'Jeudi',
        5 => 'Vendredi',
        6 => 'Samedi',
        7 => 'Dimanche',
    ];

    protected static function booted(): void
    {
        static::saving(function (WorkSchedule $schedule) {
            $schedule->duration_hours = $schedule->calculateDuration();
        });
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function calculateDuration(): float
    {
        return round(($this->toMinutes($this->end_time) - $this->toMinutes($this->start_time)) / 60, 2);
    }

    public function dayLabel(): string
    {
        return self::DAYS[(int) $this->day_of_week] ?? '';
    }

    public function clock(string $attribute): string
    {
        return substr((string) $this->{$attribute}, 0, 5);
    }

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'duration_hours' => 'decimal:2',
            'effective_date' => 'date',
        ];
    }

    private function toMinutes(string $time): int
    {
        [$hours, $minutes] = array_pad(explode(':', substr($time, 0, 5)), 2, 0);

        return ((int) $hours * 60) + (int) $minutes;
    }
}
