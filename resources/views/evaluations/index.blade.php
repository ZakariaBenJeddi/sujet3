@extends('layouts.app')

@section('title', 'Évaluations')

@section('content')
    <x-page-header kicker="Performance" heading="Évaluations" description="Historique des notes. La note globale est la moyenne des quatre critères, sur 20.">
        <a class="btn btn-primary" href="{{ route('evaluations.create') }}">Nouvelle évaluation</a>
    </x-page-header>

    <form class="filters" method="GET" action="{{ route('evaluations.index') }}">
        <label class="field">
            <span>Recherche</span>
            <input type="search" name="q" value="{{ $search }}" placeholder="Nom, prénom ou matricule">
        </label>
        <label class="field">
            <span>Employé</span>
            <select name="employee_id">
                <option value="">Tous</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected((string) $employeeId === (string) $employee->id)>{{ $employee->full_name }}</option>
                @endforeach
            </select>
        </label>
        <div class="filter-actions">
            <button class="btn btn-primary" type="submit">Rechercher</button>
            <a class="btn btn-ghost" href="{{ route('evaluations.index') }}">Réinitialiser</a>
        </div>
    </form>

    <section class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employé</th>
                        <th>Date</th>
                        <th>Évaluateur</th>
                        <th>Qualité</th>
                        <th>Productivité</th>
                        <th>Ponctualité</th>
                        <th>Équipe</th>
                        <th>Note</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($evaluations as $evaluation)
                        <tr>
                            <td>
                                <a href="{{ route('employees.show', $evaluation->employee) }}">{{ $evaluation->employee->full_name }}</a>
                                <small class="muted">{{ $evaluation->employee->matricule }}</small>
                            </td>
                            <td>{{ $evaluation->evaluation_date->translatedFormat('d M Y') }}</td>
                            <td>{{ $evaluation->evaluator_name }}</td>
                            <td>{{ number_format((float) $evaluation->work_quality, 1, ',', ' ') }}</td>
                            <td>{{ number_format((float) $evaluation->productivity, 1, ',', ' ') }}</td>
                            <td>{{ number_format((float) $evaluation->punctuality, 1, ',', ' ') }}</td>
                            <td>{{ number_format((float) $evaluation->teamwork, 1, ',', ' ') }}</td>
                            <td><strong>{{ number_format((float) $evaluation->global_score, 2, ',', ' ') }}</strong></td>
                            <td class="actions">
                                <a class="btn btn-ghost btn-sm" href="{{ route('evaluations.show', $evaluation) }}">Voir</a>
                                <a class="btn btn-ghost btn-sm" href="{{ route('evaluations.edit', $evaluation) }}">Modifier</a>
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm"
                                    data-confirm
                                    data-action="{{ route('evaluations.destroy', $evaluation) }}"
                                    data-method="DELETE"
                                    data-title="Supprimer l'évaluation"
                                    data-message="Supprimer l'évaluation du {{ $evaluation->evaluation_date->format('d/m/Y') }} de {{ $evaluation->employee->full_name }} ?"
                                    data-confirm-label="Supprimer"
                                >Supprimer</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9"><div class="empty">Aucune évaluation.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">{{ $evaluations->links() }}</div>
    </section>
@endsection
