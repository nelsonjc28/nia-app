@extends('layouts.layout_login')

@section('content')
 <div class="col-12 col-lg-6 m-auto">

    <div class="row my-5">
        <div class="col-sm-10 col-xl-8 m-auto">
            <!-- Title -->
            <span class="mb-0 fs-1">👋</span>
            <h1 class="fs-2">¡restablece tu contraseña en Nia!</h1>
            <p class="lead mb-4">¡Me alegro de verte! restablece tu contraseña.</p>

            @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
            <!-- Form START -->
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <!-- Email -->
                <div class="mb-4">
                    <label for="exampleInputEmail1" class="form-label">Correo electrónico *</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3"><i
                                class="bi bi-envelope-fill"></i></span>
                        <input type="email" name="email"
                            class="form-control border-0 bg-light rounded-end ps-1 @error('email') is-invalid @enderror"
                            placeholder="E-mail" id="exampleInputEmail1" required value="{{ $email ?? old('email') }}">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="exampleInputEmail1" class="form-label">Clave *</label>
                    
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3"><i
                                class="fas fa-lock"></i></span>
                        <input type="password" name="password"
                            class="form-control border-0 bg-light rounded-end ps-1 @error('password') is-invalid @enderror"
                            placeholder="password" id="exampleInputEmail1" required >
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                </div>


                <div class="mb-4">
                    <label for="exampleInputEmail1" class="form-label">Confirmar clave *</label>
                    
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3"><i
                                class="fas fa-lock"></i></span>
                        <input type="password" name="password_confirmation"
                            class="form-control border-0 bg-light rounded-end ps-1 @error('password') is-invalid @enderror"
                            placeholder="password" id="exampleInputEmail1" required >
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                </div>
                
                
                <!-- Button -->
                <div class="align-items-center mt-0">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary mb-0" type="button">Restablecer contraseña</button>
                    </div>
                </div>
            </form>
        </div>
    </div> <!-- Row END -->


 


{{-- @endsection 
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Reset Password') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Reset Password') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
--}}
@endsection
