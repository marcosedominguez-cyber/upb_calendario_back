<?php

namespace App\Http\Controllers\Api;

use App\Models\PlanEstudio;
use Illuminate\Http\Request;
use App\Http\Requests\PlanEstudioRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\PlanEstudioResource;

class PlanEstudioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $planEstudios = PlanEstudio::paginate();

        return PlanEstudioResource::collection($planEstudios);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PlanEstudioRequest $request): JsonResponse
    {
        $planEstudio = PlanEstudio::create($request->validated());

        return response()->json(new PlanEstudioResource($planEstudio));
    }

    /**
     * Display the specified resource.
     */
    public function show(PlanEstudio $planEstudio): JsonResponse
    {
        return response()->json(new PlanEstudioResource($planEstudio));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PlanEstudioRequest $request, PlanEstudio $planEstudio): JsonResponse
    {
        $planEstudio->update($request->validated());

        return response()->json(new PlanEstudioResource($planEstudio));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(PlanEstudio $planEstudio): Response
    {
        $planEstudio->delete();

        return response()->noContent();
    }
}
