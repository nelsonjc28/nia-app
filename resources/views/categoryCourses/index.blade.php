@extends('layouts.layout_home')
@section('title')
    <title>Cursos en {{ $category->name }}</title>
@endsection
@section('content')
    <section class="bg-dark align-items-center d-flex"
        style="background:url(assets/images/pattern/04.png) no-repeat center center; background-size:cover;">
        <!-- Main banner background image -->
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Title -->
                    <h1 class="text-white">{{ $category->name }}</h1>
                    <!-- Breadcrumb -->
                    <div class="d-flex">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Cursos</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Exito!</strong> {{ session()->get('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ session()->get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <!-- Title and select END -->
        @if ($subcategory->password && $password == null)
            <form action="{{ route('categoryCourses.unlock', $subcategory->id) }}" method="post">
                <input type="hidden" name="subcategory_id" value="{{ $subcategory->id }}">
                @csrf
                <h3 class="fs-3">Esta subcategoria es privada, por favor ingresar clave para poder visualizar su
                    contenido </h3>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                </div>

                <button type="submit" class="btn btn-primary">Enviar</button>
            </form>
        @else
            <div class="row">
                <!-- Main content START -->

                <div class="col-xl-9 col-xxl-8">

                    <!-- Course list START -->
                    <div class="row g-4">
                        <!-- Card list START -->

                        @foreach ($courses as $course)
                            <div class="col-12">
                                <div class="card shadow overflow-hidden p-2">
                                    <a href="{{ route('coursedetail', $course->id) }}">
                                        <div class="row g-0">
                                            <div class="col-md-5 overflow-hidden">
                                                @php
                                             $img =  App\Models\Image::where('imageable_id', $course->id)->where('imageable_type', get_class($course))->orderBy('id','DESC')->first();

                                            @endphp
                                            <img src="{{ $img? asset('courses/coverImg/' . $img->image): Avatar::create($course->title)->setDimension(320, 250)->toBase64() }}"
                                                    class="img-card-courses" alt="Card image">
                                                
                                                <!-- Ribbon -->
                                                <div class="card-img-overlay">
                                                    <div class="ribbon"><span>Free</span></div>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="card-body">
                                                    <!-- Badge and rating -->
                                                    <div class="d-flex justify-content-end mb-2">

                                                        <!-- Rating and wishlist -->
                                                        <div>
                                                            @if (Auth::check())
                                                                @php
                                                                    $whis = App\Models\Wishlist::where('course_id', $course->id)
                                                                        ->where('user_id', Auth::user()->id)
                                                                        ->count();
                                                                @endphp
                                                                {{--  <span class="h6 fw-light me-3"><i
                                                                class="fas fa-star text-warning me-1"></i>4.5</span> --}}
                                                                <form action="{{ route('wishlist.store') }}" method="post">
                                                                    <input name="course_id" type="hidden"
                                                                        value="{{ $course->id }}">
                                                                    @csrf
                                                                    <button type="submit"
                                                                        style="padding: 0; border: none; background: none;"><i
                                                                            class="{{ $whis != 0 ? 'text-danger' : 'text-black-50' }}  fas fa-heart"></i></button>
                                                                </form>
                                                            @else
                                                                <button type="button"
                                                                    style="padding: 0; border: none; background: none;"><i
                                                                        class="text-black-50' fas fa-heart"></i></button>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <!-- Title -->
                                                    <h5 class="card-title"><a
                                                            href="{{ route('coursedetail', $course->id) }}">{{ $course->title }}</a>
                                                    </h5>
                                                    <p class="text-truncate-2 d-none d-lg-block">
                                                        {{ $course->sub_short_detail }}
                                                    </p>

                                                    <!-- Info -->
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item h6 fw-light mb-1 mb-sm-0"><i
                                                                class="fas fa-table text-orange me-2"></i>{{ $course->total_Lessons }}
                                                            clases</li>
                                                        <li class="list-inline-item h6 fw-light"><i
                                                                class="fas fa-signal text-success me-2"></i>Intermediate
                                                        </li>
                                                    </ul>

                                                    <!-- Price and avatar -->
                                                    <div class="d-sm-flex justify-content-sm-between align-items-center">
                                                        <!-- Avatar -->
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar">
                                                                <img class="avatar-img rounded-circle"
                                                                    src="{{ $course->user->image ? asset('profile/' . Auth::user()->image->image) : asset('images/user.jpg') }}"
                                                                    alt="avatar">
                                                            </div>
                                                            <p class="mb-0 ms-2"><a href="#"
                                                                    class="h6 fw-light">{{ $course->user->fullname }}</a>
                                                            </p>
                                                        </div>
                                                        <!-- Price -->
                                                        <div class="mt-3 mt-sm-0">
                                                            <a href="{{ route('coursedetail', $course->id) }}"
                                                                class="btn btn-dark">Ver mas</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        <!-- Card list END -->
                    </div>
                    <!-- Course list END -->

                    <!-- Pagination START -->
                    <div class="col-12">
                        {!! $courses->links('pagination::bootstrap-4-home') !!}
                    </div>
                    <!-- Pagination END -->
                </div>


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
                        <div class="offcanvas-body p-3 p-xl-0">
                            <form>
                                <!-- Price START -->
                                <div class="card card-body shadow p-4 mb-4">
                                    <!-- Title -->
                                    <h4 class="mb-3">Subcategorias</h4>
                                    <ul class="list-inline mb-0">
                                        <!-- Price item -->
                                        @foreach ($category->subcategories as $sub)
                                            <li class="list-inline-item">
                                                <a href="{{ route('subcategoryCourses', $sub->id) }}"
                                                    class="btn btn-light btn-primary-soft-check" for="option1"><i
                                                        class="fa fas {{ $sub->icon }} fs-6 pr-2"></i>
                                                    {{ $sub->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <!-- Skill level START -->

                                <!-- Language END -->
                            </form><!-- Form End -->
                        </div>
                    </div>
                    <!-- Responsive offcanvas body END -->
                </div>
                <!-- Right sidebar END -->

            </div><!-- Row END -->
        @endif
    </div>

    </section>
@endsection
