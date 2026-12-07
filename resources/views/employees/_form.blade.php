@csrf
@if ($employee)
    @method('PUT')
@endif

<div class="form-grid">
    <x-field label="Matricule" name="matricule">
        <input type="text" name="matricule" value="{{ old('matricule', $employee?->matricule ?? $suggestedMatricule ?? '') }}" required maxlength="20">
    </x-field>
    <x-field label="Statut" name="status">
        <select name="status" required>
            @foreach (\App\Models\Employee::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $employee?->status ?? 'actif') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </x-field>
    <x-field label="Nom" name="last_name">
        <input type="text" name="last_name" value="{{ old('last_name', $employee?->last_name ?? '') }}" required maxlength="80">
    </x-field>
    <x-field label="Prénom" name="first_name">
        <input type="text" name="first_name" value="{{ old('first_name', $employee?->first_name ?? '') }}" required maxlength="80">
    </x-field>
    <x-field label="E-mail" name="email">
        <input type="email" name="email" value="{{ old('email', $employee?->email ?? '') }}" required maxlength="150">
    </x-field>
    <x-field label="Téléphone" name="phone">
        <input type="text" name="phone" value="{{ old('phone', $employee?->phone ?? '') }}" required maxlength="30">
    </x-field>
    <x-field label="Sexe" name="gender">
        <select name="gender" required>
            <option value="">Choisir</option>
            @foreach (\App\Models\Employee::GENDERS as $value => $label)
                <option value="{{ $value }}" @selected(old('gender', $employee?->gender ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </x-field>
    <x-field label="Date de naissance" name="birth_date">
        <input type="date" name="birth_date" value="{{ old('birth_date', isset($employee) ? $employee?->birth_date?->format('Y-m-d') : '') }}" required>
    </x-field>
    <x-field label="Adresse" name="address">
        <input type="text" name="address" value="{{ old('address', $employee?->address ?? '') }}" required maxlength="255">
    </x-field>
    <x-field label="Date d'embauche" name="hire_date">
        <input type="date" name="hire_date" value="{{ old('hire_date', isset($employee) ? $employee?->hire_date?->format('Y-m-d') : '') }}" required>
    </x-field>
    <x-field label="Poste occupé" name="position">
        <input type="text" name="position" value="{{ old('position', $employee?->position ?? '') }}" required maxlength="120">
    </x-field>
    <x-field label="Département" name="department_id">
        <select name="department_id" required>
            <option value="">Choisir</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id', $employee?->department_id ?? '') === (string) $department->id)>{{ $department->name }}</option>
            @endforeach
        </select>
    </x-field>
    <x-field label="Salaire (MAD)" name="salary">
        <input type="number" name="salary" min="0" step="0.01" value="{{ old('salary', $employee?->salary ?? '') }}" required>
    </x-field>
    <x-field label="Solde de congés (jours)" name="leave_balance">
        <input type="number" name="leave_balance" min="0" max="365" step="0.5" value="{{ old('leave_balance', $employee?->leave_balance ?? 30) }}" required>
    </x-field>
</div>

<div class="form-actions">
    <a class="btn btn-ghost" href="{{ $employee ? route('employees.show', $employee) : route('employees.index') }}">Annuler</a>
    <button class="btn btn-primary" type="submit">{{ $employee ? 'Enregistrer' : 'Ajouter l\'employé' }}</button>
</div>
