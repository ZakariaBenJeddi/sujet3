@extends('layouts.app')

@section('title', 'Nouvel horaire')

@section('content')
    <x-page-header kicker="Temps de travail" heading="Attribuer un horaire" description="Un employé ne peut avoir qu'une plage par jour." />
    <form class="card form-card" method="POST" action="{{ route('schedules.store') }}" data-duration-form>
        @include('schedules._form', ['schedule' => null])
    </form>
@endsection
