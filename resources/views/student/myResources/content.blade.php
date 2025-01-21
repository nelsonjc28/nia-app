@extends('layouts.layout_home')
@section('title')
    <title>Mis recursos</title>
@endsection
@section('content')
    <section class="bg-dark align-items-center d-flex"
        style="background:url(assets/images/pattern/04.png) no-repeat center center; background-size:cover;">
        <!-- Main banner background image -->
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Title -->
                    <h1 class="text-white">Mis recursos</h1>
                    <!-- Breadcrumb -->
                    <div class="d-flex">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{ route('myResources') }}">Mis recursos</a></li>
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
                <!-- Main content START -->
                <div class="col-xl-12 col-xxl-12">

                    <!-- Course list START -->
                    <div class="row g-4">
                        <!-- Card list START -->
                        @if (count($courseList) != 0)
                            @foreach ($courseList as $course)
                                <div class="col-sm-6 col-lg-4 col-xl-3" onclick="goToCourse({{ $course->id }})">
                                    <form action="{{ route('enlistResource.store', $course->id) }}" method="post"
                                        id="course_{{ $course->id }}">
                                        @csrf

                                        <div class="card shadow h-100">
                                            <!-- Image -->
                                            @php
                                        $img =  App\Models\Image::where('imageable_id', $course->id)->where('imageable_type', get_class($course))->orderBy('id','DESC')->first();

                                       @endphp
                                       <img src="{{ $img? asset('courses/coverImg/' . $img->image): Avatar::create($course->title)->setDimension(320, 250)->toBase64() }}"
                                                class="img-card-courses" alt="course image">
                                            
                                            <!-- Card body -->
                                            <div class="card-body pb-0">
                                                <!-- Badge and favorite -->
                                                <div class="d-flex justify-content-between mb-2">
                                                    <a href="#" class="badge bg-success bg-opacity-10 text-success">
                                                        {{ $course->category->name }}</a>
                                                    <a href="#" class="h6 mb-0"><i class="far fa-heart"></i></a>
                                                </div>
                                                <!-- Title -->
                                                <h5 class="card-title fw-normal"><a href="#"
                                                        onclick="goToCourse({{ $course->id }})">{{ $course->title }}</a>
                                                </h5>
                                                <p class="mb-2 text-truncate-2">{{ $course->sub_short_detail }}</p>
                                                <!-- Rating star -->
                                            </div>
                                            <!-- Card footer -->
                                            {{-- <div class="card-footer pt-0 pb-3">
                                            <hr>
                                            {{-- <div class="d-flex justify-content-between align-items-center gap-2">
                                                
                                                    <a href="{{ route('courseContent', $course->id) }}"
                                                        class="btn btn-block btn-primary">Ir al curso</a>
                                                
                                                {{-- <span class="h6 fw-light mb-0">
                                                    <i class="fas fa-table text-orange me-2"></i>
                                                    {{ $course['totalLessons'] }} clases
                                                </span> --
                                            </div> --
                                        </div> --}}
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                        @else
                            <h3 class="fs-3">Usted no fue incluido en este recurso</h3>
                        @endif

                        {{-- @foreach ($courses as $course)
                            <div class="col-12">
                                <div class="card shadow overflow-hidden p-2">
                                    <div class="row g-0">
                                        <div class="col-md-5 overflow-hidden">
                                            <img src="{{ $course->image? asset('courses/coverImg/' . $course->image->image): Avatar::create($course->title)->setDimension(320, 250)->toBase64() }}"
                                                class="rounded-2" alt="Card image" style="height: 240px; width: 280px">
                                            <!-- Ribbon -->
                                            <div class="card-img-overlay">
                                                <div class="ribbon"><span>Free</span></div>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <!-- Badge and rating -->
                                                <div class="d-flex justify-content-between align-items-center mb-2">

                                                    <!-- Rating and wishlist -->
                                                    <div>
                                                        <span class="h6 fw-light me-3"><i
                                                                class="fas fa-star text-warning me-1"></i>4.5</span>
                                                        <a href="#" class="text-danger"><i
                                                                class="fas fa-heart"></i></a>
                                                    </div>
                                                </div>

                                                <!-- Title -->
                                                <h5 class="card-title"><a href="#">{{ $course->title }}</a>
                                                </h5>
                                                <p class="text-truncate-2 d-none d-lg-block">{{ $course->sub_short_detail }}
                                                </p>

                                                <!-- Info -->
                                                <ul class="list-inline">
                                                    <li class="list-inline-item h6 fw-light mb-1 mb-sm-0"><i
                                                            class="fas fa-table text-orange me-2"></i>{{ $course->total_Lessons }}
                                                        clases</li>
                                                    <li class="list-inline-item h6 fw-light"><i
                                                            class="fas fa-signal text-success me-2"></i>Intermediate</li>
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
                                                                class="h6 fw-light">{{ $course->user->fullname }}</a></p>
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
        let goToCourse = function(id) {
            $('#course_' + id).submit();
        }
    </script>
@endsection
