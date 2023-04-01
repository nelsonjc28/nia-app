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
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <!-- Card header START -->
        <div class="card-header bg-light border-bottom">
            <!-- Search and select START -->
            <div class="row g-3 align-items-center justify-content-between">
                <!-- Search bar -->
                <div class="col-md-8">
                    <form class="rounded position-relative" method="get" action="{{ route('multiple.lessons') }}">
                        <input class="form-control bg-body" name="search" type="search" placeholder="Search"
                            aria-label="Search" value="">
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
        <div class="card-body">
            <!-- Course table START -->
            <div class="table-responsive border-0 rounded-3">
            
                <!-- Table START -->
                <table class="table table-dark-gray align-middle p-2 mb-0 table-hover">
                    <!-- Table head -->
                    <thead>
                        <tr>
                            <th scope="col" class="border-0 rounded-start">Course</th>
                            <th scope="col" class="border-0">Clase</th>
                            <th scope="col" class="border-0 rounded-end">Editar</th>
                        </tr>
                    </thead>

                    <!-- Table body START -->
                    <tbody>
                        @if ($coursesSearch !== null)
                            @foreach ($lessonsSearch as $key => $lessonSearch)
                            <tr>
                                <td>{{ $coursesSearch[$key]->title }}</td>
                                <td>{{ $lessonSearch->title }}</td>
                                <td>
                                    <a href="{{ route('editmultiple.lesson', $lessonSearch->id) }}"
                                        class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Show">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            @foreach ($courses as $key => $course)   
                                @foreach ($course->lessons as $lesson)    
                                <tr>
                                    <td>{{ $course->title }}</td>
                                    <td>{{ $lesson->title }}</td>
                                    <td>
                                        <a href="{{ route('editmultiple.lesson', $lesson->id) }}"
                                            class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Show">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach 
                            @endforeach
                        @endif

                        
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
    setTimeout(function() {
        $('.alert-success').fadeOut('fast');
    }, 5000); // tiempo en milisegundos (10 segundos)
</script>
@endsection
