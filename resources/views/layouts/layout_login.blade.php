<!DOCTYPE html>
<html lang="es">

<head>
    @yield('title')


    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Webestica.com">
    <meta name="description" content="Eduport- LMS, Education and Course Theme">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/logo/favicon.png') }}">
    <link rel="manifest" href="{{ url('/site.webmanifest') }}">
    <script>
        (function() {
            window.__niaDeferredBIP = null;
            window.addEventListener('beforeinstallprompt', function(e) {
                e.preventDefault();
                window.__niaDeferredBIP = e;
                if (typeof window.__niaConsumeBip === 'function') window.__niaConsumeBip(e);
            });
        })();
    </script>
    <meta name="theme-color" content="#6bbd86">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="apple-touch-icon" href="{{ asset('images/logo/pwa-192.png') }}">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&family=Roboto:wght@400;500;700&display=swap">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css"
        integrity="sha512-oe8OpYjBaDWPt2VmSFR+qYOdnTjeV9QPLJUeqZyprDEQvQLJ9C5PCFclxwNuvb/GQgQngdCXzKSFltuHD3eCxA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        
    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/choices/css/choices.min.css') }}">

    <!-- Theme CSS -->
    <link id="style-switch" rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}">

</head>

<body>

    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <section class="p-0 d-flex align-items-center position-relative overflow-hidden">

            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 pt-2">
                        <div class="row ">
                            <div class="col-4">
                                <a class="btn btn-primary btn-sm" href="/home">Regresar</a>
                            </div>
                            <div class="col-4 text-center pt-3">
                                <a class="navbar-brand" href="/home">
                                    <img width="120px" class="light-mode-item navbar-brand-item"
                                        src="{{ asset('images/logo/logo-nia.png') }}" alt="logo">
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- left -->
                    <!-- <div
                        class="col-12 col-lg-6 d-md-flex align-items-center justify-content-center bg-primary bg-opacity-10 vh-lg-100">
                        <div class="p-3 p-lg-5">
                            <div class="text-center">
                                <h2 class="fw-bold">Bienvenido a nuestra comunidad más grande</h2>
                                <p class="mb-0 h6 fw-light">¡Aprendamos algo nuevo hoy!</p>
                            </div>
                            <img src="{{ asset('images/element/02.svg') }}" class="mt-5" alt="">
                            <div class="d-sm-flex mt-5 align-items-center justify-content-center">
                                <ul class="avatar-group mb-2 mb-sm-0">
                                    <li class="avatar avatar-sm">
                                        <img class="avatar-img rounded-circle" src="{{ asset('images/avatar/01.jpg') }}"
                                            alt="avatar">
                                    </li>
                                    <li class="avatar avatar-sm">
                                        <img class="avatar-img rounded-circle" src="{{ asset('images/avatar/02.jpg') }}"
                                            alt="avatar">
                                    </li>
                                    <li class="avatar avatar-sm">
                                        <img class="avatar-img rounded-circle" src="{{ asset('images/avatar/03.jpg') }}"
                                            alt="avatar">
                                    </li>
                                    <li class="avatar avatar-sm">
                                        <img class="avatar-img rounded-circle" src="{{ asset('images/avatar/04.jpg') }}"
                                            alt="avatar">
                                    </li>
                                </ul>
                                <p class="mb-0 h6 fw-light ms-0 ms-sm-3">4k+ Estudiantes se unieron a nosotros, ahora es
                                    tu turno.</p>
                            </div>
                        </div>
                    </div> -->

                    @yield('content')

                </div>
            </div> <!-- Row END -->
            </div>
        </section>
    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- Back to top -->
    <div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i>
    </div>

    <div id="nia-pwa-install-bar" role="region" aria-label="Instalar aplicación" hidden aria-hidden="true">
        <div class="nia-pwa-install-inner">
            <div class="nia-pwa-install-chrome" hidden>
                <p>¿Quieres instalar <strong>Nia</strong> en tu dispositivo para abrirla como una app?</p>
                <div class="nia-pwa-actions">
                    <button type="button" class="btn btn-light btn-sm" data-pwa-install>Instalar</button>
                    <button type="button" class="btn btn-sm btn-pwa-secondary" data-pwa-dismiss>Ahora no</button>
                </div>
            </div>
            <div class="nia-pwa-install-ios" hidden>
                <p>Para añadir Nia a tu pantalla de inicio: en Safari, toca <strong>Compartir</strong> y luego
                    <strong>Añadir a la pantalla de inicio</strong>.</p>
                <div class="nia-pwa-actions">
                    <button type="button" class="btn btn-light btn-sm" data-pwa-ios-ok>Entendido</button>
                </div>
            </div>
            <div class="nia-pwa-install-fallback" hidden>
                <p>Para instalar <strong>Nia</strong> en Chrome: menú <strong>⋮</strong> (arriba a la derecha) →
                    <strong>«Instalar Nia…»</strong>, <strong>«Guardar e instalar página como aplicación»</strong> o
                    <strong>Aplicación → Instalar esta página como aplicación</strong> (el texto depende de la versión).</p>
                <div class="nia-pwa-actions">
                    <button type="button" class="btn btn-light btn-sm" data-pwa-fallback-ok>Entendido</button>
                    <button type="button" class="btn btn-sm btn-pwa-secondary" data-pwa-dismiss>Ahora no</button>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/pwa-install.js') }}"></script>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI="
        crossorigin="anonymous"></script>
    <script src="{{ asset('vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Template Functions -->
    <script src="{{ asset('js/functions.js') }}"></script>
    <script src="{{ asset('vendor/choices/js/choices.min.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"
        integrity="sha512-lbwH47l/tPXJYG9AcFNoJaTMhGvYWhVM9YI43CT+uteTRRaiLCui8snIgyAN8XWgNjNhCqlAUdzZptso6OCoFQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    @yield('scripts')

</body>

</html>
