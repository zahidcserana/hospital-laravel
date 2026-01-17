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
                            <li class="breadcrumb-item"><a href="{{ url('/procurement-issue-note') }}">Procurement Issue Note</a></li>
                            <li class="breadcrumb-item active">List</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Procurement Issue Note</h4>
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
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-th-list" aria-hidden="true"></i> Procurement Issue Note List</h4>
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
                                    <th>Procurement Status</th>
                                    <th>Procurement Type</th>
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
                                        <td>
                                            @if($row->status==0)
                                                <span class="badge badge-pill badge-danger p-2">
                                                {{'Pending Evaluation'}}
                                                </span>
                                            @elseif($row->status==1)
                                                <span class="badge badge-pill badge-warning p-2">
                                                {{'Under Procurement'}}
                                                </span>
                                            @elseif($row->status==2)
                                                <span class="badge badge-pill badge-success p-2">
                                                {{'Procurement Complete'}}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($row->has_local_purchase==1)
                                                <span class="badge badge-pill badge-info p-2">
                                                    {{'To Be Procured Locally'}}
                                                </span>
                                            @else
                                                <span class="badge badge-pill badge-success p-2">
                                                    {{'To Be Procured By H/O'}}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $row->getCreatedBy->full_name }} <br> <span class="badge badge-pill badge-primary">{{ $row->created_at }}</span></td>
                                        <td>{{ $row->getUpdatedBy->full_name }} <br> <span class="badge badge-pill badge-warning">{{ $row->updated_at }}</span></td>
                                        <td style="width: 200px !important;">
                                            @if(has_access('ProcurementIssueNoteController@show'))
                                            <a title="View" class="btn btn-outline-secondary btn-sm" href="{{ url('/procurement-issue-note') }}/{{ $row->id }}" role="button"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                            @endif
                                            @if(has_access('GoodsReceiveNoteController@create'))
                                                @if($row->status==2)
                                                <a title="Goods Recieve Note" class="btn btn-outline-success btn-sm" href="{{ url('/goods-recieve-note') }}/create/{{ $row->id }}" role="button"><i class="fa fa-plus" aria-hidden="true"></i></a>
                                                @endif
                                            @endif
                                            @if(has_access('ProcurementIssueNoteController@updateProcurementStatus'))
                                                <div class="btn-group" title="Change Procurement Status">
                                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-pencil-alt" aria-hidden="true"></i> <i class="mdi mdi-chevron-down"></i></button>
                                                    <div class="dropdown-menu">
                                                        <button type="button" class="dropdown-item" onclick="changeProcurementStatus({{ $row->id }}, {{'1'}})">Under Procurement</button>
                                                        <button type="button" class="dropdown-item" onclick="changeProcurementStatus({{ $row->id }}, {{'2'}})">Procurement Complete</button>
                                                    </div>
                                                </div>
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
                        url: "/procurement-issue-note/change-procurement-status",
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
