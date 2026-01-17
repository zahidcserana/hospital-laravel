@extends('layouts.master')
@section('css')
    <!-- Plugins css -->
    <link href="{{ URL::asset('assets/libs/flatpickr/flatpickr.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/clockpicker/clockpicker.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css" />
    <style type="text/css">
        .nav-pills .nav-link.active, .nav-pills .show > .nav-link {
            background-color: #99CC64 !important;
            color: #2c3e50 !important;
        }
    </style>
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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Opd</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/doctor') }}">Doctor</a></li>
                        <li class="breadcrumb-item active">Add New Doctor</li>
                    </ol>
                </div>
                <h4 class="page-title">Doctor</h4>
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
        <div class="col-sm-12 col-xs-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <div class="row">
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Add New Doctor</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form id="patientDetailsForm" method="POST" action="{{ url('doctor') }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf

                        <input id="new_doctor_serial" name="new_doctor_serial" value="{{ $new_doctor_serial }}" type="hidden">

                        <div class="row bg-light p-3 rounded">
                            <div class="form-group col-md-3">
                                <label for="doctor_number">Doctor ID <span class="text-danger">*</span></label>

                                <input id="doctor_number" type="text" placeholder="Doctor ID *" class="form-control{{ $errors->has('doctor_number') ? ' is-invalid' : '' }}" name="doctor_number" value="{{ old('doctor_number', 'DR'.sprintf("%05d", $new_doctor_serial)) }}" required autofocus autocomplete="off" readonly>

                                @if ($errors->has('doctor_number'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('doctor_number') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="speciality_id">Speciality <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <select class="form-control {{ $errors->has('speciality_id') ? ' is-invalid' : '' }}" id="speciality_id" name="speciality_id" required autofocus autocomplete="off" data-toggle="select2">
                                        <option value="">Select Speciality *</option>
                                        @foreach($specialities as $speciality)
                                            <option <?php if(old('speciality_id')==$speciality->id){echo 'selected';};?> value="{{ $speciality->id }}">
                                                {{ $speciality->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @if ($errors->has('speciality_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('speciality_id') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="full_name">Full Name <span class="text-danger">*</span></label>

                                <input id="full_name" type="text" placeholder="Patient Full Name *" class="form-control{{ $errors->has('full_name') ? ' is-invalid' : '' }}" name="full_name" value="{{ old('full_name') }}" required autofocus autocomplete="off">

                                @if ($errors->has('full_name'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('full_name') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="father_name">Father's Name <span class="text-danger">*</span></label>

                                <input id="father_name" type="text" placeholder="Father's Name *" class="form-control{{ $errors->has('father_name') ? ' is-invalid' : '' }}" name="father_name" value="{{ old('father_name') }}" required autofocus autocomplete="off">

                                @if ($errors->has('father_name'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('father_name') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="mother_name">Mother's Name <span class="text-danger">*</span></label>

                                <input id="mother_name" type="text" placeholder="Mother's Name *" class="form-control{{ $errors->has('mother_name') ? ' is-invalid' : '' }}" name="mother_name" value="{{ old('mother_name') }}" required autofocus autocomplete="off">

                                @if ($errors->has('mother_name'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('mother_name') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="mobile_number">Mobile Number <span class="text-danger">*</span></label>

                                <input id="mobile_number" placeholder="Mobile Number *" type="text" class="form-control{{ $errors->has('mobile_number') ? ' is-invalid' : '' }}" name="mobile_number" value="{{ old('mobile_number') }}" required autofocus autocomplete="off">

                                @if ($errors->has('mobile_number'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('mobile_number') }}</strong>
                                                </span>
                                @endif

                                @if(session('invalidMobileNumber'))
                                    <span style="color: red">
                                                    <strong>{{ session('invalidMobileNumber') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="name">Email <span class="text-danger">*</span></label>

                                <input id="email" type="email" placeholder="Email *" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autocomplete="off">

                                @if ($errors->has('email'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="date_of_birth">Date Of Birth <span class="text-danger">*</span></label>

                                <input id="basic-datepicker" type="text" placeholder="yyyy-mm-dd *" class="form-control {{ $errors->has('date_of_birth') ? ' is-invalid' : '' }}" name="date_of_birth" value="{{ old('date_of_birth') }}" required autocomplete="off">

                                @if ($errors->has('date_of_birth'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('date_of_birth') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="age">Age <span class="text-danger">*</span></label>

                                <input id="age" type="number" placeholder="Age *" min="0" max="100" class="form-control{{ $errors->has('age') ? ' is-invalid' : '' }}" name="age" value="{{ old('age') }}" required autocomplete="off" readonly>

                                @if ($errors->has('age'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('age') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="gender">Gender <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <select class="form-control {{ $errors->has('gender') ? ' is-invalid' : '' }}" id="gender" name="gender" required autofocus autocomplete="off" data-toggle="select2">
                                        <option value="">Select Gender *</option>
                                        <option <?php if(old('gender')=='male'){echo 'selected';};?> value="male">Male</option>
                                        <option <?php if(old('gender')=='female'){echo 'selected';};?> value="female">Female</option>
                                        <option <?php if(old('gender')=='other'){echo 'selected';};?> value="other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group col-md-3">
                                <label for="blood_group">Blood Group <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <select class="form-control {{ $errors->has('blood_group') ? ' is-invalid' : '' }}" id="blood_group" name="blood_group" required autofocus autocomplete="off" data-toggle="select2">
                                        <option value="">Select Blood Group *</option>
                                        <option <?php if(old('blood_group')=='a_positive'){echo 'selected';};?> value="a_positive">A <sup>(+)</sup></option>
                                        <option <?php if(old('blood_group')=='b_positive'){echo 'selected';};?> value="b_positive">B <sup>(+)</sup></option>
                                        <option <?php if(old('blood_group')=='ab_positive'){echo 'selected';};?> value="ab_positive">AB <sup>(+)</sup></option>
                                        <option <?php if(old('blood_group')=='a_negative'){echo 'selected';};?> value="a_negative">A <sup>(-)</sup></option>
                                        <option <?php if(old('blood_group')=='o_negative'){echo 'selected';};?> value="o_negative">O <sup>(-)</sup></option>
                                        <option <?php if(old('blood_group')=='b_negative'){echo 'selected';};?> value="b_negative">B <sup>(-)</sup></option>
                                        <option <?php if(old('blood_group')=='ab_negative'){echo 'selected';};?> value="ab_negative">AB <sup>(-)</sup></option>
                                    </select>
                                </div>

                                @if ($errors->has('blood_group'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('blood_group') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="marital_status">Marital Status <span class="text-danger">*</span></label><br>

                                <select class="form-control {{ $errors->has('marital_status') ? ' is-invalid' : '' }}" id="marital_status" name="marital_status" required autofocus autocomplete="off" data-toggle="select2">
                                    <option value="">Select Marital Status *</option>
                                    <option <?php if(old('marital_status')=='married'){echo 'selected';};?> value="married">Married</option>
                                    <option <?php if(old('marital_status')=='unmarried'){echo 'selected';};?> value="unmarried">Unmarried</option>
                                    <option <?php if(old('marital_status')=='divorced'){echo 'selected';};?> value="divorced">Divorced</option>
                                </select>

                                @if ($errors->has('marital_status'))
                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $errors->first('marital_status') }}</strong>
                                                    </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="birth_country">Birth Country <span class="text-danger">*</span></label>

                                <input id="birth_country" type="text" placeholder="Birth Country *" class="form-control{{ $errors->has('birth_country') ? ' is-invalid' : '' }}" name="birth_country" value="{{ old('birth_country') }}" required autofocus autocomplete="off">

                                @if ($errors->has('birth_country'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('birth_country') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="country">Country <span class="text-danger">*</span></label>

                                <input id="country" type="text" placeholder="Country *" class="form-control{{ $errors->has('country') ? ' is-invalid' : '' }}" name="country" value="{{ old('country') }}" required autofocus autocomplete="off">

                                @if ($errors->has('country'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('country') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="nationality">Nationality <span class="text-danger">*</span></label>

                                <input id="nationality" type="text" placeholder="Nationality *" class="form-control{{ $errors->has('nationality') ? ' is-invalid' : '' }}" name="nationality" value="{{ old('nationality') }}" required autofocus autocomplete="off">

                                @if ($errors->has('nationality'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('nationality') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="name">Division <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <select class="form-control {{ $errors->has('division_id') ? ' is-invalid' : '' }}" id="division_id" name="division_id" required autofocus autocomplete="off" data-toggle="select2">
                                        <option value="">Select Division *</option>
                                        @foreach($divisions as $division)
                                            <option <?php if(old('division_id')==$division->division_id){echo 'selected';};?> value="{{ $division->division_id }}">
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

                            <div class="form-group col-md-3">
                                <label for="name">District <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <select class="form-control{{ $errors->has('district_id') ? ' is-invalid' : '' }}" id="district_id" name="district_id" district_id="{{old('district_id')}}" required autofocus autocomplete="off" data-toggle="select2">
                                        <option value="">Select District *</option>
                                    </select>
                                </div>

                                @if ($errors->has('district_id'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('district_id') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="name">Upazila <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <select class="form-control{{ $errors->has('upazila_id') ? ' is-invalid' : '' }}" id="upazila_id" name="upazila_id" upazila_id="{{old('upazila_id')}}" required autofocus autocomplete="off" data-toggle="select2">
                                        <option value="554">Select Upazila *</option>
                                    </select>
                                </div>

                                @if ($errors->has('upazila_id'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('upazila_id') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="postal_code">Postal Code <span class="text-danger">*</span></label>

                                <input id="postal_code" type="text" placeholder="Postal Code *" class="form-control{{ $errors->has('postal_code') ? ' is-invalid' : '' }}" name="postal_code" value="{{ old('postal_code') }}" required autofocus autocomplete="off">

                                @if ($errors->has('postal_code'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('postal_code') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="name">Address <span class="text-danger">*</span></label>

                                <textarea class="form-control" id="address"
                                          name="address" rows="3"
                                          placeholder="Address *" required>{{old('address')}}</textarea>

                                @if ($errors->has('address'))
                                    <span class="text-danger" role="alert">
                                                     <strong>{{ $errors->first('address') }}</strong>
                                                 </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="nid">NID <span class="text-danger">*</span></label>

                                <input id="nid" type="text" placeholder="NID *" class="form-control{{ $errors->has('nid') ? ' is-invalid' : '' }}" name="nid" value="{{ old('nid') }}" required autofocus autocomplete="off">

                                @if ($errors->has('nid'))
                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('nid') }}</strong>
                                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="religion">Religion <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <select class="form-control {{ $errors->has('religion') ? ' is-invalid' : '' }}" id="religion" name="religion" required autofocus autocomplete="off" data-toggle="select2">
                                        <option value="">Select Religion *</option>
                                        <option <?php if(old('religion')=='islam'){echo 'selected';};?> value="islam">Islam</option>
                                        <option <?php if(old('religion')=='hindu'){echo 'selected';};?> value="hindu">Hindu</option>
                                        <option <?php if(old('religion')=='christian'){echo 'selected';};?> value="christian">Christian</option>
                                        <option <?php if(old('religion')=='buddhist'){echo 'selected';};?> value="buddhist">Buddhist</option>
                                        <option <?php if(old('religion')=='other'){echo 'selected';};?> value="other">Other</option>
                                    </select>
                                </div>

                                @if ($errors->has('religion'))
                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $errors->first('religion') }}</strong>
                                                    </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="password">Password <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <input id="password" type="password" placeholder="Password *" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" value="{{ old('password') }}" name="password" required autocomplete="off">
                                </div>

                                @if ($errors->has('password'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="password-confirm">Confirm Password <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <input id="password-confirm" type="password" placeholder="Confirm Password *" class="form-control" value="{{ old('password') }}" name="password_confirmation" required autocomplete="off">
                                </div>
                            </div>

                            <div class="form-group col-md-3">
                                <label for="department_id">Department <span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select class="form-control select2{{ $errors->has('department_id') ? ' is-invalid' : '' }}" id="department_id" name="department_id" required autofocus autocomplete="off">
                                        <option value=''>Select Department *</option>
                                        @foreach($departments as $department)
                                            <option @php if(old('department_id')==$department->id){echo 'selected';};@endphp value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if ($errors->has('department_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('department_id') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="designation_id">Designation <span class="text-danger">*</span></label>

                                <div class="form-group">
                                    <select class="form-control select2{{ $errors->has('designation_id') ? ' is-invalid' : '' }}" id="designation_id" name="designation_id" required autofocus autocomplete="off">
                                        <option value=''>Select Designation *</option>
                                        @foreach($designations as $designation)
                                            <option @php if(old('designation_id')==$designation->id){echo 'selected';};@endphp value="{{ $designation->id }}">{{ $designation->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if ($errors->has('designation_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('designation_id') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <div class="row">
                                    <div class="form-group col-md-8">
                                        <label for="profile_image">Profile Image <span class="text-danger">*</span></label>

                                        <input type="file" class="form-control-file" id="profile_image" name="profile_image" value="{{ old('profile_image') }}" style="display: inline-block;">

                                        @if ($errors->has('profile_image'))
                                            <span class="text-danger" role="alert">
                                                            <strong>{{ $errors->first('profile_image') }}</strong>
                                                        </span>
                                        @endif
                                    </div>
                                    <div class="form-group col-md-4">
                                        <img id="output_image" src="https://place-hold.it/80x80" style="height: 80px; width: 80px; display: inline-block;" class="rounded border border-dark"/>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group col-md-12 mt-2 text-right">
                                <button type="submit" class="btn btn-primary" id="btnSubmit">
                                    <i class="fa fa-save" aria-hidden="true"></i> Save
                                </button>
                            </div>
                        </div> <!-- end row -->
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
    <!-- Plugins js-->
    <script src="{{ URL::asset('assets/libs/twitter-bootstrap-wizard/twitter-bootstrap-wizard.min.js')}}"></script>

    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/form-wizard.init.js')}}"></script>
@endsection
@section('script-bottom')
    <!-- Page script -->
    <script type="text/javascript">
        $(function() {
            /*
            *  prevent multiple form submit date_of_birth
            */

            $("#btnSubmit").on('click', function (event) {
                event.preventDefault();
                var el = $(this);
                el.prop('disabled', true);
                $('#patientDetailsForm').submit();
                setTimeout(function(){el.prop('disabled', false); }, 3000);
            });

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







