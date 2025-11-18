<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Cliente;
use App\Models\Proveedor;
use App\Models\Material;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Attachment;

class FacturaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $query = Factura::with(['cliente', 'proveedor'])
            ->withCount('attachments');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('numero_factura', 'like', '%' . $search . '%')
                  ->orWhereHas('cliente', function($sq) use ($search) {
                      $sq->where('nombre', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('proveedor', function($sq) use ($search) {
                      $sq->where('nombre', 'like', '%' . $search . '%');
                  });
            });
        }

        $facturas = $query->latest()->paginate(5)->withQueryString();
        return view('facturas.index', compact('facturas', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::all();
        $proveedores = Proveedor::all();
        $materiales = Material::all();
        return view('facturas.create', compact('clientes', 'proveedores', 'materiales'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Prepare validation rules
        $rules = [
            'tipo_factura' => 'required|in:venta,compra',
            'fecha_factura' => 'required|date',
            'numero_factura' => 'required|string|unique:facturas,numero_factura',
            'detalles' => 'required|array|min:1',
            'detalles.*.material_id' => 'required|exists:materiales,id',
            'detalles.*.cantidad' => 'required|numeric|min:1',
            'detalles.*.precio_unitario' => 'required|numeric|min:0',
            'bonificacion' => 'nullable|array',
            'bonificacion.cantidad' => 'nullable|numeric|min:0',
            'bonificacion.porcentaje' => 'nullable|numeric|min:0|max:100',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:pdf,jpeg,jpg,png|max:10240',
        ];

        // Add conditional validation rules
        if ($request->tipo_factura === 'venta') {
            $rules['cliente_id'] = 'required|exists:clientes,id';
        } elseif ($request->tipo_factura === 'compra') {
            $rules['proveedor_id'] = 'required|exists:proveedores,id';
        }

        // Log the request data for debugging
        \Log::info('Invoice creation request data:', $request->all());

        $request->validate($rules);

        DB::beginTransaction();
        try {
            $subTotal = 0;
            foreach ($request->detalles as $detalle) {
                $subTotal += $detalle['cantidad'] * $detalle['precio_unitario'];
            }
            
            // Calculate discount
            $descuento = 0;
            if ($request->bonificacion) {
                if (!empty($request->bonificacion['cantidad'])) {
                    $descuento = $request->bonificacion['cantidad'];
                } elseif (!empty($request->bonificacion['porcentaje'])) {
                    $descuento = $subTotal * ($request->bonificacion['porcentaje'] / 100);
                }
            }
            
            // Apply discount to subtotal
            $subTotalConDescuento = $subTotal - $descuento;
            
            $igv = $subTotalConDescuento * 0.18;
            $total = $subTotalConDescuento + $igv;

            $factura = Factura::create([
                'numero_factura' => $request->numero_factura,
                'fecha_factura' => $request->fecha_factura,
                'cliente_id' => $request->tipo_factura === 'venta' ? $request->cliente_id : null,
                'proveedor_id' => $request->tipo_factura === 'compra' ? $request->proveedor_id : null,
                'sub_total' => $subTotalConDescuento,
                'igv' => $igv,
                'total' => $total,
                'estado' => Factura::ESTADO_PENDIENTE,
            ]);

            foreach ($request->detalles as $detalle) {
                $factura->detalles()->create([
                    'material_id' => $detalle['material_id'],
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                    'total_linea' => $detalle['cantidad'] * $detalle['precio_unitario'],
                ]);
            }
            
            // Create bonificacion if provided
            if ($request->bonificacion && (!empty($request->bonificacion['cantidad']) || !empty($request->bonificacion['porcentaje']))) {
                $factura->bonificaciones()->create([
                    'cantidad' => $request->bonificacion['cantidad'] ?? null,
                    'porcentaje_descuento' => $request->bonificacion['porcentaje'] ?? null,
                    'observacion' => $request->bonificacion['observacion'] ?? null,
                ]);
            }

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('attachments', 'public');

                    $factura->attachments()->create([
                        'user_id' => auth()->id(),
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getClientMimeType(),
                        'size' => $file->getSize(),
                        'path' => $path,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('facturas.index')->with('success', 'Factura creada con éxito.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating invoice: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withErrors(['error' => 'Error al crear la factura: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Factura $factura)
    {
        $factura->load(['detalles.material', 'cliente', 'proveedor', 'bonificaciones', 'attachments']);
        return view('facturas.show', compact('factura'));
    }

    /**
     * Generate and stream a PDF for the specified invoice.
     */
    public function pdf(Factura $factura)
    {
        $factura->load(['detalles.material', 'cliente', 'proveedor']);
        $pdf = Pdf::loadView('facturas.pdf', compact('factura'));
        return $pdf->stream('factura-' . $factura->numero_factura . '.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Factura $factura)
    {
        // Logic to edit an invoice can be added here if needed.
        // For now, we redirect to show view as invoices are generally immutable.
        return redirect()->route('facturas.show', $factura);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Factura $factura)
    {
        // Logic to update an invoice status (e.g., mark as paid)
        $request->validate([
            'estado' => 'required|in:' . Factura::ESTADO_PAGADA . ',' . Factura::ESTADO_ANULADA,
        ]);

        $estado = (int) $request->estado;

        if ($estado === Factura::ESTADO_ANULADA && $factura->attachments()->exists()) {
            return redirect()
                ->route('facturas.show', $factura)
                ->with('error', 'No se puede anular la factura porque tiene documentos adjuntos.');
        }

        $factura->update(['estado' => $estado]);

        return redirect()->route('facturas.show', $factura)->with('success', 'Estado de la factura actualizado.');
    }

    public function destroy(Factura $factura)
    {
        if ($factura->attachments()->exists()) {
            return redirect()
                ->route('facturas.show', $factura)
                ->with('error', 'No se puede anular la factura porque tiene documentos adjuntos.');
        }

        $factura->update(['estado' => Factura::ESTADO_ANULADA]);

        return redirect()->route('facturas.index')->with('success', 'Factura anulada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function uploadAttachment(Request $request, Factura $factura)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpeg,jpg,png|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments', 'public');

        $factura->attachments()->create([
            'user_id' => auth()->id(),
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'path' => $path,
        ]);

        return redirect()->route('facturas.show', $factura)->with('success', 'Adjunto subido correctamente.');
    }

    public function deleteAttachment(Factura $factura, Attachment $attachment)
    {
        if ($attachment->attachable_type !== Factura::class || $attachment->attachable_id !== $factura->id) {
            abort(404);
        }
        if ($attachment->path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($attachment->path);
        }
        $attachment->delete();
        return redirect()->route('facturas.show', $factura)->with('success', 'Adjunto eliminado.');
    }
}
