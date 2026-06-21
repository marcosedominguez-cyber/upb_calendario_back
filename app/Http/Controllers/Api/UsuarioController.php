<?php

namespace App\Http\Controllers\Api;

use App\Models\Usuario;
use Illuminate\Http\Request;
use App\Http\Requests\UsuarioRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\UsuarioResource;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $usuarios = Usuario::paginate();

        return UsuarioResource::collection($usuarios);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UsuarioRequest $request): JsonResponse
    {
        $usuario = Usuario::create($request->validated());

        return response()->json(new UsuarioResource($usuario));
    }

    /**
     * Display the specified resource.
     */
    public function show(Usuario $usuario): JsonResponse
    {
        return response()->json(new UsuarioResource($usuario));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UsuarioRequest $request, Usuario $usuario): JsonResponse
    {
        $usuario->update($request->validated());

        return response()->json(new UsuarioResource($usuario));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Usuario $usuario): Response
    {
        $usuario->delete();

        return response()->noContent();
    }
}
