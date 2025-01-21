@extends('layouts.admin.app')

@section('title')
    <title>Cursos Nia - Dashboard</title>
@endsection

@section('content')
    <!-- Title -->
    <div class="row">
        <div class="col-12 mb-3">
            <h1 class="h3 mb-2 mb-sm-0">Dashboard</h1>
        </div>
    </div>

    <!-- Counter boxes START -->
    <div class="row g-4 mb-4">
        <!-- Counter item -->
        <div class="col-md-6 col-xxl-3">
            <div class="card card-body bg-warning bg-opacity-15 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <!-- Digit -->
                    <div>
                        <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                            data-purecounter-end="{{ $courses }}" data-purecounter-delay="200">0</h2>
                        <span class="mb-0 h6 fw-light">Cursos</span>
                    </div>
                    <!-- Icon -->
                    <div class="icon-lg rounded-circle bg-warning text-white mb-0"><i class="fas fa-tv fa-fw"></i></div>
                </div>
            </div>
        </div>

        <!-- Counter item -->
        <div class="col-md-6 col-xxl-3">
            <div class="card card-body bg-purple bg-opacity-10 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <!-- Digit -->
                    <div>
                        <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                            data-purecounter-end="{{ $categories }}" data-purecounter-delay="200">0</h2>
                        <span class="mb-0 h6 fw-light">Categorias</span>
                    </div>
                    <!-- Icon -->
                    <div class="icon-lg rounded-circle bg-purple text-white mb-0"><i class="fas fa-user-tie fa-fw"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Counter item -->
        <div class="col-md-6 col-xxl-3">
            <div class="card card-body bg-primary bg-opacity-10 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <!-- Digit -->
                    <div>
                        <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                            data-purecounter-end="{{ $students }}" data-purecounter-delay="200">0</h2>
                        <span class="mb-0 h6 fw-light">Estudiantes</span>
                    </div>
                    <!-- Icon -->
                    <div class="icon-lg rounded-circle bg-primary text-white mb-0"><i
                            class="fas fa-user-graduate fa-fw"></i></div>
                </div>
            </div>
        </div>

        <!-- Counter item -->
        <div class="col-md-6 col-xxl-3">
            <div class="card card-body bg-success bg-opacity-10 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <!-- Digit -->
                    <div>
                        <div class="d-flex">
                            <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                                data-purecounter-end="{{ $enlists }}" data-purecounter-delay="200">0</h2>
                        </div>
                        <span class="mb-0 h6 fw-light">Ordenes</span>
                    </div>
                    <!-- Icon -->
                    <div class="icon-lg rounded-circle bg-success text-white mb-0"><i
                            class="bi bi-clipboard-heart-fill"></i></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Counter boxes END -->

    <!-- Chart and Ticket START -->
    <div class="row g-4 mb-4">

        <!-- Ticket START -->
        @if (Auth::user()->role_id == 1)
            <div class="col-xxl-4">
                <div class="card shadow h-100">
                    <!-- Card header -->
                    <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
                        <h5 class="card-header-title">Ultimos usuarios</h5>
                    </div>

                    <!-- Card body START -->
                    <div class="card-body p-4">
                        @foreach ($lastUsers as $user)
                            <!-- Ticket item START -->
                            <div class="d-flex justify-content-between position-relative">
                                <div class="d-sm-flex">
                                    <!-- Avatar -->
                                    <div class="avatar avatar-md flex-shrink-0">
                                        <img class="avatar-img rounded-circle"
                                            src="{{ $user->image ? asset('profile/' . $user->image->image) : asset('images/user.jpg') }}"
                                            alt="avatar">
                                    </div>
                                    <!-- Info -->
                                    <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                        <h6 class="mb-0"><a href="#"
                                                class="stretched-link">{{ $user->full_name }}</a>
                                        </h6>
                                        <span
                                            class="small">{{ \Carbon\Carbon::parse($user->created_at)->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Ticket item END -->

                            <hr><!-- Divider -->
                        @endforeach

                    </div>
                    <!-- Card body END -->
                </div>
            </div>
        @endif
        <!-- Ticket END -->
        <div class="col-xxl-8">
            <div class="card shadow h-100">
                <!-- Card header -->
                <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
                    <h5 class="card-header-title">Ultimos pedidos</h5>
                </div>

                <!-- Card body START -->
                <div class="card-body p-4">
                    <div class="table-responsive border-0 rounded-3">
                        <!-- Table START -->
                        <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                            <!-- Table head -->
                            <thead>
                                <tr>
                                    <th scope="col" class="border-0 rounded-start">Nombre</th>
                                    <th scope="col" class="border-0">Curso</th>
                                    <th scope="col" class="border-0">fecha</th>
                                </tr>
                            </thead>

                            <!-- Table body START -->
                            <tbody>

                                <!-- Table row -->
                                @foreach ($lastEnlists as $enlist)
                                    <tr>
                                        <!-- Table data -->

                                        <td>
                                            {{ $enlist->user->full_name }}
                                        </td>
                                        <td>
                                            {{ $enlist->course->title }}
                                        </td>


                                        <!-- Table data -->

                                        @php
                                            \Carbon\Carbon::setlocale(config('app.locale'));
                                        @endphp
                                        <td>{{ \Carbon\Carbon::parse($enlist->created_at)->format('d-M-Y') }}</td>


                                        <!-- Table data -->
                                    </tr>
                                @endforeach
                            </tbody>
                            <!-- Table body END -->
                        </table>
                        <!-- Table END -->
                    </div>

                </div>
                <!-- Card body END -->
            </div>
        </div>
    </div>
    <!-- Chart and Ticket END -->

    <!-- Top listed Cards START -->
    <div class="row g-4">

        <!-- Top instructors START -->
        @if (Auth::user()->role_id == 1)
            <div class="col-lg-6 col-xxl-4">
                <div class="card shadow h-100">

                    <!-- Card header -->
                    <div class="card-header border-bottom d-flex justify-content-between align-items-center p-4">
                        <h5 class="card-header-title">Instructores</h5>
                        <a href="{{ route('instructor') }}" class="btn btn-link p-0 mb-0">Ver todo</a>
                    </div>



                    <!-- Card body START -->
                    <div class="card-body p-4">
                        @foreach ($instructors as $item)
                            <div class="d-sm-flex justify-content-between align-items-center">
                                <!-- Avatar and info -->
                                <div class="d-sm-flex align-items-center mb-1 mb-sm-0">
                                    <!-- Avatar -->
                                    <div class="avatar avatar-md flex-shrink-0">
                                        <img class="avatar-img rounded-circle"
                                            src="{{ $item['instructor']->image ? asset('profile/' . $item['instructor']->image->image) : asset('images/user.jpg') }}"
                                            alt="avatar">
                                    </div>
                                    <!-- Info -->
                                    <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                        <h6 class="mb-1">{{ $item['instructor']->full_name }}<i
                                                class="bi bi-patch-check-fill text-info small ms-1"></i>
                                        </h6>
                                        <ul class="list-inline mb-0 small">
                                            <li class="list-inline-item fw-light me-2 mb-1 mb-sm-0"><i
                                                    class="fas fa-book text-purple me-1"></i>{{ $item['courses'] }}
                                                Cursos
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                <!-- Button -->
                            </div>
                            <hr><!-- Divider -->
                        @endforeach
                    </div>
                    <!-- Card body END -->
                </div>
            </div>
        @endif

        <!-- Top instructors END -->

        <!-- Notice Board START -->
        <div class="col-lg-6 col-xxl-4">
            <div class="card shadow h-100">
                <!-- Card header -->
                <div class="card-header border-bottom p-4">
                    <h5 class="card-header-title">Cursos Recientes</h5>
                </div>


                <!-- Card body START -->
                <div class="card-body p-4">
                    @foreach ($lastCourses as $course)
                        <!-- Ticket item START -->
                        <div class="d-flex justify-content-between position-relative">
                            <div class="d-sm-flex">
                                <!-- Avatar -->
                                @php
                                             $img =  App\Models\Image::where('imageable_id', $course->id)->where('imageable_type', get_class($course))->orderBy('id','DESC')->first();

                                            @endphp
                                            @if ($img)
                                            <div class="avatar avatar-md flex-shrink-0">
                                                <img class="avatar-img rounded-circle"
                                                    src="{{ asset('courses/coverImg/' . $img->image) }}" alt="avatar">
                                            </div>
                                            @endif
                                
                                <!-- Info -->
                                <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                    <h6 class="mb-0"><a href="#" class="stretched-link">{{ $course->title }}</a>
                                    </h6>
                                    <span
                                        class="small">{{ \Carbon\Carbon::parse($course->created_at)->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        <!-- Ticket item END -->

                        <hr><!-- Divider -->
                    @endforeach

                </div>
                <!-- Card body END -->
            </div>
        </div>
    </div>
    <!-- Notice Board END -->


    </div>
    <!-- Top listed Cards END -->
@endsection
