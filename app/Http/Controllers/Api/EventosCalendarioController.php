<?php

namespace App\Http\Controllers\Api;

use App\Models\EventosCalendario;
use Illuminate\Http\Request;
use App\Http\Requests\EventosCalendarioRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\EventosCalendarioResource;

class EventosCalendarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $eventosCalendarios = EventosCalendario::paginate();

        return EventosCalendarioResource::collection($eventosCalendarios);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventosCalendarioRequest $request): JsonResponse
    {
        $eventosCalendario = EventosCalendario::create($request->validated());

        return response()->json(new EventosCalendarioResource($eventosCalendario));
    }

    /**
     * Display the specified resource.
     */
    public function show(EventosCalendario $eventosCalendario): JsonResponse
    {
        return response()->json(new EventosCalendarioResource($eventosCalendario));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EventosCalendarioRequest $request, EventosCalendario $eventosCalendario): JsonResponse
    {
        $eventosCalendario->update($request->validated());

        return response()->json(new EventosCalendarioResource($eventosCalendario));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(EventosCalendario $eventosCalendario): Response
    {
        $eventosCalendario->delete();

        return response()->noContent();
    }
}
