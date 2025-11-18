<?php

namespace App\Http\Controllers;

use App\Models\EmpresaTransporte;
use Illuminate\Http\Request;

class EmpresaTransporteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $query = EmpresaTransporte::query();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nombre_razon_social', 'like', '%' . $search . '%')
                  ->orWhere('ruc', 'like', '%' . $search . '%')
                  ->orWhere('direccion', 'like', '%' . $search . '%');
            });
        }
        
        $empresas = $query->latest()->paginate(5)->withQueryString();
        return view('admin.empresas-transporte.index', compact('empresas', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.empresas-transporte.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_razon_social' => 'required|string|max:255',
            'ruc' => 'required|string|unique:empresas_transporte,ruc|max:255',
            'direccion' => 'nullable|string|max:255',
            'celular' => 'nullable|string|max:20',
        ]);
        
        EmpresaTransporte::create($request->all());
        
        return redirect()->route('empresas-transporte.index')->with('success', 'Empresa de transporte creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EmpresaTransporte $empresasTransporte)
    {
        return view('admin.empresas-transporte.show', compact('empresasTransporte'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmpresaTransporte $empresasTransporte)
    {
        return view('admin.empresas-transporte.edit', compact('empresasTransporte'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmpresaTransporte $empresasTransporte)
    {
        $request->validate([
            'nombre_razon_social' => 'required|string|max:255',
            'ruc' => 'required|string|unique:empresas_transporte,ruc,' . $empresasTransporte->id . '|max:255',
            'direccion' => 'nullable|string|max:255',
            'celular' => 'nullable|string|max:20',
        ]);
        
        $empresasTransporte->update($request->all());
        
        return redirect()->route('empresas-transporte.index')->with('success', 'Empresa de transporte actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmpresaTransporte $empresasTransporte)
    {
        $empresasTransporte->delete();
        return redirect()->route('empresas-transporte.index')->with('success', 'Empresa de transporte eliminada exitosamente.');
    }
}
