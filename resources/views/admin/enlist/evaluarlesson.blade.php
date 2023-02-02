@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Cursos - Crear</title>
@endsection
@section('content')
    <section>
        <form method="POST" action="{{ route('save.evaluar', [$activity->id]) }}" enctype="multipart/form-data" id="evaluacionForm">
            @csrf
            <div class="row">
                <div class="col-6">
                    <div class="card bg-transparent border rounded-3 mb-5">
                        <div class="card-body">
                            <div class="bs-stepper-content">
                                <div class="content">
                                    <h4>Información del Cliente </h4>
                                    <hr> 
                                    <div class="row g-4">
                                        <div class="col-12">
                                            <label class="form-label">Nombre</label>
                                            <input class="form-control" name="cliente_name" id="cliente_name" type="text" value="{{ $user->name }}" disabled>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Apellido</label>
                                            <input class="form-control" name="cliente_apellido" id="cliente_apellido" type="text" value="{{ $user->last_name }}" disabled>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Email</label>
                                            <input class="form-control" name="cliente_email" id="cliente_email" type="text" value="{{ $user->email }}" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card bg-transparent border rounded-3 mb-5">
                        <div class="card-body">
                            <div class="bs-stepper-content">
                                <div class="content">
                                    <h4>Información de la Actividad </h4>
                                    <hr> 
                                    <div class="row g-4">
                                        <div class="col-12">
                                            <label class="form-label">Capitulos del Curso</label>
                                            <input class="form-control" name="capitulos_curso" id="capitulos_curso" type="text" value="{{ $chapter->name }}" disabled>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Título</label>
                                            <input class="form-control" name="titulo_curso" id="titulo_curso" type="text" value="{{ $activity->title }}" disabled>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Descripción</label>
                                            <textarea class="form-control" name="descripcion_curso" id="descripcion_curso" type="text" disabled>{{ $activity->description }}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Status:</label>
                                            <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="status" id="status">
                                                @foreach ($statusLesson as $status)
                                                    <option value="{{ $status->id }}" {{ $status->id == $enlist_lessons->statusLesson->id ? 'selected' : ''}}>{{ $status->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <input class="form-control" name="user_id" id="user_id" type="text" value="{{ $user->id }}" hidden>
                                        </div>
                                        <div class="col-12">
                                            <input class="form-control" name="enlist_lesson_id" id="enlist_lesson_id" type="text" value="{{ $enlist_lessons->id }}" hidden>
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
            </div>
            <div class="row">
                @if ($activity->activity_type_id == '1')    
                    <div class="col-12">
                        <label class="form-label"><h5>Ensayo de la Actividad</h5></label>
                        <!-- Editor toolbar -->
                        <div class="bg-light border border-bottom-0 rounded-top py-3" id="quilltoolbar">
                            <span class="ql-formats">
                                <select class="ql-size"></select>
                            </span>
                            <span class="ql-formats">
                                <button class="ql-bold"></button>
                                <button class="ql-italic"></button>
                                <button class="ql-underline"></button>
                                <button class="ql-strike"></button>
                            </span>
                            <span class="ql-formats">
                                <select class="ql-color"></select>
                                <select class="ql-background"></select>
                            </span>
                            <span class="ql-formats">
                                <button class="ql-code-block"></button>
                            </span>
                            <span class="ql-formats">
                                <button class="ql-list" value="ordered"></button>
                                <button class="ql-list" value="bullet"></button>
                                <button class="ql-indent" value="-1"></button>
                                <button class="ql-indent" value="+1"></button>
                            </span>
                            <span class="ql-formats">
                                <button class="ql-link"></button>
                                <button class="ql-image"></button>
                            </span>
                            <span class="ql-formats">
                                <button class="ql-clean"></button>
                            </span>
                        </div>
                        <!-- Main toolbar -->
                        <div class="bg-body border rounded-bottom h-400px overflow-hidden"
                            id="quilleditor">
                            @foreach ($answer as $key => $item)
                            <p><h4>Respuesta:</h4></p>
                            {!! json_decode($item->response) !!}
                                @if (array_key_exists($key, $comments))
                                   <p><h4>Observacion:</h4></p>
                                    {{ $comments[$key]['mensaje'] }}
                                @endif
                                <p><br></p>
                            @endforeach
                        </div>
                        
                        <!-- Step 1 button -->
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary next-btn mb-0">Actualizar</button>
                        </div>
                    </div>
                @endif
                @if ($answer == 'file')    
                    <div class="col-12">
                        <label class="form-label"><h5>Descargar Archivos</h5></label>
                        <br>
                        <a href="{{ route('download.activityfile', [$enlist_lessons->id])  }}" class="btn btn-success-soft next-btn mb-0"><i class="fas fa-download"></i></a>
                        
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary next-btn mb-0">Actualizar</button>
                        </div>
                    </div>
                @endif
                @if ($answer == 'seleccion')
                <div class="col-12">
                    <label class="form-label"><h5>Selección Multiple</h5></label>
                    
                </div>
                @endif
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
