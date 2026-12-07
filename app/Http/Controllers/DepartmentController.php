<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends HrController
{
    public function index()
    {
        $departments = Department::query()
            ->withCount('employees')
            ->orderBy('name')
            ->paginate(10);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        Department::query()->create($this->validated($request));

        return redirect()
            ->route('departments.index')
            ->with('success', 'Département ajouté.');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $department->update($this->validated($request, $department));

        return redirect()
            ->route('departments.index')
            ->with('success', 'Département mis à jour.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return back()->with('error', 'Impossible de supprimer un département qui contient encore des employés.');
        }

        try {
            $department->delete();
        } catch (QueryException) {
            return back()->with('error', 'Impossible de supprimer ce département.');
        }

        return redirect()
            ->route('departments.index')
            ->with('success', 'Département supprimé.');
    }

    private function validated(Request $request, ?Department $department = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('departments', 'name')->ignore($department)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
