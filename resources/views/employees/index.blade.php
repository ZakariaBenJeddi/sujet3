@extends('layouts.app')

@section('title', 'Employés')

@section('content')
    <x-page-header
        kicker="Personnel"
        heading="Employés"
        description="Consultez, recherchez et filtrez l'ensemble des collaborateurs."
    >
        <a class="btn btn-ghost" href="{{ route('departments.index') }}">Départements</a>
        <a class="btn btn-primary" href="{{ route('employees.create') }}">Nouvel employé</a>
    </x-page-header>

    <form class="filters" method="GET" action="{{ route('employees.index') }}">
        <label class="field">
            <span>Recherche</span>
            <input type="search" name="q" value="{{ $search }}" placeholder="Nom, prénom ou matricule">
        </label>
        <label class="field">
            <span>Département</span>
            <select name="department_id">
                <option value="">Tous</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected((string) $departmentId === (string) $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="field">
            <span>Statut</span>
            <select name="status">
                <option value="">Tous</option>
                @foreach (\App\Models\Employee::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <div class="filter-actions">
            <button class="btn btn-primary" type="submit">Filtrer</button>
            <a class="btn btn-ghost" href="{{ route('employees.index') }}">Réinitialiser</a>
        </div>
    </form>

    <section class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Employé</th>
                        <th>Département</th>
                        <th>Poste</th>
                        <th>Téléphone</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td><span class="code">{{ $employee->matricule }}</span></td>
                            <td>
                                <a class="person" href="{{ route('employees.show', $employee) }}">
                                    <span class="avatar">{{ $employee->initials }}</span>
                                    <span>
                                        <strong>{{ $employee->full_name }}</strong>
                                        <small>{{ $employee->email }}</small>
                                    </span>
                                </a>
                            </td>
                            <td>{{ $employee->department->name }}</td>
                            <td>{{ $employee->position }}</td>
                            <td>{{ $employee->phone }}</td>
                            <td><x-badge :value="$employee->status" /></td>
                            <td class="actions">
                                <a class="btn btn-ghost btn-sm" href="{{ route('employees.show', $employee) }}">Voir</a>
                                <a class="btn btn-ghost btn-sm" href="{{ route('employees.edit', $employee) }}">Modifier</a>
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm"
                                    data-confirm
                                    data-action="{{ route('employees.destroy', $employee) }}"
                                    data-method="DELETE"
                                    data-title="Supprimer l'employé"
                                    data-message="Confirmez la suppression de {{ $employee->full_name }}. Les horaires, congés et évaluations liés seront également supprimés."
                                    data-confirm-label="Supprimer"
                                >Supprimer</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><div class="empty">Aucun employé ne correspond à ces critères.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">{{ $employees->links() }}</div>
    </section>
@endsection
