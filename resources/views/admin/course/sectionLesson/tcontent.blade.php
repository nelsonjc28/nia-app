        <table id="chapterTable" class="table table-dark-gray align-middle p-4 mb-0 table-hover">
            <!-- Table head -->
            <thead>
                <tr>
                    <th scope="col" class="border-0 rounded-start">Posicion</th>
                    <th scope="col" class="border-0">Capitulo</th>
                    <th scope="col" class="border-0">Titulo</th>
                    <th scope="col" class="border-0">Estatus</th>
                    <th scope="col" class="border-0 rounded-end">Acciones</th>
                </tr>
            </thead>

            <!-- Table body START -->
            <tbody>
                @foreach ($lessons as $lesson)
                    <tr id="lesson_{{ $lesson->id }}">
                        <!-- Table data -->
                        <td>
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h6 class="mb-0"><a href="#" class=" positionLesson">{{ $lesson->position }}</a>
                                </h6>
                            </div>
                        </td>
                        <td>
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h6 class="mb-0"><a href="#"
                                        class=" nameChapter">{{ $lesson->chapter->name }}</a></h6>
                            </div>
                        </td>
                        <td>
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h6 class="mb-0"><a href="#" class=" nameLesson">{{ $lesson->title }}</a></h6>
                            </div>
                        </td>

                        <!-- Table data -->
                        <td class="stateLesson">{{ $lesson->state->name }}</td>

                        <!-- Table data -->
                        <td>
                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editLesson({{ $lesson->id }})">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            {{-- @if ($lesson->activity)
                                @if ($lesson->activity->activity_type_id == 2)
                                    <a class="btn btn-info-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Agregar opciones para seleccion multiple"
                                        href="{{route('select_multiple',$lesson->id)}}">
                                        <i class="bi bi-plus-square-fill"></i>
                                    </a>
                                @endif
                            @endif --}}

                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteLesson({{ $lesson->id }})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
                <!-- Table row -->
            </tbody>
            <!-- Table body END -->
        </table>
