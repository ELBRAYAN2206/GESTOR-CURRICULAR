@extends('layouts.app')
@section('content')
<div class="container">
    <h1>RAPs</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Código Diseño Competencia</th>
                <th>Código RAP</th>
                <th>Nombre</th>
                <th>Horas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($raps as $rap)
            <tr>
                <td>{{ $rap->codigoDisenoCompetenciaReporteRap }}</td>
                <td>{{ $rap->codigoRapReporte }}</td>
                <td>{{ $rap->nombreRap }}</td>
                <td>{{ $rap->horasDesarrolloRap }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
