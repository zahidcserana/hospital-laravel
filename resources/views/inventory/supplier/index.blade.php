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
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('/supplier') }}">Supplier</a></li>
                            <li class="breadcrumb-item active">List</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Supplier</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
    </div> <!-- container -->
    <div class="container-fluid">
        <!-- CRUD Messages -->
        @include('layouts.msg')
        <!-- Main row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <div class="row">
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-th-list" aria-hidden="true"></i> Supplier List</h4>
                            @if(has_access('SupplierController@create'))
                            <div class="pr-2">
                                <a class="btn btn-light btn-sm" href="{{ url('/supplier/create') }}" role="button"><i class="fa fa-window-restore" aria-hidden="true"></i> Create New Supplier</a>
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
                                    <th>Code</th>
                                    <th>Supplier Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Division</th>
                                    <th>District</th>
                                    <th>Upazila</th>
                                    <th>Postal Code</th>
                                    <th>Address</th>
                                    <th>Created By</th>
                                    <th>Updated By</th>
                                    <th>Status</th>
                                    <th style="width: 200px !important;">Actions</th>
                                </tr>
                                <?php $i = 1; ?>
                                @foreach($rows as $row)
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td>{{ $row->code }}</td>
                                        <td>{{ $row->name }}</td>
                                        <td>{{ $row->email }}</td>
                                        <td>{{ $row->mobile }}</td>
                                        <td>{{ $row->getDivision->name??'' }}</td>
                                        <td>{{ $row->getDistrict->name??'' }}</td>
                                        <td>{{ $row->getUpazila->name??'' }}</td>
                                        <td>{{ $row->postal_code }}</td>
                                        <td>{{ $row->address }}</td>
                                        <td>{{ $row->getCreatedBy->full_name }} <br> <span class="badge badge-pill badge-primary">{{ $row->created_at }}</span></td>
                                        <td>{{ $row->getUpdatedBy->full_name }} <br> <span class="badge badge-pill badge-warning">{{ $row->updated_at }}</span></td>
                                        <td>
                                            @if(has_access('SupplierController@changeSupplierStatus'))
                                                @if($row->is_active==1)
                                                    <button type="button" class="btn btn-success btn-sm" onclick="changeSupplierStatus({{ $row->id }});">Deactivate</button>
                                                @else
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="changeSupplierStatus({{ $row->id }});">Activate</button>
                                                @endif
                                            @endif
                                        </td>
                                        <td style="width: 200px !important;">
                                            @if(has_access('SupplierController@show'))
                                            <a title="View" class="btn btn-outline-secondary btn-sm" href="{{ url('/supplier') }}/{{ $row->id }}" role="button"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                            @endif
                                            @if(has_access('SupplierController@edit'))
                                            <a title="Update" class="btn btn-outline-primary btn-sm" href="{{ url('/supplier') }}/{{ $row->id }}/edit" role="button"><i class="fa fa-pencil-alt" aria-hidden="true"></i></a>
                                            @endif
                                            @if(has_access('SupplierController@destroy'))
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
                        url: "/supplier/"+id,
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

        function changeSupplierStatus(supplier_id){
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
                        url: "/change-supplier-status",
                        data: {'_token': '<?= csrf_token() ?>', supplier_id: supplier_id},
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
