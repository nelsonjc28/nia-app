@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Recursos</title>
@endsection
@section('content')
    <!-- Title -->
    <div class="row">
        <div class="col-12 row">
            <div class="col-md-10">
                <h1 class="h3 mb-2 mb-sm-0">Recursos</h1>
            </div>
            <div class="col-md-2 d-flex justify-content-end">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#createResource">Crear</button>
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

    <div class="modal fade" id="createResource" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createResourceForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Recurso</h1>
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
                            <div class="col-md-6">
                                <label class="form-label">Usuarios</label>
                                <select id="lenguage_id" name="language_id"
                                    class="form-select js-choice border-0 z-index-9 bg-transparent"
                                    aria-label=".form-select-sm" data-remove-item-button="true" required>
                                    <option>Seleccione</option>
                                    {{-- @foreach ($languages as $language)
                                        <option value="{{ $language->id }}">{{ $language->name }}
                                        </option>
                                    @endforeach --}}
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="state_id" required>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Cursos</label>
                                <select id="lenguage_id" name="language_id"
                                    class="form-select js-choice border-0 z-index-9 bg-transparent"
                                    aria-label=".form-select-sm" data-remove-item-button="true" required>
                                    <option>Seleccione</option>
                                    {{-- @foreach ($languages as $language)
                                        <option value="{{ $language->id }}">{{ $language->name }}
                                        </option>
                                    @endforeach --}}
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Imagen</label>
                                <span>
                                    <input class="form-control" type="file" name="image" id="image"
                                        accept="image/gif, image/jpeg, image/png" required />
                                </span>
                                </label>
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

    <div class="modal fade" id="editCategory" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editCategoryForm">
                <input type="hidden" name="id" id="category_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar categoria</h1>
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
                                <label for="icon">Icono</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <button type="button" class="input-group-text h-100 selected-icon"
                                            id="selected-icon" data-icon="bi bi-alarm" role="iconpicker"></button>
                                    </div>
                                    <input name="icon" id="edit_icon" type="text" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_password" class="form-label">Clave </label>
                                <input type="text" name="password" class="form-control" placeholder="*********"
                                    id="edit_password">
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
         let subcategory_id = document.querySelector('#subcategory_id');
        let choices = new Choices(subcategory_id);

        $(document).ready(function() {

            function getContent() {
                let query = $('#search').val();
                $.get({
                    url: window.location.origin + "/category/data/" + query,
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
                    url: window.location.origin + "/category/data/" + query,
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
                dropdownParent: $("#createResource"),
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



            $('#createResource').on('shown.bs.modal', function() {
                $('#createResource #name').val('');
                $('#createResource #icon').val('');
                $('#createResource #password').val('');
                $('#createResource #state_id').val('').trigger("change");
                $.get({
                    url: window.location.origin + "/chapter/show/" + id,
                    success: function(data) {
                        let modal = $('#editChapter').modal('show');
                        let state_id = data[0].state_id;
                        let name = '';

                        if (typeof data[0].name === 'object') {
                            name = data[0].name.es;
                        } else {
                            name = data[0].name;
                        }

                        modal.find('#chapter_id').val(data[0].id);
                        modal.find('#edit_name').val(name);
                        modal.find('#edit_position').val(data[0].position);
                        choicesEditState.setChoiceByValue(state_id.toString());
                    }
                })
            });

            $('#createResource #createResourceForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();

                $('#createResource').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/category/store",
                    type: 'POST',
                    data: data,
                    success: function(data) {

                        $('#content #categoryTable').append(`<tr id="category_${ data[0].id }">
                        <!-- Table data -->
                        <td>
                            <h6 class="mb-0"><a href="#"
                                    class="nameCategory">${ data[0].name }</a></h6>
                        </td>

                        <!-- Table data -->
                        <td><i class="iconCategory ${ data[0].icon }"></i></td>

                        <!-- Table data -->
                        <td class="stateCategory">${ data[1].name }</td>

                        <!-- Table data -->
                        <td>
                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editCategory(${ data[0].id })">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteCategory(${ data[0].id })">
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
                dropdownParent: $("#editCategory"),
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

            $('#editCategory').on('hide.bs.modal', function() {
                $('#editCategory #category_id').val('');
                $('#editCategory #edit_name').val('');
                $('#editCategory #edit_icon').val('');
                $('#editCategory #edit_state_id').val('').trigger("change");
            });

            editCategory = function(id) {
                $.get({
                    url: window.location.origin + "/category/show/" + id,
                    success: function(data) {
                        let modal = $('#editCategory').modal('show');

                        modal.find('#category_id').val(data[0].id);
                        modal.find('#edit_name').val(data[0].name);
                        modal.find('#edit_icon').val(data[0].icon);
                        modal.find('#edit_password').val(data[0].password);
                        edit_iconpicker.set('')
                        edit_iconpicker.set(data[0].icon) // Reset with a value
                        modal.find('#edit_state_id').append('<option value="' + data[1].id + '">' +
                            data[1].name + '</option>').trigger('change');

                    }
                })

            };


            $('#editCategory #editCategoryForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();
                let id = $('#editCategory #category_id').val();
                $('#editCategory').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/category/update/" + id,
                    type: 'POST',
                    data: data,
                    success: function(data) {
                        let row = $('#content #categoryTable > tbody').find('#category_' +
                            data[0].id);

                        let name = row.find('.nameCategory');
                        let icon = row.find('.iconCategory');
                        let state = row.find('.stateCategory');

                        name.text(data[0].name)
                        icon.removeClass(data[2])
                        icon.addClass(data[0].icon)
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

            deleteCategory = function(id) {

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
                        let url = window.location.origin + "/category/destroy/" + id;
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

                                $('#content #categoryTable tbody #category_' + data.id)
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
