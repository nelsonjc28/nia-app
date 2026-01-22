@extends('layouts.layout_login')

@section('title')
    <title>Cursos Nia - Login</title>
@endsection

@section('content')
    <!-- Right -->
    <div class="col-12 col-lg-6 m-auto">

        <div class="row my-5">
            <div class="col-sm-10 col-xl-8 m-auto">
                <!-- Title -->
                <span class="mb-0 fs-1">👋</span>
                <h1 class="fs-2">¡Inicia sesión en Nia!</h1>
                <p class="lead mb-4">¡Me alegro de verte! Inicie sesión con su cuenta.</p>

                <!-- Form START -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="exampleInputEmail1" class="form-label">Correo electrónico *</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3"><i
                                    class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="email"
                                class="form-control border-0 bg-light rounded-end ps-1 @error('email') is-invalid @enderror"
                                placeholder="E-mail" id="exampleInputEmail1" required value="{{ old('email') }}">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                    </div>
                    <!-- Password -->
                    <div class="mb-4">
                        <label for="inputPassword5" class="form-label">Clave *</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3"><i
                                    class="fas fa-lock"></i></span>
                            <input type="password" name="password"
                                class="form-control border-0 bg-light rounded-end ps-1 @error('password') is-invalid @enderror"
                                placeholder="password" required id="inputPassword5">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div id="passwordHelpBlock" class="form-text">
                            Tu contraseña debe tener al menos 8 caracteres
                        </div>
                    </div>
                    <!-- Check box -->
                    <div class="mb-4 d-flex justify-content-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Recuerdame</label>
                        </div>
                    </div>
                    <!-- Button -->
                    <div class="align-items-center mt-0">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary mb-0">Iniciar Sesión</button>
                        </div>
                    </div>
                    <div class="mb-4 d-flex justify-content-center my-4">
                        <div class="text-primary-hover">
                            <a href="{{ route('password.request') }}" class="text-secondary">
                                <u>Se te olvidó tu contraseña?</u>
                            </a>
                        </div>
                    </div>
                </form>
                <!-- Form END -->

                <!-- Sign up link -->
                <div class="mt-4 text-center">
                    <span>¿No tienes una cuenta? <a href="{{ route('register') }}">Registrate
                            aquí</a></span>
                </div>
            </div>
        </div> <!-- Row END -->
    @endsection
