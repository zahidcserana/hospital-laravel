@extends('layouts.master')
@section('css')
    <!-- Plugins css -->
    <link href="{{ URL::asset('assets/libs/flatpickr/flatpickr.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/clockpicker/clockpicker.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css" />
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
                            <li class="breadcrumb-item active">Edit</li>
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
                    <h3 class="card-title text-light"><i class="fa fa-pencil-square" aria-hidden="true"></i> Edit User</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ url('users') }}/{{ $user->id }}" enctype="multipart/form-data" autocomplete="off" onsubmit="return formSubmit(this);">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">
                        <div class="form-group row">
                            <label for="user_name" class="col-md-4 col-form-label text-md-right">User Name <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="user_name" type="text" placeholder="User Name *" class="form-control{{ $errors->has('user_name') ? ' is-invalid' : '' }}" name="user_name" value="{{ old('user_name', $user->user_name) }}" required autofocus autocomplete="off">

                                @if ($errors->has('user_name'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('user_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="full_name" class="col-md-4 col-form-label text-md-right">Full Name <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="full_name" type="text" placeholder="Full Name *" class="form-control{{ $errors->has('full_name') ? ' is-invalid' : '' }}" name="full_name" value="{{ old('full_name', $user->full_name) }}" required autofocus autocomplete="off">

                                @if ($errors->has('full_name'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('full_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">Email <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email', $user->email) }}" required autocomplete="off">

                                @if ($errors->has('email'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="mobile_number_one" class="col-md-4 col-form-label text-md-right">Mobile Number One <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="mobile_number_one" placeholder="Mobile Number One *" type="text" class="form-control{{ $errors->has('mobile_number_one') ? ' is-invalid' : '' }}" name="mobile_number_one" value="{{ old('mobile_number_one',$user->mobile_number_one) }}" required autofocus autocomplete="off">

                                @if ($errors->has('mobile_number_one'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('mobile_number_one') }}</strong>
                                    </span>
                                @endif

                                @if(session('invalidMobileNumber'))
                                    <span style="color: red">
                                        <strong>{{ session('invalidMobileNumber') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="mobile_number_two" class="col-md-4 col-form-label text-md-right">Mobile Number Two <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="mobile_number_two" placeholder="Mobile Number Two *" type="text" class="form-control{{ $errors->has('mobile_number_two') ? ' is-invalid' : '' }}" name="mobile_number_two" value="{{ old('mobile_number_two',$user->mobile_number_two) }}" required autofocus autocomplete="off">

                                @if ($errors->has('mobile_number_two'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('mobile_number_two') }}</strong>
                                    </span>
                                @endif

                                @if(session('invalidMobileNumber'))
                                    <span style="color: red">
                                        <strong>{{ session('invalidMobileNumber') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="date_of_birth" class="col-md-4 col-form-label text-md-right">DOB <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input id="basic-datepicker" type="text" placeholder="yyyy-mm-dd *" class="form-control {{ $errors->has('date_of_birth') ? ' is-invalid' : '' }}" name="date_of_birth" value="{{ old('date_of_birth',$user->date_of_birth) }}" required autocomplete="off">

                                @if ($errors->has('date_of_birth'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('date_of_birth') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="age" class="col-md-4 col-form-label text-md-right">Age <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <input readonly id="age" type="number" placeholder="Age *" min="0" max="100" class="form-control{{ $errors->has('age') ? ' is-invalid' : '' }}" name="age" value="{{ old('age',$user->age) }}" required autocomplete="off">

                                @if ($errors->has('age'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('age') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="gender" class="col-md-4 col-form-label text-md-right">Gender <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="exampleRadios1" <?php if(old('gender',$user->gender)=='male'){echo 'checked';} ?> value="male" >
                                    <label class="form-check-label" for="exampleRadios1">
                                        Male
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php if(old('gender',$user->gender)=='female'){echo 'checked';} ?> id="exampleRadios2" value="female">
                                    <label class="form-check-label" for="exampleRadios2">
                                        Female
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="exampleRadios2" value="other" <?php if(old('gender',$user->gender)=='other'){echo 'checked';} ?>>
                                    <label class="form-check-label" for="exampleRadios2">
                                        Other
                                    </label>
                                </div>
                                @if ($errors->has('gender'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('gender') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="branch_id" class="col-md-4 col-form-label text-md-right">Branch <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <select class="w-100 form-control select2{{ $errors->has('branch_id') ? ' is-invalid' : '' }}" id="branch_id" name="branch_id" required autofocus autocomplete="off">
                                    <option value=''>Select Branch *</option>
                                    @foreach($branches as $branch)
                                        <option <?php if(old('branch_id',$user->branch_id)==$branch->id){echo 'selected';};?> value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>

                                @if ($errors->has('branch_id'))
                                    <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('branch_id') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="department_id" class="col-md-4 col-form-label text-md-right">Department <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control select2{{ $errors->has('department_id') ? ' is-invalid' : '' }}" id="department_id" name="department_id" required autofocus autocomplete="off">
                                        <option value=''>Select Department *</option>
                                        @foreach($departments as $department)
                                            <option @php if(old('department_id',$user->department_id)==$department->id){echo 'selected';};@endphp value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if ($errors->has('department_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('department_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="designation_id" class="col-md-4 col-form-label text-md-right">Designation <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control select2{{ $errors->has('designation_id') ? ' is-invalid' : '' }}" id="designation_id" name="designation_id" required autofocus autocomplete="off">
                                        <option value=''>Select Designation *</option>
                                        @foreach($designations as $designation)
                                            <option @php if(old('designation_id',$user->designation_id)==$designation->id){echo 'selected';};@endphp value="{{ $designation->id }}">{{ $designation->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if ($errors->has('designation_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('designation_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>`

                        <div class="form-group row">
                            <label for="role_id" class="col-md-4 col-form-label text-md-right">Role <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control select2{{ $errors->has('role_id') ? ' is-invalid' : '' }}" id="role_id" name="role_id">
                                        <option value="">Select User Role</option>
                                    @foreach($roles as $role)
                                            <option <?php if($user->role_id==$role->role_id){echo 'selected';};?> value="{{ $role->role_id }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if ($errors->has('role_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('role_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="division_id" class="col-md-4 col-form-label text-md-right">Division <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control {{ $errors->has('division_id') ? ' is-invalid' : '' }}" id="division_id" name="division_id" required autofocus autocomplete="off">
                                        <option value="">Select Division *</option>
                                        @foreach($divisions as $division)
                                            <option <?php if(old('division_id',$user->division_id)==$division->division_id){echo 'selected';};?> value="{{ $division->division_id }}">
                                                {{ $division->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @if ($errors->has('division_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('division_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="district_id" class="col-md-4 col-form-label text-md-right">District <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control{{ $errors->has('district_id') ? ' is-invalid' : '' }}" id="district_id" name="district_id" district_id="{{old('district_id',$user->district_id)}}" required autofocus autocomplete="off">
                                        <option value="">Select District *</option>
                                    </select>
                                </div>

                                @if ($errors->has('district_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('district_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="upazilla_id" class="col-md-4 col-form-label text-md-right">Upazila <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <select class="form-control{{ $errors->has('upazila_id') ? ' is-invalid' : '' }}" id="upazila_id" name="upazila_id" upazila_id="{{old('upazila_id',$user->upazila_id)}}" required autofocus autocomplete="off">
                                        <option value="554">Select Upazila *</option>
                                    </select>
                                </div>

                                @if ($errors->has('upazila_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('upazila_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="address_line_one" class="col-md-4 col-form-label text-md-right">Address Line One <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <textarea class="form-control" id="address_line_one"
                                          name="address_line_one" rows="3"
                                          placeholder="Address Line One *" required>{{old('address_line_one',$user->address_line_one)}}</textarea>
                                <span class="text-danger" id="address_line_oneError" role="alert"></span>
                                @if ($errors->has('address_line_one'))
                                    <span class="text-danger" role="alert">
                                         <strong>{{ $errors->first('address_line_one') }}</strong>
                                     </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="address_line_two" class="col-md-4 col-form-label text-md-right">Address Line Two <span class="text-danger">*</span></label>

                            <div class="col-md-6">
                                <textarea class="form-control" id="address_line_two"
                                          name="address_line_two" rows="3"
                                          placeholder="address_line_two *" required>{{old('address_line_two',$user->address_line_two)}}</textarea>
                                <span class="text-danger" id="address_line_twoError" role="alert"></span>
                                @if ($errors->has('address_line_two'))
                                    <span class="text-danger" role="alert">
                                         <strong>{{ $errors->first('address_line_two') }}</strong>
                                     </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="profile_image" class="col-md-4 col-form-label text-md-right">Profile Image</label>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <input type="file" class="form-control-file" id="profile_image" name="profile_image" value="">
                                    <input type="hidden" class="form-control-file" id="old_profile_image" name="old_profile_image" value="{{ $user->profile_image }}">
                                </div>
                                @if ($errors->has('profile_image'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('profile_image') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-2">
                                <img id="output_image" <?php if(empty($user->profile_image)){ ?> src="https://place-hold.it/80x80" <?php } else { ?> src="{{ url('/') }}/{{ $user->profile_image }}" <?php } ?> style="height: 80px; width: 80px;"/>
                            </div>
                        </div>
                        @if(has_access('Auth\UsersController@update'))
                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary" id="formSubmit">
                                    <i class="fa fa-floppy-o" aria-hidden="true"></i> Update
                                </button>
                            </div>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
    <!-- /.row (main row) -->
</div><!-- /.container-fluid -->
@endsection
@section('script')
    <!-- Plugins js-->
    <script src="{{ URL::asset('assets/libs/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{ URL::asset('assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.js')}}"></script>
    <script src="{{ URL::asset('assets/libs/clockpicker/clockpicker.min.js')}}"></script>
    <script src="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/form-pickers.init.js')}}"></script>
@endsection
@section('script-bottom')
    <!-- Page script -->
<script type="text/javascript">

    /*
     *  prevent multiple form submit
     */
    function formSubmit(form)
    {
        $('#formSubmit').prop('disabled', true);
        return true;
    }

    $(function() {
        $("input[name='date_of_birth']").on("change",function(){
            var selected = $(this).val();
            dob = new Date(selected);
            var today = new Date();
            var age = Math.floor((today-dob) / (365.25 * 24 * 60 * 60 * 1000));
            $('#age').val(age);
        });

        $('#profile_image').on('change', function (e) {
            var reader = new FileReader();
            reader.onload = function()
            {
                var output = document.getElementById('output_image');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        });

        $(window).on('load', function() {
            var division_id = $('#division_id option:selected').val();
            var district_id = $("#district_id").attr("district_id");

            getDistricts(division_id, district_id);
            var upazila_id = $("#upazila_id").attr("upazila_id");

            getUpazilas(district_id, upazila_id);
        });

        //Ajax functions for loading location datas
        $('#division_id').on('change', function (e) {
            var division_id = this.value;
            getDistricts(division_id);
        });

        $('#district_id').on('change', function (e) {
            var district_id = this.value;
            getUpazilas(district_id);
        });


    });

    function getUpazilas(district_id,upazila_id='') {
        $('#upazila_id').empty().data('options');
        $('#upazila_id').append('<option value="">Select Upazila *</option>');

        $.ajax({
            type: "GET",
            url: "{{ url('get-upazilas') }}",
            data: {district_id: district_id},
            success: function( data ) {
                $.each(data.data, function (index, value) {
                    $('#upazila_id').append('<option value="'+value.upazila_id+'">'+value.name+'</option>');
                    if(upazila_id){
                        $('#upazila_id  option[value="'+upazila_id+'"]').attr('selected', true);
                    }
                });
            }
        });
    }

    function getDistricts(division_id,district_id='') {
        $('#district_id').empty().data('options');
        $('#district_id').append('<option value="">Select District *</option>');
        $('#upazila_id').empty().data('options');
        $('#upazila_id').append('<option value="">Select Upazila *</option>');

        $.ajax({
            type: "GET",
            url: "{{ url('get-districts') }}",
            data: {division_id: division_id},
            success: function( data ) {
                $.each(data.data, function (index, value) {
                    $('#district_id').append('<option value="'+value.district_id+'">'+value.name+'</option>');
                    if(district_id){
                        $('#district_id  option[value="'+district_id+'"]').attr('selected', true);
                    }
                });
            }
        });
    }
</script>
@endsection






