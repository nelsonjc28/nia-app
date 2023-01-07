@extends('layouts.student.app_student')
@section('content')
    <input type="hidden" value="{{ $enlist->id }}" id="enlist_id">
    <div id="app"></div>
@endsection

@section('script')
    <script src="{{ mix('/js/app.js') }}"></script>
@endsection
