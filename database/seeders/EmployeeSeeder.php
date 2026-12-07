<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::query()->pluck('id', 'name');

        $employees = [
            ['EMP001', 'Amina', 'El Fassi', 'amina.elfassi@entreprise.ma', '0661123401', '12 rue Ibn Khaldoun, Casablanca', 'femme', '1990-04-12', '2018-09-03', 'Responsable des ressources humaines', 'Ressources Humaines', 22000, 'actif'],
            ['EMP002', 'Youssef', 'Bennani', 'youssef.bennani@entreprise.ma', '0661123402', '8 avenue Hassan II, Rabat', 'homme', '1994-11-02', '2021-02-15', 'Développeur full stack', 'Informatique', 16000, 'actif'],
            ['EMP003', 'Sara', 'Idrissi', 'sara.idrissi@entreprise.ma', '0661123403', '25 boulevard Zerktouni, Casablanca', 'femme', '1988-07-21', '2016-04-11', 'Comptable senior', 'Finance et comptabilité', 18000, 'actif'],
            ['EMP004', 'Omar', 'Tazi', 'omar.tazi@entreprise.ma', '0661123404', '4 rue des Orangers, Marrakech', 'homme', '1992-01-30', '2019-10-01', 'Chef de projet marketing', 'Marketing', 17500, 'actif'],
            ['EMP005', 'Leila', 'Chraibi', 'leila.chraibi@entreprise.ma', '0661123405', '18 rue Allal Ben Abdellah, Fès', 'femme', '1996-05-18', '2022-06-06', 'Chargée de clientèle', 'Commercial', 12000, 'actif'],
            ['EMP006', 'Mehdi', 'Alaoui', 'mehdi.alaoui@entreprise.ma', '0661123406', '41 lotissement Al Manar, Rabat', 'homme', '1987-09-09', '2015-01-12', 'Administrateur systèmes', 'Informatique', 19000, 'actif'],
            ['EMP007', 'Nadia', 'Berrada', 'nadia.berrada@entreprise.ma', '0661123407', '7 rue Moulay Ismail, Salé', 'femme', '1995-12-03', '2023-03-20', 'Chargée de recrutement', 'Ressources Humaines', 11000, 'actif'],
            ['EMP008', 'Karim', 'Benjelloun', 'karim.benjelloun@entreprise.ma', '0661123408', '63 avenue des FAR, Casablanca', 'homme', '1985-03-14', '2014-09-01', 'Contrôleur de gestion', 'Finance et comptabilité', 21000, 'actif'],
            ['EMP009', 'Hind', 'Amrani', 'hind.amrani@entreprise.ma', '0661123409', '2 résidence Anfa, Casablanca', 'femme', '1998-08-25', '2024-01-08', 'Community manager', 'Marketing', 9500, 'actif'],
            ['EMP010', 'Adam', 'Squalli', 'adam.squalli@entreprise.ma', '0661123410', '15 rue de la Liberté, Tanger', 'homme', '1997-02-11', '2023-11-13', 'Développeur backend', 'Informatique', 15000, 'actif'],
            ['EMP011', 'Fatima Zahra', 'Ouazzani', 'fatimazahra.ouazzani@entreprise.ma', '0661123411', '29 boulevard Mohammed V, Rabat', 'femme', '1991-06-27', '2017-05-22', 'Responsable commerciale', 'Commercial', 20000, 'actif'],
            ['EMP012', 'Rachid', 'El Mansouri', 'rachid.elmansouri@entreprise.ma', '0661123412', '10 rue Patrice Lumumba, Casablanca', 'homme', '1983-10-05', '2012-03-01', 'Chef de projet informatique', 'Informatique', 23000, 'inactif'],
        ];

        foreach ($employees as $row) {
            Employee::query()->create([
                'matricule' => $row[0],
                'first_name' => $row[1],
                'last_name' => $row[2],
                'email' => $row[3],
                'phone' => $row[4],
                'address' => $row[5],
                'gender' => $row[6],
                'birth_date' => $row[7],
                'hire_date' => $row[8],
                'position' => $row[9],
                'department_id' => $departments[$row[10]],
                'salary' => $row[11],
                'status' => $row[12],
                'leave_balance' => 30,
            ]);
        }
    }
}
