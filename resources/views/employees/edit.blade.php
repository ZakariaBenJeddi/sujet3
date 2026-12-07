@extends('layouts.app')

@section('title', 'Modifier un employé')

@section('content')
    <x-page-header kicker="Personnel" heading="Modifier {{ $employee->full_name }}" description="{{ $employee->matricule }}" />

    <form class="card form-card" method="POST" action="{{ route('employees.update', $employee) }}">
        @include('employees._form')
    </form>
@endsection
