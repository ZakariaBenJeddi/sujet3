@csrf
@if (!empty($leave))
    @method('PUT')
@endif

<div class="form-grid">
    <x-field label="Employé" name="employee_id">
        <select name="employee_id" required>
            <option value="">Choisir</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected((string) old('employee_id', $leave?->employee_id ?? $selectedEmployee ?? '') === (string) $employee->id)>
                    {{ $employee->full_name }} — solde {{ number_format((float) $employee->leave_balance, 1, ',', ' ') }} j
                </option>
            @endforeach
        </select>
    </x-field>
    <x-field label="Type de congé" name="type">
        <select name="type" required>
            @foreach (\App\Models\LeaveRequest::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $leave?->type ?? 'annuel') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </x-field>
    <x-field label="Date de début" name="start_date">
        <input type="date" name="start_date" value="{{ old('start_date', isset($leave) ? $leave?->start_date?->format('Y-m-d') : '') }}" required>
    </x-field>
    <x-field label="Date de fin" name="end_date">
        <input type="date" name="end_date" value="{{ old('end_date', isset($leave) ? $leave?->end_date?->format('Y-m-d') : '') }}" required>
    </x-field>
    <div class="preview-box">
        <span>Jours ouvrés (aperçu)</span>
        <strong id="days-preview">—</strong>
    </div>
    <x-field class="span-2" label="Motif" name="reason">
        <textarea name="reason" rows="4" required minlength="10" maxlength="2000">{{ old('reason', $leave?->reason ?? '') }}</textarea>
    </x-field>
</div>
<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('leaves.index') }}">Annuler</a>
    <button class="btn btn-primary" type="submit">{{ !empty($leave) ? 'Enregistrer' : 'Créer la demande' }}</button>
</div>
