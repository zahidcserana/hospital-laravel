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
                        <li class="breadcrumb-item"><a href="{{ url('/procurement-requisition') }}">Inter Department Requisition</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
                <h4 class="page-title">Inter Department Requisition</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i>  View Inter Department Requisition Details</h4>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush border border-secondary p-4 rounded-lg">
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Requisition Number</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->requisition_number??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Requisition Date</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->requisition_date??'' }}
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
                                    {{ $row->getBranch->name??'' }} <b class="text-danger">(Monthly Limit: {{ $row->getBranch->inventory_limit }} BDT.)</b>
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
                                    <label class="font-weight-bolder">Department</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getDepartment->name??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Requested by</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->getRequestedBy->full_name??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Expected Delivery Date</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->expected_delivery_date??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Recommended By Admin</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->admin_recommendation==1?'Recomended':'Pending' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Approved By Facility Director</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->facility_director_approval==1?'Approved':'Pending' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <div class="col-4">
                                    <label class="font-weight-bolder">Remarks</label>
                                </div>
                                <div class="col-2">
                                    <label class="font-weight-bolder">:</label>
                                </div>
                                <div class="col-6">
                                    {{ $row->remarks??'' }}
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="row">
                                <!-- Requisition Product Item List Starts Here -->
                                <div class="col-md-12" id="requisition_item_area">
                                    <div class="row justify-content-between mt-4">
                                        <table id="product_table" class="table table-bordered">
                                            <thead class="thead-dark">
                                            <tr>
                                                <th colspan="7" class="text-center text-light"><i class="fa fa-list mr-2"></i> Requisition Items</th>
                                            </tr>
                                            <tr>
                                                <th scope="col">Code</th>
                                                <th scope="col">Product</th>
                                                <th scope="col">Description</th>
                                                <th scope="col">Category</th>
                                                <th scope="col">Brand</th>
                                                <th scope="col">Quantity</th>
                                                <th scope="col">Unit</th>
{{--                                                <th scope="col">Unit Price</th>--}}
                                            </tr>
                                            </thead>
                                            <tbody id="product_table_body">
                                            @if(!blank($row->getTempInterDepartmentRequisitionItems))
                                                @foreach($row->getTempInterDepartmentRequisitionItems as $item)
                                                    <tr id="ptr_{{$item->id}}">
                                                        <td>{{ $item->getProduct->code??'' }}</td>
                                                        <td>{{ $item->getProduct->name??'' }}</td>
                                                        <td>{{ $item->getProduct->description??'' }}</td>
                                                        <td>{{ $item->getCategory->name??'' }}</td>
                                                        <td>{{ $item->getBrand->name??'' }}</td>
                                                        <td>{{ $item->quantity??'' }}</td>
                                                        <td>{{ $item->getUnit->name??'' }}</td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- Requisition Product Item List Ends Here -->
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






