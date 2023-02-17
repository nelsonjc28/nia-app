@extends('layouts.student.app_student')
@section('title')
    <title>{{ $enlistResource->course->title }}</title>
@endsection
@section('content')
    <input type="hidden" value="{{ $enlistResource->id }}" id="enlist_id">
    <input type="hidden" value="{{ $enlist_lesson_id }}" id="enlist_lesson_id">
    <div id="app"></div>
@endsection

@section('script')
    <script src="{{ mix('/js/resource/app.js') }}"></script>


    <script>
        $(document).ready(function() {

            $('.avatar-img').on('click', function(e) {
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
