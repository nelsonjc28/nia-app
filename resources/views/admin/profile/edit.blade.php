@extends('layouts.admin.app')

@section('title')
<title>Cursos Nia - Dashboard</title>
@endsection

@section('content')
<div class="card bg-transparent border rounded-3">
    <!-- Card header -->
    <div class="card-header bg-transparent border-bottom">
        <h3 class="card-header-title mb-0">Edit Profile</h3>
    </div>
    <!-- Card body START -->
    <div class="card-body">
        <!-- Form -->
        <form class="row g-4" action="{{ route('admin.profileupdate', [$user->id]) }}"   method="post"  enctype="multipart/form-data">
             @csrf
            <!-- Profile picture -->
            <div class="col-12 justify-content-center align-items-center">
                <label class="form-label">Profile picture</label>
                <div class="d-flex align-items-center">
                    <label class="position-relative me-4" for="uploadfile-1" title="Replace this pic">
                        <!-- Avatar place holder -->
                        <span class="avatar avatar-xl">
                            <img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="{{ asset('profile/' . $user->img_profile) }}" alt="">
                        </span>
                    </label>
                    <!-- Upload button -->
                    <label class="btn btn-primary-soft mb-0" for="uploadfile-1">Change</label>
                    <input id="uploadfile-1" class="form-control d-none" type="file" name="img_profile">
                </div>
            </div>

            <!-- Full name -->
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="{{ $user->name }}" placeholder="First name" name="name">
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Last Name</label>
                <input type="text" class="form-control" value="{{ $user->last_name }}" placeholder="Last name" name="last_name">
            </div>
            <!-- Email id -->
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" value="{{ $user->email }}"  placeholder="Email" name="email">
            </div>
            <div class="col-md-6">
                <label class="form-label">Change Password</label>
                <input class="form-control" type="password" value="" name="password">
            </div>

            <!-- Phone number -->
            <div class="col-md-6">
                <label class="form-label">Phone number</label>
                <input type="text" class="form-control" value="{{ $user->cell_phone }}" placeholder="Phone number" name="phone_number">
            </div>
            <!-- Save button -->
            <div class="d-sm-flex justify-content-end">
                <button type="submit" class="btn btn-primary mb-0">Save changes</button>
            </div>
        </form>
    </div>
    <!-- Card body END -->
</div>
@endsection
