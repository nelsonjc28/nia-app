@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Paquetes</title>
@endsection
@section('content')
    <!-- Title -->
    <div class="row">
        <div class="col-12 row">
            <div class="col-md-10">
                <h1 class="h3 mb-2 mb-sm-0">Paquetes</h1>
            </div>
            <div class="col-md-2 d-flex justify-content-end">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#createPackage">Crear</button>
            </div>
        </div>
    </div>

    <!-- Card START -->
    <div class="card bg-transparent">

        <!-- Card header START -->
        <div class="card-header bg-transparent border-bottom px-0">
            <!-- Search and select START -->
            <div class="row g-3 align-items-center justify-content-between">

                <!-- Search bar -->
                {{-- <div class="col-md-8">
                    <form class="rounded position-relative" id="searchForm">
                        <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search"
                            id="search">
                        <button
                            class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                            type="submit">
                            <i class="fas fa-search fs-6 "></i>
                        </button>
                    </form>
                </div> --}}
            </div>
            <!-- Search and select END -->
        </div>
        <!-- Card header END -->

        <!-- Card body START -->
        <div class="card-body px-0">
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Exito!</strong> {{ session()->get('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Exito!</strong> {{ $error }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endforeach
            @endif
            <!-- Tabs content START -->
            {{-- <div class="row" id="content">




            </div> --}}
            <div class="tab-content" id="content">


            </div>
            <!-- Tabs content END -->
        </div>
        <!-- Card body END -->

        <!-- Card footer START -->
        <div class="card-footer bg-transparent p-0" id="pagination">

        </div>
        <!-- Card footer END -->
    </div>


    <div class="modal fade" id="createPackage" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createPackageForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear paquete</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Desde *</label>
                                <input type="number" min="1" name="from" step="any" class="form-control"
                                    id="from" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Hasta *</label>
                                <input type="number" min="1" name="to" step="any" class="form-control"
                                    id="to" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Precio</label>
                                <input type="number" min="0" name="price" class="form-control" id="price"
                                    required>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editPackage" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editPackageForm">
                <input type="hidden" name="package_id" id="package_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar paquete</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Desde *</label>
                                <input type="number" min="1" name="from" step="any" class="form-control"
                                    id="edit_from" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Hasta *</label>
                                <input type="number" min="1" name="to" step="any" class="form-control"
                                    id="edit_to" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Precio</label>
                                <input type="number" min="0" name="price" class="form-control"
                                    id="edit_price" required>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <!-- Card END -->
@endsection

@section('script')
    <script>
        $(document).ready(function() {

            getContent();

            function getContent() {
                let query = null;
                $.get({
                    url: window.location.origin + "/package/data/" + query,
                    success: function(data) {
                        $('#content').empty();
                        $('#pagination').empty();
                        $('#content').append(data[0]);
                        /*  $('#pagination').append(data[1]) */

                        $('#content #categoryTable').DataTable({
                            ordering: true,
                            responsive: true,
                            language: {
                                emptyTable: "No hay datos disponibles en la tabla"
                            }

                        });
                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i, item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })
            };

            $('#createPackage').on('shown.bs.modal', function() {
                $('#createPackage #from').val('');
                $('#createPackage #to').val('');
                $('#createPackage #price').val('');
            });

            $('#createPackage #createPackageForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();

                $('#createPackage').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/package/store",
                    type: 'POST',
                    data: data,
                    success: function(data) {

                        getContent();


                        toastr.success(
                            'El registro se a completado exitosamente.',
                            'Exito!');
                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i, item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })

            });
            $('#editPackage').on('hide.bs.modal', function() {
                $('#editPackage #package_id').val('');
                $('#editPackage #edit_from').val('');
                $('#editPackage #edit_to').val('');
                $('#editPackage #edit_price').val('');
            });

            editPackage = function(id) {
                $.get({
                    url: window.location.origin + "/package/show/" + id,
                    success: function(data) {
                        let modal = $('#editPackage').modal('show');

                        modal.find('#package_id').val(data.id);
                        modal.find('#edit_from').val(data.from);
                        modal.find('#edit_to').val(data.to);
                        modal.find('#edit_price').val(data.price);
                    }
                })

            };


            $('#editPackage #editPackageForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();
                let id = $('#editPackage #package_id').val();
                $('#editPackage').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/package/update/" + id,
                    type: 'POST',
                    data: data,
                    success: function(data) {

                        getContent();
                        toastr.success(
                            'El registro se a completado exitosamente.',
                            'Exito!');
                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i, item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })

            });

            deletePackage = function(id) {

                Swal.fire({
                    title: 'Esta seguro que desea eliminar?',
                    text: "No podra revertir esta accion!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    cancelButtonText: 'Cancelar',
                    confirmButtonText: 'Si, borrar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let url = window.location.origin + "/package/destroy/" + id;
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url,
                            type: 'delete',
                            data: {
                                'id': id
                            },
                            success: function(data) {

                                $('#content #categoryTable tbody #package_' + data.id)
                                    .remove();

                                Swal.fire(
                                    'Borrado!',
                                    'El registro a sido eliminado exitosamente.',
                                    'success'
                                )

                                toastr.success(
                                    'El registro a sido eliminado exitosamente.',
                                    'Exito!')
                            }
                        })
                    }
                })

            }


        })
    </script>
@endsection
