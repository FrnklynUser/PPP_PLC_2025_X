
<h3 class="text-lg font-semibold mt-6 mb-3">Desempeño de Choferes</h3>
<table class="table-auto w-full mb-8">
    <thead>
        <tr>
            <th>Chofer</th>
            <th class="text-right">Total Guías</th>
            <th class="text-right">Eficiencia</th>
        </tr>
    </thead>
    <tbody>
        @php
            $maxGuias = $dataChoferes->max('total_guias') ?: 1;
        @endphp
        @foreach($dataChoferes as $chofer)
            @php
                $porcentaje = ($chofer->total_guias / $maxGuias) * 100;
            @endphp
            <tr>
                <td>{{ $chofer->chofer_nombre }}</td>
                <td class="text-right">{{ $chofer->total_guias }}</td>
                <td class="w-1/2">
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="bg-blue-600 h-4 rounded-full" style="width: {{ $porcentaje }}%"></div>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endif

@if($dataCamiones->isNotEmpty())
<h3 class="text-lg font-semibold mt-6 mb-3">Uso de Camiones</h3>
<table class="table-auto w-full">
    <thead>
        <tr>
            <th>Placa</th>
            <th>Modelo</th>
            <th class="text-right">Viajes Realizados</th>
            <th class="text-right">Último Mantenimiento</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dataCamiones as $camion)
            <tr>
                <td>{{ $camion->placa }}</td>
                <td>{{ $camion->modelo }}</td>
                <td class="text-right">{{ $camion->total_viajes }}</td>
                <td class="text-right">{{ $camion->ultimo_mantenimiento ? \Carbon\Carbon::parse($camion->ultimo_mantenimiento)->format('d/m/Y') : 'Nunca' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endif