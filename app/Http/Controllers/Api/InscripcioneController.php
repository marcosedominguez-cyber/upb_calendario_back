<?php

namespace App\Http\Controllers\Api;

use App\Models\Inscripcione;
use Illuminate\Http\Request;
use App\Http\Requests\InscripcioneRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\InscripcioneResource;

class InscripcioneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $inscripciones = Inscripcione::paginate();

        return InscripcioneResource::collection($inscripciones);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InscripcioneRequest $request): JsonResponse
    {
        $inscripcione = Inscripcione::create($request->validated());

        return response()->json(new InscripcioneResource($inscripcione));
    }

    /**
     * Display the specified resource.
     */
    public function show(Inscripcione $inscripcione): JsonResponse
    {
        return response()->json(new InscripcioneResource($inscripcione));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InscripcioneRequest $request, Inscripcione $inscripcione): JsonResponse
    {
        $inscripcione->update($request->validated());

        return response()->json(new InscripcioneResource($inscripcione));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Inscripcione $inscripcione): Response
    {
        $inscripcione->delete();

        return response()->noContent();
    }
}
