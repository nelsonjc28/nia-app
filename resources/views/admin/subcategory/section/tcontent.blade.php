<div class="tab-pane fade show active" id="nav-html-tab-1">
    <!-- Table START -->
    <div class="table-responsive border-0">
        <table id="subcategoryTable" class="table table-dark-gray align-middle p-4 mb-0 table-hover">
            <!-- Table head -->
            <thead>
                <tr>
                    <th scope="col" class="border-0 rounded-start">Nombre</th>
                    <th scope="col" class="border-0">Categoria</th>
                    <th scope="col" class="border-0">Icono</th>
                    <th scope="col" class="border-0">Estatus</th>
                    <th scope="col" class="border-0 rounded-end">Acciones</th>
                </tr>
            </thead>

            <!-- Table body START -->
            <tbody>
                @foreach ($subcategories as $subcategory)
                    <tr id="subcategory_{{ $subcategory->id }}">
                        <!-- Table data -->
                        <td>
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h6 class="mb-0"><a href="#"
                                        class=" nameSubcategory">{{ $subcategory->name }}</a></h6>
                            </div>
                        </td>

                        <td>
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h6 class="mb-0"><a href="#"
                                        class=" categorySubcategory">{{ $subcategory->category->name }}</a></h6>
                            </div>
                        </td>

                        <!-- Table data -->
                        <td><i class="iconSubcategory fa fas {{ $subcategory->icon }}"></i></td>

                        <!-- Table data -->
                        <td class="stateSubcategory">{{ $subcategory->state->name }}</td>

                        <!-- Table data -->
                        <td>
                            <a class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Posiciones" href="{{ route('category.courses', [$subcategory->id]) }}">
                                <i class="fas fa-list"></i>
                            </a>
                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editSubcategory({{ $subcategory->id }})">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteSubcategory({{ $subcategory->id }})">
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
