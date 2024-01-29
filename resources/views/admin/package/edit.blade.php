@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Paquetes - Crear</title>
@endsection
@section('content')
    <section class="py-0 bg-blue h-100px align-items-center d-flex h-200px rounded-0"
        style="background:url({{ asset('images/pattern/04.png') }}) no-repeat center center; background-size:cover;">
        <!-- Main banner background image -->
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <!-- Title -->
                    <h1 class="text-white">Editar paquete</h1>
                </div>
            </div>
        </div>
    </section>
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
                        <form method="POST" action="{{ route('package.update', $package->id) }}"
                            enctype="multipart/form-data" id="courseForm">
                            @csrf
                            <!-- Step 1 content START -->
                            <div class="content">
                                <!-- Title -->
                                <div class="row g-4">
                                    <!-- Course title -->
                                    <div class="col-12">
                                        <label class="form-label">Nombre</label>
                                        <input class="form-control" name="name" id="title" type="text"
                                            placeholder="Nombre" required value="{{ $package->name }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">precio</label>
                                        <input class="form-control" name="price" id="price" type="number"
                                            min="1" placeholder="Nombre" required value="{{ $package->price }}">
                                    </div>

                                    <!-- Short description -->


                                    <!-- Course description -->
                                    <div class="col-12 row mt-5">
                                        @foreach ($groups as $group)
                                            <div class="col-12" id="{{ $group->id }}">
                                                <h5>{{ $group->name }}</h5>
                                            </div>

                                            @foreach ($group->groupImages as $groupImage)
                                                @php
                                                    $img = App\Models\Image::where('imageable_type', get_class($groupImage))
                                                        ->where('imageable_id', $groupImage->id)
                                                        ->where('type', 'withWatermark')
                                                        ->first();
                                                @endphp
                                                <div class="card col-3">
                                                    <img class="card-img-top"
                                                        src="{{ asset('/groups/image/' . $img->image) }}"
                                                        alt="Card image cap">
                                                    <div class="card-body">
                                                        <div class="row">

                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="groupImage[]" value="{{ $groupImage->id }}"
                                                                    {{ in_array($groupImage->id, $packageImages) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="flexCheckChecked">
                                                                    Seleccione
                                                                </label>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            @endforeach
                                        @endforeach
                                        <!-- Step 1 button -->
                                        <div class="d-flex justify-content-end mt-3">
                                            <button type="submit" class="btn btn-primary next-btn mb-0">Guardar</button>
                                        </div>
                                    </div>
                                    <!-- Basic information START -->
                                </div>
                                <!-- Step 1 content END -->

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
        // START: 21 Quill Editor
        /* let quill = new Quill('#quilleditor', {
            modules: {
                toolbar: '#quilltoolbar'
            },
            theme: 'snow'
        }); */
        let subcategory_id = document.querySelector('#subcategory_id');
        let choices = new Choices(subcategory_id);

        $(document).ready(function() {
            let saveCourse = function() {
                $('#detail').val(quill.getText());
                $('#courseForm').submit();
            }




            $('#category_id').on('change', function() {
                let category_id = $(this).val();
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
            })


            $('#courseForm').on('submit', function(e) {
                if ($('#user_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar un instructor.',
                        'error!');
                }

                if ($('#state_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar un estado.',
                        'error!');
                }

                if ($('#category_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar una categoria.',
                        'error!');
                }
                if ($('#subcategory_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar un subcategoria.',
                        'error!');
                }
                if ($('#language_id').val() == 'Seleccione') {
                    e.preventDefault();
                    toastr.error(
                        'Debe seleccionar un lenguaje.',
                        'error!');
                }

                if (quill.getLength() == 1) {

                    e.preventDefault();
                    toastr.error(
                        'Debe agregar un detalle.',
                        'error!');
                } else {
                    $('#detailCourse').val(quill.container.innerHTML);
                }

            });

        })
    </script>
@endsection
