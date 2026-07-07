@extends('layouts.master')

@section('content')
<div class="page-heading">
    <div class="page-title p-4">
        <div class="row">
            <div class="col-12 col-md-8 order-md-1 order-last">
                <h3 class="text-gray-800">Informe quincenal</h3>
                <p>Presenta la información de las personas servidoras públicas registradas en la herramienta de captura del Sistema 3.</p>
            </div>
            <div class="col-12 col-md-4 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="">Informe quincenal</a></li>
                        <li class="breadcrumb-item d-none" id="breadcrumb-iniciar"><a>Iniciar informe</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="page-content px-4">
    <div id="contenedor-principal">
        <div class="row" id="bloques-estados">
            <div id="bloque-atrasado" class="col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden card-hover">
                    <div class="card-body p-0 d-flex flex-column text-center">
                        <div class="bg-danger p-4 text-white">
                            <i class="bi bi-clock-history" style="font-size: 2.5rem;"></i>
                            <h5 class="text-white mt-2 mb-0 fw-bold">Pendiente de envío</h5>
                        </div>
                        <div id="contenido-atrasado" class="p-5 flex-grow-1 d-flex flex-column justify-content-center">
                            <p class="text-muted mb-1 small text-uppercase fw-semibold">Periodo correspondiente</p>
                            <h4 class="fw-bold text-dark mb-4">01 al 15 Febrero, 2026</h4>
                            <button id="btn-a" class="btn btn-danger btn-lg rounded-pill shadow-sm py-3 fw-bold btn-animate"
                                    onclick="mostrarTablas('atrasado', '01 al 15 Feb 2026')">
                                <i class="bi bi-pencil-square me-2"></i> Iniciar reporte
                            </button>
                        </div>
                        <div id="a-vacio" class="p-5 d-none">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-0">No hay reportes pendientes</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="bloque-vigente" class="col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden card-hover">
                    <div class="card-body p-0 d-flex flex-column text-center">
                        <div class="bg-primary p-4 text-white">
                            <i class="bi bi-calendar-check" style="font-size: 2.5rem;"></i>
                            <h5 class="text-white mt-2 mb-0 fw-bold">Periodo vigente</h5>
                        </div>
                        <div id="contenido-vigente" class="p-5 flex-grow-1 d-flex flex-column justify-content-center">
                            <p class="text-muted mb-1 small text-uppercase fw-semibold">Próximo cierre</p>
                            <h4 class="fw-bold text-dark mb-4">16 al 28 Febrero, 2026</h4>
                            <button id="btn-v" class="btn btn-light-secondary disabled btn-lg rounded-pill py-3 fw-bold btn-animate"
                                    onclick="mostrarTablas('vigente', '16 al 28 Feb 2026')">
                                <i class="bi bi-lock-fill me-2"></i> Envio pendiente
                            </button>
                        </div>
                        <div id="v-vacio" class="p-5 d-none">
                            <i class="bi bi-send-check text-primary" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-0">Reporte enviado con éxito</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="seccion-tablas" class="d-none animate__animated animate__fadeIn">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h4 class="fw-bold text-primary mb-0">Información detallada de sanciones reportadas</h4>
                    <p class="text-muted mb-0 small" id="periodo-tabla"></p>
                </div>
                <button class="btn btn-warning px-3" onclick="regresarAlInicio()">
                    <i class="bi bi-arrow-left me-1"></i> Cancelar informe
                </button>
            </div>

            @php
            $categorias = [
                ['titulo' => 'Personas servidoras públicas', 'color' => '#435ebe', 'icon' => 'person-badge'],
                ['titulo' => 'Personas Físicas', 'color' => '#25a6bb', 'icon' => 'person-vcard'],
                ['titulo' => 'Personas Morales', 'color' => '#1d9972', 'icon' => 'building']
            ];
            @endphp

            @foreach($categorias as $cat)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex align-items-center">
                    <div class="icon-shape rounded-circle me-3 d-flex align-items-center justify-content-center" style="background-color: {{ $cat['color'] }}15; color: {{ $cat['color'] }}; width: 40px; height: 40px;">
                        <i class="bi bi-{{ $cat['icon'] }} fs-5"></i>
                    </div>
                    <h5 class="mb-0 text-dark">{{ $cat['titulo'] }}</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4 py-3 text-muted fw-bold small">Expediente</th>
                                    <th class="text-muted fw-bold small">Nombre Completo</th>
                                    <th class="text-muted fw-bold small">CURP/RFC</th>
                                    <th class="text-muted fw-bold small">Falta</th>
                                    <th class="text-end pe-4 text-muted fw-bold small">Sanción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($periodos as $p)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark text-nowrap">{{ $p['expediente'] }}</td>
                                    <td class="text-dark">{{ $p['nombre'] }}</td>

                                    <td>
                                        <span class="badge border text-dark fw-medium px-2 py-1" style="background-color: #f8f9fa;">
                                            {{ $p['curp'] }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1">
                                            {{ $p['falta'] }}
                                        </span>
                                    </td>

                                    <td class="text-end pe-4 text-muted">{{ $p['sancion'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="text-center pb-1 mt-3">
                <div class="p-3 d-inline-block rounded-pill mb-3 px-4 shadow-sm" style="background-color: #fff3cd; color: #000000; border: 1px solid #ffeeba;">
                    <i class="bi bi-exclamation-triangle-fill me-2" style="color: #ffc107;"></i>
                    <span class="small fw-bold">Por favor, revisa la información antes de realizar el envío definitivo</span>
                </div>
                <br>
                <button class="btn btn-lg px-5 rounded-pill shadow py-3 fw-bold btn-animate"
                        style="background-color: #435ebe; border-color: #435ebe; color: white;"
                        onclick="enviarInforme()">
                    <i class="bi bi-send-check me-2"></i> Finalizar y enviar reporte
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-primary { background-color: #f0f5ff; color: #435ebe; }
    .bg-light-danger { background-color: #fff5f5; color: #dc3545; }
    .text-dark { color: #1e293b !important; }
    .card { border-radius: 12px; transition: all 0.2s ease-in-out; border: 1px solid #f1f5f9; }
    .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.08) !important; }
    .table thead th {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        color: #64748b;
    }
    .btn-animate { transition: all 0.2s; }
    .btn-animate:hover:not(:disabled) { transform: scale(1.02); filter: brightness(1.1); }
    .icon-shape i { display: inline-flex; align-items: center; justify-content: center; line-height: 0; }
</style>
@endsection

@push('scripts')
<!--<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>-->
<script>
    let informeActual = '';
    let periodoTexto = '';

    // Función para entrar al detalle (Cards -> Tablas)
    function mostrarTablas(tipo, periodo) {
        informeActual = tipo;
        periodoTexto = periodo;
        document.getElementById('periodo-tabla').innerText = "Capturando datos del: " + periodo;

        // Intercambiar vistas
        document.getElementById('bloques-estados').classList.add('d-none');
        document.getElementById('seccion-tablas').classList.remove('d-none');

        // MOSTRAR Breadcrumb dinámico
        document.getElementById('breadcrumb-iniciar').classList.remove('d-none');

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Función para salir del detalle sin enviar (Tablas -> Cards)
    function regresarAlInicio() {
        document.getElementById('seccion-tablas').classList.add('d-none');
        document.getElementById('bloques-estados').classList.remove('d-none');

        // OCULTAR Breadcrumb dinámico
        document.getElementById('breadcrumb-iniciar').classList.add('d-none');
    }

    function enviarInforme() {
        Swal.fire({
            title: '¿Confirmar envío?',
            text: "Se enviará el informe correspondiente al periodo " + periodoTexto,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#435ebe',
            cancelButtonColor: '#dc3545',
            confirmButtonText: 'Confirma envio de informe',
            cancelButtonText: 'Revisar información',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: '¡Informe quincenal enviado!',
                    text: 'La información de las sanciones ha sido recepcionado',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 2000
                });
                procesarAceptar();
            }
        });
    }

    function procesarAceptar() {
        regresarAlInicio();

        if (informeActual === 'atrasado') {
            document.getElementById('contenido-atrasado').classList.add('d-none');

            let aVacio = document.getElementById('a-vacio');
            aVacio.classList.remove('d-none');

            aVacio.innerHTML = `
                <i class="bi bi-check2-all text-success" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 mb-0"><i>No hay reportes pendientes</i></p>
            `;

            let btnV = document.getElementById('btn-v');
            if(btnV) {
                btnV.classList.remove('btn-light-secondary', 'disabled');
                btnV.classList.add('btn-primary', 'shadow-sm');
                btnV.innerHTML = '<i class="bi bi-pencil-square me-2"></i> INICIAR REPORTE';
                btnV.parentElement.querySelector('p').innerText = "Periodo correspondiente";
            }
        } else {
            document.getElementById('contenido-vigente').classList.add('d-none');
            let vVacioFinal = document.getElementById('v-vacio');
            vVacioFinal.classList.remove('d-none');

            vVacioFinal.innerHTML = `
                <i class="bi bi-send-check text-primary" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 mb-0"><i>Reporte enviado con éxito</i></p>
            `;
        }
    }
</script>
@endpush