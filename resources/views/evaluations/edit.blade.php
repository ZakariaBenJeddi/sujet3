@extends('layouts.app')

@section('title', 'Modifier une évaluation')

@section('content')
    <x-page-header kicker="Performance" heading="Modifier l'évaluation" description="{{ $evaluation->employee->full_name }}" />
    <form class="card form-card" method="POST" action="{{ route('evaluations.update', $evaluation) }}" data-score-form>
        @include('evaluations._form', ['selectedEmployee' => null])
    </form>
@endsection
