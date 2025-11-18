<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AjusteController extends Controller
{
    /**
     * Display a listing of adjustment requests.
     */
    public function index(Request $request)
    {
        $estado = $request->query('estado', 'pendiente');
        $ajustes = Ajuste::with(['material'])
            ->where('estado', $estado)
            ->latest()
            ->paginate(10);
        
        $ajustesPendientes = Ajuste::where('estado', 'pendiente')
            ->with(['material'])
            ->get();
        
        return view('ajustes.index', compact('ajustes', 'ajustesPendientes', 'estado'));
    }

    /**
     * Show the form for creating a new adjustment.
     */
    public function create()
    {
        // Operarios y administradores pueden crear ajustes manualmente
        if (!in_array(Auth::user()->role, ['operario', 'administrador'])) {
            return redirect()->route('ajustes.index')->with('error', 'No tienes permiso para crear ajustes.');
        }
        
        $materiales = Material::all();
        return view('ajustes.create', compact('materiales'));
    }

    /**
     * Store a newly created adjustment in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'material_id' => 'required|exists:materiales,id',
            'cantidad_sistema' => 'required|numeric|min:0',
            'cantidad_fisica' => 'required|numeric|min:0',
            'motivo' => 'required|string|max:255',
        ]);

        $diferencia = $request->cantidad_fisica - $request->cantidad_sistema;

        Ajuste::create([
            'material_id' => $request->material_id,
            'usuario_id' => Auth::id(),
            'cantidad_sistema' => $request->cantidad_sistema,
            'cantidad_fisica' => $request->cantidad_fisica,
            'diferencia' => $diferencia,
            'motivo' => $request->motivo,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('ajustes.index')->with('success', 'Solicitud de ajuste creada exitosamente.');
    }

    /**
     * Approve an adjustment request.
     */
    public function approve(Request $request, Ajuste $ajuste)
    {
        if ($ajuste->estado !== 'pendiente') {
            return redirect()->back()->with('error', 'Este ajuste ya ha sido procesado.');
        }

        $ajuste->update([
            'estado' => 'aprobado',
            'aprobado_por' => Auth::id(),
            'fecha_aprobacion' => now(),
        ]);

        // Aplicar el ajuste al stock
        $material = $ajuste->material;
        $material->stock_actual += $ajuste->diferencia;
        $material->save();

        return redirect()->back()->with('success', 'Ajuste aprobado exitosamente.');
    }

    /**
     * Reject an adjustment request.
     */
    public function reject(Request $request, Ajuste $ajuste)
    {
        $request->validate([
            'observaciones' => 'required|string|max:500',
        ]);

        if ($ajuste->estado !== 'pendiente') {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este ajuste ya ha sido procesado.'
                ], 400);
            }
            return redirect()->back()->with('error', 'Este ajuste ya ha sido procesado.');
        }

        $ajuste->update([
            'estado' => 'rechazado',
            'aprobado_por' => Auth::id(),
            'fecha_aprobacion' => now(),
            'observaciones_supervisor' => $request->observaciones,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Ajuste rechazado correctamente.'
            ]);
        }

        return redirect()->route('ajustes.index')
            ->with('success', 'Ajuste rechazado correctamente.');
    }

    /**
     * Store physical count adjustments from conteo físico
     */
    public function guardarConteoFisico(Request $request)
    {
        $request->validate([
            'ajustes' => 'required|array',
            'ajustes.*.material_id' => 'required|exists:materiales,id',
            'ajustes.*.cantidad_sistema' => 'required|numeric|min:0',
            'ajustes.*.cantidad_fisica' => 'required|numeric|min:0',
        ]);

        $ajustesCreados = 0;

        foreach ($request->ajustes as $ajusteData) {
            // Solo crear ajuste si hay diferencia
            if ($ajusteData['cantidad_fisica'] !== $ajusteData['cantidad_sistema']) {
                $diferencia = $ajusteData['cantidad_fisica'] - $ajusteData['cantidad_sistema'];

                Ajuste::create([
                    'material_id' => $ajusteData['material_id'],
                    'usuario_id' => Auth::id(),
                    'cantidad_sistema' => $ajusteData['cantidad_sistema'],
                    'cantidad_fisica' => $ajusteData['cantidad_fisica'],
                    'diferencia' => $diferencia,
                    'motivo' => 'Conteo físico de inventario',
                    'estado' => 'pendiente',
                ]);

                $ajustesCreados++;
            }
        }

        if ($ajustesCreados === 0) {
            return response()->json([
                'success' => false,
                'message' => 'No hay diferencias para generar ajustes',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Se crearon {$ajustesCreados} solicitudes de ajuste exitosamente.",
            'ajustes_creados' => $ajustesCreados,
        ]);
    }
}
