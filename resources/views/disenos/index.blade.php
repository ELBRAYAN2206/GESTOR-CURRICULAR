@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Diseños</h1>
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
</div>
@endsection
