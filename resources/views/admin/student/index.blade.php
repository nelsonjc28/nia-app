@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Estudiante</title>
@endsection
@section('content')
    <!-- Title -->
    <div class="row">
        <div class="col-12 row">
            <div class="col-md-10">
                <h1 class="h3 mb-2 mb-sm-0">Estudiantes</h1>
            </div>
            <div class="col-md-2 d-flex justify-content-end">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#createStudent">Crear</button>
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
                    {{-- <form class="rounded position-relative" id="searchForm">
                        <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search"
                            id="search">
                        <button
                            class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                            type="submit">
                            <i class="fas fa-search fs-6 "></i>
                        </button>
                    </form> --}}
                </div>

                <!-- Tab buttons -->
                <div class="col-md-3">
                    <!-- Tabs START -->
                    {{-- <ul class="list-inline mb-0 nav nav-pills nav-pill-dark-soft border-0 justify-content-end"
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
                    </ul> --}}
                    <!-- Tabs end -->
                </div>
            </div>
            <!-- Search and select END -->
        </div>
        <!-- Card header END -->

        <!-- Card body START -->
        <div class="card-body px-0">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Categorias</label>
                    <select name="category_id" id="filter_category_id" class="form-control">
                        <option value="">Seleccione</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Subcategorias</label>
                    <select name="category_id" id="filter_subcategory_id" class="form-control">
                        <option value="">Seleccione</option>

                    </select>
                </div>
                <div class="col-md-2 mt-4">
                    <button class="btn btn-secondary mt-1" id="clear_category_id">Limpiar</button>
                </div>

            </div>


            <!-- Tabs content START -->
            <div class="tab-content" id="content">

                <div class="tab-pane fade show active" id="nav-html-tab-1">
                    <!-- Table START -->
                    <div class="table-responsive border-0">
                        <table id="studentTable" class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                            <!-- Table head -->
                            <thead>
                                <tr>
                                    <th scope="col" class="border-0 rounded-start">Nombre</th>
                                    <th scope="col" class="border-0">Correo</th>
                                    <th scope="col" class="border-0">Se unio en</th>
                                    <th scope="col" class="border-0">Status</th>
                                    <th scope="col" class="border-0">Cursos</th>
                                    <th scope="col" class="border-0 rounded-end">Acciones</th>
                                </tr>
                            </thead>

                            <!-- Table body START -->
                            <tbody>
                                @foreach ($students as $key => $student)
                                    <tr id="student_{{ $student->id }}">
                                        <!-- Table data -->
                                        <td>
                                            <div class="d-flex align-items-center position-relative">
                                                <!-- Image -->
                                                <div class="avatar avatar-md">
                                                    <img src="{{ $student->image ? asset('profile/' . $student->image->image) : asset('images/user.jpg') }}"
                                                        class="rounded-circle imgStudent" alt="">
                                                </div>
                                                <div class="mb-0 ms-2">
                                                    <!-- Title -->
                                                    <h6 class="mb-0"><a href="#"
                                                            class="stretched-link nameStudent">{{ $student->full_name }}</a>
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $student->email }}</td>
                                        <td>29 Aug 2021</td>
                                        {{-- <td class="text-center text-sm-start">
                                            <div class="overflow-hidden">
                                                <h6 class="mb-0">85%</h6>
                                                <div class="progress progress-sm bg-primary bg-opacity-10">
                                                    <div class="progress-bar bg-primary aos" role="progressbar"
                                                        data-aos="slide-right" data-aos-delay="200" data-aos-duration="1000"
                                                        data-aos-easing="ease-in-out" style="width: 85%" aria-valuenow="85"
                                                        aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                            </div>
                                        </td> --}}
                                        <!-- Table data -->
                                        <td class="td-state">
                                            @if ($student->state_id == '1')
                                                <span class="badge bg-success bg-opacity-15 text-success">Activo</span>
                                            @else
                                                <span class="badge bg-danger bg-opacity-15 text-danger">Inactivo</span>
                                            @endif
                                        </td>
                                        <td><a
                                                href="{{ route('enlist', [$student->id]) }}">{{ $student->total_enlists }}</a>
                                        </td>

                                        <!-- Table data -->
                                        <td>
                                            {{--  <a href="#" class="btn btn-info-soft btn-round me-1 mb-1 mb-md-0"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Message">
                                                <i class="bi bi-envelope"></i>
                                            </a> --}}
                                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Editar"
                                                onclick="editStudent({{ $student->id }})">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="Delete"
                                                onclick="deleteStudent({{ $student->id }})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                <!-- Table row -->
                            </tbody>
                            <!-- Table body END -->
                        </table>
                    </div>
                    <!-- Table END -->
                </div>
            </div>
            <!-- Tabs content END -->
        </div>
        <!-- Card body END -->

        <!-- Card footer START -->
        <div class="card-footer bg-transparent p-0" id="pagination">

        </div>
        <!-- Card footer END -->
    </div>

    <div class="modal fade" id="createStudent" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createStudentForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear estudiantes</h1>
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
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Categorias</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="">Seleccione</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subcategorias</label>
                                <select name="subcategory_id" id="subcategory_id" class="form-control">
                                    <option value="">Seleccione</option>
                                    {{-- @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach --}}
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="inp-url" class="">¿Puede descargar? </label>
                                <input name="can_download" id="can_download" class="form-check-input"
                                    type="checkbox">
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

    <div class="modal fade" id="editStudent" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editStudentForm">
                <input type="hidden" name="id" id="user_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar Student</h1>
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

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Categorias</label>
                                <select name="category_id" id="edit_category_id" class="form-control">
                                    <option value="">Seleccione</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subcategorias</label>
                                <select name="subcategory_id" id="edit_subcategory_id" class="form-control">
                                    <option value="">Seleccione</option>
                                    {{-- @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach --}}
                                </select>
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
        let subcategory_id = document.querySelector('#subcategory_id');
        let choices = new Choices(subcategory_id);

        let editSubcategory_id = document.querySelector('#edit_subcategory_id');
        let editChoices = new Choices(editSubcategory_id);

        let filter_subcategory_id = document.querySelector('#filter_subcategory_id');
        let choices_filter_subcategory_id = new Choices(filter_subcategory_id);

        $(document).ready(function() {

            $.switcher();

            $('#clear_category_id').click(function() {
                $('#filter_category_id').val('');
                $('#filter_subcategory_id').val('');
                getContent();

            });


            $('#filter_category_id').change(function() {
                let category_id = $('#filter_category_id').val();
                $.get({
                    url: window.location.origin + "/subcategory/get/" + category_id,
                    success: function(data) {

                        let options = [{
                            value: '',
                            label: 'Seleccione',
                            selected: true,
                            disabled: false
                        }];
                        $.each(data, function(i, item) {

                            options.push({
                                value: item.id,
                                label: item.name,
                                disabled: false
                            });

                        });
                        choices_filter_subcategory_id.clearChoices();
                        choices_filter_subcategory_id.setChoices(options);


                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i, item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })
                getContent();
            });

            $('#filter_subcategory_id').change(function() {
                getContent();
            });


            $('.table').DataTable({
                language: {
                    emptyTable: "No hay datos disponibles en la tabla"
                }
            });

            function getContent() {
                let query = 0;
                let subcategory_id = 0;
                if ($('#filter_category_id').val() != '') {

                    query = $('#filter_category_id').val();
                }
                if ($('#filter_subcategory_id').val() != '' && $('#filter_subcategory_id').val() != null) {
                    subcategory_id = $('#filter_subcategory_id').val();
                }
                $.get({
                    url: window.location.origin + "/student/data/" + query + '/' + subcategory_id,
                    success: function(data) {
                        $('#content').empty();
                        $('#pagination').empty();
                        $('#content').append(data[0])
                        $('#pagination').append(data[1])
                        /* toastr.success(
                            'El registro se a completado exitosamente.',
                            'Exito!'); */
                        $('#content #studentTable').DataTable({
                            ordering: true,
                            /* responsive: true, */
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
                /* $('#studentTable').DataTable().destroy();
                   let tavle = $('#studentTable').DataTable({
                    searching: true,
                        language: {
                            emptyTable: "No hay datos disponibles en la tabla"
                        }
                    }); */

                /* console.log(tavle); */
            }


            $("#state_id").select2({
                placeholder: 'Seleccione',
                width: '100%',
                dropdownParent: $("#createStudent"),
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
                dropdownParent: $("#createStudent"),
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

            $('#category_id').on('change', function() {
                let category_id = $(this).val();
                $.get({
                    url: window.location.origin + "/subcategory/get/" + category_id,
                    success: function(data) {

                        let options = [{
                            value: '',
                            label: 'Seleccione',
                            selected: true,
                            disabled: false
                        }];
                        $.each(data, function(i, item) {

                            options.push({
                                value: item.id,
                                label: item.name,
                                disabled: false
                            });

                        });
                        choices.clearChoices();
                        choices.setChoices(options);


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

            $('#edit_category_id').on('change', function() {
                let category_id = $(this).val();
                $.get({
                    url: window.location.origin + "/subcategory/get/" + category_id,
                    success: function(data) {

                        let options = [{
                            value: '',
                            label: 'Seleccione',
                            selected: true,
                            disabled: false
                        }];
                        $.each(data, function(i, item) {

                            options.push({
                                value: item.id,
                                label: item.name,
                                disabled: false
                            });

                        });
                        editChoices.clearChoices();
                        editChoices.setChoices(options);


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

            $('#createStudent').on('shown.bs.modal', function() {
                $('#createStudent #name').val('');
                $('#createStudent #last_name').val('');
                $('#createStudent #email').val('');
                $('#createStudent #cell_phone').val('');
                $('#createStudent #password').val('');
                $('#createStudent #image').val('');
                $('#createStudent #state_id').val('').trigger("change");
                $('#createStudent #gender_id').val('').trigger("change");
                $('#createStudent #category_id').val('');
                $('#createStudent .ui-switcher').attr('aria-checked', false);
                $('#createStudent #can_download').prop('checked', false);
            });

            $('#createStudent #createStudentForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this)[0];
                var data = new FormData(form);

                $('#createStudent').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/student/store",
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

                        $('#content #studentTable').append(
                            '<tr id="student_' + data[0].id + '">' +
                            '<td>' +
                            '<div class="d-flex align-items-center position-relative">' +
                            '<div class="avatar avatar-md">' +
                            '<img src="' + img +
                            '" class="rounded-circle imgStudent"alt="">' +
                            '</div>' +
                            '<div class="mb-0 ms-2">' +
                            '<h6 class="mb-0"><a href="#" class="stretched-link nameStudent">' +
                            data[0].full_name + ' </a></h6>' +
                            '</div></div></td>' +
                            '<td>29 Aug 2021</td>' +
                            '<td class="text-center text-sm-start">' +
                            '<div class="overflow-hidden">' +
                            '<h6 class="mb-0">85%</h6>' +
                            '<div class="progress progress-sm bg-primary bg-opacity-10">' +
                            '<div class="progress-bar bg-primary aos" role="progressbar" data-aos="slide-right"' +
                            'data-aos-delay="200" data-aos-duration="1000" data-aos-easing="ease-in-out"' +
                            'style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</td>' +
                            '<td>15</td>' +
                            '<td><a href="#" class="btn btn-info-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip" data-bs-placement="top" title="Message"><i class="bi bi-envelope"></i></a>' +
                            '<a href="#" class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar" onclick="editStudent(' +
                            data[0].id + ')"><i class="bi bi-pencil-square"></i> </a>' +
                            '<button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" onclick="deleteStudent(' +
                            data[0].id +
                            ')"> <i class="bi bi-trash"></i> </button> </td> </tr>'
                        );
                        $('#content #nav-preview-tab-1').append(`
                        
                        <div class="col-md-6 col-xxl-4" id="cardStudent_${data[0].id}">
                <div class="card bg-transparent border h-100">
                    <div
                        class="card-header bg-transparent border-bottom d-flex align-items-sm-center justify-content-between">
                        <div class="d-sm-flex align-items-center">
                            <!-- Avatar -->
                            <div class="avatar avatar-md flex-shrink-0">
                                <img class="avatar-img rounded-circle imgStudent"
                                    src="${img}"
                                    alt="avatar">
                            </div>
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h5 class="mb-0"><a href="#" class="nameStudent">${data[0].name} ${data[0].last_name}</a></h5>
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
                                <li><button class="dropdown-item" onclick="editStudent(${data[0].id})"><i
                                            class="bi bi-pencil-square fa-fw me-2"></i>Edit</button></li>
                                <li><button class="dropdown-item" onclick="deleteStudent(${data[0].id})" ><i
                                            class="bi bi-trash fa-fw me-2"></i>Remove</button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-md bg-orange bg-opacity-10 text-orange rounded-circle flex-shrink-0">
                                    <i class="fas fa-user-graduate fa-fw"></i>
                                </div>
                                <h6 class="mb-0 ms-2 fw-light">Total Students</h6>
                            </div>
                            <span class="mb-0 fw-bold">5,354</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="icon-md bg-purple bg-opacity-10 text-purple rounded-circle flex-shrink-0">
                                    <i class="fas fa-book fa-fw"></i>
                                </div>
                                <h6 class="mb-0 ms-2 fw-light">Total Courses</h6>
                            </div>
                            <span class="mb-0 fw-bold">15</span>
                        </div>
                        <!-- Progress -->
                        <div class="overflow-hidden">
                            <h6 class="mb-0">85%</h6>
                            <div class="progress progress-sm bg-primary bg-opacity-10">
                                <div class="progress-bar bg-primary aos" role="progressbar" data-aos="slide-right"
                                    data-aos-delay="200" data-aos-duration="1000" data-aos-easing="ease-in-out"
                                    style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Card footer -->
									<div class="card-footer bg-transparent border-top">
										<div class="d-sm-flex justify-content-between align-items-center">
											<!-- Rating star -->
											<h6 class="mb-2 mb-sm-0">
												<i class="bi bi-calendar fa-fw text-orange me-2"></i><span class="text-body">Join at:</span> 29 Aug 2021
											</h6>
											<!-- Buttons -->
											<div class="text-end text-primary-hover">
												<a href="#" class="btn btn-link text-body p-0 mb-0 me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Message" aria-label="Message">
													<i class="bi bi-envelope-fill"></i>
												</a>
												<a href="#" class="btn btn-link text-body p-0 mb-0" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Block" aria-label="Block">
													<i class="fas fa-ban"></i>
												</a>
											</div>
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



            /* editando Studentes */

            $("#edit_state_id").select2({
                placeholder: 'Seleccione',
                width: '100%',
                dropdownParent: $("#editStudent"),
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
                dropdownParent: $("#editStudent"),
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

            $('#editStudent').on('hide.bs.modal', function() {
                $('#editStudent #user_id').val('');
                $('#editStudent #edit_name').val('');
                $('#editStudent #edit_last_name').val('');
                $('#editStudent #edit_email').val('');
                $('#editStudent #edit_cell_phone').val('');
                $('#editStudent #edit_password').val('');
                $('#editStudent #edit_image').val('');
                $('#editStudent #edit_state_id').val('').trigger("change");
                $('#editStudent #edit_gender_id').val('').trigger("change");
                $('#editStudent #edit_category_id').val('');
                $('#editStudent #edit_can_download').attr('checked', true);
                $('#editStudent .ui-switcher').prop('aria-checked', false);
            });


            editStudent = function(id) {
                $.get({
                    url: window.location.origin + "/student/show/" + id,
                    success: function(data) {
                        let modal = $('#editStudent').modal('show');

                        modal.find('#user_id').val(data[0].id);
                        modal.find('#edit_name').val(data[0].name);
                        modal.find('#edit_last_name').val(data[0].last_name);
                        modal.find('#edit_email').val(data[0].email);
                        modal.find('#edit_cell_phone').val(data[0].cell_phone);
                        modal.find('#edit_state_id').append('<option value="' + data[1].id + '">' +
                            data[1].name + '</option>').trigger('change');
                        if (data[2] != null) {
                            modal.find('#edit_gender_id').append('<option value="' + data[2].id +
                                '" selected="selected">' +
                                data[2].name + '</option>').trigger('change');
                        }

                        if (data[0].can_download == 1) {

                            modal.find('.ui-switcher').attr('aria-checked', true);
                            modal.find('#edit_can_download').attr('checked', true);
                        } else {
                            modal.find('.ui-switcher').prop('aria-checked', false);
                            modal.find('#edit_can_download').prop('checked', false);
                        }

                        modal.find('#edit_category_id').val(data[0].category_id);
                        let category_id = data[0].category_id;
                        let subcategory_id = data[0].subcategory_id;
                        $.get({
                            url: window.location.origin + "/subcategory/get/" + category_id,
                            success: function(data) {

                                let options = [{
                                    value: '',
                                    label: 'Seleccione',
                                    selected: false,
                                    disabled: false
                                }];
                                $.each(data, function(i, item) {
                                    console.log(subcategory_id, item
                                        .id);

                                    options.push({
                                        value: item.id,
                                        label: item.name,
                                        disabled: false,
                                        selected: subcategory_id == item
                                            .id ? true : false,
                                    });

                                });
                                editChoices.clearChoices();
                                editChoices.setChoices(options);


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
                })

            };


            $('#editStudent #editStudentForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this)[0];
                var data = new FormData(form);
                let id = $('#editStudent #user_id').val();
                $('#editStudent').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/student/update/" + id,
                    type: 'POST',
                    enctype: 'multipart/form-data',
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(data) {
                        let row = $('#content #studentTable > tbody').find('#student_' +
                            data[0].id);
                        let rowCard = $('#content').find('#cardStudent_' +
                            data[0].id);

                        /* .attr('src', srcVideo) */
                        let img = row.find('.imgStudent');
                        let name = row.find('.nameStudent');
                        let state = row.find('.td-state');


                        let imgCard = rowCard.find('.imgStudent');
                        let nameCard = rowCard.find('.nameStudent');

                        if (data[3] == null) {
                            img.attr('src', window.location.origin + "/images/user.jpg");
                            imgCard.attr('src', window.location.origin + "/images/user.jpg");
                        } else {
                            img.attr('src', window.location.origin + "/profile/" + data[3]
                                .image);
                            imgCard.attr('src', window.location.origin + "/profile/" + data[3]
                                .image);
                        }
                        if (data[0].state_id == 1) {
                            state.html(
                                '<span class="badge bg-success bg-opacity-15 text-success"> Activo</span>'
                            );

                        } else {
                            state.html(
                                '<span class="badge bg-danger bg-opacity-15 text-danger">Inactivo</span>'
                            );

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

            deleteStudent = function(id) {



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
                        let url = window.location.origin + "/student/destroy/" + id;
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

                                $('#content #studentTable tbody #student_' + data.id)
                                    .remove();
                                $('#content #nav-preview-tab-1 #cardStudent_' + data.id)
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
