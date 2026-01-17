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
                            <li class="breadcrumb-item"><a href="{{ url('/goods-recieve-note') }}">Goods Receive Note</a></li>
                            <li class="breadcrumb-item active">View</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Goods Receive Note</h4>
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
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i>  View Goods Receive Note Details</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush border border-secondary p-4 rounded-lg">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-4">
                                        <label class="font-weight-bolder">Goods Receive Note Number</label>
                                    </div>
                                    <div class="col-2">
                                        <label class="font-weight-bolder">:</label>
                                    </div>
                                    <div class="col-6">
                                        {{ $row->goods_recieve_number??'' }}
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-4">
                                        <label class="font-weight-bolder">Receive Date</label>
                                    </div>
                                    <div class="col-2">
                                        <label class="font-weight-bolder">:</label>
                                    </div>
                                    <div class="col-6">
                                        {{ $row->goods_recieve_date??'' }}
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col-4">
                                        <label class="font-weight-bolder">Procurement Issue Note Number</label>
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
                                                    <th colspan="8" class="text-center text-light"><i class="fa fa-list mr-2"></i> Product List</th>
                                                </tr>
                                                <tr>
                                                    <th scope="col">Product</th>
                                                    <th scope="col">Unit Price</th>
                                                    <th scope="col">Challan Qty.</th>
                                                    <th scope="col">Physical Qty.</th>
                                                    <th scope="col">Challan No.</th>
                                                    <th scope="col">Challan Date.</th>
                                                    <th scope="col">Supplier</th>
                                                    <th scope="col">Supplier Contact Person</th>
                                                </tr>
                                                </thead>
                                                <tbody id="product_table_body">
                                                @if(!blank($row->getRecieveItems))
                                                    @foreach($row->getRecieveItems as $item)
                                                        <tr id="ptr_{{$item->id}}">
                                                            <td>
                                                                <span class="font-weight-bold">{{ $item->getProduct->name??'' }}</span>
                                                                <br>
                                                                <span class="badge badge-pill badge-danger p-1">
                                                            {{ $item->getCategory->name??'' }}
                                                            </span><br>
                                                                ({{ $item->getBrand->name??'' }})
                                                            </td>
                                                            <td>{{ $item->purchased_price??'' }}</td>
                                                            <td>{{ $item->challan_quantity??'' }}</td>
                                                            <td>{{ $item->physical_quantity??'' }}</td>
                                                            <td>{{ $item->challan_no??'' }}</td>
                                                            <td>{{ $item->challan_date??'' }}</td>
                                                            <td>
                                                                {{ $item->getSupplier->name??'' }},<br>
                                                                {{ $item->getSupplier->email }},<br>
                                                                {{ $item->getSupplier->mobile }},<br>
                                                                {{ $item->getSupplier->postal_code }},
                                                                {{ $item->getSupplier->address }}
                                                            </td>
                                                            <td>
                                                                {{ $item->getSupplierContact->contact_person_name??'' }},<br>
                                                                {{ $item->getSupplierContact->contact_person_email }},<br>
                                                                {{ $item->getSupplierContact->contact_person_mobile }},<br>
                                                                {{ $item->getSupplierContact->contact_person_designation }}
                                                            </td>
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






