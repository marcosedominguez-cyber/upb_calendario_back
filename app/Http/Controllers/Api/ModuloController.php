<?php

namespace App\Http\Controllers\Api;

use App\Models\Modulo;
use Illuminate\Http\Request;
use App\Http\Requests\ModuloRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\ModuloResource;

class ModuloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $modulos = Modulo::paginate();

        return ModuloResource::collection($modulos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ModuloRequest $request): JsonResponse
    {
        $modulo = Modulo::create($request->validated());

        return response()->json(new ModuloResource($modulo));
    }

    /**
     * Display the specified resource.
     */
    public function show(Modulo $modulo): JsonResponse
    {
        return response()->json(new ModuloResource($modulo));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ModuloRequest $request, Modulo $modulo): JsonResponse
    {
        $modulo->update($request->validated());

        return response()->json(new ModuloResource($modulo));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Modulo $modulo): Response
    {
        $modulo->delete();

        return response()->noContent();
    }
}
