<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InventoryMovement;
use Illuminate\Support\Facades\Log;

class InventoryMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $inventoryMovements = InventoryMovement::with(['user', 'material', 'provider', 'client'])->latest()->get();
            return view('supervisor.inventory_movements.index', compact('inventoryMovements'));
        } catch (\Exception $e) {
            Log::error('Error al listar movimientos de inventario (Supervisor): ' . $e->getMessage());
            return redirect()->route('supervisor.dashboard')
                ->with('error', 'Ocurrió un error al cargar la lista de movimientos de inventario.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InventoryMovement $inventoryMovement)
    {
        return view('supervisor.inventory_movements.edit', compact('inventoryMovement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventoryMovement $inventoryMovement)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1',
            'fecha_movimiento' => 'required|date',
            'calidad' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $inventoryMovement->update($request->all());

        return redirect()->route('supervisor.inventory_movements.index')->with('success', 'Movimiento actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
