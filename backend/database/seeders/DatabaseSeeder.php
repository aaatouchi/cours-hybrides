<?php

namespace Database\Seeders;

use App\Models\Etablissement;
use App\Models\Etudiant;
use App\Models\Group;
use App\Models\Promotion;
use App\Models\Salle;
use App\Models\Student;
use App\Models\TypeCours;
use App\Models\Ville;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ville = Ville::firstOrCreate(['id' => 1], ['name' => 'Casablanca']);

        $etablissement = Etablissement::firstOrCreate(
            ['id' => 1],
            ['name' => 'UM6SS', 'ville_id' => $ville->id]
        );

        $promotion = Promotion::firstOrCreate(
            ['id' => 1],
            ['name' => 'Promotion demo', 'etablissement_id' => $etablissement->id, 'ville_id' => $ville->id]
        );

        TypeCours::firstOrCreate(['id' => 1], ['name' => 'Cours magistral']);

        Salle::firstOrCreate(
            ['id' => 1],
            ['name' => 'Salle demo', 'etablissement_id' => $etablissement->id, 'ville_id' => $ville->id]
        );

        Group::firstOrCreate(
            ['id' => 1],
            ['name' => 'Groupe demo', 'promotion_id' => $promotion->id]
        );

        collect([
            ['nom' => 'Demo', 'prenom' => 'Aya', 'email' => 'aya.demo@example.test', 'matricule' => 'ETU-001'],
            ['nom' => 'Alaoui', 'prenom' => 'Youssef', 'email' => 'youssef.alaoui@example.test', 'matricule' => 'ETU-002'],
            ['nom' => 'Benali', 'prenom' => 'Sara', 'email' => 'sara.benali@example.test', 'matricule' => 'ETU-003'],
            ['nom' => 'El Fassi', 'prenom' => 'Omar', 'email' => 'omar.elfassi@example.test', 'matricule' => 'ETU-004'],
            ['nom' => 'Naciri', 'prenom' => 'Lina', 'email' => 'lina.naciri@example.test', 'matricule' => 'ETU-005'],
        ])->each(function (array $payload) use ($promotion, $ville) {
            $student = Student::firstOrCreate(['matricule' => $payload['matricule']], $payload);
            $student->syncEtudiant(
                promotionId: $promotion->id,
                villeId: $ville->id,
                groupId: 1
            );
        });
    }
}
