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
            {{-- <div class="row g-3 align-items-center justify-content-between">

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
            </div> --}}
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

                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="state_id" required>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Usuarios</label>
                                <select id="user_id" name="user_id[]"
                                    class="form-select border-0 z-index-9 bg-transparent" aria-label=".form-select-sm"
                                    data-remove-item-button="true" multiple>
                                    {{-- @foreach ($languages as $language)
                                        <option value="{{ $language->id }}">{{ $language->name }}
                                        </option>
                                    @endforeach --}}
                                </select>
                            </div>


                            <div class="col-md-6">
                                <label class="form-label">Cursos</label>
                                <select id="course_id" name="course_id[]"
                                    class="form-select border-0 z-index-9 bg-transparent" aria-label=".form-select-sm"
                                    data-remove-item-button="true" multiple>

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
                                        accept="image/gif, image/jpeg, image/png" />
                                </span>
                                </label>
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

    <div class="modal fade" id="editResource" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editResourceForm">
                <input type="hidden" id="resource_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">editar Recurso</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nombre *</label>
                                <input type="text" name="name" class="form-control" placeholder="Nombre"
                                    id="edit_name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="edit_state_id" required>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Usuarios</label>
                                <select id="edit_user_id" name="user_id[]"
                                    class="form-select border-0 z-index-9 bg-transparent" aria-label=".form-select-sm"
                                    data-remove-item-button="true" multiple>
                                    {{-- @foreach ($languages as $language)
                                        <option value="{{ $language->id }}">{{ $language->name }}
                                        </option>
                                    @endforeach --}}
                                </select>
                            </div>


                            <div class="col-md-6">
                                <label class="form-label">Cursos</label>
                                <select id="edit_course_id" name="course_id[]"
                                    class="form-select border-0 z-index-9 bg-transparent" aria-label=".form-select-sm"
                                    data-remove-item-button="true" multiple>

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
                                        accept="image/gif, image/jpeg, image/png" />
                                </span>
                                </label>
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
        let user_id = document.querySelector('#user_id');
        let userChoices = new Choices(user_id, {
            removeItemButton: true,
        });

        let course_id = document.querySelector('#course_id');
        let courseChoices = new Choices(course_id, {
            removeItemButton: true,
        });

        let edit_user_id = document.querySelector('#edit_user_id');
        let edit_userChoices = new Choices(edit_user_id, {
            removeItemButton: true,
        });

        let edit_course_id = document.querySelector('#edit_course_id');
        let edit_courseChoices = new Choices(edit_course_id, {
            removeItemButton: true,
        });

        let getUsers = function() {
            $.get({
                url: window.location.origin + "/resource/users/all",
                success: function(data) {

                    let options = [{
                        value: '',
                        label: 'Seleccione',

                        disabled: false
                    }];
                    $.each(data, function(i, item) {
                        options.push({
                            value: item.id,
                            label: item.full_name,
                            disabled: false
                        });

                    });
                    userChoices.clearStore();
                    userChoices.setChoices(options);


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

        let getCourses = function() {
            $.get({
                url: window.location.origin + "/resource/courses/all",
                success: function(data) {

                    let options = [{
                        value: '',
                        label: 'Seleccione',

                        disabled: false
                    }];
                    $.each(data, function(i, item) {
                        options.push({
                            value: item.id,
                            label: item.title,
                            disabled: false
                        });

                    });
                    courseChoices.setChoices(options);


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

        let getUsersEdit = function(arrResourceUsers) {
            $.get({
                url: window.location.origin + "/resource/users/all",
                success: function(data) {

                    let options = [{
                        value: '',
                        label: 'Seleccione',

                        disabled: false
                    }];
                    $.each(data, function(i, item) {
                        let isSelected = false;
                        if (typeof arrResourceUsers.find(user => user.id == item
                                .id) !=
                            'undefined') {
                            isSelected = true;
                        }
                        options.push({
                            value: item.id,
                            label: item.full_name,
                            selected: isSelected,
                            disabled: false
                        });

                    });
                    edit_userChoices.setChoices(options);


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

        let getCoursesEdit = function(arrResourceCourses) {
            $.get({
                url: window.location.origin + "/resource/courses/all",
                success: function(data) {

                    let options = [{
                        value: '',
                        label: 'Seleccione',

                        disabled: false
                    }];
                    $.each(data, function(i, item) {
                        let isSelected = false;
                        /* console.log(arrResourceCourses.find(course => course.id == item.id) !=
                            'undefined'); */

                        if (typeof arrResourceCourses.find(course => course.id == item
                                .id) !=
                            'undefined') {
                            isSelected = true;
                        }
                        options.push({
                            value: item.id,
                            label: item.title,
                            selected: isSelected,
                            disabled: false
                        });

                    });
                    edit_courseChoices.setChoices(options);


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

        $(document).ready(function() {


            function getContent() {
                let query = null;
                $.get({
                    url: window.location.origin + "/resource/data/" + query,
                    success: function(data) {
                        $('#content').empty();
                        $('#pagination').empty();
                        $('#content').append(data[0])

                        $('#content #resourceTable').DataTable({
                            ordering: false,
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

            $("#edit_state_id").select2({
                placeholder: 'Seleccione',
                width: '100%',
                dropdownParent: $("#editResource"),
                edit_state_id: true,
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
                $('#createResource #user_id').val('');
                $('#createResource #course_id').val('');
                $('#createResource #image').val('');
                $('#createResource #state_id').val('').trigger("change");
                getUsers();
                getCourses();
                /* $.get({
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
                }) */
            });

            $('#createResource').on('hide.bs.modal', function() {
                courseChoices.clearStore();
                userChoices.clearStore();

            });

            $('#editResource').on('hide.bs.modal', function() {
                edit_courseChoices.clearStore();
                edit_userChoices.clearStore();

            });

            $('#createResource #createResourceForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this)[0];
                let data = new FormData(form);
                if ($('#createResource #user_id').val() == '' || $(
                        '#createResource #course_id').val() == '') {
                    e.preventDefault();
                    toastr.error(
                        'Debe llenar todos los campos.',
                        'error!');
                } else {
                    $('#createResource').modal('hide');
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: window.location.origin + "/resource/store",
                        type: 'POST',
                        data: data,
                        enctype: 'multipart/form-data',
                        processData: false,
                        contentType: false,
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

                }

            });

            /* editando instructores */

            /* $("#edit_state_id").select2({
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
            }); */

            $('#editCategory').on('hide.bs.modal', function() {
                $('#editCategory #category_id').val('');
                $('#editCategory #edit_name').val('');
                $('#editCategory #edit_icon').val('');
                $('#editCategory #edit_state_id').val('').trigger("change");
            });

            editResource = function(id) {
                $.get({
                    url: window.location.origin + "/resource/show/" + id,
                    success: function(data) {
                        console.log(data);
                        getUsersEdit(data[2]);
                        getCoursesEdit(data[3]);
                        let modal = $('#editResource').modal('show');

                        modal.find('#resource_id').val(data[0].id);
                        modal.find('#edit_name').val(data[0].name);
                        modal.find('#edit_state_id').append('<option value="' + data[1].id + '">' +
                            data[1].name + '</option>').trigger('change');

                    }
                })

            };


            $('#editResource #editResourceForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this)[0];
                let data = new FormData(form);
                let id = $('#editResource #resource_id').val();
                $('#editResource').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/resource/update/" + id,
                    type: 'POST',
                    data: data,
                    enctype: 'multipart/form-data',
                    processData: false,
                    contentType: false,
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

            deleteResource = function(id) {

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
                        let url = window.location.origin + "/resource/destroy/" + id;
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

                                $('#content #resourceTable tbody #resource_' + data.id)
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
