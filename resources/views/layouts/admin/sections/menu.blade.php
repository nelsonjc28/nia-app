<nav class="navbar sidebar navbar-expand-xl navbar-dark bg-dark">

    <!-- Navbar brand for xl START -->
    <div class="d-flex justify-content-center align-items-center">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img class="navbar-brand-item" src="{{ asset('images/logo/logo-nia.png') }}" alt="">
        </a>
    </div>
    <!-- Navbar brand for xl END -->

    <div class="offcanvas offcanvas-start flex-row custom-scrollbar h-100" data-bs-backdrop="true" tabindex="-1"
        id="offcanvasSidebar">
        <div class="offcanvas-body sidebar-content d-flex flex-column bg-dark">

            <!-- Sidebar menu START -->
            <ul class="navbar-nav flex-column" id="navbar-sidebar">

                <!-- Menu item 1 -->
                <li class="nav-item"><a href="{{ route('dashboard') }}"
                        class="nav-link {{ url()->current() == route('dashboard') ? 'active' : '' }}"><i
                            class="bi bi-house fa-fw me-2"></i>Dashboard</a></li>

                <!-- menu item 2 -->
                @if (Auth::user()->role_id != 4)

                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="collapse" href="#collapsepage" role="button"
                            aria-expanded="false" aria-controls="collapsepage">
                            <i class="bi bi-basket fa-fw me-2"></i>Cursos
                        </a>
                        <!-- Submenu -->
                        <ul class="nav collapse flex-column 
                    {{ url()->current() == route('category') ||
                    url()->current() == route('subcategory') ||
                    url()->current() == route('course') ||
                    url()->current() == route('multiple.lessons') ||
                    url()->current() == route('certificate.index') ||
                    url()->current() == route('resource') ||
                    url()->current() == route('language') ||
                    url()->current() == route('coursePosition')
                        ? 'show'
                        : '' }}"
                            id="collapsepage" data-bs-parent="#navbar-sidebar">
                            @if (Auth::user()->role_id == 1)
                                <li class="nav-item">
                                    <a class="nav-link {{ url()->current() == route('category') ? 'active' : '' }}"
                                        href="{{ route('category') }}">Categorias</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ url()->current() == route('subcategory') ? 'active' : '' }}"
                                        href="{{ route('subcategory') }}">Subcategorias</a>
                                </li>
                            @endif
                            <li class="nav-item"> <a
                                    class="nav-link {{ url()->current() == route('course') ? 'active' : '' }}"
                                    href="{{ route('course') }}">Cursos</a></li>
                            <li class="nav-item"> <a
                                    class="nav-link {{ url()->current() == route('certificate.index') ? 'active' : '' }}"
                                    href="{{ route('certificate.index') }}">Consultar
                                    Certificados</a></li>
                            @if (Auth::user()->role_id == 1)
                                <li class="nav-item"> <a
                                        class="nav-link {{ url()->current() == route('multiple.lessons') ? 'active' : '' }}"
                                        href="{{ route('multiple.lessons') }}">Actualizar multiples clases</a></li>
                                <li class="nav-item"> <a
                                        class="nav-link {{ url()->current() == route('resource') ? 'active' : '' }}"
                                        href="{{ route('resource') }}">Recursos</a></li>
                                {{--   <li class="nav-item"> <a class="nav-link" href="admin-course-detail.html">Course
                                Detail</a></li> --}}
                                <li class="nav-item">
                                    <a class="nav-link {{ url()->current() == route('language') ? 'active' : '' }}"
                                        href="{{ route('language') }}">Lenguajes de cursos</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ url()->current() == route('coursePosition') ? 'active' : '' }}"
                                        href="{{ route('coursePosition') }}">Posiciones de cursos</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                    <!-- Menu item 3 -->
                    <li class="nav-item"> <a
                            class="nav-link {{ url()->current() == route('student') ? 'active' : '' }}"
                            href="{{ route('student') }}"><i
                                class="fas fa-user-graduate fa-fw me-2"></i>Estudiantes</a>
                    </li>

                    @if (Auth::user()->role_id == 1)
                        <!-- Menu item 4 -->
                        <li class="nav-item"> <a
                                class="nav-link {{ url()->current() == route('instructor') ? 'active' : '' }}"
                                href="{{ route('instructor') }}"> <i
                                    class="fas fa-user-tie fa-fw me-2"></i>Instructores</a>
                        </li>

                        <li class="nav-item"> <a
                                class="nav-link {{ url()->current() == route('photographer') ? 'active' : '' }}"
                                href="{{ route('photographer') }}"> <i class="fa fa-camera me-2"></i>Fotografo</a>
                        </li>
                    @endif

                    {{-- <li class="nav-item"> <a class="nav-link {{ url()->current() == route('enlist') ? 'active' : '' }}"
                        href="{{ route('enlist') }}"><i class="fas fa-user-tie fa-fw me-2"></i>Clientes Subscritos en
                        cursos </a>
                </li> --}}

                    <li class="nav-item"> <a
                            class="nav-link {{ url()->current() == route('finalSurvey.index') ? 'active' : '' }}"
                            href="{{ route('finalSurvey.index') }}"><i class="fas fa-user-tie fa-fw me-2"></i>Encuesta
                            Final del
                            curso </a>
                    </li>
                @endif


                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#collapsepage2" role="button"
                        aria-expanded="false" aria-controls="collapsepage">
                        <i class="fa fa-camera me-2" aria-hidden="true"></i>Fotos
                    </a>
                    <!-- Submenu -->
                    <ul class="nav collapse flex-column 
                    {{ url()->current() == route('payment') ||
                    url()->current() == route('group') ||
                    url()->current() == route('package')
                        ? 'show'
                        : '' }}"
                        id="collapsepage2" data-bs-parent="#navbar-sidebar">
                        @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 4)
                            <li class="nav-item">
                                <a class="nav-link {{ url()->current() == route('payment') ? 'active' : '' }}"
                                    href="{{ route('payment') }}"><i class="fa fa-money" aria-hidden="true"></i>
                                    Pagos</a>
                            </li>
                            <li class="nav-item"> <a
                                    class="nav-link {{ url()->current() == route('group') ? 'active' : '' }}"
                                    href="{{ route('group') }}"><i class="fa fa-cubes" aria-hidden="true"></i>
                                    Grupos</a>
                            </li>
                            <li class="nav-item"> <a
                                    class="nav-link {{ url()->current() == route('package') ? 'active' : '' }}"
                                    href="{{ route('package') }}"><i class="fa fa-gift" aria-hidden="true"></i>
                                    Paquetes</a>
                            </li>
                        @endif

                    </ul>
                </li>
                {{-- <li class="nav-item"> <a class="nav-link {{ url()->current() == route('payment') ? 'active' : '' }}"
                        href="{{ route('payment') }}"><i class="fa fa-money" aria-hidden="true"></i> Pagos</a>
                </li> --}}
                @if (Auth::user()->role_id != 4)
                    <li class="nav-item"> <a
                            class="nav-link {{ url()->current() == route('notification') ? 'active' : '' }}"
                            href="{{ route('notification') }}"><i class="fas fa-bell fa-fw me-2"></i>Notificaciones</a>
                    </li>
                @endif

                {{-- <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#collapseinstructors" role="button"
                        aria-expanded="false" aria-controls="collapseinstructors">
                        <i class="fas fa-user-tie fa-fw me-2"></i>Instructors
                    </a>
                    <!-- Submenu -->
                    {{-- <ul class="nav collapse flex-column" id="collapseinstructors"
                        data-bs-parent="#navbar-sidebar">
                        <li class="nav-item"> <a class="nav-link"
                                href="admin-instructor-list.html">Instructors</a></li>
                        <li class="nav-item"> <a class="nav-link" href="admin-instructor-detail.html">Instructor
                                Detail</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin-instructor-request.html">Instructor requests
                                <span class="badge text-bg-success rounded-circle ms-2">2</span>
                            </a>
                        </li>
                    </ul> 
                </li> --}}

                <!-- Menu item 5 -->
                {{-- <li class="nav-item"> <a class="nav-link" href="admin-review.html"><i
                            class="far fa-comment-dots fa-fw me-2"></i>Reviews</a></li>

                <!-- Menu item 6 -->
                <li class="nav-item"> <a class="nav-link" href="admin-earning.html"><i
                            class="far fa-chart-bar fa-fw me-2"></i>Earnings</a></li>

                <!-- Menu item 7 -->
                <li class="nav-item"> <a class="nav-link" href="admin-setting.html"><i
                            class="fas fa-user-cog fa-fw me-2"></i>Admin Settings</a></li>

                <!-- Menu item 8 -->
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#collapseauthentication" role="button"
                        aria-expanded="false" aria-controls="collapseauthentication">
                        <i class="bi bi-lock fa-fw me-2"></i>Authentication
                    </a>
                    <!-- Submenu -->
                    <ul class="nav collapse flex-column" id="collapseauthentication" data-bs-parent="#navbar-sidebar">
                        <li class="nav-item"> <a class="nav-link" href="sign-up.html">Sign Up</a></li>
                        <li class="nav-item"> <a class="nav-link" href="sign-in.html">Sign In</a></li>
                        <li class="nav-item"> <a class="nav-link" href="forgot-password.html">Forgot
                                Password</a></li>
                        <li class="nav-item"> <a class="nav-link" href="admin-error-404.html">Error 404</a>
                        </li>
                    </ul>
                </li>

                <!-- Title -->
                <li class="nav-item ms-2 my-2">Documentation</li>

                <!-- Menu item 9 -->
                <li class="nav-item"> <a class="nav-link" href="docs/index.html"><i
                            class="far fa-clipboard fa-fw me-2"></i>Documentation</a></li>

                <!-- Menu item 10 -->
                <li class="nav-item"> <a class="nav-link" href="docs/changelog.html"><i
                            class="fas fa-sitemap fa-fw me-2"></i>Changelog</a></li>
                            --}}
            </ul>
            <!-- Sidebar menu end -->

            <!-- Sidebar footer START -->
            <div class="px-3 mt-auto pt-3">
                <div class="d-flex align-items-center justify-content-between text-primary-hover">
                    <a class="h5 mb-0 text-body" href="{{ route('home') }}" data-bs-toggle="tooltip"
                        data-bs-placement="top" title="Home">
                        <i class="bi bi-globe"></i>
                    </a>
                    <a class="h5 mb-0 text-body" href="sign-in.html" data-bs-toggle="tooltip"
                        data-bs-placement="top" title="Cerra sesion"
                        onclick="event.preventDefault();
                        document.getElementById('logout-form').submit();">
                        <i class="bi bi-power"></i>
                    </a>
                </div>
            </div>
            <!-- Sidebar footer END -->

        </div>
    </div>
</nav>
