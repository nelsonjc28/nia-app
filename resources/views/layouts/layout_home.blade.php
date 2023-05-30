<!DOCTYPE html>
<html lang="es">

<head>
    @yield('title')

    <!-- Meta Tags -->
    {{-- <meta charset="utf-8"> --}}
    <meta http-equiv=”Content-Type” content=”text/html; charset=ISO-8859-1″ />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Webestica.com">
    <meta name="description" content="Eduport- LMS, Education and Course Theme">
    <meta name="csrf-token" content="{{ csrf_token() }}">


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
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/tiny-slider/tiny-slider.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/glightbox/css/glightbox.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/fontawesome/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/fontawesome/all.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/fontawesome-iconpicker.min.css') }}">

    <!-- Theme CSS -->
    <link id="style-switch" rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link id="style-switch" rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}">

</head>

<body>

    <!-- Header START -->
    <header class="navbar-light navbar-sticky header-static">
        <!-- Logo Nav START -->
        <nav class="navbar navbar-expand-xl">
            <div class="container-fluid px-2 px-xl-5">
                <!-- Logo START -->
                <a class="navbar-brand" href="/home">
                    <img class="light-mode-item logo_navbar" src="{{ asset('images/logo/logo-nia.png') }}"
                        alt="logo">
                    <img class="dark-mode-item logo_navbar" src="{{ asset('images/logo/logo-nia-white.png') }}"
                        alt="logo">
                </a>
                <!-- Logo END -->

                <!-- Responsive navbar toggler -->
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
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
                    <!-- Nav Search START -->
                    <div class="nav my-3 my-xl-0 px-4 flex-nowrap align-items-center">
                        <div class="nav-item w-100">
                            <form class="position-relative">
                                <input class="form-control pe-5 bg-transparent" type="search"
                                    placeholder="Cursos Nia School" aria-label="Search">
                                <button
                                    class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                                    type="submit">
                                    <i class="fas fa-search fs-6 text-primary"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <!-- Nav Search END -->

                    <!-- Nav Main menu START -->
                    <ul class="navbar-nav navbar-nav-scroll ms-auto">
                        @guest
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Registrate</a>
                                </li>
                            @endif
                            @if (Route::has('login'))
                                <li class="">
                                    <a class="nav-link btn btn-sm text-white btn-primary"
                                        href="{{ route('login') }}">Iniciar sesion</a>
                                </li>
                            @endif
                        @endguest
                        @if (Auth::check())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('myResources') }}">Mis recursos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('myCourses') }}">Mis cursos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('wishlist') }}">Favoritos</a>
                            </li>

                            <div class="nav-item me-3 dropdown" id="notification">
                                <!-- Notification button -->
                                <a class="btn btn-light btn-round mb-0" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                    <i class="bi bi-bell fa-fw"></i>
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
                                <!-- Notification dropdown menu END -->
                            </div>
                        @endif
                    </ul>
                    <!-- Nav Main menu END -->
                </div>
                <!-- Main navbar END -->



                <!-- Profile START -->
                @if (Auth::check())
                    <div class="dropdown ms-1 ms-lg-0 mb-2">
                        <a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button"
                            data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img class="avatar-img rounded-circle"
                                src="{{ Auth::user()->image ? asset('profile/' . Auth::user()->image->image) : asset('images/user.png') }}"
                                alt="avatar">
                        </a>

                        <ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3"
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
                                        class="bi bi-power fa-fw me-2"></i>Cerrar sesión</a></li>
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
                @endif


                <!-- Profile START -->
            </div>
        </nav>
        <nav aria-label="breadcrumb" class="border-top">
            <ol class="breadcrumb mb-0 container">
                @foreach ($categories as $category)
                    <li class="breadcrumb-item active" aria-current="page">
                        <a href="{{ route('categoryCourses', $category->id) }}">

                            <i class="fas {{ $category->icon }} fs-6 pr-2"></i>
                            {{ $category->name }}
                        </a>

                    </li>
                @endforeach
                {{-- <li class="breadcrumb-item active" aria-current="page">
                    <a href="">
                        <i class="fas fa-heart fs-6 pr-2"></i>
                        Nia Home
                    </a>

                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <a href="">
                        <i class="fas fa-child pr-2"></i>
                        Padres de familia
                    </a>

                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <a href="">
                        <i class="fas fa-adjust pr-2"></i>
                        Nia School - cursos introductorios
                    </a>

                </li> --}}
            </ol>
        </nav>
        <!-- Logo Nav END -->
    </header>
    <!-- Header END -->

    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
Main Banner START -->

        <!-- =======================
Main Banner END -->

        <!-- =======================
Counter START -->
        {{-- <section class="py-0 py-xl-5">
            <div class="container">
                <div class="row g-4">
                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <div
                            class="d-flex justify-content-center align-items-center p-4 bg-warning bg-opacity-15 rounded-3">
                            <span class="display-6 lh-1 text-warning mb-0"><i class="fas fa-tv"></i></span>
                            <div class="ms-4 h6 fw-normal mb-0">
                                <div class="d-flex">
                                    <h5 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                                        data-purecounter-end="10" data-purecounter-delay="200">0</h5>
                                    <span class="mb-0 h5">K</span>
                                </div>
                                <p class="mb-0">Online Courses</p>
                            </div>
                        </div>
                    </div>
                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <div
                            class="d-flex justify-content-center align-items-center p-4 bg-blue bg-opacity-10 rounded-3">
                            <span class="display-6 lh-1 text-blue mb-0"><i class="fas fa-user-tie"></i></span>
                            <div class="ms-4 h6 fw-normal mb-0">
                                <div class="d-flex">
                                    <h5 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                                        data-purecounter-end="200" data-purecounter-delay="200">0</h5>
                                    <span class="mb-0 h5">+</span>
                                </div>
                                <p class="mb-0">Expert Tutors</p>
                            </div>
                        </div>
                    </div>
                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <div
                            class="d-flex justify-content-center align-items-center p-4 bg-purple bg-opacity-10 rounded-3">
                            <span class="display-6 lh-1 text-purple mb-0"><i class="fas fa-user-graduate"></i></span>
                            <div class="ms-4 h6 fw-normal mb-0">
                                <div class="d-flex">
                                    <h5 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                                        data-purecounter-end="60" data-purecounter-delay="200">0</h5>
                                    <span class="mb-0 h5">K+</span>
                                </div>
                                <p class="mb-0">Online Students</p>
                            </div>
                        </div>
                    </div>
                    <!-- Counter item -->
                    <div class="col-sm-6 col-xl-3">
                        <div
                            class="d-flex justify-content-center align-items-center p-4 bg-info bg-opacity-10 rounded-3">
                            <span class="display-6 lh-1 text-info mb-0"><i class="bi bi-patch-check-fill"></i></span>
                            <div class="ms-4 h6 fw-normal mb-0">
                                <div class="d-flex">
                                    <h5 class="purecounter mb-0 fw-bold" data-purecounter-start="0"
                                        data-purecounter-end="6" data-purecounter-delay="300">0</h5>
                                    <span class="mb-0 h5">K+</span>
                                </div>
                                <p class="mb-0">Certified Courses</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
        <!-- =======================
Counter END -->

        <!-- =======================
Popular course START -->
        @yield('content')
        <!-- =======================
Popular course END -->

        <!-- =======================
Action box START -->
        <section class="pt-0 pt-lg-5">
            <div class="container position-relative">
                <!-- SVG decoration START -->
                <figure class="position-absolute top-50 start-50 translate-middle ms-2">
                    <svg>
                        <path class="fill-white opacity-4"
                            d="m496 22.999c0 10.493-8.506 18.999-18.999 18.999s-19-8.506-19-18.999 8.507-18.999 19-18.999 18.999 8.506 18.999 18.999z" />
                        <path class="fill-white opacity-4"
                            d="m775 102.5c0 5.799-4.701 10.5-10.5 10.5-5.798 0-10.499-4.701-10.499-10.5 0-5.798 4.701-10.499 10.499-10.499 5.799 0 10.5 4.701 10.5 10.499z" />
                        <path class="fill-white opacity-4"
                            d="m192 102c0 6.626-5.373 11.999-12 11.999s-11.999-5.373-11.999-11.999c0-6.628 5.372-12 11.999-12s12 5.372 12 12z" />
                        <path class="fill-white opacity-4"
                            d="m20.499 10.25c0 5.66-4.589 10.249-10.25 10.249-5.66 0-10.249-4.589-10.249-10.249-0-5.661 4.589-10.25 10.249-10.25 5.661-0 10.25 4.589 10.25 10.25z" />
                    </svg>
                </figure>
                <!-- SVG decoration END -->

                @guest
                    <div class="row">
                        <div class="col-12">
                            <div class="bg-success p-4 p-sm-5 rounded-3">
                                <div class="row position-relative">
                                    <!-- Svg decoration -->
                                    <figure
                                        class="fill-white opacity-1 position-absolute top-50 start-0 translate-middle-y">
                                        <svg width="141px" height="141px">
                                            <path
                                                d="M140.520,70.258 C140.520,109.064 109.062,140.519 70.258,140.519 C31.454,140.519 -0.004,109.064 -0.004,70.258 C-0.004,31.455 31.454,-0.003 70.258,-0.003 C109.062,-0.003 140.520,31.455 140.520,70.258 Z" />
                                        </svg>
                                    </figure>
                                    <!-- Action box -->
                                    <div class="col-11 mx-auto position-relative">
                                        <div class="row align-items-center">
                                            <!-- Title -->
                                            <div class="col-lg-7">
                                                <h3 class="text-white">Nia School</h3>
                                                <p class="text-white mb-3 mb-lg-0">Con la confianza de empresas de
                                                    todos
                                                    los tamaños.</p>
                                            </div>
                                            <!-- Content and input -->
                                            <div class="col-lg-5 text-lg-end">
                                                <a class="btn btn-outline-primary mb-0"
                                                    href="{{ route('register') }}">Registrate</a>
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- Row END -->
                            </div>
                        </div>
                    </div> <!-- Row END -->
                @endguest

            </div>
        </section>
        <!-- =======================
Action box END -->

        <!-- =======================
Trending courses START -->
        {{-- <section class="pb-5 pt-0 pt-lg-5">
            <div class="container">
                <!-- Title -->
                <div class="row mb-4">
                    <div class="col-lg-8 mx-auto text-center">
                        <h2 class="fs-1">Our Trending Courses</h2>
                        <p class="mb-0">Check out most 🔥 courses in the market</p>
                    </div>
                </div>
                <div class="row">
                    <!-- Slider START -->
                    <div class="tiny-slider arrow-round arrow-blur arrow-hover">
                        <div class="tiny-slider-inner pb-1" data-autoplay="true" data-arrow="true" data-edge="2"
                            data-dots="false" data-items="3" data-items-lg="2" data-items-sm="1">
                            <!-- Card item START -->
                            <div>
                                <div class="card action-trigger-hover border bg-transparent">
                                    <!-- Image -->
                                    <img src="{{ asset('images/courses/4by3/14.jpg') }}" class="card-img-top"
                                        alt="course image">
                                    <!-- Ribbon -->
                                    <div class="ribbon mt-3"><span>Free</span></div>
                                    <!-- Card body -->
                                    <div class="card-body pb-0">
                                        <!-- Badge and favorite -->
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="hstack gap-2">
                                                <a href="#"
                                                    class="badge bg-primary bg-opacity-10 text-primary">Design</a>
                                                <a href="#" class="badge text-bg-dark">Beginner</a>
                                            </span>
                                            <a href="#" class="h6 fw-light mb-0"><i
                                                    class="far fa-bookmark"></i></a>
                                        </div>
                                        <!-- Title -->
                                        <h5 class="card-title"><a href="#">The complete Digital Marketing
                                                Course - 8 Course in 1</a></h5>
                                        <!-- Rating -->
                                        <div class="d-flex justify-content-between mb-2">
                                            <div class="hstack gap-2">
                                                <p class="text-warning m-0">4.5<i
                                                        class="fas fa-star text-warning ms-1"></i></p>
                                                <span class="small">(6500)</span>
                                            </div>
                                            <div class="hstack gap-2">
                                                <p class="h6 fw-light mb-0 m-0">6500</p>
                                                <span class="small">(Student)</span>
                                            </div>
                                        </div>
                                        <!-- Time -->
                                        <div class="hstack gap-3">
                                            <span class="h6 fw-light mb-0"><i
                                                    class="far fa-clock text-danger me-2"></i>6h 56m</span>
                                            <span class="h6 fw-light mb-0"><i
                                                    class="fas fa-table text-orange me-2"></i>82 lectures</span>
                                        </div>
                                    </div>
                                    <!-- Card footer -->
                                    <div class="card-footer pt-0 bg-transparent">
                                        <hr>
                                        <!-- Avatar and Price -->
                                        <div class="d-flex justify-content-between align-items-center">
                                            <!-- Avatar -->
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm">
                                                    <img class="avatar-img rounded-1"
                                                        src="{{ asset('images/avatar/10.jpg') }}" alt="avatar">
                                                </div>
                                                <p class="mb-0 ms-2"><a href="#" class="h6 fw-light mb-0">Larry
                                                        Lawson</a></p>
                                            </div>
                                            <!-- Price -->
                                            <div>
                                                <h4 class="text-success mb-0 item-show">Free</h4>
                                                <a href="#"
                                                    class="btn btn-sm btn-success-soft item-show-hover"><i
                                                        class="fas fa-shopping-cart me-2"></i>Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card item END -->

                            <!-- Card item START -->
                            <div>
                                <div class="card action-trigger-hover border bg-transparent">
                                    <!-- Image -->
                                    <img src="{{ asset('images/courses/4by3/15.jpg') }}" class="card-img-top"
                                        alt="course image">
                                    <!-- Card body -->
                                    <div class="card-body pb-0">
                                        <!-- Badge and favorite -->
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="hstack gap-2">
                                                <a href="#"
                                                    class="badge bg-primary bg-opacity-10 text-primary">Development</a>
                                                <a href="#" class="badge text-bg-dark">All level</a>
                                            </span>
                                            <a href="#" class="h6 fw-light mb-0"><i
                                                    class="far fa-bookmark"></i></a>
                                        </div>
                                        <!-- Title -->
                                        <h5 class="card-title"><a href="#">Angular – The Complete Guide (2021
                                                Edition)</a></h5>
                                        <!-- Rating -->
                                        <div class="d-flex justify-content-between mb-2">
                                            <div class="hstack gap-2">
                                                <p class="text-warning m-0">4.0<i
                                                        class="fas fa-star text-warning ms-1"></i></p>
                                                <span class="small">(3500)</span>
                                            </div>
                                            <div class="hstack gap-2">
                                                <p class="h6 fw-light mb-0 m-0">4500</p>
                                                <span class="small">(Student)</span>
                                            </div>
                                        </div>
                                        <!-- Time -->
                                        <div class="hstack gap-3">
                                            <span class="h6 fw-light mb-0"><i
                                                    class="far fa-clock text-danger me-2"></i>12h 45m</span>
                                            <span class="h6 fw-light mb-0"><i
                                                    class="fas fa-table text-orange me-2"></i>65 lectures</span>
                                        </div>
                                    </div>
                                    <!-- Card footer -->
                                    <div class="card-footer pt-0 bg-transparent">
                                        <hr>
                                        <!-- Avatar and Price -->
                                        <div class="d-flex justify-content-between align-items-center">
                                            <!-- Avatar -->
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm">
                                                    <img class="avatar-img rounded-1"
                                                        src="{{ asset('images/avatar/04.jpg') }}" alt="avatar">
                                                </div>
                                                <p class="mb-0 ms-2"><a href="#" class="h6 fw-light mb-0">Billy
                                                        Vasquez</a></p>
                                            </div>
                                            <!-- Price -->
                                            <div>
                                                <h4 class="text-success mb-0 item-show">$255</h4>
                                                <a href="#"
                                                    class="btn btn-sm btn-success-soft item-show-hover"><i
                                                        class="fas fa-shopping-cart me-2"></i>Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card item END -->

                            <!-- Card item START -->
                            <div>
                                <div class="card action-trigger-hover border bg-transparent">
                                    <!-- Image -->
                                    <img src="{{ asset('images/courses/4by3/17.jpg') }}" class="card-img-top"
                                        alt="course image">
                                    <!-- Card body -->
                                    <div class="card-body pb-0">
                                        <!-- Badge and favorite -->
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="hstack gap-2">
                                                <a href="#"
                                                    class="badge bg-primary bg-opacity-10 text-primary">Design</a>
                                                <a href="#" class="badge text-bg-dark">Beginner</a>
                                            </span>
                                            <a href="#" class="h6 fw-light mb-0"><i
                                                    class="far fa-bookmark"></i></a>
                                        </div>
                                        <!-- Title -->
                                        <h5 class="card-title"><a href="#">Time Management Mastery: Do More,
                                                Stress Less</a></h5>
                                        <!-- Rating -->
                                        <div class="d-flex justify-content-between mb-2">
                                            <div class="hstack gap-2">
                                                <p class="text-warning m-0">4.5<i
                                                        class="fas fa-star text-warning ms-1"></i></p>
                                                <span class="small">(2000)</span>
                                            </div>
                                            <div class="hstack gap-2">
                                                <p class="h6 fw-light mb-0 m-0">8000</p>
                                                <span class="small">(Student)</span>
                                            </div>
                                        </div>
                                        <!-- Time -->
                                        <div class="hstack gap-3">
                                            <span class="h6 fw-light mb-0"><i
                                                    class="far fa-clock text-danger me-2"></i>24h 56m</span>
                                            <span class="h6 fw-light mb-0"><i
                                                    class="fas fa-table text-orange me-2"></i>55 lectures</span>
                                        </div>
                                    </div>
                                    <!-- Card footer -->
                                    <div class="card-footer pt-0 bg-transparent">
                                        <hr>
                                        <!-- Avatar and Price -->
                                        <div class="d-flex justify-content-between align-items-center">
                                            <!-- Avatar -->
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm">
                                                    <img class="avatar-img rounded-1"
                                                        src="{{ asset('images/avatar/09.jpg') }}" alt="avatar">
                                                </div>
                                                <p class="mb-0 ms-2"><a href="#" class="h6 fw-light mb-0">Lori
                                                        Stevens</a></p>
                                            </div>
                                            <!-- Price -->
                                            <div>
                                                <h4 class="text-success mb-0 item-show">$500</h4>
                                                <a href="#"
                                                    class="btn btn-sm btn-success-soft item-show-hover"><i
                                                        class="fas fa-shopping-cart me-2"></i>Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card item END -->

                            <!-- Card item START -->
                            <div>
                                <div class="card action-trigger-hover border bg-transparent">
                                    <!-- Image -->
                                    <img src="{{ asset('images/courses/4by3/16.jpg') }}" class="card-img-top"
                                        alt="course image">
                                    <!-- Card body -->
                                    <div class="card-body pb-0">
                                        <!-- Badge and favorite -->
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="hstack gap-2">
                                                <a href="#"
                                                    class="badge bg-primary bg-opacity-10 text-primary">Design</a>
                                                <a href="#" class="badge text-bg-dark">Beginner</a>
                                            </span>
                                            <a href="#" class="h6 fw-light mb-0"><i
                                                    class="far fa-bookmark"></i></a>
                                        </div>
                                        <!-- Title -->
                                        <h5 class="card-title"><a href="#">Time Management Mastery: Do More,
                                                Stress Less</a></h5>
                                        <!-- Rating -->
                                        <div class="d-flex justify-content-between mb-2">
                                            <div class="hstack gap-2">
                                                <p class="text-warning m-0">4.0<i
                                                        class="fas fa-star text-warning ms-1"></i></p>
                                                <span class="small">(2000)</span>
                                            </div>
                                            <div class="hstack gap-2">
                                                <p class="h6 fw-light mb-0 m-0">1200</p>
                                                <span class="small">(Student)</span>
                                            </div>
                                        </div>
                                        <!-- Time -->
                                        <div class="hstack gap-3">
                                            <span class="h6 fw-light mb-0"><i
                                                    class="far fa-clock text-danger me-2"></i>09h 56m</span>
                                            <span class="h6 fw-light mb-0"><i
                                                    class="fas fa-table text-orange me-2"></i>21 lectures</span>
                                        </div>
                                    </div>
                                    <!-- Card footer -->
                                    <div class="card-footer pt-0 bg-transparent">
                                        <hr>
                                        <!-- Avatar and Price -->
                                        <div class="d-flex justify-content-between align-items-center">
                                            <!-- Avatar -->
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm">
                                                    <img class="avatar-img rounded-1"
                                                        src="{{ asset('images/avatar/01.jpg') }}" alt="avatar">
                                                </div>
                                                <p class="mb-0 ms-2"><a href="#"
                                                        class="h6 fw-light mb-0">Frances Guerrero</a></p>
                                            </div>
                                            <!-- Price -->
                                            <div>
                                                <h4 class="text-success mb-0 item-show">$200</h4>
                                                <a href="#"
                                                    class="btn btn-sm btn-success-soft item-show-hover"><i
                                                        class="fas fa-shopping-cart me-2"></i>Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card item END -->
                        </div>
                    </div>
                    <!-- Slider END -->
                </div>
            </div>
        </section> --}}
        <!-- =======================
Trending courses END -->

        <!-- =======================
Reviews START -->
        {{-- <section class="bg-light">
            <div class="container">
                <div class="row g-4 g-lg-5 align-items-center">
                    <div class="col-xl-7 order-2 order-xl-1">
                        <div class="row mt-0 mt-xl-5">
                            <!-- Review -->
                            <div class="col-md-7 position-relative mb-0 mt-0 mt-md-5">
                                <!-- SVG -->
                                <figure
                                    class="fill-danger opacity-2 position-absolute top-0 start-0 translate-middle mb-3">
                                    <svg width="211px" height="211px">
                                        <path
                                            d="M210.030,105.011 C210.030,163.014 163.010,210.029 105.012,210.029 C47.013,210.029 -0.005,163.014 -0.005,105.011 C-0.005,47.015 47.013,-0.004 105.012,-0.004 C163.010,-0.004 210.030,47.015 210.030,105.011 Z">
                                        </path>
                                    </svg>
                                </figure>

                                <div class="bg-body shadow text-center p-4 rounded-3 position-relative mb-5 mb-md-0">
                                    <!-- Avatar -->
                                    <div class="avatar avatar-xl mb-3">
                                        <img class="avatar-img rounded-circle"
                                            src="{{ asset('images/avatar/01.jpg') }}" alt="avatar">
                                    </div>
                                    <!-- Content -->
                                    <blockquote>
                                        <p>
                                            <span class="me-1 small"><i class="fas fa-quote-left"></i></span>
                                            Moonlight newspaper up its enjoyment agreeable depending. Timed voice share
                                            led him to widen noisy young. At weddings believed laughing
                                            <span class="ms-1 small"><i class="fas fa-quote-right"></i></span>
                                        </p>
                                    </blockquote>
                                    <!-- Rating -->
                                    <ul class="list-inline mb-2">
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star-half-alt text-warning"></i></li>
                                    </ul>
                                    <!-- Info -->
                                    <h6 class="mb-0">Carolyn Ortiz</h6>
                                </div>
                            </div>

                            <!-- Mentor list -->
                            <div class="col-md-5 mt-5 mt-md-0 d-none d-md-block">
                                <div class="bg-body shadow p-4 rounded-3 d-inline-block position-relative">
                                    <!-- Icon -->
                                    <div
                                        class="icon-lg bg-warning rounded-circle position-absolute top-0 start-100 translate-middle">
                                        <i class="bi bi-shield-fill-check text-dark"></i>
                                    </div>
                                    <!-- Title -->
                                    <h6 class="mb-3">100+ Verified Mentors</h6>
                                    <!-- Mentor Item -->
                                    <div class="d-flex align-items-center mb-3">
                                        <!-- Avatar -->
                                        <div class="avatar avatar-sm">
                                            <img class="avatar-img rounded-1"
                                                src="{{ asset('images/avatar/09.jpg') }}" alt="avatar">
                                        </div>
                                        <!-- Info -->
                                        <div class="ms-2">
                                            <h6 class="mb-0">Lori Stevens</h6>
                                            <p class="mb-0 small">Tutor of physic</p>
                                        </div>
                                    </div>

                                    <!-- Mentor Item -->
                                    <div class="d-flex align-items-center mb-3">
                                        <!-- Avatar -->
                                        <div class="avatar avatar-sm">
                                            <img class="avatar-img rounded-1"
                                                src="{{ asset('images/avatar/04.jpg') }}" alt="avatar">
                                        </div>
                                        <!-- Info -->
                                        <div class="ms-2">
                                            <h6 class="mb-0">Billy Vasquez</h6>
                                            <p class="mb-0 small">Tutor of chemistry</p>
                                        </div>
                                    </div>

                                    <!-- Mentor Item -->
                                    <div class="d-flex align-items-center">
                                        <!-- Avatar -->
                                        <div class="avatar avatar-sm">
                                            <img class="avatar-img rounded-1"
                                                src="{{ asset('images/avatar/02.jpg') }}" alt="avatar">
                                        </div>
                                        <!-- Info -->
                                        <div class="ms-2">
                                            <h6 class="mb-0">Larry Lawson</h6>
                                            <p class="mb-0 small">Tutor of technology</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- Row END -->

                        <div class="row mt-5 mt-xl-0">
                            <!-- Rating -->
                            <div class="col-7 mt-0 mt-xl-5 text-end position-relative z-index-1 d-none d-md-block">
                                <!-- SVG -->
                                <figure
                                    class="fill-danger position-absolute top-0 start-50 mt-n7 ms-6 ps-3 pt-2 z-index-n1 d-none d-lg-block">
                                    <svg enable-background="new 0 0 160.7 159.8" height="180px">
                                        <path
                                            d="m153.2 114.5c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.2 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m116.4 114.5c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m134.8 114.5c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m135.1 96.9c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m153.5 96.9c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.2 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m98.3 96.9c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <ellipse cx="116.7" cy="99.1" rx="2.1" ry="2.2" />
                                        <path
                                            d="m153.2 149.8c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.3 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m135.1 132.2c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2 0-1.3 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m153.5 132.2c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.3 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m80.2 79.3c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2z" />
                                        <path
                                            d="m117 79.3c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m98.6 79.3c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m135.4 79.3c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m153.8 79.3c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m80.6 61.7c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.2 0.9-2.2 2.1-2.2z" />
                                        <ellipse cx="98.9" cy="63.9" rx="2.1" ry="2.2" />
                                        <path
                                            d="m117.3 61.7c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <ellipse cx="62.2" cy="63.9" rx="2.1" ry="2.2" />
                                        <ellipse cx="154.1" cy="63.9" rx="2.1" ry="2.2" />
                                        <path
                                            d="m135.7 61.7c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m154.4 44.1c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m80.9 44.1c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.2 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m44.1 44.1c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.2 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m99.2 44.1c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2z" />
                                        <ellipse cx="117.6" cy="46.3" rx="2.1" ry="2.2" />
                                        <path
                                            d="m136 44.1c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m62.5 44.1c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.2 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m154.7 26.5c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m62.8 26.5c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.2 0.9-2.2 2.1-2.2z" />
                                        <ellipse cx="136.3" cy="28.6" rx="2.1" ry="2.2" />
                                        <path
                                            d="m99.6 26.5c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.2 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m117.9 26.5c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2z" />
                                        <path
                                            d="m81.2 26.5c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2-0.1-1.2 0.9-2.2 2.1-2.2z" />
                                        <path
                                            d="m26 26.5c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2c-1.2 0-2.1-1-2.1-2.2s0.9-2.2 2.1-2.2z" />
                                        <ellipse cx="44.4" cy="28.6" rx="2.1" ry="2.2" />
                                        <path
                                            d="m136.6 13.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2c1.2 0 2.1 1 2.1 2.2 0.1 1.2-0.9 2.2-2.1 2.2z" />
                                        <path
                                            d="m155 13.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2c1.2 0 2.1 1 2.1 2.2 0.1 1.2-0.9 2.2-2.1 2.2z" />
                                        <path
                                            d="m26.3 13.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2c1.2 0 2.1 1 2.1 2.2s-0.9 2.2-2.1 2.2z" />
                                        <path
                                            d="m81.5 13.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2c1.2 0 2.1 1 2.1 2.2s-0.9 2.2-2.1 2.2z" />
                                        <path
                                            d="m63.1 13.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2c1.2 0 2.1 1 2.1 2.2s-0.9 2.2-2.1 2.2z" />
                                        <path
                                            d="m44.7 13.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2c1.2 0 2.1 1 2.1 2.2s-0.9 2.2-2.1 2.2z" />
                                        <path
                                            d="m118.2 13.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2c1.2 0 2.1 1 2.1 2.2 0.1 1.2-0.9 2.2-2.1 2.2z" />
                                        <path
                                            d="m7.9 13.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2c1.2 0 2.1 1 2.1 2.2 0.1 1.2-0.9 2.2-2.1 2.2z" />
                                        <path
                                            d="m99.9 13.2c-1.2 0-2.1-1-2.1-2.2s1-2.2 2.1-2.2c1.2 0 2.1 1 2.1 2.2s-1 2.2-2.1 2.2z" />
                                    </svg>
                                </figure>

                                <div class="p-3 bg-primary d-inline-block rounded-4 shadow-lg text-center"
                                    style="background:url({{ asset('images/pattern/02.png') }}) no-repeat center center; background-size:cover;">
                                    <!-- Info -->
                                    <h5 class="text-white mb-0">4.5/5.0</h5>
                                    <!-- Rating -->
                                    <ul class="list-inline mb-2">
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star-half-alt text-warning"></i></li>
                                    </ul>
                                    <p class="text-white mb-0">Based on 3265 ratings</p>
                                </div>
                            </div>

                            <!-- Review -->
                            <div class="col-md-5 mt-n6 mb-0 mb-md-5">
                                <div class="bg-body shadow text-center p-4 rounded-3">
                                    <!-- Avatar -->
                                    <div class="avatar avatar-xl mb-3">
                                        <img class="avatar-img rounded-circle"
                                            src="{{ asset('images/avatar/03.jpg') }}" alt="avatar">
                                    </div>
                                    <!-- Content -->
                                    <blockquote>
                                        <p>
                                            <span class="me-1 small"><i class="fas fa-quote-left"></i></span>
                                            At weddings believed laughing although the Moonlight newspaper up its
                                            enjoyment agreeable depending.
                                            <span class="ms-1 small"><i class="fas fa-quote-right"></i></span>
                                        </p>
                                    </blockquote>
                                    <!-- Rating -->
                                    <ul class="list-inline mb-2">
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star text-warning"></i></li>
                                        <li class="list-inline-item me-0 small"><i
                                                class="fas fa-star-half-alt text-warning"></i></li>
                                    </ul>
                                    <!-- Info -->
                                    <h6 class="mb-0">Dennis Barrett</h6>
                                </div>
                            </div>
                        </div> <!-- Row END -->
                    </div>
                    <div class="col-xl-5 order-1 text-center text-xl-start">
                        <!-- Title -->
                        <h2 class="fs-1">Some valuable feedback from our students</h2>
                        <p>Supposing so be resolving breakfast am or perfectly. It drew a hill from me. Valley by oh
                            twenty direct me so. Departure defective arranging rapturous did believe him all had
                            supported. Family months lasted simple set nature vulgar him. Picture for attempt joy
                            excited ten carried manners talking how.</p>
                        <a href="#" class="btn btn-primary mb-0">View Reviews</a>
                    </div>
                </div> <!-- Row END -->
            </div>
        </section> --}}
        <!-- =======================
Reviews END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- =======================
Footer START -->
    <footer class="pt-5">
        <div class="container">
            <!-- Row START -->
            <div class="row g-4">

                <!-- Widget 1 START -->
                <div class="col-lg-3">
                    <!-- logo -->
                    <a class="me-0" href="index.html">
                        <img class="light-mode-item h-40px" src="{{ asset('images/logo/logo-nia.png') }}"
                            alt="logo">
                    </a>
                    <p class="my-3">Nia School education theme, built specifically for the education centers which is
                        dedicated to teaching and involve learners.</p>
                    <!-- Social media icon -->
                    <ul class="list-inline mb-0 mt-3">
                        <li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-facebook"
                                href="#"><i class="fab fa-fw fa-facebook-f"></i></a> </li>
                        <li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-instagram"
                                href="#"><i class="fab fa-fw fa-instagram"></i></a> </li>
                        <li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-twitter"
                                href="#"><i class="fab fa-fw fa-twitter"></i></a> </li>
                        <li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-linkedin"
                                href="#"><i class="fab fa-fw fa-linkedin-in"></i></a> </li>
                    </ul>
                </div>
                <!-- Widget 1 END -->

                <!-- Widget 2 START -->
                <div class="col-lg-6">
                    <div class="row g-4">
                        <!-- Link block -->
                        <div class="col-6 col-md-4">
                            {{-- <h5 class="mb-2 mb-md-4">Company</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item"><a class="nav-link" href="#">About us</a></li>
                                <li class="nav-item"><a class="nav-link" href="#">Contact us</a></li>
                                <li class="nav-item"><a class="nav-link" href="#">News and Blogs</a></li>
                                <li class="nav-item"><a class="nav-link" href="#">Library</a></li>
                                <li class="nav-item"><a class="nav-link" href="#">Career</a></li>
                            </ul> --}}
                        </div>

                        <!-- Link block -->
                        <div class="col-6 col-md-4">
                            {{-- <h5 class="mb-2 mb-md-4">Community</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item"><a class="nav-link" href="#">Documentation</a></li>
                                <li class="nav-item"><a class="nav-link" href="#">Faq</a></li>
                                <li class="nav-item"><a class="nav-link" href="#">Forum</a></li>
                                <li class="nav-item"><a class="nav-link" href="#">Sitemap</a></li>
                            </ul> --}}
                        </div>

                        <!-- Link block -->
                        <div class="col-6 col-md-4">
                            {{-- <h5 class="mb-2 mb-md-4">Teaching</h5>
                            <ul class="nav flex-column">
                                <li class="nav-item"><a class="nav-link" href="#">Become a teacher</a></li>
                                <li class="nav-item"><a class="nav-link" href="#">How to guide</a></li>
                                <li class="nav-item"><a class="nav-link" href="#">Terms &amp; Conditions</a>
                                </li>
                            </ul> --}}
                        </div>
                    </div>
                </div>
                <!-- Widget 2 END -->

                <!-- Widget 3 START -->
                <div class="col-lg-3">
                    <h5 class="mb-2 mb-md-4">Contact</h5>
                    <!-- Time -->
                    <p class="mb-2">
                        Toll free:<span class="h6 fw-light ms-2">+1234 568 963</span>
                        <span class="d-block small">(9:AM to 8:PM IST)</span>
                    </p>

                    <p class="mb-0">Email:<span class="h6 fw-light ms-2">example@gmail.com</span></p>

                    {{-- <div class="row g-2 mt-2">
                        <div class="col-6 col-sm-4 col-md-3 col-lg-6">
                            <a href="#"> <img src="{{ asset('images/client/google-play.svg') }}"
                                    alt="">
                            </a>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-6">
                            <a href="#"> <img src="{{ asset('images/client/app-store.svg') }}"
                                    alt="app-store"> </a>
                        </div>
                    </div --}}
                </div>
                <!-- Widget 3 END -->
            </div><!-- Row END -->

            <!-- Divider -->
            <hr class="mt-4 mb-0">

            <!-- Bottom footer -->
            <div class="py-3">
                <div class="container px-0">
                    <div class="d-lg-flex justify-content-between align-items-center py-3 text-center text-md-left">
                        <!-- copyright text -->
                        <div class="text-primary-hover"> Copyrights <a href="#" class="text-body">©2022
                                Powered By 789.mx</a>. All rights reserved. </div>
                        <!-- copyright links-->
                        <div class="justify-content-center mt-3 mt-lg-0">
                            <ul class="nav list-inline justify-content-center mb-0">
                                {{-- <li class="list-inline-item">
                                    <div class="dropup mt-0 text-center text-sm-end">
                                        <a class="dropdown-toggle nav-link" href="#" role="button"
                                            id="languageSwitcher" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-globe me-2"></i>Language
                                        </a>
                                        <ul class="dropdown-menu min-w-auto" aria-labelledby="languageSwitcher">
                                            <li><a class="dropdown-item me-4" href="#"><img class="fa-fw me-2"
                                                        src="{{ asset('images/flags/uk.svg') }}"
                                                        alt="">English</a></li>
                                            <li><a class="dropdown-item me-4" href="#"><img class="fa-fw me-2"
                                                        src="{{ asset('images/flags/gr.svg') }}"
                                                        alt="">German </a></li>
                                            <li><a class="dropdown-item me-4" href="#"><img class="fa-fw me-2"
                                                        src="{{ asset('images/flags/sp.svg') }}"
                                                        alt="">French</a></li>
                                        </ul>
                                    </div>
                                </li> --}}
                                <li class="list-inline-item"><a class="nav-link" href="#">Términos y
                                        Condiciones</a>
                                </li>
                                <li class="list-inline-item"><a class="nav-link pe-0" href="#">Política de
                                        privacidad</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- =======================
Footer END -->

    <!-- Back to top -->
    <div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i>
    </div>

    <!-- Bootstrap JS -->
    <script src="{{ asset('vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Vendors -->
    <script src="{{ asset('vendor/tiny-slider/tiny-slider.js') }}"></script>
    <script src="{{ asset('vendor/glightbox/js/glightbox.js') }}"></script>
    <script src="{{ asset('vendor/purecounterjs/dist/purecounter_vanilla.js') }}"></script>

    <!-- Template Functions -->
    <script src="{{ asset('js/functions.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI="
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>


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
