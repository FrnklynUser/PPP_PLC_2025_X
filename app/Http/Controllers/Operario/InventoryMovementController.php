<?php

namespace App\Http\Controllers\Operario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\Provider;
use App\Models\InventoryMovement;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class InventoryMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $inventoryMovements = InventoryMovement::where('user_id', Auth::id())
                                 ->with('material', 'provider', 'client')
                                 ->latest()
                                 ->get();

            return view('operario.inventory_movements.index', compact('inventoryMovements'));
        } catch (\Exception $e) {
            Log::error('Error al listar movimientos de inventario: ' . $e->getMessage());
            return redirect()->route('operario.dashboard')
                ->with('error', 'Ocurrió un error al cargar la lista de movimientos de inventario.');
        }
    }

    /**
     * Show the form for creating a new resource (entrada).
     */
    public function create()
    {
        $materials = Material::all();
        $providers = Provider::all();
        return view('operario.inventory_movements.create', compact('materials', 'providers'));
    }

    /**
     * Show the form for creating a new resource (salida).
     */
    public function createSalida()
    {
        $materials = Material::all();
        $clients = Client::all();
        return view('operario.inventory_movements.create_salida', compact('materials', 'clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'material_id' => ['required', 'exists:materiales,id'],
            'calidad' => ['required', 'string', Rule::in(['A', 'B', 'C'])],
            'cantidad' => ['required', 'numeric', 'min:0'],
            'fecha_movimiento' => ['required', 'date'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'tipo_movimiento' => ['required', 'string', Rule::in(['entrada', 'salida'])],
        ];

        if ($request->tipo_movimiento === 'entrada') {
            $rules['proveedor_id'] = ['required', 'exists:proveedores,id'];
        } elseif ($request->tipo_movimiento === 'salida') {
            $rules['cliente_id'] = ['required', 'exists:clientes,id'];
        }

        $messages = [
            'material_id.required' => 'El campo Tipo de Material es obligatorio.',
            'material_id.exists' => 'El Tipo de Material seleccionado no es válido.',
            'calidad.required' => 'El campo Calidad es obligatorio.',
            'calidad.in' => 'La Calidad seleccionada no es válida.',
            'cantidad.required' => 'El campo Cantidad es obligatorio.',
            'cantidad.numeric' => 'El campo Cantidad debe ser un número.',
            'cantidad.min' => 'El campo Cantidad debe ser al menos 0.',
            'proveedor_id.required' => 'El campo Proveedor es obligatorio.',
            'proveedor_id.exists' => 'El Proveedor seleccionado no es válido.',
            'cliente_id.required' => 'El campo Cliente es obligatorio.',
            'cliente_id.exists' => 'El Cliente seleccionado no es válido.',
            'fecha_movimiento.required' => 'El campo Fecha de Movimiento es obligatorio.',
            'fecha_movimiento.date' => 'El campo Fecha de Movimiento debe ser una fecha válida.',
            'tipo_movimiento.required' => 'El campo Tipo de Movimiento es obligatorio.',
            'tipo_movimiento.in' => 'El Tipo de Movimiento seleccionado no es válido.',
        ];

        $request->validate($rules, $messages);

        $data = [
            'material_id' => $request->material_id,
            'tipo_movimiento' => $request->tipo_movimiento,
            'cantidad' => $request->cantidad,
            'fecha_movimiento' => $request->fecha_movimiento,
            'descripcion' => $request->descripcion,
            'user_id' => Auth::id(),
            'calidad' => $request->calidad,
        ];

        if ($request->tipo_movimiento === 'entrada') {
            $data['proveedor_id'] = $request->proveedor_id;
            $data['cliente_id'] = null;
        } elseif ($request->tipo_movimiento === 'salida') {
            $data['cliente_id'] = $request->cliente_id;
            $data['proveedor_id'] = null;
        }

        InventoryMovement::create($data);

        return redirect()->route('operario.dashboard')->with('success', 'Movimiento registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(InventoryMovement $inventoryMovement)
    {
        return view('operario.inventory_movements.show', compact('inventoryMovement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InventoryMovement $inventoryMovement)
    {
        $materials = Material::all();
        $providers = Provider::all();
        $clients = Client::all();
        return view('operario.inventory_movements.edit', compact('inventoryMovement', 'materials', 'providers', 'clients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventoryMovement $inventoryMovement)
    {
        $rules = [
            'material_id' => ['required', 'exists:materiales,id'],
            'calidad' => ['required', 'string', Rule::in(['A', 'B', 'C'])],
            'cantidad' => ['required', 'numeric', 'min:0'],
            'fecha_movimiento' => ['required', 'date'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'tipo_movimiento' => ['required', 'string', Rule::in(['entrada', 'salida'])],
        ];

        if ($request->tipo_movimiento === 'entrada') {
            $rules['proveedor_id'] = ['required', 'exists:proveedores,id'];
        } elseif ($request->tipo_movimiento === 'salida') {
            $rules['cliente_id'] = ['required', 'exists:clientes,id'];
        }

        $messages = [
            'material_id.required' => 'El campo Tipo de Material es obligatorio.',
            'material_id.exists' => 'El Tipo de Material seleccionado no es válido.',
            'calidad.required' => 'El campo Calidad es obligatorio.',
            'calidad.in' => 'La Calidad seleccionada no es válida.',
            'cantidad.required' => 'El campo Cantidad es obligatorio.',
            'cantidad.numeric' => 'El campo Cantidad debe ser un número.',
            'cantidad.min' => 'El campo Cantidad debe ser al menos 0.',
            'proveedor_id.required' => 'El campo Proveedor es obligatorio.',
            'proveedor_id.exists' => 'El Proveedor seleccionado no es válido.',
            'cliente_id.required' => 'El campo Cliente es obligatorio.',
            'cliente_id.exists' => 'El Cliente seleccionado no es válido.',
            'fecha_movimiento.required' => 'El campo Fecha de Movimiento es obligatorio.',
            'fecha_movimiento.date' => 'El campo Fecha de Movimiento debe ser una fecha válida.',
            'tipo_movimiento.required' => 'El campo Tipo de Movimiento es obligatorio.',
            'tipo_movimiento.in' => 'El Tipo de Movimiento seleccionado no es válido.',
        ];

        $request->validate($rules, $messages);

        $data = [
            'material_id' => $request->material_id,
            'tipo_movimiento' => $request->tipo_movimiento,
            'cantidad' => $request->cantidad,
            'fecha_movimiento' => $request->fecha_movimiento,
            'descripcion' => $request->descripcion,
            'user_id' => Auth::id(),
            'calidad' => $request->calidad,
        ];

        if ($request->tipo_movimiento === 'entrada') {
            $data['proveedor_id'] = $request->proveedor_id;
            $data['cliente_id'] = null;
        } elseif ($request->tipo_movimiento === 'salida') {
            $data['cliente_id'] = $request->cliente_id;
            $data['proveedor_id'] = null;
        }

        $inventoryMovement->update($data);

        return redirect()->route('operario.dashboard')->with('success', 'Movimiento actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventoryMovement $inventoryMovement)
    {
        try {
            if ($inventoryMovement->delete()) {
                return redirect()->route('operario.dashboard')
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
