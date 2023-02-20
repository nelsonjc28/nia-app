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
                                                <img class="avatar-img rounded-circle border border-white border-3 shadow"
                                                    src="{{ $user->img_profile ? asset('profile/' . $user->img_profile) : asset('images/user.jpg') }}"
                                                    alt="">
                                                <span
                                                    class="badge text-bg-success rounded-pill position-absolute top-50 start-100 translate-middle mt-4 mt-md-5 ms-n3 px-md-3">Pro</span>
                                            </div>
                                        </div>
                                        <!-- Profile info -->
                                        <div class="col d-sm-flex justify-content-between align-items-center">
                                            <div>
                                                <h1 class="my-1 fs-4">{{ $user->full_name }}</h1>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item me-3 mb-1 mb-sm-0">
                                                        <span class="h6">{{ array_sum($completed_courses) }}</span>
                                                        <span class="text-body fw-light">Completed courses</span>
                                                    </li>
                                                    <li class="list-inline-item me-3 mb-1 mb-sm-0">
                                                        <span class="h6">{{ array_sum($total_completed_lessons) }}</span>
                                                        <span class="text-body fw-light">Completed lessons</span>
                                                    </li>
                                                </ul>
                                            </div>
                                            <!-- Button -->
                                            <div class="mt-2 mt-sm-0">
                                                <a href="{{ route('myCourses') }}" class="btn btn-outline-primary mb-0">View my
                                                    courses</a>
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
                                    <a class="list-group-item {{ url()->current() == route('dashboard.student') ? 'active' : '' }}" href="{{route('dashboard.student')}}"><i
                                            class="bi bi-ui-checks-grid fa-fw me-2"></i>Dashboard</a>
                                    <a class="list-group-item" href="student-subscription.html"><i
                                            class="bi bi-card-checklist fa-fw me-2"></i>Mis Subscripciones</a>
                                    <a class="list-group-item {{ url()->current() == route('myCourses') ? 'active' : '' }}" href="{{ route('myCourses') }}"><i
                                            class="bi bi-basket fa-fw me-2"></i>Mis Cursos</a>
                                    <a class="list-group-item" href="student-course-resume.html"><i
                                            class="far fa-fw fa-file-alt me-2"></i>Curso Resumen</a>
                                    <a class="list-group-item" href="student-quiz.html"><i
                                            class="bi bi-question-diamond fa-fw me-2"></i>Quiz</a>
                                    <a class="list-group-item" href="student-payment-info.html"><i
                                            class="bi bi-credit-card-2-front fa-fw me-2"></i>Payment info</a>
                                    <a class="list-group-item" href="student-bookmark.html"><i
                                            class="bi bi-cart-check fa-fw me-2"></i>Wishlist</a>
                                    <a class="list-group-item {{ url()->current() == route('student.profile', [Auth::user()->id]) ? 'active' : '' }}" href="{{route('student.profile', [Auth::user()->id])}}"><i
                                            class="bi bi-pencil-square fa-fw me-2"></i>Editar Perfil</a>
                                    <a class="list-group-item" href="instructor-setting.html"><i
                                            class="bi bi-gear fa-fw me-2"></i>Configuracion</a>
                                    <a class="list-group-item" href="eliminar-profile.html"><i
                                            class="bi bi-trash fa-fw me-2"></i>Eliminar Perfil</a>
                                    <a class="list-group-item text-danger bg-danger-soft-hover" href="#"><i
                                            class="fas fa-sign-out-alt fa-fw me-2"
                                            onclick="event.preventDefault();
                                            document.getElementById('logout-form').submit();"></i>Cerrar
                                        sesion</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Responsive offcanvas body END -->
                </div>
                <!-- Left sidebar END -->

                <!-- Main content START -->
                <div class="col-xl-9">

                    <!-- Counter boxes END -->
                    <div class="card bg-transparent border rounded-3">
                        <!-- Card header -->
                        <div class="card-header bg-transparent border-bottom">
                            <h3 class="card-header-title mb-0">Edit Profile</h3>
                        </div>
                        <!-- Card body START -->
                        <div class="card-body">
                            <!-- Form -->
                            <form class="row g-4" action="{{ route('student.profileupdate', [$user->id]) }}"   method="post"  enctype="multipart/form-data">
                                 @csrf
                                <!-- Profile picture -->
                                <div class="col-12 justify-content-center align-items-center">
                                    <label class="form-label">Profile picture</label>
                                    <div class="d-flex align-items-center">
                                        <label class="position-relative me-4" for="uploadfile-1" title="Replace this pic">
                                            <!-- Avatar place holder -->
                                            <span class="avatar avatar-xl">
                                                <img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="{{ asset('profile/' . $user->img_profile) }}" alt="">
                                            </span>
                                        </label>
                                        <!-- Upload button -->
                                        <label class="btn btn-primary-soft mb-0" for="uploadfile-1">Change</label>
                                        <input id="uploadfile-1" class="form-control d-none" type="file" name="img_profile">
                                    </div>
                                </div>
    
                                <!-- Full name -->
                                <div class="col-md-6">
                                    <label class="form-label">Name</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" value="{{ $user->name }}" placeholder="First name" name="name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" value="{{ $user->last_name }}" placeholder="Last name" name="last_name">
                                </div>
                                <!-- Email id -->
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input class="form-control" type="email" value="{{ $user->email }}"  placeholder="Email" name="email">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Change Password</label>
                                    <input class="form-control" type="password" value="" name="password">
                                </div>
    
                                <!-- Phone number -->
                                <div class="col-md-6">
                                    <label class="form-label">Phone number</label>
                                    <input type="text" class="form-control" value="{{ $user->cell_phone }}" placeholder="Phone number" name="phone_number">
                                </div>
                                <!-- Save button -->
                                <div class="d-sm-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary mb-0">Save changes</button>
                                </div>
                            </form>
                        </div>
                        <!-- Card body END -->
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
    $(document).ready( function () {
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