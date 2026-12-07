@extends('layouts.app')

@section('title', $employee->full_name)

@section('content')
    <x-page-header kicker="Profil" heading="{{ $employee->full_name }}" description="{{ $employee->position }} · {{ $employee->department->name }}">
        <a class="btn btn-ghost" href="{{ route('employees.index') }}">Retour</a>
        <a class="btn btn-ghost" href="{{ route('employees.edit', $employee) }}">Modifier</a>
        <button
            type="button"
            class="btn btn-danger"
            data-confirm
            data-action="{{ route('employees.destroy', $employee) }}"
            data-method="DELETE"
            data-title="Supprimer l'employé"
            data-message="Confirmez la suppression de {{ $employee->full_name }}."
            data-confirm-label="Supprimer"
        >Supprimer</button>
    </x-page-header>

    <section class="profile-hero card">
        <span class="avatar avatar-lg">{{ $employee->initials }}</span>
        <div>
            <div class="profile-title">
                <h2>{{ $employee->matricule }}</h2>
                <x-badge :value="$employee->status" />
            </div>
            <p>{{ $employee->email }} · {{ $employee->phone }}</p>
        </div>
        <div class="profile-stats">
            <div>
                <span>Solde de congés</span>
                <strong>{{ number_format((float) $employee->leave_balance, 1, ',', ' ') }} j</strong>
            </div>
            <div>
                <span>Heures / semaine</span>
                <strong>{{ number_format((float) $employee->schedules->sum('duration_hours'), 2, ',', ' ') }} h</strong>
            </div>
            <div>
                <span>Note moyenne</span>
                <strong>
                    {{ $employee->evaluations->isEmpty() ? '—' : number_format((float) $employee->evaluations->avg('global_score'), 2, ',', ' ').' / 20' }}
                </strong>
            </div>
        </div>
    </section>

    <section class="meta-grid">
        <article class="card meta-card">
            <h2>Informations</h2>
            <dl>
                <div><dt>Sexe</dt><dd>{{ $employee->genderLabel() }}</dd></div>
                <div><dt>Date de naissance</dt><dd>{{ $employee->birth_date->translatedFormat('d F Y') }}</dd></div>
                <div><dt>Date d'embauche</dt><dd>{{ $employee->hire_date->translatedFormat('d F Y') }}</dd></div>
                <div><dt>Adresse</dt><dd>{{ $employee->address }}</dd></div>
                <div><dt>Salaire</dt><dd>{{ number_format((float) $employee->salary, 2, ',', ' ') }} MAD</dd></div>
                <div><dt>Département</dt><dd>{{ $employee->department->name }}</dd></div>
            </dl>
        </article>

        <article class="card">
            <header class="card-head">
                <h2>Horaire hebdomadaire</h2>
                <a href="{{ route('schedules.create', ['employee_id' => $employee->id]) }}">Ajouter</a>
            </header>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Jour</th><th>Début</th><th>Fin</th><th>Durée</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($employee->schedules as $schedule)
                            <tr>
                                <td>{{ $schedule->dayLabel() }}</td>
                                <td>{{ $schedule->clock('start_time') }}</td>
                                <td>{{ $schedule->clock('end_time') }}</td>
                                <td>{{ number_format((float) $schedule->duration_hours, 2, ',', ' ') }} h</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="empty">Aucun horaire attribué.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <section class="split">
        <article class="card">
            <header class="card-head">
                <h2>Congés</h2>
                <a href="{{ route('leaves.create', ['employee_id' => $employee->id]) }}">Nouvelle demande</a>
            </header>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Type</th><th>Période</th><th>Jours</th><th>Statut</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($employee->leaveRequests as $leave)
                            <tr>
                                <td><a href="{{ route('leaves.show', $leave) }}">{{ $leave->typeLabel() }}</a></td>
                                <td>{{ $leave->start_date->format('d/m/Y') }} — {{ $leave->end_date->format('d/m/Y') }}</td>
                                <td>{{ number_format((float) $leave->days_count, 0, ',', ' ') }}</td>
                                <td><x-badge :value="$leave->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="empty">Aucun congé.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="card">
            <header class="card-head">
                <h2>Évaluations</h2>
                <a href="{{ route('evaluations.create', ['employee_id' => $employee->id]) }}">Évaluer</a>
            </header>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Date</th><th>Évaluateur</th><th>Note</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($employee->evaluations as $evaluation)
                            <tr>
                                <td><a href="{{ route('evaluations.show', $evaluation) }}">{{ $evaluation->evaluation_date->translatedFormat('d M Y') }}</a></td>
                                <td>{{ $evaluation->evaluator_name }}</td>
                                <td><strong>{{ number_format((float) $evaluation->global_score, 2, ',', ' ') }}</strong> / 20</td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="empty">Aucune évaluation.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>
@endsection
