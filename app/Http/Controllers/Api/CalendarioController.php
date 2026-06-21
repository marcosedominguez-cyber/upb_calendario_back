<?php

namespace App\Http\Controllers\Api;

use App\Models\Calendario;
use Illuminate\Http\Request;
use App\Http\Requests\CalendarioRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CalendarioResource;

class CalendarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $calendarios = Calendario::paginate();

        return CalendarioResource::collection($calendarios);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CalendarioRequest $request): JsonResponse
    {
        $calendario = Calendario::create($request->validated());

        return response()->json(new CalendarioResource($calendario));
    }

    /**
     * Display the specified resource.
     */
    public function show(Calendario $calendario): JsonResponse
    {
        return response()->json(new CalendarioResource($calendario));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CalendarioRequest $request, Calendario $calendario): JsonResponse
    {
        $calendario->update($request->validated());

        return response()->json(new CalendarioResource($calendario));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Calendario $calendario): Response
    {
        $calendario->delete();

        return response()->noContent();
    }
}
