@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Cursos</title>
@endsection
@section('content')
    <!-- Title -->
    <div class="row mb-3">
        <div class="col-12 d-sm-flex justify-content-between align-items-center">
            <h1 class="h3 mb-2 mb-sm-0">Cursos</h1>
            @if (Auth::user()->role_id == 1)
                <a href="{{ route('course.create') }}" class="btn btn-sm btn-primary mb-0">Crear Curso</a>
            @endif
        </div>
    </div>

    <!-- Course boxes START -->
    <div class="row g-4 mb-4">
        <!-- Course item -->
        <div class="col-sm-6 col-lg-4">
            <div class="text-center p-4 bg-primary bg-opacity-10 border border-primary rounded-3">
                <h6>Cursos Totales</h6>
                <h2 class="mb-0 fs-1 text-primary">{{ $totalCourses }}</h2>
            </div>
        </div>

        <!-- Course item -->
        <div class="col-sm-6 col-lg-4">
            <div class="text-center p-4 bg-success bg-opacity-10 border border-success rounded-3">
                <h6>Cursos Activos </h6>
                <h2 class="mb-0 fs-1 text-success">{{ $coursesActive }}</h2>
            </div>
        </div>

        <!-- Course item -->
        <div class="col-sm-6 col-lg-4">
            <div class="text-center p-4  bg-warning bg-opacity-15 border border-warning rounded-3">
                <h6>Cursos Pendientes</h6>
                <h2 class="mb-0 fs-1 text-warning">200</h2>
            </div>
        </div>
    </div>
    <!-- Course boxes END -->

    <!-- Card START -->
    <div class="card bg-transparent border">

        <!-- Card header START -->
        <div class="card-header bg-light border-bottom">
            <!-- Search and select START -->
            <div class="row g-3 align-items-center justify-content-between">
                <!-- Search bar -->
                <div class="col-md-8">
                    <form class="rounded position-relative" method="get" action="{{ route('course') }}">
                        <input class="form-control bg-body" name="search" type="search" placeholder="Search"
                            aria-label="Search" value="{{ $search }}">
                        <button
                            class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                            type="submit">
                            <i class="fas fa-search fs-6 "></i>
                        </button>
                    </form>
                </div>

                <!-- Select option -->
                {{-- <div class="col-md-3">
                    <!-- Short by filter -->
                    <form>
                        <select class="form-select js-choice border-0 z-index-9" aria-label=".form-select-sm">
                            <option value="">Sort by</option>
                            <option>Newest</option>
                            <option>Oldest</option>
                            <option>Accepted</option>
                            <option>Rejected</option>
                        </select>
                    </form>
                </div> --}}
            </div>
            <!-- Search and select END -->
        </div>
        <!-- Card header END -->

        <!-- Card body START -->
        <div class="card-body">
            <!-- Course table START -->
            <div class="table-responsive border-0 rounded-3">
                <!-- Table START -->
                <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                    <!-- Table head -->
                    <thead>
                        <tr>
                            <th scope="col" class="border-0 rounded-start">Nombre</th>
                            <th scope="col" class="border-0">Instructor</th>
                            <th scope="col" class="border-0">Fecha de Creacion</th>
                            <th scope="col" class="border-0">Type</th>
                            <th scope="col" class="border-0">Precio</th>
                            <th scope="col" class="border-0">Estatus</th>
                            <th scope="col" class="border-0 rounded-end">Acciones</th>
                        </tr>
                    </thead>

                    <!-- Table body START -->
                    <tbody>

                        <!-- Table row -->
                        @foreach ($courses as $course)
                            <tr>
                                <!-- Table data -->
                                <td>
                                    <div class="d-flex align-items-center position-relative">
                                        <!-- Image -->
                                        <div class="w-60px">
                                            <img src="assets/images/courses/4by3/08.jpg" class="rounded" alt="">
                                        </div>
                                        <!-- Title -->

                                        <h6 class="table-responsive-title mb-0 ms-2">
                                            <a href="#" class="stretched-link">{{ $course->title }}</a>
                                        </h6>
                                    </div>
                                </td>

                                <!-- Table data -->
                                <td>
                                    <div class="d-flex align-items-center mb-3">
                                        <!-- Avatar -->
                                        <div class="avatar avatar-xs flex-shrink-0">
                                            <img class="avatar-img rounded-circle" src="assets/images/avatar/09.jpg"
                                                alt="avatar">
                                        </div>
                                        <!-- Info -->
                                        <div class="ms-2">
                                            <h6 class="mb-0 fw-light">{{ $course->user->full_name }}</h6>
                                        </div>
                                    </div>
                                </td>


                                <!-- Table data -->

                                @php
                                    \Carbon\Carbon::setlocale(config('app.locale'));
                                @endphp
                                <td>{{ \Carbon\Carbon::parse($course->created_at)->diffForHumans() }}</td>

                                <!-- Table data -->
                                <td> <span class="badge text-bg-primary">Beginner</span> </td>

                                <!-- Table data -->
                                <td>$350</td>

                                <!-- Table data -->
                                <td> <span
                                        class="badge bg-warning bg-opacity-15 text-warning">{{ $course->state->name }}</span>
                                </td>

                                <!-- Table data -->
                                <td>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <a href="{{ route('course.edit', $course->id) }}"
                                                class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Editar">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        </div>

                                        <div class="col-md-4">
                                            <a href="{{ route('course.copy', $course->id) }}"
                                                class="btn btn-info-soft btn-round me-1 mb-1 mb-md-0"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Copiar">
                                                <i class="bi bi-clipboard-data"></i>
                                            </a>
                                        </div>

                                        <div class="col-md-3">
                                            <form method="post" action="{{ route('course.delete', $course->id) }}"
                                                class="form-horizontal form-label-left">
                                                @csrf
                                                {{ method_field('DELETE') }}
                                                <button type="button" class="btn btn-danger-soft btn-round mb-0 btn-delete"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Borrar"><i
                                                        class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                    <!-- Table body END -->
                </table>
                <!-- Table END -->
            </div>
            <!-- Course table END -->
        </div>
        <!-- Card body END -->

        <!-- Card footer START -->
        <div class="card-footer bg-transparent pt-0">
            <!-- Pagination START -->
            <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                {!! $courses->links('pagination::bootstrap-4') !!}
            </div>
            <!-- Pagination END -->
        </div>
        <!-- Card footer END -->
    </div>
    <!-- Card END -->
@endsection

@section('script')
    <script>
        $(document).ready(function() {

            $('.btn-delete').on('click', function() {
                btn = $(this);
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
                        btn.closest('form').submit();
                    }
                })

            })



        })
    </script>
@endsection
