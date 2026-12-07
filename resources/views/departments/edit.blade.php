@extends('layouts.app')

@section('title', 'Modifier un département')

@section('content')
    <x-page-header kicker="Organisation" heading="Modifier {{ $department->name }}" />
    <form class="card form-card" method="POST" action="{{ route('departments.update', $department) }}">
        @include('departments._form')
    </form>
@endsection
