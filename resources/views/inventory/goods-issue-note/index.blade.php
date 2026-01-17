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
                            <li class="breadcrumb-item"><a href="{{ url('/goods-issue-note') }}">Goods Issue Note</a></li>
                            <li class="breadcrumb-item active">List</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Goods Issue Note</h4>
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
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-th-list" aria-hidden="true"></i> Goods Issue Note List</h4>
                            <div class="pr-2">
{{--                                <a class="btn btn-light btn-sm" href="{{ url('/procurement-issue-note/create') }}" role="button"><i class="fa fa-window-restore" aria-hidden="true"></i> Create New Procurement Issue Note</a>--}}
                            </div>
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
                                    <th>Issue Note No.</th>
                                    <th>Issue Date</th>
                                    <th>Requisition No.</th>
                                    <th>Branch</th>
                                    <th>Store</th>
                                    <th>Department</th>
                                    <th>Created By</th>
                                    <th>Updated By</th>
                                    <th style="width: 200px !important;">Actions</th>
                                </tr>
                                <?php $i = 1; ?>
                                @foreach($rows as $row)
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td>{{ $row->issue_number }}</td>
                                        <td>{{ $row->issue_date }}</td>
                                        <td>{{ $row->requisition_number }}</td>
                                        <td>{{ $row->getBranch->name??'' }}</td>
                                        <td>{{ $row->getStore->name??'' }}</td>
                                        <td>{{ $row->getDepartment->name??'' }}</td>
                                        <td>{{ $row->getCreatedBy->full_name }} <br> <span class="badge badge-pill badge-primary">{{ $row->created_at }}</span></td>
                                        <td>{{ $row->getUpdatedBy->full_name }} <br> <span class="badge badge-pill badge-warning">{{ $row->updated_at }}</span></td>
                                        <td style="width: 200px !important;">
                                            @if(has_access('GoodsIssueNoteController@show'))
                                            <a title="View" class="btn btn-outline-secondary btn-sm" href="{{ url('/goods-issue-note') }}/{{ $row->id }}" role="button"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                            @endif

                                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#recycle_modal">Restore Items</button>
                                            <!--  Recycle Modal Starts Here -->
                                            <div id="recycle_modal" class="modal fade bs-example-modal-center" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                                                <form class="border border-secondary p-4 rounded-lg row justify-content-between needs-validation" id="restoreform" method="POST" action="{{ url('restore-unused-idr-items') }}" enctype="multipart/form-data" autocomplete="off" novalidate>
                                                    @csrf
{{--                                                    <input name="_method" type="hidden" value="PUT">--}}
                                                    <div class="modal-dialog modal-dialog-centered modal-full modal-dialog-scrollable">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary">
                                                            <p class="modal-title text-light" id="myLargeModalLabel">
                                                                Requisition No.: <span class="badge badge-pill badge-light p-2 mr-5">#{{ $row->requisition_number??'' }}</span>
                                                                Branch: <span class="badge badge-pill badge-light p-2 mr-5">{{ $row->getBranch->name??'' }}</span>
                                                                Store: <span class="badge badge-pill badge-light p-2 mr-5">{{ $row->getStore->name??'' }}</span>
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
                                                                            <th colspan="9" class="text-center text-light"><i class="fa fa-list mr-2"></i> Issued Items</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <th scope="col">Code</th>
                                                                            <th scope="col">Product</th>
                                                                            <th scope="col">Description</th>
                                                                            <th scope="col">Category</th>
                                                                            <th scope="col">Brand</th>
                                                                            <th scope="col">Issued Quantity</th>
                                                                            <th scope="col">Unused Quantity</th>
                                                                            <th scope="col">Unit</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody id="product_table_body">
                                                                                <input id="branch_id" name="branch_id" value="{{ $row->branch_id??'' }}" type="hidden">
                                                                                <input id="store_id" name="store_id" value="{{ $row->store_id??'' }}" type="hidden">
                                                                                <input id="requisition_id" name="requisition_id" value="{{ $row->id??'' }}" type="hidden">
                                                                                @if(!blank($row->getIssueItems))
                                                                                    @foreach($row->getIssueItems as $item)
                                                                                        <tr id="ptr_{{$item->id}}">
                                                                                            <td>
                                                                                                {{ $item->getProduct->code??'' }}
                                                                                                <input id="issue_item_id_{{$item->id}}" name="issue_item_id[]" value="{{ $item->id }}" type="hidden">
                                                                                                <input id="category_id_{{$item->id}}" name="category_id[]" value="{{ $item->category_id }}" type="hidden">
                                                                                                <input id="brand_id_{{$item->id}}" name="brand_id[]" value="{{ $item->brand_id }}" type="hidden">
                                                                                                <input id="product_id_{{$item->id}}" name="product_id[]" value="{{ $item->product_id }}" type="hidden">
                                                                                            </td>
                                                                                            <td>{{ $item->getProduct->name??'' }}</td>
                                                                                            <td>{{ $item->getProduct->description??'' }}</td>
                                                                                            <td>{{ $item->getCategory->name??'' }}</td>
                                                                                            <td>{{ $item->getBrand->name??'' }}</td>
                                                                                            <td>{{ $item->issued_quantity??'' }}</td>
                                                                                            <td>
                                                                                                <input id="unused_quantity_{{$item->id}}" type="number" placeholder="Quantity *" class="form-control" name="unused_quantity[]" value="{{ old('unused_quantity',$item->quantity??0) }}" required autofocus autocomplete="off" min="0">
                                                                                            </td>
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
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-success waves-effect waves-light">
                                                                Restore Unused Items
                                                            </button>
                                                        </div>
                                                    </div><!-- /.modal-content -->
                                                </div><!-- /.modal-dialog -->
                                                </form>
                                            </div><!-- /.modal -->
                                            <!--  Recycle Modal Ends Here -->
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
        function changeProcurementStatus(id,status){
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
                        url: "/goods-issue-note/change-procurement-status",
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
