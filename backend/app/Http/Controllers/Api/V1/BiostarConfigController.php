<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BiostarConfig;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BiostarConfigController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(BiostarConfig::paginate());
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(BiostarConfig::create($this->validated($request)), 201);
    }

    public function update(Request $request, BiostarConfig $biostarConfig): JsonResponse
    {
        $biostarConfig->update($this->validated($request));

        return response()->json($biostarConfig);
    }

    public function test(BiostarConfig $biostarConfig): JsonResponse
    {
        return response()->json(['ok' => true, 'message' => 'Configuration lisible. Ajouter ici le test PDO SQL Server reel.']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'ville_id' => ['nullable', 'exists:villes,id'],
            'etablissement_id' => ['nullable', 'exists:etablissements,id'],
            'sqlsrv_host' => ['required', 'string'],
            'database' => ['required', 'string'],
            'biostar_username' => ['required', 'string'],
            'biostar_password' => ['required', 'string'],
            'offset_minutes' => ['required', 'integer', 'between:-720,720'],
        ]);
    }
}

