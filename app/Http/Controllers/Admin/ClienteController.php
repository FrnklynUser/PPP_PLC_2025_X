<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $perPage = $request->query('per_page', 10);

        $query = Cliente::query();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', '%' . $search . '%')
                  ->orWhere('ruc', 'like', '%' . $search . '%')
                  ->orWhere('direccion', 'like', '%' . $search . '%')
                  ->orWhere('correo', 'like', '%' . $search . '%');
            });
        }

        $clientes = $query->orderBy('nombre')->paginate($perPage)->withQueryString();
        return view('admin.clientes.index', compact('clientes', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'ruc' => 'required|string|max:20|unique:clientes,ruc',
                'direccion' => 'nullable|string',
                'celular' => 'nullable|string|max:20',
                'correo' => 'nullable|email|max:255|unique:clientes,correo',
            ]);

            $cliente = Cliente::create([
                'nombre' => $validated['nombre'],
                'ruc' => $validated['ruc'],
                'direccion' => $validated['direccion'] ?? null,
                'celular' => $validated['celular'] ?? null,
                'correo' => $validated['correo'] ?? null,
            ]);

            return redirect()
                ->route('admin.clientes.index')
                ->with('success', 'Cliente creado exitosamente.');
                
        } catch (\Exception $e) {
            \Log::error('Error al crear cliente: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Error al crear el cliente. Por favor, intente nuevamente.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        return view('admin.clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        return view('admin.clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'ruc' => 'required|string|max:20|unique:clientes,ruc,' . $cliente->id,
                'direccion' => 'nullable|string',
                'celular' => 'nullable|string|max:20',
                'correo' => 'nullable|email|max:255|unique:clientes,correo,' . $cliente->id,
            ]);

            $cliente->update([
                'nombre' => $validated['nombre'],
                'ruc' => $validated['ruc'],
                'direccion' => $validated['direccion'] ?? null,
                'celular' => $validated['celular'] ?? null,
                'correo' => $validated['correo'] ?? null,
            ]);

            return redirect()
                ->route('admin.clientes.index')
                ->with('success', 'Cliente actualizado exitosamente.');
                
        } catch (\Exception $e) {
            \Log::error('Error al actualizar cliente: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Error al actualizar el cliente. Por favor, intente nuevamente.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        try {
            $cliente->delete();

            return redirect()
                ->route('admin.clientes.index')
                ->with('success', 'Cliente eliminado exitosamente.');

        } catch (\Exception $e) {
            return redirect()
                ->route('admin.clientes.index')
                ->with('error', 'Error al eliminar el cliente.');
        }
    }
}
