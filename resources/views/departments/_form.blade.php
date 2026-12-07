@csrf
@if (!empty($department))
    @method('PUT')
@endif

<div class="form-grid">
    <x-field label="Nom" name="name">
        <input type="text" name="name" value="{{ old('name', $department?->name ?? '') }}" required maxlength="100">
    </x-field>
    <x-field label="Description" name="description">
        <input type="text" name="description" value="{{ old('description', $department?->description ?? '') }}" maxlength="500">
    </x-field>
</div>
<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('departments.index') }}">Annuler</a>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
</div>
