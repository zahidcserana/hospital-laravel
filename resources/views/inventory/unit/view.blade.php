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
                        <li class="breadcrumb-item"><a href="{{ url('/unit') }}">Units</a></li>
                        <li class="breadcrumb-item active">View Unit</li>
                    </ol>
                </div>
                <h4 class="page-title">Units</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
</div> <!-- container -->
<!-- /.content-header -->
<div class="container-fluid">
    <!-- Main row -->
    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title text-light"><i class="fa fa-user" aria-hidden="true"></i> View Unit Details</h3>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush border border-secondary p-4 rounded-lg">
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Unit Name</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->name??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Unit Short Name</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->code??'' }}
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
    <!-- /.row (main row) -->
</div><!-- /.container-fluid -->
@endsection






