@extends('layouts.app')

@section('title', 'Départements')

@section('content')
    <x-page-header kicker="Organisation" heading="Départements" description="Les départements structurent les fiches employés.">
        <a class="btn btn-ghost" href="{{ route('employees.index') }}">Employés</a>
        <a class="btn btn-primary" href="{{ route('departments.create') }}">Nouveau département</a>
    </x-page-header>

    <section class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Employés</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td><strong>{{ $department->name }}</strong></td>
                            <td>{{ $department->description ?: '—' }}</td>
                            <td>{{ $department->employees_count }}</td>
                            <td class="actions">
                                <a class="btn btn-ghost btn-sm" href="{{ route('departments.edit', $department) }}">Modifier</a>
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm"
                                    data-confirm
                                    data-action="{{ route('departments.destroy', $department) }}"
                                    data-method="DELETE"
                                    data-title="Supprimer le département"
                                    data-message="Confirmez la suppression de {{ $department->name }}."
                                    data-confirm-label="Supprimer"
                                    @disabled($department->employees_count > 0)
                                >Supprimer</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty">Aucun département.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">{{ $departments->links() }}</div>
    </section>
@endsection
