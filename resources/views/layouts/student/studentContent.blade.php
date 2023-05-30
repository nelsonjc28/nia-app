<!DOCTYPE html>
<html lang="es">

<head>
    @yield('title')

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Webestica.com">
    <meta name="description" content="Eduport- LMS, Education and Course Theme">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">



    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/logo/favicon.png') }}">


    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&family=Roboto:wght@400;500;700&display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/apexcharts/css/apexcharts.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/overlay-scrollbar/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/choices/css/choices.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/aos/aos.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('fontawesome/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('fontawesome/all.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('fontawesome-iconpicker.min.css') }}">

    <!-- Theme CSS -->
    <link id="style-switch" rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link id="style-switch" rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.3/css/buttons.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
        .dataTables_wrapper .dataTables_filter {
            float: none;
            text-align: center;
        }
    </style>

</head>

<body class="d-flex flex-column min-vh-100 ">

    <!-- Header START -->
    <header class="navbar-light navbar-sticky">
        <!-- Logo Nav START -->
        <nav class="navbar navbar-expand-xl shadow border-bottom border-light px-3 px-md-5">
            <!-- Logo START -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <img class="light-mode-item logo_navbar" src="{{ asset('images/logo/logo-nia.png') }}" alt="logo">
                <img class="dark-mode-item logo_navbar" src="{{ asset('images/logo/logo-nia-white.png') }}"
                    alt="logo">
            </a>
            <!-- Logo END -->

            <!-- Responsive navbar toggler -->
            <button class="navbar-toggler ms-auto d-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-animation">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>

            <!-- Main navbar START -->
            <div class="navbar-collapse w-100 collapse" id="navbarCollapse">

                <!-- Nav Main menu END -->

                <!-- Nav Search START -->

                <!-- Nav Search END -->
            </div>
            <!-- Main navbar END -->

            <!-- Profile START -->
            @guest
                <div class="nav-item col-md-1">
                    <a class="nav-link" href="{{ route('login') }}">Iniciar sesion</a>
                </div>

                <div class="nav-item col-md-1  ms-3">
                    <a class="nav-link" href="{{ route('register') }}">Registrate</a>
                </div>
            @else
                <div class="nav-item mx-2 dropdown ms-auto" id="notification">
                    <!-- Notification button -->
                    <a class="btn btn-notification-custom px-1 mb-0" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false" data-bs-auto-close="outside">
                        <i class="fas fa-bell fa-lg text-primary"></i>
                    </a>
                    <!-- Notification dote -->
                    {{-- <span class="notif-badge animation-blink"></span> --}}

                    <!-- Notification dropdown menu START -->
                    <div class="dropdown-menu dropdown-animation dropdown-menu-end dropdown-menu-size-md p-0 shadow-lg border-0"
                        id="notificationList">
                        <div class="card bg-transparent">
                            <div
                                class="card-header bg-transparent border-bottom py-4 d-flex justify-content-between align-items-center">
                                <h6 class="m-0">Notificaciones <span
                                        class="badge bg-danger bg-opacity-10 text-danger ms-2"
                                        id="TotalNotification"></span></h6>
                                <a class="small" onclick="deleteNotifications()">Borrar todo</a>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-unstyled list-group-flush" id="notificationContent">
                                    <!-- Notif item -->

                                </ul>
                            </div>
                            <!-- Button -->
                            {{-- <div class="card-footer bg-transparent border-0 py-3 text-center position-relative">
                                    <a href="#" class="stretched-link">See all incoming activity</a>
                                </div> --}}
                        </div>
                    </div>
                    <!-- Notification dropdown menu END -->
                </div>
                <div class="nav-item col-auto me-3 d-flex">
                    <a class="nav-link no-wrap" href="{{ route('myCourses') }}">Mis cursos</a>
                </div>
                <div class="nav-item col-auto me-1 d-flex">
                    <a class="nav-link no-wrap" href="{{ route('myResources') }}">Mis recursos</a>
                </div>

                <div class="dropdown ms-1 ms-lg-0">
                    <a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button"
                        data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img class="avatar-img rounded-circle"
                            src="{{ Auth::user()->image ? asset('profile/' . Auth::user()->image->image) : asset('images/user.png') }}"
                            alt="avatar">
                    </a>

                    <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" id="profileMenu"
                        aria-labelledby="profileDropdown">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                        <!-- Profile info -->
                        <li class="px-3 mb-3">
                            <div class="d-flex align-items-center">
                                <!-- Avatar -->
                                <div class="avatar me-3">
                                    <img class="avatar-img rounded-circle shadow"
                                        src="{{ Auth::user()->image ? asset('profile/' . Auth::user()->image->image) : asset('images/user.png') }}"
                                        alt="avatar">
                                </div>
                                <div>
                                    <a class="h6" href="#">{{ Auth::user()->full_name }}</a>
                                    <p class="small m-0">{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <!-- Links -->
                        <li> <a class="dropdown-item"
                                href="{{ Auth::user()->role_id == 1 || Auth::user()->role_id == 2 ? route('dashboard') : route('dashboard.student') }}"><i
                                    class="fas fa-user-cog fa-fw me-1"></i>Dashboard</a> </li>
                        <li>
                        <li><a class="dropdown-item"
                                href="{{ Auth::user()->role_id == '3' ? route('student.profile', [Auth::user()->id]) : route('edit.profile', [Auth::user()->id]) }}"><i
                                    class="bi bi-person fa-fw me-2"></i>Editar
                                Perfil</a></li>
                        {{-- <li><a class="dropdown-item" href="#"><i class="bi bi-gear fa-fw me-2"></i>Account
                                    Settings</a></li> --}}
                        {{-- <li><a class="dropdown-item" href="#"><i
                                        class="bi bi-info-circle fa-fw me-2"></i>Help</a></li> --}}
                        <li><a class="dropdown-item bg-danger-soft-hover" href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                          document.getElementById('logout-form').submit();"><i
                                    class="bi bi-power fa-fw me-2"></i>Cerrar sesion</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <!-- Dark mode switch START -->
                        <li>
                            <div class="modeswitch-wrap" id="darkModeSwitch">
                                <div class="modeswitch-item">
                                    <div class="modeswitch-icon"></div>
                                </div>
                                <span>Modo Oscuro</span>
                            </div>
                        </li>
                        <!-- Dark mode switch END -->
                    </ul>
                </div>
            @endguest


            <!-- Profile START -->

        </nav>
        <!-- Logo Nav END -->
    </header>
    <!-- Header END -->
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        @yield('content')
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
    <!-- Back to top -->
    <div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i>
    </div>

</body>
<!-- =======================Footer START -->
<footer class="bg-dark p-3 mt-auto">
    <div class="container">
        <div class="row align-items-center">
            <!-- Widget -->
            <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                <!-- Logo START -->
                <a href="index.html"> <img class="h-20px" src="{{ asset('images/logo/logo-nia.png') }}"
                        alt="logo">
                </a>
            </div>

            <!-- Widget -->
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="text-center text-white">
                    Copyrights ©{{ date('Y') }} <a href="#" class="text-reset btn-link">Nia School</a>. All
                    rights
                    reserved.
                </div>
            </div>
            <!-- Widget -->
            <div class="col-md-4">
                <!-- Rating -->
                <ul class="list-inline mb-0 text-center text-md-end">
                    <li class="list-inline-item ms-2"><a href="#"><i
                                class="text-white fab fa-facebook"></i></a></li>
                    <li class="list-inline-item ms-2"><a href="#"><i
                                class="text-white fab fa-instagram"></i></a></li>
                    <li class="list-inline-item ms-2"><a href="#"><i
                                class="text-white fab fa-linkedin-in"></i></a></li>
                    <li class="list-inline-item ms-2"><a href="#"><i class="text-white fab fa-twitter"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="assets/vendor/choices/js/choices.min.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.js"></script>
<script src="assets/vendor/quill/js/quill.min.js"></script>
<script src="assets/vendor/stepper/js/bs-stepper.min.js"></script>

<!-- Template Functions -->
<script src="assets/js/functions.js"></script>
<!-- =======================Footer END -->



<!-- Bootstrap JS -->
<script src="{{ asset('vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>


<!-- Vendors -->
<script src="{{ asset('vendor/choices/js/choices.min.js') }}"></script>
<script src="{{ asset('vendor/purecounterjs/dist/purecounter_vanilla.js') }}"></script>
<script src="{{ asset('vendor/tiny-slider/tiny-slider.js') }}"></script>
<script src="{{ asset('vendor/glightbox/js/glightbox.js') }}"></script>
<script src="{{ asset('vendor/choices/js/choices.min.js') }}"></script>
<script src="{{ asset('vendor/aos/aos.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
</script>

<!-- Template Functions -->
<script src="{{ asset('js/functions.js') }}"></script>

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI="
    crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.3/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>

<script>
    $(document).ready(function() {

        function getNotification() {
            $.get({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: window.location.origin + "/notification/get",
                success: function(data) {
                    if (data.length > 0) {
                        $('#notification').append(`
    <span class="notif-badge animation-blink"></span>
    `);
                        $('#TotalNotification').html(data.length + ' nuevas')
                    } else {
                        $('#notification animation-blink').remove();
                        $('#TotalNotification').empty()
                    }
                    $('#notificationContent').empty();
                    $.each(data, function(i, item) {
                        let image = item[2][1] ? window.location.origin +
                            '/profile/' + item[2][1].image : window.location.origin +
                            '/images/user.jpg';

                        let url = window.location.origin + '/notification/mark/as/read/' +
                            item[0].id;
                        /* item[2][2] == 2 ? window.location.origin +
                                                        '/course/content/' + item[0].enlist_lesson.enlist_id+'/'+item[0].enlist_lesson_id : window
                                                        .location.origin +
                                                        '/enlists-lesson/evaluar/' + item[0].enlist_lesson_id; */

                        let message = '';
                        if (item[2][2] == 3) {
                            if (item[0].enlist_id != null) {
                                message = 'Se registro en un curso ';
                            } else {
                                message = 'Respondio una actividad';
                            }
                        } else {
                            message = item[1].mensaje;
                        }
                        $('#notificationContent').append(
                            '<li><a href="' + url +
                            '" class="list-group-item-action border-0 border-bottom d-flex p-3"><div class="me-3">' +
                            '<div class="avatar avatar-md"><img class="avatar-img rounded-circle" src=' +
                            image +
                            ' alt="avatar">' +
                            '</div></div><div><h6 class="mb-1">' + item[2][0]
                            .full_name + '</h6><p class="small text-body m-0">' +
                            message +
                            '</p><u class="small">Ver detalle</u></div></a></li>');

                    });


                },
                error: function(errors) {


                }
            })
        }

        deleteNotifications = function() {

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
                    let url = window.location.origin + "/notification/destroy";
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url,
                        type: 'delete',
                        success: function(data) {

                            $('#content #categoryTable tbody #category_' + data.id)
                                .remove();

                            Swal.fire(
                                'Borrado!',
                                'El registro a sido eliminado exitosamente.',
                                'success'
                            )
                            getNotification();

                        }
                    })
                }
            })

        }

        getNotification();
    })
</script>


@yield('script')




</html>
