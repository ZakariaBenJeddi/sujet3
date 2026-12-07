@extends('layouts.app')

@section('title', 'Modifier un horaire')

@section('content')
    <x-page-header kicker="Temps de travail" heading="Modifier l'horaire" description="{{ $schedule->employee->full_name }} · {{ $schedule->dayLabel() }}" />
    <form class="card form-card" method="POST" action="{{ route('schedules.update', $schedule) }}" data-duration-form>
        @include('schedules._form', ['selectedEmployee' => null])
    </form>
@endsection
