<?php

namespace App\Http\Controllers;

use App\Models\Camion;
use App\Models\EmpresaTransporte;
use Illuminate\Http\Request;

class CamionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $query = Camion::with('empresaTransporte');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('placa', 'like', '%' . $search . '%')
                  ->orWhere('marca', 'like', '%' . $search . '%')
                  ->orWhere('modelo', 'like', '%' . $search . '%')
                  ->orWhereHas('empresaTransporte', function($sq) use ($search) {
                      $sq->where('nombre_razon_social', 'like', '%' . $search . '%');
                  });
            });
        }
        
        $camiones = $query->latest()->paginate(5)->withQueryString();
        return view('admin.camiones.index', compact('camiones', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $empresas = EmpresaTransporte::all();
        return view('admin.camiones.create', compact('empresas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|string|unique:camiones,placa|max:255',
            'marca' => 'required|string|max:255',
            'modelo' => 'nullable|string|max:255',
            'capacidad' => 'nullable|string|max:255',
            'empresa_transporte_id' => 'required|exists:empresas_transporte,id',
        ]);
        
        Camion::create($request->all());
        
        return redirect()->route('camiones.index')->with('success', 'Camión creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Camion $camion)
    {
        $camion->load('empresaTransporte');
        return view('admin.camiones.show', compact('camion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Camion $camion)
    {
        $empresas = EmpresaTransporte::all();
        return view('admin.camiones.edit', compact('camion', 'empresas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Camion $camion)
    {
        $request->validate([
            'placa' => 'required|string|unique:camiones,placa,' . $camion->id . '|max:255',
            'marca' => 'required|string|max:255',
            'modelo' => 'nullable|string|max:255',
            'capacidad' => 'nullable|string|max:255',
            'empresa_transporte_id' => 'required|exists:empresas_transporte,id',
        ]);
        
        $camion->update($request->all());
        
        return redirect()->route('camiones.index')->with('success', 'Camión actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Camion $camion)
    {
        $camion->delete();
        return redirect()->route('camiones.index')->with('success', 'Camión eliminado exitosamente.');
    }
}
