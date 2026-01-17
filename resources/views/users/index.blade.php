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
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('/users') }}">Users</a></li>
                            <li class="breadcrumb-item active">List</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Users</h4>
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
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-th-list" aria-hidden="true"></i> Users List</h4>
                            @if(has_access('Auth\UsersController@create'))
                            <div class="pr-2">
                                <a class="btn btn-light btn-sm" href="{{ url('/users/create') }}" role="button"><i class="fa fa-window-restore" aria-hidden="true"></i> Create New User</a>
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
                        @if(!empty($users))
                            <table class="table table-hover table-bordered">

                                <tr>
                                    <th>#ID</th>
                                    <th colspan="2">User</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Role</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Status</th>
                                    <th style="width: 200px !important;">Actions</th>
                                </tr>
                                @php
                                    $super_users = array(1);
                                    $i = 1;
                                @endphp
                                @foreach($users as $user)
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td>
                                            <div class="text-center">
                                                @if($user->profile_image)
                                                <img style="height: 50px; width: 50px;" src="{{ url('/') }}/{{ $user->profile_image }}" class="rounded" alt="...">
                                                @else
                                                <img style="height: 50px; width: 50px;" src="/images/user.png" class="rounded" alt="...">
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $user->full_name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->mobile_number_one }}</td>
                                        <td>{{ $user->getRole->name??'' }}</td>
                                        <td>{{ $user->getDepartment->name??'' }}</td>
                                        <td>{{ $user->getDesignation->name??'' }}</td>
                                        <td>
                                            @if(has_access('Auth\UsersController@changeUserStatus'))
                                                @if(!in_array($user->getRole->role_id, $super_users))
                                                    @if($user->is_active==1)
                                                        <button type="button" class="btn btn-success btn-sm" onclick="changeUserStatus({{ $user->id }});">Deactivate</button>
                                                    @else
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="changeUserStatus({{ $user->id }});">Activate</button>
                                                    @endif
                                                @endif
                                            @endif
                                        </td>
                                        <td style="width: 200px !important;">
                                            @if(has_access('Auth\UsersController@show'))
                                            <a title="View" class="btn btn-outline-secondary btn-sm" href="{{ url('/users') }}/{{ $user->id }}" role="button"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                            @endif
                                            @if(has_access('Auth\UsersController@edit'))
                                                <a title="Update" class="btn btn-outline-primary btn-sm" href="{{ url('/users') }}/{{ $user->id }}/edit" role="button"><i class="fa fa-pencil-alt" aria-hidden="true"></i></a>
                                            @endif
                                            @if(has_access('Auth\UsersController@destroy'))
                                            <button title="Delete" type="button" class="btn btn-outline-danger btn-sm" onclick="deleteClick({{ $user->id }})"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                    <?php $i++; ?>
                                @endforeach
                            </table>
                        @endif
                    </div>
                    <!-- /.card-body -->
                </div>
                <div>{!! $users->appends(\Request::except('page'))->render() !!}</div>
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
                        url: "/admin/users/"+id,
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

        function changeUserStatus(user_id){
            Swal.fire({
                title: "Are you sure?",
                text: "You want to change user status?",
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
                        url: "/change-user-status",
                        data: {'_token': '<?= csrf_token() ?>', user_id: user_id},
                        success: function (result) {
                            Swal.fire("Congratulations!", "User status successfully updated.", "success");
                            setTimeout(function(){ window.location.reload(); }, 1000);
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel){
                    Swal.fire("Cancelled!", "Your data is not updated :)", "error");
                }
            });




            {{--var c = confirm("Do you want to change user status?");--}}
            {{--if (c === true) {--}}
            {{--    $.ajaxSetup({--}}
            {{--        headers: {--}}
            {{--            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
            {{--        }--}}
            {{--    });--}}
            {{--    $.ajax({--}}
            {{--        type: "POST",--}}
            {{--        url: "{{ url('change-user-status') }}",--}}
            {{--        data: {user_id: user_id},--}}
            {{--        success: function( data ) {--}}
            {{--            var dataArray = data.data;--}}
            {{--            if(dataArray){--}}
            {{--                alert('User status successfully updated');--}}
            {{--                setTimeout(function(){ window.location.reload(); }, 500);--}}
            {{--            } else {--}}
            {{--                alert('Failed to update User status. Please try again !!');--}}
            {{--            }--}}
            {{--        }--}}
            {{--    });--}}
            {{--}--}}
        }
    </script>

@endsection

