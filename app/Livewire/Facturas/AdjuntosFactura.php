<?php

namespace App\Livewire\Facturas;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Factura;
use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;

class AdjuntosFactura extends Component
{
    use WithFileUploads;

    public $factura;
    public $adjuntos = [];
    public $archivos = [];
    public $mostrarSubida = false;
    public $descripcion = '';
    public $editAdjuntoId = null;
    public $editDescripcion = '';
    public $editArchivo;

    protected $rules = [
        'archivos.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
        'descripcion' => 'nullable|string|max:255',
    ];

    protected $messages = [
        'archivos.*.required' => 'Debe seleccionar al menos un archivo.',
        'archivos.*.mimes' => 'Solo se permiten archivos PDF, JPG, JPEG o PNG.',
        'archivos.*.max' => 'El archivo no debe ser mayor a 10MB.',
    ];

    public function mount(Factura $factura)
    {
        $this->factura = $factura;
        $this->cargarAdjuntos();
    }

    public function cargarAdjuntos()
    {
        $this->adjuntos = $this->factura->attachments()->latest()->get();
    }

    public function toggleSubida()
    {
        $this->mostrarSubida = !$this->mostrarSubida;
        $this->reset(['archivos', 'descripcion']);
    }

    public function guardarAdjuntos()
    {
        $this->validate();

        foreach ($this->archivos as $archivo) {
            $ruta = $archivo->store('facturas/adjuntos', 'public');
            
            $this->factura->attachments()->create([
                'user_id' => auth()->id(),
                'original_name' => $archivo->getClientOriginalName(),
                'mime_type' => $archivo->getMimeType(),
                'size' => $archivo->getSize(),
                'path' => $ruta,
                'descripcion' => $this->descripcion,
            ]);
        }

        $this->reset(['archivos', 'descripcion', 'mostrarSubida']);
        $this->cargarAdjuntos();
        
        session()->flash('message', 'Archivos subidos correctamente.');
    }

    public function eliminarAdjunto($id)
    {
        $adjunto = Attachment::findOrFail($id);
        
        // Eliminar el archivo físico
        Storage::disk('public')->delete($adjunto->path);
        
        // Eliminar el registro de la base de datos
        $adjunto->delete();
        
        $this->cargarAdjuntos();
        
        session()->flash('message', 'Archivo eliminado correctamente.');
    }

    public function descargarAdjunto($id)
    {
        $adjunto = Attachment::findOrFail($id);
        return Storage::disk('public')->download($adjunto->path, $adjunto->original_name);
    }

    public function iniciarEdicion($id)
    {
        $adjunto = Attachment::findOrFail($id);

        $this->editAdjuntoId = $adjunto->id;
        $this->editDescripcion = $adjunto->descripcion;
        $this->editArchivo = null;
    }

    public function cancelarEdicion()
    {
        $this->reset(['editAdjuntoId', 'editDescripcion', 'editArchivo']);
    }

    public function actualizarAdjunto()
    {
        if (!$this->editAdjuntoId) {
            return;
        }

        $this->validate([
            'editDescripcion' => 'nullable|string|max:255',
            'editArchivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $adjunto = Attachment::findOrFail($this->editAdjuntoId);

        if ($this->editArchivo) {
            Storage::disk('public')->delete($adjunto->path);

            $ruta = $this->editArchivo->store('facturas/adjuntos', 'public');

            $adjunto->path = $ruta;
            $adjunto->original_name = $this->editArchivo->getClientOriginalName();
            $adjunto->mime_type = $this->editArchivo->getMimeType();
            $adjunto->size = $this->editArchivo->getSize();
        }

        $adjunto->descripcion = $this->editDescripcion;
        $adjunto->save();

        $this->reset(['editAdjuntoId', 'editDescripcion', 'editArchivo']);
        $this->cargarAdjuntos();

        session()->flash('message', 'Adjunto actualizado correctamente.');
    }

    public function render()
    {
        return view('livewire.facturas.adjuntos-factura');
    }
    public function formatFileSize($bytes)
{
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        return $bytes . ' bytes';
    } elseif ($bytes == 1) {
        return '1 byte';
    } else {
        return '0 bytes';
    }
}
}
