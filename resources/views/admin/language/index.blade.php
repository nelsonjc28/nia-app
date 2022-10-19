@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Lenguaje</title>
@endsection
@section('content')
    <!-- Title -->
    <div class="row">
        <div class="col-12 row">
            <div class="col-md-10">
                <h1 class="h3 mb-2 mb-sm-0">Lenguajes</h1>
            </div>
            <div class="col-md-2 d-flex justify-content-end">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#createLanguage">Crear</button>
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
                <div class="col-md-8">
                    <form class="rounded position-relative" id="searchForm">
                        <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search"
                            id="search">
                        <button
                            class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                            type="submit">
                            <i class="fas fa-search fs-6 "></i>
                        </button>
                    </form>
                </div>
            </div>
            <!-- Search and select END -->
        </div>
        <!-- Card header END -->

        <!-- Card body START -->
        <div class="card-body px-0">
            <!-- Tabs content START -->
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

    <div class="modal fade" id="createLanguage" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createLanguageForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Lenguaje</h1>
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
                                <label for="state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="state_id" required>
                                </select>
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

    <div class="modal fade" id="editLanguage" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editLanguageForm">
                <input type="hidden" name="id" id="language_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar Lenguaje</h1>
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
                                <label for="edit_state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="edit_state_id" required>
                                </select>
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

            function getContent() {
                let query = $('#search').val();
                $.get({
                    url: window.location.origin + "/language/data/" + query,
                    success: function(data) {
                        $('#content').empty();
                        $('#pagination').empty();
                        $('#content').append(data[0])
                        $('#pagination').append(data[1])
                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i, item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })
            }

            getContent();

            $('#searchForm').on('submit', function(e) {
                e.preventDefault()
                getContent();
            });

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let query = $('#search').val();
                let page = $(this).attr('href').split('page=')[1];
                $.ajax({
                    url: window.location.origin + "/languege/data/" + query,
                    data: {
                        page: page
                    },
                    success: function(data) {
                        $('#content').empty();
                        $('#pagination').empty();
                        $('#content').append(data[0])
                        $('#pagination').append(data[1])
                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i, item) {

                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })
            })


            $("#state_id").select2({
                placeholder: 'Seleccione',
                width: '100%',
                dropdownParent: $("#createLanguage"),
                state_id: true,
                ajax: {
                    url: window.location.origin + "/state",
                    dataType: 'json',
                    data: function(params) {
                        return {
                            term: params.term
                        }
                    },
                    processResults: function(data, page) {
                        return {
                            results: data
                        };
                    },
                }
            });

            $('#createLanguage').on('shown.bs.modal', function() {
                $('#createLanguage #name').val('');
                $('#createLanguage #state_id').val('').trigger("change");
            });

            $('#createLanguage #createLanguageForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();

                $('#createLanguage').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/language/store",
                    type: 'POST',
                    data: data,
                    success: function(data) {

                        $('#content #languageTable').append(`<tr id="language_${ data[0].id }">
                        <!-- Table data -->
                        <td class="nameLanguage">
                            ${ data[0].name }
                        </td>

                        <td class="stateLanguage">${ data[1].name }
                        </td>
                        
                        <!-- Table data -->
                        <td>
                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editLanguage(${ data[0].id })">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteLanguage(${ data[0].id })">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>`);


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

            $("#edit_state_id").select2({
                placeholder: 'Seleccione',
                width: '100%',
                dropdownParent: $("#editLanguage"),
                state_id: true,
                ajax: {
                    url: window.location.origin + "/state",
                    dataType: 'json',
                    data: function(params) {
                        return {
                            term: params.term
                        }
                    },
                    processResults: function(data, page) {
                        return {
                            results: data
                        };
                    },
                }
            });

            $('#editLanguage').on('hide.bs.modal', function() {
                $('#editLanguage #language_id').val('');
                $('#editLanguage #edit_name').val('');
                $('#editLanguage #edit_state_id').val('').trigger("change");
            });

            editLanguage = function(id) {
                $.get({
                    url: window.location.origin + "/language/show/" + id,
                    success: function(data) {
                        let modal = $('#editLanguage').modal('show');

                        modal.find('#language_id').val(data[0].id);
                        modal.find('#edit_name').val(data[0].name);
                        modal.find('#edit_state_id').append('<option value="' + data[1].id + '">' +
                            data[1].name + '</option>').trigger('change');

                    }
                })

            };


            $('#editLanguage #editLanguageForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();
                let id = $('#editLanguage #language_id').val();
                $('#editLanguage').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/language/update/" + id,
                    type: 'POST',
                    data: data,
                    success: function(data) {
                        let row = $('#content #languageTable > tbody').find('#language_' +
                            data[0].id);

                        let name = row.find('.nameLanguage');
                        let state = row.find('.stateLanguage');

                        name.text(data[0].name)
                        state.text(data[1].name)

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

            deleteLanguage = function(id) {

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
                        let url = window.location.origin + "/language/destroy/" + id;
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

                                $('#content #languageTable tbody #language_' + data.id)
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
