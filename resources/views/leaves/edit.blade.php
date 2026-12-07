@extends('layouts.app')

@section('title', 'Modifier une demande')

@section('content')
    <x-page-header kicker="Absences" heading="Modifier la demande" description="{{ $leave->employee->full_name }}" />
    <form class="card form-card" method="POST" action="{{ route('leaves.update', $leave) }}" data-leave-form>
        @include('leaves._form', ['selectedEmployee' => null])
    </form>
@endsection
