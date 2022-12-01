@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Cursos - Crear</title>
@endsection
@section('content')
    <section class="py-0 bg-blue h-100px align-items-center d-flex h-200px rounded-0"
        style="background:url({{ asset('images/pattern/04.png') }}) no-repeat center center; background-size:cover;">
        <!-- Main banner background image -->
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <!-- Title -->
                    <h1 class="text-white">Crear un Nuevo Curso</h1>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container">

            <div class="card bg-transparent border rounded-3 mb-5">
                {{-- @php
                    dd($errors);
                @endphp --}}
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> {{ $error }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endforeach
                @endif

                <!-- Card body START -->
                <div class="card-body">
                    <!-- Step content START -->
                    <div class="bs-stepper-content">
                        <form method="POST" action="{{ route('course.store') }}" enctype="multipart/form-data" id="courseForm">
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
                                            placeholder="Nombre del curso" required>
                                    </div>

                                    <!-- Short description -->
                                    <div class="col-12">
                                        <label class="form-label">Descripcion Corta</label>
                                        <textarea class="form-control" name="short_detail" id="short_detail" rows="2" placeholder="Descripcion Corta"
                                            required></textarea>
                                    </div>

                                    <!-- Short description -->
                                    <div class="col-12">
                                        <label class="form-label">Requerimientos</label>
                                        <textarea class="form-control" name="requirements" id="requirements" rows="2" placeholder="Descripcion Corta"
                                            required></textarea>
                                    </div>

                                    <!-- Course isntructor -->
                                    <div class="col-md-6">
                                        <label class="form-label">Instructor</label>
                                        <select name="user_id" id="user_id"
                                            class="form-select js-choice border-0 z-index-9 bg-transparent"
                                            aria-label=".form-select-sm" data-search-enabled="true" required>
                                            <option>Seleccione</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">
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
                                                <option value="{{ $state->id }}">{{ $state->name }}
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
                                                <option value="{{ $category->id }}">{{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Course subcategory -->
                                    <div class="col-md-6">
                                        <label class="form-label">Subcategoria</label>
                                        <select name="subcategory_id" id="subcategory_id"
                                            class="form-select border-0 z-index-9 bg-transparent"
                                            aria-label=".form-select-sm" required>
                                            <option>Seleccione</option>
                                            {{-- @foreach ($subcategories as $subcategory)
                                                <option value="{{ $subcategory->id }}">{{ $subcategory->name }}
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
                                                <option value="{{ $language->id }}">{{ $language->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-6">
                                        <label class="form-label">Imagen</label>
                                        <span>
                                            <input class="form-control" type="file" name="image" id="image"
                                                accept="image/gif, image/jpeg, image/png" required />
                                        </span>
                                        </label>
                                    </div>

                                    <!-- Switch -->
                                    <div class="col-md-6 d-flex align-items-center justify-content-start mt-5">
                                        <div class="form-check form-switch form-check-md">
                                            <input name="includes_certificate" class="form-check-input" type="checkbox"
                                                id="includes_certificate">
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

                                        </div>

                                        <!-- Step 1 button -->
                                        <div class="d-flex justify-content-end mt-3">
                                            <button type="submit" class="btn btn-primary next-btn mb-0">Guardar</button>
                                        </div>
                                    </div>
                                    <!-- Basic information START -->
                                </div>
                                <!-- Step 1 content END -->

                        </form>
                    </div>
                </div>
                <!-- Card body END -->
            </div>
        </div>
    </section>
    <!-- =======================
                                                                                                                                                                                                                                    Steps END -->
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


        /*  var stepperFormEl = document.querySelector('#stepper');

                                // START: 22 Stepper
                                let stepper = function() {
                                    var stp = e.select('#stepper');
                                    if (e.isVariableDefined(stp)) {
                                        var nxtBtn = document.querySelectorAll('.next-btn');
                                        var prvBtn = document.querySelectorAll('.prev-btn');

                                        var stepper = new Stepper(stepperFormEl, {
                                            linear: false,
                                            animation: true
                                        });

                                        nxtBtn.forEach(function(button) {
                                            button.addEventListener("click", () => {
                                                stepper.next()
                                            })
                                        });

                                        /* 'state_id',
                                        'category_id',
                                        'subcategory_id',
                                        'user_id',
                                        'language_id',
                                        'title',
                                        'short_detail',
                                        'requirements',
                                        'detail', *
                                        prvBtn.forEach(function(button) {
                                            button.addEventListener("click", () => {
                                                stepper.previous()
                                            })
                                        });
                                    }
                                }
                                // END: Stepper

                         */

        $(document).ready(function() {


           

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

        })
    </script>
@endsection
