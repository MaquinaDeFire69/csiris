@extends('layouts.master')

@section('content')

{{-- Siempre debe estar presente --}}
<div class="page-title p-4">
    <div class="row">
        <div class="col-12 col-md-8 order-md-1 order-last">
            <h3>Panel informativo</h3>
            <p class="text-subtitle text-muted">
                Resumen de la situación actual de los informes quincenales.
            </p>
        </div>
        <div class="col-12 col-md-4 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('enlace.panel-informativo') }}">Panel informativo</a></li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content px-4">

    {{-- CARDS ESTADÍSTICAS --}}
    <section class="section">
        <div class="row mt-4">

            <div class="col-12 col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-start border-info border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">                        
                        <h3 class="display-6 fw-bold text-primary mb-3">Informe quincenal vigente</h3>
                        <h5 class="display-7 fw-bold mb-2"><span class="fw-bold text-warning"><i class="bi bi-exclamation-triangle"></i> Periodo a informar:</span><span class="fw-bold text-dark"> 16 al 28 de febrero 2026</span></h5>
                        <h5 class="display-7 fw-bold mb-0"><span class="fw-bold text-success"><i class="bi bi-check-circle"></i> Fecha vencimiento:</span><span class="fw-bold text-secondary"> 16 al 28 de febrero 2026</span></h5>
                    </div>
                </div>
            </div>

            <div class="col-8 col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-start border-warning border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <p class="card-text fw-bold text-dark mb-2">Informes no reportados</p>
                        <h1 class="display-3 fw-bold text-danger mb-0">1</h1>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- HEADER PERIODO --}}
    <!--<div class="text-center mb-3">
        <h4 class="mb-0 text-danger">
            <i class="bi bi-calendar3 me-2"></i>
            Fecha de vencimiento: <span class="fw-bold text-dark">03 de marzo de 2026</span>
        </h4>
    </div>-->

    {{-- TABLA --}}
    <section class="section">
        <div class="card">
            
            <div class="card-header">
                <h5 class="card-title">
                    Reportes de informes quincenales
                </h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    {{-- El ID table1 asegurará que el template inicialice DataTables/jQuery automáticamente (Buscador y Paginación incluidos) --}}
                    <table class="table" id="table1">
                        <thead class="bg-light">
                            <tr>
                                <th>Informe quincenal</th>
                                <th>Estatus</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark">Segunda quincena de febrero</span><br>
                                    <span class="text-muted">Fecha de envió: 00/00/0000</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">Estado de cumplimiento</span><br>
                                    <span class="badge bg-secondary">Por entregar</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark">Primera quincena de febrero</span><br>
                                    <span class="text-muted">Fecha de envió: 00/00/0000</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">Estado de cumplimiento</span><br>
                                    <span class="badge bg-danger">No reportado</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark">Primera quincena de enero</span><br>
                                    <span class="text-muted">Fecha de envió: 18/01/2026</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">Estado de cumplimiento</span><br>
                                    <span class="badge bg-primary">Normal</span>
                                </td>
                            </tr> 
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark">Segunda quincena de enero</span><br>
                                    <span class="text-muted">Fecha de envió: 03/02/2026</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">Estado de cumplimiento</span><br>
                                    <span class="badge bg-warning">Extemporaneo</span>
                                </td>
                            </tr>                                                      
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection