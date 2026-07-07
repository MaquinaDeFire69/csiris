@extends('layouts.master')

@section('content')
    <!-- INICIO Mensaje sweetalert2, cuando el controlador retorna mensaje de operaciones realizadas exitosamente (success) -->
    @if (Session::has('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: '¡Operación exitosa!',
                    icon: 'success',
                    theme: 'light', //"dark" modo oscuro, "light" modo normal
                    text: '{{ Session::get('success') }}',

                    //Desactivar estilos predeterminados de sweet alert 2
                    buttonsStyling: false,

                    //Se presonalizan los botones con las clases de bootstrap 5
                    customClass: {
                    confirmButton: 'btn btn-outline-info'
                    },

                    //Se egregan los iconos al texto del botón
                    confirmButtonText: '<i class="bi bi-check-circle-fill"></i>&nbsp;Aceptar'
                });
            });
        </script>
    @endif
    <!-- FIN Mensaje sweetalert2, cuando el controlador retorna mensaje de operaciones realizadas exitosamente (success) -->

    <!-- INICIO Mensaje sweetalert2, cuando el Middleware retorna mensaje 403 Acceso no Autorizado (error) -->
    @if (Session::has('errorM'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: '¡ERROR 403!',
                    icon: 'error',
                    theme: 'light', //"dark" modo oscuro, "light" modo normal
                    text: '{{ Session::get('errorM') }}',

                    //Desactivar estilos predeterminados de sweet alert 2
                    buttonsStyling: false,

                    //Se presonalizan los botones con las clases de bootstrap 5
                    customClass: {
                    confirmButton: 'btn btn-outline-danger'
                    },

                    //Se egregan los iconos al texto del botón
                    confirmButtonText: '<i class="bi bi-check-circle-fill"></i>&nbsp;Aceptar'
                });
            });
        </script>
    @endif
    <!-- FIN Mensaje sweetalert2, cuando el Middleware retorna mensaje 403 Acceso no Autorizado (error) -->

    <div class="page-title p-4">
        <div class="row">
            <div class="col-12 col-md-8 order-md-1 order-last">
                <h3>Estatus de cumplimiento</h3>
            </div>
            <div class="col-12 col-md-4 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('panel-informativo') }}">Panel informativo </a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="page-content px-4">
        <div class="row mb-4">
            <div class="col-12 col-md-12">
                <div class="card shadow-sm text-center border-0" style="border-radius: 15px;">
                    <div class="card-body py-3"><h5 class="card-title text-dark mb-0"><b>Correspondiente al periodo vigente</b><br>01 al 15 de mayo 2026</h5></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm h-100 border-start border-warning border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <p class="card-text fw-bold text-dark mb-2 small">Entes públicos<br>Proveedores de información</p>
                        <h1 class="display-3 fw-bold text-warning mb-0">24</h1>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm h-100 border-start border-info border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <p class="card-text fw-bold text-dark mb-2 small">Entes públicos que<br>reportaron en tiempo</p>
                        <h1 class="display-3 fw-bold text-info mb-0">24</h1>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm h-100 border-start border-primary border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <p class="card-text fw-bold text-dark mb-2 small">Entes públicos omisos</p>
                        <h1 class="display-3 fw-bold text-primary mb-0">0</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card shadow-lg h-100 border-top border-success border-4 btn-card" style="cursor: pointer" onclick="abrirDetalleAvance()">
                    <div class="card-body text-center p-3">
                        <p class="card-text text-dark mb-0 fw-bold">Avance de cumplimiento</p>
                        <div id="avanceChart" style="min-height: 200px;"></div>
                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Ver detalle de cumplimiento</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetalleAvance" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header border-0 bg-light">
                    <h5 class="modal-title fw-bold text-dark w-100 text-center">Detalle de avance de cumplimiento del periodo actual</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="fs-6">
                                    <th><small>No.</small></th>
                                    <th><small>Ente público proveedor de información</small></th>
                                    <th><small>Fecha de envío</small></th>
                                    <th class="text-center"><small>Estatus</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="fs-6">
                                    <td><small>1</small></td>
                                    <td><small>SECRETARÍA DE GOBIERNO</small></td>
                                    <td><small>2026-01-10</small></td>
                                    <td class="text-center"><span class="badge bg-success"><small>Normal</small></span></td>
                                </tr>
                                <tr class="fs-6">
                                    <td><small>2</small></td>
                                    <td><small>SECRETARÍA EJECUTIVA DEL SISTEMA ANTICORRUPCIÓN DEL ESTADO DE QUINTANA ROO</small></td>
                                    <td><small>2026-01-20</small></td>
                                    <td class="text-center"><span class="badge bg-warning"><small>Extemporaneo</small></span></td>
                                </tr>
                                <tr class="fs-6">
                                    <td><small>3</small></td>
                                    <td><small>SECRETARÍA DE TURISMO</small></td>
                                    <td><small>2026-02-02</small></td>
                                    <td class="text-center"><span class="badge bg-warning"><small>Extemporaneo</small></span></td>
                                </tr>
                                </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><i class="bi bi-x-circle-fill btn-sm"></i> Cerrar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .btn-card { transition: all 0.3s ease; }
    .btn-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        const crearGrafica = () => {
            // Verificamos que ApexCharts esta configurado en app.js de Vite
            if (typeof window.ApexCharts !== 'undefined') {

                const options = {
                      series: [100],
                      chart: {
                        type: "radialBar",
                        height: 300,
                      },
                      plotOptions: {
                        radialBar: {
                          startAngle: -135,
                          endAngle: 225,
                          hollow: {
                            margin: 0,
                            size: "70%",
                            background: "#fff",
                            image: undefined,
                            imageOffsetX: 0,
                            imageOffsetY: 0,
                            position: "front",
                            dropShadow: {
                              enabled: true,
                              top: 3,
                              left: 0,
                              blur: 4,
                              opacity: 0.24,
                            },
                          },
                          track: {
                            background: "#fff",
                            strokeWidth: "67%",
                            margin: 0, // margin is in pixels
                            dropShadow: {
                              enabled: true,
                              top: -3,
                              left: 0,
                              blur: 4,
                              opacity: 0.35,
                            },
                          },

                          dataLabels: {
                            show: true,
                            name: {
                              offsetY: -10,
                              show: true,
                              color: "#888",
                              fontSize: "17px",
                            },
                            value: {
                              formatter: function (val) {
                                return parseInt(val) + " %"
                              },
                              color: "#111",
                              fontSize: "30px",
                              fontWeight: 'bold',
                              show: true,
                            },
                          },
                        },
                      },
                      fill: {
                        type: "gradient",
                        gradient: {
                          shade: "dark",
                          type: "horizontal",
                          shadeIntensity: 0.5,
                          gradientToColors: ["#ABE5A1"],
                          inverseColors: true,
                          opacityFrom: 1,
                          opacityTo: 1,
                          stops: [0, 100],
                        },
                      },
                      stroke: {
                        lineCap: "round",
                      },
                      labels: ["Cumplimiento"],
                };

                const el = document.querySelector("#avanceChart");
                if (el) {
                    // Limpiamos cualquier residuo
                    el.innerHTML = '';
                    const chart = new window.ApexCharts(el, options);
                    chart.render().catch(err => console.log("Error al renderizar:", err));
                }
            } else {
                // Reintento si Vite aún no carga
                setTimeout(crearGrafica, 100);
            }
        };

        // Ejecutar
        crearGrafica();

        // Modal corregido para Mazer + Vite
        window.abrirDetalleAvance = function() {
            const modalEl = document.getElementById('modalDetalleAvance');
            if (modalEl) {
                // Usamos el bootstrap global de Vite
                const bsr = window.bootstrap || bootstrap;
                if (bsr) {
                    const myModal = new bsr.Modal(modalEl);
                    myModal.show();
                }
            }
        };
    })();
</script>
@endpush