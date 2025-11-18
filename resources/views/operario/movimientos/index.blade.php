@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lista de Movimientos de Inventario</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('operario.movimientos.create') }}" class="btn btn-primary mb-3">Registrar Nuevo Movimiento</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Material</th>
                <th>Proveedor/Cliente</th>
                <th>Calidad</th>
                <th>Peso</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($movimientos as $movimiento)
                <tr>
                    <td>{{ $movimiento->id }}</td>
                    <td>{{ $movimiento->tipo_movimiento }}</td>
                    <td>{{ $movimiento->material->nombre }}</td>
                    <td>
                        @if ($movimiento->proveedor)
                            {{ $movimiento->proveedor->nombre }} (Proveedor)
                        @elseif ($movimiento->cliente)
                            {{ $movimiento->cliente->nombre }} (Cliente)
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $movimiento->calidad }}</td>
                    <td>{{ $movimiento->peso }}</td>
                    <td>{{ $movimiento->fecha }}</td>
                    <td>
                        <a href="{{ route('operario.movimientos.show', $movimiento->id) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('operario.movimientos.edit', $movimiento->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('operario.movimientos.destroy', $movimiento->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este movimiento?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $movimientos->links() }}
</div>
@endsection