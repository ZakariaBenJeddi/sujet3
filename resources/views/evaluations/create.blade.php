@extends('layouts.app')

@section('title', 'Nouvelle évaluation')

@section('content')
    <x-page-header kicker="Performance" heading="Nouvelle évaluation" description="Chaque critère est noté sur 20. La moyenne est calculée à l'enregistrement." />
    <form class="card form-card" method="POST" action="{{ route('evaluations.store') }}" data-score-form>
        @include('evaluations._form', ['evaluation' => null])
    </form>
@endsection
