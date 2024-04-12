@extends('layouts.layout_home')
@section('title')
    <title>
        Mis recursos</title>
@endsection
@section('content')
    <section class="bg-dark align-items-center d-flex"
        style="background:url(assets/images/pattern/04.png) no-repeat center center; background-size:cover;">
        <!-- Main banner background image -->
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Title -->
                    <h1 class="text-white">Mis Fotos</h1>
                    <!-- Breadcrumb -->
                    <div class="d-flex">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('my_image') }}">Mis
                                        fotos</a></li>
                                {{-- @foreach ($parents as $parent)
                                    <li class="breadcrumb-item"><a
                                            href="{{ route('image_front', $parent->id) }}">{{ $parent->name }}</a>
                                    </li>
                                @endforeach --}}
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="pb-0 py-sm-5">
        <div class="container">
            <!-- Title and select START -->
            <div class="row g-3 align-items-center mb-4">
                <!-- Content -->
                {{--  <div class="col-md-4">
                    <h4 class="mb-0">Showing 1-7 of 32 result</h4>
                </div> --}}

                <!-- Select option -->
                <div class="col-md-8">
                    <div class="row g-3 align-items-center justify-content-md-end me-auto">

                        <!-- List and Grid icon -->
                        {{-- <div class="col-sm-4 col-xl-6 text-md-end d-none d-md-block">
                            <ul class="list-inline mb-0">
                                <!-- Grid icon -->
                                <li class="list-inline-item"><a href="course-grid.html"
                                        class="btn btn-outline-light mb-0 me-2"><i class="fas fa-fw fa-th-large"></i></a>
                                </li>
                                <!-- list icon -->
                                <li class="list-inline-item"><a href="course-list.html"
                                        class="btn btn-outline-light mb-0 me-2"><i class="fas fa-fw fa-list-ul"></i></a>
                                </li>
                            </ul>
                        </div> --}}

                        <!-- Short by filter -->
                        {{--  <form class="col-md-4 border rounded p-1 input-borderless">
                            <select class="form-select js-choice z-index-9" aria-label=".form-select-sm">
                                <option value="">Sort by</option>
                                <option>Free</option>
                                <option>Newest</option>
                                <option>Most popular</option>
                                <option>Most Viewed</option>
                            </select>
                        </form> --}}

                        <!-- Advanced filter responsive toggler START -->
                        <div class="col-4 text-md-end">
                            {{-- <button class="btn btn-primary mb-0 d-xl-none" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                                <i class="fas fa-sliders-h me-1"></i> Show filter
                            </button> --}}
                        </div>
                        <!-- Advanced filter responsive toggler END -->

                    </div>
                </div>
            </div>
            <!-- Title and select END -->

            <div class="row">
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Exito!</strong> {{ session()->get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Exito!</strong> {{ $error }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endforeach
                @endif
                <!-- Main content START -->
                {{-- @if ($thisGroup != null && $thisGroup->password && $password == null)
                    <form action="{{ route('image_front.unlock', $thisGroup->id) }}" method="post">
                        @csrf
                        <h3 class="fs-3">Este grupo es privado, por favor ingresar clave para poder visualizar su
                            contenido </h3>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                        </div>

                        <button type="submit" class="btn btn-primary">Enviar</button>
                    </form>
                @else --}}
                <div class="col-xl-12 col-xxl-12">

                    <!-- Course list START -->
                    <div class="row g-4">
                        <!-- Card list START -->
                        @foreach ($myPackages as $packages)
                            @foreach ($packages as $package)
                                <div class="col-2" id="{{ $package->id }}">

                                    <div class="row ">

                                        <div class="col-12 d-flex justify-content-center">
                                            <a href="{{ route('my_image.packageContent', $package->id) }}"><i
                                                    class="fa fa-folder fa-5x" aria-hidden="true"></i></a>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center">
                                            <a href="{{ route('my_image.packageContent', $package->id) }}">
                                                <h5>{{ $package->name }}</h5>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>

                    <div class="row g-4">

                        @foreach ($myImages as $item)
                            @foreach ($item as $img)
                                @php
                                  $group = App\Models\GroupImage::where('id', $img->imageable_id)->first()->group->name;

                                @endphp
                                <div class="card col-3">
                                    <img class="card-img-top" src="{{ asset('/groups/'.$group.'/' . $img->image) }}"
                                        alt="Card image cap">
                                    <div class="card-body">
                                        <div class="row">

                                            <div class="d-grid gap-2">
                                                <a href="{{ route('my_image.downloadImage', $img->id) }}"
                                                    class="btn btn-primary">Descargar</a>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                                {{-- <div class="col-2" id="{{ $image->id }}">

                                    <div class="row ">
                                        <div class="group-btn-${item.id}" style="display:none">
                                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Editar"
                                                onclick="editGroup(${item.id})">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="Delete" onclick="deleteGroup(${item.id})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <div class="col-12 d-flex justify-content-center">
                                            <a href="{{ route('image_front', $group->id) }}"><i class="fa fa-folder fa-5x"
                                                    aria-hidden="true"></i></a>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center">
                                            <a href="{{ route('image_front', $group->id) }}">
                                                <h5>{{ $group->name }}</h5>
                                            </a>
                                        </div>
                                    </div>
                                </div> --}}
                            @endforeach
                        @endforeach
                        {{--
                            @foreach ($groupImages as $image)
                                @php
                                    $img = App\Models\Image::where('imageable_type', get_class($image))
                                        ->where('imageable_id', $image->id)
                                        ->where('type', 'withWatermark')
                                        ->first();
                                @endphp
                                <div class="card col-3">
                                    <img class="card-img-top" src="{{ asset('/groups/image/' . $img->image) }}"
                                        alt="Card image cap">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-7">
                                                <h5 class="card-title mt-2">Precio:{{ $image->price }}</h5>
                                            </div>
                                            <div class="col-5">
                                                <button class="btn btn-primary btn-sm"
                                                    onclick="addItem({{ $image->id }})"><i class="fa fa-shopping-cart"
                                                        aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endforeach --}}



                        <!-- Card list END -->
                    </div>
                    <!-- Course list END -->

                    <!-- Pagination START -->
                    {{-- <div class="col-12">
                        {!! $courses->links('pagination::bootstrap-4-home') !!}
                    </div> --}}
                    <!-- Pagination END -->
                </div>
                {{-- @endif --}}
                <!-- Main content END -->

                <!-- Right sidebar START -->
                <div class="col-lg-3 col-xxl-4">
                    <!-- Responsive offcanvas body START -->
                    <div class="offcanvas-xl offcanvas-end" tabindex="-1" id="offcanvasSidebar"
                        aria-labelledby="offcanvasSidebarLabel">
                        <div class="offcanvas-header bg-light">
                            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Advance Filter</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
                        </div>
                        {{-- <div class="offcanvas-body p-3 p-xl-0">
                            <form>
                                <!-- Price START -->
                                <div class="card card-body shadow p-4 mb-4">
                                    <!-- Title -->
                                    <h4 class="mb-3">Subcategorias</h4>
                                    <ul class="list-inline mb-0">
                                        <!-- Price item -->
                                        @foreach ($category->subcategories as $sub)
                                            <li class="list-inline-item">
                                                <a href="{{route('subcategoryCourses',$sub->id)}}" class="btn btn-light btn-primary-soft-check"
                                                    for="option1">{{ $sub->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <!-- Skill level START -->

                                <!-- Language END -->
                            </form><!-- Form End -->
                        </div> --}}
                    </div>
                    <!-- Responsive offcanvas body END -->
                </div>
                <!-- Right sidebar END -->

            </div><!-- Row END -->
        </div>
    </section>
@endsection

@section('script')
    <script>
        function getTotalItems() {
            $.get({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: window.location.origin + "/shoppingcart/total/cart",
                success: function(data) {
                    if (data > 0) {
                        $('#notificationCart').append(`
    <span class="notif-badge animation-blink"></span>
    `);
                    }
                },
                error: function(errors) {


                }
            })
        }

        function addItem(id) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: window.location.origin + "/shoppingcart/store",
                type: 'POST',
                data: {
                    id: id
                },
                success: function(data) {
                    getTotalItems();

                    toastr.success(
                        'El item se ha agregado al carrito.',
                        'Exito!');
                },
                error: function(errors) {

                    $.each(errors.responseJSON.errors, function(i, item) {
                        toastr.error(
                            item,
                            'Error!')
                    });
                }
            });
        }

        $(document).ready(function() {



        })
    </script>
@endsection
