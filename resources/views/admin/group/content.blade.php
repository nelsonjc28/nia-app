@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Grupos</title>
    <link href="{{ asset('css/dropzone.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <style>
        .dz-progress {
            display: none !important;
        }

        .group-content-wrapper {
            position: relative;
            min-height: 220px;
        }

        .group-content-loading {
            position: absolute;
            inset: 0;
            z-index: 20;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 0.75rem;
            background: rgba(255, 255, 255, 0.9);
        }

        .group-content-loading.is-visible {
            display: flex;
        }

        .group-content-loading .spinner-border {
            width: 3rem;
            height: 3rem;
            color: #0cbc87;
            border-width: 0.25em;
        }

        .group-content-loading-text {
            color: #0cbc87;
            font-weight: 500;
        }
    </style>
    <!-- Title -->
    <div class="row">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('group') }}">Grupos</a></li>
                @foreach ($parents as $parent)
                    <li class="breadcrumb-item"><a href="{{ route('group.content', $parent->id) }}">{{ $parent->name }}</a>
                    </li>
                @endforeach
                <li class="breadcrumb-item active" aria-current="page">{{ $group->name }}</li>
            </ol>
        </nav>
        <div class="col-12 row">
            <div class="col-md-9">
                <h1 class="h3 mb-2 mb-sm-0">Grupos</h1>
            </div>
            <div class="col-md-3 d-flex justify-content-end">
                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#createImage">Subir
                    imagen</button>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#createGroup">Crear</button>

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
            <!-- Tabs content START -->
            <div class="group-content-wrapper" id="groupContentWrapper">
                <div class="group-content-loading" id="groupContentLoading" aria-live="polite" aria-busy="true">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <span class="group-content-loading-text">Cargando...</span>
                </div>
                <div class="row" id="content">


                </div>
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

    <div class="modal fade" id="createImage" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Subir imagen</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form class="dropzone" id="createImageForm">
                        <input type="hidden" name="group_id" id="groupp_id" value="{{ $group->id }}">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="saveImage">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editImage" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editImageForm">
                <input type="hidden" name="group_id" id="edit_groupp_id" value="{{ $group->id }}">
                <input type="hidden" name="groupImage_id" id="groupImage_id">

                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar imagen</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="mb-3">
                                <label for="formFileSm" class="form-label">Archivo guardado</label>
                                <input name="oldWithWatermark" id="oldWithWatermark" class="form-control" required>
                            </div>

                            <div class="mb-3">

                                <label for="formFileSm" class="form-label">Imagen de muestra</label>
                                <input name="withWatermark" id="edit_withWatermark" class="form-control form-control-sm"
                                    required type="file">
                            </div>

                            <div class="mb-3">
                                <label for="formFileSm" class="form-label">Archivo guardado</label>
                                <input name="oldOriginal" id="oldOriginal" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="formFileSm" class="form-label">Original</label>
                                <input name="original" id="edit_original" class="form-control form-control-sm" required
                                    type="file">
                            </div>

                            <div class="mb-3">
                                <label for="formFileSm" class="form-label">Precio</label>
                                <input type="number" step="any" min="1" name="price" id="edit_price"
                                    class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="createGroup" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createGroupForm">
                <input type="hidden" name="parent_group_id" id="parent_group_id" value="{{ $group->id }}">

                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Grupo</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nombre *</label>
                                <input type="text" name="name" class="form-control" placeholder="Nombre"
                                    id="name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Clave </label>
                                <input type="text" name="password" class="form-control" placeholder="*********"
                                    id="password">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editGroup" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editGroupForm">
                <input type="hidden" name="parent_group_id" id="parent_group_id" value="{{ $group->id }}">
                <input type="hidden" name="id" id="group_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar grupo</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- nombre -->
                            <div class="col-md-6 mb-3">
                                <label for="edit_name" class="form-label">Nombre *</label>
                                <input type="text" name="name" class="form-control" placeholder="Nombre"
                                    id="edit_name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_password" class="form-label">Clave </label>
                                <input type="text" name="password" class="form-control" placeholder="*********"
                                    id="edit_password">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Card END -->
@endsection

@section('script')
    <script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>


    <script>
        Dropzone.autoDiscover = false;
        /* $("#createImageForm").dropzone( */

        function runWaitMe(effect) {
            $('#createImage').waitMe({
                effect: effect,
                text: 'Por favor espere...',
                bg: 'rgba(255, 255, 255, 0.7)',
                color: '#000'
            });
        }

        var myDropzone = new Dropzone("#createImageForm", {
            addRemoveLinks: true,
            url: "/fake/location",
            autoProcessQueue: false,
            paramName: "file",
            maxFilesize: 5, // Tamaño máximo en MB
            acceptedFiles: ".jpeg,.jpg,.png,.gif", // Tipos de archivo permitidos
            dictDefaultMessage: "Arrastra archivos aquí o haz clic para seleccionar",
            dictFallbackMessage: "Tu navegador no soporta la carga de archivos por arrastrar y soltar.",
            dictInvalidFileType: "Tipo de archivo no válido.",
            dictFileTooBig: "El archivo es demasiado grande ( MB). Tamaño máximo permitido:  MB.",
            dictResponseError: "Se produjo un error al subir el archivo.",
            dictCancelUpload: "Cancelar subida",
            dictCancelUploadConfirmation: "¿Seguro que quieres cancelar esta subida?",
            dictRemoveFile: "Eliminar archivo",
            dictMaxFilesExceeded: "Has alcanzado el límite máximo de archivos que puedes cargar.",
        });

        /*  console.log(dropzone); */

        function showOptions(id) {
            if ($('.group-btn-' + id).is(":visible")) {
                $('.group-btn-' + id).hide();
                $('.group-btn-' + id).removeClass('d-flex justify-content-center');

            } else {
                $('.group-btn-' + id).show();
                $('.group-btn-' + id).addClass('d-flex justify-content-center');

            }
        }
        function showContentLoading() {
            $('#groupContentLoading').addClass('is-visible');
        }

        function hideContentLoading() {
            $('#groupContentLoading').removeClass('is-visible');
        }

        $(document).ready(function() {



            function getContent() {
                let query = $('#parent_group_id').val();
                showContentLoading();

                $.get({
                    url: window.location.origin + "/group/data/" + query,
                    success: function(data) {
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

                        $.each(data[1], function(i, item) {
                            $('#content').append(
                                `<div class="card col-3" >
                                    <div class="row d-flex justify-content-end">
                        <div class="col-2"><i class="fa fa-plus" aria-hidden="true" onclick="showOptions(${item.id})"></i></div>
                    </div>
                    <div class="group-btn-${item.id}" style="display:none">
                            
                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteGroupImage(${item.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
  <img class="card-img-top" src="${(item.image && item.image.url) ? item.image.url : ''}" alt="">
  <div class="card-body">
   
    
  </div>
</div>
                            `
                            )
                        });

                        /* window.location.origin +
                            '/profile/' + item[2][1].image */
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
                    },
                    complete: function() {
                        hideContentLoading();
                    }
                })
            }

            getContent();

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

            deleteGroup = function(id) {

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
                        let url = window.location.origin + "/group/destroy/" + id;
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url,
                            type: 'delete',
                            data: {
                                'id': id
                            },
                            success: function(data) {

                                $('#content #' + data.id)
                                    .remove();

                                Swal.fire(
                                    'Borrado!',
                                    'El registro a sido eliminado exitosamente.',
                                    'success'
                                )

                                toastr.success(
                                    'El registro a sido eliminado exitosamente.',
                                    'Exito!')
                            }
                        })
                    }
                })

            }

            //crud de imagenes
            $('#createImage').on('shown.bs.modal', function() {
                $('#createImage #withWatermark').val('');
                $('#createImage #original').val('');
                $('#createImage #price').val('');
            });

            $('#saveImage').click(function() {
                $('#createImage #createImageForm').submit();
            })

            $('#createImage #createImageForm').on('submit', function(e) {
                e.preventDefault();
                runWaitMe('stretch');
                let form = $(this)[0];
                var data = new FormData(form);
                var files = myDropzone.getFilesWithStatus(Dropzone.QUEUED);
                $.each(files, function(index, file) {
                    data.append('file[]',
                        file); // 'file[]' es el nombre del campo que espera el servidor
                });


                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/img/group/store",
                    type: 'POST',
                    data: data,
                    enctype: 'multipart/form-data',
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        $('#createImage').modal('hide');

                        /* $('#createImage').waitMe("hide"); */
                        myDropzone.removeAllFiles();
                        getContent();
                        toastr.success(
                            'El registro se a completado exitosamente.',
                            'Exito!');
                    },
                    error: function(errors) {

                        $('#createImage').waitMe("hide");

                        $.each(errors.responseJSON.errors, function(i, item) {
                            toastr.error(
                                item[0],
                                'Error!')
                        });
                    }
                })

            });


            $('#editGroupImage').on('hide.bs.modal', function() {
                $('#editGroupImage #edit_groupp_id').val('');
                $('#editGroupImage #oldWithWatermark').val('');
                $('#editGroupImage #withWatermark').val('');
                $('#editGroupImage #oldOriginal').val('');
                $('#editGroupImage #original').val('');
                $('#editGroupImage #price').val('');
            });

            editGroupImage = function(id) {
                $.get({
                    url: window.location.origin + "/img/group/show/" + id,
                    success: function(data) {
                        let modal = $('#editImage').modal('show');
                        modal.find('#groupImage_id').val(data[0].id);
                        modal.find('#edit_groupp_id').val(data[0].group_id);
                        if (data[1][0].type == 'withWatermark') {
                            modal.find('#oldWithWatermark').val(data[1][0].image);
                            modal.find('#oldOriginal').val(data[1][1].image);
                        } else {
                            modal.find('#oldWithWatermark').val(data[1][1].image);
                            modal.find('#oldOriginal').val(data[1][0].image);
                        }
                        modal.find('#edit_price').val(data[0].price);



                    }
                })

            };


            $('#editImage #editImageForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this)[0];
                var data = new FormData(form);

                let id = $('#editImage #groupImage_id').val();
                $('#editGroup').modal('hide');

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: window.location.origin + "/img/group/update/" + id,
                    type: 'POST',
                    data: data,
                    enctype: 'multipart/form-data',
                    processData: false,
                    contentType: false,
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

            deleteGroupImage = function(id) {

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

                        let url = window.location.origin + "/img/group/destroy/" + id;
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url,
                            type: 'delete',
                            data: {
                                'id': id
                            },
                            success: function(data) {
                                getContent();
                                /* 1705448041.png
                                1705448041.png */
                                Swal.fire(
                                    'Borrado!',
                                    'El registro a sido eliminado exitosamente.',
                                    'success'
                                )

                                toastr.success(
                                    'El registro a sido eliminado exitosamente.',
                                    'Exito!')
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
                })

            }

        })
    </script>
@endsection
