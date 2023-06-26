@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Cursos - Crear</title>
@endsection
@section('content')
    <div class="d-flex justify-content-end mt-3">
        <a href="{{ url()->previous() }}" class="btn btn-primary next-btn mb-0"><i class="fas fa-arrow-left"></i></a>
    </div>
    <section style="padding-top: 1.5rem">
        <form method="POST" action="{{ route('save.evaluar', [$activity->id]) }}" enctype="multipart/form-data"
            id="evaluacionForm">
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
                                            <input class="form-control" name="cliente_name" id="cliente_name" type="text"
                                                value="{{ $user->name }}" disabled>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Apellido</label>
                                            <input class="form-control" name="cliente_apellido" id="cliente_apellido"
                                                type="text" value="{{ $user->last_name }}" disabled>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Email</label>
                                            <input class="form-control" name="cliente_email" id="cliente_email"
                                                type="text" value="{{ $user->email }}" disabled>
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
                                            <input class="form-control" name="capitulos_curso" id="capitulos_curso"
                                                type="text" value="{{ $chapter->name }}" disabled>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Título</label>
                                            <input class="form-control" name="titulo_curso" id="titulo_curso" type="text"
                                                value="{{ $activity->title }}" disabled>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Descripción</label>
                                            <textarea class="form-control" name="descripcion_curso" id="descripcion_curso" type="text" disabled>{{ $activity->description }}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Status:</label>
                                            <br>
                                            {{-- <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="status" id="status">
                                                @foreach ($statusLesson as $status)
                                                    <option value="{{ $status->id }}" {{ $status->id == $enlist_lessons->statusLesson->id ? 'selected' : ''}}>{{ $status->name }}</option>
                                                @endforeach
                                            </select> --}}
                                            <input type="radio" class="btn-check" name="status" id="success-outlined"
                                                autocomplete="off" value="1"
                                                {{ $enlist_lessons->statusLesson->id == '1' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-success"
                                                for="success-outlined">{{ $enlist_lessons->pdf != null ? 'Realizado' : 'Aprobado' }}</label>

                                            <input type="radio" class="btn-check" name="status" id="danger-outlined"
                                                autocomplete="off" value="4"
                                                {{ $enlist_lessons->statusLesson->id == '4' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-danger" for="danger-outlined">Rechazado</label>
                                        </div>
                                        <div class="col-12">
                                            <input class="form-control" name="user_id" id="user_id" type="text"
                                                value="{{ $user->id }}" hidden>
                                        </div>
                                        <div class="col-12">
                                            <input class="form-control" name="enlist_lesson_id" id="enlist_lesson_id"
                                                type="text" value="{{ $enlist_lessons->id }}" hidden>
                                        </div>
                                        <div class="col-12" style="margin-top: 0px;">
                                            <label class="form-label">Observación:</label>
                                            @php
                                                $content = '';
                                                if ($answer == 'seleccion' || $answer == 'file') {
                                                    if ($comment != null) {
                                                        $content = $comment['mensaje'];
                                                    }
                                                }
                                                
                                            @endphp
                                            <textarea class="form-control" name="observacion" id="observacion" type="text">{{ $content }}</textarea>
                                        </div>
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
            <div class="row">
                @if ($activity->activity_type_id == '1')
                    <div class="col-12">
                        <label class="form-label">
                            <h5>Ensayo de la Actividad</h5>
                        </label>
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
                        <div class="bg-body border rounded-bottom h-400px overflow-hidden" id="quilleditor">
                            @foreach ($answer as $key => $item)
                                <p>
                                <h4>Respuesta:</h4>
                                </p>
                                {!! json_decode($item->response) != null ? json_decode($item->response) : $item->response !!}
                                @if ($comments)
                                    <p>
                                    <h4>Observacion:</h4>
                                    </p>
                                    {{ $comments[$key]['mensaje'] }}
                                    <p><br></p>
                                @endif
                            @endforeach
                            @php
                                $countAnswers = count($answer);
                                $countComments = count($comments);
                            @endphp
                            @if ($countComments > $countAnswers)
                                @php
                                    $newcomments = array_slice($comments, $countAnswers);
                                @endphp
                                @foreach ($newcomments as $comment)
                                    <p>
                                    <h4>Observacion:</h4>
                                    </p>
                                    {{ $comment['mensaje'] }}
                                    <p><br></p>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endif
                @if ($answer == 'file')
                    <div class="col-12">
                        <label class="form-label">
                            <h5>Descargar Archivos</h5>
                        </label>
                        <br>
                        <a href="{{ route('download.activityfile', [$enlist_lessons->id]) }}"
                            class="btn btn-success-soft next-btn mb-0"><i class="fas fa-download"></i></a>
                    </div>
                @endif
                @if ($answer == 'seleccion')
                    <div class="col-12">
                        <label class="form-label">
                            <h5>Selección Multiple</h5>
                        </label>
                        <div class="table-responsive border-0">
                            <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Pregunta</th>
                                        <th scope="col">Correcto</th>
                                        <th scope="col">Respuesta Correcta</th>
                                        <th scope="col">Respuesta</th>
                                        <th scope="col">Ver</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($responses as $key => $response)
                                        @if ($responses != null)
                                            <tr>
                                                <td>{{ $response->id }}</td>
                                                <td>{{ $questions[$key]->question }}</td>
                                                @if ($correct_responses[$key] == $response->selected_option)
                                                    <td>1</td>
                                                @else
                                                    <td>0</td>
                                                @endif
                                                <td>{{ $correct_responses[$key] }}</td>
                                                <td>{{ $response->selected_option }}</td>
                                                <td>
                                                    <a type="button"
                                                        class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#exampleModal-{{ $key }}">
                                                        <i class="fas fa-eye"></i></a>
                                                    <div class="modal fade" id="exampleModal-{{ $key }}"
                                                        tabindex="-1" aria-labelledby="exampleModalLabel"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Ver
                                                                        Pregunta
                                                                    </h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label for="pregunta">Pregunta:</label>
                                                                            <br>
                                                                            <textarea class="form-control" name="pregunta" id="pregunta" cols="20" rows="5" disabled>{{ $questions[$key]->question }}</textarea>
                                                                            <br>
                                                                            <label for="correct_response">Respuesta
                                                                                Correcta:</label>
                                                                            <br>
                                                                            <input class="form-control" type="text"
                                                                                disabled
                                                                                value="{{ $correct_responses[$key] }}">
                                                                            <br>
                                                                            <label for="selected_option">Respuesta del
                                                                                Estudiante:</label>
                                                                            <br>
                                                                            <input class="form-control" type="text"
                                                                                disabled
                                                                                value="{{ $responses[$key]->selected_option }}">
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <label for="option_a">Opción A:</label>
                                                                            <br>
                                                                            <input class="form-control" type="text"
                                                                                disabled
                                                                                value="{{ $questions[$key]->option_a }}">
                                                                            <br>
                                                                            <label for="option_b">Opción B:</label>
                                                                            <br>
                                                                            <input class="form-control" type="text"
                                                                                disabled
                                                                                value="{{ $questions[$key]->option_b }}">
                                                                            <br>
                                                                            <label for="option_c">Opción C:</label>
                                                                            <br>
                                                                            <input class="form-control" type="text"
                                                                                disabled
                                                                                value="{{ $questions[$key]->option_c }}">
                                                                            <br>
                                                                            <label for="option_d">Opción D:</label>
                                                                            <br>
                                                                            <input class="form-control" type="text"
                                                                                disabled
                                                                                value="{{ $questions[$key]->option_d }}">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button"
                                                                        class="btn btn-primary next-btn mb-0"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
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
