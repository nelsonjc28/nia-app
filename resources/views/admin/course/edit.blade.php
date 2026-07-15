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
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Exito!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Card header START -->
        <div class="card-header bg-transparent border-bottom px-0">
            <!-- Search and select START -->
            <div class="row g-3 align-items-center justify-content-between">

                <!-- Search bar -->
                <div class="col-md-8">
                    <h1 class="h3 mb-2 mb-sm-0"> {{ $course->title }} </h1>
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
                            <a href="#course-tab" class="nav-link mb-0 me-2" data-bs-toggle="tab" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Curso">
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
                            <a href="#lesson-tab" class="nav-link mb-0  active" data-bs-toggle="tab"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Clases">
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
                <div class="tab-pane fade" id="course-tab">
                    <div class="bs-stepper-content">
                        <form method="POST" action="{{ route('course.update', $course->id) }}" id="courseForm"
                            enctype="multipart/form-data">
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
                                    @if (Auth::user()->role_id == 1)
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
                                    @endif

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
                                        <textarea class="form-control" name="detail" id="detail" rows="5" placeholder="Descripcion Corta"
                                            required>{{ $course->detail }}</textarea>

                                        <!-- Step 1 button -->
                                        <div class="d-flex justify-content-end mt-3">
                                            <button type="submit"
                                                class="btn btn-primary next-btn mb-0">Actualizar</button>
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
                                {{-- <form class="rounded position-relative" id="searchFormChapter">
                                    <input class="form-control bg-body" type="search" placeholder="Search"
                                        id="searchChapter" aria-label="Search">
                                    <button
                                        class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                                        type="submit">
                                        <i class="fas fa-search fs-6 "></i>
                                    </button> 
                                </form> --}}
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

                <!-- Tabs content item START -->
                <div class="tab-pane fade  show active" id="lesson-tab">

                    <div class="card-header bg-light border-bottom">
                        <!-- Search and select START -->
                        <div class="row g-3 align-items-center justify-content-between">
                            <!-- Search bar -->
                            <div class="col-md-8">
                                {{-- <form class="rounded position-relative" id="searchFormLesson">
                                    <input class="form-control bg-body" type="search" placeholder="Search"
                                        id="searchLesson" aria-label="Search">
                                    <button
                                        class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                                        type="submit">
                                        <i class="fas fa-search fs-6 "></i>
                                    </button>
                                </form> --}}
                            </div>

                            <!-- Select option -->
                            <div class="col-md-3 d-flex justify-content-end">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#createLesson">Crear</button>
                                    <button type="button" class="btn btn-warning" title="Reordenar lecciones"
                                        onclick="reindexLessons()">
                                        <i class="bi bi-arrow-repeat"></i> Reordenar
                                    </button>
                                    <a type="button" class="btn btn-success" title="Vista de estudiante"
                                        href="{{ route('studentViewContent', $course->id) }}" target="_blank"><i
                                            class="bi bi-eye-fill"></i></a>
                                </div>
                            </div>

                        </div>
                        <!-- Search and select END -->
                    </div>
                    <div class="card-body px-0">
                        <div class="table-lesson table-responsive border-0">

                        </div>
                    </div>
                    <div class="card-footer bg-transparent p-0 pagination-lesson">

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

    <div class="modal fade" id="createLesson" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createLessonForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear clase</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Capitulo *</label>
                                <select name="chapter_id" class="form-control" id="chapterLesson_id">
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Titulo *</label>
                                <input type="text" name="title" class="form-control" placeholder="Nombre"
                                    id="titleLesson" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="stateLesson_id">
                                    <option>Seleccione</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}" {{ $state->id == 1 ? 'selected' : '' }}>
                                            {{ $state->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Tipo *</label>
                                <select name="lesson_type_id" class="form-control" id="lesson_type_id">
                                    <option>Seleccione</option>
                                    @foreach ($lessonTypes as $lessonType)
                                        <option value="{{ $lessonType->id }}">{{ $lessonType->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="videoDiv">
                                <div class="col-12 uploadVideo  mb-3">
                                    <input type="radio" name="checkVideo" id="checkVideo" value="video">
                                    <label class="form-label">Video</label>

                                    <input type="radio" name="checkVideo" id="checkUrl" value="url" checked>
                                    <label class="form-label">Url</label>

                                    <div id="inputVideo">
                                        <label class="form-label">Video</label>
                                        <span>
                                            <input class="form-control" type="file" name="video" id="video" />
                                        </span>
                                    </div>
                                    <div id="inputVideoUrl">
                                        <label class="form-label">Video url</label>
                                        <input class="form-control" type="text" name="video_url" id="video_url" />
                                    </div>
                                </div>

                            </div>
                            <div id="imageDiv">
                                <div class="col-12 uploadImage  mb-3">
                                    <input type="radio" name="checkImage" id="checkImage" value="image">
                                    <label class="form-label">Imagen</label>

                                    <input type="radio" name="checkImage" id="checkImageUrl" value="url" checked>
                                    <label class="form-label">Url</label>

                                    <div id="inputImage">
                                        <label class="form-label">Imagen</label>
                                        <span>
                                            <input class="form-control" type="file" name="Image" id="image" />
                                        </span>
                                    </div>
                                    <div id="inputImageUrl">
                                        <label class="form-label">Imagen url</label>
                                        <input class="form-control" type="text" name="image_url" id="image_url" />
                                    </div>
                                </div>

                            </div>
                            <div id="zipDiv">
                                <div class="col-12 uploadZip  mb-3">
                                    <input type="radio" name="checkZip" id="checkZip" value="Zip">
                                    <label class="form-label">Zip</label>

                                    <input type="radio" name="checkZip" id="checkZipUrl" value="url" checked>
                                    <label class="form-label">Url</label>

                                    <div id="inputZip">
                                        <label class="form-label">Zip</label>
                                        <span>
                                            <input class="form-control" type="file" name="zip" id="zip" />
                                        </span>
                                    </div>
                                    <div id="inputZipUrl">
                                        <label class="form-label">Zip url</label>
                                        <input class="form-control" type="text" name="zip_url" id="zip_url" />
                                    </div>
                                </div>
                            </div>
                            <div id="pdfDiv">
                                <div class="col-12 uploadPdf  mb-3">

                                    <input type="radio" name="checkPdf" id="checkPdfUrl" value="url" checked>
                                    <label class="form-label">Pdf restringido</label>

                                    <input type="radio" name="checkPdf" id="checkPdf" value="Pdf">
                                    <label class="form-label">Pdf sin restricción</label>
                                    <div id="inputPdf">
                                        <label class="form-label">Pdf sin restricción</label>
                                        <span>
                                            <input class="form-control" type="file" name="pdf" id="pdf" />
                                        </span>
                                    </div>
                                    <div id="inputPdfUrl">
                                        <label class="form-label">Pdf restringido</label>
                                        <input class="form-control" type="file" name="pdf_url" id="pdf_url" />
                                    </div>
                                </div>

                            </div>
                            <div id="activityDiv">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Actividad</label>
                                    <select name="activity_type_id" class="form-control" id="activity_type_id">

                                    </select>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Titulo de la actividad</label>
                                    <input name="activity_name" class="form-control" id="activity_name">
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Descripcion de la actividad</label>
                                    <textarea name="activity_description" class="form-control" id="activity_description"></textarea>
                                </div>

                                <div class="selectMultipleDiv row">
                                    <div class="col-6 mb-3">
                                        <div class="form-group mb-2">
                                            <label class="form-label">Pregunta</label>
                                            <textarea class="form-control" name="question" id="question" cols="10" rows="5" required></textarea>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Respuesta</label>
                                            <select name="response_type_id" class="form-control" id="response_type_id">
                                                <option>Seleccione</option>
                                                @foreach ($responseTypes as $type)
                                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="form-group mb-2">
                                            <label class="form-label">Opcion A</label>
                                            <input name="option_a" class="form-control" id="option_a">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Opcion B</label>
                                            <input name="option_b" class="form-control" id="option_b">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Opcion C</label>
                                            <input name="option_c" class="form-control" id="option_c">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Opcion D</label>
                                            <input name="option_d" class="form-control" id="option_d">
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div id="readDiv">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Lectura</label>
                                        <div id="editor">
                                        </div>
                                    
                                        <input type="hidden" name="content" id="read_content">
                                </div>

                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="state_id" class="form-label">Instrucciones *</label>
                                <textarea class="form-control" name="instructions" id="instructionLesson" cols="10" rows="3" required></textarea>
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
    <div class="modal modal-lg fade" id="edit_Lesson" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form id="edit_LessonForm">
                <input type="hidden" id="lesson_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar clase</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Capitulo *</label>
                                <select name="chapter_id" class="form-control" id="edit_chapterLesson_id">
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Titulo *</label>
                                <input type="text" name="title" class="form-control" placeholder="Nombre"
                                    id="edit_titleLesson" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Posicion *</label>
                                <input type="text" name="position" class="form-control" placeholder="Posicion"
                                    id="edit_positionLesson" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Estatus *</label>
                                <select name="state_id" class="form-control" id="edit_stateLesson_id">
                                    <option>Seleccione</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="state_id" class="form-label">Tipo *</label>
                                <select name="lesson_type_id" class="form-control" id="edit_lesson_type_id">
                                    <option>Seleccione</option>
                                    @foreach ($lessonTypes as $lessonType)
                                        <option value="{{ $lessonType->id }}">{{ $lessonType->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="edit_videoDiv">
                                <div class="col-12 uploadVideo  mb-3">
                                    <input type="radio" name="checkVideo" id="edit_checkVideo" value="video">
                                    <label class="form-label">Video</label>

                                    <input type="radio" name="checkVideo" id="edit_checkUrl" value="url" checked>
                                    <label class="form-label">Url</label>

                                    <div id="edit_inputVideo">
                                        <div class="form-group">
                                            <label class="form-label">Archivo guardado</label>
                                            <input class="form-control" type="text" id="edit_video_name" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Video</label>
                                            <span>
                                                <input class="form-control" type="file" name="video"
                                                    id="edit_video" />
                                            </span>
                                        </div>
                                    </div>
                                    <div id="edit_inputVideoUrl">
                                        <label class="form-label">Video url</label>
                                        <input class="form-control" type="text" name="video_url"
                                            id="edit_video_url" />
                                    </div>
                                </div>

                            </div>
                            <div id="edit_imageDiv">
                                <div class="col-12 uploadImage  mb-3">
                                    <input type="radio" name="checkImage" id="edit_checkImage" value="image">
                                    <label class="form-label">Imagen</label>

                                    <input type="radio" name="checkImage" id="edit_checkImageUrl" value="url"
                                        checked>
                                    <label class="form-label">Url</label>

                                    <div id="edit_inputImage">
                                        <div class="form-group">
                                            <label class="form-label">Archivo guardado</label>
                                            <input class="form-control" type="text" id="edit_image_name" readonly />
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Imagen</label>
                                            <span>
                                                <input class="form-control" type="file" name="Image"
                                                    id="edit_image" />
                                            </span>

                                        </div>
                                    </div>
                                    <div id="edit_inputImageUrl">
                                        <label class="form-label">Imagen url</label>
                                        <input class="form-control" type="text" name="image_url"
                                            id="edit_image_url" />
                                    </div>
                                </div>

                            </div>
                            <div id="edit_zipDiv">
                                <div class="col-12 edit_uploadZip  mb-3">
                                    <input type="radio" name="checkZip" id="edit_checkZip" value="Zip">
                                    <label class="form-label">Zip</label>

                                    <input type="radio" name="checkZip" id="edit_checkZipUrl" value="url" checked>
                                    <label class="form-label">Url</label>

                                    <div id="edit_inputZip">
                                        <div class="form-group">
                                            <label class="form-label">Archivo guardado</label>
                                            <input class="form-control" type="text" id="edit_zip_name" readonly />
                                        </div>
                                        <div class="form-group">

                                            <label class="form-label">Zip</label>
                                            <span>
                                                <input class="form-control" type="file" name="zip"
                                                    id="edit_zip" />
                                            </span>
                                        </div>
                                    </div>
                                    <div id="edit_inputZipUrl">
                                        <label class="form-label">Zip url</label>
                                        <input class="form-control" type="text" name="zip_url" id="edit_zip_url" />
                                    </div>
                                </div>
                            </div>
                            <div id="edit_pdfDiv">
                                <div class="col-12 uploadPdf  mb-3">
                                    <input type="radio" name="checkPdf" id="edit_checkPdfUrl" value="url" checked>
                                    <label class="form-label">Pdf restringido</label>

                                    <input type="radio" name="checkPdf" id="edit_checkPdf" value="Pdf">
                                    <label class="form-label">Pdf sin restricción</label>



                                    <div id="edit_inputPdf">
                                        <div class="form-group">
                                            <label class="form-label">Archivo guardado</label>
                                            <input class="form-control" type="text" id="edit_pdf_name" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Pdf sin restricción</label>

                                            <span>
                                                <input class="form-control" type="file" name="pdf"
                                                    id="edit_pdf" />
                                            </span>
                                        </div>
                                    </div>
                                    <div id="edit_inputPdfUrl">
                                        <div class="form-group">
                                            <label class="form-label">Archivo guardado</label>
                                            <input class="form-control" type="text" id="edit_pdf_url" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Pdf restringido</label>
                                            <span>
                                                <input class="form-control" type="file" name="pdf_url"
                                                    id="" />
                                            </span>
                                        </div>
                                        {{-- <label class="form-label">Pdf url</label>
                                        <input class="form-control" type="text" name="pdf_url" id="edit_pdf_url" /> --}}
                                    </div>
                                </div>

                            </div>
                            <div id="edit_activityDiv">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Actividad</label>
                                    <select name="activity_type_id" class="form-control" id="edit_activity_type_id">

                                    </select>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Titulo de la actividad</label>
                                    <input name="activity_name" class="form-control" id="edit_activity_name">
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Descripcion de la actividad</label>
                                    <textarea name="activity_description" class="form-control" id="edit_activity_description"></textarea>
                                </div>

                                <div class="edit_selectMultipleDiv row">
                                    <div class="col-md-12 d-flex justify-content-end">
                                        <button type="button" class="btn btn-primary" data-toggle="tooltip"
                                            data-placement="top" title="Agregar pregunta"
                                            onclick="showResponseModal()"><i class="bi bi-plus"></i></button>
                                    </div>

                                    <div class="col-md-12 table-responsive">
                                        <table id="tResponses"
                                            class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Pregunta</th>
                                                    <th scope="col">Respuesta</th>
                                                    <th scope="col">Op A</th>
                                                    <th scope="col">Op B</th>
                                                    <th scope="col">Op C</th>
                                                    <th scope="col">Op D</th>
                                                    <th scope="col">Acciones</th>
                                                </tr>

                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>

                                    {{-- <div class="col-6 mb-3">
                                        <div class="form-group mb-2">
                                            <label class="form-label">Pregunta</label>
                                            <textarea class="form-control" name="question" id="edit_question" cols="10" rows="5"></textarea>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Respuesta</label>
                                            <select name="response_type_id" class="form-control"
                                                id="edit_response_type_id">
                                                <option>Seleccione</option>
                                                @foreach ($responseTypes as $type)
                                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="form-group mb-2">
                                            <label class="form-label">Opcion A</label>
                                            <input name="option_a" class="form-control" id="edit_option_a">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Opcion B</label>
                                            <input name="option_b" class="form-control" id="edit_option_b">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Opcion C</label>
                                            <input name="option_c" class="form-control" id="edit_option_c">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Opcion D</label>
                                            <input name="option_d" class="form-control" id="edit_option_d">
                                        </div>
                                    </div> --}}
                                </div>

                            </div>
                            <div id="edit_readDiv">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Lectura</label>
                                    <div id="editor_edit">
                                    </div>
                                
                                    <input type="hidden" name="content" id="edit_read_content">
                                    
                                </div>

                            </div>
                            <div class="col-md-12 mb-3 mt-3">
                                <label for="state_id" class="form-label">Instrucciones *</label>
                                <textarea class="form-control" name="instructions" id="edit_instructionLesson" cols="10" rows="3"
                                    required></textarea>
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

    <div class="modal modal-lg fade" id="response" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form id="responseForm">
                <input type="hidden" name="response_id" id="response_id">
                <input type="hidden" name="activity_id" id="activity_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Preguntas</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-6 mb-3">
                                <div class="form-group mb-2">
                                    <label class="form-label">Pregunta</label>
                                    <textarea class="form-control" name="question" id="response_question" cols="10" rows="5"></textarea>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="form-label">Respuesta</label>
                                    <select name="response_type_id" class="form-control" id="response_response_type_id">
                                        <option>Seleccione</option>
                                        @foreach ($responseTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="form-group mb-2">
                                    <label class="form-label">Opcion A</label>
                                    <input name="option_a" class="form-control" id="response_option_a">
                                </div>
                                <div class="form-group mb-2">
                                    <label class="form-label">Opcion B</label>
                                    <input name="option_b" class="form-control" id="response_option_b">
                                </div>
                                <div class="form-group mb-2">
                                    <label class="form-label">Opcion C</label>
                                    <input name="option_c" class="form-control" id="response_option_c">
                                </div>
                                <div class="form-group mb-2">
                                    <label class="form-label">Opcion D</label>
                                    <input name="option_d" class="form-control" id="response_option_d">
                                </div>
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
<script src="https://unpkg.com/quill-delta-to-html/dist/quill-delta-to-html.min.js"></script>


    <script>

        let quill = new Quill('#editor', {
            theme: 'snow'
        });

        let quill_edit = new Quill('#editor_edit', {
            theme: 'snow'
        });

        let subcategory_id = document.querySelector('#subcategory_id');
        let choices = new Choices(subcategory_id);

        //chapters
        let state_id = document.querySelector('#createChapter #stateChapter_id');
        let choicesState = new Choices(state_id);

        let editState_id = document.querySelector('#editChapter #editStateChapter_id');
        let choicesEditState = new Choices(editState_id);

        //lessons
        let chapter_id = document.querySelector('#createLesson #chapterLesson_id');
        let choicesChapterlesson = new Choices(chapter_id,{ shouldSort: false,});

        let lessonType = document.querySelector('#createLesson #lesson_type_id');
        let choiceslessonType = new Choices(lessonType);

        let stateLessons_id = document.querySelector('#createLesson #stateLesson_id');
        let choicesStateLesson = new Choices(stateLessons_id);

        let activityTypeLessons_id = document.querySelector('#createLesson #activity_type_id');
        let choicesActivityTypeLesson = new Choices(activityTypeLessons_id);

        let response_type_id = document.querySelector('#createLesson #response_type_id');
        let choicesResponse_type_id = new Choices(response_type_id);

        //edit lesson
        let edit_chapter_id = document.querySelector('#edit_Lesson #edit_chapterLesson_id');
        let edit_choicesChapterlesson = new Choices(edit_chapter_id,{ shouldSort: false,});

        let edit_lessonType = document.querySelector('#edit_Lesson #edit_lesson_type_id');
        let edit_choiceslessonType = new Choices(edit_lessonType);

        let edit_stateLessons_id = document.querySelector('#edit_Lesson #edit_stateLesson_id');
        let edit_choicesStateLesson = new Choices(edit_stateLessons_id);

        let edit_activityTypeLessons_id = document.querySelector('#edit_Lesson #edit_activity_type_id');
        let edit_choicesActivityTypeLesson = new Choices(edit_activityTypeLessons_id);

        let edit_response_type_id = document.querySelector('#response #response_response_type_id');
        let edit_choicesResponse_type_id = new Choices(edit_response_type_id);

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

        /* let saveCourse = function() {
            console.log(quill.getContents())
            $('#courseDetail').val(quill.getContents());
          /*   $('#courseForm').submit(); *
        } */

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

                /* if (quill.getLength() == 1) {

                    e.preventDefault();
                    toastr.error(
                        'Debe agregar un detalle.',
                        'error!');
                } else {
                    $('#detailCourse').val(quill.container.innerHTML);
                } */

            });
            // cierre funciones para editar los datos del curso

            //funciones de capitulos


            function getChapterContent() {
                let query = null;
                let course_id = $('#editChapter #course_id').val();
                $.get({
                    url: window.location.origin + "/chapter/data/" + course_id + "/" + query,
                    success: function(data) {
                        $('.table-chapter').empty();
                        $('.pagination-chapter').empty();
                        $('.table-chapter').append(data[0])
                        $('.pagination-chapter').append(data[1])
                        $('.table-chapter #chapterTable').DataTable({
                            language: {
                                emptyTable: "No hay datos disponibles en la tabla"
                            }
                        });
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
                let query = null;
                let page = $(this).attr('href').split('page=')[1];
                let course_id = $('#editChapter #course_id').val();
                $.ajax({
                    url: window.location.origin + "/chapter/data/" + course_id + "/" + query,
                    data: {
                        page: page
                    },
                    success: function(data) {
                        $('.table-chapter').empty();
                        $('.pagination-chapter').empty();
                        $('.table-chapter').append(data[0])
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
                        getLessonContent();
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
                                getLessonContent();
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





            //funciones de clases
            function hiddenOptions() {
                $('#createLesson #videoDiv').hide();
                $('#createLesson #inputVideo').hide();

                $('#createLesson #imageDiv').hide();
                $('#createLesson #inputImage').hide();

                $('#createLesson #zipDiv').hide();
                $('#createLesson #inputZip').hide();

                $('#createLesson #pdfDiv').hide();
                $('#createLesson #inputPdf').hide();

                $('#createLesson #activityDiv').hide();
                $('#createLesson #readDiv').hide();

                $('#createLesson .selectMultipleDiv').hide();
            }
            hiddenOptions();



            function getLessonContent() {
                let query = null;
                let course_id = $('#editChapter #course_id').val();
                $.get({
                    url: window.location.origin + "/lesson/data/" + course_id + "/" + query,
                    success: function(data) {
                        $('.table-lesson').empty();
                        $('.pagination-lesson').empty();
                        $('.table-lesson').append(data[0])
                        $('.pagination-lesson').append(data[1])

                        var lesson_table = $('#lessonTable').DataTable({
                            language: {
                                emptyTable: "No hay datos disponibles en la tabla"
                            },
                            "stateSave": true,
                            "pageLength": 100,
                            "order": [
                                [0, 'asc']
                            ]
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

            getLessonContent();

            function getChapters(course_id) {

                $.get({
                    url: window.location.origin + "/chapter/get/chapters/" + course_id,
                    success: function(data) {
                        data = data.sort((a, b) => a.position - b.position)
                        let options = [];

                        $.each(data, function(i, item) {
                            let name = '';
                            if (typeof item.name === 'object') {
                                name = item.name.es;

                            } else {
                                name = item.name;
                            }

                            options.push({
                                value: item.id,
                                label: name,
                                disabled: false
                            });

                        });
                        options.push({
                            value: '',
                            label: 'Seleccione',
                            selected: true,
                            disabled: false
                        });
                        choicesChapterlesson.clearChoices();
                        choicesChapterlesson.setChoices(options);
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

            function getTypes() {
                $.get({
                    url: window.location.origin + "/activity/type/get/types",
                    success: function(data) {
                        let options = [];
                        $.each(data, function(i, item) {

                            options.push({
                                value: item.id,
                                label: item.name,
                                disabled: false
                            });

                        });
                        options.push({
                            value: '',
                            label: 'Seleccione',
                            selected: true,
                            disabled: false
                        });
                        choicesActivityTypeLesson.clearChoices();
                        choicesActivityTypeLesson.setChoices(options);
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

            function editGetTypes(id) {
                $.get({
                    url: window.location.origin + "/activity/type/get/types",
                    success: function(data) {
                        let options = [];
                        $.each(data, function(i, item) {

                            options.push({
                                value: item.id,
                                label: item.name,
                                selected: item.id == id ? true : false,
                                disabled: false
                            });

                        });
                        options.push({
                            value: '',
                            label: 'Seleccione',
                            disabled: false
                        });
                        edit_choicesActivityTypeLesson.clearChoices();
                        edit_choicesActivityTypeLesson.setChoices(options);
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

            function editGetChapters(course_id, chapter_id) {
                $.get({
                    url: window.location.origin + "/chapter/get/chapters/" + course_id,
                    success: function(data) {
                        let options = [];
                        let name = '';
                        data = data.sort((a, b) => a.position - b.position)

                        $.each(data, function(i, item) {

                            if (typeof item.name === 'object') {
                                name = item.name.es;
                            } else {
                                name = item.name;
                            }

                            options.push({
                                value: item.id,
                                label: name,
                                selected: item.id == chapter_id ? true : false,
                                disabled: false
                            });

                        });
                        options.push({
                            value: '',
                            label: 'Seleccione',

                            disabled: false
                        });
                        edit_choicesChapterlesson.clearChoices();
                        edit_choicesChapterlesson.setChoices(options);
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

            $('#searchFormLesson').on('submit', function(e) {
                e.preventDefault()
                getLessonContent();
            });

            $(document).on('click', '.pagination-lesson .pagination a', function(e) {
                e.preventDefault();
                let query = null;
                let page = $(this).attr('href').split('page=')[1];
                let course_id = $('#editChapter #course_id').val();
                $.ajax({
                    url: window.location.origin + "/lesson/data/" + course_id + "/" + query,
                    data: {
                        page: page
                    },
                    success: function(data) {
                        $('.table-lesson').empty();
                        $('.pagination-lesson').empty();
                        $('.table-lesson').append(data[0])
                        $('.pagination-lesson').append(data[1])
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

            $('#createLesson').on('shown.bs.modal', function() {
                $('#createLesson #titleLesson').val('');
                hiddenOptions();
                let course_id = $('#editChapter #course_id').val();
                getChapters(course_id);
                getTypes();

                $('#createLesson #instructionLesson').val('');
                choiceslessonType.setChoiceByValue('Seleccione');
                choicesStateLesson.setChoiceByValue();
                choicesActivityTypeLesson.setChoiceByValue('Seleccione');

                $('#createLesson .selectMultipleDiv').hide();
                $('#createLesson #question').prop('required', false);
                $('#createLesson #question').val('');
                $('#createLesson #option_a').prop('required', false);
                $('#createLesson #option_a').val('');
                $('#createLesson #option_b').prop('required', false);
                $('#createLesson #option_b').val('');
                $('#createLesson #option_c').prop('required', false);
                $('#createLesson #option_c').val('');
                $('#createLesson #option_d').prop('required', false);
                $('#createLesson #option_d').val('');

                $.get({
                    url: window.location.origin + "/lesson/last/lesson/" + course_id,
                    success: function(data) {
                        if (Object.keys(data).length != 0) {
                            choicesChapterlesson.setChoiceByValue(data.chapter_id)

                            choiceslessonType.setChoiceByValue(data.lesson_type_id
                                .toString());

                            let type = data.lesson_type_id
                                .toString();

                            if (type == 1) {
                                $('#createLesson #videoDiv').show();
                                $('#createLesson #inputVideoUrl').show();
                                $('#createLesson #inputVideo').hide();
                                $('#createLesson #video_url').attr('required', true);
                                $('#createLesson #video_url').val('');
                                $('#createLesson #video').prop('required', false);
                                $('#createLesson #video').val('');
                                $('input[name="checkVideo"][value="url"]').prop('checked',
                                    true);

                                //image hiiden
                                $('#createLesson #imageDiv').hide();
                                $('#createLesson #imageUrl').prop('required', false);
                                $('#createLesson #image').prop('required', false);

                                //zip hiiden
                                $('#createLesson #zipDiv').hide();
                                $('#createLesson #zipUrl').prop('required', false);
                                $('#createLesson #zip').prop('required', false);

                                //pdf hiiden
                                $('#createLesson #pdfDiv').hide();
                                $('#createLesson #pdfUrl').prop('required', false);
                                $('#createLesson #pdf').prop('required', false);

                                //lecture hiiden
                                $('#createLesson #readDiv').hide();

                                //activity
                                $('#createLesson #activityDiv').hide();
                                $('#createLesson #activity_name').prop('required', false);
                                $('#createLesson #activity_description').prop('required',
                                    false);
                                $('#createLesson #instructionLesson').prop('required', false);
                            } else if (type == 2) {
                                $('#createLesson #imageDiv').show();
                                $('#createLesson #inputImageUrl').show();
                                $('#createLesson #inputImage').hide();
                                $('#createLesson #imageUrl').attr('required', true);
                                $('#createLesson #imageUrl').val('');
                                $('#createLesson #image').prop('required', false);
                                $('#createLesson #image').val('');
                                $('input[name="checkImage"][value="url"]').prop('checked',
                                    true);

                                //video hidde
                                $('#createLesson #videoDiv').hide();
                                $('#createLesson #video_url').prop('required', false);
                                $('#createLesson #video').prop('required', false);

                                //zip hiiden
                                $('#createLesson #zipDiv').hide();
                                $('#createLesson #zipUrl').prop('required', false);
                                $('#createLesson #zip').prop('required', false);

                                //pdf hiiden
                                $('#createLesson #pdfDiv').hide();
                                $('#createLesson #pdfUrl').prop('required', false);
                                $('#createLesson #pdf').prop('required', false);

                                //lecture hiiden
                                $('#createLesson #readDiv').hide();

                                //activity
                                $('#createLesson #activityDiv').hide();
                                $('#createLesson #activity_name').prop('required', false);
                                $('#createLesson #activity_description').prop('required',
                                    false);
                                $('#createLesson #instructionLesson').prop('required', false);

                            } else if (type == 3) {
                                $('#createLesson #zipDiv').show();
                                $('#createLesson #inputZipUrl').show();
                                $('#createLesson #inputZip').hide();
                                $('#createLesson #zipUrl').attr('required', true);
                                $('#createLesson #zipUrl').val('');
                                $('#createLesson #zip').prop('required', false);
                                $('#createLesson #zip').val('');
                                $('input[name="checkZip"][value="url"]').prop('checked', true);

                                //image hiiden
                                $('#createLesson #imageDiv').hide();
                                $('#createLesson #imageUrl').prop('required', false);
                                $('#createLesson #image').prop('required', false);

                                //video hidde
                                $('#createLesson #videoDiv').hide();
                                $('#createLesson #video_url').prop('required', false);
                                $('#createLesson #video').prop('required', false);

                                //pdf hiiden
                                $('#createLesson #pdfDiv').hide();
                                $('#createLesson #pdfUrl').prop('required', false);
                                $('#createLesson #pdf').prop('required', false);

                                //lecture hiiden
                                $('#createLesson #readDiv').hide();

                                //activity
                                $('#createLesson #activityDiv').hide();
                                $('#createLesson #activity_name').prop('required', false);
                                $('#createLesson #activity_description').prop('required',
                                    false);
                                $('#createLesson #instructionLesson').prop('required', false);

                                //read 
                                $('#createLesson #read_content').prop('required', false);
                                $('#createLesson #read_content').val('');
                            } else if (type == 4) {
                                $('#createLesson #pdfDiv').show();
                                $('#createLesson #inputPdfUrl').show();
                                $('#createLesson #inputPdf').hide();
                                $('#createLesson #PdfUrl').attr('required', true);
                                $('#createLesson #PdfUrl').val('');
                                $('#createLesson #pdf').prop('required', false);
                                $('#createLesson #pdf').val('');
                                $('input[name="checkPdf"][value="url"]').prop('checked', true);

                                //image hiiden
                                $('#createLesson #imageDiv').hide();
                                $('#createLesson #imageUrl').prop('required', false);
                                $('#createLesson #image').prop('required', false);

                                //video hidde
                                $('#createLesson #videoDiv').hide();
                                $('#createLesson #video_url').prop('required', false);
                                $('#createLesson #video').prop('required', false);

                                //zip hiiden
                                $('#createLesson #zipDiv').hide();
                                $('#createLesson #zipUrl').prop('required', false);
                                $('#createLesson #zip').prop('required', false);


                                //lecture hiiden
                                $('#createLesson #readDiv').hide();

                                //activity
                                $('#createLesson #activityDiv').hide();
                                $('#createLesson #activity_name').prop('required', false);
                                $('#createLesson #activity_description').prop('required',
                                    false);
                                $('#createLesson #instructionLesson').prop('required', false);

                            } else if (type == 5) {
                                $('#createLesson #activityDiv').show();
                                $('#createLesson #activity_name').attr('required', true);
                                $('#createLesson #activity_name').val('');
                                $('#createLesson #activity_description').attr('required', true);
                                $('#createLesson #activity_description').val('');
                                $('#createLesson #instructionLesson').attr('required', true);
                                $('#createLesson #instructionLesson').val('');
                                choicesActivityTypeLesson.setChoiceByValue('Seleccione');


                                //image hiiden
                                $('#createLesson #imageDiv').hide();
                                $('#createLesson #imageUrl').prop('required', false);
                                $('#createLesson #image').prop('required', false);

                                //lecture hiiden
                                $('#createLesson #readDiv').hide();

                                //video hidde
                                $('#createLesson #videoDiv').hide();
                                $('#createLesson #video_url').prop('required', false);
                                $('#createLesson #video').prop('required', false);

                                //zip hiiden
                                $('#createLesson #zipDiv').hide();
                                $('#createLesson #zipUrl').prop('required', false);
                                $('#createLesson #zip').prop('required', false);

                                //pdf hiiden
                                $('#createLesson #pdfDiv').hide();
                                $('#createLesson #pdfUrl').prop('required', false);
                                $('#createLesson #pdf').prop('required', false);

                            } else if (type == 6) {
                                $('#createLesson #readDiv').show();
                                $('#createLesson #read_content').attr('required', true);
                                $('#createLesson #read_content').val('');
                                /*  $('#createLesson #activity_description').attr('required', true);
                                 $('#createLesson #activity_description').val('');
                                 $('#createLesson #instructionLesson').attr('required', true);
                                 $('#createLesson #instructionLesson').val('');
                                  */

                                //image hiiden
                                $('#createLesson #imageDiv').hide();
                                $('#createLesson #imageUrl').prop('required', false);
                                $('#createLesson #image').prop('required', false);

                                //video hidde
                                $('#createLesson #videoDiv').hide();
                                $('#createLesson #video_url').prop('required', false);
                                $('#createLesson #video').prop('required', false);

                                //activity
                                $('#createLesson #activityDiv').hide();
                                $('#createLesson #activity_name').prop('required', false);
                                $('#createLesson #activity_description').prop('required',
                                    false);
                                $('#createLesson #instructionLesson').prop('required', false);

                                //zip hiiden
                                $('#createLesson #zipDiv').hide();
                                $('#createLesson #zipUrl').prop('required', false);
                                $('#createLesson #zip').prop('required', false);

                                //pdf hiiden
                                $('#createLesson #pdfDiv').hide();
                                $('#createLesson #pdfUrl').prop('required', false);
                                $('#createLesson #pdf').prop('required', false);

                            }
                        }

                    }
                })


            });

            $('#createLesson #lesson_type_id').on('change', function() {
                let type = $(this).val();
                if (type == 1) {
                    $('#createLesson #videoDiv').show();
                    $('#createLesson #inputVideoUrl').show();
                    $('#createLesson #inputVideo').hide();
                    $('#createLesson #video_url').attr('required', true);
                    $('#createLesson #video_url').val('');
                    $('#createLesson #video').prop('required', false);
                    $('#createLesson #video').val('');
                    $('input[name="checkVideo"][value="url"]').prop('checked', true);

                    //image hiiden
                    $('#createLesson #imageDiv').hide();
                    $('#createLesson #imageUrl').prop('required', false);
                    $('#createLesson #image').prop('required', false);

                    //zip hiiden
                    $('#createLesson #zipDiv').hide();
                    $('#createLesson #zipUrl').prop('required', false);
                    $('#createLesson #zip').prop('required', false);

                    //pdf hiiden
                    $('#createLesson #pdfDiv').hide();
                    $('#createLesson #pdfUrl').prop('required', false);
                    $('#createLesson #pdf').prop('required', false);

                    //lecture hiiden
                    $('#createLesson #readDiv').hide();

                    //activity
                    $('#createLesson #activityDiv').hide();
                    $('#createLesson #activity_name').prop('required', false);
                    $('#createLesson #activity_description').prop('required', false);
                    $('#createLesson #instructionLesson').prop('required', false);
                } else if (type == 2) {
                    $('#createLesson #imageDiv').show();
                    $('#createLesson #inputImageUrl').show();
                    $('#createLesson #inputImage').hide();
                    $('#createLesson #imageUrl').attr('required', true);
                    $('#createLesson #imageUrl').val('');
                    $('#createLesson #image').prop('required', false);
                    $('#createLesson #image').val('');
                    $('input[name="checkImage"][value="url"]').prop('checked', true);

                    //video hidde
                    $('#createLesson #videoDiv').hide();
                    $('#createLesson #video_url').prop('required', false);
                    $('#createLesson #video').prop('required', false);

                    //zip hiiden
                    $('#createLesson #zipDiv').hide();
                    $('#createLesson #zipUrl').prop('required', false);
                    $('#createLesson #zip').prop('required', false);

                    //pdf hiiden
                    $('#createLesson #pdfDiv').hide();
                    $('#createLesson #pdfUrl').prop('required', false);
                    $('#createLesson #pdf').prop('required', false);

                    //lecture hiiden
                    $('#createLesson #readDiv').hide();

                    //activity
                    $('#createLesson #activityDiv').hide();
                    $('#createLesson #activity_name').prop('required', false);
                    $('#createLesson #activity_description').prop('required', false);
                    $('#createLesson #instructionLesson').prop('required', false);

                } else if (type == 3) {
                    $('#createLesson #zipDiv').show();
                    $('#createLesson #inputZipUrl').show();
                    $('#createLesson #inputZip').hide();
                    $('#createLesson #zipUrl').attr('required', true);
                    $('#createLesson #zipUrl').val('');
                    $('#createLesson #zip').prop('required', false);
                    $('#createLesson #zip').val('');
                    $('input[name="checkZip"][value="url"]').prop('checked', true);

                    //image hiiden
                    $('#createLesson #imageDiv').hide();
                    $('#createLesson #imageUrl').prop('required', false);
                    $('#createLesson #image').prop('required', false);

                    //video hidde
                    $('#createLesson #videoDiv').hide();
                    $('#createLesson #video_url').prop('required', false);
                    $('#createLesson #video').prop('required', false);

                    //pdf hiiden
                    $('#createLesson #pdfDiv').hide();
                    $('#createLesson #pdfUrl').prop('required', false);
                    $('#createLesson #pdf').prop('required', false);

                    //lecture hiiden
                    $('#createLesson #readDiv').hide();

                    //activity
                    $('#createLesson #activityDiv').hide();
                    $('#createLesson #activity_name').prop('required', false);
                    $('#createLesson #activity_description').prop('required', false);
                    $('#createLesson #instructionLesson').prop('required', false);

                    //read 
                    $('#createLesson #read_content').prop('required', false);
                    $('#createLesson #read_content').val('');
                } else if (type == 4) {
                    $('#createLesson #pdfDiv').show();
                    $('#createLesson #inputPdfUrl').show();
                    $('#createLesson #inputPdf').hide();
                    $('#createLesson #PdfUrl').attr('required', true);
                    $('#createLesson #PdfUrl').val('');
                    $('#createLesson #pdf').prop('required', false);
                    $('#createLesson #pdf').val('');
                    $('input[name="checkPdf"][value="url"]').prop('checked', true);

                    //image hiiden
                    $('#createLesson #imageDiv').hide();
                    $('#createLesson #imageUrl').prop('required', false);
                    $('#createLesson #image').prop('required', false);

                    //video hidde
                    $('#createLesson #videoDiv').hide();
                    $('#createLesson #video_url').prop('required', false);
                    $('#createLesson #video').prop('required', false);

                    //zip hiiden
                    $('#createLesson #zipDiv').hide();
                    $('#createLesson #zipUrl').prop('required', false);
                    $('#createLesson #zip').prop('required', false);


                    //lecture hiiden
                    $('#createLesson #readDiv').hide();

                    //activity
                    $('#createLesson #activityDiv').hide();
                    $('#createLesson #activity_name').prop('required', false);
                    $('#createLesson #activity_description').prop('required', false);
                    $('#createLesson #instructionLesson').prop('required', false);

                } else if (type == 5) {
                    $('#createLesson #activityDiv').show();
                    $('#createLesson #activity_name').attr('required', true);
                    $('#createLesson #activity_name').val('');
                    $('#createLesson #activity_description').attr('required', true);
                    $('#createLesson #activity_description').val('');
                    $('#createLesson #instructionLesson').attr('required', true);
                    $('#createLesson #instructionLesson').val('');
                    choicesActivityTypeLesson.setChoiceByValue('Seleccione');


                    //image hiiden
                    $('#createLesson #imageDiv').hide();
                    $('#createLesson #imageUrl').prop('required', false);
                    $('#createLesson #image').prop('required', false);

                    //lecture hiiden
                    $('#createLesson #readDiv').hide();

                    //video hidde
                    $('#createLesson #videoDiv').hide();
                    $('#createLesson #video_url').prop('required', false);
                    $('#createLesson #video').prop('required', false);

                    //zip hiiden
                    $('#createLesson #zipDiv').hide();
                    $('#createLesson #zipUrl').prop('required', false);
                    $('#createLesson #zip').prop('required', false);

                    //pdf hiiden
                    $('#createLesson #pdfDiv').hide();
                    $('#createLesson #pdfUrl').prop('required', false);
                    $('#createLesson #pdf').prop('required', false);

                } else if (type == 6) {
                    $('#createLesson #readDiv').show();
                    $('#createLesson #read_content').attr('required', true);
                    $('#createLesson #read_content').val('');
                    /*  $('#createLesson #activity_description').attr('required', true);
                     $('#createLesson #activity_description').val('');
                     $('#createLesson #instructionLesson').attr('required', true);
                     $('#createLesson #instructionLesson').val('');
                      */

                    //image hiiden
                    $('#createLesson #imageDiv').hide();
                    $('#createLesson #imageUrl').prop('required', false);
                    $('#createLesson #image').prop('required', false);

                    //video hidde
                    $('#createLesson #videoDiv').hide();
                    $('#createLesson #video_url').prop('required', false);
                    $('#createLesson #video').prop('required', false);

                    //activity
                    $('#createLesson #activityDiv').hide();
                    $('#createLesson #activity_name').prop('required', false);
                    $('#createLesson #activity_description').prop('required', false);
                    $('#createLesson #instructionLesson').prop('required', false);

                    //zip hiiden
                    $('#createLesson #zipDiv').hide();
                    $('#createLesson #zipUrl').prop('required', false);
                    $('#createLesson #zip').prop('required', false);

                    //pdf hiiden
                    $('#createLesson #pdfDiv').hide();
                    $('#createLesson #pdfUrl').prop('required', false);
                    $('#createLesson #pdf').prop('required', false);

                }
            })

            $('#createLesson #checkUrl').on('change', function() {
                $('#createLesson #inputVideoUrl').show();
                $('#createLesson #inputVideo').hide();
                $('#createLesson #video_url').attr('required', true);
                $('#createLesson #video').prop('required', false);
                $('#createLesson #video').val('');
            })
            $('#createLesson #checkVideo').on('change', function() {
                $('#createLesson #inputVideoUrl').hide();
                $('#createLesson #inputVideo').show();
                $('#createLesson #video_url').prop('required', false);
                $('#createLesson #video_url').val('');
                $('#createLesson #video').attr('required', true);
            })


            $('#createLesson #checkZipUrl').on('change', function() {
                $('#createLesson #inputZipUrl').show();
                $('#createLesson #inputZip').hide();
                $('#createLesson #zip_url').attr('required', true);
                $('#createLesson #zip').prop('required', false);
                $('#createLesson #zip').val('');
            })

            $('#createLesson #checkZip').on('change', function() {
                $('#createLesson #inputZipUrl').hide();
                $('#createLesson #inputZip').show();
                $('#createLesson #zip_url').prop('required', false);
                $('#createLesson #zip_url').val('');
                $('#createLesson #zip').attr('required', true);
            })

            $('#createLesson #checkImageUrl').on('change', function() {
                $('#createLesson #inputImageUrl').show();
                $('#createLesson #inputImage').hide();
                $('#createLesson #imageUrl').attr('required', true);
                $('#createLesson #image').prop('required', false);
                $('#createLesson #image').val('');
            })
            $('#createLesson #checkImage').on('change', function() {
                $('#createLesson #inputImageUrl').hide();
                $('#createLesson #inputImage').show();
                $('#createLesson #image_url').prop('required', false);
                $('#createLesson #image_url').val('');
                $('#createLesson #image').attr('required', true);
            })

            $('#createLesson #checkPdfUrl').on('change', function() {
                $('#createLesson #inputPdfUrl').show();
                $('#createLesson #inputPdf').hide();
                $('#createLesson #pdf_url').attr('required', true);
                $('#createLesson #pdf').prop('required', false);
                $('#createLesson #pdf').val('');
            })
            $('#createLesson #checkPdf').on('change', function() {
                $('#createLesson #inputPdfUrl').hide();
                $('#createLesson #inputPdf').show();
                $('#createLesson #pdf_url').prop('required', false);
                $('#createLesson #pdf_url').val('');
                $('#createLesson #pdf').attr('required', true);
            })
            $('#createLesson #activity_type_id').on('change', function() {
                let activity_type_id = $(this).val();
                if (activity_type_id == 2) {

                    $('#createLesson .selectMultipleDiv').show();
                    $('#createLesson #question').attr('required', true);
                    $('#createLesson #option_a').attr('required', true);
                    $('#createLesson #option_b').attr('required', true);
                    $('#createLesson #option_c').attr('required', true);
                    $('#createLesson #option_d').attr('required', true);
                    $('#edit_Lesson #edit_response_type_id').attr('required', true);
                    choicesResponse_type_id.setChoiceByValue('Seleccione');
                } else {
                    $('#createLesson .selectMultipleDiv').hide();
                    $('#createLesson #question').prop('required', false);
                    $('#createLesson #option_a').prop('required', false);
                    $('#createLesson #option_b').prop('required', false);
                    $('#createLesson #option_c').prop('required', false);
                    $('#createLesson #option_d').prop('required', false);
                    $('#edit_Lesson #edit_response_type_id').prop('required', false);

                }

            })

            function runWaitMe(effect) {
                $('#createLesson').waitMe({
                    effect: effect,
                    text: 'Por favor espere...',
                    bg: 'rgba(255, 255, 255, 0.7)',
                    color: '#000'
                });
            }





            $('#createLesson #createLessonForm ').on('submit ', function(e) {
                e.preventDefault();
                let form = $(this)[0];
                var data = new FormData(form);
                runWaitMe('stretch');
                let activityIsVisible = $('#createLesson #activityDiv').is(":visible");
                if ($('#createLesson #chapterLesson_id').val() == '' || $(
                        '#createLesson #lesson_type_id').val() == 'Seleccione' || $(
                        '#createLesson #stateLesson_id').val() == 'Seleccione') {
                    e.preventDefault();
                    $('#createLesson').waitMe('hide');

                    toastr.error(
                        'Debe llenar todos los campos.',
                        'error!');
                } else if (activityIsVisible && $('#createLesson #activity_type_id').val() ==
                    '') {
                    $('#createLesson').waitMe('hide');

                    toastr.error(
                        'Debe llenar todos los campos.',
                        'error!');
                } else {
                    $('#read_content').val(JSON.stringify(quill.root.innerHTML));

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: window.location.origin + "/lesson/store",
                        type: 'POST',
                        data: data,
                        enctype: 'multipart/form-data',
                        processData: false,
                        contentType: false,
                        success: function(data) {
                            getLessonContent();


                            toastr.success(
                                'El registro se a completado exitosamente.',
                                'Exito!');
                            $('#createLesson').waitMe('hide');
                            $('#createLesson').modal('hide');
                        },
                        error: function(errors) {
                            $('#createLesson').waitMe('hide');
                            $.each(errors.responseJSON.errors, function(i, item) {
                                toastr.error(
                                    item[0],
                                    'Error!')
                            });
                        }
                    })
                }
            });


            //funciones para edsitar lecciones


            function editHiddenOptions() {
                $('#edit_Lesson #edit_videoDiv').hide();
                $('#edit_Lesson #edit_inputVideo').hide();

                $('#edit_Lesson #edit_imageDiv').hide();
                $('#edit_Lesson #edit_inputImage').hide();

                $('#edit_Lesson #edit_zipDiv').hide();
                $('#edit_Lesson #edit_inputZip').hide();

                $('#edit_Lesson #edit_pdfDiv').hide();
                $('#edit_Lesson #edit_inputPdf').hide();

                $('#edit_Lesson #edit_activityDiv').hide();
                $('#edit_Lesson #edit_readDiv').hide();

                $('#edit_Lesson .selectMultipleDiv').hide();
            }
            hiddenOptions();


            editLesson = function(id) {
                $.get({
                    url: window.location.origin + "/lesson/show/" + id,
                    success: function(data) {
                        let modal = $('#edit_Lesson').modal('show');
                        editHiddenOptions();
                        let course_id = $('#editChapter #course_id').val();
                        editGetChapters(course_id, data[0].chapter_id);

                        let title = '';

                        if (typeof data[0].title === 'object') {
                            title = data[0].title.es;
                        } else {
                            title = data[0].title;
                        }

                        $('#edit_Lesson #lesson_id').val(data[0].id);
                        $('#edit_Lesson #edit_titleLesson').val(title);
                        $('#edit_Lesson #edit_positionLesson').val(data[0].position);
                        edit_choicesStateLesson.setChoiceByValue(data[0].state_id.toString());
                        edit_choiceslessonType.setChoiceByValue(data[0].lesson_type_id
                            .toString());
                        if (data[0].lesson_type_id == 1) {
                            $('#edit_Lesson #edit_videoDiv').show();

                            typeVideo = data[3].type;
                            if (typeVideo == 'url') {
                                $('#edit_Lesson #edit_inputVideoUrl').show();
                                $('#edit_Lesson #edit_inputVideo').hide();
                                $('#edit_Lesson #edit_video_url').attr('required', true);
                                $('#edit_Lesson #edit_video_url').val(data[3].url);
                                $('#edit_Lesson #edit_video').prop('required', false);
                                $('#edit_Lesson #edit_video').val('');
                                $('#edit_Lesson input[name="checkVideo"][value="' + typeVideo +
                                        '"]')
                                    .prop('checked',
                                        true);
                            } else {
                                $('#edit_Lesson #dit_inputVideoUrl').hide();
                                $('#edit_Lesson #edit_inputVideo').show();
                                $('#edit_Lesson #edit_video_url').prop('required', false);
                                $('#edit_Lesson #edit_video_url').val('');
                                /* $('#edit_Lesson #edit_video').attr('required', true); */
                                $('#edit_Lesson #edit_video_name').val(data[3].url);
                                $('#edit_Lesson input[name="checkVideo"][value="' + typeVideo +
                                        '"]')
                                    .prop('checked',
                                        true);
                            }
                        } else if (data[0].lesson_type_id == 2) {
                            $('#edit_Lesson #edit_imageDiv').show();

                            typeImg = data[7].type;
                            if (typeImg == 'url') {
                                $('#edit_Lesson #edit_inputImageUrl').show();
                                $('#edit_Lesson #edit_inputImage').hide();
                                $('#edit_Lesson #edit_image_url').attr('required', true);
                                $('#edit_Lesson #edit_image_url').val(data[7].image);
                                $('#edit_Lesson #edit_image').prop('required', false);
                                $('#edit_Lesson #edit_image').val('');
                                $('#edit_Lesson input[name="checkImage"][value="' + typeImg +
                                    '"]').prop('checked',
                                    true);
                            } else {
                                $('#edit_Lesson #edit_inputImageUrl').hide();
                                $('#edit_Lesson #edit_inputImage').show();
                                $('#edit_Lesson #edit_image_url').prop('required', false);
                                $('#edit_Lesson #edit_image_url').val('');
                                /* $('#edit_Lesson #edit_image').attr('required', true); */
                                $('#edit_Lesson #edit_image_name').val(data[7].image);
                                $('#edit_Lesson input[name="checkImage"][value="' + typeImg +
                                    '"]').prop('checked',
                                    true);
                            }
                        } else if (data[0].lesson_type_id == 3) {
                            $('#edit_Lesson #edit_zipDiv').show();

                            typeZip = data[6].type;
                            if (typeZip == 'url') {
                                $('#edit_Lesson #edit_inputZipUrl').show();
                                $('#edit_Lesson #edit_inputZip').hide();
                                $('#edit_Lesson #edit_zip_url').attr('required', true);
                                $('#edit_Lesson #edit_zip_url').val(data[6].url);
                                $('#edit_Lesson #edit_zip').prop('required', false);
                                $('#edit_Lesson #edit_zip').val('');
                                $('#edit_Lesson input[name="checkZip"][value="' + typeZip +
                                    '"]').prop('checked',
                                    true);
                            } else {
                                $('#edit_Lesson #edit_inputZipUrl').hide();
                                $('#edit_Lesson #edit_inputZip').show();
                                $('#edit_Lesson #edit_zip_url').prop('required', false);
                                $('#edit_Lesson #edit_zip_url').val('');
                                /* $('#edit_Lesson #edit_zip').attr('required', true); */
                                $('#edit_Lesson #edit_zip_name').val(data[6].url);
                                $('#edit_Lesson input[name="checkZip"][value="' + typeZip +
                                    '"]').prop('checked',
                                    true);
                            }
                        } else if (data[0].lesson_type_id == 4) {
                            $('#edit_Lesson #edit_pdfDiv').show();


                            typePdf = data[4].type;
                            if (typePdf == 'url') {
                                $('#edit_Lesson #edit_inputPdfUrl').show();
                                $('#edit_Lesson #edit_inputPdf').hide();
                                $('#edit_Lesson #edit_pdf_url').attr('required', true);
                                $('#edit_Lesson #edit_pdf_url').val(data[4].url);
                                $('#edit_Lesson #edit_pdf').prop('required', false);
                                $('#edit_Lesson #edit_pdf').val('');
                                $('#edit_Lesson input[name="checkPdf"][value="' + typePdf +
                                    '"]').prop('checked',
                                    true);
                            } else {
                                $('#edit_Lesson #edit_inputPdfUrl').hide();
                                $('#edit_Lesson #edit_inputPdf').show();
                                $('#edit_Lesson #edit_pdf_url').prop('required', false);
                                $('#edit_Lesson #edit_pdf_url').val('');
                                /* $('#edit_Lesson #edit_pdf').attr('required', true); */
                                $('#edit_Lesson #edit_pdf_name').val(data[4].url);
                                $('#edit_Lesson input[name="checkPdf"][value="' + typePdf +
                                    '"]').prop('checked',
                                    true);
                            }
                        } else if (data[0].lesson_type_id == 5) {
                            $('#edit_Lesson #edit_activityDiv').show();
                            $('#edit_Lesson #edit_activity_name').attr('required', true);
                            $('#edit_Lesson #edit_activity_name').val(data[2][0].title);
                            $('#edit_Lesson #edit_activity_description').attr('required', true);
                            $('#edit_Lesson #edit_activity_description').val(data[2][0]
                                .description);
                            $('#edit_Lesson #edit_instructionLesson').attr('required', true);
                            $('#edit_Lesson #edit_instructionLesson').val('');

                            $('#response #activity_id').val(data[2][0].id);

                            activity_type_id = data[2][0].activity_type_id;
                            editGetTypes(activity_type_id)
                            if (activity_type_id == 2) {
                                $('#edit_Lesson .edit_selectMultipleDiv').show();
                                $('#tResponses tbody').empty();
                                $.each(data[2][1], function(i, item) {
                                    let name = '';
                                    if (item.response_type_id == 1) {
                                        name = 'A';
                                    } else if (item.response_type_id == 2) {
                                        name = 'B';
                                    } else if (item.response_type_id == 3) {
                                        name = 'C';
                                    } else if (item.response_type_id == 4) {
                                        name = 'D';
                                    }

                                    $('#tResponses tbody').append(`
                                    <tr>
                                                <td>${item.question}</td>
                                                <td>${name}</td>
                                                <td>${item.option_a}</td>
                                                <td>${item.option_b}</td>
                                                <td>${item.option_c}</td>
                                                <td>${item.option_d}</td>
                                                <td>
                                                    <button type="button" class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editResponse(${ item.id })">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Borrar" onclick="deleteResponse(${ item.id })">
                                <i class="bi bi-trash"></i>
                            </button></td>
                                    </tr>

                                    `);

                                })




                            } else {
                                $('#edit_Lesson .edit_selectMultipleDiv').hide();
                            }

                        } else if (data[0].lesson_type_id == 6) {
                            //read hiiden
                            $('#edit_Lesson #edit_readDiv').show();
                            $('#edit_Lesson #edit_read_content').attr('required', true);
                            try {
                                quill_edit.root.innerHTML = JSON.parse(data[5].content);
                            } catch (e) {
                                quill_edit.insertText(0, data[5].content);
                            }

                        }

                        $('#edit_Lesson #edit_instructionLesson').val(data[0].instructions);
                        /*  let state_id = data[0].state_id;
                         modal.find('#chapter_id').val(data[0].id);
                         modal.find('#edit_name').val(data[0].name);
                         modal.find('#edit_position').val(data[0].position);
                         choicesEditState.setChoiceByValue(state_id.toString()); */

                    }
                })
            };

            //response

            editResponse = function(id) {
                $.get({
                    url: window.location.origin + "/lesson/response/show/" + id,
                    success: function(data) {
                        let modal = $('#response').modal('show');

                        $('#response #response_id').val(data.id);

                        $('#response #response_question').val(data.question);
                        $('#response #response_option_a').val(data.option_a);
                        $('#response #response_option_b').val(data.option_b);
                        $('#response #response_option_c').val(data.option_c);
                        $('#response #response_option_d').val(data.option_d);

                        let respoonse_type_id = data.response_type_id;
                        edit_choicesResponse_type_id.setChoiceByValue(respoonse_type_id
                            .toString());
                    }
                })
            };

            showResponseModal = function() {
                $('#response').modal('show');

            };

            $('#response').on('hidden.bs.modal', function() {

                $('#response #response_id').val('');

                $('#response #response_question').val('');
                $('#response #response_option_a').val('');
                $('#response #response_option_b').val('');
                $('#response #response_option_c').val('');
                $('#response #response_option_d').val('');

            });

            $('#response #responseForm').on('submit', function(e) {
                e.preventDefault();

                let data = $(this).serialize();
                let id = $('#response #response_id').val();
                let activityIsVisible = $('#createLesson #activityDiv').is(":visible");
                $('#response #response_option_c').val('')
                if ($('#response #response_response_type_id').val() == '') {
                    e.preventDefault();
                    toastr.error(
                        'Debe llenar todos los campos.',
                        'error!');
                } else {

                    $('#response').modal('hide');
                    let url = id != '' && id != null ? window.location.origin +
                        "/lesson/response/update/" +
                        id : window.location.origin + "/lesson/response/store"
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: url,
                        type: 'POST',
                        data: data,
                        success: function(data) {

                            editLesson(data);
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

            deleteResponse = function(id) {
                $('#edit_Lesson').modal('hide');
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

                        let url = window.location.origin + "/lesson/response/destroy/" + id;
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            url,
                            type: 'delete',
                            data: {
                                'id': id
                            },
                            success: function(data) {

                                editLesson(data);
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



            $('#edit_Lesson').on('hidden.bs.modal', function() {
                $('#edit_Lesson #edit_titleLesson').val('');
                //video hidde
                $('#edit_Lesson #edit_videoDiv').hide();
                $('#edit_Lesson #edit_video_url').prop('required', false);
                $('#edit_Lesson #edit_video_url').val('');
                $('#edit_Lesson #edit_video').prop('required', false);
                $('#edit_Lesson #edit_video').val('');
                //img
                $('#edit_Lesson #edit_imageDiv').hide();
                $('#edit_Lesson #edit_image_url').prop('required', false);
                $('#edit_Lesson #edit_image_url').val('');
                $('#edit_Lesson #edit_image').prop('required', false);
                $('#edit_Lesson #edit_image').val('');

                //zip hiiden
                $('#edit_Lesson #edit_zipDiv').hide();
                $('#edit_Lesson #edit_zipUrl').prop('required', false);
                $('#edit_Lesson #edit_zipUrl').val('');
                $('#edit_Lesson #edit_zip').prop('required', false);
                $('#edit_Lesson #edit_zip').val('');

                //pdf hiiden
                $('#edit_Lesson #edit_pdfDiv').hide();
                $('#edit_Lesson #edit_pdfUrl').prop('required', false);
                $('#edit_Lesson #edit_pdfUrl').val('');
                $('#edit_Lesson #edit_pdf').prop('required', false);
                $('#edit_Lesson #edit_pdf').val('');

                //activity
                $('#edit_Lesson #edit_activityDiv').hide();
                $('#edit_Lesson #edit_activity_name').prop('required', false);
                $('#edit_Lesson #edit_activity_name').val('');
                $('#edit_Lesson #edit_activity_description').prop('required', false);
                $('#edit_Lesson #edit_activity_description').val('');
                $('#edit_Lesson #edit_instructionLesson').prop('required', false);
                $('#edit_Lesson #edit_instructionLesson').val('');

                //read hiiden
                $('#edit_Lesson #edit_readDiv').hide();
                $('#edit_Lesson #edit_read_content').prop('required', false);
                $('#edit_Lesson #edit_read_content').val('');
            });



            $('#edit_Lesson #edit_lesson_type_id').on('change', function() {
                let type = $(this).val();
                if (type == 1) {
                    $('#edit_Lesson #edit_videoDiv').show();
                    $('#edit_Lesson #edit_inputVideoUrl').show();
                    $('#edit_Lesson #edit_inputVideo').hide();
                    $('#edit_Lesson #edit_video_url').attr('required', true);
                    $('#edit_Lesson #edit_video_url').val('');
                    $('#edit_Lesson #edit_video').prop('required', false);
                    $('#edit_Lesson #edit_video').val('');
                    $('#edit_Lesson input[name="checkVideo"][value="url"]').prop('checked', true);

                    //image hiiden
                    $('#edit_Lesson #edit_imageDiv').hide();
                    $('#edit_Lesson #edit_imageUrl').prop('required', false);
                    $('#edit_Lesson #edit_image').prop('required', false);

                    //zip hiiden
                    $('#edit_Lesson #edit_zipDiv').hide();
                    $('#edit_Lesson #edit_zipUrl').prop('required', false);
                    $('#edit_Lesson #edit_zip').prop('required', false);

                    //pdf hiiden
                    $('#edit_Lesson #edit_pdfDiv').hide();
                    $('#edit_Lesson #edit_pdfUrl').prop('required', false);
                    $('#edit_Lesson #edit_pdf').prop('required', false);

                    //activity
                    $('#edit_Lesson #edit_activityDiv').hide();
                    $('#edit_Lesson #edit_activity_name').prop('required', false);
                    $('#edit_Lesson #edit_activity_description').prop('required', false);
                    $('#edit_Lesson #edit_instructionLesson').prop('required', false);
                    $('#edit_Lesson #edit_question').prop('required', false);
                    $('#edit_Lesson #edit_option_a').prop('required', false);
                    $('#edit_Lesson #edit_option_a').val('');
                    $('#edit_Lesson #edit_option_b').prop('required', false);
                    $('#edit_Lesson #edit_option_b').val('');
                    $('#edit_Lesson #edit_option_c').prop('required', false);
                    $('#edit_Lesson #edit_option_c').val('');
                    $('#edit_Lesson #edit_option_d').prop('required', false);
                    $('#edit_Lesson #edit_option_d').val('');

                    //read hiiden
                    $('#edit_Lesson #edit_readDiv').hide();
                    $('#edit_Lesson #edit_read_content').prop('required', false);

                } else if (type == 2) {
                    $('#edit_Lesson #edit_imageDiv').show();
                    $('#edit_Lesson #edit_inputImageUrl').show();
                    $('#edit_Lesson #edit_inputImage').hide();
                    $('#edit_Lesson #edit_imageUrl').attr('required', true);
                    $('#edit_Lesson #edit_imageUrl').val('');
                    $('#edit_Lesson #edit_image').prop('required', false);
                    $('#edit_Lesson #edit_image').val('');
                    $('#edit_Lesson input[name="checkImage"][value="url"]').prop('checked', true);

                    //video hidde
                    $('#edit_Lesson #edit_videoDiv').hide();
                    $('#edit_Lesson #edit_video_url').prop('required', false);
                    $('#edit_Lesson #edit_video').prop('required', false);

                    //zip hiiden
                    $('#edit_Lesson #edit_zipDiv').hide();
                    $('#edit_Lesson #edit_zipUrl').prop('required', false);
                    $('#edit_Lesson #edit_zip').prop('required', false);

                    //pdf hiiden
                    $('#edit_Lesson #edit_pdfDiv').hide();
                    $('#edit_Lesson #edit_pdfUrl').prop('required', false);
                    $('#edit_Lesson #edit_pdf').prop('required', false);

                    //activity
                    $('#edit_Lesson #edit_activityDiv').hide();
                    $('#edit_Lesson #edit_activity_name').prop('required', false);
                    $('#edit_Lesson #edit_activity_description').prop('required', false);
                    $('#edit_Lesson #edit_instructionLesson').prop('required', false);
                    $('#edit_Lesson #edit_question').prop('required', false);
                    $('#edit_Lesson #edit_option_a').prop('required', false);
                    $('#edit_Lesson #edit_option_a').val('');
                    $('#edit_Lesson #edit_option_b').prop('required', false);
                    $('#edit_Lesson #edit_option_b').val('');
                    $('#edit_Lesson #edit_option_c').prop('required', false);
                    $('#edit_Lesson #edit_option_c').val('');
                    $('#edit_Lesson #edit_option_d').prop('required', false);
                    $('#edit_Lesson #edit_option_d').val('');
                    //read hiiden
                    $('#edit_Lesson #edit_readDiv').hide();
                    $('#edit_Lesson #edit_read_content').prop('required', false);


                } else if (type == 3) {
                    $('#edit_Lesson #edit_zipDiv').show();
                    $('#edit_Lesson #edit_inputZipUrl').show();
                    $('#edit_Lesson #edit_inputZip').hide();
                    $('#edit_Lesson #edit_zipUrl').attr('required', true);
                    $('#edit_Lesson #edit_zipUrl').val('');
                    $('#edit_Lesson #edit_zip').prop('required', false);
                    $('#edit_Lesson #edit_zip').val('');
                    $('input[name="checkZip"][value="url"]').prop('checked', true);

                    //image hiiden
                    $('#edit_Lesson #edit_imageDiv').hide();
                    $('#edit_Lesson #edit_imageUrl').prop('required', false);
                    $('#edit_Lesson #edit_image').prop('required', false);

                    //video hidde
                    $('#edit_Lesson #edit_videoDiv').hide();
                    $('#edit_Lesson #edit_video_url').prop('required', false);
                    $('#edit_Lesson #edit_video').prop('required', false);

                    //zip hiiden
                    $('#edit_Lesson #edit_zipDiv').hide();
                    $('#edit_Lesson #edit_zipUrl').prop('required', false);
                    $('#edit_Lesson #edit_zip').prop('required', false);

                    //pdf hiiden
                    $('#edit_Lesson #edit_pdfDiv').hide();
                    $('#edit_Lesson #edit_pdfUrl').prop('required', false);
                    $('#edit_Lesson #edit_pdf').prop('required', false);

                    //activity
                    $('#edit_Lesson #edit_activityDiv').hide();
                    $('#edit_Lesson #edit_activity_name').prop('required', false);
                    $('#edit_Lesson #edit_activity_description').prop('required', false);
                    $('#edit_Lesson #edit_instructionLesson').prop('required', false);
                    $('#edit_Lesson #edit_question').prop('required', false);
                    $('#edit_Lesson #edit_option_a').prop('required', false);
                    $('#edit_Lesson #edit_option_a').val('');
                    $('#edit_Lesson #edit_option_b').prop('required', false);
                    $('#edit_Lesson #edit_option_b').val('');
                    $('#edit_Lesson #edit_option_c').prop('required', false);
                    $('#edit_Lesson #edit_option_c').val('');
                    $('#edit_Lesson #edit_option_d').prop('required', false);
                    $('#edit_Lesson #edit_option_d').val('');

                    //read hiiden
                    $('#edit_Lesson #edit_readDiv').hide();
                    $('#edit_Lesson #edit_read_content').prop('required', false);

                } else if (type == 4) {
                    $('#edit_Lesson #edit_pdfDiv').show();
                    $('#edit_Lesson #edit_inputPdfUrl').show();
                    $('#edit_Lesson #edit_inputPdf').hide();
                    $('#edit_Lesson #edit_PdfUrl').attr('required', true);
                    $('#edit_Lesson #edit_PdfUrl').val('');
                    $('#edit_Lesson #edit_pdf').prop('required', false);
                    $('#edit_Lesson #edit_pdf').val('');
                    $('#edit_Lesson input[name="checkPdf"][value="url"]').prop('checked', true);

                    //image hiiden
                    $('#edit_Lesson #edit_imageDiv').hide();
                    $('#edit_Lesson #edit_imageUrl').prop('required', false);
                    $('#edit_Lesson #edit_image').prop('required', false);

                    //video hidde
                    $('#edit_Lesson #edit_videoDiv').hide();
                    $('#edit_Lesson #edit_video_url').prop('required', false);
                    $('#edit_Lesson #edit_video').prop('required', false);

                    //zip hiiden
                    $('#edit_Lesson #edit_zipDiv').hide();
                    $('#edit_Lesson #edit_zipUrl').prop('required', false);
                    $('#edit_Lesson #edit_zip').prop('required', false);

                    //activity
                    $('#edit_Lesson #edit_activityDiv').hide();
                    $('#edit_Lesson #edit_activity_name').prop('required', false);
                    $('#edit_Lesson #edit_activity_description').prop('required', false);
                    $('#edit_Lesson #edit_instructionLesson').prop('required', false);
                    $('#edit_Lesson #edit_question').prop('required', false);
                    $('#edit_Lesson #edit_option_a').prop('required', false);
                    $('#edit_Lesson #edit_option_a').val('');
                    $('#edit_Lesson #edit_option_b').prop('required', false);
                    $('#edit_Lesson #edit_option_b').val('');
                    $('#edit_Lesson #edit_option_c').prop('required', false);
                    $('#edit_Lesson #edit_option_c').val('');
                    $('#edit_Lesson #edit_option_d').prop('required', false);
                    $('#edit_Lesson #edit_option_d').val('');

                    //read hiiden
                    $('#edit_Lesson #edit_readDiv').hide();
                    $('#edit_Lesson #edit_read_content').prop('required', false);


                } else if (type == 5) {
                    $('#edit_Lesson #edit_activityDiv').show();
                    $('#edit_Lesson #edit_activity_name').attr('required', true);
                    $('#edit_Lesson #edit_activity_name').val('');
                    $('#edit_Lesson #edit_activity_description').attr('required', true);
                    $('#edit_Lesson #edit_activity_description').val('');
                    $('#edit_Lesson #edit_instructionLesson').attr('required', true);
                    $('#edit_Lesson #edit_instructionLesson').val('');
                    choicesActivityTypeLesson.setChoiceByValue('Seleccione');


                    //image hiiden
                    $('#edit_Lesson #edit_imageDiv').hide();
                    $('#edit_Lesson #edit_imageUrl').prop('required', false);
                    $('#edit_Lesson #edit_image').prop('required', false);

                    //video hidde
                    $('#edit_Lesson #edit_videoDiv').hide();
                    $('#edit_Lesson #edit_video_url').prop('required', false);
                    $('#edit_Lesson #edit_video').prop('required', false);

                    //zip hiiden
                    $('#edit_Lesson #edit_zipDiv').hide();
                    $('#edit_Lesson #edit_zipUrl').prop('required', false);
                    $('#edit_Lesson #edit_zip').prop('required', false);
                    //pdf hiiden
                    $('#edit_Lesson #edit_pdfDiv').hide();
                    $('#edit_Lesson #edit_pdfUrl').prop('required', false);
                    $('#edit_Lesson #edit_pdf').prop('required', false);

                    //read hiiden
                    $('#edit_Lesson #edit_readDiv').hide();
                    $('#edit_Lesson #edit_read_content').prop('required', false);

                } else if (type == 6) {
                    $('#edit_Lesson #edit_readDiv').show();
                    $('#edit_Lesson #edit_read_content').attr('required', true);
                    $('#edit_Lesson #edit_read_content').val('');
                    /*  $('#createLesson #activity_description').attr('required', true);
                     $('#createLesson #activity_description').val('');
                     $('#createLesson #instructionLesson').attr('required', true);
                     $('#createLesson #instructionLesson').val('');
                      */

                    //image hiiden
                    $('#edit_Lesson #edit_imageDiv').hide();
                    $('#edit_Lesson #edit_imageUrl').prop('required', false);
                    $('#edit_Lesson #edit_image').prop('required', false);

                    //video hidde
                    $('#edit_Lesson #edit_videoDiv').hide();
                    $('#edit_Lesson #edit_video_url').prop('required', false);
                    $('#edit_Lesson #edit_video').prop('required', false);

                    //activity
                    $('#edit_Lesson #edit_activityDiv').hide();
                    $('#edit_Lesson #edit_activity_name').prop('required', false);
                    $('#edit_Lesson #edit_activity_description').prop('required', false);
                    $('#edit_Lesson #edit_instructionLesson').prop('required', false);
                    $('#edit_Lesson #edit_question').prop('required', false);
                    $('#edit_Lesson #edit_option_a').prop('required', false);
                    $('#edit_Lesson #edit_option_a').val('');
                    $('#edit_Lesson #edit_option_b').prop('required', false);
                    $('#edit_Lesson #edit_option_b').val('');
                    $('#edit_Lesson #edit_option_c').prop('required', false);
                    $('#edit_Lesson #edit_option_c').val('');
                    $('#edit_Lesson #edit_option_d').prop('required', false);
                    $('#edit_Lesson #edit_option_d').val('');
                    //zip hiiden
                    $('#edit_Lesson #edit_zipDiv').hide();
                    $('#edit_Lesson #edit_zipUrl').prop('required', false);
                    $('#edit_Lesson #edit_zip').prop('required', false);

                    //pdf hiiden
                    $('#edit_Lesson #edit_pdfDiv').hide();
                    $('#edit_Lesson #edit_pdfUrl').prop('required', false);
                    $('#edit_Lesson #edit_pdf').prop('required', false);
                }
            })

            $('#edit_Lesson #edit_checkUrl').on('change', function() {
                $('#edit_Lesson #edit_inputVideoUrl').show();
                $('#edit_Lesson #edit_inputVideo').hide();
                $('#edit_Lesson #edit_video_url').attr('required', true);
                $('#edit_Lesson #edit_video').prop('required', false);
                $('#edit_Lesson #edit_video').val('');
                $('#edit_Lesson #edit_video_name').val('');

            });

            $('#edit_Lesson #edit_checkVideo').on('change', function() {
                $('#edit_Lesson #edit_inputVideoUrl').hide();
                $('#edit_Lesson #edit_inputVideo').show();
                $('#edit_Lesson #edit_video_url').prop('required', false);
                $('#edit_Lesson #edit_video_url').val('');
                $('#edit_Lesson #edit_video').attr('required', true);
            });


            $('#edit_Lesson #edit_checkZipUrl').on('change', function() {
                $('#edit_Lesson #edit_inputZipUrl').show();
                $('#edit_Lesson #edit_inputZip').hide();
                $('#edit_Lesson #edit_zip_url').attr('required', true);
                $('#edit_Lesson #edit_zip').prop('required', false);
                $('#edit_Lesson #edit_zip').val('');
                $('#edit_Lesson #edit_zip_name').val('');
            });

            $('#edit_Lesson #edit_checkZip').on('change', function() {
                $('#edit_Lesson #edit_inputZipUrl').hide();
                $('#edit_Lesson #edit_inputZip').show();
                $('#edit_Lesson #edit_zip_url').prop('required', false);
                $('#edit_Lesson #edit_zip_url').val('');
                $('#edit_Lesson #edit_zip').attr('required', true);
            });

            $('#edit_Lesson #edit_checkImageUrl').on('change', function() {
                $('#edit_Lesson #edit_inputImageUrl').show();
                $('#edit_Lesson #edit_inputImage').hide();
                $('#edit_Lesson #edit_imageUrl').attr('required', true);
                $('#edit_Lesson #edit_image').prop('required', false);
                $('#edit_Lesson #edit_image').val('');
            });

            $('#edit_Lesson #edit_checkImage').on('change', function() {
                $('#edit_Lesson #edit_inputImageUrl').hide();
                $('#edit_Lesson #edit_inputImage').show();
                $('#edit_Lesson #edit_image_url').prop('required', false);
                $('#edit_Lesson #edit_image_url').val('');
                $('#edit_Lesson #edit_image').attr('required', true);
            });

            $('#edit_Lesson #edit_checkPdfUrl').on('change', function() {
                $('#edit_Lesson #edit_inputPdfUrl').show();
                $('#edit_Lesson #edit_inputPdf').hide();
                $('#edit_Lesson #edit_pdf_url').attr('required', true);
                $('#edit_Lesson #edit_pdf').prop('required', false);
                $('#edit_Lesson #edit_pdf').val('');
                $('#edit_Lesson #edit_pdf_name').val('');
            });

            $('#edit_Lesson #edit_checkPdf').on('change', function() {
                $('#edit_Lesson #edit_inputPdfUrl').hide();
                $('#edit_Lesson #edit_inputPdf').show();
                $('#edit_Lesson #edit_pdf_url').prop('required', false);
                $('#edit_Lesson #edit_pdf_url').val('');
                /* $('#edit_Lesson #edit_pdf').attr('required', true); */
            });

            function runWaitMeEdit(effect) {
                $('#edit_Lesson').waitMe({
                    effect: effect,
                    text: 'Por favor espere...',
                    bg: 'rgba(255, 255, 255, 0.7)',
                    color: '#000'
                });
            }

            $('#edit_Lesson #edit_activity_type_id').on('change', function() {
                let activity_type_id = $(this).val();
                if (activity_type_id == 2) {
                    $('#edit_Lesson .edit_selectMultipleDiv').show();
                    $('#edit_Lesson #edit_question').attr('required', true);
                    $('#edit_Lesson #edit_option_a').attr('required', true);
                    $('#edit_Lesson #edit_option_b').attr('required', true);
                    $('#edit_Lesson #edit_option_c').attr('required', true);
                    $('#edit_Lesson #edit_option_d').attr('required', true);
                    choicesResponse_type_id.setChoiceByValue('Seleccione');
                } else {
                    $('#edit_Lesson .edit_selectMultipleDiv').hide();
                    $('#edit_Lesson #edit_question').prop('required', false);
                    $('#edit_Lesson #edit_option_a').prop('required', false);
                    $('#edit_Lesson #edit_option_b').prop('required', false);
                    $('#edit_Lesson #edit_option_c').prop('required', false);
                    $('#edit_Lesson #edit_option_d').prop('required', false);
                }

            });

            $('#edit_Lesson #edit_LessonForm').on('submit', function(e) {
                e.preventDefault();
                e.preventDefault();
                $('#edit_read_content').val(JSON.stringify(quill_edit.root.innerHTML));
                let form = $(this)[0];
                var data = new FormData(form);
                let id = $('#edit_Lesson #lesson_id').val();
                //let paginaActual = lesson_table.page();
                runWaitMeEdit('stretch');

                let activityIsVisible = $('#edit_Lesson #edit_activityDiv').is(":visible");

                if ($('#edit_Lesson #edit_chapterLesson_id').val() == '' || $(
                        '#edit_Lesson #edit_lesson_type_id').val() == 'Seleccione' || $(
                        '#edit_Lesson #edit_stateLesson_id').val() == 'Seleccione') {
                    e.preventDefault();
                    $('#edit_Lesson').waitMe('hide');
                    toastr.error(
                        'Debe llenar todos los campos.',
                        'error!');
                } else if (activityIsVisible && $('#edit_Lesson #edit_activity_type_id').val() ==
                    '') {
                    $('#edit_Lesson').waitMe('hide');

                    toastr.error(
                        'Debe llenar todos los campos.',
                        'error!');

                } else {

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: window.location.origin + "/lesson/update/" + id,
                        type: 'POST',
                        data: data,
                        enctype: 'multipart/form-data',
                        processData: false,
                        contentType: false,
                        success: function(data) {
                            getLessonContent();
                            //lesson_table.page(paginaActual).draw('page');
                            $('#edit_Lesson').modal('hide');
                            $('#edit_Lesson').waitMe('hide');
                            toastr.success(
                                'El registro se a completado exitosamente.',
                                'Exito!');

                        },
                        error: function(errors) {
                            $('#edit_Lesson').waitMe('hide');
                            if (typeof errors.responseJSON.errors != 'undefined') {
                                $.each(errors.responseJSON.errors, function(i, item) {
                                    toastr.error(
                                        item[0],
                                        'Error!')
                                });
                            } else {
                                toastr.error(errors.responseJSON.message,
                                    'Error!')
                            }
                        }
                    })

                }

            });

            deleteLesson = function(id) {

                // let paginaActual = lesson_table.page();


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
                        let url = window.location.origin + "/lesson/destroy/" + id;
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            url,
                            type: 'delete',
                            data: {
                                'id': id
                            },
                            success: function(data) {

                                getLessonContent();
                              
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

            reindexLessons = function() {
                let course_id = $('#editChapter #course_id').val();

                Swal.fire({
                    title: '¿Reordenar lecciones?',
                    text: "Se reasignarán las posiciones 1, 2, 3... a todas las lecciones y capítulos del curso.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    cancelButtonText: 'Cancelar',
                    confirmButtonText: 'Sí, reordenar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let url = window.location.origin + "/lesson/reindex/" + course_id;
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url,
                            type: 'GET',
                            success: function(data) {
                                getLessonContent();
                                getChapterContent();

                                Swal.fire(
                                    'Reordenado!',
                                    data.message,
                                    'success'
                                )

                                toastr.success(
                                    data.message,
                                    'Exito!')
                            },
                            error: function(errors) {
                                toastr.error(
                                    'Error al reordenar las lecciones.',
                                    'Error!')
                            }
                        })
                    }
                })
            }

            createFinalClass = function() {

                let course_id = $('#editChapter #course_id').val();

                
                let url = window.location.origin + "/lesson/final/class/" + course_id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    url,
                    type: 'POST',
                    success: function(data) {

                        getChapterContent();
                        getLessonContent();
                       

                        toastr.success(
                            'Clase final creada con exito.',
                            'Exito!')
                    }
                })



            }
            // cierre funciones de clasess
        })
    </script>
@endsection
