@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Paquetes</title>
@endsection
@section('content')
    <!-- Title -->
    <div class="row">
        <div class="col-12 row">
            <div class="col-md-10">
                <h1 class="h3 mb-2 mb-sm-0">Paquetes</h1>
            </div>
            <div class="col-md-2 d-flex justify-content-end">
                <a type="button" class="btn btn-primary" href="{{ route('package.create') }}">Crear</a>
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
                {{-- <div class="col-md-8">
                    <form class="rounded position-relative" id="searchForm">
                        <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search"
                            id="search">
                        <button
                            class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset"
                            type="submit">
                            <i class="fas fa-search fs-6 "></i>
                        </button>
                    </form>
                </div> --}}
            </div>
            <!-- Search and select END -->
        </div>
        <!-- Card header END -->

        <!-- Card body START -->
        <div class="card-body px-0">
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
            <!-- Tabs content START -->
            <div class="row" id="content">
                @foreach ($packages as $package)
                    <div class="col-2" id="{{ $package->id }}">
                        <div class="row d-flex justify-content-end">
                            <div class="col-2"><i class="fa fa-plus" aria-hidden="true"
                                    onclick="showOptions({{ $package->id }})"></i></div>
                        </div>

                        <div class="row ">
                            <div class="group-btn-{{ $package->id }}" style="display:none">
                                <form method="post" action="{{ route('package.delete', $package->id) }}"
                                    class="form-horizontal form-label-left">
                                    @csrf
                                    {{ method_field('DELETE') }}
                                    <button type="button" class="btn btn-danger-soft btn-round mb-0 btn-delete"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Borrar"><i
                                            class="bi bi-trash"></i></button>
                                </form>

                            </div>
                            <div class="col-12 d-flex justify-content-center">
                                <a href="{{ route('package.edit', $package->id) }}"><i class="fa fa-folder fa-5x"
                                        aria-hidden="true"></i></a>
                            </div>
                            <div class="col-12 d-flex justify-content-center">
                                <a href="{{ route('package.edit', $package->id) }}">
                                    <h5>{{ $package->name }}</h5>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach



            </div>
            {{-- <div class="tab-content" id="content">


            </div> --}}
            <!-- Tabs content END -->
        </div>
        <!-- Card body END -->

        <!-- Card footer START -->
        <div class="card-footer bg-transparent p-0" id="pagination">

        </div>
        <!-- Card footer END -->
    </div>



    <!-- Card END -->
@endsection

@section('script')
    <script>
        function showOptions(id) {
            if ($('.group-btn-' + id).is(":visible")) {
                $('.group-btn-' + id).hide();
                $('.group-btn-' + id).removeClass('d-flex justify-content-center');

            } else {
                $('.group-btn-' + id).show();
                $('.group-btn-' + id).addClass('d-flex justify-content-center');

            }
        }
        $(document).ready(function() {



            function getContent() {
                let query = null;
                $.get({
                    url: window.location.origin + "/group/data/" + query,
                    success: function(data) {
                        console.log(data)
                        $('#content').empty();
                        $('#pagination').empty();
                        $.each(data[0], function(i, item) {
                            $('#content').append(
                                `
                            <div class="col-3" id="${item.id}">
                    <div class="row d-flex justify-content-end">
                        <div class="col-2"><i class="fa fa-plus" aria-hidden="true" onclick="showOptions(${item.id})"></i></div>
                    </div>
                    <div class="row ">
                        <div class="group-btn-${item.id}" style="display:none">
                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editGroup(${item.id})">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteGroup(${item.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                        <div class="col-12 d-flex justify-content-center">
                            <a href="${window.location.origin}/group/content/${item.id}"><i class="fa fa-folder fa-5x" aria-hidden="true"></i></a>
                        </div>
                        <div class="col-12 d-flex justify-content-center">
                            <a href="${window.location.origin}/group/content/${item.id}"><h5>${item.name}</h5></a>
                        </div>
                    </div>
                </div>
                            `
                            )
                        });

                        /*  $('#pagination').append(data[1]) */

                        $('#content #categoryTable').DataTable({
                            ordering: true,
                            responsive: true,
                            language: {
                                emptyTable: "No hay datos disponibles en la tabla"
                            }

                        });

                    },
                    error: function(errors) {

                        $.each(errors.responseJSON.errors, function(i, item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })
            }

            /* getContent(); */

            $('#searchForm').on('submit', function(e) {
                e.preventDefault()
                getContent();
            });

            $('#createGroup').on('shown.bs.modal', function() {
                $('#createGroup #name').val('');
                $('#createGroup #password').val('');
            });

            $('#createGroup #createGroupForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();

                $('#createGroup').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/group/store",
                    type: 'POST',
                    data: data,
                    success: function(data) {

                        getContent();


                        toastr.success(
                            'El registro se a completado exitosamente.',
                            'Exito!');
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

            /* editando instructores */

            $('#editGroup').on('hide.bs.modal', function() {
                $('#editGroup #group_id').val('');
                $('#editGroup #edit_name').val('');
                $('#editGroup #edit_icon').val('');
                $('#editGroup #edit_state_id').val('').trigger("change");
            });

            editGroup = function(id) {
                $.get({
                    url: window.location.origin + "/group/show/" + id,
                    success: function(data) {
                        let modal = $('#editGroup').modal('show');

                        modal.find('#group_id').val(data.id);
                        modal.find('#edit_name').val(data.name);
                        modal.find('#edit_password').val(data.password);

                    }
                })

            };


            $('#editGroup #editGroupForm').on('submit', function(e) {
                e.preventDefault();
                let data = $(this).serialize();
                let id = $('#editGroup #group_id').val();
                $('#editGroup').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/group/update/" + id,
                    type: 'POST',
                    data: data,
                    success: function(data) {
                        getContent();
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

            $('.btn-delete').on('click', function() {
                btn = $(this);
                Swal.fire({
                    title: 'Esta seguro que desea eliminar?',
                    text: "No podra revertir esta accion!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    cancelButtonText: 'Cancelar',
                    confirmButtonText: 'Si, borrar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        btn.closest('form').submit();
                    }
                })

            })



        })
    </script>
@endsection
