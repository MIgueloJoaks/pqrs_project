@extends('layouts.app')
@section('content')

    <h1>Listado de PQRS</h1>
    <form action="{{ route('admin.buscar') }}" method="GET">
        <input type="text" name="documento" placeholder="Buscar por documento" value="{{ $documento ?? '' }}">
        <button type="submit">Buscar</button>
        <a href="{{ route('admin.index') }}">Limpiar</a>
    </form>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Dependencia</th>
                <th>Documento</th>
                <th>Tipo</th>
                <th>Descripción</th>
                <th>Fecha de radicado</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pqrs as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->user_name ?? 'Sin usuario' }}</td>
                    <td>{{ $item->user_email ?? 'N/A' }}</td>
                    <td>{{ $item->dependencia }}</td>
                    <td>{{ $item->documento_de_identidad }}</td>
                    <td>{{ $item->tipo }}</td>
                    <td>{{ $item->descripcion }}</td>
                    <td>{{ $item->fecha_de_radicado }}</td>
                    <td>
                        <form action="{{ route('pqrs.updateState', $item->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PATCH')
                            <select name="estado">
                                <option value="pendiente" {{ $item->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="en_proceso" {{ $item->estado == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                                <option value="resuelto" {{ $item->estado == 'resuelto' ? 'selected' : '' }}>Resuelto</option>
                                <option value="cerrado" {{ $item->estado == 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                            </select>
                            <button type="submit">Guardar</button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('pqrs.destroy', $item->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este registro?');" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection