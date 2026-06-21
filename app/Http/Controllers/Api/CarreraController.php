<?php

namespace App\Http\Controllers\Api;

use App\Models\Carrera;
use Illuminate\Http\Request;
use App\Http\Requests\CarreraRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CarreraResource;

class CarreraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $carreras = Carrera::paginate();

        return CarreraResource::collection($carreras);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CarreraRequest $request): JsonResponse
    {
        $carrera = Carrera::create($request->validated());

        return response()->json(new CarreraResource($carrera));
    }

    /**
     * Display the specified resource.
     */
    public function show(Carrera $carrera): JsonResponse
    {
        return response()->json(new CarreraResource($carrera));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CarreraRequest $request, Carrera $carrera): JsonResponse
    {
        $carrera->update($request->validated());

        return response()->json(new CarreraResource($carrera));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Carrera $carrera): Response
    {
        $carrera->delete();

        return response()->noContent();
    }
}
