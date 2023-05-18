<!-- Pagination START -->
<div class="d-sm-flex justify-content-sm-center align-items-sm-center">

    <!-- Content -->
    {{-- <p class="mb-0 text-center text-sm-start">Mostrando {{-- {{$instructors->currentPage}} -- de {{-- {{$instructors->lastPage}} -- paginas</p> --}}
    <!-- Pagination -->
    {{-- @php
dd($instructors->render())    
@endphp --}}
   {{--  {!! $lessons->links('pagination::bootstrap-4') !!} --}}

</div>
<div class="dflex justify-content-start">
    @if ($haveFinalClass == 0)
        <button class="btn btn-primary" onclick="createFinalClass()">Crear clase final</button>
    @endif
</div>
<!-- Pagination END -->
