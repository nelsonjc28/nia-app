@extends('layouts.admin.app')
@section('title')
    <title>Cursos Nia - Encuesta final</title>
@endsection
@section('content')

    {{-- @include('admin.message') --}}

    <div class="col-12">
        <br>
        <br>
        <div class="container">
            <div class="row d-flex justify-content-center">
                <section class="quiz-activity-main-block quiz-main-block-two ">
                    <div class="container">
                        @if (Auth::check())
                            <div class="">
                                <div id=" question_block" class="question-block">
                                <form action="{{ route('finalSurvey.store', $enlist->id) }}" method="post">

                                    @csrf
                                    <div class="question" id="question-div">

                                        <label class="form-control-label h4">Encuesta final de curso</label>
                                        <div class="content-description-class">
                                        </div>
                                        <br>

                                        <div class="col-md-12 d-flex justify-content-center">

                                            <div class="row">
                                                {{-- @foreach ($que->questions as $key => $question) --}}

                                                <div class="col-md-12 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">¿Qué fue lo que más te gusto del
                                                                curso?
                                                            </p>
                                                        </div>
                                                        <div class="col-12 col-md-12 ">
                                                            <textarea class="form-control" required name="q1" cols="3"
                                                                rows="3">{{ $finalSurvey->q1 }}</textarea>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="col-md-12 "
                                                    style=" margin-bottom: 10px;
                                                                                                                                                                                                                                                        height: 1px;
                                                                                                                                                                                                                                                        border-top: 1px solid   gray">
                                                </div>

                                                <div class="col-md-12 mt-2 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">Califica el curso por su valor y
                                                                utilidad.
                                                            </p>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q2">Mejor de lo esperado</label>
                                                            <input type="radio" class="form-check-input" name="q2" id=""
                                                                value="4" required
                                                                {{ $finalSurvey->q2 == 4 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q2">Muy bueno</label>
                                                            <input type="radio" class="form-check-input" name="q2" id=""
                                                                value="3" required
                                                                {{ $finalSurvey->q2 == 3 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q2"> Bueno</label>
                                                            <input type="radio" class="form-check-input" name="q2" id=""
                                                                value="2" required
                                                                {{ $finalSurvey->q2 == 2 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q2">No me gustó</label>
                                                            <input type="radio" class="form-check-input" name="q2" id=""
                                                                value="1" required
                                                                {{ $finalSurvey->q2 == 1 ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 "
                                                    style=" margin-bottom: 10px;
                                                                                                                                                                                                                                                    height: 1px;
                                                                                                                                                                                                                                                    border-top: 1px solid   gray">
                                                </div>

                                                <div class="col-md-12 mt-2 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">¿Sientes que puedes aplicar el curso a
                                                                tu puesto y a tu vida? Explica tu respuesta</p>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q3">Si mucho</label>
                                                            <input type="radio" class="form-check-input" name="q3" id=""
                                                                value="4" required
                                                                {{ $finalSurvey->q3 == 4 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q3"> Algunas cosas</label>
                                                            <input type="radio" class="form-check-input" name="q3" id=""
                                                                value="3" required
                                                                {{ $finalSurvey->q3 == 3 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q3"> Muy pocas cosas</label>
                                                            <input type="radio" class="form-check-input" name="q3" id=""
                                                                value="2" required
                                                                {{ $finalSurvey->q3 == 2 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q3"> No</label>
                                                            <input type="radio" class="form-check-input" name="q3" id=""
                                                                value="1" required
                                                                {{ $finalSurvey->q3 == 1 ? 'checked' : '' }}>
                                                        </div>
                                                        <textarea class="form-control" required name="q3_explanation"
                                                            cols="3"
                                                            rows="3">{{ $finalSurvey->q3_explanation }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 "
                                                    style=" margin-bottom: 10px;
                                                                                                                                                                                                                                                    height: 1px;
                                                                                                                                                                                                                                                    border-top: 1px solid   gray">
                                                </div>
                                                <div class="col-md-12 mt-2 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">¿Se te hizo práctico realizar el curso
                                                                en
                                                                línea? Explica tu respuesta</p>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q4">Si</label>
                                                            <input type="radio" class="form-check-input" name="q4" id=""
                                                                value="2" required
                                                                {{ $finalSurvey->q4 == 2 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q4"> No</label>
                                                            <input type="radio" class="form-check-input" name="q4" id=""
                                                                value="1" required
                                                                {{ $finalSurvey->q4 == 1 ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                    <textarea class="form-control" required name="q4_explanation" cols="3"
                                                        rows="3">{{ $finalSurvey->q4_explanation }}</textarea>
                                                </div>
                                                <div class="col-md-12 "
                                                    style=" margin-bottom: 10px;
                                                                                                                                                                                                                                                    height: 1px;
                                                                                                                                                                                                                                                    border-top: 1px solid   gray">
                                                </div>
                                                <div class="col-md-12 mt-2 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">Califica la longitud del curso.
                                                                Explica tu
                                                                respuesta</p>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q5">Mejor de lo esperado</label>
                                                            <input type="radio" class="form-check-input" name="q5" id=""
                                                                value="4" required
                                                                {{ $finalSurvey->q5 == 4 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q5">Muy bien</label>
                                                            <input type="radio" class="form-check-input" name="q5" id=""
                                                                value="3" required
                                                                {{ $finalSurvey->q5 == 3 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q5">Bien</label>
                                                            <input type="radio" class="form-check-input" name="q5" id=""
                                                                value="2" required
                                                                {{ $finalSurvey->q5 == 2 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q5">Muy largo</label>
                                                            <input type="radio" class="form-check-input" name="q5" id=""
                                                                value="1" required
                                                                {{ $finalSurvey->q5 == 1 ? 'checked' : '' }}>
                                                        </div>
                                                        <textarea class="form-control" required name="q5_explanation"
                                                            cols="3"
                                                            rows="3">{{ $finalSurvey->q5_explanation }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 "
                                                    style=" margin-bottom: 10px;
                                                                                                                                                                                                                                                    height: 1px;
                                                                                                                                                                                                                                                    border-top: 1px solid   gray">
                                                </div>
                                                <div class="col-md-12 mt-2 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">Califica las referencias y los datos
                                                                del
                                                                curso. Explica tu respuesta.</p>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q6">Mejor de lo esperado</label>
                                                            <input type="radio" class="form-check-input" name="q6" id=""
                                                                value="4" required
                                                                {{ $finalSurvey->q6 == 4 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q6">Muy bueno</label>
                                                            <input type="radio" class="form-check-input" name="q6" id=""
                                                                value="3" required
                                                                {{ $finalSurvey->q6 == 3 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q6">Bueno</label>
                                                            <input type="radio" class="form-check-input" name="q6" id=""
                                                                value="2" required
                                                                {{ $finalSurvey->q6 == 2 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q6">No me gustó</label>
                                                            <input type="radio" class="form-check-input" name="q6" id=""
                                                                value="1" required
                                                                {{ $finalSurvey->q6 == 1 ? 'checked' : '' }}>
                                                        </div>
                                                        <textarea class="form-control" required name="q6_explanation"
                                                            cols="3"
                                                            rows="3">{{ $finalSurvey->q6_explanation }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 "
                                                    style=" margin-bottom: 10px;
                                                                                                                                                                                                                                                    height: 1px;
                                                                                                                                                                                                                                                    border-top: 1px solid   gray">
                                                </div>
                                                <div class="col-md-12 mt-2 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">¿Los ensayos te hicieron reflexionar y
                                                                te
                                                                ayudaron a retener y aplicar el conocimiento? Explica tu
                                                                respuesta.</p>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q7">Si</label>
                                                            <input type="radio" class="form-check-input" name="q7" id=""
                                                                value="4" required
                                                                {{ $finalSurvey->q7 == 4 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q7"> En su mayoría</label>
                                                            <input type="radio" class="form-check-input" name="q7" id=""
                                                                value="3" required
                                                                {{ $finalSurvey->q7 == 3 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q7">Algunos</label>
                                                            <input type="radio" class="form-check-input" name="q7" id=""
                                                                value="2" required
                                                                {{ $finalSurvey->q7 == 2 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q7">No </label>
                                                            <input type="radio" class="form-check-input" name="q7" id=""
                                                                value="1" required
                                                                {{ $finalSurvey->q7 == 1 ? 'checked' : '' }}>
                                                        </div>
                                                        <textarea class="form-control" required name="q7_explanation"
                                                            cols="3"
                                                            rows="3">{{ $finalSurvey->q7_explanation }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 "
                                                    style=" margin-bottom: 10px;
                                                                                                                                                                                                                                                    height: 1px;
                                                                                                                                                                                                                                                    border-top: 1px solid   gray">
                                                </div>

                                                <div class="col-md-12 mt-2 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">¿Los demos te ayudaron a comprender
                                                                mejor
                                                                los conceptos y a aplicarlos a tu puesto? Explica tu
                                                                respuesta.
                                                            </p>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q8">Si</label>
                                                            <input type="radio" class="form-check-input" name="q8" id=""
                                                                value="4" required
                                                                {{ $finalSurvey->q8 == 4 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q8"> En su mayoría</label>
                                                            <input type="radio" class="form-check-input" name="q8" id=""
                                                                value="3" required
                                                                {{ $finalSurvey->q8 == 3 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q8">Algunos</label>
                                                            <input type="radio" class="form-check-input" name="q8" id=""
                                                                value="2" required
                                                                {{ $finalSurvey->q8 == 2 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q8">No </label>
                                                            <input type="radio" class="form-check-input" name="q8" id=""
                                                                value="1" required
                                                                {{ $finalSurvey->q8 == 1 ? 'checked' : '' }}>
                                                        </div>
                                                    </div>
                                                    <textarea class="form-control" required name="q8_explanation"
                                                            cols="3"
                                                            rows="3">{{ $finalSurvey->q8_explanation }}</textarea>
                                                </div>
                                                <div class="col-md-12 "
                                                    style=" margin-bottom: 10px;
                                                                                                                                                                                                                                                    height: 1px;
                                                                                                                                                                                                                                                    border-top: 1px solid   gray">
                                                </div>
                                                <div class="col-md-12 mt-2 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">¿Los ejercicios prácticos
                                                                presenciales
                                                                te ayudaron a aplicar los escenarios en tu puesto y en tu
                                                                vida?
                                                                Explica tu respuesta.
                                                            </p>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q9">Si</label>
                                                            <input type="radio" class="form-check-input" name="q9" id=""
                                                                value="4" required
                                                                {{ $finalSurvey->q9 == 4 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q9"> En su mayoría</label>
                                                            <input type="radio" class="form-check-input" name="q9" id=""
                                                                value="3" required
                                                                {{ $finalSurvey->q9 == 3 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q9">Algunos</label>
                                                            <input type="radio" class="form-check-input" name="q9" id=""
                                                                value="2" required
                                                                {{ $finalSurvey->q9 == 2 ? 'checked' : '' }}>
                                                        </div>
                                                        <div class="col-3 col-md-3 input-group">
                                                            <label for="q8">No </label>
                                                            <input type="radio" class="form-check-input" name="q9" id=""
                                                                value="1" required
                                                                {{ $finalSurvey->q9 == 1 ? 'checked' : '' }}>
                                                        </div>
                                                        <textarea class="form-control" required name="q9_explanation"
                                                            cols="3"
                                                            rows="3">{{ $finalSurvey->q9_explanation }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 "
                                                    style=" margin-bottom: 10px;
                                                                                                                                                                                                                                                    height: 1px;
                                                                                                                                                                                                                                                    border-top: 1px solid   gray">
                                                </div>
                                                <div class="col-md-12 mt-2 mb-4">
                                                    <div class="row ">
                                                        <div class="col-12 col-md-12 ">
                                                            <p class="h5">10. ¿Qué mejorarías del curso? Se
                                                                detallado. De esta forma nos ayudas a que el resto del
                                                                personal
                                                                se beneficie de los cambios realizados.
                                                            </p>
                                                        </div>
                                                        <div class="col-12 col-md-12 ">
                                                            <textarea class="form-control" name="q10" cols="3" rows="3"
                                                                required> {{ $finalSurvey->q10 }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="col-md-12 d-flex justify-content-center">
                                    <a href="{{ route('finalSurvey.index') }}" class="btn btn-md btn-primary">Volver</a>
                                </div>
                            </div>
                    </div>
                    @endif
            </div>
        </div>
        </section>
    </div>
    </div>


    </div>
    <div class="fixed-bottom row justify-content-end">
    </div>
    </div>
    </section>

    <!-- courses-content end -->

@endsection

@section('custom-script')
    <script type="text/javascript">
        $(document).ready(function() {
            let colapsable = $('.btn btn-link');
            let dataToggle = $('#nav-profile-tab');
            let acordeonShow = $('#nav-profile');
            let chatButtonOpen = $('#openChat');
            let chatButtonClose = $('#closeChat');
            let chat = $('#chat');
            let url = '{{ url('conversations') }}';


            function init() {
                colapsableFun();
                dataTogleFunc();
                openChat();
                closeChat()
            }

            function colapsableFun() {
                colapsable.on('show.bs.collapse', function() {
                    $('#accordion').collapse('show');
                });
            }

            function dataTogleFunc() {
                console.log('si lelgo aqui ');
                dataToggle.addClass("active show");

                acordeonShow.addClass("active show");
            }

            function openChat() {
                chatButtonOpen.click(function() {
                    chat.addClass("active collapse");
                });
            }

            function closeChat() {
                chatButtonClose.click(function() {
                    chat.removeClass("active collapse");
                    chat.addClass("collapsing");

                });
            }
            init();
        });
    </script>

@endsection
