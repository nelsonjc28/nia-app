@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Instructor</title>
@endsection
@section('content')
    <!-- Title -->
    <div class="row">
        <div class="col-12 row">
            <div class="col-md-10">
                <h1 class="h3 mb-2 mb-sm-0">Instructores</h1>
            </div>
            <div class="col-md-2 d-flex justify-content-end">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#createInstructor">Crear</button>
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

                <!-- Tab buttons -->
                {{-- <div class="col-md-3">
                    <!-- Tabs START -->
                    <ul class="list-inline mb-0 nav nav-pills nav-pill-dark-soft border-0 justify-content-end"
                        id="pills-tab" role="tablist">
                        <!-- Grid tab -->
                        <li class="nav-item">
                            <a href="#nav-preview-tab-1" class="nav-link mb-0 me-2" data-bs-toggle="tab">
                                <i class="fas fa-fw fa-th-large"></i>
                            </a>
                        </li>
                        <!-- List tab -->
                        <li class="nav-item">
                            <a href="#nav-html-tab-1" class="nav-link mb-0  active" data-bs-toggle="tab">
                                <i class="fas fa-fw fa-list-ul"></i>
                            </a>
                        </li>
                    </ul>
                    <!-- Tabs end -->
                </div> --}}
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

    <div class="modal fade" id="createInstructor" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createInstructorForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Instructor</h1>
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
                                <label for="last_name" class="form-label">Apellido *</label>
                                <input type="text" name="last_name" class="form-control" placeholder="apellido"
                                    id="last_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="state_id" required>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="gender_id" class="form-label">Sexo *</label>
                                <select name="gender_id" class="form-control" id="gender_id" required>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cell_phone" class="form-label">Telefono </label>
                                <select name="cell_phone" class="form-control" id="cell_phone">
                                </select>
                            </div>
                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Correo *</label>
                                <input type="email" name="email" class="form-control" placeholder="E-mail"
                                    id="email" required>
                            </div>
                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Clave *</label>
                                <input type="password" name="password" class="form-control" placeholder="*********"
                                    id="password" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="inp-url" class="">¿Puede descargar? </label>
                                <input name="can_download" id="can_download" class="form-check-input " type="checkbox">
                            </div>

                            <div class="col-md-12 mb-3">
                                <input type="file" name="image" class="form-control-file" id="image">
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

    <div class="modal fade" id="editInstructor" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editInstructorForm">
                <input type="hidden" name="id" id="user_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar Instructor</h1>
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
                                <label for="edit_last_name" class="form-label">Apellido *</label>
                                <input type="text" name="last_name" class="form-control" placeholder="apellido"
                                    id="edit_last_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="edit_state_id" required>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_gender_id" class="form-label">Sexo *</label>
                                <select name="gender_id" class="form-control" id="edit_gender_id" required>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_cell_phone" class="form-label">Telefono </label>
                                <select name="cell_phone" class="form-control" id="edit_cell_phone">
                                </select>
                            </div>
                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="edit_email" class="form-label">Correo *</label>
                                <input type="email" name="email" class="form-control" placeholder="E-mail"
                                    id="edit_email" required>
                            </div>
                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <label for="edit_password" class="form-label">Clave </label>
                                <input type="password" name="password" class="form-control" placeholder="*********"
                                    id="edit_password">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="inp-url" class="">¿Puede descargar? </label>
                                <input name="can_download" id="edit_can_download" class="form-check-input"
                                    type="checkbox">
                            </div>

                            <div class="col-md-12 mb-3">
                                <input type="file" name="image" class="form-control-file" id="edit_image">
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


            $.switcher();

            function getContent() {
                let query = null;
                $.get({
                    url: window.location.origin + "/instructor/data/" + query,
                    success: function(data) {
                        $('#content').empty();
                        $('#pagination').empty();
                        $('#content').append(data[0])
                        /* $('#pagination').append(data[1]) */
                        /* toastr.success(
                            'El registro se a completado exitosamente.',
                            'Exito!'); */
                        $('#content #instructorTable').DataTable({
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
                    url: window.location.origin + "/instructor/data/" + query,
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
                dropdownParent: $("#createInstructor"),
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

            $("#gender_id").select2({
                placeholder: 'Seleccione',
                width: '100%',
                dropdownParent: $("#createInstructor"),
                gender_id: true,
                ajax: {
                    url: window.location.origin + "/gender",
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

            $('#createInstructor').on('shown.bs.modal', function() {
                $('#createInstructor #name').val('');
                $('#createInstructor #last_name').val('');
                $('#createInstructor #email').val('');
                $('#createInstructor #cell_phone').val('');
                $('#createInstructor #password').val('');
                $('#createInstructor #image').val('');
                $('#createInstructor #state_id').val('').trigger("change");
                $('#createInstructor #gender_id').val('').trigger("change");
            });

            $('#createInstructor #createInstructorForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this)[0];
                var data = new FormData(form);

                $('#createInstructor').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/instructor/store",
                    type: 'POST',
                    enctype: 'multipart/form-data',
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(data) {
                        let img = '';
                        if (data[3] == null) {
                            img = window.location.origin + "/images/user.jpg";

                        } else {
                            img = window.location.origin + "/profile/" + data[3].image;
                        }

                        $('#content #instructorTable').append(
                            '<tr id="instructor_' + data[0].id + '">' +
                            '<td>' +
                            '<div class="d-flex align-items-center position-relative">' +
                            '<div class="avatar avatar-md">' +
                            '<img src="' + img +
                            '" class="rounded-circle imgInstructor"alt="">' +
                            '</div>' +
                            '<div class="mb-0 ms-2">' +
                            '<h6 class="mb-0"><a href="#" class="stretched-link nameInstructor">' +
                            data[0].name + ' </a></h6>' +
                            '</div></div></td>' +
                            '<td>0</td>' +
                            '<td><a href="#" class="btn btn-info-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip" data-bs-placement="top" title="Message"><i class="bi bi-envelope"></i></a>' +
                            '<a href="#" class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar" onclick="editInstructor(' +
                            data[0].id + ')"><i class="bi bi-pencil-square"></i> </a>' +
                            '<button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" onclick="deleteInstructor(' +
                            data[0].id +
                            ')"> <i class="bi bi-trash"></i> </button> </td> </tr>'
                        );
                        $('#content #nav-preview-tab-1').append(`
                        
                        <div class="col-md-6 col-xxl-4" id="cardInstructor_${data[0].id}">
                <div class="card bg-transparent border h-100">
                    <div
                        class="card-header bg-transparent border-bottom d-flex align-items-sm-center justify-content-between">
                        <div class="d-sm-flex align-items-center">
                            <!-- Avatar -->
                            <div class="avatar avatar-md flex-shrink-0">
                                <img class="avatar-img rounded-circle imgInstructor"
                                    src="${img}"
                                    alt="avatar">
                            </div>
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h5 class="mb-0"><a href="#" class="nameIntructor">${data[0].name} ${data[0].last_name}</a></h5>
                                <p class="mb-0 small">Web Designer</p>
                            </div>
                        </div>
                        <div class="dropdown">
                            <a href="#" class="btn btn-sm btn-light btn-round small mb-0" role="button"
                                id="dropdownShare1" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots fa-fw"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded"
                                aria-labelledby="dropdownShare1">
                                <li><button class="dropdown-item" onclick="editInstructor(${data[0].id})"><i
                                            class="bi bi-pencil-square fa-fw me-2"></i>Edit</button></li>
                                <li><button class="dropdown-item" onclick="deleteIntructor(${data[0].id})" ><i
                                            class="bi bi-trash fa-fw me-2"></i>Remove</button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="icon-md bg-purple bg-opacity-10 text-purple rounded-circle flex-shrink-0">
                                    <i class="fas fa-book fa-fw"></i>
                                </div>
                                <h6 class="mb-0 ms-2 fw-light">Total Courses</h6>
                            </div>
                            <span class="mb-0 fw-bold">0</span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <div class="d-flex justify-content-between align-items-center">
                            <ul class="list-inline mb-0">
                                <li class="list-inline-item me-0 small"><i class="fas fa-star text-warning"></i>
                                </li>
                                <li class="list-inline-item me-0 small"><i class="fas fa-star text-warning"></i>
                                </li>
                                <li class="list-inline-item me-0 small"><i class="fas fa-star text-warning"></i>
                                </li>
                                <li class="list-inline-item me-0 small"><i class="fas fa-star text-warning"></i>
                                </li>
                                <li class="list-inline-item me-0 small"><i class="far fa-star text-warning"></i>
                                </li>
                            </ul>
                            <a href="#" class="btn btn-link text-body p-0 mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="" data-bs-original-title="Message"
                                aria-label="Message">
                                <i class="bi bi-envelope-fill"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
                        `);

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
                dropdownParent: $("#editInstructor"),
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

            $("#edit_gender_id").select2({
                placeholder: 'Seleccione',
                width: '100%',
                dropdownParent: $("#editInstructor"),
                gender_id: true,
                ajax: {
                    url: window.location.origin + "/gender",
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

            $('#editInstructor').on('hide.bs.modal', function() {
                $('#editInstructor #user_id').val('');
                $('#editInstructor #edit_name').val('');
                $('#editInstructor #edit_last_name').val('');
                $('#editInstructor #edit_email').val('');
                $('#editInstructor #edit_cell_phone').val('');
                $('#editInstructor #edit_password').val('');
                $('#editInstructor #edit_image').val('');
                $('#editInstructor #edit_state_id').val('').trigger("change");
                $('#editInstructor #edit_gender_id').val('').trigger("change");
                $('#editInstructor .ui-switcher').attr('aria-checked', false);
                $('#editInstructor #edit_can_download').attr('checked', false);
            });


            editInstructor = function(id) {
                $.get({
                    url: window.location.origin + "/instructor/show/" + id,
                    success: function(data) {
                        let modal = $('#editInstructor').modal('show');

                        modal.find('#user_id').val(data[0].id);
                        modal.find('#edit_name').val(data[0].name);
                        modal.find('#edit_last_name').val(data[0].last_name);
                        modal.find('#edit_email').val(data[0].email);
                        modal.find('#edit_cell_phone').val(data[0].cell_phone);
                        modal.find('#edit_state_id').append('<option value="' + data[1].id + '">' +
                            data[1].name + '</option>').trigger('change');
                        modal.find('#edit_gender_id').append('<option value="' + data[2].id + '">' +
                            data[2].name + '</option>').trigger('change');

                        if (data[0].can_download == 1) {

                            modal.find('.ui-switcher').attr('aria-checked', true);
                            modal.find('#edit_can_download').attr('checked', true);
                        } else {
                            modal.find('.ui-switcher').prop('aria-checked', false);
                            modal.find('#edit_can_download').prop('checked', false);
                        }


                    }
                })

            };

            $('#editInstructor #editInstructorForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this)[0];
                var data = new FormData(form);
                let id = $('#editInstructor #user_id').val();
                $('#editInstructor').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/instructor/update/" + id,
                    type: 'POST',
                    enctype: 'multipart/form-data',
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(data) {
                        let row = $('#content #instructorTable > tbody').find('#instructor_' +
                            data[0].id);
                        let rowCard = $('#content').find('#cardInstructor_' +
                            data[0].id);

                        /* .attr('src', srcVideo) */
                        let img = row.find('.imgInstructor');
                        let name = row.find('.nameInstructor');

                        let imgCard = rowCard.find('.imgInstructor');
                        let nameCard = rowCard.find('.nameInstructor');

                        if (data[3] == null) {
                            img.attr('src', window.location.origin + "/images/user.jpg");
                            imgCard.attr('src', window.location.origin + "/images/user.jpg");
                        } else {
                            img.attr('src', window.location.origin + "/profile/" + data[3]
                                .image);
                            imgCard.attr('src', window.location.origin + "/profile/" + data[3]
                                .image);
                        }


                        name.text(data[0].name + ' ' + data[0].last_name)
                        nameCard.text(data[0].name + ' ' + data[0].last_name)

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

            deleteIntructor = function(id) {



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
                        let url = window.location.origin + "/instructor/destroy/" + id;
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

                                $('#content #instructorTable tbody #instructor_' + data.id)
                                    .remove();
                                $('#content #nav-preview-tab-1 #cardInstructor_' + data.id)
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
