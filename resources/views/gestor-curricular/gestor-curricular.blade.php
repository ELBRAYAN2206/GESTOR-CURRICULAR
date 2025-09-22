@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Gestor Curricular</h1>
    <p>Bienvenido al gestor curricular. Aquí puedes visualizar y administrar los diseños, competencias y raps.</p>
    <!-- Ejemplo de tabla de diseños -->
    <h2>Diseños</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Código</th>
                <th>Programa</th>
                <th>Versión</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            @foreach($disenos as $diseno)
            <tr>
                <td>{{ $diseno->codigoDiseno }}</td>
                <td>{{ $diseno->codigoPrograma }}</td>
                <td>{{ $diseno->versionPrograma }}</td>
                <td>{{ $diseno->nombrePrograma }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <!-- Puedes agregar tablas para competencias y raps de forma similar -->
</div>
@endsection
