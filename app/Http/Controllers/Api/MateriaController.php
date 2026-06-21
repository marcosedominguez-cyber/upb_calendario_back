<?php

namespace App\Http\Controllers\Api;

use App\Models\Materia;
use Illuminate\Http\Request;
use App\Http\Requests\MateriaRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\MateriaResource;

class MateriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $materias = Materia::paginate();

        return MateriaResource::collection($materias);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MateriaRequest $request): JsonResponse
    {
        $materia = Materia::create($request->validated());

        return response()->json(new MateriaResource($materia));
    }

    /**
     * Display the specified resource.
     */
    public function show(Materia $materia): JsonResponse
    {
        return response()->json(new MateriaResource($materia));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MateriaRequest $request, Materia $materia): JsonResponse
    {
        $materia->update($request->validated());

        return response()->json(new MateriaResource($materia));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Materia $materia): Response
    {
        $materia->delete();

        return response()->noContent();
    }
}
