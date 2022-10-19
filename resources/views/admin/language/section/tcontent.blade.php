<div class="tab-pane fade show active" id="nav-html-tab-1">
    <!-- Table START -->
    <div class="table-responsive border-0">
        <table id="languageTable" class="table table-dark-gray align-middle p-4 mb-0 table-hover">
            <!-- Table head -->
            <thead>
                <tr>
                    <th scope="col" class="border-0 rounded-start">Nombre</th>
                    <th scope="col" class="border-0">Estatus</th>
                    <th scope="col" class="border-0 rounded-end">Acciones</th>
                </tr>
            </thead>

            <!-- Table body START -->
            <tbody>
                @foreach ($languages as $language)
                    <tr id="language_{{ $language->id }}">
                        <!-- Table data -->
                        <td class=" nameLanguage">{{ $language->name }}
                        </td>

                        <!-- Table data -->
                        <td class="stateLanguage">{{ $language->state->name }}</td>

                        <!-- Table data -->
                        <td>
                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editLanguage({{ $language->id }})">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteLanguage({{ $language->id }})">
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
