@extends('layouts.student.app_student')

@section('title')
    <title>Dashboard</title>
@endsection


@section('content')
    <!-- =======================
                                  Page Banner START -->
    <section class="pt-0">
        <div class="container-fluid px-0">
            <div class="card bg-blue h-100px h-md-200px rounded-0"
                style="background:url({{ asset('images/pattern/04.png') }}) no-repeat center center; background-size:cover;">
            </div>
        </div>
        <div class="container mt-n4">
            <div class="row">
                <div class="col-12">
                    <div class="card bg-transparent card-body pb-0 px-0 mt-2 mt-sm-0">
                        <div class="row d-sm-flex justify-sm-content-between mt-2 mt-md-0">
                            <!-- Avatar -->
                            <div class="col-auto">
                                <div class="avatar avatar-xxl position-relative mt-n3">
                                    <img class="avatar-img rounded-circle border border-white border-2 shadow"
                                        src="{{ Auth::user()->image ? asset('profile/' . Auth::user()->image->image) : asset('images/user.png') }}"
                                        alt="image profile">
                                    <span
                                        class="badge text-bg-success rounded-pill position-absolute top-50 start-100 translate-middle mt-4 mt-md-5 ms-n3 px-md-3">Pro</span>
                                </div>
                            </div>
                            <!-- Profile info -->
                            <div class="col d-sm-flex justify-content-between align-items-center">
                                <div>
                                    <h1 class="my-1 fs-4">{{ Auth::user()->full_name }}</h1>
                                    <ul class="list-inline mb-0">
                                        <li class="list-inline-item me-3 mb-1 mb-sm-0">
                                            <span class="h6">{{ array_sum($completed_courses) }}</span>
                                            <span class="text-body fw-light">Cursos Completados </span>
                                        </li>
                                        <li class="list-inline-item me-3 mb-1 mb-sm-0">
                                            <span class="h6">{{ array_sum($total_completed_lessons) }}</span>
                                            <span class="text-body fw-light">lecciones Completadas </span>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Button -->
                                <div class="mt-2 mt-sm-0">
                                    <a href="{{ route('myCourses') }}" class="btn btn-outline-primary mb-0">Ver mis
                                        cursos</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Advanced filter responsive toggler START -->
                    <!-- Divider -->
                    <hr class="d-xl-none">
                    <div class="col-12 col-xl-3 d-flex justify-content-between align-items-center">
                        <a class="h6 mb-0 fw-bold d-xl-none" href="#">Menu</a>
                        <button class="btn btn-primary d-xl-none" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>
                    <!-- Advanced filter responsive toggler END -->
                </div>
            </div>
        </div>
    </section>
    <!-- =======================
                                  Page Banner END -->

    <!-- =======================
                                  Page content START -->
    <section class="pt-0">
        <div class="container">
            <div class="row">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <!-- Left sidebar START -->
                <div class="col-xl-3">
                    <!-- Responsive offcanvas body START -->
                    <div class="offcanvas-xl offcanvas-end" tabindex="-1" id="offcanvasSidebar"
                        aria-labelledby="offcanvasSidebarLabel">
                        <!-- Offcanvas header -->
                        <div class="offcanvas-header bg-light">
                            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Mi perfil</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
                        </div>
                        <!-- Offcanvas body -->
                        <div class="offcanvas-body p-3 p-xl-0">
                            <div class="bg-dark border rounded-3 pb-0 p-3 w-100">
                                <!-- Dashboard menu -->
                                <div class="list-group list-group-dark list-group-borderless">
                                    <a class="list-group-item {{ url()->current() == route('dashboard.student') ? 'active' : '' }}"
                                        href="{{ route('dashboard.student') }}"><i
                                            class="bi bi-ui-checks-grid fa-fw me-2"></i>Dashboard</a>

                                    <a class="list-group-item {{ url()->current() == route('myCourses') ? 'active' : '' }}"
                                        href="{{ route('myCourses') }}"><i class="bi bi-basket fa-fw me-2"></i>Mis
                                        Cursos</a>
                                    <a class="list-group-item" href="/my/resources"><i
                                            class="fas fa-list fa-fw me-2"></i>Mis
                                        recursos</a>
                                    <a class="list-group-item {{ url()->current() == route('student.profile', [Auth::user()->id]) ? 'active' : '' }}"
                                        href="{{ route('student.profile', [Auth::user()->id]) }}"><i
                                            class="bi bi-pencil-square fa-fw me-2"></i>Editar Perfil</a>
                                    <a class="list-group-item text-danger bg-danger-soft-hover"
                                        href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();"><i
                                            class="fas fa-sign-out-alt fa-fw me-2"></i>Cerrar
                                        sesión</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Responsive offcanvas body END -->
                </div>
                <!-- Left sidebar END -->

                <!-- Main content START -->
                <div class="col-xl-9">

                    <!-- Counter boxes START -->
                    <div class="row mb-4">
                        <!-- Counter item -->
                        <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
                            <div
                                class="d-flex justify-content-center align-items-center p-4 bg-orange bg-opacity-15 rounded-3">
                                <span class="display-6 lh-1 text-orange mb-0"><i class="fas fa-tv fa-fw"></i></span>
                                <div class="ms-4">
                                    <div class="d-flex">
                                        <h5 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                                            data-purecounter-end="{{ count($courses) }}" data-purecounter-delay="200">
                                            {{ count($courses) }}
                                        </h5>
                                    </div>
                                    <p class="mb-0 h6 fw-light">Cursos Totales {{ count($courses) }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Counter item -->
                        <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
                            <div
                                class="d-flex justify-content-center align-items-center p-4 bg-purple bg-opacity-15 rounded-3">
                                <span class="display-6 lh-1 text-purple mb-0"><i
                                        class="fas fa-clipboard-check fa-fw"></i></span>
                                <div class="ms-4">
                                    <div class="d-flex">
                                        <h5 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                                            data-purecounter-end="{{ array_sum($total_completed_lessons) }}"
                                            data-purecounter-delay="200">
                                            {{ array_sum($total_completed_lessons) }}</h5>
                                    </div>
                                    <p class="mb-0 h6 fw-light">Lecciones Completadas</p>
                                </div>
                            </div>
                        </div>
                        <!-- Counter item -->
                        <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
                            <div
                                class="d-flex justify-content-center align-items-center p-4 bg-success bg-opacity-10 rounded-3">
                                <span class="display-6 lh-1 text-success mb-0"><i class="fas fa-medal fa-fw"></i></span>
                                <div class="ms-4">
                                    <div class="d-flex">
                                        <h5 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                                            data-purecounter-end="{{ count($certificates) }}"
                                            data-purecounter-delay="300">
                                            {{ count($certificates) }}</h5>
                                    </div>
                                    <a href="{{ route('dashboard.student', ['certificados']) }}">
                                        <p class="mb-0 h6 fw-light">Certificados</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Counter boxes END -->

                    <div class="card bg-transparent border rounded-3">
                        <!-- Card header START -->
                        <div class="card-header bg-transparent border-bottom">
                            <h3 class="mb-0">Mis Cursos</h3>
                        </div>
                        <!-- Card header END -->

                        <!-- Card body START -->
                        <div class="card-body">

                            <div class="table-responsive border-0">
                                @if ($tabla_certificados == 'Yes')
                                    <table class="table table-dark-gray align-middle p-2 mb-0 table-hover" id="myTable">
                                        <!-- Table head -->
                                        <thead>
                                            <tr>
                                                <th scope="col" class="border-0 rounded-start">Course Title</th>
                                                <th scope="col" class="border-0 rounded-end">Action</th>
                                            </tr>
                                        </thead>

                                        <!-- Table body START -->
                                        <tbody>
                                            <!-- Table item -->
                                            @foreach ($certificates as $key => $certificate)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="mb-0 ms-2">
                                                                <h6>{{ $certificate->course->title }}</h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('certificate.show', [$certificate->enlist_id, $certificate->user_id]) }}"
                                                            class="btn btn-sm btn-primary-soft me-1 mb-1 mb-md-0"><i
                                                                class="fas fa-medal fa-fw"></i>Descargar</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <!-- Table body END -->
                                    </table>
                                @else
                                    <table class="table table-dark-gray align-middle p-2 mb-0 table-hover" id="myTable">
                                        <!-- Table head -->
                                        <thead>
                                            <tr>
                                                <th scope="col" class="border-0 rounded-start">Curso</th>
                                                <th scope="col" class="border-0">Lecciones</th>
                                                <th scope="col" class="border-0">Completadas</th>
                                                <th scope="col" class="border-0 rounded-end">Acciones</th>
                                            </tr>
                                        </thead>

                                        <!-- Table body START -->
                                        <tbody>
                                            <!-- Table item -->
                                            @foreach ($courses as $key => $course)
                                                <tr>
                                                    <!-- Table data -->
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="mb-0 ms-2">
                                                                <!-- Title -->
                                                                <h6><a href="#">{{ $course->title }}</a></h6>
                                                                <!-- Info -->
                                                                <div class="overflow-hidden">
                                                                    @php
                                                                            $percentege = 0;

                                                                        if ($total_completed_lessons[$key] != 0) {
                                                                            
                                                                            $percentege = number_format((count($completed_lessons[$key]) / $total_completed_lessons[$key]) * 100, 2);
                                                                        }
                                                                    @endphp
                                                                    <h6 class="mb-0 text-end">
                                                                        {{ floor($percentege) . '%' }}</h6>
                                                                    <div
                                                                        class="progress progress-sm bg-primary bg-opacity-10">
                                                                        <div class="progress-bar bg-primary aos"
                                                                            role="progressbar" data-aos="slide-right"
                                                                            data-aos-delay="200" data-aos-duration="1000"
                                                                            data-aos-easing="ease-in-out"
                                                                            style="width: {{ $percentege . '%' }}"
                                                                            aria-valuenow="{{ $percentege }}"
                                                                            aria-valuemin="0" aria-valuemax="100">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $lessons_by_enlist[$key] }}</td>
                                                    <td>{{ count($completed_lessons[$key]) }}</td>
                                                    <td>
                                                        @if ($lessons_by_enlist[$key] == count($completed_lessons[$key]))
                                                            <button
                                                                class="btn btn-sm btn-success me-1 mb-1 mb-x;-0 disabled"><i
                                                                    class="bi bi-check me-1"></i>Complete</button>
                                                            {{-- <a href="#" class="btn btn-sm btn-light me-1"><i class="bi bi-arrow-repeat me-1"></i>Restart</a> --}}
                                                        @else
                                                            <a href="/course/content/{{ $enlists[$key]->id }}"
                                                                class="btn btn-sm btn-primary-soft me-1 mb-1 mb-md-0"><i
                                                                    class="bi bi-play-circle me-1"></i>Continue</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <!-- Table body END -->
                                    </table>
                                @endif

                            </div>

                            <!-- Pagination END -->
                        </div>
                        <!-- Card body START -->
                    </div>
                    <!-- Main content END -->
                </div><!-- Row END -->
            </div>
        </div>
    </section>
    <!-- =======================
                                  Page content END -->
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable({
                "paging": true,
                "scrollY": false,
                "lengthChange": false,
                "lengthMenu": [10],
                "searching": true,
                "ordering": false,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "orderCellsTop": false,
                "fixedHeader": false,

            });

        });
    </script>
@endsection
