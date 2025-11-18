<?php

namespace App\Http\Controllers;

use App\Application\Services\RegisterInventoryMovementService;
use App\Infrastructure\Persistence\EloquentInventoryMovementRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Material;
use App\Models\InventoryMovement;

class InventoryMovementController extends Controller
{
    private RegisterInventoryMovementService $registerInventoryMovementService;

    public function __construct()
    {
        $repository = new EloquentInventoryMovementRepository();
        $this->registerInventoryMovementService = new RegisterInventoryMovementService($repository);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $repo = new EloquentInventoryMovementRepository();
            $inventoryMovements = $repo->getAll();
            return view('inventory_movements.index', compact('inventoryMovements'));
        } catch (\Exception $e) {
            Log::error('Error al listar movimientos: ' . $e->getMessage());
            return redirect()->route('inventory_movements.index')
                ->with('error', 'Ocurrió un error al cargar la lista de movimientos.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $materials = DB::table('materiales')->get();
        return view('inventory_movements.create', compact('materials'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'material_id' => 'required|exists:materiales,id',
            'tipo_movimiento' => 'required|in:entrada,salida,ajuste',
            'cantidad' => 'required|integer|min:1',
            'fecha_movimiento' => 'required|date',
            'descripcion' => 'nullable|string|max:255',
        ]);

        try {
            $validated['user_id'] = auth()->id() ?? 1;
            $this->registerInventoryMovementService->execute($validated);
            return redirect()->route('inventory_movements.index')
                ->with('mensaje', 'Movimiento creado exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear movimiento: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Ocurrió un error al crear el movimiento. Por favor, inténtelo de nuevo.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(InventoryMovement $inventoryMovement)
    {
        return view('inventory_movements.show', compact('inventoryMovement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InventoryMovement $inventoryMovement)
    {
        $materials = Material::all();
        return view('inventory_movements.edit', compact('inventoryMovement', 'materials'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventoryMovement $inventoryMovement)
    {
        $validated = $request->validate([
            'material_id' => 'required|exists:materiales,id',
            'tipo_movimiento' => 'required|in:entrada,salida,ajuste',
            'cantidad' => 'required|integer|min:1',
            'fecha_movimiento' => 'required|date',
            'descripcion' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $validated['user_id'] = Auth::id();
            $inventoryMovement->update($validated);
            DB::commit();
            return redirect()->route('inventory_movements.index')
                ->with('mensaje', 'Movimiento actualizado exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al actualizar movimiento: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Ocurrió un error al actualizar el movimiento. Por favor, inténtelo de nuevo.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventoryMovement $inventoryMovement)
    {
        try {
            if ($inventoryMovement->delete()) {
                return redirect()->route('inventory_movements.index')
                    ->with('mensaje', 'Movimiento eliminado exitosamente.');
            } else {
                return back()->with('error', 'No se pudo eliminar el movimiento por un motivo desconocido.');
            }
        } catch (\Exception $e) {
            Log::error('Error al eliminar movimiento: ' . $e->getMessage());
            return back()
                ->with('error', 'Ocurrió un error al eliminar el movimiento. Es posible que esté siendo usado en otras partes del sistema.');
        }
    }
}
