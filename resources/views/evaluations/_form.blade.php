@csrf
@if (!empty($evaluation))
    @method('PUT')
@endif

<div class="form-grid">
    <x-field label="Employé évalué" name="employee_id">
        <select name="employee_id" required>
            <option value="">Choisir</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected((string) old('employee_id', $evaluation?->employee_id ?? $selectedEmployee ?? '') === (string) $employee->id)>
                    {{ $employee->matricule }} — {{ $employee->full_name }}
                </option>
            @endforeach
        </select>
    </x-field>
    <x-field label="Responsable évaluateur" name="evaluator_name">
        <input type="text" name="evaluator_name" value="{{ old('evaluator_name', $evaluation?->evaluator_name ?? '') }}" required maxlength="150">
    </x-field>
    <x-field label="Date d'évaluation" name="evaluation_date">
        <input type="date" name="evaluation_date" value="{{ old('evaluation_date', isset($evaluation) ? $evaluation?->evaluation_date?->format('Y-m-d') : now()->toDateString()) }}" required>
    </x-field>
    <div class="preview-box">
        <span>Note globale sur 20</span>
        <strong id="score-preview">—</strong>
    </div>
    @foreach (\App\Models\Evaluation::CRITERIA as $name => $label)
        <x-field :label="$label.' / 20'" :name="$name">
            <input type="number" name="{{ $name }}" min="0" max="20" step="0.5" value="{{ old($name, $evaluation?->{$name} ?? '') }}" required>
        </x-field>
    @endforeach
    <x-field class="span-2" label="Commentaires" name="comments">
        <textarea name="comments" rows="4" required minlength="10" maxlength="2000">{{ old('comments', $evaluation?->comments ?? '') }}</textarea>
    </x-field>
    <x-field class="span-2" label="Recommandations" name="recommendations">
        <textarea name="recommendations" rows="4" maxlength="2000">{{ old('recommendations', $evaluation?->recommendations ?? '') }}</textarea>
    </x-field>
</div>
<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('evaluations.index') }}">Annuler</a>
    <button class="btn btn-primary" type="submit">{{ !empty($evaluation) ? 'Enregistrer' : 'Ajouter l\'évaluation' }}</button>
</div>
