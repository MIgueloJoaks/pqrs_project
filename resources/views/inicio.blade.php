@extends('layouts.app')
@section('content')

    <h1>Bienvenido a PQRS</h1>

    <form action="/inicio" method="POST">
        @csrf

        <label for="documento_de_identidad">Documento de identidad:</label>
        <input type="number" id="documento_de_identidad" name="documento_de_identidad" required><br><br>

        <label for="dependencia">Dependencia:</label>
        <input type="text" id="dependencia" name="dependencia" required><br><br>

        <label for="tipo">Tipo de PQRS:</label>
        <select id="tipo" name="tipo" required>
            <option value="peticion">Petición</option>
            <option value="queja">Queja</option>
            <option value="reclamo">Reclamo</option>
            <option value="sugerencia">Sugerencia</option>
        </select><br><br>

        <label for="descripcion">Descripción:</label><br>
        <textarea id="descripcion" name="descripcion" rows="4" cols="50" required></textarea><br><br>

        <input type="submit" value="Enviar">
    </form>

@endsection