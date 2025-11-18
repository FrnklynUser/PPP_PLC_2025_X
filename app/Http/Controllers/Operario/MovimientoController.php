<?php

namespace App\Http\Controllers\Operario;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Proveedor;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    public function index()
    {
        $movimientos = MovimientoInventario::latest()->paginate(10);
        return view('operario.movimientos.index', compact('movimientos'));
    }

    public function create()
    {
        // For now, redirect to the create entrada form.
        // A more complex implementation might offer a choice between entrada and salida.
        return redirect()->route('operario.movimientos.entrada.create');
    }

    public function createSalida()
    {
        $materiales = Material::all();
        $clientes = \App\Models\Cliente::all(); // Assuming Cliente model exists
        return view('operario.movimientos.salida.create', compact('materiales', 'clientes'));
    }

    public function createEntrada()
    {
        $materiales = Material::all();
        $proveedores = Proveedor::all();
        return view('operario.movimientos.entrada.create', compact('materiales', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'material_id' => 'required|exists:materiales,id',
            'proveedor_id' => 'required|exists:proveedores,id',
            'calidad' => 'required|string|max:255',
            'peso' => 'required|numeric|min:0',
            'fecha' => 'required|date',
            'observaciones' => 'nullable|string',
        ]);

        MovimientoInventario::create([
            'tipo_movimiento' => 'entrada',
            'material_id' => $request->material_id,
            'proveedor_id' => $request->proveedor_id,
            'cliente_id' => null,
            'calidad' => $request->calidad,
            'peso' => $request->peso,
            'fecha' => $request->fecha,
            'observaciones' => $request->observaciones,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('operario.dashboard')->with('success', 'Entrada de material registrada correctamente.');
    }
}
