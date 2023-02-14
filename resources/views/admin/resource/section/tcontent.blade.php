<div class="tab-pane fade show active" id="nav-html-tab-1">
    <!-- Table START -->
    <div class="table-responsive border-0">
        <table id="resourceTable" class="table table-dark-gray align-middle p-4 mb-0 table-hover">
            <!-- Table head -->
            <thead>
                <tr>
                    <th scope="col" class="border-0 rounded-start">Nombre</th>
                    <th scope="col" class="border-0">Cursos</th>
                    <th scope="col" class="border-0">Estatus</th>
                    <th scope="col" class="border-0">Usuarios</th>
                    <th scope="col" class="border-0 rounded-end">Acciones</th>
                </tr>
            </thead>

            <!-- Table body START -->
            <tbody>
                @foreach ($resources as $resource)
                    <tr id="resource_{{ $resource->id }}">
                        <!-- Table data -->
                        <td>
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h6 class="mb-0"><a href="#" class=" nameResource">{{ $resource->name }}</a>
                                </h6>
                            </div>
                        </td>

                        <!-- Table data -->
                        <td class="courceResource"> {{ $resource->courses->implode('title', ', ') }}</td>

                        <!-- Table data -->
                        <td class="stateResource">{{ $resource->state->name }}</td>

                        <td class="resourceUser"> {{ $resource->users->implode('full_name', ', ') }}</td>

                        <!-- Table data -->
                        <td>
                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editResource({{ $resource->id }})">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <a class="btn btn-info-soft btn-round mb-0" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Ver QR" href="{{ route('resource.showQr', $resource->id) }}">
                                <i class="bi bi-qr-code"></i>
                            </a>
                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteResource({{ $resource->id }})">
                                <i class="bi bi-trash"></i>
                            </button>


                        </td>
                    </tr>
                @endforeach
                <!-- Table row -->
            </tbody>
            <!-- Table body END -->
        </table>
    </div>
    <!-- Table END -->
</div>
<!-- Tabs content item END -->
