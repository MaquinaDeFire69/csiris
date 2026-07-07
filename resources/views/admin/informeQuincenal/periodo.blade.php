@extends('layouts.master')

@section('content')

<div class="page-title p-4">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-8 order-md-1 order-last">
                <h3>Informe quincenal</h3>
                <p class="text-subtitle text-muted">
                    El presente apartado permite visualizar el estatus de cumplimiento del registro de información de los entes públicos en un periodo determinado
                </p>
            </div>
            <div class="col-12 col-md-4 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Informe quincenal</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Periodo informado</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="page-content px-4">

    {{-- FILTROS --}}
    <section class="basic-choices">
        <div class="row match-height">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Criterios de búsqueda</h4>
                    </div>
                    <!-- CARDS -->
                        <div class="card-body">
                            <form method="GET" action="{{ route('periodo-informado') }}">
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <h6> <span class="text-danger">*</span>Especificar un ejercicio</h6>
                                        <select name="ejercicio" class="choices form-select text-dark fw-bold" name="anio" id="filtroAnio">
                                            <option value="" disabled selected hidde>2026</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <h6> <span class="text-danger">*</span> Seleccionar un periodo informado</h6>
                                        <select name="periodo" class="choices form-select" onchange="this.form.submit()">
                                            @foreach($periodos as $periodo)
                                                <option value="{{ $periodo }}" {{ $periodo == $periodoSeleccionado ? 'selected' : '' }}>
                                                    {{ $periodo }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-8 mb-4 text-center">
                                        <button id="btnGenerar" type="button" class="btn btn-primary btn-sm me-2">
                                            <i class="bi bi-check-circle-fill me-2"></i>Generar informe quincenal
                                        </button>
                                        <button id="btnLimpiar" type="button" class="btn btn-light btn-sm me-2">
                                            <i class="bi bi-eraser me-2"></i>Restablecer criterios de búsqueda
                                        </button>
                                    </div>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CARDS -->
    <div class="row justify-content-center">
        @foreach($stats as $stat)
            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm h-100 border-start border-{{ $stat['color'] }} border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <p class="card-text fw-bold text-dark mb-2 small">
                            {{ $stat['label'] }}
                        </p>
                        <h1 class="display-3 fw-bold text-{{ $stat['color'] }}">
                            {{ $stat['value'] }}
                        </h1>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- TABLA DATATABLE -->
    <section class="section">
        <div class="card">
            <div class="card-header">
               <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 align-self-start">
                    <h5 class="card-title">Listado de entes públicos proveedores de información</h5>
                </div>
               </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="table1">
                        <thead class="bg-light">
                            <tr>
                                <th>No.</th>
                                <th>Ente público</th>
                                <th>Registros reportados</th>
                                <th>Fecha envió reporte</th>
                                <th>Estatus</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $c=1; @endphp
                            @foreach($entes as $ente)
                                <tr class="fs-6">
                                    <td><small>{{ $c }}</small></td>
                                    <td><small>{{ $ente['nombre'] }}</small></td>
                                    <td><small>{{ $ente['registros'] }}</small></td>
                                    <td><small>{{ $ente['fecha'] }}</small></td>
                                    <td>
                                        <span class="badge {{ $ente['estatus'] == 'Normal' ? 'bg-success' : 'bg-warning' }}">
                                            <small>
                                                {{ $ente['estatus'] }}
                                            </small>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-outline-primary btn-sm">
                                            <small>
                                                <i class="bi bi-download"></i>&nbsp;Acuse
                                            </small>
                                        </a>
                                    </td>
                                </tr>
                                @php $c++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-3">
                    <a href="#" class="btn btn-danger btn-sm">
                        <i class="bi bi-file-earmark-pdf"></i>
                        Exportar información a PDF
                    </a>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection