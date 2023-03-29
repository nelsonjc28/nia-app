@extends('layouts.admin.app')
@section('title')
    <title>Notificaciones - Admin</title>
    <style>
        .unread td a,
        .unread td {
            font-weight: 600;
            color: inherit;
        }

        .read td a,
        .read td {
            font-weight: normal;
            color: inherit;
        }

        .unread td {
            background-color: #f9f8f8;
        }
    </style>
@endsection

@section('content')
    <section class="content">
        {{-- @include('admin.message') --}}
        <div class="row">
            <div class="col-xs-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Notificaciones</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="col-lg-11 animated fadeInRight">
                            <div class="mail-box-header row">

                                <div class="input-group col-md-9">
                                    <input type="text" class="form-control form-control-sm" id="inputSearch"
                                        name="search" placeholder="Buscar email">
                                    <div class="input-group-btn">
                                        <button type="submit" id="btnSearch" class="btn btn-info btn-md">
                                            Buscar
                                        </button>
                                    </div>
                                </div>
                                <h2 id="inbox">

                                </h2>
                                <div class="mail-tools tooltip-demo m-t-md">
                                    <div class="btn-group float-right">
                                        <button class="btn btn-white btn-sm"><i class="fa fa-arrow-left"></i></button>
                                        <button class="btn btn-white btn-sm"><i class="fa fa-arrow-right"></i></button>

                                    </div>
                                    <button class="btn btn-white btn-sm " data-toggle="tooltip" data-placement="left"
                                        title="Refrescar tabla" id="refresh"><i class="fa fa-refresh"></i>
                                        Refrescar</button>
                                    <button class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top"
                                        title="Seleccionar todas" id="mark_all"><i class="fa fa-asterisk"
                                            aria-hidden="true"></i>
                                    </button>

                                    <button class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top"
                                        title="Marcar como leida" id="marck_as_read"><i class="fa fa-eye"></i>
                                    </button>

                                    <button class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top"
                                        title="Borrar" id="delete"><i class="bi bi-trash"></i> </button>

                                </div>
                            </div>
                            <div class="mail-box">

                                <table class="table table-hover table-mail" id="mail-box">
                                    <tbody>
                                    </tbody>
                                </table>


                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <script>
        let arr = [];
        $(document).ready(function() {
            getNotifications();

            $('#refresh').click(function() {
                getNotifications();
            });

            $('#marck_as_read').on('click', function() {
                if (arr.length != 0) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: window.location.origin + "/notification/mark/ssrd",
                        type: 'POST',
                        data: {
                            'ids': arr
                        },
                        success: function(data) {
                            getNotifications();

                            arr = [];

                            toastr.success(
                                'El registro a sido actualizado exitosamente.',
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
                } else {
                    toastr.error(
                        'No existen elementos seleccionados',
                        'Error!')
                }
            });

            $('#btnSearch').on('click', function() {
                getNotifications();
            });


            $('#mail-box tbody').on('click', '.i-checks', function() {
                if ($(this).prop('checked')) {
                    arr.push($(this).val());
                } else {
                    let index = arr.indexOf($(this).val());
                    if (index != -1) {
                        arr.splice(index, 1)
                    }
                }
            });

            $('#mark_all').on('click', function() {
                arr = [];
                $('#mail-box tbody .i-checks').each(function(i, item) {
                    $(item).attr('checked', true);
                    arr.push($(item).val());
                });
            });

            $('#delete').on('click', function() {
                if (arr.length != 0) {
                    Swal.fire({
                        title: '¿Está seguro que desea eliminar?',
                        text: "¡No podra revertir esta accion!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        cancelButtonText: 'Cancelar',
                        confirmButtonText: '¡Si, borrar!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                url: window.location.origin + "/notification/delete/many",
                                type: 'delete',
                                data: {
                                    'ids': arr
                                },
                                success: function(data) {
                                    Swal.fire(
                                        '¡Borrado!',
                                        'El registro a sido eliminado exitosamente.',
                                        'success'
                                    )
                                    toastr.success(
                                        'El registro a sido eliminado exitosamente.',
                                        'Exito!')

                                    getNotifications();

                                    arr = [];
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
                    })
                } else {
                    toastr.error(
                        'No existen elementos seleccionados',
                        'Error!')
                }
            })

        });




        function getNotifications() {
            let email = $('#inputSearch').val();
            $('#mail-box tbody').empty();

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content')
                },
                url: window.location.origin + "/notification/data",
                type: 'get',
                data: {
                    'email': email
                },
                success: function(data) {

                    $('#inbox').html('Inbox (' + data[1] + ')');
                    $.each(data[0], function(i, item) {
                        $('#mail-box tbody').append(
                            '<tr class="' + item.class + '">' +
                            '<td class="check-mail">' +
                            '<input type="checkbox" name="notification_id[]" class="i-checks" value="' +
                            item.id + '"></td>' +
                            '<td class="mail-ontact" >' +
                            '<a href = "' + window.location.origin +
                            '/notification/mark/as/read/' + item.id +
                            '" >' + item.email + '</a></td>' +
                            '<td class="mail-subject" > <a href="' + window.location.origin +
                            '/notification/mark/as/read/' + item.id +
                            '" >' + item
                            .subject + '.</a></td >' +
                            '<td class="" ><i class="fa fa-paperclip" > </i></td>' +
                            '<td class="text-right mail-date" >' + item.time + '</td> </tr>'
                        );
                    })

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
    </script>
@endsection
