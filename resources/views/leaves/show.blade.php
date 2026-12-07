@extends('layouts.app')

@section('title', 'Demande de congé')

@section('content')
    <x-page-header kicker="Absences" heading="{{ $leave->typeLabel() }}" description="{{ $leave->employee->full_name }} · {{ $leave->employee->matricule }}">
        <a class="btn btn-ghost" href="{{ route('leaves.index') }}">Historique</a>
    </x-page-header>

    <section class="card detail-card">
        <div class="detail-top">
            <x-badge :value="$leave->status" />
            <strong>{{ number_format((float) $leave->days_count, 0, ',', ' ') }} jour(s) ouvré(s)</strong>
        </div>
        <dl class="detail-grid">
            <div><dt>Employé</dt><dd><a href="{{ route('employees.show', $leave->employee) }}">{{ $leave->employee->full_name }}</a></dd></div>
            <div><dt>Solde actuel</dt><dd>{{ number_format((float) $leave->employee->leave_balance, 1, ',', ' ') }} jour(s)</dd></div>
            <div><dt>Début</dt><dd>{{ $leave->start_date->translatedFormat('d F Y') }}</dd></div>
            <div><dt>Fin</dt><dd>{{ $leave->end_date->translatedFormat('d F Y') }}</dd></div>
            <div><dt>Date de demande</dt><dd>{{ $leave->requested_at->translatedFormat('d F Y') }}</dd></div>
            <div><dt>Décision</dt><dd>{{ $leave->reviewed_at?->translatedFormat('d F Y à H:i') ?? '—' }}</dd></div>
            <div class="span-2"><dt>Motif</dt><dd>{{ $leave->reason }}</dd></div>
        </dl>
        @include('leaves._actions')
    </section>
@endsection
