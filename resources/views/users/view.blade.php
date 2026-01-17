@extends('layouts.master')
@section('content')
    <!-- Start Content-->
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('/users') }}">Users</a></li>
                            <li class="breadcrumb-item active">View User</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Users</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
    </div> <!-- container -->
<div class="container-fluid">
    <!-- Main row -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title text-light"><i class="fa fa-user" aria-hidden="true"></i> View User</h3>
                </div>
                <div class="card-body">
                    <div class="text-center"style="margin-bottom: 20px;">
                        @php
                        $profile_image = $user->profile_image ?? "images/user.png";
                        @endphp
                        <img id="output_image"
                             src="{{ url('/') }}/{{ $profile_image}}"
                             style="height: 150px; width: 150px; border-radius: 74.5px;border: 1px solid dimgrey">
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="profile-intro border border-secondary p-2 rounded">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Full Name</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->full_name??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">User Name</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->user_name??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Email</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->email??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Mobile</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->mobile_number_one??'' }}<br>{{ $user->mobile_number_two??'' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Date Of Birth</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->date_of_birth??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Age (Years)</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->age??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Gender</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->gender??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Branch</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->getBranch->name??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Division</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->getDivision->name??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">District</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->getDistrict->name??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Upazila</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->getUpazila->name??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Address</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->address_line_one??'' }}<br>
                                                {{ $user->address_line_two??'' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Role</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->getRole->name??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Department</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->getDepartment['name']??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col-4">
                                                <label class="font-weight-bolder">Designation</label>
                                            </div>
                                            <div class="col-2">
                                                <label class="font-weight-bolder">:</label>
                                            </div>
                                            <div class="col-6">
                                                {{ $user->getDesignation['name']??'--' }}
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
    <!-- /.row (main row) -->
</div><!-- /.container-fluid -->
@endsection






