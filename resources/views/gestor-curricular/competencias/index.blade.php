@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Competencias</h1>

    <!-- Import Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>Importar Competencias desde CSV</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('import.competencias') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="csv_file" class="form-label">Seleccionar archivo CSV</label>
                    <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv,.txt" required>
                    <div class="form-text">
                        El archivo debe tener las siguientes columnas: codigoDisenoCompetenciaReporte, codigoCompetenciaReporte, codigoCompetenciaPDF, nombreCompetencia, normaUnidadCompetencia, horasDesarrolloCompetencia, requisitosAcademicosInstructor, experienciaLaboralInstructor
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Importar CSV</button>
            </form>
        </div>
    </div>

    <!-- Clear Data Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>Administrar Datos</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('truncate.competencias') }}" method="POST" onsubmit="return confirm('¿Está seguro de que desea eliminar todos los registros de competencias? Esta acción no se puede deshacer.')">
                @csrf
                <button type="submit" class="btn btn-danger">Eliminar Todos los Registros</button>
            </form>
        </div>
    </div>

    <!-- Competencias Table -->
    <div class="card">
        <div class="card-header">
            <h5>Lista de Competencias ({{ count($competencias) }} registros)</h5>
        </div>
        <div class="card-body">
            @if(count($competencias) > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Código Diseño</th>
                                <th>Código Competencia</th>
                                <th>Código PDF</th>
                                <th>Nombre</th>
                                <th>Norma</th>
                                <th>Horas</th>
                                <th>Requisitos Académicos</th>
                                <th>Experiencia Laboral</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($competencias as $competencia)
                            <tr>
                                <td>{{ $competencia->codigoDisenoCompetenciaReporte }}</td>
                                <td>{{ $competencia->codigoCompetenciaReporte }}</td>
                                <td>{{ $competencia->codigoCompetenciaPDF ?? '-' }}</td>
                                <td>{{ $competencia->nombreCompetencia }}</td>
                                <td>{{ $competencia->normaUnidadCompetencia ?? '-' }}</td>
                                <td>{{ $competencia->horasDesarrolloCompetencia ?? '-' }}</td>
                                <td>{{ Str::limit($competencia->requisitosAcademicosInstructor ?? '-', 50) }}</td>
                                <td>{{ Str::limit($competencia->experienciaLaboralInstructor ?? '-', 50) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    No hay competencias registradas. Importa un archivo CSV para comenzar.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
