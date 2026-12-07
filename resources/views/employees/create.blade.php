@extends('layouts.app')

@section('title', 'Nouvel employé')

@section('content')
    <x-page-header kicker="Personnel" heading="Nouvel employé" description="Le matricule proposé peut être modifié avant l'enregistrement." />

    <form class="card form-card" method="POST" action="{{ route('employees.store') }}">
        @include('employees._form', ['employee' => null])
    </form>
@endsection
