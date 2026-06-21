<?php

namespace App\Http\Controllers\Api;

use App\Models\Documento;
use Illuminate\Http\Request;
use App\Http\Requests\DocumentoRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentoResource;

class DocumentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $documentos = Documento::paginate();

        return DocumentoResource::collection($documentos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DocumentoRequest $request): JsonResponse
    {
        $documento = Documento::create($request->validated());

        return response()->json(new DocumentoResource($documento));
    }

    /**
     * Display the specified resource.
     */
    public function show(Documento $documento): JsonResponse
    {
        return response()->json(new DocumentoResource($documento));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DocumentoRequest $request, Documento $documento): JsonResponse
    {
        $documento->update($request->validated());

        return response()->json(new DocumentoResource($documento));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Documento $documento): Response
    {
        $documento->delete();

        return response()->noContent();
    }
}
