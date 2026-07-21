@extends('layouts.app')
@section('content')

    <h1>Mis PQRS</h1>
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
                    <td>{{ $item->estado }}</td>
                    <td><a href="{{ route('pqrs.edit', $item->id) }}">Editar</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection