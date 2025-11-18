<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">
			Detalles de la Guía de Remisión: {{ $guiaRemision->numero_guia }}
		</h2>
	</x-slot>

	<div class="container mx-auto px-4 py-8">
		<h1 class="text-3xl font-bold mb-6 text-gray-800">
			Detalles de Guía de Remisión #{{ $guiaRemision->numero_guia }}
		</h1>

		@if (session('success'))
			<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
				<span class="block sm:inline">{{ session('success') }}</span>
			</div>
		@endif

		<div class="bg-white shadow-lg rounded-lg p-6 mb-8">
			<div class="flex justify-between items-center mb-6">
				<a href="{{ route('logistica.dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">
					&larr; Volver al Dashboard
				</a>
				<a href="{{ route('guias-remision.pdf', $guiaRemision) }}" target="_blank" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
					Generar Manifiesto (PDF)
				</a>
			</div>

			<!-- Información General -->
			<h2 class="text-2xl font-bold mb-4 text-gray-800">Información General</h2>
			<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
				<div class="text-gray-700">
					<strong class="font-semibold">Número de Guía:</strong> {{ $guiaRemision->numero_guia }}
				</div>
				<div class="text-gray-700">
					<strong class="font-semibold">Factura Asociada:</strong> {{ $guiaRemision->factura->numero_factura ?? 'N/A' }}
				</div>
				<div class="text-gray-700">
					<strong class="font-semibold">Estado:</strong>
					@if($guiaRemision->estado == 1)
						<span class="bg-yellow-200 text-yellow-800 py-1 px-3 rounded-full text-sm">Pendiente</span>
					@elseif($guiaRemision->estado == 2)
						<span class="bg-blue-200 text-blue-800 py-1 px-3 rounded-full text-sm">En Tránsito</span>
					@elseif($guiaRemision->estado == 3)
						<span class="bg-green-200 text-green-800 py-1 px-3 rounded-full text-sm">Entregado</span>
					@elseif($guiaRemision->estado == 4)
						<span class="bg-red-200 text-red-800 py-1 px-3 rounded-full text-sm">Cancelado</span>
					@endif
				</div>
				<div class="text-gray-700">
					<strong class="font-semibold">Fecha de Emisión:</strong> {{ $guiaRemision->fecha_emision->format('d/m/Y') }}
				</div>
				<div class="text-gray-700">
					<strong class="font-semibold">Fecha de Traslado:</strong> {{ $guiaRemision->fecha_traslado->format('d/m/Y') }}
				</div>
				<div class="text-gray-700">
					<strong class="font-semibold">Motivo:</strong> {{ $guiaRemision->motivo_traslado }}
				</div>
				<div class="text-gray-700">
					<strong class="font-semibold">Punto de Partida:</strong> {{ $guiaRemision->punto_partida }}
				</div>
				<div class="text-gray-700">
					<strong class="font-semibold">Punto de Llegada:</strong> {{ $guiaRemision->punto_llegada }}
				</div>
			</div>

			<!-- Información de Transporte -->
			<h2 class="text-2xl font-bold mb-4 text-gray-800">Información de Transporte</h2>
			<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
				<div class="text-gray-700">
					<strong class="font-semibold">Empresa:</strong> {{ $guiaRemision->empresaTransporte->nombre_razon_social ?? 'N/A' }}
				</div>
				<div class="text-gray-700">
					<strong class="font-semibold">Chofer:</strong> {{ $guiaRemision->chofer->nombre ?? 'N/A' }} (Licencia: {{ $guiaRemision->chofer->licencia ?? 'N/A' }})
				</div>
				<div class="text-gray-700">
					<strong class="font-semibold">Camión:</strong> {{ $guiaRemision->camion->marca ?? 'N/A' }} - {{ $guiaRemision->camion->placa ?? 'N/A' }}
				</div>
			</div>

			<!-- Materiales (del detalle de la factura) -->
			<h2 class="text-2xl font-bold mb-4 text-gray-800">Materiales a Transportar</h2>
			<div class="overflow-x-auto mb-6">
				<table class="min-w-full bg-white border border-gray-200">
					<thead>
						<tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
							<th class="py-3 px-6 text-left">Material</th>
							<th class="py-3 px-6 text-left">Descripción</th>
							<th class="py-3 px-6 text-center">Cantidad</th>
							<th class="py-3 px-6 text-center">Unidad</th>
						</tr>
					</thead>
					<tbody class="text-gray-600 text-sm font-light">
						@forelse ($guiaRemision->factura->detalles as $detalle)
							<tr class="border-b border-gray-200 hover:bg-gray-50">
								<td class="py-3 px-6 text-left">{{ $detalle->material->nombre }}</td>
								<td class="py-3 px-6 text-left">{{ $detalle->material->descripcion }}</td>
								<td class="py-3 px-6 text-center">{{ $detalle->cantidad }}</td>
								<td class="py-3 px-6 text-center">{{ $detalle->material->unidad_medida }}</td>
							</tr>
						@empty
							<tr>
								<td colspan="4" class="py-3 px-6 text-center text-gray-500">No hay materiales asociados a esta guía.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
			
			<!-- Adjuntos -->
			@livewire('guias-remision.adjuntos-guia-remision', ['guiaRemision' => $guiaRemision])
			
			<!-- Actions -->
			<div class="flex justify-between items-center mt-6">
				<a href="{{ route('guias-remision.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
					Volver al Listado
				</a>

				<div class="flex items-center space-x-4">
					<a href="{{ route('guias-remision.edit', $guiaRemision) }}" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline text-xs uppercase tracking-widest">
						Editar Guía
					</a>

					<!-- Status Update Form -->
					<form method="POST" action="{{ route('guias-remision.update-status', $guiaRemision) }}" class="flex items-center space-x-2">
						@csrf
						@method('PUT')
						<select name="estado" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
							<option value="1" {{ $guiaRemision->estado == 1 ? 'selected' : '' }}>Pendiente</option>
							<option value="2" {{ $guiaRemision->estado == 2 ? 'selected' : '' }}>En Tránsito</option>
							<option value="3" {{ $guiaRemision->estado == 3 ? 'selected' : '' }}>Entregado</option>
							<option value="4" {{ $guiaRemision->estado == 4 ? 'selected' : '' }}>Cancelado</option>
						</select>
						<button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300">
							Actualizar Estado
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>