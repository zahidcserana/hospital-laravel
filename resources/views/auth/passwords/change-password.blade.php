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
                            <li class="breadcrumb-item active">Change Password</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Users</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
    </div> <!-- container -->
    <div class="container-fluid">
        <!-- CRUD Messages -->
    @include('layouts.msg')
    <!-- Main row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title text-light"><i class="fa fa-user-plus" aria-hidden="true"></i> Change User Password</h3>
                    </div>
                    <div class="card-body">
                        <div class="col-md-4 offset-md-4 border border-secondary p-4 rounded-lg">
                            <form method="POST" action="{{ url('change-password') }}">
                                @csrf

                                <div class="form-group">
                                    <label for="old_password"><i class="fa fa-key" aria-hidden="true"></i> Old Password <span class="text-danger">*</span></label>

                                    <input id="old_password" type="password" placeholder="Old Password *" class="form-control{{ $errors->has('old_password') ? ' is-invalid' : '' }}" value="{{ old('old_password') }}" name="old_password" required>

                                    @if ($errors->has('old_password'))
                                        <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('old_password') }}</strong>
                                </span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label for="password"><i class="fa fa-keyboard-o" aria-hidden="true"></i> New Password <span class="text-danger">*</span></label>

                                    <input id="password" type="password" placeholder="New Password *" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" value="{{ old('password') }}" name="password" required>

                                    @if ($errors->has('password'))
                                        <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label for="password-confirm"><i class="fa fa-keyboard-o" aria-hidden="true"></i> Confirm New Password <span class="text-danger">*</span></label>

                                    <input id="password-confirm" type="password" placeholder="Confirm New Password *" class="form-control" value="{{ old('password_confirmation') }}" name="password_confirmation" required>
                                </div>

                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-pencil-square" aria-hidden="true"></i> Change Password
                                    </button>
                                </div>
                            </form>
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







