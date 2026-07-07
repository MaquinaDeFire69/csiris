@extends('layouts.master')

@section('content')

{{-- Siempre debe estar presente --}}
<div class="page-title p-4">
    <div class="row">
        <div class="col-12 col-md-8 order-md-1 order-last">
            <h3>Consultar informes</h3>
            <p class="text-subtitle text-muted">
                El presente apartado muestra el historial de reportes quincenales reportados por el ente público proveedor de información.
            </p>
        </div>
        <div class="col-12 col-md-4 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a>Consultar informes</a></li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<br>

<div class="page-content px-4">

    {{-- FILTROS --}}
    <section class="basic-choices">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">Criterios de búsqueda</h5>

                <form method="GET" action="{{ url()->current() }}">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Especificar ejercicio</h6>
                            <select name="ejercicio" class="form-select text-dark fw-bold">
                                <option value="">Todos</option>
                                <option value="2026" {{ request('ejercicio') == '2026' ? 'selected' : '' }}>2026</option>
                                <option value="2025" {{ request('ejercicio') == '2025' ? 'selected' : '' }}>2025</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <h6>Especificar mes</h6>
                            <select name="periodo" class="form-select text-dark fw-bold">
                                <option value="">Seleccionar mes</option>
                                <option value="ENERO" {{ request('periodo') == 'ENERO' ? 'selected' : '' }}>Enero</option>
                                <option value="FEBRERO" {{ request('periodo') == 'FEBRERO' ? 'selected' : '' }}>Febrero</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-4 justify-content-center">
                        <div class="col-md-6 mb-2 text-center">
                            <button type="submit" class="btn btn-primary btn-sm me-1">
                                <i class="bi bi-search me-2"></i>
                                Realizar Búsqueda
                            </button>

                            <a href="{{ url()->current() }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>
                                Limpiar filtros de búsqueda
                            </a>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </section>

    {{-- TABLA --}}
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Listado de informes quincenales
                </h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="table1">
                        <thead class="bg-light">
                            <tr>
                                <th>No. reporte</th>
                                <th>Periodo informe quincenal</th>
                                <th>Fecha de envío</th>
                                <th>Estatus</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($informes as $informe)
                            <tr class="fs-6">
                                <td align="center"><small>{{ $informe['no'] }}</small></td>
                                <td align="justify"><small>{{ $informe['periodo'] }}</small></td>
                                <td align="center"><small>{{ $informe['fecha'] }}</small></td>
                                <td align="center">
                                    @if($informe['estatus'] == 'Normal')
                                        <span class="badge bg-success">
                                            <small>NORMAL</small>
                                        </span>
                                    @else
                                        <span class="badge bg-warning">
                                            <small>EXTEMPORÁNEO</small>
                                        </span>
                                    @endif
                                </td>
                                <td align="center">
                                    <button class="btn btn-outline-primary btn-sm" {{ $informe['estatus'] == 'Extemporaneo' ? 'disabled' : '' }}>
                                        <small><i class="bi bi-download"></i> Acuse</small>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

</div>


@endsection
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {

    const form = document.querySelector('form');
    const filtroEjercicio = document.querySelector('select[name="ejercicio"]');
    const filtroPeriodo = document.querySelector('select[name="periodo"]');
    const filas = document.querySelectorAll('#table1 tbody tr');

    function filtrar() {
        const valEjercicio = filtroEjercicio.value.toUpperCase();
        const valPeriodo = filtroPeriodo.value.toUpperCase();

        filas.forEach(fila => {
            const textoPeriodo = fila.cells[1].textContent.toUpperCase();

            // Buscar coincidencias directamente en el texto
            const coincideAnio = valEjercicio === "" || textoPeriodo.includes(valEjercicio);
            const coincideMes = valPeriodo === "" || textoPeriodo.includes(valPeriodo);

            if (coincideAnio && coincideMes) {
                fila.style.display = "";
            } else {
                fila.style.display = "none";
            }
        });
    }

    // Evita recarga
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        filtrar();
    });

});
</script>
@endpush