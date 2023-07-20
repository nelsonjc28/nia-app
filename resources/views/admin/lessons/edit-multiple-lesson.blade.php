@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Cursos - Crear</title>
@endsection
@section('content')
    <section>
        <form method="POST" action="{{ route('updatemultiple.lesson', $lesson->id) }}" enctype="multipart/form-data"
            id="editMultipleLesson">
            @csrf
            <div class="header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Editar clase</h1>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label">Titulo *</label>
                    <input type="text" name="title" class="form-control" placeholder="Nombre" id="titleLesson"
                        value="{{ $lesson->title }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="state_id" class="form-label">Estatus *</label>
                    <select name="state_id" class="form-control" id="stateLesson_id">
                        <option>Seleccione</option>
                        @foreach ($states as $state)
                            <option {{ $state->id == $lesson->state_id ? 'selected' : '' }} value="{{ $state->id }}">
                                {{ $state->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="state_id" class="form-label">Tipo *</label>
                    <select name="lesson_type_id" class="form-control" id="lesson_type_id">
                        <option value="{{ $lesson->lesson_type_id }}">
                            @foreach ($lessonTypes as $lessonType)
                                @if ($lesson->lesson_type_id == $lessonType->id)
                                    {{ $lessonType->name }}
                                @endif
                            @endforeach
                        </option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="state_id" class="form-label">Instrucciones *</label>
                    <textarea class="form-control" name="instructions" id="instructionLesson" cols="10" rows="3" required>{{ $lesson->instructions }}</textarea>
                </div>
                @if ($lesson->lesson_type_id == '1')
                    <div id="videoDiv">
                        <div class="col-12 uploadVideo  mb-3">
                            <input type="radio" name="checkVideo" id="checkVideo" value="video"
                                {{ $lesson->video->type == 'video' ? 'checked' : 'disabled' }}>
                            <label class="form-label">Video</label>

                            <input type="radio" name="checkVideo" id="checkUrl" value="url"
                                {{ $lesson->video->type == 'url' ? 'checked' : 'disabled' }}>
                            <label class="form-label">Url</label>
                            <div id="videoName">
                                <label class="form-label">Video Name</label>
                                <input class="form-control" type="text" name="video_name" id="video_name"
                                    value="{{ $lesson->video->url }}" disabled>
                            </div>
                            <br>
                            <div id="videoUpdate">
                                <label class="form-label">Actualizar Video</label>
                            </div>
                            <input type="radio" name="updateVideo" id="updateVideoFile" value="video">
                            <label class="form-label">Video</label>
                            <input type="radio" name="updateVideo" id="updateVideoUrl" value="url">
                            <label class="form-label">Url</label>
                            <div id="inputVideo">
                                <label class="form-label">Video</label>
                                <span>
                                    <input class="form-control" type="file" name="video" id="video" />
                                </span>
                            </div>
                            <div id="inputVideoUrl">
                                <label class="form-label">Video url</label>
                                <input class="form-control" type="text" name="video_url" id="video_url" />
                            </div>
                        </div>

                    </div>
                @endif
                @if ($lesson->lesson_type_id == '2')
                    <div id="imageDiv">
                        <div class="col-12 uploadImage  mb-3">
                            <input type="radio" name="checkImage" id="checkImage" value="image"
                                {{ $lesson->image->type == 'image' ? 'checked' : 'disabled' }}>
                            <label class="form-label">Imagen</label>

                            <input type="radio" name="checkImage" id="checkImageUrl" value="url"
                                {{ $lesson->image->type == 'url' ? 'checked' : 'disabled' }}>
                            <label class="form-label">Url</label>
                            <div id="imageName">
                                <label class="form-label">Image Name</label>
                                <input class="form-control" type="text" name="image_name" id="image_name"
                                    value="{{ $lesson->image->image }}" disabled>
                            </div>
                            <br>
                            <div id="imageUpdate">
                                <label class="form-label">Actualizar Image</label>
                            </div>
                            <input type="radio" name="updateImage" id="updateImageFile" value="image">
                            <label class="form-label">Image</label>
                            <input type="radio" name="updateImage" id="updateImageUrl" value="url">
                            <label class="form-label">Url</label>
                            <div id="inputImage">
                                <label class="form-label">Imagen</label>
                                <span>
                                    <input class="form-control" type="file" name="image" id="image" />
                                </span>
                            </div>
                            <div id="inputImageUrl">
                                <label class="form-label">Imagen url</label>
                                <input class="form-control" type="text" name="image_url" id="image_url" />
                            </div>
                        </div>

                    </div>
                @endif
                @if ($lesson->lesson_type_id == '3')
                    <div id="zipDiv">
                        <div class="col-12 uploadZip  mb-3">
                            <input type="radio" name="checkZip" id="checkZip" value="Zip"
                                {{ $lesson->compressed->type == 'Zip' ? 'checked' : 'disabled' }}>
                            <label class="form-label">Zip</label>

                            <input type="radio" name="checkZip" id="checkZipUrl" value="url"
                                {{ $lesson->compressed->type == 'url' ? 'checked' : 'disabled' }}>
                            <label class="form-label">Url</label>
                            <div id="zipName">
                                <label class="form-label">Zip Name</label>
                                <input class="form-control" type="text" name="zip_name" id="zip_name"
                                    value="{{ $lesson->compressed->url }}" disabled>
                            </div>
                            <br>
                            <div id="zipUpdate">
                                <label class="form-label">Actualizar Zip</label>
                            </div>
                            <input type="radio" name="updateZip" id="updateZipFile" value="Zip">
                            <label class="form-label">Zip</label>
                            <input type="radio" name="updateZip" id="updateZipUrl" value="url">
                            <label class="form-label">Url</label>
                            <div id="inputZip">
                                <label class="form-label">Zip</label>
                                <span>
                                    <input class="form-control" type="file" name="zip" id="zip" />
                                </span>
                            </div>
                            <div id="inputZipUrl">
                                <label class="form-label">Zip url</label>
                                <input class="form-control" type="text" name="zip_url" id="zip_url" />
                            </div>
                        </div>
                    </div>
                @endif
                @if ($lesson->lesson_type_id == '4')
                    <div id="pdfDiv">
                        <div class="col-12 uploadPdf  mb-3">
                            <input type="radio" name="checkPdf" id="checkPdf" value="Pdf"
                                {{ $lesson->pdf->type == 'pdf' ? 'checked' : 'disabled' }}>
                            <label class="form-label">Pdf sin restriccion</label>
                            <input type="radio" name="checkPdf" id="checkPdfUrl" value="url"
                                {{ $lesson->pdf->type == 'url' ? 'checked' : 'disabled' }}>
                            <label class="form-label">Pdf restringido</label>
                            <div id="pdfName">
                                <label class="form-label">Pdf Name</label>
                                <input class="form-control" type="text" name="pdf_name" id="pdf_name"
                                    value="{{ $lesson->pdf->url }}" disabled>
                            </div>
                            <br>
                            <div id="pdfUpdate">
                                <label class="form-label">Actualizar PDF</label>
                            </div>
                            {{-- 
                            <label class="form-label">Pdf sin restriccion</label>
                            <label class="form-label">Pdf restringido</label> --}}
                            @if ($lesson->pdf->type == 'pdf')
                                <div id="inputPdf">
                                    <input type="hidden" name="updatePdf" id="updatePdfFile" value="pdf">
                                    <label class="form-label">Pdf sin restriccion</label>
                                    <span>
                                        <input class="form-control" type="file" name="pdf" id="pdf">
                                    </span>
                                </div>
                            @else
                                <div id="inputPdfUrl">
                                    <input type="hidden" name="updatePdf" id="updatePdfUrl" value="url">
                                    <label class="form-label">Pdf restringido</label>
                                    <input class="form-control" type="file" name="pdf" id="pdf_url">
                                </div>
                            @endif
                        </div>

                    </div>
                @endif
                @if ($lesson->lesson_type_id == '5')
                    <div id="activityDiv">
                        {{-- <div class="col-12 mb-3">
                        <label class="form-label">Actividad</label>
                        <select name="activity_type_id" class="form-control" id="activity_type_id">

                        </select>
                    </div> --}}
                        <div class="col-12 mb-3">
                            <label class="form-label">Titulo de la actividad</label>
                            <input name="activity_name" class="form-control" id="activity_name"
                                value="{{ $lesson->activity->title }}">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Descripcion de la actividad</label>
                            <input name="activity_description" class="form-control" id="activity_description"
                                value="{{ $lesson->activity->description }}">
                        </div>

                        {{-- <div class="selectMultipleDiv row">
                        <div class="col-6 mb-3">
                            <div class="form-group mb-2">
                                <label class="form-label">Pregunta</label>
                                <textarea class="form-control" name="question" id="question" cols="10" rows="5" required></textarea>
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label">Respuesta</label>
                                <select name="response_type_id" class="form-control" id="response_type_id">
                                    <option>Seleccione</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="form-group mb-2">
                                <label class="form-label">Opcion A</label>
                                <input name="option_a" class="form-control" id="option_a">
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label">Opcion B</label>
                                <input name="option_b" class="form-control" id="option_b">
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label">Opcion C</label>
                                <input name="option_c" class="form-control" id="option_c">
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label">Opcion D</label>
                                <input name="option_d" class="form-control" id="option_d">
                            </div>
                        </div>
                    </div> --}}

                    </div>
                @endif
                @if ($lesson->lesson_type_id == '6')
                    <div id="readDiv">
                        <div class="col-12 mb-3">
                            <label class="form-label">Lectura</label>
                            <textarea name="content" class="form-control" id="read_content" cols="12" rows="3">
                            {{ $lesson->read->content }}
                        </textarea>
                        </div>
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary next-btn mb-0">Actualizar</button>
            </div>
        </form>
    </section>
@endsection

@section('script')
    <script>
        $('#inputVideo').hide();
        $('#inputVideoUrl').hide();
        $('#updateVideoFile').click(function() {
            $('#inputVideo').show();
            $('#inputVideoUrl').hide();
        });
        $('#updateVideoUrl').click(function() {
            $('#inputVideo').hide();
            $('#inputVideoUrl').show();
        });

        $('#inputImage').hide();
        $('#inputImageUrl').hide();
        $('#updateImageFile').click(function() {
            $('#inputImage').show();
            $('#inputImageUrl').hide();
        });
        $('#updateImageUrl').click(function() {
            $('#inputImage').hide();
            $('#inputImageUrl').show();
        });

        $('#inputZip').hide();
        $('#inputZipUrl').hide();
        $('#updateZipFile').click(function() {
            $('#inputZip').show();
            $('#inputZipUrl').hide();
        });
        $('#updateZipUrl').click(function() {
            $('#inputZip').hide();
            $('#inputZipUrl').show();
        });

        $('#updatePdfFile').click(function() {
            $('#inputPdf').show();
            $('#inputPdfUrl').hide();
        });
        $('#updatePdfUrl').click(function() {
            $('#inputPdf').hide();
            $('#inputPdfUrl').show();
        });
    </script>
@endsection
