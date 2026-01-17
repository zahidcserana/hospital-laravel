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
                        <li class="breadcrumb-item"><a href="{{ url('/inventory') }}">Inventory</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
                <h4 class="page-title">Inventory</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i>  View Inventory Details</h4>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush border border-secondary p-4 rounded-lg">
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
                                    <label class="font-weight-bolder">Store</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getStore->name??'' }}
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
                                    <label class="font-weight-bolder">Product</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getProduct->name??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Batch</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->batch??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Quantity</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->quantity??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Unit Price</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->unit_price??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Total Price</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->total_price??'' }}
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






