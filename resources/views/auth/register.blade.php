@extends('layouts.layout_login')

@section('title')
    <title>Cursos Nia - Registrate</title>
@endsection

@section('content')
    <div class="col-12 col-lg-6 m-auto">
        <div class="row my-5">
            <div class="col-sm-10 col-xl-8 m-auto">
                <!-- Title -->
                <img src="assets/images/element/03.svg" class="h-40px mb-2" alt="">
                <h2>Regístrese para su cuenta!</h2>
                <p class="lead mb-4">¡Me alegro de verte! Regístrese con su cuenta.</p>

                <!-- Form START -->
                <form method="POST" action="{{ route('register') }}" id="register">
                    @csrf
                    <!-- nombre -->
                    <div class="mb-4">
                        <label for="exampleInputName" class="form-label">Nombre *</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3"><i
                                    class="bi bi-person-fill"></i></span>
                            <input type="text" name="name"
                                class="form-control border-0 bg-light rounded-end ps-1 @error('name') is-invalid @enderror"
                                placeholder="Nombre" id="exampleInputName">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                    </div>
                    <div class="mb-4">
                        <label for="last_name" class="form-label">Apellido *</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3"><i
                                    class="bi bi-person-fill"></i></span>
                            <input type="text" name="last_name"
                                class="form-control border-0 bg-light rounded-end ps-1 @error('last_name') is-invalid @enderror"
                                placeholder="apellido" id="last_name">
                            @error('last_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                    </div>
                    <!-- Email -->
                    <div class="mb-4">
                        <label for="exampleInputEmail1" class="form-label">Correo *</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3 "><i
                                    class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="email"
                                class="form-control border-0 bg-light rounded-end ps-1 @error('email') is-invalid @enderror"
                                placeholder="E-mail" id="exampleInputEmail1">
                            @error('email')
                                {{-- @php
                            dd($message)
                        @endphp --}}
                                <span class="invalid-feedback">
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
                                placeholder="*********" id="inputPassword5">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                    </div>
                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirmar Clave *</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light rounded-start border-0 text-secondary px-3"><i
                                    class="fas fa-lock"></i></span>
                            <input type="password" name="password_confirmation"
                                class="form-control border-0 bg-light rounded-end ps-1" placeholder="*********"
                                id="password_confirmation">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="category_id" class="form-label">Categoria *</label>
                        <div class="input-group input-group-lg">
                            <select name="category_id" id="category_id"
                                class="form-control border-0 bg-light rounded-end ps-1">
                                <option value="">Seleccione</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            {{-- <input type="password" name="password_confirmation"
                                class="form-control border-0 bg-light rounded-end ps-1" placeholder="*********"
                                id="password_confirmation"> --}}
                        </div>
                    </div>
                    <div class="col-md-12 mb-4">
                        <label class="form-label">Subcategoria</label>
                        <select name="subcategory_id" id="subcategory_id"
                            class="form-select border-0 z-index-9 bg-transparent" aria-label=".form-select-sm">
                            <option>Seleccione</option>
                            {{-- @foreach ($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}">{{ $subcategory->name }}
                                </option>
                            @endforeach --}}
                        </select>
                    </div>
                    <!-- Check box -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="checkbox-1">
                            <label class="form-check-label" for="checkbox-1">Al registrarse, usted acepta los<a
                                    href="#"> terminos de servicio</a></label>
                        </div>
                    </div>
                    <!-- Button -->
                    <div class="align-items-center mt-0">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary mb-0" type="button">Registrarse</button>
                        </div>
                    </div>
                </form>
                <!-- Form END -->

                <!-- Sign up link -->
                <div class="mt-4 text-center">
                    <span>¿Ya tienes una cuenta?<a href="{{ route('login') }}"> Inicie sesion aqui</a></span>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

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
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection
@section('scripts')
    <script>
        let subcategory_id = document.querySelector('#subcategory_id');
        let choices = new Choices(subcategory_id);
        $(document).ready(function() {

            $('#register').on('submit', function(e) {
                console.log($('#subcategory_id').val());
                if ($('#subcategory_id').val() == '') {
                    e.preventDefault();

                    toastr.error('Debe seleccionar una subcategoria',
                        'Error!')

                }
            })

            $('#category_id').change(function() {
                let category_id = $('#category_id').val();
                $.get({
                    url: window.location.origin + "/subcategory/get/" + category_id,
                    success: function(data) {

                        let options = [{
                            value: '',
                            label: 'Seleccione',
                            selected: true,
                            disabled: false
                        }];
                        $.each(data, function(i, item) {

                            options.push({
                                value: item.id,
                                label: item.name,
                                disabled: false
                            });

                        });
                        choices.clearChoices();
                        choices.setChoices(options);


                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i, item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })
            });

        })
    </script>
@endsection
