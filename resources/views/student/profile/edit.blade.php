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
                                        src="{{ $user->img_profile ? $user->img_profile_url : asset('images/user.jpg') }}"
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
                                            <span class="text-body fw-light">Coursos Completados</span>
                                        </li>
                                        <li class="list-inline-item me-3 mb-1 mb-sm-0">
                                            <span class="h6">{{ array_sum($total_completed_lessons) }}</span>
                                            <span class="text-body fw-light">Lecciones Completadas </span>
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
                                    <a class="list-group-item {{ url()->current() == route('dashboard.student') ? 'active' : '' }}"
                                        href="{{ route('dashboard.student') }}"><i
                                            class="bi bi-ui-checks-grid fa-fw me-2"></i>Dashboard</a>
                                    <a class="list-group-item" href="student-subscription.html"><i
                                            class="bi bi-card-checklist fa-fw me-2"></i>Mis Subscripciones</a>
                                    <a class="list-group-item {{ url()->current() == route('myCourses') ? 'active' : '' }}"
                                        href="{{ route('myCourses') }}"><i class="bi bi-basket fa-fw me-2"></i>Mis
                                        Cursos</a>
                                    {{-- <a class="list-group-item" href="student-course-resume.html"><i
                                            class="far fa-fw fa-file-alt me-2"></i>Curso Resumen</a>
                                    <a class="list-group-item" href="student-quiz.html"><i
                                            class="bi bi-question-diamond fa-fw me-2"></i>Quiz</a>
                                    <a class="list-group-item" href="student-payment-info.html"><i
                                            class="bi bi-credit-card-2-front fa-fw me-2"></i>Payment info</a>
                                    <a class="list-group-item" href="student-bookmark.html"><i
                                            class="bi bi-cart-check fa-fw me-2"></i>Wishlist</a> --}}
                                    <a class="list-group-item {{ url()->current() == route('student.profile', [Auth::user()->id]) ? 'active' : '' }}"
                                        href="{{ route('student.profile', [Auth::user()->id]) }}"><i
                                            class="bi bi-pencil-square fa-fw me-2"></i>Editar Perfil</a>
                                    {{-- <a class="list-group-item" href="instructor-setting.html"><i
                                            class="bi bi-gear fa-fw me-2"></i>Configuracion</a>
                                    <a class="list-group-item" href="eliminar-profile.html"><i
                                            class="bi bi-trash fa-fw me-2"></i>Eliminar Perfil</a> --}}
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
                            <h3 class="card-header-title mb-0">Editar Perfil</h3>
                        </div>
                        <!-- Card body START -->
                        <div class="card-body">
                            <!-- Form -->
                            <form class="row g-4" action="{{ route('student.profileupdate', [$user->id]) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <!-- Profile picture -->
                                <div class="col-12 justify-content-center align-items-center">
                                    <label class="form-label">Foto</label>
                                    <div class="d-flex align-items-center">
                                        <label class="position-relative me-4" for="uploadfile-1" title="Replace this pic">
                                            <!-- Avatar place holder -->
                                            <span class="avatar avatar-xl">
                                                <img id="uploadfile-1-preview"
                                                    class="avatar-img rounded-circle border border-white border-3 shadow"
                                                    src="{{ $user->img_profile ? $user->img_profile_url : asset('images/user.jpg') }}" alt="">
                                            </span>
                                        </label>
                                        <!-- Upload button -->
                                        <label class="btn btn-primary-soft mb-0" for="uploadfile-1">Canbiar</label>
                                        <input id="uploadfile-1" class="form-control d-none" type="file"
                                            name="img_profile">
                                    </div>
                                </div>

                                <!-- Full name -->
                                <div class="col-md-6">
                                    <label class="form-label">Nombree</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" value="{{ $user->name }}"
                                            placeholder="First name" name="name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Apellido</label>
                                    <input type="text" class="form-control" value="{{ $user->last_name }}"
                                        placeholder="Last name" name="last_name">
                                </div>
                                <!-- Email id -->
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input class="form-control" type="email" value="{{ $user->email }}"
                                        placeholder="Email" name="email">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Password</label>
                                    <input class="form-control" type="password" value="" name="password">
                                </div>

                                

                                <!-- Phone number -->
                                {{-- <div class="col-md-6">
                                    <label class="form-label">Phone number</label>
                                    <input type="text" class="form-control" value="{{ $user->cell_phone }}"
                                        placeholder="Phone number" name="phone_number">
                                </div> --}}
                                <!-- Save button -->
                                <div class="d-sm-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary mb-0">Guardar</button>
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

    <!-- =======================
                            NIA Platform Link START -->
    <section class="pt-0">
        <div class="container">
            <div class="row">
                <div class="col-xl-9 offset-xl-3">
                    <div class="card bg-transparent border rounded-3">
                        <!-- Card header -->
                        <div class="card-header bg-transparent border-bottom">
                            <h3 class="card-header-title mb-0">
                                <i class="fas fa-link me-2"></i>Enlazar con Plataforma NIA
                            </h3>
                        </div>
                        <!-- Card body START -->
                        <div class="card-body">
                            @if($user->nia_external_id)
                                <!-- Usuario ya enlazado -->
                                <div class="alert alert-success">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle me-3 fs-4"></i>
                                        <div>
                                            <h6 class="mb-1">Plataforma NIA Enlazada</h6>
                                            <p class="mb-0">Tu cuenta ya está conectada con la plataforma NIA (ID: {{ $user->nia_external_id }})</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Formulario para enlazar -->
                                <div class="row g-4">
                                    <div class="col-md-8">
                                        <label class="form-label">Correo Electrónico de NIA</label>
                                        <div class="input-group">
                                            <input type="email" class="form-control" id="niaEmail" 
                                                   placeholder="Ingresa tu correo de la plataforma NIA" 
                                                   name="nia_email">
                                            <button class="btn btn-primary" type="button" id="searchNiaUser">
                                                <i class="fas fa-search me-2"></i>Buscar
                                            </button>
                                        </div>
                                        <div class="form-text">Ingresa el correo electrónico que usas en la plataforma NIA para enlazar tu cuenta</div>
                                    </div>
                                </div>



                                <!-- Loading -->
                                <div id="loading" class="mt-4 text-center" style="display: none;">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Buscando...</span>
                                    </div>
                                    <p class="mt-2">Buscando usuario en la plataforma NIA...</p>
                                </div>

                                <!-- Error -->
                                <div id="errorResult" class="mt-4" style="display: none;">
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <span id="errorMessage"></span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <!-- Card body END -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =======================
                            NIA Platform Link END -->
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

            // NIA Platform Link functionality
            let currentNiaUser = null;

            // Buscar usuario en NIA
            $('#searchNiaUser').on('click', function() {
                const email = $('#niaEmail').val().trim();
                
                if (!email) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campo requerido',
                        text: 'Por favor ingresa un correo electrónico'
                    });
                    return;
                }

                // Mostrar loading
                $('#loading').show();
                $('#searchResult').hide();
                $('#errorResult').hide();

                // Hacer petición AJAX directa a la API externa de NIA
                $.ajax({
                    url: `https://nia.789.com.mx/api/infoPadres/${email}`,
                    method: 'GET',
                    crossDomain: true,
                    success: function(userData) {
                        $('#loading').hide();
                        
                        console.log('Respuesta de la API:', userData); // Debug
                        
                        // Verificar si la respuesta es exitosa y contiene datos del padre
                        if (userData && userData.status === '200' && userData.error === 'false' && userData.padre) {
                            const padre = userData.padre;
                            
                            // Verificar si se encontró el usuario con los campos requeridos
                            if (padre.nombre && padre.apaterno) {
                                currentNiaUser = {
                                    nombre: padre.nombre,
                                    apaterno: padre.apaterno,
                                    email: email,
                                    nia_external_id: padre.id || null
                                };
                                
                                // Mostrar SweetAlert de confirmación
                                Swal.fire({
                                    icon: 'question',
                                    title: 'Usuario Encontrado en NIA',
                                    html: `
                                        <div class="text-start">
                                            <p><strong>Nombre:</strong> ${padre.nombre}</p>
                                            <p><strong>Apellido:</strong> ${padre.apaterno}</p>
                                            <p><strong>Correo:</strong> ${email}</p>
                                        </div>
                                    `,
                                    showCancelButton: true,
                                    confirmButtonText: 'Sí, es mi usuario',
                                    cancelButtonText: 'No, no es mi usuario',
                                    confirmButtonColor: '#28a745',
                                    cancelButtonColor: '#dc3545'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Usuario confirmó, proceder a enlazar
                                        linkNiaAccount(currentNiaUser);
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Usuario no encontrado',
                                    text: 'No se encontró información del usuario en NIA con ese correo electrónico'
                                });
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Usuario no encontrado',
                                text: 'No se encontró información del usuario en NIA con ese correo electrónico'
                            });
                        }
                    },
                    error: function(xhr) {
                        $('#loading').hide();
                        
                        console.log('Error en la petición:', xhr); // Debug
                        
                        let errorMessage = 'Error al conectar con la plataforma NIA';
                        
                        if (xhr.status === 404) {
                            errorMessage = 'No se encontró el usuario con ese correo electrónico en NIA';
                        } else if (xhr.status === 0) {
                            errorMessage = 'Error de conexión. Verifica tu conexión a internet o que la API de NIA esté disponible';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de conexión',
                            text: errorMessage
                        });
                    }
                });
            });

            // Función para enlazar cuenta de NIA
            function linkNiaAccount(niaUser) {
                if (!niaUser || !niaUser.nia_external_id) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se puede enlazar la cuenta. Falta información del usuario.'
                    });
                    return;
                }

                // Mostrar loading en SweetAlert
                Swal.fire({
                    title: 'Enlazando cuenta...',
                    html: 'Por favor espera mientras se enlaza tu cuenta con NIA',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Hacer petición AJAX para enlazar
                $.ajax({
                    url: '{{ route("nia.assignId") }}',
                    method: 'POST',
                    data: {
                        nia_external_id: niaUser.nia_external_id,
                        confirm: true,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Cuenta enlazada exitosamente!',
                                text: 'Tu cuenta ha sido conectada con la plataforma NIA',
                                confirmButtonText: 'Continuar'
                            }).then(() => {
                                // Recargar la página para mostrar el estado actualizado
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error al enlazar',
                                text: response.message || 'Ocurrió un error al enlazar la cuenta'
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Error al enlazar la cuenta';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de conexión',
                            text: errorMessage
                        });
                    }
                });
            }

            // Buscar al presionar Enter en el campo de email
            $('#niaEmail').on('keypress', function(e) {
                if (e.which === 13) {
                    $('#searchNiaUser').click();
                }
            });
        });
    </script>
@endsection
