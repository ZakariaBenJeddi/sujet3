@extends('layouts.app')

@section('title', 'Nouvelle demande')

@section('content')
    <x-page-header kicker="Absences" heading="Nouvelle demande de congé" description="Les week-ends sont exclus du décompte. Un chevauchement avec un congé approuvé est refusé." />
    <form class="card form-card" method="POST" action="{{ route('leaves.store') }}" data-leave-form>
        @include('leaves._form', ['leave' => null])
    </form>
@endsection
