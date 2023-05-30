@extends('layouts.student.app_student')
@section('title')
    <title>{{ $course->title }}</title>
@endsection
@section('content')
     <input type="hidden" value="{{ $course->id }}" id="course_id">
    {{--<input type="hidden" value="{{ $enlist_lesson_id }}" id="enlist_lesson_id"> --}}
    <div id="app"></div>
@endsection

@section('script')
    <script src="{{ mix('/js/studentView/app.js') }}"></script>


    <script>
        $(document).ready(function() {

            $('.collapse').collapse()


            $('#dropAvatar').on('click', function(e) {
                if ($('#profileMenu').hasClass("show")) {
                    $('#profileMenu').removeClass("show");
                } else {
                    $('#profileMenu').addClass("show");
                }
            })

            $('#notification').on('click', function(e) {
                if ($('#notificationList').hasClass("show")) {
                    $('#notificationList').removeClass("show");
                } else {
                    $('#notificationList').addClass("show");
                }
            })
        })
    </script>
@endsection
