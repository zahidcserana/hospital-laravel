@extends('layouts.master')

@section('css')
    <!-- Sweet Alert-->
    <link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
@endsection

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
                            <li class="breadcrumb-item active">List</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Inventory</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
    </div> <!-- container -->
    <!-- /.content-header -->
    <div class="container-fluid">
        <!-- CRUD Messages -->
        @include('layouts.msg')
        <!-- Main row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <div class="row">
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-th-list" aria-hidden="true"></i> Inventory List</h4>
                            <div class="pr-2">
{{--                                <a class="btn btn-light btn-sm" href="{{ url('/inventory/create') }}" role="button"><i class="fa fa-window-restore" aria-hidden="true"></i> Create New Inventory</a>--}}
                            </div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-header bg-soft-dark">
                        <form action="">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <select class="w-100 form-control {{ $errors->has('supplier_id') ? ' is-invalid' : '' }}" id="supplier_id" name="supplier_id" required autofocus autocomplete="off" data-toggle="select2">
                                            <option value=''>Select Supplier *</option>
                                            @foreach($suppliers as $supplier)
                                                <option <?php if(\Request::GET('supplier_id')==$supplier->id){echo 'selected';};?> value="{{ $supplier->id }}">{{ $supplier->code }} - {{ $supplier->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control"  name="q" id="q" placeholder="Search With Keywords From The List" value="{{ \Request::GET('q')}}" autocomplete="off">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" name="search_btn"  class="btn btn-success waves-effect waves-light btn-block"><i class="fa fa-search mr-2" aria-hidden="true"></i> Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /.card-header -->
                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-0">
                       @if(!blank($rows) && !empty($rows) && $rows)
                            <table class="table table-hover table-bordered">
                                <tr>
                                    <th>#</th>
                                    <th>Branch</th>
                                    <th>Store</th>
                                    <th>Supplier</th>
                                    <th>Product</th>
                                    <th>Batch</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Total Price</th>
                                    <th>Created By</th>
                                    <th>Updated By</th>
                                    <th>Status</th>
                                    <th style="width: 200px !important;">Actions</th>
                                </tr>
                                <?php $i = 1; ?>
                                @foreach($rows as $row)
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td>{{ $row->getBranch->name }}</td>
                                        <td>{{ $row->getStore->name }}</td>
                                        <td>{{ $row->getSupplier->name }}</td>
                                        <td>{{ $row->getProduct->name }}</td>
                                        <td>{{ $row->batch }}</td>
                                        <td>{{ $row->quantity }}</td>
                                        <td>{{ $row->unit_price }}</td>
                                        <td>{{ $row->total_price }}</td>
                                        <td>{{ $row->getCreatedBy->full_name }} <br> <span class="badge badge-pill badge-primary">{{ $row->created_at }}</span></td>
                                        <td>{{ $row->getUpdatedBy->full_name }} <br> <span class="badge badge-pill badge-warning">{{ $row->updated_at }}</span></td>
                                        <td>
                                            @if(has_access('InventoryController@changeInventoryStatus'))
                                                @if($row->is_active==1)
                                                    <button type="button" class="btn btn-success btn-sm" onclick="changeInventoryStatus({{ $row->id }});">Deactivate</button>
                                                @else
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="changeInventoryStatus({{ $row->id }});">Activate</button>
                                                @endif
                                            @endif
                                        </td>
                                        <td style="width: 200px !important;">
                                            @if(has_access('InventoryController@show'))
                                            <a title="View" class="btn btn-outline-secondary btn-sm" href="{{ url('/inventory') }}/{{ $row->id }}" role="button"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                            @endif
                                            @if(has_access('InventoryController@edit'))
                                            <a title="Update" class="btn btn-outline-primary btn-sm" href="{{ url('/inventory') }}/{{ $row->id }}/edit" role="button"><i class="fa fa-pencil-alt" aria-hidden="true"></i></a>
                                            @endif
                                            @if(has_access('InventoryController@destroy'))
                                            <button title="Delete" type="button" class="btn btn-outline-danger btn-sm" onclick="deleteClick({{ $row->id }})"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                    <?php $i++; ?>
                                @endforeach
                            </table>
                        @else
                            <div class="jumbotron text-center">
                                <h1 class="display-6">No Data Found !!!</h1>
                            </div>
                        @endif
                    </div>
                    <!-- /.card-body -->
                </div>
{{--                <div>{!! $rows->appends(\Request::except('page'))->render() !!}</div>--}}
                <!-- /.card -->
            </div>
        </div>
        <!-- /.row (main row) -->
    </div><!-- /.container-fluid -->
@endsection
@section('script')
    <!-- Sweet Alerts js -->
    <script src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>

    <!-- Sweet alert init js-->
    <script src="{{ URL::asset('assets/js/pages/sweet-alerts.init.js')}}"></script>

    <script type="text/javascript">
        function deleteClick(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: 'No, cancel!',
                backdrop: true,
                animation: true,
                reverseButtons: true
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        type: "DELETE",
                        dataType: "json",
                        url: "/inventory/"+id,
                        data: {'_token': '<?= csrf_token() ?>'},
                        success: function (result) {
                            Swal.fire("Deleted!", "Your file has been deleted.", "success");
                            setTimeout(function(){ window.location.reload(); }, 1000);
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel){
                    Swal.fire("Cancelled!", "Your data is safe :)", "error");
                }
            });
        }

        function changeInventoryStatus(inventory_id){
            Swal.fire({
                title: "Are you sure?",
                text: "You want to change status?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, change it!",
                cancelButtonText: 'No, cancel!',
                backdrop: true,
                animation: true,
                reverseButtons: true
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        url: "/change-inventory-status",
                        data: {'_token': '<?= csrf_token() ?>', inventory_id: inventory_id},
                        success: function (result) {
                            Swal.fire("Congratulations!", "Status successfully updated.", "success");
                            setTimeout(function(){ window.location.reload(); }, 1000);
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel){
                    Swal.fire("Cancelled!", "Your data is not updated :)", "error");
                }
            });
        }
    </script>
@endsection
