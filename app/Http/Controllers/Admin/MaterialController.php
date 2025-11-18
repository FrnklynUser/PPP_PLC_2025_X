<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     * Usa componente Livewire para la tabla
     */
    public function index(Request $request)
    {
        $search = $request->query('q');

        $query = Material::with('proveedor');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', '%' . $search . '%')
                  ->orWhere('descripcion', 'like', '%' . $search . '%')
                  ->orWhere('unidad_medida', 'like', '%' . $search . '%');
            })->orWhereHas('proveedor', function($q) use ($search) {
                $q->where('nombre', 'like', '%' . $search . '%');
            });
        }

        $materiales = $query->orderBy('nombre')->paginate(10)->withQueryString();
        return view('admin.materials.index', compact('materiales', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $proveedores = Proveedor::orderBy('nombre')->get();
        return view('admin.materials.create', compact('proveedores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:materiales,nombre',
            'descripcion' => 'nullable|string',
            'unidad_medida' => 'required|string|max:255',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'cantidad_inicial' => 'nullable|numeric|min:0',
        ]);

        // Crear el material (cantidad_inicial no es fillable en Material, se usa solo para crear el movimiento)
        $material = Material::create($validated);

        // Si se proporcionó una cantidad inicial, generar un movimiento de tipo 'entrada'
        $cantidadInicial = $request->input('cantidad_inicial');
        if (!empty($cantidadInicial) && $cantidadInicial > 0) {
            \App\Models\MovimientoInventario::create([
                'material_id' => $material->id,
                'user_id' => auth()->id(),
                'tipo_movimiento' => 'entrada',
                'cantidad' => $cantidadInicial,
                'fecha_movimiento' => now(),
                'descripcion' => 'Stock inicial al crear material',
                'proveedor_id' => $validated['proveedor_id'] ?? null,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Material creado exitosamente.',
                'material' => $material->load('proveedor')
            ]);
        }

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Material creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Material $material)
    {
        $material->load(['proveedor', 'movimientosInventario.user']);
        return view('admin.materials.show', compact('material'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Material $material)
    {
        $proveedores = Proveedor::orderBy('nombre')->get();
        return view('admin.materials.edit', compact('material', 'proveedores'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Material $material)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:materiales,nombre,' . $material->id,
            'descripcion' => 'nullable|string',
            'unidad_medida' => 'required|string|max:255',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'cantidad_agregar' => 'nullable|numeric|min:0',
        ]);

        // Procesar el ingreso de stock si se proporciona
        if (!empty($validated['cantidad_agregar']) && $validated['cantidad_agregar'] > 0) {
            // Crear un movimiento de inventario de tipo "entrada"
            \App\Models\MovimientoInventario::create([
                'material_id' => $material->id,
                'user_id' => auth()->id(),
                'tipo_movimiento' => 'entrada',
                'cantidad' => $validated['cantidad_agregar'],
                'fecha_movimiento' => now(),
                'descripcion' => 'Ingreso de mercancía - Actualización de stock',
            ]);
        }

        // Remover cantidad_agregar del array validado antes de actualizar
        unset($validated['cantidad_agregar']);

        $material->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Material actualizado exitosamente.',
                'material' => $material->load('proveedor')
            ]);
        }

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Material actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Material $material)
    {
        try {
            // Verificar si tiene movimientos
            if ($material->movimientosInventario()->count() > 0) {
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No se puede eliminar el material porque tiene movimientos de inventario asociados.'
                    ], 422);
                }

                return redirect()
                    ->route('admin.materials.index')
                    ->with('error', 'No se puede eliminar el material porque tiene movimientos de inventario asociados.');
            }

            $material->delete();

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Material eliminado exitosamente.'
                ]);
            }

            return redirect()
                ->route('admin.materials.index')
                ->with('success', 'Material eliminado exitosamente.');

        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al eliminar el material: ' . $e->getMessage()
                ], 500);
            }

            return redirect()
                ->route('admin.materials.index')
                ->with('error', 'Error al eliminar el material.');
        }
    }
}
