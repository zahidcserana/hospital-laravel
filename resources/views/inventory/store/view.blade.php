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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/store') }}">Store</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
                <h4 class="page-title">Store</h4>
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
                    <div class="row">
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i>  View Store Details</h4>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush border border-secondary p-4 rounded-lg">
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Store Name</label>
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
                                    <label class="font-weight-bolder">Branch</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getBranch->name??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Store Type</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getStoreType->name??'' }}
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
                                    {{ $row->email??'' }}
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
                                    {{ $row->mobile??'' }}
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






