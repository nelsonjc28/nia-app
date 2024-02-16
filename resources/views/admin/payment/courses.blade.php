@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Categorias</title>
@endsection
@section('content')
    <!-- Title -->
    <div class="row">
        @if(session('message'))
            <div id="alertMessage" class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
        <div class="col-12 row">
            <div class="col-md-10">
                <h1 class="h3 mb-2 mb-sm-0">Posiciones de cursos</h1>
            </div>
        </div>
    </div>

    <!-- Card START -->
    <div class="card bg-transparent" style="align-items: center">
        <ul id="sortable">
        @foreach ($courses as $key => $course)
            <li id="{{ $course->id}}" name="course[]"
                class="ui-state-default"><span class="ui-icon ui-icon-arrowthick-2-n-s"></span>{{ $course->title }}</li>
        @endforeach
        </ul>        
        <form method="POST" action="{{ route('save.position', [$id]) }}" style="padding-top:25px">
            @csrf
            <input id="order" type="text" hidden name="order">
            <button class="btn btn-primary" type="submit">Save</button>  
        </form>
    </div>
@endsection
@section('script')
  <script>
    $(document).ready(function() {
    // Obtener el elemento de la alerta
        var alertMessage = $('#alertMessage');
        
        // Verificar si la alerta está presente
        if (alertMessage.length > 0) {
            // Agregar la clase para mostrar la alerta
            alertMessage.addClass('show');

            // Ocultar la alerta después de 5 segundos
            setTimeout(function() {
                alertMessage.removeClass('show');
            }, 5000);
        }
    });
    $(function() {
        $("#sortable").sortable({
            axis: 'y',
            update: function(event, ui) {
            var data = $(this).sortable('toArray', { attribute: 'id' });
            var json = JSON.stringify(data);
            $("#order").val(json);
            console.log(json);
            }
        });
    });

  </script>
@endsection

