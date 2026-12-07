@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-page-header
        kicker="Vue d'ensemble"
        heading="Tableau de bord"
        description="Indicateurs calculés en direct depuis la base de données."
    />

    <section class="stat-grid">
        <article class="stat-card">
            <span class="stat-label">Employés</span>
            <strong class="stat-value">{{ $stats['employees'] }}</strong>
            <span class="stat-note">Effectif total</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Actifs</span>
            <strong class="stat-value">{{ $stats['active'] }}</strong>
            <span class="stat-note">En poste</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Inactifs</span>
            <strong class="stat-value">{{ $stats['inactive'] }}</strong>
            <span class="stat-note">Hors effectif</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Départements</span>
            <strong class="stat-value">{{ $stats['departments'] }}</strong>
            <span class="stat-note">Structures</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Congés en attente</span>
            <strong class="stat-value">{{ $stats['pending_leaves'] }}</strong>
            <span class="stat-note">À traiter</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Congés approuvés</span>
            <strong class="stat-value">{{ $stats['approved_leaves'] }}</strong>
            <span class="stat-note">Historique validé</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Moyenne des évaluations</span>
            <strong class="stat-value">{{ $stats['average_score'] === null ? '—' : number_format((float) $stats['average_score'], 2, ',', ' ') }}</strong>
            <span class="stat-note">Note sur 20</span>
        </article>
    </section>

    <section class="chart-grid">
        <article class="chart-card">
            <header>
                <h2>Répartition par département</h2>
                <p>Nombre d'employés</p>
            </header>
            <canvas id="chart-departments" class="chart" width="640" height="280" aria-label="Employés par département"></canvas>
        </article>
        <article class="chart-card">
            <header>
                <h2>Répartition par statut</h2>
                <p>Actifs et inactifs</p>
            </header>
            <div class="chart-split">
                <canvas id="chart-statuses" class="chart chart-square" width="280" height="280" aria-label="Employés par statut"></canvas>
                <ul class="legend" id="legend-statuses"></ul>
            </div>
        </article>
        <article class="chart-card">
            <header>
                <h2>Évolution des demandes de congés</h2>
                <p>Volume par mois de demande</p>
            </header>
            <canvas id="chart-leaves" class="chart" width="640" height="280" aria-label="Évolution des congés"></canvas>
        </article>
        <article class="chart-card">
            <header>
                <h2>Moyenne des évaluations</h2>
                <p>Note globale par employé évalué</p>
            </header>
            <canvas id="chart-evaluations" class="chart" width="640" height="280" aria-label="Moyennes des évaluations"></canvas>
        </article>
    </section>

    <section class="card">
        <header class="card-head">
            <h2>Dernières demandes de congés</h2>
            <a href="{{ route('leaves.index') }}">Voir tout</a>
        </header>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employé</th>
                        <th>Type</th>
                        <th>Période</th>
                        <th>Jours</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentLeaves as $leave)
                        <tr>
                            <td>
                                <a href="{{ route('employees.show', $leave->employee) }}">{{ $leave->employee->full_name }}</a>
                                <small class="muted">{{ $leave->employee->matricule }}</small>
                            </td>
                            <td>{{ $leave->typeLabel() }}</td>
                            <td>{{ $leave->start_date->translatedFormat('d M Y') }} — {{ $leave->end_date->translatedFormat('d M Y') }}</td>
                            <td>{{ number_format((float) $leave->days_count, 0, ',', ' ') }}</td>
                            <td><x-badge :value="$leave->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="empty">Aucune demande enregistrée.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script id="dashboard-data" type="application/json">@json($charts)</script>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
@endpush
