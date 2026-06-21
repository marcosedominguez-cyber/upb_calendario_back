<?php

namespace App\Http\Controllers\Api;

use App\Models\HorarioMaterium;
use Illuminate\Http\Request;
use App\Http\Requests\HorarioMateriumRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\HorarioMateriumResource;

class HorarioMateriumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $horarioMateria = HorarioMaterium::paginate();

        return HorarioMateriumResource::collection($horarioMateria);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HorarioMateriumRequest $request): JsonResponse
    {
        $horarioMaterium = HorarioMaterium::create($request->validated());

        return response()->json(new HorarioMateriumResource($horarioMaterium));
    }

    /**
     * Display the specified resource.
     */
    public function show(HorarioMaterium $horarioMaterium): JsonResponse
    {
        return response()->json(new HorarioMateriumResource($horarioMaterium));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HorarioMateriumRequest $request, HorarioMaterium $horarioMaterium): JsonResponse
    {
        $horarioMaterium->update($request->validated());

        return response()->json(new HorarioMateriumResource($horarioMaterium));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(HorarioMaterium $horarioMaterium): Response
    {
        $horarioMaterium->delete();

        return response()->noContent();
    }
}
