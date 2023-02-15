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
                    <div class="card bg-transparent card-body p-0">
                        <div class="row d-flex justify-content-between">
                            <!-- Avatar -->
                            <div class="col-auto mt-4 mt-md-0">
                                <div class="avatar avatar-xxl mt-n3">
                                    <img class="avatar-img rounded-circle border border-white border-3 shadow" src="assets/images/avatar/01.jpg" alt="">
                                </div>
                            </div>
                            <!-- Profile info -->
                            <div class="col d-md-flex justify-content-between align-items-center mt-4">
                                <div>
                                    <h1 class="my-1 fs-4">Lori Stevens <i class="bi bi-patch-check-fill text-info small"></i></h1>
                                    <ul class="list-inline mb-0">
                                        <li class="list-inline-item h6 fw-light me-3 mb-1 mb-sm-0"><i class="fas fa-star text-warning me-2"></i>4.5/5.0</li>
                                        <li class="list-inline-item h6 fw-light me-3 mb-1 mb-sm-0"><i class="fas fa-user-graduate text-orange me-2"></i>12k Enrolled Students</li>
                                        <li class="list-inline-item h6 fw-light me-3 mb-1 mb-sm-0"><i class="fas fa-book text-purple me-2"></i>25 Courses</li>
                                    </ul>
                                </div>
                                <!-- Button -->
                                <div class="d-flex align-items-center mt-2 mt-md-0">
                                    <a href="instructor-create-course.html" class="btn btn-success mb-0">Create a course</a>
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
                            <form class="row g-4">
    
                                <!-- Profile picture -->
                                <div class="col-12 justify-content-center align-items-center">
                                    <label class="form-label">Profile picture</label>
                                    <div class="d-flex align-items-center">
                                        <label class="position-relative me-4" for="uploadfile-1" title="Replace this pic">
                                            <!-- Avatar place holder -->
                                            <span class="avatar avatar-xl">
                                                <img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="assets/images/avatar/07.jpg" alt="">
                                            </span>
                                            <!-- Remove btn -->
                                            <button type="button" class="uploadremove"><i class="bi bi-x text-white"></i></button>
                                        </label>
                                        <!-- Upload button -->
                                        <label class="btn btn-primary-soft mb-0" for="uploadfile-1">Change</label>
                                        <input id="uploadfile-1" class="form-control d-none" type="file">
                                    </div>
                                </div>
    
                                <!-- Full name -->
                                <div class="col-12">
                                    <label class="form-label">Full name</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" value="Lori" placeholder="First name">
                                        <input type="text" class="form-control" value="Stevens" placeholder="Last name">
                                    </div>
                                </div>
    
                                <!-- Username -->
                                <div class="col-md-6">
                                    <label class="form-label">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Eduport.com</span>
                                        <input type="text" class="form-control" value="loristev">
                                    </div>
                                </div>
    
                                <!-- Email id -->
                                <div class="col-md-6">
                                    <label class="form-label">Email id</label>
                                    <input class="form-control" type="email" value="example@gmail.com"  placeholder="Email">
                                </div>
    
                                <!-- Phone number -->
                                <div class="col-md-6">
                                    <label class="form-label">Phone number</label>
                                    <input type="text" class="form-control" value="1234567890" placeholder="Phone number">
                                </div>
    
                                <!-- Location -->
                                <div class="col-md-6">
                                    <label class="form-label">Location</label>
                                    <input class="form-control" type="text" value="California">
                                </div>
                                
                                <!-- About me -->
                                <div class="col-12">
                                    <label class="form-label">About me</label>
                                    <textarea class="form-control" rows="3">I’ve found a way to get paid for my favorite hobby, and do so while following my dream of traveling the world.</textarea>
                                    <div class="form-text">Brief description for your profile.</div> 
                                </div>
    
                                <!-- Education -->
                                <div class="col-12">
                                    <label class="form-label">Education</label>
                                    <input class="form-control mb-2" type="text" value="Bachelor in Computer Graphics">
                                    <input class="form-control mb-2" type="text" value="Masters in Computer Graphics">
                                    <button class="btn btn-sm btn-light mb-0"><i class="bi bi-plus me-1"></i>Add more</button>
                                </div>
    
                                <!-- Save button -->
                                <div class="d-sm-flex justify-content-end">
                                    <button type="button" class="btn btn-primary mb-0">Save changes</button>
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