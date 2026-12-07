@extends('layouts.app')

@section('title', 'Horaires')

@section('content')
    <x-page-header kicker="Temps de travail" heading="Horaires" description="Attribuez un jour, une plage horaire et une date d'application à chaque employé.">
        <a class="btn btn-ghost" href="{{ route('schedules.planning') }}">Planning hebdomadaire</a>
        <a class="btn btn-primary" href="{{ route('schedules.create') }}">Nouvel horaire</a>
    </x-page-header>

    <form class="filters" method="GET" action="{{ route('schedules.index') }}">
        <label class="field">
            <span>Employé</span>
            <select name="employee_id">
                <option value="">Tous</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected((string) $employeeId === (string) $employee->id)>{{ $employee->full_name }}</option>
                @endforeach
            </select>
        </label>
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
            <button class="btn btn-primary" type="submit">Filtrer</button>
            <a class="btn btn-ghost" href="{{ route('schedules.index') }}">Réinitialiser</a>
        </div>
    </form>

    <section class="card hours-card">
        <header class="card-head">
            <h2>Heures travaillées par semaine</h2>
        </header>
        <div class="hours-list">
            @forelse ($hours as $row)
                <article>
                    <strong>{{ $row->employee?->full_name }}</strong>
                    <span>{{ $row->employee?->matricule }}</span>
                    <em>{{ number_format((float) $row->hours, 2, ',', ' ') }} h</em>
                </article>
            @empty
                <div class="empty">Aucune heure à afficher.</div>
            @endforelse
        </div>
    </section>

    <section class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employé</th>
                        <th>Jour</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Durée</th>
                        <th>Application</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td>
                                <a href="{{ route('employees.show', $schedule->employee) }}">{{ $schedule->employee->full_name }}</a>
                                <small class="muted">{{ $schedule->employee->department->name }}</small>
                            </td>
                            <td>{{ $schedule->dayLabel() }}</td>
                            <td>{{ $schedule->clock('start_time') }}</td>
                            <td>{{ $schedule->clock('end_time') }}</td>
                            <td>{{ number_format((float) $schedule->duration_hours, 2, ',', ' ') }} h</td>
                            <td>{{ $schedule->effective_date->translatedFormat('d M Y') }}</td>
                            <td class="actions">
                                <a class="btn btn-ghost btn-sm" href="{{ route('schedules.edit', $schedule) }}">Modifier</a>
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm"
                                    data-confirm
                                    data-action="{{ route('schedules.destroy', $schedule) }}"
                                    data-method="DELETE"
                                    data-title="Supprimer l'horaire"
                                    data-message="Supprimer l'horaire du {{ strtolower($schedule->dayLabel()) }} de {{ $schedule->employee->full_name }} ?"
                                    data-confirm-label="Supprimer"
                                >Supprimer</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty">Aucun horaire.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">{{ $schedules->links() }}</div>
    </section>
@endsection
