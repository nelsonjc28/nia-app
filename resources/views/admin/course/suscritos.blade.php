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
            {{-- <div class="row g-3 align-items-center justify-content-between">
                <!-- Search bar -->
                <div class="col-md-8">
                    <form class="rounded position-relative" method="get" action="{{ route('suscritos', [$course->id]) }}">
                        <input class="form-control bg-body" name="search" type="search" placeholder="Search"
                            aria-label="Search" value="">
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
        <div class="card-body">
            <!-- Course table START -->
            <div class="table-responsive border-0 rounded-3">
                <!-- Table START -->
                <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                    <!-- Table head -->
                    <thead>
                        <tr>
                            <th scope="col" class="border-0 rounded-start">Estudiante</th>
                            <th scope="col" class="border-0">Curso</th>
                            <th scope="col" class="border-0">Progreso</th>
                            <th scope="col" class="border-0">Status</th>
                            <th scope="col" class="border-0 rounded-end">Acciones</th>
                        </tr>
                    </thead>

                    <!-- Table body START -->
                    <tbody>

                        <!-- Table row -->
                        {{-- @php
                        dd($suscritos, $completed_lessons);
                        @endphp --}}
                        @foreach ($suscritos as $key => $enlist)
                            <tr>
                                <!-- Table data -->
                                @php
                                    // dd($course->title);
                                @endphp
                                <td>
                                    <div class="d-flex align-items-center position-relative">
                                        <!-- Image -->
                                        <div class="w-60px">
                                            <img src="assets/images/courses/4by3/08.jpg" class="rounded" alt="">
                                        </div>
                                        <!-- Title -->

                                        <h6 class="table-responsive-title mb-0 ms-2">
                                            <a href="#" class="stretched-link">{{ $enlist->user->full_name }}</a>
                                        </h6>
                                    </div>
                                </td>

                                <!-- Table data -->
                                <td>
                                    <div class="d-flex align-items-center mb-3">
                                        <!-- Avatar -->
                                        <!-- Info -->
                                        <div class="ms-2">
                                            <h6 class="mb-0 fw-light">{{ $course->title }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="overflow-hidden">
                                        @php
                                            $percentege = number_format(
                                                (count($completed_lessons[$key]) / $total_completed_lessons[$key]) *
                                                    100,
                                                2,
                                            );
                                            // $percentege = 100;
                                        @endphp
                                        <h6 class="mb-0 text-end">{{ floor($percentege) . '%' }}</h6>
                                        <div class="progress progress-sm bg-primary bg-opacity-10">
                                            <div class="progress-bar bg-primary aos" role="progressbar"
                                                data-aos="slide-right" data-aos-delay="200" data-aos-duration="1000"
                                                data-aos-easing="ease-in-out" style="width: {{ $percentege . '%' }}"
                                                aria-valuenow="{{ $percentege }}" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <!-- Table data -->
                                <td>
                                    @if ($enlist->state->name == 'Activo')
                                        <span
                                            class="badge bg-warning bg-opacity-15 text-warning">{{ $enlist->state->name }}</span>
                                    @else
                                        <span
                                            class="badge bg-danger bg-opacity-15 text-danger">{{ $enlist->state->name }}</span>
                                    @endif
                                </td>
                                <!-- Table data -->
                                <td>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href={{ route('enlist.show', $enlist->id) }}
                                                class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Show">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <form method="post" action={{ route('enlist.delete', $enlist->id) }}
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
    </div>
    <!-- Card END -->
@endsection

@section('script')
    <script>
        $(document).ready(function() {

            $('.table').DataTable({
                ordering: true,
                responsive: true,
                language: {
                    emptyTable: "No hay datos disponibles en la tabla"
                }

            });

            $('.table').on('click', '.btn-delete', function() {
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
