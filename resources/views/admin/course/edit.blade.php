@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Cursos - Crear</title>
@endsection
@section('content')
    <div class="card bg-transparent">
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {{ $error }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endforeach
        @endif
        @if (session('success'))
            <div class="alert alert-success">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Exito!</strong> {{ $success }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        <!-- Card header START -->
        <div class="card-header bg-transparent border-bottom px-0">
            <!-- Search and select START -->
            <div class="row g-3 align-items-center justify-content-between">

                <!-- Search bar -->
                <div class="col-md-8">
                    <h1 class="h3 mb-2 mb-sm-0">{{ $course->title }}</h1>
                    {{-- <form class="rounded position-relative">
                        <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search">
                        <button
                            class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                            type="submit">
                            <i class="fas fa-search fs-6 "></i>
                        </button>
                    </form> --}}
                </div>

                <!-- Tab button -->
                <div class="col-md-3">
                    <!-- Tabs START -->
                    <ul class="list-inline mb-0 nav nav-pills nav-pill-dark-soft border-0 justify-content-end"
                        id="pills-tab" role="tablist">
                        <!-- Grid tab -->
                        <li class="nav-item">
                            <a href="#course-tab" class="nav-link mb-0 me-2 active" data-bs-toggle="tab"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Curso">
                                <i class="fas fa-fw fa-book"></i>
                            </a>
                        </li>
                        <!-- List tab -->
                        <li class="nav-item">
                            <a href="#chapter-tab" class="nav-link mb-0 me-2" data-bs-toggle="tab" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Capitulos">
                                <i class="fas fa-fw fa-book-open"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#chapter-tab" class="nav-link mb-0" data-bs-toggle="tab" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Clases">
                                <i class="fas fa-fw fa-list-ul"></i>
                            </a>
                        </li>
                    </ul>
                    <!-- Tabs end -->
                </div>
            </div>
            <!-- Search and select END -->
        </div>
        <!-- Card header END -->

        <!-- Card body START -->
        <div class="card-body px-0">

            <!-- Tabs content START -->
            <div class="tab-content">

                <!-- Tabs content item START -->
                <div class="tab-pane fade show active" id="course-tab">
                    <div class="bs-stepper-content">
                        <form method="POST" action="{{ route('course.update', $course->id) }}" id="courseForm">
                            <textarea name="detail" style="display:none" id="detailCourse"></textarea>
                            @csrf
                            <!-- Step 1 content START -->
                            <div class="content">
                                <!-- Title -->
                                <h4>Detalles del Curso </h4>

                                <hr> <!-- Divider -->

                                <!-- Basic information START -->
                                <div class="row g-4">
                                    <!-- Course title -->
                                    <div class="col-12">
                                        <label class="form-label">Titulo</label>
                                        <input class="form-control" name="title" id="title" type="text"
                                            placeholder="Nombre del curso" value="{{ $course->title }}" required>
                                    </div>

                                    <!-- Short description -->
                                    <div class="col-12">
                                        <label class="form-label">Descripcion Corta</label>
                                        <textarea class="form-control" name="short_detail" id="short_detail" rows="2" placeholder="Descripcion Corta"
                                            required>{{ $course->short_detail }}</textarea>
                                    </div>

                                    <!-- Short description -->
                                    <div class="col-12">
                                        <label class="form-label">Requerimientos</label>
                                        <textarea class="form-control" name="requirements" id="requirements" rows="2" placeholder="Descripcion Corta"
                                            required>{{ $course->requirements }}</textarea>
                                    </div>

                                    <!-- Course isntructor -->
                                    <div class="col-md-6">
                                        <label class="form-label">Instructor</label>
                                        <select name="user_id" id="user_id"
                                            class="form-select js-choice border-0 z-index-9 bg-transparent"
                                            aria-label=".form-select-sm" data-search-enabled="true" required>
                                            <option>Seleccione</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ $course->user_id == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name . ' ' . $user->last_name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <!-- Course state -->
                                    <div class="col-md-6">
                                        <label class="form-label">Estado</label>
                                        <select name="state_id" id="state_id"
                                            class="form-select js-choice border-0 z-index-9 bg-transparent"
                                            aria-label=".form-select-sm" data-search-enabled="true" required>
                                            <option>Seleccione</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->id }}"
                                                    {{ $course->state_id == $state->id ? 'selected' : '' }}>
                                                    {{ $state->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Course category -->
                                    <div class="col-md-6">
                                        <label class="form-label">Categoria</label>
                                        <select name="category_id" id="category_id"
                                            class="form-select js-choice border-0 z-index-9 bg-transparent"
                                            aria-label=".form-select-sm" data-search-enabled="true" required>
                                            <option>Seleccione</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ $course->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Course subcategory -->
                                    <div class="col-md-6">
                                        <input type="hidden" class="subcategory_id"
                                            value="{{ $course->subcategory_id }}">
                                        <label class="form-label">Subcategoria</label>
                                        <select name="subcategory_id" id="subcategory_id"
                                            class="form-select border-0 z-index-9 bg-transparent"
                                            aria-label=".form-select-sm" data-search-enabled="true" required>
                                            <option>Seleccione</option>
                                            {{-- @foreach ($subcategories as $subcategory)
                                                <option value="{{ $subcategory->id }}"
                                                    {{ $course->subcategory_id == $subcategory->id ? 'selected' : '' }}>
                                                    {{ $subcategory->name }}
                                                </option>
                                            @endforeach --}}
                                        </select>
                                    </div>

                                    <!-- Language -->
                                    <div class="col-md-6">
                                        <label class="form-label">Lenguaje</label>
                                        <select id="lenguage_id" name="language_id"
                                            class="form-select js-choice border-0 z-index-9 bg-transparent"
                                            aria-label=".form-select-sm" data-remove-item-button="true" required>
                                            <option>Seleccione</option>
                                            @foreach ($languages as $language)
                                                <option value="{{ $language->id }}"
                                                    {{ $course->language_id == $language->id ? 'selected' : '' }}>
                                                    {{ $language->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-6">
                                        <label class="form-label">Imagen</label>
                                        <span>
                                            <input class="form-control" type="file" name="image" id="image"
                                                accept="image/gif, image/jpeg, image/png" />
                                        </span>
                                        </label>
                                    </div>

                                    <div class="col-md-6 d-flex align-items-center justify-content-start mt-5">
                                        <div class="form-check form-switch form-check-md">
                                            <input name="includes_certificate" class="form-check-input" type="checkbox"
                                                id="includes_certificate"
                                                {{ $course->includes_certificate == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="includes_certificate">Incluye
                                                certificado</label>
                                        </div>
                                    </div>

                                    <!-- Course description -->
                                    <div class="col-12">
                                        <label class="form-label">Detalle</label>
                                        <!-- Editor toolbar -->
                                        <div class="bg-light border border-bottom-0 rounded-top py-3" id="quilltoolbar">
                                            <span class="ql-formats">
                                                <select class="ql-size"></select>
                                            </span>
                                            <span class="ql-formats">
                                                <button class="ql-bold"></button>
                                                <button class="ql-italic"></button>
                                                <button class="ql-underline"></button>
                                                <button class="ql-strike"></button>
                                            </span>
                                            <span class="ql-formats">
                                                <select class="ql-color"></select>
                                                <select class="ql-background"></select>
                                            </span>
                                            <span class="ql-formats">
                                                <button class="ql-code-block"></button>
                                            </span>
                                            <span class="ql-formats">
                                                <button class="ql-list" value="ordered"></button>
                                                <button class="ql-list" value="bullet"></button>
                                                <button class="ql-indent" value="-1"></button>
                                                <button class="ql-indent" value="+1"></button>
                                            </span>
                                            <span class="ql-formats">
                                                <button class="ql-link"></button>
                                                <button class="ql-image"></button>
                                            </span>
                                            <span class="ql-formats">
                                                <button class="ql-clean"></button>
                                            </span>
                                        </div>

                                        <!-- Main toolbar -->
                                        <div class="bg-body border rounded-bottom h-400px overflow-hidden"
                                            id="quilleditor">
                                            {!! json_decode($course->detail) !!}
                                        </div>

                                        <!-- Step 1 button -->
                                        <div class="d-flex justify-content-end mt-3">
                                            <button type="submit"
                                                class="btn btn-primary next-btn mb-0">actualizar</button>
                                        </div>
                                    </div>
                                    <!-- Basic information START -->
                                </div>
                                <!-- Step 1 content END -->
                            </div>

                        </form>
                    </div>
                </div>
                <!-- Tabs content item END -->

                <!-- Tabs content item START -->
                <div class="tab-pane fade" id="chapter-tab">

                    <div class="card-header bg-light border-bottom">
                        <!-- Search and select START -->
                        <div class="row g-3 align-items-center justify-content-between">
                            <!-- Search bar -->
                            <div class="col-md-8">
                                <form class="rounded position-relative" id="searchFormChapter">
                                    <input class="form-control bg-body" type="search" placeholder="Search"
                                        id="searchChapter" aria-label="Search">
                                    <button
                                        class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                                        type="submit">
                                        <i class="fas fa-search fs-6 "></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Select option -->
                            <div class="col-md-1">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#createChapter">Crear</button>
                            </div>
                        </div>
                        <!-- Search and select END -->
                    </div>
                    <div class="card-body px-0">
                        <div class="table-chapter table-responsive border-0">

                        </div>
                    </div>
                    <div class="card-footer bg-transparent p-0 pagination-chapter">

                    </div>
                </div>
                <!-- Tabs content item END -->

            </div>
            <!-- Tabs content END -->
        </div>
        <!-- Card body END -->
    </div>
    <div class="modal fade" id="createChapter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createChapterForm">
                <input type="hidden" name="course_id" value="{{ $course->id }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear capitulo</h1>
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
                                <select name="state_id" class="form-control" id="stateChapter_id">
                                    <option>Seleccione</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->name }}
                                        </option>
                                    @endforeach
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
    <div class="modal fade" id="editChapter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editChapterForm">
                <input type="hidden" name="id" id="chapter_id">
                <input type="hidden" name="course_id" id="course_id" value="{{ $course->id }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar capitulo</h1>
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
                                <label for="edit_last_name" class="form-label">position *</label>
                                <input type="number" min="1" name="position" class="form-control"
                                    placeholder="123" id="edit_position" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="editStateChapter_id" required>
                                    <option>Seleccione</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->name }}
                                        </option>
                                    @endforeach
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
@endsection

@section('script')
    <script>
        // START: 21 Quill Editor
        let quill = new Quill('#quilleditor', {
            modules: {
                toolbar: '#quilltoolbar'
            },
            theme: 'snow'
        });

        let subcategory_id = document.querySelector('#subcategory_id');
        let choices = new Choices(subcategory_id);

        let state_id = document.querySelector('#createChapter #stateChapter_id');
        let choicesState = new Choices(state_id);

        let editState_id = document.querySelector('#editChapter #editStateChapter_id');

        let choicesEditState = new Choices(editState_id);

        let getSubcategories = function() {
            let category_id = $('#category_id').val();
            $.get({
                url: window.location.origin + "/subcategory/get/" + category_id,
                success: function(data) {

                    let subcategory_id = $('.subcategory_id').val();
                    let options = [{
                        value: '',
                        label: 'Seleccione',

                        disabled: false
                    }];
                    $.each(data, function(i, item) {

                        options.push({
                            value: item.id,
                            label: item.name,
                            selected: item.id == subcategory_id ? true : false,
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
        }

        $(document).ready(function() {

            //funciones para editar los datos del curso



            getSubcategories()

            $('#category_id').on('change', function() {
                getSubcategories()
            })

            $('#courseForm').on('submit', function(e) {
                if ($('#user_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar un instructor.',
                        'error!');
                }

                if ($('#state_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar un estado.',
                        'error!');
                }

                if ($('#category_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar una categoria.',
                        'error!');
                }
                if ($('#subcategory_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar un subcategoria.',
                        'error!');
                }
                if ($('#language_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar un lenguaje.',
                        'error!');
                }

                if (quill.getLength() == 1) {

                    e.preventDefault();
                    toastr.error(
                        'Debe agregar un detalle.',
                        'error!');
                } else {
                    $('#detailCourse').val(quill.container.innerHTML);
                }

            });
            // cierre funciones para editar los datos del curso

            //funciones de capitulos


            function getChapterContent() {
                let query = $('#searchChapter').val();
                $.get({
                    url: window.location.origin + "/chapter/data/" + query,
                    success: function(data) {
                        $('.table-chapter').empty();
                        $('.pagination-chapter').empty();
                        $('.table-chapter').append(data[0])
                        $('.pagination-chapter').append(data[1])
                        /* toastr.success(
                            'El registro se a completado exitosamente.',
                            'Exito!'); */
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

            getChapterContent();

            $('#searchFormChapter').on('submit', function(e) {
                e.preventDefault()
                getChapterContent();
            });

            $(document).on('click', '.pagination-chapter .pagination a', function(e) {
                e.preventDefault();
                let query = $('#searchChapter').val();
                let page = $(this).attr('href').split('page=')[1];
                $.ajax({
                    url: window.location.origin + "/chapter/data/" + query,
                    data: {
                        page: page
                    },
                    success: function(data) {
                        $('.table-chapter').empty();
                        $('.pagination-chapter').empty();
                        $('.table-chapter').append(data[0])
                        $('.pagination-chapter').append(data[1])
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

            $('#createChapter').on('shown.bs.modal', function() {
                $('#createChapter #name').val('');
                choicesState.setChoiceByValue('Seleccione');

            });

            $('#createChapter #createChapterForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this).serialize();
                $('#createChapter').modal('hide');

                if ($('#createChapter #stateChapter_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar un estado.',
                        'error!');
                } else {

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: window.location.origin + "/chapter/store",
                        type: 'POST',
                        data: form,
                        success: function(data) {
                            getChapterContent();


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

            editChapter = function(id) {
                $.get({
                    url: window.location.origin + "/chapter/show/" + id,
                    success: function(data) {
                        let modal = $('#editChapter').modal('show');
                        let state_id = data[0].state_id;
                        modal.find('#chapter_id').val(data[0].id);
                        modal.find('#edit_name').val(data[0].name);
                        modal.find('#edit_position').val(data[0].position);
                        choicesEditState.setChoiceByValue(state_id.toString());
                    }
                })

            };


            $('#editChapter #editChapterForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this).serialize();
                let id = $('#editChapter #chapter_id').val();
                $('#editChapter').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/chapter/update/" + id,
                    type: 'POST',
                    data: form,
                    success: function(data) {
                        getChapterContent();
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

            deleteChapter = function(id) {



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
                        let url = window.location.origin + "/chapter/destroy/" + id;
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

                                getChapterContent();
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
            // cierre funciones de capitulos
        })
    </script>
@endsection
