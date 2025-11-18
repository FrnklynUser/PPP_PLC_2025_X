<?php

namespace App\Http\Controllers;

use App\Models\Chofer;
use App\Models\EmpresaTransporte;
use Illuminate\Http\Request;

class ChoferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $query = Chofer::with('empresaTransporte');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', '%' . $search . '%')
                  ->orWhere('apellidos', 'like', '%' . $search . '%')
                  ->orWhere('dni', 'like', '%' . $search . '%')
                  ->orWhere('licencia', 'like', '%' . $search . '%')
                  ->orWhereHas('empresaTransporte', function($sq) use ($search) {
                      $sq->where('nombre_razon_social', 'like', '%' . $search . '%');
                  });
            });
        }
        
        $choferes = $query->latest()->paginate(5)->withQueryString();
        return view('admin.choferes.index', compact('choferes', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $empresas = EmpresaTransporte::all();
        return view('admin.choferes.create', compact('empresas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'dni' => 'required|string|unique:choferes,dni|max:255',
            'licencia' => 'required|string|unique:choferes,licencia|max:255',
            'direccion' => 'nullable|string|max:255',
            'celular' => 'nullable|string|max:20',
            'nextel' => 'nullable|string|max:20',
            'empresa_transporte_id' => 'required|exists:empresas_transporte,id',
        ]);
        
        Chofer::create($request->all());
        
        return redirect()->route('choferes.index')->with('success', 'Chofer creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Chofer $chofer)
    {
        $chofer->load('empresaTransporte');
        return view('admin.choferes.show', compact('chofer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chofer $chofer)
    {
        $empresas = EmpresaTransporte::all();
        return view('admin.choferes.edit', compact('chofer', 'empresas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chofer $chofer)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'dni' => 'required|string|unique:choferes,dni,' . $chofer->id . '|max:255',
            'licencia' => 'required|string|unique:choferes,licencia,' . $chofer->id . '|max:255',
            'direccion' => 'nullable|string|max:255',
            'celular' => 'nullable|string|max:20',
            'nextel' => 'nullable|string|max:20',
            'empresa_transporte_id' => 'required|exists:empresas_transporte,id',
        ]);
        
        $chofer->update($request->all());
        
        return redirect()->route('choferes.index')->with('success', 'Chofer actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chofer $chofer)
    {
        $chofer->delete();
        return redirect()->route('choferes.index')->with('success', 'Chofer eliminado exitosamente.');
    }
}
