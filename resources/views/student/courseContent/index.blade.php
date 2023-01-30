@extends('layouts.student.app_student')
@section('title')
    <title>{{ $enlist->course->title }}</title>
@endsection
@section('content')
    <input type="hidden" value="{{ $enlist->id }}" id="enlist_id">
    <div id="app"></div>
@endsection

@section('script')
    <script src="{{ mix('/js/app.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI="
        crossorigin="anonymous"></script>

    <script>
        $(document).ready(function() {

            $('.avatar-img').on('click', function(e) {
                if ($('.dropdown-menu').hasClass("show")) {
                    $('.dropdown-menu').removeClass("show");
                } else {
                    $('.dropdown-menu').addClass("show");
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
