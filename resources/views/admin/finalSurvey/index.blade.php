@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Encuesta final</title>
@endsection
@section('content')
    <!-- toast -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">




    <section class="content">
        {{--  @include('admin.message') --}}
        <div class="row">
            <div class="col-xs-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <div class="row">
                            <div class="col-md-8">
                                <h3 class="box-title"> Encuesta Final del curso</h3>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group row">
                                    <div class="col-md-8">

                                        <select class="form-control" name="course" id="course_id">
                                            <option value="">Todos</option>
                                            @foreach ($courses as $key => $item)
                                                <option value="{{ $key }}">{{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <button class="btn btn-sm btn-primary" id="search">Limpiar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-header">
                        <div class="row">
                            <div class="col-md-2">
                                <form id="generateExcel" action="{{ route('finalSurvey.generateExcel') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="course_id" id="id">
                                    <button class="btn btn-info btn-sm" id="export" onclick="disabledSpinner()">
                                        Exportar respuestas
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-2">
                                <form id="generateSelectMultipleExcel"
                                    action="{{ route('finalSurvey.generateMultipleChoiceExcel') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="course_id" id="id">
                                    <button class="btn btn-info btn-sm" id="export2" onclick="disabledSpinner()">
                                        Exportar opciones de selección múltiple
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">

                        <div class="table-responsive">
                            <table id="finalSurveyTable" class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                                <thead>
                                    <tr>
                                        <th>Usuario </th>
                                        <th>Nombre del curso</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                            </table>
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
            getFInalSurveys();

            $('#course_id').select2();
            $('#export').hide()
            $('#export2').hide()


            $('#course_id').on('change', function() {
                let id = $('#course_id').val();
                if (id != '') {
                    $('#export').show()
                    $('#export2').show()
                    $('#id').val(id);
                } else {
                    $('#export').hide()
                    $('#export2').hide()
                }
                getFInalSurveys();
            });

            $('#search').click(function() {
                $('#course_id').val('').trigger('change');

            });
        });

        function disabledSpinner() {
            setTimeout(function() {
                $('#preloading').hide()
            }, 3000);

        }


        function getFInalSurveys() {
            let id = $('#course_id').val() == '' ? 0 : $('#course_id').val();
            $('#finalSurveyTable tbody').empty();

            $.get({
                url: window.location.origin + "/finalSurvey/data/" + id,

                success: function(data) {
                    if (data.length == 0) {

                        toastr.info(
                            'El curso no posee encuestas realizadas',
                            'info!')
                        $('#export').hide()
                        $('#export2').hide()
                    }
                    $.each(data, function(i, item) {
                        $('#finalSurveyTable tbody').append(
                            '<tr>' +
                            '<td>' + item.name + ' ' + item.last_name + '</td>' +
                            '<td>' + item.title + '</td>' +
                            '<td><a class="btn btn-primary btn-sm" href="' + window.location
                            .origin + '/finalSurvey/show/' + item.enlist_id + '" >Ver</a>' +
                            '</td></tr>'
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
