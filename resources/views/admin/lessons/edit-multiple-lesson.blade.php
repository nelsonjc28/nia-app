@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Cursos - Crear</title>
@endsection
@section('content')
    <section>
        <form method="POST" action="" enctype="multipart/form-data" id="evaluacionForm">
            @csrf
            <div class="row">
                <div class="card bg-transparent border rounded-3 mb-5">
                    <div class="card-body">
                        <div class="bs-stepper-content">
                            <div class="content">
                                <h4>Información de la Actividad </h4>
                                <hr> 
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label class="form-label">Capitulos del Curso</label>
                                        <input class="form-control" name="capitulos_curso" id="capitulos_curso" type="text" value="" disabled>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Título</label>
                                        <input class="form-control" name="titulo_curso" id="titulo_curso" type="text" value="" disabled>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Descripción</label>
                                        <textarea class="form-control" name="descripcion_curso" id="descripcion_curso" type="text" disabled></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Status:</label>
                                        <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="status" id="status">
                                            {{-- @foreach ($statusLesson as $status)
                                                <option value="{{ $status->id }}" {{ $status->id == $enlist_lessons->statusLesson->id ? 'selected' : ''}}>{{ $status->name }}</option>
                                            @endforeach --}}
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <input class="form-control" name="user_id" id="user_id" type="text" value="" hidden>
                                    </div>
                                    <div class="col-12">
                                        <input class="form-control" name="enlist_lesson_id" id="enlist_lesson_id" type="text" value="" hidden>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Observación:</label>
                                        <textarea class="form-control" name="observacion" id="observacion" type="text"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary next-btn mb-0">Actualizar</button>
            </div>
        </form>
    </section>
@endsection

@section('script')
    <script>
       let quill = new Quill('#quilleditor', {
            modules: {
                toolbar: '#quilltoolbar'
            },
            theme: 'snow'
        });
        let subcategory_id = document.querySelector('#subcategory_id');
        let choices = new Choices(subcategory_id);
    </script>
@endsection
