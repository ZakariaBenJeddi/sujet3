<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['Ressources Humaines', 'Recrutement, administration du personnel et relations sociales.'],
            ['Informatique', 'Développement, infrastructure et support des systèmes d\'information.'],
            ['Finance et comptabilité', 'Comptabilité générale, contrôle de gestion et trésorerie.'],
            ['Marketing', 'Communication, campagnes et image de marque.'],
            ['Commercial', 'Prospection, relation client et développement des ventes.'],
        ];

        foreach ($departments as [$name, $description]) {
            Department::query()->create([
                'name' => $name,
                'description' => $description,
            ]);
        }
    }
}
