@extends('layouts.layout_home')
@section('title')
    <title>Cursos Nia - home</title>
@endsection
@section('content')
    <section class="position-relative overflow-hidden pt-5 bg-img-banner">
        <!-- Content START -->
        <div class="container">
            <!-- Title -->
            <div class="row align-items-center g-5">
                <!-- Left content START -->
                <div class="col-lg-12 position-relative z-index-1 text-center text-lg-start mb-5 mb-sm-0">
                    <!-- Title -->
                    <h1 class="mb-0 display-6 text-white">Nia School
                    </h1>

                    <div class="d-sm-flex align-items-center justify-content-center justify-content-lg-start">
                        <form class="position-relative">
                            <input class="form-control pe-5" type="search" placeholder="Busca cursos"
                                aria-label="Cursos Nia School">
                            <button
                                class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                                type="submit">
                                <i class="fas fa-search fs-6 text-primary"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <!-- Left content END -->
            </div>
        </div>
        <!-- Content END -->
    </section>
    <section>
        <div class="container">
            <!-- Title -->
            <div class="row mb-4">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fs-1">Cursos</h2>
                    <p class="mb-0">Elija entre cientos de cursos</p>
                </div>
            </div>

            <!-- Tabs START -->
            <ul class="nav nav-pills nav-pills-bg-soft justify-content-sm-center mb-4 px-3" id="course-pills-tab"
                role="tablist">
                <!-- Tab item -->
                <li class="nav-item me-2 me-sm-5">
                    <button class="nav-link mb-2 mb-md-0 active" id="course-pills-tab-1" data-bs-toggle="pill"
                        data-bs-target="#course-pills-tabs-1" type="button" role="tab"
                        aria-controls="course-pills-tabs-1" aria-selected="false">Top</button>
                </li>
                <!-- Tab item -->
                @foreach ($categories as $category)
                    <li class="nav-item me-2 me-sm-5">
                        <a href="{{ route('categoryCourses', $category->id) }}"
                            class="nav-link mb-2 mb-md-0">{{ $category->name }}</a>
                    </li>
                @endforeach
                {{--  <!-- Tab item -->
                <li class="nav-item me-2 me-sm-5">
                    <button class="nav-link mb-2 mb-md-0" id="course-pills-tab-3" data-bs-toggle="pill"
                        data-bs-target="#course-pills-tabs-3" type="button" role="tab"
                        aria-controls="course-pills-tabs-3" aria-selected="false">Graphic Design</button>
                </li>
                <!-- Tab item -->
                <li class="nav-item me-2 me-sm-5">
                    <button class="nav-link mb-2 mb-md-0" id="course-pills-tab-4" data-bs-toggle="pill"
                        data-bs-target="#course-pills-tabs-4" type="button" role="tab"
                        aria-controls="course-pills-tabs-4" aria-selected="false">Marketing</button>
                </li>
                <!-- Tab item -->
                <li class="nav-item me-2 me-sm-5">
                    <button class="nav-link mb-2 mb-md-0" id="course-pills-tab-5" data-bs-toggle="pill"
                        data-bs-target="#course-pills-tabs-5" type="button" role="tab"
                        aria-controls="course-pills-tabs-5" aria-selected="false">Finance</button>
                </li> --}}
            </ul>
            <!-- Tabs END -->

            <!-- Tabs content START -->
            <div class="tab-content" id="course-pills-tabContent">
                <!-- Content START -->

                <div class="tab-pane fade show active" id="course-pills-tabs-1" role="tabpanel"
                    aria-labelledby="course-pills-tab-1">
                    <div class="row g-4">

                        <!-- Card item START -->
                        @foreach ($courses as $course)
                            <div class="col-sm-6 col-lg-4 col-xl-3">
                                <a href="{{ route('coursedetail', $course['id']) }}">
                                    <div class="card shadow h-100">
                                        <!-- Image -->
                                        <img src="{{ asset('courses/coverImg/' . $course['image']) }}" class="card-img-top"
                                            alt="course image" style="height: 160px">
                                        <!-- Card body -->
                                        <div class="card-body pb-0">
                                            <!-- Badge and favorite -->
                                            <div class="d-flex justify-content-between mb-2">
                                                <a href="#" class="badge bg-success bg-opacity-10 text-success">
                                                    {{ $course['category'] }}</a>
                                                <a href="#" class="h6 mb-0"><i class="far fa-heart"></i></a>
                                            </div>
                                            <!-- Title -->
                                            <h5 class="card-title fw-normal"><a href="#">{{ $course['title'] }}</a>
                                            </h5>
                                            <p class="mb-2 text-truncate-2">{{ $course['sub_short_detail'] }}</p>
                                            <!-- Rating star -->
                                        </div>
                                        <!-- Card footer -->
                                        <div class="card-footer pt-0 pb-3">
                                            <hr>
                                            <div class="d-flex justify-content-between align-items-center">
                                                @if ($course['listedUser'] == 0)
                                                    <form action="{{ route('enlist.store', $course['id']) }}"
                                                        method="POST">
                                                        @csrf
                                                        <div class="mt-3 d-grid gap-2">
                                                            <button type="submit"
                                                                class="btn btn-primary">Enlístarse</button>
                                                        </div>
                                                    </form>
                                                @else
                                                    <a href="{{ route('courseContent', $course['listedUser']) }}"
                                                        class="btn btn-primary">Ir al curso</a>
                                                @endif
                                                <span class="h6 fw-light mb-0">
                                                    <i class="fas fa-table text-orange me-2"></i>
                                                    {{ $course['totalLessons'] }} clases
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach

                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/card-1.jpg') }}" class="card-img-top" alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor :
                                            J. Kalach</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Nia School</a></h5>
                                    <p class="mb-2 text-truncate-2">Esta capacitación está formada por pasos que debes de
                                        estudiar y comprender plenamente para poder desempeñar tu puesto con éxito.
                                        Resultado final: poder comunicar efectivamente la meta, misión, val...</p>
                                    <!-- Rating star -->
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents.jpg') }}" class="card-img-top" alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="h6 fw-light mb-0"><i class="far fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres de familia</a></h5>
                                    <p class="mb-2 text-truncate-2">Aprenderás sobre los pilares de Nia School, las bases
                                        montessori y cómo aplicarlas en casa.</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>54
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents2.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres vocales</a></h5>
                                    <p class="mb-2 text-truncate-2">Far advanced settling say finished raillery.
                                        Offered chiefly farther</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                    </div> <!-- Row END -->
                </div>
                <!-- Content END -->

                <!-- Content START -->
                <div class="tab-pane fade" id="course-pills-tabs-2" role="tabpanel"
                    aria-labelledby="course-pills-tab-2">
                    <div class="row g-4">
                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/card-1.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor :
                                            J. Kalach</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Nia School</a></h5>
                                    <p class="mb-2 text-truncate-2">Esta capacitación está formada por pasos que debes de
                                        estudiar y comprender plenamente para poder desempeñar tu puesto con éxito.
                                        Resultado final: poder comunicar efectivamente la meta, misión, val...</p>
                                    <!-- Rating star -->
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="h6 fw-light mb-0"><i class="far fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres de familia</a></h5>
                                    <p class="mb-2 text-truncate-2">Aprenderás sobre los pilares de Nia School, las bases
                                        montessori y cómo aplicarlas en casa.</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>54
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents2.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres vocales</a></h5>
                                    <p class="mb-2 text-truncate-2">Far advanced settling say finished raillery.
                                        Offered chiefly farther</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/card-1.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor :
                                            J. Kalach</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Nia School</a></h5>
                                    <p class="mb-2 text-truncate-2">Esta capacitación está formada por pasos que debes de
                                        estudiar y comprender plenamente para poder desempeñar tu puesto con éxito.
                                        Resultado final: poder comunicar efectivamente la meta, misión, val...</p>
                                    <!-- Rating star -->
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="h6 fw-light mb-0"><i class="far fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres de familia</a></h5>
                                    <p class="mb-2 text-truncate-2">Aprenderás sobre los pilares de Nia School, las bases
                                        montessori y cómo aplicarlas en casa.</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>54
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents2.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres vocales</a></h5>
                                    <p class="mb-2 text-truncate-2">Far advanced settling say finished raillery.
                                        Offered chiefly farther</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                    </div>
                </div>
                <!-- Content END -->

                <!-- Content START -->
                <div class="tab-pane fade" id="course-pills-tabs-3" role="tabpanel"
                    aria-labelledby="course-pills-tab-3">
                    <div class="row g-4">
                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/card-1.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor :
                                            J. Kalach</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Nia School</a></h5>
                                    <p class="mb-2 text-truncate-2">Esta capacitación está formada por pasos que debes de
                                        estudiar y comprender plenamente para poder desempeñar tu puesto con éxito.
                                        Resultado final: poder comunicar efectivamente la meta, misión, val...</p>
                                    <!-- Rating star -->
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="h6 fw-light mb-0"><i class="far fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres de familia</a></h5>
                                    <p class="mb-2 text-truncate-2">Aprenderás sobre los pilares de Nia School, las bases
                                        montessori y cómo aplicarlas en casa.</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>54
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents2.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres vocales</a></h5>
                                    <p class="mb-2 text-truncate-2">Far advanced settling say finished raillery.
                                        Offered chiefly farther</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                    </div>
                </div>
                <!-- Content END -->

                <!-- Content START -->
                <div class="tab-pane fade" id="course-pills-tabs-4" role="tabpanel"
                    aria-labelledby="course-pills-tab-4">
                    <div class="row g-4">
                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/card-1.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor :
                                            J. Kalach</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Nia School</a></h5>
                                    <p class="mb-2 text-truncate-2">Esta capacitación está formada por pasos que debes de
                                        estudiar y comprender plenamente para poder desempeñar tu puesto con éxito.
                                        Resultado final: poder comunicar efectivamente la meta, misión, val...</p>
                                    <!-- Rating star -->
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="h6 fw-light mb-0"><i class="far fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres de familia</a></h5>
                                    <p class="mb-2 text-truncate-2">Aprenderás sobre los pilares de Nia School, las bases
                                        montessori y cómo aplicarlas en casa.</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>54
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                    </div>
                </div>
                <!-- Content END -->

                <!-- Content START -->
                <div class="tab-pane fade" id="course-pills-tabs-5" role="tabpanel"
                    aria-labelledby="course-pills-tab-5">
                    <div class="row g-4">
                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/card-1.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor :
                                            J. Kalach</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Nia School</a></h5>
                                    <p class="mb-2 text-truncate-2">Esta capacitación está formada por pasos que debes de
                                        estudiar y comprender plenamente para poder desempeñar tu puesto con éxito.
                                        Resultado final: poder comunicar efectivamente la meta, misión, val...</p>
                                    <!-- Rating star -->
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="h6 fw-light mb-0"><i class="far fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres de familia</a></h5>
                                    <p class="mb-2 text-truncate-2">Aprenderás sobre los pilares de Nia School, las bases
                                        montessori y cómo aplicarlas en casa.</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>54
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->

                        <!-- Card item START -->
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="card shadow h-100">
                                <!-- Image -->
                                <img src="{{ asset('images/cards/parents2.jpg') }}" class="card-img-top"
                                    alt="course image">
                                <div class="card-body pb-0">
                                    <!-- Badge and favorite -->
                                    <div class="d-flex justify-content-between mb-2">
                                        <a href="#" class="badge bg-success bg-opacity-10 text-success">Instructor:
                                            C. Villalba</a>
                                        <a href="#" class="text-danger"><i class="fas fa-heart"></i></a>
                                    </div>
                                    <!-- Title -->
                                    <h5 class="card-title fw-normal"><a href="#">Padres vocales</a></h5>
                                    <p class="mb-2 text-truncate-2">Far advanced settling say finished raillery.
                                        Offered chiefly farther</p>
                                </div>
                                <!-- Card footer -->
                                <div class="card-footer pt-0 pb-3">
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-primary">Enlístarse</button>
                                        <span class="h6 fw-light mb-0"><i class="fas fa-table text-orange me-2"></i>30
                                            clases</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card item END -->
                    </div>
                </div>
                <!-- Content END -->
            </div>
            <!-- Tabs content END -->
        </div>
    </section>
@endsection
