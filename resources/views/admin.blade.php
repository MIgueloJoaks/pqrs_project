<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin PQRS</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        tr:nth-child(even) { background-color: #fafafa; }
    </style>
</head>
<body>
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
                <th>Nombre</th>
                <th>Documento</th>
                <th>Email</th>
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
                    <td>{{ $item->nombre_ciudadano }}</td>
                    <td>{{ $item->documento_de_identidad }}</td>
                    <td>{{ $item->email }}</td>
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
</body>
</html>