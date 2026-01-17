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
                            <li class="breadcrumb-item"><a href="{{ url('/procurement-requisition') }}">Procurement Requisition</a></li>
                            <li class="breadcrumb-item active">List</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Procurement Requisition</h4>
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
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-th-list" aria-hidden="true"></i> Procurement Requisition List</h4>
                            @if(has_access('ProcurementRequisitionController@create'))
                            <div class="pr-2">
                                <a class="btn btn-light btn-sm" href="{{ url('/procurement-requisition/create') }}" role="button"><i class="fa fa-window-restore" aria-hidden="true"></i> Create New Procurement Requisition</a>
                            </div>
                            @endif
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-header bg-soft-dark">
                        <form action="">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <input type="text" class="form-control"  name="q" id="q" placeholder="Search With Keywords From The List" value="{{ \Request::GET('q')}}" autocomplete="off">
                                        <div class="input-group-append">
                                            <button type="submit" name="search_btn"  class="btn btn-success waves-effect waves-light"><i class="fa fa-search mr-2" aria-hidden="true"></i> Search</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-0">
                       @if(!blank($rows) && !empty($rows) && $rows)
                            <table class="table table-hover table-bordered">
                                <tr>
                                    <th>#</th>
                                    <th>Requisition No.</th>
                                    <th>Branch</th>
                                    <th>Store</th>
                                    <th>Approved By SM</th>
                                    <th>Approved By FD</th>
                                    <th>Approved By PE/HO</th>
                                    <th>Approved By PM/HO</th>
                                    <th>Created/Updated By</th>
                                    <th>Is Approved</th>
                                    <th>Status<br>(Hold/Cancel)</th>
                                    <th style="width: 200px !important;">Actions</th>
                                </tr>
                                <?php $i = 1; ?>
                                @foreach($rows as $row)
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td>{{ $row->requisition_number }}</td>
                                        <td>{{ $row->getBranch->name }}</td>
                                        <td>{{ $row->getStore->name }}</td>
                                        <td>
                                            @if($row->store_manager_approval==1)
                                                <span class="badge badge-pill badge-success p-2">
                                                {{'Recommended'}}
                                                </span>
                                            @else
                                                @if($auth_user->branch_id==$row->branch_id && $auth_user->role_id==3)
                                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#approval_modal_{{ $row->id }}">Recommend</button>
                                                @else
                                                    <span class="badge badge-pill badge-danger p-2">
                                                    {{'Pending'}}
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            @if($row->facility_director_approval==1)
                                                <span class="badge badge-pill badge-success p-2">
                                                {{'Approved'}}
                                                </span>
                                            @else
                                                @if($auth_user->branch_id==$row->branch_id && $auth_user->role_id==4 && $row->store_manager_approval==1)
                                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#approval_modal_{{ $row->id }}">Approve</button>
                                                @else
                                                    <span class="badge badge-pill badge-danger p-2">
                                                    {{'Pending'}}
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            @if($row->procurement_executive_ho_approval==1)
                                                <span class="badge badge-pill badge-success p-2">
                                                {{'Approved'}}
                                                </span>
                                            @else
                                                @if($auth_user->branch_id==2 && $auth_user->role_id==5 && $row->store_manager_approval==1 && $row->facility_director_approval==1)
                                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#approval_modal_{{ $row->id }}">Approve</button>
                                                @else
                                                    <span class="badge badge-pill badge-danger p-2">
                                                    {{'Pending'}}
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            @if($row->procurement_manager_ho_approval==1)
                                                <span class="badge badge-pill badge-success p-2">
                                                {{'Approved'}}
                                                </span>
                                            @else
                                                @if($auth_user->branch_id==2 && $auth_user->role_id==6 && $row->store_manager_approval==1 && $row->facility_director_approval==1 && $row->procurement_executive_ho_approval==1)
                                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#approval_modal_{{ $row->id }}">Approve</button>
                                                @else
                                                    <span class="badge badge-pill badge-danger p-2">
                                                    {{'Pending'}}
                                                    </span>
                                                @endif
                                            @endif

                                            <!--  Approval Modal Starts Here -->
                                            <div id="approval_modal_{{ $row->id }}" class="modal fade bs-example-modal-center" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                                                <div class="modal-dialog modal-dialog-centered modal-full modal-dialog-scrollable">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary">
                                                            <p class="modal-title text-light" id="myLargeModalLabel">
                                                                Requisition No.: <span class="badge badge-pill badge-light p-2 mr-5">#{{ $row->requisition_number??'' }}</span>
                                                                Branch: <span class="badge badge-pill badge-light p-2 mr-5">{{ $row->getBranch->name??'' }}</span>
                                                                Store: <span class="badge badge-pill badge-light p-2 mr-5">{{ $row->getStore->name??'' }}</span>
                                                                Monthly Limit: <span class="badge badge-pill badge-light p-2 mr-5">{{ $row->getBranch->inventory_limit }} BDT.</span>
                                                            </p>
                                                            <button type="button" class="close text-light" data-dismiss="modal" aria-hidden="true">×</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!-- Requisition Product Item List Starts Here -->
                                                            <div class="col-md-12" id="requisition_item_area">
                                                                <div class="row justify-content-between">
                                                                    <table id="product_table" class="table table-bordered">
                                                                        <thead class="thead-dark">
                                                                        <tr>
                                                                            <th colspan="8" class="text-center text-light"><i class="fa fa-list mr-2"></i> Requisition Items {{ $auth_user->role_id }}</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <th scope="col">Code</th>
                                                                            <th scope="col">Product</th>
                                                                            <th scope="col">Description</th>
                                                                            <th scope="col">Category</th>
                                                                            <th scope="col">Brand</th>
                                                                            <th scope="col">Quantity</th>
                                                                            <th scope="col">Unit</th>
                                                                            <th scope="col">Action</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody id="product_table_body">
                                                                        @if(!blank($row->getTempRequisitionItems))
                                                                            @foreach($row->getTempRequisitionItems as $item)
                                                                                <tr id="ptr_{{$item->id}}">
                                                                                    <td>{{ $item->getProduct->code??'' }}</td>
                                                                                    <td>{{ $item->getProduct->name??'' }}</td>
                                                                                    <td>{{ $item->getProduct->description??'' }}</td>
                                                                                    <td>{{ $item->getCategory->name??'' }}</td>
                                                                                    <td>{{ $item->getBrand->name??'' }}</td>
                                                                                    <td>
                                                                                        <input id="quantity_{{$item->id}}" type="number" placeholder="Quantity *" class="form-control" name="quantity" value="{{ old('quantity',$item->quantity??'') }}" required autofocus autocomplete="off" min="1">
                                                                                    </td>
                                                                                    <td>{{ $item->getUnit->name??'' }}</td>
                                                                                    <td>
                                                                                        <button title="Update Item" type="button" class="btn btn-outline-primary btn-sm update-button" onclick="updateTr({{ $item->id }})">
                                                                                            <i class="fa fa-pencil-alt" aria-hidden="true"></i></button>
                                                                                        <button title="Remove Item" type="button" class="btn btn-outline-danger btn-sm remove-button" onclick="removeTr({{ $item->id }})">
                                                                                            <i class="fa fa-window-close" aria-hidden="true"></i></button>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <!-- Requisition Product Item List Ends Here -->
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Close</button>
                                                            <a href="{{ url('/approve-requisition') }}/{{ $row->id }}" class="btn btn-success waves-effect waves-light">
                                                                @if(Auth::user()->role_id==3) {{ 'Recommend Requisition' }} @else {{ 'Approve Requisition' }} @endif
                                                            </a>
                                                        </div>
                                                    </div><!-- /.modal-content -->
                                                </div><!-- /.modal-dialog -->
                                            </div><!-- /.modal -->
                                            <!--  Approval Modal Ends Here -->
                                        </td>
                                        <td>
                                            {{ $row->getCreatedBy->full_name }} <br> <span class="badge badge-pill badge-primary">{{ $row->created_at }}</span>
                                            <br>
                                            {{ $row->getUpdatedBy->full_name }} <br> <span class="badge badge-pill badge-warning">{{ $row->updated_at }}</span>
                                        </td>
                                        <td>
                                            @if($row->is_active==1)
                                                <span class="badge badge-pill badge-success p-2">
                                                    {{'Approved'}}
                                                </span>
                                            @else
                                                <span class="badge badge-pill badge-danger p-2">
                                                    {{'Pending'}}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($row->status=='onhold')
                                                <span class="badge badge-pill badge-warning p-2">
                                                    {{'On Hold'}}
                                                </span>
                                            @elseif($row->status=='cancelled')
                                                <span class="badge badge-pill badge-danger p-2">
                                                    {{'Cancelled'}}
                                                </span>
                                            @else
                                                <span class="badge badge-pill badge-info p-2">
                                                    {{'None'}}
                                                </span>
                                            @endif
                                        </td>
                                        <td style="width: 200px !important;">
                                            @if(has_access('ProcurementIssueNoteController@create'))
                                                @if($row->is_active==1)
                                                <a title="Procurement Issue Note" class="btn btn-outline-success btn-sm" href="{{ url('/procurement-issue-note') }}/create/{{ $row->id }}" role="button"><i class="fa fa-plus" aria-hidden="true"></i></a>
                                                @endif
                                            @endif

                                            @if(has_access('ProcurementRequisitionController@show'))
                                            <a title="View" class="btn btn-outline-secondary btn-sm" href="{{ url('/procurement-requisition') }}/{{ $row->id }}" role="button"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                            @endif
                                            @if($row->store_manager_approval!=1)
                                                @if(has_access('ProcurementRequisitionController@edit'))
                                                <a title="Update" class="btn btn-outline-primary btn-sm" href="{{ url('/procurement-requisition') }}/{{ $row->id }}/edit" role="button"><i class="fa fa-pencil-alt" aria-hidden="true"></i></a>
                                                @endif
                                                @if(has_access('ProcurementRequisitionController@destroy'))
                                                <button title="Delete" type="button" class="btn btn-outline-danger btn-sm" onclick="deleteClick({{ $row->id }})"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                                @endif
                                            @endif
{{--                                            @if(has_access('ProcurementRequisitionController@updatePRNStatus'))--}}
                                                <div class="btn-group" title="Change Procurement Status">
                                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-pencil-alt" aria-hidden="true"></i> <i class="mdi mdi-chevron-down"></i></button>
                                                    <div class="dropdown-menu">
                                                        <button type="button" class="dropdown-item" onclick="changePRNStatus({{ $row->id }}, {{'0'}})">None</button>
                                                        <button type="button" class="dropdown-item" onclick="changePRNStatus({{ $row->id }}, {{'1'}})">On Hold</button>
                                                        <button type="button" class="dropdown-item" onclick="changePRNStatus({{ $row->id }}, {{'2'}})">Cancelled</button>
                                                    </div>
                                                </div>
{{--                                            @endif--}}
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
        function updateTr(id){
            var quantity = $('#quantity_'+id).val();

            Swal.fire({
                title: "Are you sure?",
                text: "You want to update this item ?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, update it!",
                cancelButtonText: 'No, cancel!',
                backdrop: true,
                animation: true,
                reverseButtons: true
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        type: "GET",
                        dataType: "json",
                        url: "/update-requisition-item-quantity/"+id,
                        data: {'_token': '<?= csrf_token() ?>', quantity: quantity},
                        success: function (result) {
                            if(result.data===1){
                                Swal.fire("Congratulations!", "Quantity successfully updated.", "success");
                                $('#quantity_'+id).val(quantity);
                            } else {
                                Swal.fire("Cancelled!", "Your data is not updated :)", "error");
                            }
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel){
                    Swal.fire("Cancelled!", "Your data is not updated :)", "error");
                }
            });
        }

        function removeTr(id){
            Swal.fire({
                title: "Are you sure?",
                text: "You want to remove this item ?",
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
                        type: "GET",
                        dataType: "json",
                        url: "/remove-requisition-item/"+id,
                        success: function (result) {
                            Swal.fire("Congratulations!", "Status successfully updated.", "success");
                            var rowCount = $('#product_table_body tr').length;
                            if(rowCount==1){
                                $('#requisition_item_area').hide();
                            }else{
                                $('#ptr_'+id).hide();
                            }
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel){
                    Swal.fire("Cancelled!", "Your data is not updated :)", "error");
                }
            });
        }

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
                        url: "/procurement-requisition/"+id,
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

        function changeProcurementRequisitionStatus(requisition_id){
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
                        url: "/change-procurement-requisition-status",
                        data: {'_token': '<?= csrf_token() ?>', requisition_id: requisition_id},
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

        function changePRNStatus(id,status){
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
                        url: "/procurement-requisition/change-status",
                        data: {'_token': '<?= csrf_token() ?>', id: id, status: status},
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
