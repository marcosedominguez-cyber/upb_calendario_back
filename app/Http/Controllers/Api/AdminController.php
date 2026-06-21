<?php

namespace App\Http\Controllers\Api;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Requests\AdminRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\AdminResource;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $admins = Admin::paginate();

        return AdminResource::collection($admins);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request): JsonResponse
    {
        $admin = Admin::create($request->validated());

        return response()->json(new AdminResource($admin));
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin): JsonResponse
    {
        return response()->json(new AdminResource($admin));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminRequest $request, Admin $admin): JsonResponse
    {
        $admin->update($request->validated());

        return response()->json(new AdminResource($admin));
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(Admin $admin): Response
    {
        $admin->delete();

        return response()->noContent();
    }
}
