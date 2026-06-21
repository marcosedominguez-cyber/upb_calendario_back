<?php

namespace App\Http\Controllers\Api;

use App\Models\PlanEstudioMaterium;
use Illuminate\Http\Request;
use App\Http\Requests\PlanEstudioMateriumRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\PlanEstudioMateriumResource;

class PlanEstudioMateriumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $planEstudioMateria = PlanEstudioMaterium::paginate();

        return PlanEstudioMateriumResource::collection($planEstudioMateria);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PlanEstudioMateriumRequest $request): JsonResponse
    {
        $planEstudioMaterium = PlanEstudioMaterium::create($request->validated());

        return response()->json(new PlanEstudioMateriumResource($planEstudioMaterium));
    }

    /**
     * Display the specified resource.
     */
    public function show(PlanEstudioMaterium $planEstudioMaterium): JsonResponse
    {
        return response()->json(new PlanEstudioMateriumResource($planEstudioMaterium));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PlanEstudioMateriumRequest $request, PlanEstudioMaterium $planEstudioMaterium): JsonResponse
    {
        $planEstudioMaterium->update($request->validated());

        return response()->json(new PlanEstudioMateriumResource($planEstudioMaterium));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(PlanEstudioMaterium $planEstudioMaterium): Response
    {
        $planEstudioMaterium->delete();

        return response()->noContent();
    }
}
