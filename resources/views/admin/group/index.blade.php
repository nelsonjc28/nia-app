@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Grupos</title>
@endsection
@section('content')
    <style>
        .group-content-wrapper {
            position: relative;
            min-height: 220px;
        }

        .group-content-loading {
            position: absolute;
            inset: 0;
            z-index: 20;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 0.75rem;
            background: rgba(255, 255, 255, 0.9);
        }

        .group-content-loading.is-visible {
            display: flex;
        }

        .group-content-loading .spinner-border {
            width: 3rem;
            height: 3rem;
            color: #0cbc87;
            border-width: 0.25em;
        }

        .group-content-loading-text {
            color: #0cbc87;
            font-weight: 500;
        }
    </style>
    <!-- Title -->
    <div class="row">
        <div class="col-12 row">
            <div class="col-md-9">
                <h1 class="h3 mb-2 mb-sm-0">Grupos</h1>
            </div>
            <div class="col-md-3{{--  d-flex justify-content-end --}}" >
                <button type="button" class="btn btn-primary ml-4" data-bs-toggle="modal"
                    data-bs-target="#createGroup">Crear</button>
                <a class="btn btn-success" href="{{ route('img_group.files') }}">Actualizar</a>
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
            <!-- Tabs content START -->
            <div class="group-content-wrapper" id="groupContentWrapper">
                <div class="group-content-loading" id="groupContentLoading" aria-live="polite" aria-busy="true">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <span class="group-content-loading-text">Cargando...</span>
                </div>
                <div class="row" id="content">


                </div>
            </div>
            {{-- <div class="tab-content" id="content">


            </div> --}}
            <!-- Tabs content END -->
        </div>
        <!-- Card body END -->

        <!-- Card footer START -->
        <div class="card-footer bg-transparent p-0" id="pagination">

        </div>
        <!-- Card footer END -->
    </div>

    <div class="modal fade" id="createGroup" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createGroupForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Grupo</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nombre *</label>
                                <input type="text" name="name" class="form-control" placeholder="Nombre"
                                    id="name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Clave </label>
                                <input type="text" name="password" class="form-control" placeholder="*********"
                                    id="password">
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

    <div class="modal fade" id="editGroup" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editGroupForm">
                <input type="hidden" name="id" id="group_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar grupo</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-md-6 mb-3">
                                <label for="edit_name" class="form-label">Nombre *</label>
                                <input type="text" name="name" class="form-control" placeholder="Nombre"
                                    id="edit_name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_password" class="form-label">Clave </label>
                                <input type="text" name="password" class="form-control" placeholder="*********"
                                    id="edit_password">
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
        function showOptions(id) {
            if ($('.group-btn-' + id).is(":visible")) {
                $('.group-btn-' + id).hide();
                $('.group-btn-' + id).removeClass('d-flex justify-content-center');

            } else {
                $('.group-btn-' + id).show();
                $('.group-btn-' + id).addClass('d-flex justify-content-center');

            }
        }
        function showContentLoading() {
            $('#groupContentLoading').addClass('is-visible');
        }

        function hideContentLoading() {
            $('#groupContentLoading').removeClass('is-visible');
        }

        $(document).ready(function() {



            function getContent() {
                let query = null;
                showContentLoading();

                $.get({
                    url: window.location.origin + "/group/data/" + query,
                    success: function(data) {
                        console.log(data)
                        $('#content').empty();
                        $('#pagination').empty();
                        $.each(data[0], function(i, item) {
                            $('#content').append(
                                `
                            <div class="col-3" id="${item.id}">
                    <div class="row d-flex justify-content-end">
                        <div class="col-2"><i class="fa fa-plus" aria-hidden="true" onclick="showOptions(${item.id})"></i></div>
                    </div>
                    <div class="row ">
                        <div class="group-btn-${item.id}" style="display:none">
                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editGroup(${item.id})">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteGroup(${item.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                        <div class="col-12 d-flex justify-content-center">
                            <a href="${window.location.origin}/group/content/${item.id}"><i class="fa fa-folder fa-5x" aria-hidden="true"></i></a>
                        </div>
                        <div class="col-12 d-flex justify-content-center">
                            <a href="${window.location.origin}/group/content/${item.id}"><h5>${item.name}</h5></a>
                        </div>
                    </div>
                </div>
                            `
                            )
                        });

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
                    },
                    complete: function() {
                        hideContentLoading();
                    }
                })
            }

            getContent();

            $('#searchForm').on('submit', function(e) {
                e.preventDefault()
                getContent();
            });

            $('#createGroup').on('shown.bs.modal', function() {
                $('#createGroup #name').val('');
                $('#createGroup #password').val('');
            });

            $('#createGroup #createGroupForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();

                $('#createGroup').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/group/store",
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

            /* editando instructores */

            $('#editGroup').on('hide.bs.modal', function() {
                $('#editGroup #group_id').val('');
                $('#editGroup #edit_name').val('');
                $('#editGroup #edit_icon').val('');
                $('#editGroup #edit_state_id').val('').trigger("change");
            });

            editGroup = function(id) {
                $.get({
                    url: window.location.origin + "/group/show/" + id,
                    success: function(data) {
                        let modal = $('#editGroup').modal('show');

                        modal.find('#group_id').val(data.id);
                        modal.find('#edit_name').val(data.name);
                        modal.find('#edit_password').val(data.password);

                    }
                })

            };


            $('#editGroup #editGroupForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();
                let id = $('#editGroup #group_id').val();
                $('#editGroup').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/group/update/" + id,
                    type: 'POST',
                    data: data,
                    success: function(data) {
                        getContent();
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

            deleteGroup = function(id) {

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
                        let url = window.location.origin + "/group/destroy/" + id;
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

                                $('#content #' + data.id)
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
