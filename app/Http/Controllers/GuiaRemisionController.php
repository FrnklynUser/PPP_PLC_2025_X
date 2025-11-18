<?php

namespace App\Http\Controllers;

use App\Models\GuiaRemision;
use App\Models\Factura;
use App\Models\EmpresaTransporte;
use App\Models\Camion;
use App\Models\Chofer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Attachment;
use Barryvdh\DomPDF\Facade\Pdf;

class GuiaRemisionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $query = GuiaRemision::with(['factura', 'empresaTransporte', 'chofer', 'camion'])
            ->withCount('attachments');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('numero_guia', 'like', '%' . $search . '%')
                  ->orWhereHas('factura', function($sq) use ($search) {
                      $sq->where('numero_factura', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('empresaTransporte', function($sq) use ($search) {
                      $sq->where('nombre_razon_social', 'like', '%' . $search . '%');
                  });
            });
        }
        
        $guias = $query->latest()->paginate(5)->withQueryString();
        return view('guias-remision.index', compact('guias', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $facturas = Factura::with('cliente', 'proveedor')->get();
        $empresas = EmpresaTransporte::all();
        return view('guias-remision.create', compact('facturas', 'empresas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'motivo_traslado' => 'required|string|max:255',
            'fecha_traslado' => 'required|date',
            'punto_partida' => 'required|string|max:255',
            'punto_llegada' => 'required|string|max:255',
            'factura_id' => 'required|exists:facturas,id',
            'empresa_transporte_id' => 'required|exists:empresas_transporte,id',
            'camion_id' => 'required|exists:camiones,id',
            'chofer_id' => 'required|exists:choferes,id',
            'evidencias' => 'nullable|array',
            'evidencias.*' => 'file|mimes:pdf,jpeg,jpg,png|max:10240',
        ]);
        
        // Get the factura to determine if it's a sale or purchase
        $factura = Factura::findOrFail($request->factura_id);
        
        // Generate unique guide number
        $numeroGuia = 'GR-' . date('Ymd') . '-' . strtoupper(uniqid());
        
        $guia = GuiaRemision::create([
            'numero_guia' => $numeroGuia,
            'motivo_traslado' => $request->motivo_traslado,
            'fecha_emision' => now(),
            'fecha_traslado' => $request->fecha_traslado,
            'punto_partida' => $request->punto_partida,
            'punto_llegada' => $request->punto_llegada,
            'estado' => GuiaRemision::ESTADO_PENDIENTE, // 1: Pendiente
            'factura_id' => $request->factura_id,
            'empresa_transporte_id' => $request->empresa_transporte_id,
            'camion_id' => $request->camion_id,
            'chofer_id' => $request->chofer_id,
            'cliente_id' => $factura->cliente_id,
            'proveedor_id' => $factura->proveedor_id,
        ]);
        
        if ($request->hasFile('evidencias')) {
            foreach ($request->file('evidencias') as $file) {
                if (!$file) {
                    continue;
                }

                $path = $file->store('attachments', 'public');
                $guia->attachments()->create([
                    'user_id' => auth()->id(),
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                    'path' => $path,
                ]);
            }
        }
        
        return redirect()->route('guias-remision.index')->with('success', 'Guía de remisión creada exitosamente con número: ' . $numeroGuia);
    }

    /**
     * Display the specified resource.
     */
    public function show(GuiaRemision $guiaRemision)
    {
        $guiaRemision->load(['factura.cliente', 'factura.proveedor', 'empresaTransporte', 'camion', 'chofer', 'attachments']);
        return view('guias-remision.show', compact('guiaRemision'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GuiaRemision $guiaRemision)
    {
        $facturas = Factura::with('cliente', 'proveedor')->get();
        $empresas = EmpresaTransporte::all();
        $camiones = Camion::where('empresa_transporte_id', $guiaRemision->empresa_transporte_id)->get();
        $choferes = Chofer::where('empresa_transporte_id', $guiaRemision->empresa_transporte_id)->get();
        
        return view('guias-remision.edit', compact('guiaRemision', 'facturas', 'empresas', 'camiones', 'choferes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GuiaRemision $guiaRemision)
    {
        $request->validate([
            'motivo_traslado' => 'required|string|max:255',
            'fecha_traslado' => 'required|date',
            'punto_partida' => 'required|string|max:255',
            'punto_llegada' => 'required|string|max:255',
            'factura_id' => 'required|exists:facturas,id',
            'empresa_transporte_id' => 'required|exists:empresas_transporte,id',
            'camion_id' => 'required|exists:camiones,id',
            'chofer_id' => 'required|exists:choferes,id',
            'estado' => 'required|in:1,2,3,4',
        ]);
        
        // Get the factura to determine if it's a sale or purchase
        $factura = Factura::findOrFail($request->factura_id);
        
        $guiaRemision->update([
            'motivo_traslado' => $request->motivo_traslado,
            'fecha_traslado' => $request->fecha_traslado,
            'punto_partida' => $request->punto_partida,
            'punto_llegada' => $request->punto_llegada,
            'estado' => $request->estado,
            'factura_id' => $request->factura_id,
            'empresa_transporte_id' => $request->empresa_transporte_id,
            'camion_id' => $request->camion_id,
            'chofer_id' => $request->chofer_id,
            'cliente_id' => $factura->cliente_id,
            'proveedor_id' => $factura->proveedor_id,
        ]);
        
        return redirect()->route('guias-remision.index')->with('success', 'Guía de remisión actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GuiaRemision $guiaRemision)
    {
        if ($guiaRemision->attachments()->exists()) {
            return redirect()
                ->route('guias-remision.index')
                ->with('error', 'No se puede eliminar la guía de remisión porque tiene documentos adjuntos.');
        }

        $guiaRemision->delete();
        return redirect()->route('guias-remision.index')->with('success', 'Guía de remisión eliminada exitosamente.');
    }
    
    /**
     * Generate and stream a PDF for the specified guide.
     */
    public function pdf(GuiaRemision $guiaRemision)
    {
        $guiaRemision->load(['factura.detalles.material', 'factura.cliente', 'factura.proveedor', 'empresaTransporte', 'camion', 'chofer']);
        $pdf = Pdf::loadView('guias-remision.pdf', compact('guiaRemision'));
        return $pdf->stream('guia-remision-' . $guiaRemision->numero_guia . '.pdf');
    }
    
    /**
     * Update the status of the specified resource.
     */
    public function uploadAttachment(Request $request, GuiaRemision $guiaRemision)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpeg,jpg,png|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments', 'public');

        $guiaRemision->attachments()->create([
            'user_id' => auth()->id(),
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'path' => $path,
        ]);

        return redirect()->route('guias-remision.show', $guiaRemision)->with('success', 'Adjunto subido correctamente.');
    }

    public function deleteAttachment(GuiaRemision $guiaRemision, Attachment $attachment)
    {
        if ($attachment->attachable_type !== GuiaRemision::class || $attachment->attachable_id !== $guiaRemision->id) {
            abort(404);
        }
        if ($attachment->path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($attachment->path);
        }
        $attachment->delete();
        return redirect()->route('guias-remision.show', $guiaRemision)->with('success', 'Adjunto eliminado.');
    }
}