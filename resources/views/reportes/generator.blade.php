@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-6 py-8 space-y-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-1">Generador de Reportes</h1>
                <p class="text-gray-600">Configura filtros avanzados y exporta la información en distintos formatos.</p>
            </div>
        </div>

        @livewire('reportes.reporte-filtros')
    </div>
@endsection
