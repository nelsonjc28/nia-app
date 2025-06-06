@extends('layouts.layout_home')
@section('title')
    <title>
        Fotos</title>
    <link rel="stylesheet" href="{{ asset('css/lightgallery.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lg-thumbnail.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lg-zoom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lightgallery-bundle.css') }}">
    <style>
        /* Estilos para la marca de agua */
        .lg-item img.watermarked {
            position: relative;
        }

        .lg-item:after {
            content: url({{ asset('images/logo/logo-nia.png') }});
            /* URL de la imagen de marca de agua */
            position: absolute;
            bottom: 570px;
            /* Tamaño específico de la marca de agua */
            /* Ajustar según sea necesario */
            left: 50px;
            /* Ajustar según sea necesario */
            opacity: 0.5;
            /* Opacidad de la marca de agua */
            width: 10px;
            height: 20px;
            pointer-events: none;
            /* Evitar que la marca de agua sea seleccionable */
        }

        .marca-de-agua {
            position: absolute;
            top: 90px;
            /* Distancia desde el borde inferior */
            right: 45px;
            /* Distancia desde el borde derecho */
            opacity: 0.5;
            /* Opacidad para que la marca de agua no sea muy intrusiva */
            width: 180px;
        }
    </style>
@endsection
@section('content')
    <section class="bg-dark align-items-center d-flex"
        style="background:url(assets/images/pattern/04.png) no-repeat center center; background-size:cover;">
        <!-- Main banner background image -->
        <div class="container">
            <div class="row">
                <div class="col-10">
                    <!-- Title -->
                    <h1 class="text-white">Fotos</h1>
                    <!-- Breadcrumb -->
                    <div class="d-flex">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{ route('image_front') }}">Fotos</a></li>
                                @foreach ($parents as $parent)
                                    <li class="breadcrumb-item"><a
                                            href="{{ route('image_front', $parent->id) }}">{{ $parent->name }}</a>
                                    </li>
                                @endforeach
                            </ol>
                        </nav>
                    </div>

                </div>
                <div class="col-2">
                    <a class="btn btn-primary mt-4" href="{{ route('my_image') }}">
                        <i class="fas fa-camera"></i>
                        {{-- <i class="fas  {{ $category->icon }}  fs-6 pr-2"></i> --}}
                        Mis fotos
                    </a>
                </div>
            </div>
        </div>
    </section>


    <section class="pb-0 py-sm-5">
        <div class="container">
            <!-- Title and select START -->
            <div class="row g-3 align-items-center mb-1">
                <!-- Content -->
                {{--  <div class="col-md-4">
                    <h4 class="mb-0">Showing 1-7 of 32 result</h4>
                </div> --}}

                <!-- Select option -->
                <div class="col-md-12">
                    <div class="row g-3 align-items-center justify-content-md-end me-auto">

                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-heading">Paquetes!</h4>
                            @foreach ($packages as $package)
                                <p>Desde <strong>{{ $package->from }}</strong> fotos hasta
                                    <strong>{{ $package->to }}</strong> ${{ $package->price }}
                                </p>
                            @endforeach

                            <h5>Las fotos son acumulativas</h5>

                        </div>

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
                @php
                    /* dd($errors); */
                @endphp
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> {{ $error }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endforeach
                @endif
                <!-- Main content START -->
                @if ($thisGroup != null && $thisGroup->password && $password == null)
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
                @else
                    <div class="col-xl-12 col-xxl-12">

                        <!-- Course list START -->
                        <div class="row g-4">
                            <!-- Card list START -->
                            @foreach ($groups as $group)
                                <div class="col-2" id="{{ $group->id }}">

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
                                </div>
                            @endforeach
                            <div class="col-md-12 row" id="gallery">

                                @php
                                    $avPhCounter = \App\Models\AvailablePhotoCounter::where('user_id', Auth::user()->id)
                                        ->where('is_active', 1)
                                        ->where('package_id', 1)
                                        ->where('date_to', '>', \Carbon\Carbon::now())
                                        ->count();

                                @endphp

                                @foreach ($groupImages as $image)
                                    @php
                                        $img = App\Models\Image::where('imageable_type', get_class($image))
                                            ->where('imageable_id', $image->id)
                                            ->where('type', 'original')
                                            ->first();
                                        if ($img != null) {
                                            $filePath = public_path('/groups/' . $thisGroup->name . '/' . $img->image);
                                        } else {
                                            $filePath = '';
                                        }
                                    @endphp
                                    @if ($filePath != '')
                                        @if (file_exists($filePath))
                                            <div class="card col-3 watermarked mb-3"
                                                data-src="{{ asset('/groups/' . $thisGroup->name . '/' . $img->image) }}">
                                                <img class="card-img-top"
                                                    src="{{ asset('/groups/' . $thisGroup->name . '/' . $img->image) }}">
                                                <img class="marca-de-agua" src="{{ asset('images/logo/logo-nia.png') }}">

                                                <div class="card-body">
                                                    <div class="row">

                                                        <div class="col-12 d-grid">
                                                            @php
                                                                $idPaiments = App\Models\Payment::where(
                                                                    'user_id',
                                                                    Auth::user()->id,
                                                                )->pluck('id');

                                                                $isSold = App\Models\PurchaseImage::whereIn(
                                                                    'payment_id',
                                                                    $idPaiments,
                                                                )
                                                                    ->where('group_image_id', $image->id)
                                                                    ->count();
                                                            @endphp
                                                            <div class="row">
                                                                @if ($isSold == 0)
                                                                    <div class="col-6 d-grid gap-2">
                                                                        <button class="btn btn-primary"
                                                                            onclick="addItem({{ $image->id }})"><i
                                                                                class="fa fa-shopping-cart"
                                                                                aria-hidden="true"></i>
                                                                        </button>
                                                                    </div>
                                                                @endif
                                                                @if (Auth::user()->can_download == 1 || $avPhCounter > 0)
                                                                    <div class="col-6 d-grid gap-2">
                                                                        <a href="{{ route('my_image.downloadImage', $img->id) }}"
                                                                            class="btn btn-primary btn-block download"><i
                                                                                class="fa fa-download"
                                                                                aria-hidden="true"></i></a>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                @endforeach



                                <!-- Card list END -->
                            </div>
                        </div>
                        {{-- <div class="row g-4">
                            <!-- Card list START -->
                                @foreach ($packages as $package)
                                    <div class="col-2" id="{{ $package->id }}" >

                                        <div class="row ">

                                            <div class="col-12 d-flex justify-content-center">
                                                <a href="{{ route('image_front.package', $package->id) }}"><i
                                                        class="fa fa-folder fa-5x" aria-hidden="true"></i></a>
                                            </div>
                                            <div class="col-12 d-flex justify-content-center">
                                                <a href="{{ route('image_front.package', $package->id) }}">
                                                    <h5>{{ $package->name }}</h5>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <!-- Card list END -->
                        </div> --}}
                        <!-- Course list END -->

                        <!-- Pagination START -->
                        {{-- <div class="col-12">
                        {!! $courses->links('pagination::bootstrap-4-home') !!}
                    </div> --}}
                        <!-- Pagination END -->
                    </div>
                @endif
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
    <script src="{{ asset('js/lightgallery.min.js') }}"></script>


    <script>
        /* var noPrint = true;
                                                                                                                                                                                var noCopy = true;
                                                                                                                                                                                var noScreenshot = true;
                                                                                                                                                                                var autoBlur = true; */

        /* $('#gallery').lightGallery(); */

        lightGallery(document.getElementById('gallery'), {
            thumbnail: true,
            download: false
        });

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

        $('.download').click(function() {
            event.stopPropagation();

        })


        function addItem(id) {
            event.stopPropagation();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: window.location.origin + "/shoppingcart/store",
                type: 'POST',
                data: {
                    id: id,
                    title: 'imagen'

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

    <script type="text/javascript" src="https://pdfanticopy.com/noprint.js"></script>
@endsection
