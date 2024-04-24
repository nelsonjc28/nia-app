<!DOCTYPE html>
<html lang="en">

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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Plugins CSS -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/apexcharts/css/apexcharts.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/overlay-scrollbar/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/choices/css/choices.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/aos/aos.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/glightbox/css/glightbox.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/quill/css/quill.snow.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/stepper/css/bs-stepper.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/fontawesome/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/fontawesome/all.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/fontawesome-iconpicker.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/switcher.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css"
        integrity="sha512-oe8OpYjBaDWPt2VmSFR+qYOdnTjeV9QPLJUeqZyprDEQvQLJ9C5PCFclxwNuvb/GQgQngdCXzKSFltuHD3eCxA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="//cdn.datatables.net/1.10.15/css/jquery.dataTables.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-iconpicker/1.10.0/css/bootstrap-iconpicker.css"
        integrity="sha512-+pSMx/KtQ+OB6CetAEr/c1SLniitg+GUOXGqzRxBTePN0kl4WsMv//tXpFTm+lf3ZDIZ315m/soV+spYn5rITw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">

    <link href="https://cdn.jsdelivr.net/npm/waitme@1.19.0/waitMe.min.css" rel="stylesheet">

    <!-- Theme CSS -->
    <link id="style-switch" rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">

    <style>
        .modal {
            z-index: 100000 !important;
        }

        .select2-container--open {
            z-index: 8999999 !important;
        }

        table.dataTable.no-footer {
            border-bottom: none !important;
        }

        #sortable {
            list-style-type: none;
            margin: 0;
            padding-top: 30px;
            width: 60%;
        }

        #sortable li {
            margin: 0 3px 3px 3px;
            padding: 0.4em;
            padding-left: 1.5em;
            font-size: 1rem;
            height: 40px;
        }

        #sortable li span {
            position: absolute;
            margin-left: -1.3em;
        }
    </style>
</head>

<body>


    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- Sidebar START -->
        @include('layouts.admin.sections.menu')
        <!-- Sidebar END -->

        <!-- Page content START -->
        <div class="page-content">

            <!-- Top bar START -->
            <nav class="navbar top-bar navbar-light border-bottom py-0 py-xl-3">
                <div class="container-fluid p-0">
                    <div class="d-flex align-items-center w-100">

                        <!-- Logo START -->
                        <div class="d-flex align-items-center d-xl-none">
                            <a class="navbar-brand" href="{{ route('home') }}">
                                <img class="light-mode-item logo_navbar" src="{{ asset('images/logo/logo-nia.png') }}"
                                    alt="logo">
                                <img class="dark-mode-item logo_navbar"
                                    src="{{ asset('images/logo/logo-nia-white.png') }}" alt="logo">
                            </a>
                        </div>
                        <!-- Logo END -->

                        <!-- Toggler for sidebar START -->
                        <div class="navbar-expand-xl sidebar-offcanvas-menu">
                            <button class="navbar-toggler me-auto" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar"
                                aria-expanded="false" aria-label="Toggle navigation" data-bs-auto-close="outside">
                                <i class="bi bi-text-right fa-fw h2 lh-0 mb-0 rtl-flip"
                                    data-bs-target="#offcanvasMenu">
                                </i>
                            </button>
                        </div>
                        <!-- Toggler for sidebar END -->

                        <!-- Top bar left -->
                        <div class="navbar-expand-lg ms-auto ms-xl-0">

                            <!-- Toggler for menubar START -->
                            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarTopContent" aria-controls="navbarTopContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-animation">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </span>
                            </button>
                            <!-- Toggler for menubar END -->

                            <!-- Topbar menu START -->
                            <div class="collapse navbar-collapse w-100" id="navbarTopContent">
                                <!-- Top search START -->
                                <div class="nav my-3 my-xl-0 flex-nowrap align-items-center">
                                    <div class="nav-item w-100">
                                        <form class="position-relative">
                                            <input class="form-control pe-5 bg-secondary bg-opacity-10 border-0"
                                                type="search" placeholder="Search" aria-label="Search">
                                            <button
                                                class="bg-transparent px-2 py-0 border-0 position-absolute top-50 end-0 translate-middle-y"
                                                type="submit"><i
                                                    class="fas fa-search fs-6 text-primary"></i></button>
                                        </form>
                                    </div>
                                </div>
                                <!-- Top search END -->
                            </div>
                            <!-- Topbar menu END -->
                        </div>
                        <!-- Top bar left END -->

                        <!-- Top bar right START -->
                        <div class="ms-xl-auto">
                            <ul class="navbar-nav flex-row align-items-center">

                                <!-- Notification dropdown START -->
                                <li class="nav-item ms-2 ms-md-3 dropdown" id="notification">
                                    <!-- Notification button -->
                                    <a class="btn btn-light btn-round mb-0" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                        <i class="bi bi-bell fa-fw"></i>
                                    </a>
                                    <!-- Notification dote -->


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
                                                <ul class="list-group list-unstyled list-group-flush"
                                                    id="notificationContent">
                                                    <!-- Notif item -->

                                                </ul>
                                            </div>
                                            <!-- Button -->
                                            {{-- <div class="card-footer bg-transparent border-0 py-3 text-center position-relative">
                                    <a href="#" class="stretched-link">See all incoming activity</a>
                                </div> --}}
                                        </div>
                                    </div>
                                    {{--  <div
                                        class="dropdown-menu dropdown-animation dropdown-menu-end dropdown-menu-size-md p-0 shadow-lg border-0">
                                        <div class="card bg-transparent">
                                            <div
                                                class="card-header bg-transparent border-bottom py-4 d-flex justify-content-between align-items-center">
                                                <h6 class="m-0">Notifications <span
                                                        class="badge bg-danger bg-opacity-10 text-danger ms-2">2
                                                        new</span></h6>
                                                <a class="small" href="#">Clear all</a>
                                            </div>
                                            <div class="card-body p-0">
                                                <ul class="list-group list-unstyled list-group-flush">
                                                    <!-- Notif item -->
                                                    <li>
                                                        <a href="#"
                                                            class="list-group-item-action border-0 border-bottom d-flex p-3">
                                                            <div class="me-3">
                                                                <div class="avatar avatar-md">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="{{ asset('images/avatar/08.jpg') }}"
                                                                        alt="avatar">
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <p class="text-body small m-0">Congratulate <b>Joan
                                                                        Wallace</b> for graduating from <b>Microverse
                                                                        university</b></p>
                                                                <u class="small">Say congrats</u>
                                                            </div>
                                                        </a>
                                                    </li>

                                                    <!-- Notif item -->
                                                    <li>
                                                        <a href="#"
                                                            class="list-group-item-action border-0 border-bottom d-flex p-3">
                                                            <div class="me-3">
                                                                <div class="avatar avatar-md">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="{{ asset('images/avatar/02.jpg') }}"
                                                                        alt="avatar">
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-1">Larry Lawson Added a new course</h6>
                                                                <p class="small text-body m-0">What's new! Find out
                                                                    about new features</p>
                                                                <u class="small">View detail</u>
                                                            </div>
                                                        </a>
                                                    </li>

                                                    <!-- Notif item -->
                                                    <li>
                                                        <a href="#"
                                                            class="list-group-item-action border-0 border-bottom d-flex p-3">
                                                            <div class="me-3">
                                                                <div class="avatar avatar-md">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="{{ asset('images/avatar/05.jpg') }}"
                                                                        alt="avatar">
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-1">New request to apply for Instructor
                                                                </h6>
                                                                <u class="small">View detail</u>
                                                            </div>
                                                        </a>
                                                    </li>

                                                    <!-- Notif item -->
                                                    <li>
                                                        <a href="#"
                                                            class="list-group-item-action border-0 border-bottom d-flex p-3">
                                                            <div class="me-3">
                                                                <div class="avatar avatar-md">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="{{ asset('images/avatar/03.jpg') }}"
                                                                        alt="avatar">
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-1">Update v2.3 completed successfully
                                                                </h6>
                                                                <p class="small text-body m-0">What's new! Find out
                                                                    about new features</p>
                                                                <small class="text-body">5 min ago</small>
                                                            </div>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <!-- Button -->
                                            <div
                                                class="card-footer bg-transparent border-0 py-3 text-center position-relative">
                                                <a href="#" class="stretched-link">See all incoming activity</a>
                                            </div>
                                        </div>
                                    </div> --}}
                                    <!-- Notification dropdown menu END -->
                                </li>

                                <!-- Notification dropdown END -->

                                <!-- Profile dropdown START -->
                                <div class="nav-item ms-2 ms-md-3 dropdown">
                                    <a class="avatar avatar-sm p-0" href="#" id="profileDropdown"
                                        role="button" data-bs-auto-close="outside" data-bs-display="static"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <img class="avatar-img rounded-circle"
                                            src="{{ Auth::user()->image ? asset('profile/' . Auth::user()->image->image) : asset('images/user.png') }}"
                                            alt="avatar">
                                    </a>

                                    <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3"
                                        aria-labelledby="profileDropdown">
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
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
                                                    <a class="h6"
                                                        href="#">{{ Auth::user()->full_name }}</a>
                                                    <p class="small m-0">{{ Auth::user()->email }}</p>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <!-- Links -->
                                        <li> <a class="dropdown-item"
                                                href="{{ Auth::user()->role_id == 1 || Auth::user()->role_id == 2 ? route('dashboard') : '#' }}"><i
                                                    class="fas fa-user-cog fa-fw me-1"></i>Dashboard</a> </li>
                                        <li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('edit.profile', [Auth::user()->id]) }}"><i
                                                    class="bi bi-person fa-fw me-2"></i>Editar
                                                Perfil</a></li>
                                        {{-- <li><a class="dropdown-item" href="#"><i class="bi bi-gear fa-fw me-2"></i>Account
                                                Settings</a></li> --}}
                                        {{-- <li><a class="dropdown-item" href="#"><i
                                                    class="bi bi-info-circle fa-fw me-2"></i>Help</a></li> --}}
                                        <li><a class="dropdown-item bg-danger-soft-hover"
                                                href="{{ route('logout') }}"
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
                                <!-- Profile dropdown END -->
                            </ul>
                        </div>
                        <!-- Top bar right END -->
                    </div>
                </div>
            </nav>
            <!-- Top bar END -->

            <!-- Page main content START -->
            <div class="page-content-wrapper border">
                @yield('content')
            </div>
            <!-- Page main content END -->
        </div>
        <!-- Page content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- Back to top -->
    <div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i>
    </div>
    <!-- popover JS -->
    {{--  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script> --}}

    <!-- Bootstrap JS -->
    <script src="{{ asset('vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Jquery -->
    <script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI="
        crossorigin="anonymous"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"
        integrity="sha512-uto9mlQzrs59VwILcLiRYeLKPPbS/bT71da/OEBYEwcdNUk8jYIy+D176RYoop1Da+f9mvkYrmj5MCLZWEtQuA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"
        integrity="sha512-lbwH47l/tPXJYG9AcFNoJaTMhGvYWhVM9YI43CT+uteTRRaiLCui8snIgyAN8XWgNjNhCqlAUdzZptso6OCoFQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- datatables -->
    <script src="//cdn.datatables.net/1.10.15/js/jquery.dataTables.min.js"></script>


    <!-- Vendors -->
    <script src="{{ asset('vendor/purecounterjs/dist/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('vendor/overlay-scrollbar/js/overlayscrollbars.min.js') }}"></script>
    <script src="{{ asset('vendor/choices/js/choices.min.js') }}"></script>
    <script src="{{ asset('vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('vendor/glightbox/js/glightbox.js') }}"></script>
    <script src="{{ asset('vendor/quill/js/quill.min.js') }}"></script>
    <script src="{{ asset('vendor/stepper/js/bs-stepper.min.js') }}"></script>
    <script src="{{ asset('js/jquery.switcher.min.js') }}"></script>

    <!-- Template Functions -->
    <script src="{{ asset('js/functions.js') }}"></script>

    <!-- select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- swa -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <!-- iconpicker -->
    <script src="{{ asset('js/iconpicker.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/waitme@1.19.0/waitMe.min.js"></script>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5sortable/0.13.3/html5sortable.min.js"
        integrity="sha512-3btxfhQfasdVcv1dKYZph5P7jFeeLRcF1gDVzFA+k9AiwwhB1MNI7O58zCK0uVItuMHNDR5pMoF2nqlCGzUwZQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>


    @yield('script')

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
                                $('#notification .animation-blink').removeClass(
                                    'notif-badge');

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
</body>

</html>
