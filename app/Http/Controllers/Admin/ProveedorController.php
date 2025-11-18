<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $perPage = $request->query('per_page', 10);

        $query = Proveedor::query();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                                $q->where('nombre', 'like', '%' . $search . '%')
                                    ->orWhere('ruc', 'like', '%' . $search . '%')
                                    ->orWhere('direccion', 'like', '%' . $search . '%')
                                    ->orWhere('correo', 'like', '%' . $search . '%');
            });
        }

        $proveedores = $query->orderBy('nombre')->paginate($perPage)->withQueryString();
        return view('admin.proveedores.index', compact('proveedores', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.proveedores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ruc' => 'required|string|max:11|unique:proveedores,ruc',
            'direccion' => 'nullable|string',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:255',
        ]);

        $proveedor = Proveedor::create($validated);

        return redirect()
            ->route('admin.proveedores.index')
            ->with('success', 'Proveedor creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proveedor $proveedor)
    {
        $proveedor->load('materiales');
        return view('admin.proveedores.show', compact('proveedor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proveedor $proveedor)
    {
        return view('admin.proveedores.edit', compact('proveedor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proveedor $proveedor)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ruc' => 'required|string|max:11|unique:proveedores,ruc,' . $proveedor->id,
            'direccion' => 'nullable|string',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:255',
        ]);

        $proveedor->update($validated);

        return redirect()
            ->route('admin.proveedores.index')
            ->with('success', 'Proveedor actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proveedor $proveedor)
    {
        try {
            // Verificar si tiene materiales asociados
            if ($proveedor->materiales()->count() > 0) {
                return redirect()
                    ->route('admin.proveedores.index')
                    ->with('error', 'No se puede eliminar el proveedor porque tiene materiales asociados.');
            }

            $proveedor->delete();

            return redirect()
                ->route('admin.proveedores.index')
                ->with('success', 'Proveedor eliminado exitosamente.');

        } catch (\Exception $e) {
            return redirect()
                ->route('admin.proveedores.index')
                ->with('error', 'Error al eliminar el proveedor.');
        }
    }
}
