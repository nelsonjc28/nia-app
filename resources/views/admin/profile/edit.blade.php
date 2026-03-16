@extends('layouts.admin.app')

@section('title')
<title>Cursos Nia - Dashboard</title>
@endsection

@section('content')
<div class="card bg-transparent border rounded-3">
    <!-- Card header -->
    <div class="card-header bg-transparent border-bottom">
        <h3 class="card-header-title mb-0">Edit Profile</h3>
    </div>
    <!-- Card body START -->
    <div class="card-body">
        <!-- Form -->
        <form class="row g-4" action="{{ route('admin.profileupdate', [$user->id]) }}"   method="post"  enctype="multipart/form-data">
             @csrf
            <!-- Profile picture -->
            <div class="col-12 justify-content-center align-items-center">
                <label class="form-label">Profile picture</label>
                <div class="d-flex align-items-center">
                    <label class="position-relative me-4" for="uploadfile-1" title="Replace this pic">
                        <!-- Avatar place holder -->
                        <span class="avatar avatar-xl">
                            <img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="{{ $user->img_profile ? $user->img_profile_url : asset('images/user.jpg') }}" alt="">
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

<!-- NIA Platform Link Section -->
<div class="card bg-transparent border rounded-3 mt-4">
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
@endsection

@section('script')
<script>
    $(document).ready(function() {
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
