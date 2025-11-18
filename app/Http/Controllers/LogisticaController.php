<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GuiaRemision;

class LogisticaController extends Controller
{
    public function dashboard(Request $request)
    {
        // Start building the query with necessary relationships
        $query = GuiaRemision::with(['factura', 'empresaTransporte', 'chofer', 'camion', 'cliente', 'proveedor']);
        
        // Apply search filter if provided
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('codigo', 'like', '%' . $search . '%')
                  ->orWhereHas('factura', function($q) use ($search) {
                      $q->where('numero', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('empresaTransporte', function($q) use ($search) {
                      $q->where('nombre', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('chofer', function($q) use ($search) {
                      $q->where('nombre', 'like', '%' . $search . '%')
                        ->orWhere('apellido', 'like', '%' . $search . '%');
                  });
            });
        }
        
        // Apply status filter if provided
        if ($request->has('estado') && !empty($request->estado)) {
            $estadoMap = [
                'pendiente' => GuiaRemision::ESTADO_PENDIENTE,
                'en_transito' => GuiaRemision::ESTADO_EN_TRANSITO,
                'entregada' => GuiaRemision::ESTADO_ENTREGADO,
                'cancelada' => GuiaRemision::ESTADO_CANCELADO
            ];
            
            if (array_key_exists($request->estado, $estadoMap)) {
                $query->where('estado', $estadoMap[$request->estado]);
            }
        } else {
            // Default: show only active (pending and in transit) guides
            $query->whereIn('estado', [
                GuiaRemision::ESTADO_PENDIENTE,
                GuiaRemision::ESTADO_EN_TRANSITO
            ]);
        }
        
        // Get paginated results
        $guiasActivas = $query->latest()->paginate(10)->withQueryString();
        
        // Count guides by status for the stats cards
        $totalPendientes = GuiaRemision::where('estado', GuiaRemision::ESTADO_PENDIENTE)->count();
        $totalEnTransito = GuiaRemision::where('estado', GuiaRemision::ESTADO_EN_TRANSITO)->count();
        $totalEntregadas = GuiaRemision::where('estado', GuiaRemision::ESTADO_ENTREGADO)->count();
        $totalCanceladas = GuiaRemision::where('estado', GuiaRemision::ESTADO_CANCELADO)->count();
        
        // Get counts for transport resources
        $totalChoferes = \App\Models\Chofer::count();
        $totalEmpresasTransporte = \App\Models\EmpresaTransporte::count();
        $totalCamiones = \App\Models\Camion::count();
        
        // Get recent records
        $choferesRecientes = \App\Models\Chofer::latest()->take(3)->get();
        $empresasRecientes = \App\Models\EmpresaTransporte::latest()->take(3)->get();
        $camionesRecientes = \App\Models\Camion::with('empresaTransporte')->latest()->take(3)->get();
        
        return view('logistica.dashboard', compact(
            'guiasActivas',
            'totalPendientes',
            'totalEnTransito',
            'totalEntregadas',
            'totalCanceladas',
            'totalChoferes',
            'totalEmpresasTransporte',
            'totalCamiones',
            'choferesRecientes',
            'empresasRecientes',
            'camionesRecientes'
        ));
    }

    public function planificarDespacho()
    {
        return view('logistica.planificar');
    }

    public function generarManifiesto($guia)
    {
        // Aquí iría la lógica para generar el manifiesto
        return view('logistica.manifiesto', compact('guia'));
    }
}