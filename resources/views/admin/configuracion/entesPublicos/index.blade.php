@extends('layouts.master')

@section('content')

<div class="page-title p-4">

    <div class="row">
        <div class="col-12 col-md-8 order-md-1 order-last">
            <h3>Configuración</h3>
            <p class="text-subtitle text-muted">
                El presente apartado visualiza la información de los entes públicos disponibles
            </p>
        </div>

        <div class="col-12 col-md-4 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Entes públicos</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="page-content p-4">

        <section class="section">
            <div class="card">

                <!-- HEADER -->
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="card-title">Listado de entes públicos</h5>
                        </div>

                        <div class="col-md-6 text-end">
                            <button id="btnImportar" class="btn btn-success btn-sm">
                                <i class="bi bi-database-add"></i> Importar
                            </button>

                            <button id="btnValidar" class="btn btn-warning btn-sm" disabled>
                                <i class="bi bi-check2-square"></i> Sincronizar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- BODY -->
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="table1">

                            <thead class="bg-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Ente público</th>
                                    <th>Estatus</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($entes as $index => $ente)
                                    <tr>
                                        <td class="text-center">
                                            {{ $index + 1 }}
                                        </td>

                                        <td>
                                            {{ $ente->nombre ?? 'N/A' }}
                                        </td>

                                        <td class="text-center">
                                            @if($ente->estatus == 1)
                                                <span class="badge bg-success">Activo</span>
                                            @else
                                                <span class="badge bg-danger">Inactivo</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            Sin registros disponibles
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>

            </div>
        </section>

    </div>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const btnSync = document.getElementById('btnValidar');

    // =========================
    // DATA TABLE (CORREGIDO)
    // =========================
    if ($.fn.DataTable.isDataTable('#table1')) {
        $('#table1').DataTable().destroy();
    }

    $('#table1').DataTable({
        responsive: true,
        pageLength: 10,
        language: {
            emptyTable: "No hay registros disponibles"
        }
    });

    // =========================
    // ALERTA INICIAL
    // =========================
    if (!sessionStorage.getItem('alertaImportacionMostrada')) {
        Swal.fire({
            icon: 'info',
            title: 'Recomendación',
            text: 'Se recomienda realizar una importación de datos antes de continuar.',
            confirmButtonText: 'Entendido'
        });

        sessionStorage.setItem('alertaImportacionMostrada', 'true');
    }

    // =========================
    // IMPORTAR
    // =========================
    document.getElementById('btnImportar').addEventListener('click', function () {

        Swal.fire({
            title: 'Consultando API...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        fetch("{{ url('admin/configuracion/entespublicos/importar') }}")
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(res => {

            if (!res.body.ok) {
                btnSync.disabled = true;

                Swal.fire({
                    icon: 'error',
                    title: 'API no disponible',
                    text: res.body.mensaje
                });

                return;
            }

            btnSync.disabled = false;

            Swal.fire({
                icon: 'success',
                title: 'Datos cargados',
                text: `Total: ${res.body.total}`
            });

        })
        .catch(() => {

            btnSync.disabled = true;

            Swal.fire({
                icon: 'error',
                title: 'API no disponible',
                text: 'Error de conexión'
            });

        });

    });

    // =========================
    // SINCRONIZAR
    // =========================
    btnSync.addEventListener('click', function () {

        Swal.fire({
            title: 'Sincronizando...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        fetch("{{ url('admin/configuracion/entespublicos/sincronizar') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(res => {

            if (!res.body.ok) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: res.body.mensaje
                });
                return;
            }

            Swal.fire({
                icon: 'success',
                title: 'Sincronización completada',
                text: res.body.mensaje
            }).then(() => {
                location.reload();
            });

        })
        .catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión'
            });
        });

    });

});
</script>

@endsection