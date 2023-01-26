@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Cursos - Crear</title>
@endsection
@section('content')
    <section>
        <div class="container">

            <div class="card bg-transparent border rounded-3 mb-5">
                {{-- @php
                    dd($errors);
                @endphp --}}
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> {{ $error }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endforeach
                @endif

                <!-- Card body START -->
                <div class="card-body">
                    <!-- Step content START -->
                    <div class="bs-stepper-content">
                        <form method="POST" action="{{ route('course.store') }}" enctype="multipart/form-data" id="courseForm">
                            <textarea name="detail" style="display:none" id="detailCourse"></textarea>
                            @csrf
                            <!-- Step 1 content START -->
                            <div class="content">
                                <!-- Title -->
                                <h4>Información del Cliente </h4>

                                <hr> <!-- Divider -->

                                <!-- Basic information START -->
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label class="form-label">Nombre</label>
                                        <input class="form-control" name="cliente_name" id="cliente_name" type="text" value="{{ $user->name }}" disabled>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Apellido</label>
                                        <input class="form-control" name="cliente_apellido" id="cliente_apellido" type="text" value="{{ $user->last_name }}" disabled>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Email</label>
                                        <input class="form-control" name="cliente_email" id="cliente_email" type="text" value="{{ $user->email }}" disabled>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Card body END -->
            </div>
        </div>
    </section>
    <!-- =======================
                                                                                                                                                                                                                                    Steps END -->
@endsection

@section('script')
    <script>
       
    </script>
@endsection
