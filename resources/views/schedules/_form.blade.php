@csrf
@if (!empty($schedule))
    @method('PUT')
@endif

<div class="form-grid">
    <x-field label="Employé" name="employee_id">
        <select name="employee_id" required>
            <option value="">Choisir</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected((string) old('employee_id', $schedule?->employee_id ?? $selectedEmployee ?? '') === (string) $employee->id)>
                    {{ $employee->matricule }} — {{ $employee->full_name }}
                </option>
            @endforeach
        </select>
    </x-field>
    <x-field label="Jour de travail" name="day_of_week">
        <select name="day_of_week" required>
            <option value="">Choisir</option>
            @foreach (\App\Models\WorkSchedule::DAYS as $value => $label)
                <option value="{{ $value }}" @selected((string) old('day_of_week', $schedule?->day_of_week ?? '') === (string) $value)>{{ $label }}</option>
            @endforeach
        </select>
    </x-field>
    <x-field label="Heure de début" name="start_time">
        <input type="time" name="start_time" value="{{ old('start_time', isset($schedule) ? $schedule?->clock('start_time') : '09:00') }}" required>
    </x-field>
    <x-field label="Heure de fin" name="end_time">
        <input type="time" name="end_time" value="{{ old('end_time', isset($schedule) ? $schedule?->clock('end_time') : '17:00') }}" required>
    </x-field>
    <x-field label="Date d'application" name="effective_date">
        <input type="date" name="effective_date" value="{{ old('effective_date', isset($schedule) ? $schedule?->effective_date?->format('Y-m-d') : now()->toDateString()) }}" required>
    </x-field>
    <div class="preview-box">
        <span>Durée calculée</span>
        <strong id="duration-preview">—</strong>
    </div>
</div>
<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('schedules.index') }}">Annuler</a>
    <button class="btn btn-primary" type="submit">{{ !empty($schedule) ? 'Enregistrer' : 'Attribuer l\'horaire' }}</button>
</div>
