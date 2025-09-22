@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Competencias</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Código Diseño</th>
                <th>Código Competencia</th>
                <th>Nombre</th>
                <th>Norma</th>
            </tr>
        </thead>
        <tbody>
            @foreach($competencias as $competencia)
            <tr>
                <td>{{ $competencia->codigoDisenoCompetenciaReporte }}</td>
                <td>{{ $competencia->codigoCompetenciaReporte }}</td>
                <td>{{ $competencia->nombreCompetencia }}</td>
                <td>{{ $competencia->normaUnidadCompetencia }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
