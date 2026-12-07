@extends('layouts.app')

@section('title', 'Planning hebdomadaire')

@section('content')
    <x-page-header kicker="Temps de travail" heading="Planning hebdomadaire" description="Vue des jours travaillés et des plages horaires.">
        <a class="btn btn-ghost" href="{{ route('schedules.index') }}">Liste des horaires</a>
    </x-page-header>

    <form class="filters" method="GET" action="{{ route('schedules.planning') }}">
        <label class="field">
            <span>Département</span>
            <select name="department_id">
                <option value="">Tous</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected((string) $departmentId === (string) $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </label>
        <div class="filter-actions">
            <button class="btn btn-primary" type="submit">Afficher</button>
        </div>
    </form>

    <section class="card">
        <div class="table-wrap">
            <table class="table planning-table">
                <thead>
                    <tr>
                        <th>Employé</th>
                        @foreach (\App\Models\WorkSchedule::DAYS as $label)
                            <th>{{ $label }}</th>
                        @endforeach
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        @php
                            $byDay = $employee->schedules->keyBy('day_of_week');
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('employees.show', $employee) }}">{{ $employee->full_name }}</a>
                                <small class="muted">{{ $employee->department->name }}</small>
                            </td>
                            @foreach (\App\Models\WorkSchedule::DAYS as $day => $label)
                                <td>
                                    @if ($byDay->has($day))
                                        <span class="slot">{{ $byDay[$day]->clock('start_time') }}–{{ $byDay[$day]->clock('end_time') }}</span>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                            @endforeach
                            <td><strong>{{ number_format((float) $employee->schedules->sum('duration_hours'), 2, ',', ' ') }} h</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="9"><div class="empty">Aucun employé.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
