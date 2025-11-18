<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');
        $query = Proveedor::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', '%' . $search . '%')
                  ->orWhere('ruc', 'like', '%' . $search . '%')
                  ->orWhere('direccion', 'like', '%' . $search . '%')
                  ->orWhere('celular', 'like', '%' . $search . '%')
                      ->orWhere('correo', 'like', '%' . $search . '%');
            });
        }

        $proveedores = $query->orderBy('nombre')->paginate(5)->withQueryString();

        return view('admin.proveedores.index', compact('proveedores', 'search'));
    }

    public function create()
    {
        return view('admin.proveedores.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ruc' => 'required|string|unique:proveedores,ruc',
            'direccion' => 'nullable|string|max:255',
            'celular' => 'nullable|string|max:20',
              'correo' => 'nullable|email|max:255'
        ]);

        Proveedor::create($validated);

        return redirect()->route('admin.proveedores.index')
            ->with('success', 'Proveedor creado exitosamente.');
    }

    public function show(Proveedor $proveedor)
    {
        $proveedor->load('materiales');
        return view('admin.proveedores.show', compact('proveedor'));
    }

    public function edit(Proveedor $proveedor)
    {
        return view('admin.proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ruc' => 'required|string|unique:proveedores,ruc,' . $proveedor->id,
            'direccion' => 'nullable|string|max:255',
            'celular' => 'nullable|string|max:20',
              'correo' => 'nullable|email|max:255'
        ]);

        $proveedor->update($validated);

        return redirect()->route('admin.proveedores.index')
            ->with('success', 'Proveedor actualizado exitosamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();

        return redirect()->route('admin.proveedores.index')
            ->with('success', 'Proveedor eliminado exitosamente.');
    }
}
