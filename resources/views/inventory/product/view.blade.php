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
                        <li class="breadcrumb-item"><a href="{{ url('/product') }}">Product</a></li>
                        <li class="breadcrumb-item active">View Product</li>
                    </ol>
                </div>
                <h4 class="page-title">Product</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i>  View Product Details</h4>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush border border-secondary p-4 rounded-lg">
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Product Code</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->code??'' }}
                                </div>
                            </div>
                        </li>

                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Product Name</label>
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
                                    <label class="font-weight-bolder">Product Description</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->description??'' }}
                                </div>
                            </div>
                        </li>

                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Supplier</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getSupplier->name??'' }}
                                </div>
                            </div>
                        </li>

                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Unit</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getUnit->name??'' }}
                                </div>
                            </div>
                        </li>

                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Brand</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getBrand->name??'' }}
                                </div>
                            </div>
                        </li>

                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Category</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getCategory->name??'' }}
                                </div>
                            </div>
                        </li>

                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Expiry Date</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->expiry_date??'' }}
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






