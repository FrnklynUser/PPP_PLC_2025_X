<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MovimientoInventario;

class MovimientoController extends Controller
{
	/**
	 * Display a listing of the resource for supervisors.
	 */
	public function index()
	{
		$movimientos = MovimientoInventario::latest()->paginate(15);
		return view('supervisor.movimientos.index', compact('movimientos'));
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit($id)
	{
		$movimiento = MovimientoInventario::findOrFail($id);
		return view('supervisor.movimientos.edit', compact('movimiento'));
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, $id)
	{
		$request->validate([
			'cantidad' => 'required|numeric|min:0',
			'fecha_movimiento' => 'required|date',
			'calidad' => 'nullable|string|max:255',
			'descripcion' => 'nullable|string',
		]);

		$movimiento = MovimientoInventario::findOrFail($id);
		$movimiento->cantidad = $request->input('cantidad');
		$movimiento->fecha_movimiento = $request->input('fecha_movimiento');
		$movimiento->calidad = $request->input('calidad');
		$movimiento->descripcion = $request->input('descripcion');
		$movimiento->save();

		return redirect()->route('supervisor.movimientos.index')->with('success', 'Movimiento actualizado correctamente.');
	}
}

