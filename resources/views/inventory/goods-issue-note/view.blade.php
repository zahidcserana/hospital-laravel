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
                            <li class="breadcrumb-item"><a href="{{ url('/procurement-issue-note') }}">Goods Issue Note</a></li>
                            <li class="breadcrumb-item active">View</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Goods Issue Note</h4>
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
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i>  View Goods Issue Note Details</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush border border-secondary p-4 rounded-lg">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-4">
                                        <label class="font-weight-bolder">Goods Issue Number</label>
                                    </div>
                                    <div class="col-2">
                                        <label class="font-weight-bolder">:</label>
                                    </div>
                                    <div class="col-6">
                                        {{ $row->issue_number??'' }}
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-4">
                                        <label class="font-weight-bolder">Goods Issue Date</label>
                                    </div>
                                    <div class="col-2">
                                        <label class="font-weight-bolder">:</label>
                                    </div>
                                    <div class="col-6">
                                        {{ $row->issue_date??'' }}
                                    </div>
                                </div>
                            </li>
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
                                    <!-- Procurement Issue Note Product Item List Starts Here -->
                                    <div class="col-md-12" id="requisition_item_area">
                                        <div class="row justify-content-between mt-4">
                                            <table id="product_table" class="table table-bordered">
                                                <thead class="thead-dark">
                                                <tr>
                                                    <th colspan="10" class="text-center text-light"><i class="fa fa-list mr-2"></i> Product List</th>
                                                </tr>
                                                <tr>
                                                    <th scope="col">Category</th>
                                                    <th scope="col">Brand</th>
                                                    <th scope="col">Product Name</th>
                                                    <th scope="col">Unit</th>
                                                    <th scope="col">Requested Quantity</th>
                                                    <th scope="col">Issued Quantity</th>
                                                    <th scope="col">Usage(Monthly)</th>
                                                    <th scope="col">Present Stock</th>
                                                </tr>
                                                </thead>
                                                <tbody id="product_table_body">
                                                @if(!blank($row->getIssueItems))
                                                    @foreach($row->getIssueItems as $item)
                                                        <tr id="ptr_{{$item->id}}">
                                                            <td>{{ $item->getCategory->name??'' }}</td>
                                                            <td>{{ $item->getBrand->name??'' }}</td>
                                                            <td>{{ $item->getProduct->name??'' }}</td>
                                                            <td>{{ $item->getUnit->name??'' }}</td>
                                                            <td>{{ $item->requested_quantity??'' }}</td>
                                                            <td>{{ $item->issued_quantity??'' }}</td>
                                                            <td></td>
                                                            <td>{{ $item->getItemPresentStock() }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- Procurement Issue Note Product Item List Ends Here -->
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






