<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovimientoRequest;
use App\Services\InventoryService;
use App\Exceptions\InsufficientStockException;
use App\Models\Cliente;
use App\Models\Material;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Throwable;

class MovimientoController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Esta vista contendrá el componente Livewire para mostrar los movimientos
        return view('admin.movimientos.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $materials = Material::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('nombre')->get();
        $clientes = Cliente::orderBy('nombre')->get();

        return view('admin.movimientos.create', compact('materials', 'proveedores', 'clientes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMovimientoRequest $request)
    {
        try {
            $this->inventoryService->registrarMovimiento($request->validated());

            return redirect()->route('admin.movimientos.index')->with('success', 'Movimiento registrado exitosamente.');

        } catch (InsufficientStockException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Ocurrió un error inesperado al registrar el movimiento.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Lógica para mostrar un movimiento específico
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // No se editan los movimientos, se crean ajustes para corregir.
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // No se editan los movimientos, se crean ajustes para corregir.
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Lógica para anular/eliminar un movimiento, si aplica.
        abort(404);
    }
}
