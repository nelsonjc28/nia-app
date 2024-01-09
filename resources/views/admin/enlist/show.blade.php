@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Cursos</title>
@endsection
@section('content')
    <!-- Title -->
    {{-- <div class="row mb-3">
        <div class="col-12 d-sm-flex justify-content-between align-items-center">
            <h1 class="h3 mb-2 mb-sm-0">Cursos</h1>
            <a href="{{ route('course.create') }}" class="btn btn-sm btn-primary mb-0">Crear Curso</a>
        </div>
    </div> --}}

    <!-- Card START -->
    <div class="card bg-transparent border">

        <!-- Card header START -->
        <div class="card-header bg-light border-bottom">
            <!-- Search and select START -->
            <div class="row g-3 align-items-center justify-content-between">
                <!-- Search bar -->
                <div class="col-md-8">
                    {{-- <form class="rounded position-relative" method="get" action="{{ route('course') }}">
                        <input class="form-control bg-body" name="search" type="search" placeholder="Search"
                            aria-label="Search" value="">
                        <button
                            class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                            type="submit">
                            <i class="fas fa-search fs-6 "></i>
                        </button>
                    </form> --}}
                </div>
            </div>
            <!-- Search and select END -->
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <!-- Card header END -->

        <!-- Card body START -->
        <div style="padding-left: 20px">
            @php
                // dd($data);
            @endphp
            @if (array_key_exists('user', $data))
                <h3>{{ $data['user']->fullname . ' - ' . $data['course']->title }}</h3>
            @endif
        </div>

        <div class="card-body">
            <!-- Course table START -->
            <div class="table-responsive border-0 rounded-3">
                <!-- Table START -->
                <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                    <!-- Table head -->
                    <thead>
                        <tr>
                            <th scope="col" class="border-0 rounded-start">#</th>
                            <th scope="col" class="border-0">Título</th>
                            <th scope="col" class="border-0">Status</th>
                            <th scope="col" class="border-0 rounded-end">Acciones</th>
                        </tr>
                    </thead>

                    <!-- Table body START -->
                    <tbody>

                        @php
                            $chapterName = '';
                        @endphp
                        <!-- Table row -->
                        @foreach ($data['enlist_all'] as $key => $lesson)
                            @if ($chapterName != $lesson->lesson->chapter->name)
                                @php
                                    $chapterName = $lesson->lesson->chapter->name;
                                @endphp
                                <tr>
                                    <!-- Table data -->
                                    <td>
                                        <div class="d-flex align-items-center position-relative">
                                            <!-- Title -->
                                            <h6 class="table-responsive-title mb-0 ms-2">
                                                <a href="#" class="stretched-link"></a>
                                            </h6>
                                        </div>
                                    </td>
                                    <!-- Table data -->
                                    <td>
                                        <div class="d-flex align-items-center mb-3">
                                            <!-- Avatar -->
                                            <!-- Info -->
                                            <div class="ms-2">
                                                <h6 class="mb-0 fw-light">{{ $chapterName }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <!-- Table data -->
                                    <td>
                                    </td>
                                    <!-- Table data -->
                                    <td>

                                    </td>

                                </tr>
                            @endif
                            <tr>
                                <!-- Table data -->
                                <td>
                                    <div class="d-flex align-items-center position-relative">
                                        <!-- Title -->
                                        <h6 class="table-responsive-title mb-0 ms-2">
                                            <a href="#" class="stretched-link">{{ $lesson->id }}</a>
                                        </h6>
                                    </div>
                                </td>
                                <!-- Table data -->
                                <td>
                                    <div class="d-flex align-items-center mb-3">
                                        <!-- Avatar -->
                                        <!-- Info -->
                                        <div class="ms-2">
                                            <h6 class="mb-0 fw-light">{{ $lesson->lesson->title }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <!-- Table data -->
                                <td>
                                    @php
                                        if ($lesson->statusLesson->id == '1') {
                                            $color = 'success';
                                        }
                                        if ($lesson->statusLesson->id == '2') {
                                            $color = 'dark';
                                        }
                                        if ($lesson->statusLesson->id == '3') {
                                            $color = 'warning';
                                        }
                                        if ($lesson->statusLesson->id == '4') {
                                            $color = 'danger';
                                        }
                                    @endphp
                                    <span
                                        class="badge bg-{{ $color }} bg-opacity-15 text-{{ $color }}">{{ $lesson->statusLesson->name == 'Aprobado' && $lesson->pdf != null ? 'Realizado' : $lesson->statusLesson->name }}</span>
                                </td>
                                <!-- Table data -->
                                <td>
                                    <div class="row">
                                        <div class="col-md-3">
                                            @if ($lesson->lesson->activity != null)
                                                <a href="{{ route('enlist_lesson.evaluar', $lesson->id) }}"
                                                    class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Evaluar">
                                                    <i class="fas fa-pencil-ruler"></i>
                                                </a>
                                            @endif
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


            setTimeout(function() {
                $('.alert-success').fadeOut('fast');
            }, 5000);
        })
    </script>
@endsection
