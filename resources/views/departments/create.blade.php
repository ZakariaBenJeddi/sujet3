@extends('layouts.app')

@section('title', 'Nouveau département')

@section('content')
    <x-page-header kicker="Organisation" heading="Nouveau département" />
    <form class="card form-card" method="POST" action="{{ route('departments.store') }}">
        @include('departments._form', ['department' => null])
    </form>
@endsection
