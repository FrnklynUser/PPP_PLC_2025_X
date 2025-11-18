<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreMaterialRequest; // Placeholder, will create this later
use App\Http\Requests\UpdateMaterialRequest; // Placeholder, will create this later

/**
 * @OA\Tag(
 *     name="Materials",
 *     description="API Endpoints for Materials"
 * )
 */
class MaterialController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/materiales",
     *     tags={"Materials"},
     *     summary="Get list of materials",
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Material"))
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        $materials = Material::all();
        return response()->json($materials);
    }

    /**
     * @OA\Post(
     *     path="/api/materiales",
     *     tags={"Materials"},
     *     summary="Create a new material",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Material")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Material created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Material")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function store(StoreMaterialRequest $request): JsonResponse
    {
        $material = Material::create($request->validated());
        return response()->json($material, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/materiales/{id}",
     *     tags={"Materials"},
     *     summary="Get a specific material",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(ref="#/components/schemas/Material")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Material not found"
     *     )
     * )
     */
    public function show(Material $material): JsonResponse
    {
        return response()->json($material);
    }

    /**
     * @OA\Put(
     *     path="/api/materiales/{id}",
     *     tags={"Materials"},
     *     summary="Update an existing material",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Material")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Material updated successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Material")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Material not found"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function update(UpdateMaterialRequest $request, Material $material): JsonResponse
    {
        $material->update($request->validated());
        return response()->json($material);
    }

    /**
     * @OA\Delete(
     *     path="/api/materiales/{id}",
     *     tags={"Materials"},
     *     summary="Delete a material",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Material deleted successfully"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Material not found"
     *     )
     * )
     */
    public function destroy(Material $material): JsonResponse
    {
        $material->delete();
        return response()->json(null, 204);
    }
}
