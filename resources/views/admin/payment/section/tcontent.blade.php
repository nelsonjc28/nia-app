<div class="tab-pane fade show active" id="nav-html-tab-1">
    <!-- Table START -->
    <div class="table-responsive border-0">
        <table id="categoryTable" class="table table-dark-gray align-middle p-4 mb-0 table-hover">
            <!-- Table head -->
            <thead>
                <tr>
                    <th scope="col" class="border-0 rounded-start">#</th>
                    <th scope="col" class="border-0">Nombre</th>
                    {{-- <th scope="col" class="border-0">Id stripe</th> --}}
                    <th scope="col" class="border-0">Monto</th>
                    <th scope="col" class="border-0">Cant fotos</th>
                    <th scope="col" class="border-0">Fecha de pago</th>
                    {{-- <th scope="col" class="border-0 rounded-end">Acciones</th> --}}
                </tr>
            </thead>

            <!-- Table body START -->
            <tbody>
                @foreach ($payments as $payment)
                    <tr id="category_{{ $payment->id }}">
                        <!-- Table data -->
                        <td>{{ $payment->id }}</td>

                        <td>
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h6 class="mb-0"><a href="#"
                                        class=" nameCategory">{{ $payment->user->full_name }}</a></h6>
                            </div>
                        </td>

                        <!-- Table data -->
                       {{--  <td>{{ $payment->stripe_id }}</td>
 --}}
                        <!-- Table data -->
                        <td class="stateCategory">{{ $payment->amount }}</td>
                        <td class="stateCategory">{{ $payment->total_images }}</td>
                        <td class="date">{{ \Carbon\Carbon::parse($payment->created_at)->format('d-m-Y') }}</td>

                        <!-- Table data -->
                        {{-- <td> --}}

                        {{-- <a class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Posiciones" href="{{ route('category.courses', [$category->id]) }}">
                                <i class="fas fa-list"></i>
                            </a> --}}
                        {{-- <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Editar" onclick="editCategory({{ $payment->id }})">
                                <i class="bi bi-pencil-square"></i>
                            </button> --}}
                        {{-- <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteCategory({{ $category->id }})">
                                <i class="bi bi-trash"></i>
                            </button> --}}
                        {{-- </td> --}}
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
