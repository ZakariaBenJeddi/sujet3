@extends('layouts.app')

@section('title', 'Évaluation')

@section('content')
    <x-page-header kicker="Performance" heading="Évaluation du {{ $evaluation->evaluation_date->translatedFormat('d F Y') }}" description="{{ $evaluation->employee->full_name }} · {{ $evaluation->evaluator_name }}">
        <a class="btn btn-ghost" href="{{ route('evaluations.edit', $evaluation) }}">Modifier</a>
        <button
            type="button"
            class="btn btn-danger"
            data-confirm
            data-action="{{ route('evaluations.destroy', $evaluation) }}"
            data-method="DELETE"
            data-title="Supprimer l'évaluation"
            data-message="Cette évaluation sera définitivement supprimée."
            data-confirm-label="Supprimer"
        >Supprimer</button>
    </x-page-header>

    <section class="split">
        <article class="card detail-card">
            <div class="score-hero">
                <span>Note globale</span>
                <strong>{{ number_format((float) $evaluation->global_score, 2, ',', ' ') }}</strong>
                <small>/ 20</small>
            </div>
            @foreach (\App\Models\Evaluation::CRITERIA as $name => $label)
                <div class="meter-row">
                    <div>
                        <span>{{ $label }}</span>
                        <strong>{{ number_format((float) $evaluation->{$name}, 1, ',', ' ') }}</strong>
                    </div>
                    <div class="meter" aria-hidden="true">
                        <span style="width: {{ ((float) $evaluation->{$name} / 20) * 100 }}%"></span>
                    </div>
                </div>
            @endforeach
            <h2>Commentaires</h2>
            <p>{{ $evaluation->comments }}</p>
            <h2>Recommandations</h2>
            <p>{{ $evaluation->recommendations ?: 'Aucune recommandation.' }}</p>
        </article>

        <article class="card">
            <header class="card-head">
                <h2>Historique de l'employé</h2>
            </header>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Date</th><th>Note</th><th>Évaluateur</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($history as $item)
                            <tr class="{{ $item->id === $evaluation->id ? 'is-current' : '' }}">
                                <td><a href="{{ route('evaluations.show', $item) }}">{{ $item->evaluation_date->translatedFormat('d M Y') }}</a></td>
                                <td>{{ number_format((float) $item->global_score, 2, ',', ' ') }}</td>
                                <td>{{ $item->evaluator_name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>
    </section>
@endsection
