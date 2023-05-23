@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Posiciones de cursos</title>
@endsection
@section('content')
    <!-- Title -->
    <div class="row">
        <div class="col-12 row">
            <div class="col-md-10">
                <h1 class="h3 mb-2 mb-sm-0">Posiciones de cursos</h1>
            </div>
        </div>
    </div>

    <!-- Card START -->
    <div class="card bg-transparent">

        <!-- Card header START -->
        <div class="card-header bg-transparent border-bottom px-0">
            <!-- Search and select START -->
            <div class="row g-3 align-items-center justify-content-between">

                <!-- Search bar -->
                <div class="col-md-10">
                    <form class="rounded position-relative" id="searchForm">
                        <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search"
                            id="search">
                        <button id="btn-search"
                            class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                            type="button">
                            <i class="fas fa-search fs-6 "></i>
                        </button>
                    </form>
                </div>
                <div class="col-md-2">
                    <button id="btn-clear" class="btn btn-secondary" type="button">
                        Limpiar
                    </button>
                </div>

            </div>
            <!-- Search and select END -->
        </div>
        <!-- Card header END -->

        <!-- Card body START -->
        <div class="card-body px-0">
            <div class="row">
                <div class="col-md-3 row" id="home">
                    <div class='col-md-12' id='div_home'>
                        <h5>Home</h5>
                        <ul class="list-group list" style="min-height:120px; background:#DEDFE0">
                        </ul>
                        <div class="mt-2">
                            <button id="btn-submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-9 row" id="categories"></div>

            </div>

        </div>
        <!-- Card body END -->

    </div>



    <!-- Card END -->
@endsection

@section('script')
    <script>
        $(document).ready(function() {


            $('#btn-submit').on('click', function() {

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    url: window.location.origin + "/course/position/store",
                    type: 'post',
                    data: courses_front.sortable('serialize'),
                    success: function(data) {
                        $('#div_home .list').empty();
                        getData();
                        toastr.success(
                            'El listado se a actualizado exitosamente.',
                            'Exito!');
                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i,
                            item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })
            })


            function getData() {
                let search = $('#search').val() ? $('#search').val() : null;
                
                $.get({
                    url: window.location.origin + "/position/course/data/" + search,

                    success: function(data) {
                        $('div .card-body .row #categories').empty();
                        
                        $.each(data[0], function(i, collection) {

                            $('div .card-body .row #categories').append(`
                            <div class='col-md-4' id='${collection[0].id}'>
                                <h5>${collection[0].name}</h5>
                                </div>`);


                            $.each(collection[1], function(i, course) {
                                let title = '';
                                if (typeof course.title === 'object') {
                                    title = course.title.es;
                                } else {
                                    title = course.title;
                                }

                                $('div .card-body .row #categories #' + collection[0]
                                    .id).append(`
                                    <ul class="list-group list">
                            <li class="list-group-item" id="front_${course.id}"> ${title} </li> 
                            </ul>
                                    `);
                            })

                            $('.row #' + collection[0].id + ' .list').sortable({
                                connectWith: '.list',
                            })
                        })

                        $.each(data[1], function(i, course) {
                            let title = '';
                            if (typeof course.title === 'object') {
                                title = course.title.es;
                            } else {
                                title = course.title;
                            }

                            $('div .card-body .row #home #div_home .list').append(`
                            <li class="list-group-item" id="front_${course.course_id}"> ${title} </li> 
                                    `);
                        })





                        /* $('.courses').empty();
                        $('.courses_front').empty();
                        $.each(data.courses, function(i, item) {
                            $('.courses').append(
                                '<li class="list-group-item list-group-item-success" id="front_' +
                                item.id + '">' +
                                item.title + '</li>'
                            );
                        })

                        $.each(data.front, function(i, item) {
                            $('.courses_front').append(
                                '<li class="list-group-item list-group-item-success" id="front_' +
                                item.course_id + '">' +
                                item.title + '</li>'
                            );
                        })
                        courses.sortable("refresh");
                        courses_front.sortable("refresh"); */
                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i,
                            item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })
            }

            getData();

            $('#btn-search').on('click', function() {
                getData();
            });

            $('#btn-clear').click(function() {
                $('#search').val('');
                getData();
            });



            let courses_front = $('.list').sortable({
                connectWith: '.list',
            });

            /*  let courses = $('.courses').sortable({
                 connectWith: '.courses_front',
             }); */

        })
    </script>
@endsection
