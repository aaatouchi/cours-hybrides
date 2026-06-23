<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReferenceController extends Controller
{
    private array $resources = [
        'villes' => \App\Models\Ville::class,
        'etablissements' => \App\Models\Etablissement::class,
        'promotions' => \App\Models\Promotion::class,
        'groups' => \App\Models\Group::class,
        'options' => \App\Models\Option::class,
        'salles' => \App\Models\Salle::class,
        'type-cours' => \App\Models\TypeCours::class,
        'etudiants' => \App\Models\Etudiant::class,
    ];

    public function index(Request $request, string $resource): JsonResponse
    {
        abort_unless(isset($this->resources[$resource]), 404);

        $model = $this->resources[$resource];
        $query = $model::query();

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . Str::of($request->string('q'))->trim() . '%');
        }

        return response()->json($query->paginate($request->integer('per_page', 20)));
    }
}

