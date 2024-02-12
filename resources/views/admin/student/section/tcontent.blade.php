<!-- Tabs content item START -->
<div class="tab-pane fade" id="nav-preview-tab-1">
    <div class="row g-4">

        <!-- Card item START -->
        @foreach ($students as $student)
            <div class="col-md-6 col-xxl-4" id="cardStudent_{{ $student->id }}">
                <div class="card bg-transparent border h-100">
                    <!-- Card header -->
                    <div
                        class="card-header bg-transparent border-bottom d-flex align-items-sm-center justify-content-between">
                        <div class="d-sm-flex align-items-center">
                            <!-- Avatar -->
                            <div class="avatar avatar-md flex-shrink-0">
                                <img class="avatar-img rounded-circle imgStudent"
                                    src="{{ $student->image ? asset('profile/' . $student->image->image) : asset('images/user.jpg') }}"
                                    alt="avatar">
                            </div>
                            <!-- Info -->
                            <div class="ms-0 ms-sm-2 mt-2 mt-sm-0">
                                <h5 class="mb-0"><a href="#" class="nameStudent">{{ $student->full_name }}</a>
                                </h5>
                                <p class="mb-0 small">Web Designer</p>
                            </div>
                        </div>

                        <!-- Edit dropdown -->
                        <div class="dropdown">
                            <a href="#" class="btn btn-sm btn-light btn-round small mb-0" role="button"
                                id="dropdownShare1" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots fa-fw"></i>
                            </a>
                            <!-- dropdown button -->
                            <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded"
                                aria-labelledby="dropdownShare1">
                                <li><button class="dropdown-item" onclick="editStudent({{ $student->id }})"><i
                                            class="bi bi-pencil-square fa-fw me-2"></i>Editar</button></li>
                                <li><button class="dropdown-item" onclick="deleteStudent({{ $student->id }})"><i
                                            class="bi bi-trash fa-fw me-2"></i>Remove</button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Total students -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-md bg-orange bg-opacity-10 text-orange rounded-circle flex-shrink-0">
                                    <i class="fas fa-user-graduate fa-fw"></i>
                                </div>
                                <h6 class="mb-0 ms-2 fw-light">Total Students</h6>
                            </div>
                            <span class="mb-0 fw-bold">5,354</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-md bg-purple bg-opacity-10 text-purple rounded-circle flex-shrink-0"><i
                                        class="fas fa-book fa-fw"></i></div>
                                <h6 class="mb-0 ms-2 fw-light">Total Course</h6>
                            </div>
                            <span class="mb-0 fw-bold">21</span>
                        </div>

                        <!-- Progress -->
                        <div class="overflow-hidden">
                            <h6 class="mb-0">85%</h6>
                            <div class="progress progress-sm bg-primary bg-opacity-10">
                                <div class="progress-bar bg-primary aos" role="progressbar" data-aos="slide-right"
                                    data-aos-delay="200" data-aos-duration="1000" data-aos-easing="ease-in-out"
                                    style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card footer -->
                    <div class="card-footer bg-transparent border-top">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <!-- Rating star -->
                            <h6 class="mb-2 mb-sm-0">
                                <i class="bi bi-calendar fa-fw text-orange me-2"></i><span class="text-body">Join
                                    at:</span> 29 Aug 2021
                            </h6>
                            <!-- Buttons -->
                            <div class="text-end text-primary-hover">
                                <a href="#" class="btn btn-link text-body p-0 mb-0 me-2" data-bs-toggle="tooltip"
                                    data-bs-placement="top" title="" data-bs-original-title="Message"
                                    aria-label="Message">
                                    <i class="bi bi-envelope-fill"></i>
                                </a>
                                <a href="#" class="btn btn-link text-body p-0 mb-0" data-bs-toggle="tooltip"
                                    data-bs-placement="top" title="" data-bs-original-title="Block"
                                    aria-label="Block">
                                    <i class="fas fa-ban"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <!-- Card item END -->


    </div> <!-- Row END -->
</div>
<!-- Tabs content item END -->

<!-- Tabs content item START -->
<div class="tab-pane fade show active" id="nav-html-tab-1">
    <!-- Table START -->
    <div class="table-responsive border-0">
        <table id="studentTable" class="table table-dark-gray align-middle p-4 mb-0 table-hover">
            <!-- Table head -->
            <thead>
                <tr>
                    <th scope="col" class="border-0 rounded-start">Nombre</th>
                    <th scope="col" class="border-0">Correo</th>
                    <th scope="col" class="border-0">Se unio en</th>
                    <th scope="col" class="border-0">Status</th>
                    <th scope="col" class="border-0">Cursos</th>
                    <th scope="col" class="border-0 rounded-end">Acciones</th>
                </tr>
            </thead>

            <!-- Table body START -->
            <tbody>
                @foreach ($students as $key => $student)
                    <tr id="student_{{ $student->id }}">
                        <!-- Table data -->
                        <td>
                            <div class="d-flex align-items-center position-relative">
                                <!-- Image -->
                                <div class="avatar avatar-md">
                                    <img src="{{ $student->image ? asset('profile/' . $student->image->image) : asset('images/user.jpg') }}"
                                        class="rounded-circle imgStudent" alt="">
                                </div>
                                <div class="mb-0 ms-2">
                                    <!-- Title -->
                                    <h6 class="mb-0"><a href="#"
                                            class="stretched-link nameStudent">{{ $student->full_name }}</a></h6>
                                </div>
                            </div>
                        </td>
                        <td>{{ $student->email }}</td>
                        <td>29 Aug 2021</td>
                        {{-- <td class="text-center text-sm-start">
                            <div class="overflow-hidden">
                                <h6 class="mb-0">85%</h6>
                                <div class="progress progress-sm bg-primary bg-opacity-10">
                                    <div class="progress-bar bg-primary aos" role="progressbar"
                                        data-aos="slide-right" data-aos-delay="200" data-aos-duration="1000"
                                        data-aos-easing="ease-in-out" style="width: 85%" aria-valuenow="85"
                                        aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        </td> --}}
                        <!-- Table data -->
                        <td class="td-state">
                        @if ($student->state_id == '1')
                            <span class="badge bg-success bg-opacity-15 text-success">Activo</span>
                        @else
                            <span class="badge bg-danger bg-opacity-15 text-danger">Inactivo</span> 
                        @endif
                        </td>
                        <td><a href="{{ route('enlist', [$student->id]) }}">{{ $student->total_enlists }}</a></td>

                        <!-- Table data -->
                        <td>
                           {{--  <a href="#" class="btn btn-info-soft btn-round me-1 mb-1 mb-md-0"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Message">
                                <i class="bi bi-envelope"></i>
                            </a> --}}
                            <button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Editar"
                                onclick="editStudent({{ $student->id }})">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Delete" onclick="deleteStudent({{ $student->id }})">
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
