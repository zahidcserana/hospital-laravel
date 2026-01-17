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
                            <li class="breadcrumb-item"><a href="{{ url('/ipd-billing') }}">IPD Billing</a></li>
                            <li class="breadcrumb-item active">List</li>
                        </ol>
                    </div>
                    <h4 class="page-title">IPD Billing</h4>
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
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-th-list" aria-hidden="true"></i> IPD Billing List</h4>
                            @if(has_access('BillingController@create'))
                            <div class="pr-2">
                                <a class="btn btn-light btn-sm" href="{{ url('/ipd-billing/create') }}" role="button"><i class="fa fa-window-restore" aria-hidden="true"></i> Add New Billing</a>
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
                                    <th>Billing Number</th>
                                    <th>Date</th>
                                    <th>Patient</th>
                                    <th>Discount</th>
                                    <th>Is Paid</th>
                                    <th>Created By</th>
                                    <th>Updated By</th>
                                    <th>Status</th>
                                    <th style="width: 200px !important;">Actions</th>
                                </tr>
                                <?php $i = 1; ?>
                                @foreach($rows as $row)
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td>{{ $row->billing_number??'' }}</td>
                                        <td>{{ $row->date??'' }}</td>
                                        <td>{{ $row->getPatient->full_name??'' }}</td>
                                        <td>{{ $row->discount??'' }}</td>
                                        <td>
                                            @if($row->is_paid==1)
                                                <span class="badge badge-pill badge-success p-2">
                                                    {{'Paid'}}
                                                </span>
                                            @else
                                                <span class="badge badge-pill badge-danger p-2">
                                                    {{'Unpaid'}}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $row->getCreatedBy->full_name }} <br> <span class="badge badge-pill badge-primary">{{ $row->created_at }}</span></td>
                                        <td>{{ $row->getUpdatedBy->full_name }} <br> <span class="badge badge-pill badge-warning">{{ $row->updated_at }}</span></td>
                                        <td>
                                            @if($row->is_active==1)
                                                <span class="badge badge-pill badge-success p-2">
                                                    {{'Active'}}
                                                </span>
                                            @else
                                                <span class="badge badge-pill badge-danger p-2">
                                                    {{'Inactive'}}
                                                </span>
                                            @endif
                                        </td>
                                        <td style="width: 200px !important;">
                                            {{-- @if(has_access('IpdBillingController@show'))
                                            <a title="View" class="btn btn-outline-secondary btn-sm" href="{{ url('/ipd-billing') }}/{{ $row->id }}" role="button"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                            @endif --}}
                                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#recycle_modal_{{ $row->id }}"><i class="fa fa-eye" aria-hidden="true"></i></button>

                                            <!-- Modal -->
                                            <div id="recycle_modal_{{ $row->id }}" class="modal fade bs-example-modal-center" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                                                <div class="modal-dialog modal-dialog-centered modal-full modal-dialog-scrollable">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary">
                                                            <h3>IPD BILL DETAILS</h3>
                                                            <button type="button" class="close text-light" data-dismiss="modal" aria-hidden="true">×</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!-- Requisition Product Item List Starts Here -->
                                                            <div class="col-md-12" id="requisition_item_area">
                                                                <div class="row justify-content-between">
                                                                    <table id="product_table" class="table table-striped">
                                                                        <thead class="thead-dark">
                                                                            <tr>
                                                                                <th scope="col">Type</th>
                                                                                <th scope="col" class="col-mid">Service Code</th>
                                                                                <th scope="col">Service</th>
                                                                                <th scope="col" class="col-right">Tarrif</th>
                                                                                <th scope="col" class="col-mid">Quantity</th>
                                                                                <th scope="col" class="col-right">Sub Total</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @if (!empty($row->list['service']) && sizeof($row->list['service']) > 0)
                                                                                <tr>
                                                                                    <td class="service" colspan="6"><b class="lead font-weight-bold">Service:</b></td>
                                                                                </tr>
                                                                                @foreach ($row->list['service'] as $item)
                                                                                    <tr>
                                                                                        <td>&nbsp;</td>
                                                                                        <td class="col-mid">{{ $item['service_code'] }}</td>
                                                                                        <td>{{ $item['name'] ?? '' }}</td>
                                                                                        <td class="col-right">{{ $item['unit_price'] ?? '' }}</td>
                                                                                        <td class="col-mid">{{ $item['quantity'] ?? '' }}</td>
                                                                                        <td class="col-right">{!! number_format($item['subtotal'], 2) !!}</td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            @endif
                                                                            @if (!empty($row->list['product']) && sizeof($row->list['product']) > 0)
                                                                                <tr>
                                                                                    <td class="product" colspan="6"><b class="lead font-weight-bold">Product:</b></td>
                                                                                </tr>
                                                                                @foreach ($row->list['product'] as $item)
                                                                                    <tr>
                                                                                        <td>&nbsp;</td>
                                                                                        <td class="col-mid">{{ $item['service_code'] }}</td>
                                                                                        <td>{{ $item['name'] ?? '' }}</td>
                                                                                        <td class="col-right">{{ $item['unit_price'] ?? '' }}</td>
                                                                                        <td class="col-mid">{{ $item['quantity'] ?? '' }}</td>
                                                                                        <td class="col-right">{!! number_format($item['subtotal'], 2) !!}</td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            @endif
                                                                            <tr>
                                                                                <td colspan="4"></td>
                                                                                <td><b>Discount</b></td>
                                                                                <td class="col-right"><b>{!! number_format($row->discount ?? '00', 2) !!}</b></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td colspan="4"></td>
                                                                                <td><b>Total</b></td>
                                                                                <td class="col-right"><b>{!! number_format($row->ttl_bill, 2) !!}</b></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <!-- Requisition Product Item List Ends Here -->
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div><!-- /.modal-content -->
                                                </div><!-- /.modal-dialog -->
                                            </div>
                                            <!-- /.modal -->

                                            {{-- @if(has_access('BillingController@edit'))
                                            <a title="Update" class="btn btn-outline-primary btn-sm" href="{{ url('/ipd-billing') }}/{{ $row->id }}/edit" role="button"><i class="fa fa-edit" aria-hidden="true"></i></a>
                                            @endif --}}
                                            @if(has_access('IpdBillingController@update'))
                                            <button title="Delete" type="button" class="btn btn-outline-danger btn-sm" onclick="deleteClick({{ $row->id }})"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                            @endif
                                            <a title="Print Reciept" class="btn btn-outline-success btn-sm" href="{{ url('/ipd-billing-reciept') }}/{{ $row->id }}" target="_blank" role="button"><i class="fa fa-print" aria-hidden="true"></i></a>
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
                <div>{!! $rows->appends(\Request::except('page'))->render() !!}</div>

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
                        url: "/billing/"+id,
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
    </script>
    <style>
        .product {
            background: cyan
        }

        .service {
            background: burlywood
        }
        .col-right {
            text-align: right;
        }
        .col-mid {
            text-align: center;
        }

        .modal {
            position: fixed;
            top: 0;
            left: 25%;
            z-index: 1050;
            display: none;
            width: 60%;
            height: 100%;
            overflow: hidden;
            outline: 0;
        }
    </style>
@endsection

