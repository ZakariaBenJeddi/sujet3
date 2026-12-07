@extends('layouts.app')

@section('title', 'Congés')

@section('content')
    <x-page-header kicker="Absences" heading="Demandes de congés" description="Le nombre de jours ouvrés est calculé automatiquement. Le solde est débité à l'approbation des congés annuels et exceptionnels.">
        <a class="btn btn-primary" href="{{ route('leaves.create') }}">Nouvelle demande</a>
    </x-page-header>

    <form class="filters" method="GET" action="{{ route('leaves.index') }}">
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
            <span>Statut</span>
            <select name="status">
                <option value="">Tous</option>
                @foreach (\App\Models\LeaveRequest::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <div class="filter-actions">
            <button class="btn btn-primary" type="submit">Filtrer</button>
            <a class="btn btn-ghost" href="{{ route('leaves.index') }}">Réinitialiser</a>
        </div>
    </form>

    <section class="card">
        <header class="card-head">
            <h2>Soldes de congés</h2>
        </header>
        <div class="hours-list">
            @foreach ($balances as $employee)
                <article>
                    <strong>{{ $employee->full_name }}</strong>
                    <span>{{ $employee->matricule }}</span>
                    <em>{{ number_format((float) $employee->leave_balance, 1, ',', ' ') }} j</em>
                </article>
            @endforeach
        </div>
    </section>

    <section class="card">
        <header class="card-head">
            <h2>Historique des demandes</h2>
        </header>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employé</th>
                        <th>Type</th>
                        <th>Période</th>
                        <th>Jours</th>
                        <th>Demandée le</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leaves as $leave)
                        <tr>
                            <td>
                                <a href="{{ route('employees.show', $leave->employee) }}">{{ $leave->employee->full_name }}</a>
                                <small class="muted">Solde {{ number_format((float) $leave->employee->leave_balance, 1, ',', ' ') }} j</small>
                            </td>
                            <td>{{ $leave->typeLabel() }}</td>
                            <td>{{ $leave->start_date->format('d/m/Y') }} — {{ $leave->end_date->format('d/m/Y') }}</td>
                            <td>{{ number_format((float) $leave->days_count, 0, ',', ' ') }}</td>
                            <td>{{ $leave->requested_at->translatedFormat('d M Y') }}</td>
                            <td><x-badge :value="$leave->status" /></td>
                            <td>@include('leaves._actions')</td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty">Aucune demande.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">{{ $leaves->links() }}</div>
    </section>
@endsection
