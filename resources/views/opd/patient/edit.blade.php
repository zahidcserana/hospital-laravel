@extends('layouts.master')
@section('css')
    <!-- Select 2 Plugin-->
    <link href="{{ URL::asset('assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />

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
                        <li class="breadcrumb-item"><a href="{{ url('/patient') }}">Patient</a></li>
                        <li class="breadcrumb-item active">Edit Patient</li>
                    </ol>
                </div>
                <h4 class="page-title">Patient</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-user-astronaut" aria-hidden="true"></i> #{{$row->patient_number}} - {{$row->full_name}}</h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="border border-secondary p-4 rounded-lg row justify-content-between bg-soft-dark">
                        <div id="btnwizard" style="width: 100%;">
                            <ul class="nav nav-pills bg-light nav-justified form-wizard-header">
                                <li class="nav-item">
                                    <a href="#tab11" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                        <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                        <span class="d-none d-sm-inline">Patient Details</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tab21" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                        <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                        <span class="d-none d-sm-inline">Visits</span>
                                    </a>
                                </li>
                                @php /* <li class="nav-item">
                                    <a href="#tab31" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                        <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                        <span class="d-none d-sm-inline">Past History</span>
                                    </a>
                                </li> */ @endphp
                                <li class="nav-item">
                                    <a href="#tab41" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                        <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                        <span class="d-none d-sm-inline">Clinical Evaluation</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tab51" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                        <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                        <span class="d-none d-sm-inline">Tests</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tab61" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                        <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                        <span class="d-none d-sm-inline">Diagnosis</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tab71" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                        <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                        <span class="d-none d-sm-inline">Prescription</span>
                                    </a>
                                </li>
                                @php /* <li class="nav-item">
                                    <a href="#tab81" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                        <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                        <span class="d-none d-sm-inline">Report</span>
                                    </a>
                                </li> */ @endphp
                            </ul>

                            <div class="tab-content mb-0 b-0">
                                <!-- Patient Details -->
                                <div class="tab-pane fade" id="tab11">
                                    <form id="patientDetailsForm" method="POST" action="{{ url('patient') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">

                                        @csrf

                                        <input name="_method" type="hidden" value="PUT">

                                        <div class="row bg-light p-3 rounded">
                                            <div class="form-group col-md-3">
                                                <label for="patient_number">Patient UMR <span class="text-danger">*</span></label>

                                                <input id="patient_number" type="text" placeholder="Patient UMR *" class="form-control{{ $errors->has('patient_number') ? ' is-invalid' : '' }}" name="patient_number" value="{{ old('patient_number', $row->patient_number) }}" required autofocus autocomplete="off" readonly>

                                                @if ($errors->has('patient_number'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('patient_number') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="full_name">Full Name <span class="text-danger">*</span></label>

                                                <input id="full_name" type="text" placeholder="Patient Full Name *" class="form-control{{ $errors->has('full_name') ? ' is-invalid' : '' }}" name="full_name" value="{{ old('full_name', $row->full_name) }}" required autofocus autocomplete="off">

                                                @if ($errors->has('full_name'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('full_name') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="father_name">Father's Name <span class="text-danger">*</span></label>

                                                <input id="father_name" type="text" placeholder="Father's Name *" class="form-control{{ $errors->has('father_name') ? ' is-invalid' : '' }}" name="father_name" value="{{ old('father_name', $row->father_name) }}" required autofocus autocomplete="off">

                                                @if ($errors->has('father_name'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('father_name') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="mother_name">Mother's Name <span class="text-danger">*</span></label>

                                                <input id="mother_name" type="text" placeholder="Mother's Name *" class="form-control{{ $errors->has('mother_name') ? ' is-invalid' : '' }}" name="mother_name" value="{{ old('mother_name', $row->mother_name) }}" required autofocus autocomplete="off">

                                                @if ($errors->has('mother_name'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('mother_name') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="mobile_number">Mobile Number <span class="text-danger">*</span></label>

                                                <input id="mobile_number" placeholder="Mobile Number *" type="text" class="form-control{{ $errors->has('mobile_number') ? ' is-invalid' : '' }}" name="mobile_number" value="{{ old('mobile_number', $row->mobile_number) }}" required autofocus autocomplete="off">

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

                                                <input id="email" type="email" placeholder="Email *" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email', $row->email) }}" required autocomplete="off">

                                                @if ($errors->has('email'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="date_of_birth">Date Of Birth <span class="text-danger">*</span></label>

                                                <input id="basic-datepicker" type="text" placeholder="yyyy-mm-dd *" class="form-control {{ $errors->has('date_of_birth') ? ' is-invalid' : '' }}" name="date_of_birth" value="{{ old('date_of_birth', $row->date_of_birth) }}" required autocomplete="off">

                                                @if ($errors->has('date_of_birth'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('date_of_birth') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="age">Age <span class="text-danger">*</span></label>

                                                <input id="age" type="number" placeholder="Age *" min="0" max="100" class="form-control{{ $errors->has('age') ? ' is-invalid' : '' }}" name="age" value="{{ old('age', $row->age) }}" required autocomplete="off" readonly>

                                                @if ($errors->has('age'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('age') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="gender">Gender <span class="text-danger">*</span></label>

                                                <div class="form-group">
                                                    <select style="width: 100% !important;" class="form-control {{ $errors->has('gender') ? ' is-invalid' : '' }}" id="gender" name="gender" required autofocus autocomplete="off" data-toggle="select2">
                                                        <option value="">Select Gender *</option>
                                                        <option <?php if(old('gender', $row->gender)=='male'){echo 'selected';};?> value="male">Male</option>
                                                        <option <?php if(old('gender', $row->gender)=='female'){echo 'selected';};?> value="female">Female</option>
                                                        <option <?php if(old('gender', $row->gender)=='other'){echo 'selected';};?> value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="blood_group">Blood Group <span class="text-danger">*</span></label>

                                                <div class="form-group">
                                                    <select style="width: 100% !important;" class="form-control {{ $errors->has('blood_group') ? ' is-invalid' : '' }}" id="blood_group" name="blood_group" required autofocus autocomplete="off" data-toggle="select2">
                                                        <option value="">Select Blood Group *</option>
                                                        <option <?php if(old('blood_group', $row->blood_group)=='a_positive'){echo 'selected';};?> value="a_positive">A <sup>(+)</sup></option>
                                                        <option <?php if(old('blood_group', $row->blood_group)=='b_positive'){echo 'selected';};?> value="b_positive">B <sup>(+)</sup></option>
                                                        <option <?php if(old('blood_group', $row->blood_group)=='ab_positive'){echo 'selected';};?> value="ab_positive">AB <sup>(+)</sup></option>
                                                        <option <?php if(old('blood_group', $row->blood_group)=='a_negative'){echo 'selected';};?> value="a_negative">A <sup>(-)</sup></option>
                                                        <option <?php if(old('blood_group', $row->blood_group)=='o_negative'){echo 'selected';};?> value="o_negative">O <sup>(-)</sup></option>
                                                        <option <?php if(old('blood_group', $row->blood_group)=='b_negative'){echo 'selected';};?> value="b_negative">B <sup>(-)</sup></option>
                                                        <option <?php if(old('blood_group', $row->blood_group)=='ab_negative'){echo 'selected';};?> value="ab_negative">AB <sup>(-)</sup></option>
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

                                                <select style="width: 100% !important;" class="form-control {{ $errors->has('marital_status') ? ' is-invalid' : '' }}" id="marital_status" name="marital_status" required autofocus autocomplete="off" data-toggle="select2">
                                                    <option value="">Select Marital Status *</option>
                                                    <option <?php if(old('marital_status', $row->marital_status)=='married'){echo 'selected';};?> value="married">Married</option>
                                                    <option <?php if(old('marital_status', $row->marital_status)=='unmarried'){echo 'selected';};?> value="unmarried">Unmarried</option>
                                                    <option <?php if(old('marital_status', $row->marital_status)=='divorced'){echo 'selected';};?> value="divorced">Divorced</option>
                                                </select>

                                                @if ($errors->has('marital_status'))
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $errors->first('marital_status') }}</strong>
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="spouse_name">Spouse Name</label>
                                                <input id="spouse_name" type="text" placeholder="Spouse Name" class="form-control{{ $errors->has('spouse_name') ? ' is-invalid' : '' }}" name="spouse_name" value="{{ old('spouse_name', $row->spouse_name) }}" autofocus autocomplete="off">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="emg_cont_name">Emergency Contact Person Name</label>
                                                <input id="emg_cont_name" type="text" placeholder="Emergency Contact Person Name *" class="form-control{{ $errors->has('emg_cont_name') ? ' is-invalid' : '' }}" name="emg_cont_name" value="{{ old('emg_cont_name', $row->emg_cont_name) }}" autofocus autocomplete="off">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="emg_cont_mobile">Emergency Contact Person Mobile</label>
                                                <input id="emg_cont_mobile" type="text" placeholder="Emergency Contact Person Mobile *" class="form-control{{ $errors->has('emg_cont_mobile') ? ' is-invalid' : '' }}" name="emg_cont_mobile" value="{{ old('emg_cont_mobile', $row->emg_cont_mobile) }}" autofocus autocomplete="off">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="emg_cont_email">Emergency Contact Person Email</label>
                                                <input id="emg_cont_email" type="email" placeholder="Emergency Contact Person Email" class="form-control{{ $errors->has('emg_cont_email') ? ' is-invalid' : '' }}" name="emg_cont_email" value="{{ old('emg_cont_email', $row->emg_cont_email) }}" autofocus autocomplete="off">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="emg_cont_relation">Emergency Contact Person Relation</label>
                                                <input id="emg_cont_relation" type="text" placeholder="Emergency Contact Person Relation" class="form-control{{ $errors->has('emg_cont_relation') ? ' is-invalid' : '' }}" name="emg_cont_relation" value="{{ old('emg_cont_relation', $row->emg_cont_relation) }}" autofocus autocomplete="off">
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="birth_country">Birth Country <span class="text-danger">*</span></label>

                                                <input id="birth_country" type="text" placeholder="Birth Country *" class="form-control{{ $errors->has('birth_country') ? ' is-invalid' : '' }}" name="birth_country" value="{{ old('birth_country', $row->birth_country) }}" required autofocus autocomplete="off">

                                                @if ($errors->has('birth_country'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('birth_country') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="country">Country <span class="text-danger">*</span></label>

                                                <input id="country" type="text" placeholder="Country *" class="form-control{{ $errors->has('country') ? ' is-invalid' : '' }}" name="country" value="{{ old('country', $row->country) }}" required autofocus autocomplete="off">

                                                @if ($errors->has('country'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('country') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="nationality">Nationality <span class="text-danger">*</span></label>

                                                <input id="nationality" type="text" placeholder="Nationality *" class="form-control{{ $errors->has('nationality') ? ' is-invalid' : '' }}" name="nationality" value="{{ old('nationality', $row->nationality) }}" required autofocus autocomplete="off">

                                                @if ($errors->has('nationality'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('nationality') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="name">Division <span class="text-danger">*</span></label>

                                                <div class="form-group">
                                                    <select style="width: 100% !important;" class="form-control {{ $errors->has('division_id') ? ' is-invalid' : '' }}" id="division_id" name="division_id" required autofocus autocomplete="off" data-toggle="select2">
                                                        <option value="">Select Division *</option>
                                                        @foreach($divisions as $division)
                                                            <option <?php if(old('division_id', $row->division_id)==$division->division_id){echo 'selected';};?> value="{{ $division->division_id }}">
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
                                                    <select style="width: 100% !important;" class="form-control{{ $errors->has('district_id') ? ' is-invalid' : '' }}" id="district_id" name="district_id" district_id="{{old('district_id', $row->district_id)}}" required autofocus autocomplete="off" data-toggle="select2">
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
                                                    <select style="width: 100% !important;" class="form-control{{ $errors->has('upazila_id') ? ' is-invalid' : '' }}" id="upazila_id" name="upazila_id" upazila_id="{{old('upazila_id', $row->upazila_id)}}" required autofocus autocomplete="off" data-toggle="select2">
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

                                                <input id="postal_code" type="text" placeholder="Postal Code *" class="form-control{{ $errors->has('postal_code') ? ' is-invalid' : '' }}" name="postal_code" value="{{ old('postal_code', $row->postal_code) }}" required autofocus autocomplete="off">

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
                                                          placeholder="Address *" required>{{old('address', $row->address)}}</textarea>

                                                @if ($errors->has('address'))
                                                    <span class="text-danger" role="alert">
                                                     <strong>{{ $errors->first('address') }}</strong>
                                                 </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="nid">NID <span class="text-danger">*</span></label>

                                                <input id="nid" type="text" placeholder="NID *" class="form-control{{ $errors->has('nid') ? ' is-invalid' : '' }}" name="nid" value="{{ old('nid', $row->nid) }}" required autofocus autocomplete="off">

                                                @if ($errors->has('nid'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('nid') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="religion">Religion <span class="text-danger">*</span></label>

                                                <div class="form-group">
                                                    <select style="width: 100% !important;" class="form-control {{ $errors->has('religion') ? ' is-invalid' : '' }}" id="religion" name="religion" required autofocus autocomplete="off" data-toggle="select2">
                                                        <option value="">Select Religion *</option>
                                                        <option <?php if(old('religion', $row->religion)=='islam'){echo 'selected';};?> value="islam">Islam</option>
                                                        <option <?php if(old('religion', $row->religion)=='hindu'){echo 'selected';};?> value="hindu">Hindu</option>
                                                        <option <?php if(old('religion', $row->religion)=='christian'){echo 'selected';};?> value="christian">Christian</option>
                                                        <option <?php if(old('religion', $row->religion)=='buddhist'){echo 'selected';};?> value="buddhist">Buddhist</option>
                                                        <option <?php if(old('religion', $row->religion)=='other'){echo 'selected';};?> value="other">Other</option>
                                                    </select>
                                                </div>

                                                @if ($errors->has('religion'))
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $errors->first('religion') }}</strong>
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="occupation">Occupation <span class="text-danger">*</span></label>

                                                <input id="occupation" type="text" placeholder="Occupation *" class="form-control{{ $errors->has('occupation') ? ' is-invalid' : '' }}" name="occupation" value="{{ old('occupation', $row->occupation) }}" required autofocus autocomplete="off">

                                                @if ($errors->has('occupation'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('occupation') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="referred">Referred <span class="text-danger">*</span></label>

                                                <input id="referred" type="text" placeholder="Referred *" class="form-control{{ $errors->has('referred') ? ' is-invalid' : '' }}" name="referred" value="{{ old('referred', $row->referred) }}" required autofocus autocomplete="off">

                                                @if ($errors->has('referred'))
                                                    <span class="text-danger" role="alert">
                                                    <strong>{{ $errors->first('referred') }}</strong>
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
                                                        <img id="output_image" <?php if(empty($row->profile_image)){ ?> src="https://place-hold.it/80x80" <?php } else { ?> src="{{ url('/') }}/{{ $row->profile_image }}" <?php } ?> style="height: 80px; width: 80px; display: inline-block;" class="rounded border border-dark"/>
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
                                <!-- ./Patient Details -->

                                <!-- Visits -->
                                <div class="tab-pane fade" id="tab21">
                                    <form id="patientVisitsForm" method="POST" action="{{ url('patient-visits') }}" enctype="multipart/form-data" autocomplete="off">
                                        @csrf

                                        <input id="patient_id" name="patient_id" value="{{ $row->id }}" type="hidden">
                                        <input id="new_bill_serial" name="new_bill_serial" value="{{ $new_bill_serial }}" type="hidden">
                                        <input id="new_op_serial" name="new_op_serial" value="{{ $new_op_number }}" type="hidden">


                                        <div class="row">
                                            <div class="col-md-4">
                                                <!-- Portlet card -->
                                                <div class="card bg-light p-3">
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label for="doctor_id">Doctor <span class="text-danger">*</span></label>

                                                            <div class="form-group">
                                                                <select class="form-control {{ $errors->has('doctor_id') ? ' is-invalid' : '' }}" id="doctor_id" name="doctor_id" required autofocus autocomplete="off" data-toggle="select2" style="width: 100% !important;">
                                                                    <option value="">Select Doctor *</option>
                                                                    @foreach($doctors as $doctor)
                                                                        <option <?php if(old('doctor_id')==$doctor->id){echo 'selected';};?> value="{{ $doctor->id }}">
                                                                            {{ $doctor->full_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            @if ($errors->has('doctor_id'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('doctor_id') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="visit_category">Visit Category <span class="text-danger">*</span></label>

                                                            <div class="form-group">
                                                                <select class="form-control {{ $errors->has('visit_category') ? ' is-invalid' : '' }} w-100" id="visit_category" name="visit_category" required autofocus autocomplete="off" data-toggle="select2" style="width: 100% !important;">
                                                                    <option value="">Select Visit Category *</option>
                                                                    <option <?php if(old('visit_category')=='new_visit'){echo 'selected';};?> value="new_visit">New Visit</option>
                                                                    <option <?php if(old('visit_category')=='same_day_visit'){echo 'selected';};?> value="same_day_visit">Same Day Visit</option>
                                                                    <option <?php if(old('visit_category')=='follow_up_visit'){echo 'selected';};?> value="follow_up_visit">Follow Up Visit</option>
                                                                </select>
                                                            </div>

                                                            @if ($errors->has('visit_category'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('visit_category') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="op_number">OP Number <span class="text-danger">*</span></label>

                                                            <input id="op_number" type="text" placeholder="OP Number *" class="form-control{{ $errors->has('op_number') ? ' is-invalid' : '' }}" name="op_number" value="{{ old('op_number', date('Ymd').sprintf("%05d", $new_op_number)) }}" autocomplete="off" readonly>

                                                            @if ($errors->has('op_number'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('op_number') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="referred_by">Referred By <span class="text-danger">*</span></label>

                                                            <select class="form-control {{ $errors->has('referred_by') ? ' is-invalid' : '' }}" id="referred_by" name="referred_by" required autofocus autocomplete="off" data-toggle="select2" style="width: 100% !important;">
                                                                <option value="">Referred By *</option>
                                                                @foreach($doctors as $doctor)
                                                                    <option <?php if(old('referred_by')==$doctor->id){echo 'selected';};?> value="{{ $doctor->id }}">
                                                                        {{ $doctor->full_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>

                                                            @if ($errors->has('referred_by'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('referred_by') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <div class="form-group col-md-12 mt-2 text-right">
                                                            <button type="submit" class="btn btn-primary" id="btnVisitSubmit">
                                                                <i class="fa fa-save" aria-hidden="true"></i> Save
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end card-->
                                            </div> <!-- end col -->
                                            <div class="col-md-8">
                                                <!-- Portlet card -->
                                                <div class="card bg-light p-3">
                                                    <div class="card-body">
                                                        <h5 class="card-title mb-0 text-dark">Visit History</h5>

                                                        <!-- Visit History List Starts Here -->
                                                        <table id="visit_history_table" class="table table-bordered mt-2">
                                                            <thead class="thead-dark">
                                                                <tr>
                                                                    <th scope="col" class="text-light">Date</th>
                                                                    <th scope="col" class="text-light">Physician</th>
                                                                    <th scope="col" class="text-light">Visit Category</th>
                                                                    <th scope="col" class="text-light">Op Number</th>
                                                                    <th scope="col" class="text-light">Referred By</th>
                                                                    <th scope="col" class="text-light">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="supplier_contact_table_body">
                                                                @if(!blank($visits))
                                                                    @foreach($visits as $visit)
                                                                    <tr id="field_row_0" data-index="0">
                                                                        <td>{{ $visit->date??'' }}</td>
                                                                        <td>{{ $visit->getDoctor->full_name??'' }} - {{ $visit->getDoctor->getSpeciality->name??'' }}</td>
                                                                        <td>{{ ucwords(str_replace("_"," ",$visit->visit_category??'')) }}</td>
                                                                        <td>{{ $visit->op_number??'' }}</td>
                                                                        <td>{{ $visit->referred_by??'' }}</td>
                                                                        <td>
                                                                            <a title="Prescription" class="btn btn-outline-danger btn-sm" href="{{ url('/patient-visit-prescription') }}/{{ $visit->id }}" target="_blank" role="button"><i class="fa fa-print" aria-hidden="true"></i> Prescription</a>
{{--                                                                            <a title="Report" class="btn btn-outline-primary btn-sm" href="" role="button"><i class="fa fa-pencil-alt" aria-hidden="true"></i> Report</a>--}}
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                        <!-- Visit History List Ends Here -->
                                                    </div>
                                                </div>
                                                <!-- end card-->
                                            </div> <!-- end col -->
                                        </div> <!-- end row -->
                                    </form>
                                </div>
                                <!-- ./Visits -->

                                <!-- Past History -->
                                @php /*<div class="tab-pane" id="tab31">
                                    <div class="row">
                                        <div class="col-sm-12 col-xs-12">
                                            <div id="btnwizard">
                                                <ul class="nav nav-pills bg-light nav-justified form-wizard-header mb-4">
                                                    <li class="nav-item">
                                                        <a href="#medical_history" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2 active">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                            <span class="d-none d-sm-inline">Medical History</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a href="#current_medications" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                            <span class="d-none d-sm-inline">Current Medications</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a href="#risk_conditions" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                            <span class="d-none d-sm-inline">Risk Conditions</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a href="#allergies" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                            <span class="d-none d-sm-inline">Allergies</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a href="#drug_allergies" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                            <span class="d-none d-sm-inline">Drug Allergies</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a href="#past_tests_history" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                            <span class="d-none d-sm-inline">Tests</span>
                                                        </a>
                                                    </li>
                                                </ul>

                                                <div class="tab-content mb-0 b-0">

                                                    <div class="tab-pane fade active show" id="medical_history">
                                                        <!-- Portlet card -->
                                                        <div class="card bg-light p-3">
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="form-group col-md-12">
                                                                        <label for="description">Description <span class="text-danger">*</span></label>

                                                                        <textarea class="form-control" id="description"
                                                                                  name="description" rows="3"
                                                                                  placeholder="Description *" required>{{old('description')}}</textarea>

                                                                        @if ($errors->has('description'))
                                                                            <span class="text-danger" role="alert">
                                                                             <strong>{{ $errors->first('description') }}</strong>
                                                                         </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="form-group col-md-12 mt-2 text-right">
                                                                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                                                                            <i class="fa fa-floppy-o" aria-hidden="true"></i> Add
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="current_medications">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="form-group col-md-6">
                                                                                <label for="name_of_medicine">Name Of Medicine <span class="text-danger">*</span></label>

                                                                                <input id="name_of_medicine" type="text" placeholder="Name Of Medicine *" class="form-control{{ $errors->has('name_of_medicine') ? ' is-invalid' : '' }}" name="name_of_medicine" value="{{ old('name_of_medicine') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('name_of_medicine'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('name_of_medicine') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="dose">Dose <span class="text-danger">*</span></label>

                                                                                <input id="dose" type="text" placeholder="Dose *" class="form-control{{ $errors->has('dose') ? ' is-invalid' : '' }}" name="dose" value="{{ old('dose') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('dose'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('dose') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="units">Units <span class="text-danger">*</span></label>

                                                                                <input id="units" type="number" placeholder="Units *" class="form-control{{ $errors->has('units') ? ' is-invalid' : '' }}" name="units" value="{{ old('units') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('units'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('units') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="type">Type <span class="text-danger">*</span></label>

                                                                                <input id="type" type="text" placeholder="Type *" class="form-control{{ $errors->has('type') ? ' is-invalid' : '' }}" name="type" value="{{ old('type') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('type'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('type') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-3">
                                                                                <label for="morning">Morning <span class="text-danger">*</span></label>

                                                                                <input id="morning" type="text" placeholder="Morning *" class="form-control{{ $errors->has('morning') ? ' is-invalid' : '' }}" name="morning" value="{{ old('morning') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('morning'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('morning') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-3">
                                                                                <label for="afternoon">Afternoon <span class="text-danger">*</span></label>

                                                                                <input id="afternoon" type="text" placeholder="Afternoon *" class="form-control{{ $errors->has('afternoon') ? ' is-invalid' : '' }}" name="afternoon" value="{{ old('afternoon') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('afternoon'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('afternoon') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-3">
                                                                                <label for="evening">Evening <span class="text-danger">*</span></label>

                                                                                <input id="evening" type="text" placeholder="Evening *" class="form-control{{ $errors->has('evening') ? ' is-invalid' : '' }}" name="evening" value="{{ old('evening') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('evening'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('evening') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-3">
                                                                                <label for="night">Night <span class="text-danger">*</span></label>

                                                                                <input id="night" type="text" placeholder="Night *" class="form-control{{ $errors->has('night') ? ' is-invalid' : '' }}" name="night" value="{{ old('night') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('night'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('night') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-3">
                                                                                <label for="af_bf">AF/BF <span class="text-danger">*</span></label>

                                                                                <div class="form-group">
                                                                                    <select class="form-control {{ $errors->has('af_bf') ? ' is-invalid' : '' }}" id="af_bf" name="af_bf" required autofocus autocomplete="off" data-toggle="select2">
                                                                                        <option value="">Select AF/BF *</option>
                                                                                        <option <?php if(old('af_bf')=='after_food'){echo 'selected';};?> value="after_food">After Food</option>
                                                                                        <option <?php if(old('af_bf')=='before_food'){echo 'selected';};?> value="before_food">Before Food</option>
                                                                                    </select>
                                                                                </div>

                                                                                @if ($errors->has('af_bf'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('af_bf') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-3">
                                                                                <label for="start_date">Start Date <span class="text-danger">*</span></label>

                                                                                <input id="basic-datepicker" type="text" placeholder="yyyy-mm-dd *" class="form-control {{ $errors->has('start_date') ? ' is-invalid' : '' }}" name="start_date" value="{{ old('start_date') }}" required autocomplete="off">

                                                                                @if ($errors->has('start_date'))
                                                                                    <span class="text-danger" role="alert">
                                                                                        <strong>{{ $errors->first('start_date') }}</strong>
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-3">
                                                                                <label for="duration">Duration <span class="text-danger">*</span></label>

                                                                                <input id="duration" type="text" placeholder="Duration *" class="form-control{{ $errors->has('duration') ? ' is-invalid' : '' }}" name="duration" value="{{ old('duration') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('duration'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('duration') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-3">
                                                                                <label for="units">Units <span class="text-danger">*</span></label>

                                                                                <input id="units" type="number" placeholder="Units *" class="form-control{{ $errors->has('units') ? ' is-invalid' : '' }}" name="units" value="{{ old('units') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('units'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('units') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-12">
                                                                                <label for="description">Description <span class="text-danger">*</span></label>

                                                                                <textarea class="form-control" id="description"
                                                                                          name="description" rows="3"
                                                                                          placeholder="Description *" required>{{old('description')}}</textarea>

                                                                                @if ($errors->has('description'))
                                                                                    <span class="text-danger" role="alert">
                                                                                         <strong>{{ $errors->first('description') }}</strong>
                                                                                     </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-12 mt-2 text-right">
                                                                                <button type="submit" class="btn btn-primary" id="btnSubmit">
                                                                                    <i class="fa fa-floppy-o" aria-hidden="true"></i> Add
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <h5 class="card-title mb-0 text-dark">Current Medications List</h5>

                                                                        <!-- Visit History List Starts Here -->
                                                                        <table id="visit_history_table" class="table table-bordered mt-2">
                                                                            <thead class="thead-dark">
                                                                            <tr>
                                                                                <th scope="col" class="text-light">Medicine</th>
                                                                                <th scope="col" class="text-light">Dose</th>
                                                                                <th scope="col" class="text-light">Units</th>
                                                                                <th scope="col" class="text-light">Type</th>
                                                                                <th scope="col" class="text-light">Morning</th>
                                                                                <th scope="col" class="text-light">Afternoon</th>
                                                                                <th scope="col" class="text-light">Evening</th>
                                                                                <th scope="col" class="text-light">Night</th>
                                                                                <th scope="col" class="text-light">AF/BF</th>
                                                                                <th scope="col" class="text-light">Start Date</th>
                                                                                <th scope="col" class="text-light">Duration</th>
                                                                                <th scope="col" class="text-light">Units</th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody id="supplier_contact_table_body">
                                                                            <tr id="field_row_0" data-index="0">
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <!-- Visit History List Ends Here -->
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                        </div> <!-- end row -->
                                                    </div>

                                                    <div class="tab-pane fade" id="risk_conditions">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="form-group col-md-3">
                                                                                <label for="name">Name <span class="text-danger">*</span></label>

                                                                                <input id="name" type="text" placeholder="Name *" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('name'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('name') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="years">Years <span class="text-danger">*</span></label>

                                                                                <input id="years" type="text" placeholder="Years *" class="form-control{{ $errors->has('years') ? ' is-invalid' : '' }}" name="years" value="{{ old('years') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('years'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('years') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="months">Months <span class="text-danger">*</span></label>

                                                                                <input id="months" type="text" placeholder="Months *" class="form-control{{ $errors->has('months') ? ' is-invalid' : '' }}" name="months" value="{{ old('months') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('months'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('months') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="weeks">Weeks <span class="text-danger">*</span></label>

                                                                                <input id="weeks" type="text" placeholder="Weeks *" class="form-control{{ $errors->has('weeks') ? ' is-invalid' : '' }}" name="weeks" value="{{ old('weeks') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('weeks'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('weeks') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="days">Days <span class="text-danger">*</span></label>

                                                                                <input id="days" type="text" placeholder="Days *" class="form-control{{ $errors->has('days') ? ' is-invalid' : '' }}" name="days" value="{{ old('days') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('days'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('days') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-1">
                                                                                <label for="patient_family">Patient Family <span class="text-danger">*</span></label>

                                                                                <input id="patient_family" type="checkbox" placeholder="Patient Family *" class="form-control{{ $errors->has('patient_family') ? ' is-invalid' : '' }}" name="patient_family" value="{{ old('patient_family') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('patient_family'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('patient_family') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-12 mt-2 text-right">
                                                                                <button type="submit" class="btn btn-primary" id="btnSubmit">
                                                                                    <i class="fa fa-floppy-o" aria-hidden="true"></i> Add
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <h5 class="card-title mb-0 text-dark">Risk Conditions List</h5>

                                                                        <!-- Visit History List Starts Here -->
                                                                        <table id="visit_history_table" class="table table-bordered mt-2">
                                                                            <thead class="thead-dark">
                                                                            <tr>
                                                                                <th scope="col" class="text-light">Name</th>
                                                                                <th scope="col" class="text-light">Years</th>
                                                                                <th scope="col" class="text-light">Months</th>
                                                                                <th scope="col" class="text-light">Weeks</th>
                                                                                <th scope="col" class="text-light">Days</th>
                                                                                <th scope="col" class="text-light">Action</th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody id="supplier_contact_table_body">
                                                                            <tr id="field_row_0" data-index="0">
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td>
                                                                                    <button title="Delete" type="button" class="btn btn-outline-danger btn-sm"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <!-- Visit History List Ends Here -->
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                        </div> <!-- end row -->
                                                    </div>

                                                    <div class="tab-pane fade" id="allergies">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="form-group col-md-3">
                                                                                <label for="name">Name <span class="text-danger">*</span></label>

                                                                                <input id="name" type="text" placeholder="Name *" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('name'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('name') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="years">Years <span class="text-danger">*</span></label>

                                                                                <input id="years" type="text" placeholder="Years *" class="form-control{{ $errors->has('years') ? ' is-invalid' : '' }}" name="years" value="{{ old('years') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('years'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('years') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="months">Months <span class="text-danger">*</span></label>

                                                                                <input id="months" type="text" placeholder="Months *" class="form-control{{ $errors->has('months') ? ' is-invalid' : '' }}" name="months" value="{{ old('months') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('months'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('months') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="weeks">Weeks <span class="text-danger">*</span></label>

                                                                                <input id="weeks" type="text" placeholder="Weeks *" class="form-control{{ $errors->has('weeks') ? ' is-invalid' : '' }}" name="weeks" value="{{ old('weeks') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('weeks'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('weeks') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="days">Days <span class="text-danger">*</span></label>

                                                                                <input id="days" type="text" placeholder="Days *" class="form-control{{ $errors->has('days') ? ' is-invalid' : '' }}" name="days" value="{{ old('days') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('days'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('days') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-1">
                                                                                <label for="patient_family">Patient Family <span class="text-danger">*</span></label>

                                                                                <input id="patient_family" type="checkbox" placeholder="Patient Family *" class="form-control{{ $errors->has('patient_family') ? ' is-invalid' : '' }}" name="patient_family" value="{{ old('patient_family') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('patient_family'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('patient_family') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-12 mt-2 text-right">
                                                                                <button type="submit" class="btn btn-primary" id="btnSubmit">
                                                                                    <i class="fa fa-floppy-o" aria-hidden="true"></i> Add
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <h5 class="card-title mb-0 text-dark">Risk Conditions List</h5>

                                                                        <!-- Visit History List Starts Here -->
                                                                        <table id="visit_history_table" class="table table-bordered mt-2">
                                                                            <thead class="thead-dark">
                                                                            <tr>
                                                                                <th scope="col" class="text-light">Name</th>
                                                                                <th scope="col" class="text-light">Years</th>
                                                                                <th scope="col" class="text-light">Months</th>
                                                                                <th scope="col" class="text-light">Weeks</th>
                                                                                <th scope="col" class="text-light">Days</th>
                                                                                <th scope="col" class="text-light">Action</th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody id="supplier_contact_table_body">
                                                                            <tr id="field_row_0" data-index="0">
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td>
                                                                                    <button title="Delete" type="button" class="btn btn-outline-danger btn-sm"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <!-- Visit History List Ends Here -->
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                        </div> <!-- end row -->
                                                    </div>

                                                    <div class="tab-pane fade" id="drug_allergies">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="form-group col-md-3">
                                                                                <label for="drug_name">Drug Name <span class="text-danger">*</span></label>

                                                                                <input id="drug_name" type="text" placeholder="Drug Name *" class="form-control{{ $errors->has('drug_name') ? ' is-invalid' : '' }}" name="drug_name" value="{{ old('drug_name') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('drug_name'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('drug_name') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="brand_name">Brand Name <span class="text-danger">*</span></label>

                                                                                <input id="brand_name" type="text" placeholder="Brand Name *" class="form-control{{ $errors->has('brand_name') ? ' is-invalid' : '' }}" name="brand_name" value="{{ old('brand_name') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('brand_name'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('brand_name') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="generic_name">Generic Name <span class="text-danger">*</span></label>

                                                                                <input id="generic_name" type="text" placeholder="Generic Name *" class="form-control{{ $errors->has('generic_name') ? ' is-invalid' : '' }}" name="generic_name" value="{{ old('generic_name') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('generic_name'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('generic_name') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-5">
                                                                                <label for="other_details">Other Details <span class="text-danger">*</span></label>

                                                                                <input id="other_details" type="text" placeholder="Other Details *" class="form-control{{ $errors->has('other_details') ? ' is-invalid' : '' }}" name="other_details" value="{{ old('other_details') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('other_details'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('other_details') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>

                                                                            <div class="form-group col-md-12 mt-2 text-right">
                                                                                <button type="submit" class="btn btn-primary" id="btnSubmit">
                                                                                    <i class="fa fa-floppy-o" aria-hidden="true"></i> Add
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <h5 class="card-title mb-0 text-dark">Drug Allergies List</h5>

                                                                        <!-- Visit History List Starts Here -->
                                                                        <table id="visit_history_table" class="table table-bordered mt-2">
                                                                            <thead class="thead-dark">
                                                                            <tr>
                                                                                <th scope="col" class="text-light">Drug Name</th>
                                                                                <th scope="col" class="text-light">Brand Name</th>
                                                                                <th scope="col" class="text-light">Generic Name</th>
                                                                                <th scope="col" class="text-light">Other Details</th>
                                                                                <th scope="col" class="text-light">Action</th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody id="supplier_contact_table_body">
                                                                            <tr id="field_row_0" data-index="0">
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td>
                                                                                    <button title="Delete" type="button" class="btn btn-outline-danger btn-sm"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <!-- Visit History List Ends Here -->
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                        </div> <!-- end row -->
                                                    </div>

                                                    <div class="tab-pane" id="past_tests_history">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="form-group col-md-4">
                                                                                <label for="test_name">Test Name <span class="text-danger">*</span></label>

                                                                                <input id="test_name" type="text" placeholder="Test Name *" class="form-control{{ $errors->has('test_name') ? ' is-invalid' : '' }}" name="test_name" value="{{ old('test_name') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('test_name'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('test_name') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="test_notes">Notes <span class="text-danger">*</span></label>

                                                                                <input id="test_notes" type="text" placeholder="Notes *" class="form-control{{ $errors->has('test_notes') ? ' is-invalid' : '' }}" name="test_notes" value="{{ old('test_notes') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('test_notes'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('test_notes') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="test_parameters">Parameters <span class="text-danger">*</span></label>

                                                                                <input id="test_parameters" type="text" placeholder="Parameters *" class="form-control{{ $errors->has('test_parameters') ? ' is-invalid' : '' }}" name="test_parameters" value="{{ old('test_parameters') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('test_parameters'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('test_parameters') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="test_date">Date <span class="text-danger">*</span></label>

                                                                                <input id="test_date" type="text" placeholder="Date *" class="form-control{{ $errors->has('test_date') ? ' is-invalid' : '' }}" name="test_date" value="{{ old('test_date') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('test_date'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('test_date') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <div class="form-group col-md-2">
                                                                                <label for="test_value">Value <span class="text-danger">*</span></label>

                                                                                <input id="test_value" type="text" placeholder="Value *" class="form-control{{ $errors->has('test_value') ? ' is-invalid' : '' }}" name="test_value" value="{{ old('test_value') }}" required autofocus autocomplete="off">

                                                                                @if ($errors->has('test_value'))
                                                                                    <span class="text-danger" role="alert">
                                                                                    <strong>{{ $errors->first('test_value') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>

                                                                            <div class="form-group col-md-12 mt-2 text-right">
                                                                                <button type="submit" class="btn btn-primary" id="btnSubmit">
                                                                                    <i class="fa fa-floppy-o" aria-hidden="true"></i> Add
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <h5 class="card-title mb-0 text-dark">Drug Allergies List</h5>

                                                                        <!-- Visit History List Starts Here -->
                                                                        <table id="visit_history_table" class="table table-bordered mt-2">
                                                                            <thead class="thead-dark">
                                                                            <tr>
                                                                                <th scope="col" class="text-light">Test Name</th>
                                                                                <th scope="col" class="text-light">Notes</th>
                                                                                <th scope="col" class="text-light">Parameters</th>
                                                                                <th scope="col" class="text-light">Date</th>
                                                                                <th scope="col" class="text-light">Value</th>
                                                                                <th scope="col" class="text-light">Action</th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody id="supplier_contact_table_body">
                                                                            <tr id="field_row_0" data-index="0">
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td>
                                                                                    <button title="Delete" type="button" class="btn btn-outline-danger btn-sm"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <!-- Visit History List Ends Here -->
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                        </div> <!-- end row -->
                                                    </div>
                                                    <div class="clearfix"></div>

                                                </div> <!-- tab-content -->
                                            </div> <!-- end #btnwizard-->
                                        </div>
                                    </div> <!-- end row -->
                                </div> */ @endphp
                                <!-- ./Past History -->

                                <!-- Clinical Evaluation -->
                                <div class="tab-pane" id="tab41">
                                    <div class="row">
                                        <div class="col-sm-12 col-xs-12">
                                            <div id="btnwizard">
                                                <ul class="nav nav-pills bg-light nav-justified form-wizard-header mb-4">
                                                    <li class="nav-item">
                                                        <a href="#vitals" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2 active">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                            <span class="d-none d-sm-inline">Vitals</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a href="#symptoms" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                            <span class="d-none d-sm-inline">Symptoms</span>
                                                        </a>
                                                    </li>
                                                    @php /*<li class="nav-item">
                                                        <a href="#clinical_finding" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                            <span class="d-none d-sm-inline">Clinical Findings</span>
                                                        </a>
                                                    </li> */ @endphp
                                                </ul>

                                                <div class="tab-content mb-0 b-0">

                                                    <div class="tab-pane fade active show" id="vitals">
                                                        <form id="patientVisitsForm" method="POST" action="{{ url('patient-vitals') }}" enctype="multipart/form-data" autocomplete="off">
                                                            @csrf

                                                            <input id="patient_id" name="patient_id" value="{{ $row->id }}" type="hidden">

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <!-- Portlet card -->
                                                                    <div class="card bg-light p-3">
                                                                        <div class="card-body">
                                                                            <!-- Clinical Evaluation Parameters List Starts Here -->
                                                                            <table id="visit_history_table" class="table table-bordered mt-2">
                                                                                <thead class="thead-dark">
                                                                                <tr>
                                                                                    <th scope="col" class="text-light">Parameters</th>
                                                                                    <th scope="col" class="text-light">Values</th>
                                                                                    <th scope="col" class="text-light">Notes</th>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody id="supplier_contact_table_body">
                                                                                    @if(!blank($patient_vitals))
                                                                                        @foreach($patient_vitals as $key=>$vp)
                                                                                        <tr id="field_row_0" data-index="0">
                                                                                            <th scope="row">
                                                                                                {{ $vp->getParameters->name??'' }}
                                                                                                <input id="evaluation_id" name="evaluation_id[]" value="{{ $vp->id??'' }}" type="hidden">
                                                                                                <input id="parameter_id" name="parameter_id[]" value="{{ $vp->parameter_id??'' }}" type="hidden">
                                                                                            </th>
                                                                                            <td>
                                                                                                <div class="form-group">
                                                                                                    <input type="text" placeholder="Values *" class="form-control{{ $errors->has('values') ? ' is-invalid' : '' }}" name="values[]" value="{{ old('values', $vp->values) }}" required autofocus autocomplete="off">

                                                                                                    @if ($errors->has('values'))
                                                                                                        <span class="text-danger" role="alert">
                                                                                                            <strong>{{ $errors->first('values') }}</strong>
                                                                                                        </span>
                                                                                                    @endif
                                                                                                </div>
                                                                                            </td>
                                                                                            <td>
                                                                                                <div class="form-group">
                                                                                                    <input type="text" placeholder="Notes *" class="form-control{{ $errors->has('notes') ? ' is-invalid' : '' }}" name="notes[]" value="{{ old('notes', $vp->notes) }}" required autofocus autocomplete="off">

                                                                                                    @if ($errors->has('notes'))
                                                                                                        <span class="text-danger" role="alert">
                                                                                                            <strong>{{ $errors->first('notes') }}</strong>
                                                                                                        </span>
                                                                                                    @endif
                                                                                                </div>
                                                                                            </td>
                                                                                        </tr>
                                                                                        @endforeach
                                                                                    @else
                                                                                        @foreach($vital_parameters as $vp)
                                                                                            <tr id="field_row_0" data-index="0">
                                                                                                <th scope="row">
                                                                                                    {{ $vp->name }}
                                                                                                    <input id="parameter_id" name="parameter_id[]" value="{{ $vp->id }}" type="hidden">
                                                                                                </th>
                                                                                                <td>
                                                                                                    <div class="form-group">
                                                                                                        <input type="text" placeholder="Values *" class="form-control{{ $errors->has('values') ? ' is-invalid' : '' }}" name="values[]" value="{{ old('values') }}" required autofocus autocomplete="off">

                                                                                                        @if ($errors->has('values'))
                                                                                                            <span class="text-danger" role="alert">
                                                                                                            <strong>{{ $errors->first('values') }}</strong>
                                                                                                        </span>
                                                                                                        @endif
                                                                                                    </div>
                                                                                                </td>
                                                                                                <td>
                                                                                                    <div class="form-group">
                                                                                                        <input type="text" placeholder="Notes *" class="form-control{{ $errors->has('notes') ? ' is-invalid' : '' }}" name="notes[]" value="{{ old('notes') }}" required autofocus autocomplete="off">

                                                                                                        @if ($errors->has('notes'))
                                                                                                            <span class="text-danger" role="alert">
                                                                                                            <strong>{{ $errors->first('notes') }}</strong>
                                                                                                        </span>
                                                                                                        @endif
                                                                                                    </div>
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                    @endif
                                                                                </tbody>
                                                                            </table>
                                                                            <!-- Clinical Evaluation Parameters List Ends Here -->
                                                                            <div class="col-md-12 mt-2 text-right mt-2">
                                                                                <div class="form-group">
                                                                                    <button type="submit" class="btn btn-primary" id="btnVitalSubmit">
                                                                                        <i class="fa fa-save" aria-hidden="true"></i> Save
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- end card-->
                                                                </div> <!-- end col -->
                                                            </div> <!-- end row -->
                                                        </form>
                                                    </div>

                                                    <div class="tab-pane fade" id="symptoms">
                                                        <form id="patientSymptomsForm" method="POST" action="{{ url('patient-symptoms') }}" enctype="multipart/form-data" autocomplete="off">
                                                            @csrf

                                                            <input id="patient_id" name="patient_id" value="{{ $row->id }}" type="hidden">

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <!-- Portlet card -->
                                                                    <div class="card bg-light p-3">
                                                                        <div class="card-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-12 col-xs-12">
                                                                                    <div class="form-group">
                                                                                        <label for="description">Symptoms Description <span class="text-danger">*</span></label>

                                                                                        <textarea class="form-control" id="description"
                                                                                                  name="description" rows="3"
                                                                                                  placeholder="Symptoms Description *" required>{{old('description')}}</textarea>

                                                                                        @if ($errors->has('description'))
                                                                                            <span class="text-danger" role="alert">
                                                                                                 <strong>{{ $errors->first('description') }}</strong>
                                                                                            </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-12 mt-2 text-right">
                                                                                    <div class="form-group">
                                                                                        <button type="submit" class="btn btn-primary" id="btnSymptomsSubmit">
                                                                                            <i class="fa fa-save" aria-hidden="true"></i> Save
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- end card-->
                                                                </div><!-- end col -->
                                                            </div>
                                                        </form>

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                            <!-- Portlet card -->
                                                            <div class="card bg-light p-3">
                                                                <div class="card-body">
                                                                    <h5 class="card-title mb-0 text-dark">Symptoms Description List</h5>

                                                                    <!-- Visit History List Starts Here -->
                                                                    <table id="visit_history_table" class="table table-bordered mt-2">
                                                                        <thead class="thead-dark">
                                                                            <tr>
                                                                                <th scope="col" class="text-light">Symptoms Description</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody id="supplier_contact_table_body">
                                                                            @if(!blank($patient_symptoms))
                                                                                @foreach($patient_symptoms as $symptoms)
                                                                                <tr id="field_row_0" data-index="0">
                                                                                    <td >{{ $symptoms->description??'' }}</td>
                                                                                </tr>
                                                                                @endforeach
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                    <!-- Visit History List Ends Here -->
                                                                </div>
                                                            </div>
                                                            <!-- end card-->
                                                        </div> <!-- end col -->
                                                        </div>

                                                    </div>

                                                    @php /*<div class="tab-pane" id="clinical_finding">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-sm-12 col-xs-12">
                                                                                <div class="form-group">
                                                                                    <label for="description">Clinical Findings <span class="text-danger">*</span></label>

                                                                                    <textarea class="form-control" id="description"
                                                                                              name="description" rows="3"
                                                                                              placeholder="Clinical Findings *" required>{{old('description')}}</textarea>

                                                                                    @if ($errors->has('description'))
                                                                                        <span class="text-danger" role="alert">
                                                                                             <strong>{{ $errors->first('description') }}</strong>
                                                                                        </span>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-12 col-xs-12">
                                                                                <div class="form-group">
                                                                                    <button type="submit" class="btn btn-primary" id="btnSubmit">
                                                                                        <i class="fa fa-floppy-o" aria-hidden="true"></i> Add
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                            <div class="col-md-12">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light p-3">
                                                                    <div class="card-body">
                                                                        <h5 class="card-title mb-0 text-dark">Clinical Findings List</h5>

                                                                        <!-- Visit History List Starts Here -->
                                                                        <table id="visit_history_table" class="table table-bordered mt-2">
                                                                            <thead class="thead-dark">
                                                                            <tr>
                                                                                <th scope="col" class="text-light">Clinical Findings Description</th>
                                                                                <th scope="col" class="text-light">Action</th>
                                                                            </tr>
                                                                            </thead>
                                                                            <tbody id="supplier_contact_table_body">
                                                                            <tr id="field_row_0" data-index="0">
                                                                                <td></td>
                                                                                <td>
                                                                                    <button title="Delete" type="button" class="btn btn-outline-danger btn-sm"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <!-- Visit History List Ends Here -->
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div> <!-- end col -->
                                                        </div> <!-- end row -->
                                                    </div> */ @endphp
                                                    <div class="clearfix"></div>

                                                </div> <!-- tab-content -->
                                            </div> <!-- end #btnwizard-->
                                        </div>
                                    </div> <!-- end row -->
                                </div>
                                <!-- ./Clinical Evaluation -->

                                <!-- Tests -->
                                <div class="tab-pane" id="tab51">
                                    <form id="patientTestsForm" method="POST" action="{{ url('patient-tests') }}" enctype="multipart/form-data" autocomplete="off">
                                        @csrf

                                        <input id="patient_id" name="patient_id" value="{{ $row->id }}" type="hidden">
                                        <div class="row">
                                        <div class="col-md-12">
                                            <!-- Portlet card -->
                                            <div class="card bg-light p-3">
                                                <div class="card-body">
                                                    <!-- Clinical Evaluation Parameters List Starts Here -->
                                                    <table id="visit_history_table" class="table table-bordered mt-2">
                                                        <thead class="thead-dark">
                                                        <tr>
                                                            <th scope="col" class="text-light">Test Name</th>
                                                            <th scope="col" class="text-light">Notes</th>
                                                            <th scope="col" class="text-light">Comments</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody id="supplier_contact_table_body">
                                                        <tr id="field_row_0" data-index="0">
                                                            <th>
                                                                <div class="form-group">
                                                                    <input type="text" placeholder="Test Name *" class="form-control{{ $errors->has('test_name') ? ' is-invalid' : '' }}" name="test_name" value="{{ old('test_name') }}" required autofocus autocomplete="off">

                                                                    @if ($errors->has('test_name'))
                                                                        <span class="text-danger" role="alert">
                                                                            <strong>{{ $errors->first('test_name') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </th>
                                                            <td>
                                                                <div class="form-group">
                                                                    <input type="text" placeholder="Notes *" class="form-control{{ $errors->has('notes') ? ' is-invalid' : '' }}" name="notes" value="{{ old('notes') }}" required autofocus autocomplete="off">

                                                                    @if ($errors->has('notes'))
                                                                        <span class="text-danger" role="alert">
                                                                            <strong>{{ $errors->first('notes') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <textarea class="form-control" id="comments"
                                                                              name="comments" rows="1"
                                                                              placeholder="Comments *" required>{{old('comments')}}</textarea>
                                                                    @if ($errors->has('comments'))
                                                                        <span class="text-danger" role="alert">
                                                                            <strong>{{ $errors->first('comments') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                    <!-- Clinical Evaluation Parameters List Ends Here -->
                                                    <div class="form-group col-md-12 mt-2 text-right">
                                                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                                                            <i class="fa fa-save" aria-hidden="true"></i> Save
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end card-->
                                        </div> <!-- end col -->
                                        <div class="col-md-12">
                                            <!-- Portlet card -->
                                            <div class="card bg-light p-3">
                                                <div class="card-body">
                                                    <h5 class="card-title mb-0 text-dark">Test List</h5>

                                                    <!-- Visit History List Starts Here -->
                                                    <table id="visit_history_table" class="table table-bordered mt-2">
                                                        <thead class="thead-dark">
                                                            <tr>
                                                                <th scope="col" class="text-light">Test Name</th>
                                                                <th scope="col" class="text-light">Notes</th>
                                                                <th scope="col" class="text-light">Comments</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="supplier_contact_table_body">
                                                            @if(!blank($patient_tests))
                                                                @foreach($patient_tests as $tests)
                                                                <tr id="field_row_0" data-index="0">
                                                                    <td>{{ $tests->test_name??'' }}</td>
                                                                    <td>{{ $tests->notes??'' }}</td>
                                                                    <td>{{ $tests->comments??'' }}</td>
                                                                </tr>
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                    <!-- Visit History List Ends Here -->
                                                </div>
                                            </div>
                                            <!-- end card-->
                                        </div> <!-- end col -->
                                    </div> <!-- end row -->
                                    </form>
                                </div>
                                <!-- ./Tests -->

                                <!-- Diagnosis -->
                                <div class="tab-pane" id="tab61">
                                    <form id="patientDiagnosisForm" method="POST" action="{{ url('patient-diagnosis') }}" enctype="multipart/form-data" autocomplete="off">
                                        @csrf

                                        <input id="patient_id" name="patient_id" value="{{ $row->id }}" type="hidden">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <!-- Portlet card -->
                                                <div class="card bg-light p-3">
                                                    <div class="card-body">
                                                        <!-- Clinical Evaluation Parameters List Starts Here -->
                                                        <table id="visit_history_table" class="table table-bordered mt-2">
                                                            <thead class="thead-dark">
                                                            <tr>
                                                                <th scope="col" class="text-light">ICD Name</th>
                                                                <th scope="col" class="text-light">Type</th>
                                                                <th scope="col" class="text-light">Status</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody id="supplier_contact_table_body">
                                                            <tr id="field_row_0" data-index="0">
                                                                <th>
                                                                    <div class="form-group">
                                                                        <input type="text" placeholder="ICD Name *" class="form-control{{ $errors->has('icd_name') ? ' is-invalid' : '' }}" name="icd_name" value="{{ old('icd_name') }}" required autofocus autocomplete="off">

                                                                        @if ($errors->has('icd_name'))
                                                                            <span class="text-danger" role="alert">
                                                                            <strong>{{ $errors->first('icd_name') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                </th>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" placeholder="Type *" class="form-control{{ $errors->has('type') ? ' is-invalid' : '' }}" name="type" value="{{ old('type') }}" required autofocus autocomplete="off">

                                                                        @if ($errors->has('type'))
                                                                            <span class="text-danger" role="alert">
                                                                            <strong>{{ $errors->first('type') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" placeholder="Status *" class="form-control{{ $errors->has('status') ? ' is-invalid' : '' }}" name="status" value="{{ old('status') }}" required autofocus autocomplete="off">

                                                                        @if ($errors->has('status'))
                                                                            <span class="text-danger" role="alert">
                                                                            <strong>{{ $errors->first('status') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                        <!-- Clinical Evaluation Parameters List Ends Here -->
                                                        <div class="form-group col-md-12 mt-2 text-right">
                                                            <button type="submit" class="btn btn-primary" id="btnDiagnosisSubmit">
                                                                <i class="fa fa-save" aria-hidden="true"></i> Save
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end card-->
                                            </div> <!-- end col -->
                                        </div>
                                    </form>

                                    <form id="patientOpinionForm" method="POST" action="{{ url('patient-opinion') }}" enctype="multipart/form-data" autocomplete="off">
                                        @csrf

                                        <input id="patient_id" name="patient_id" value="{{ $row->id }}" type="hidden">
                                        <input id="opinion_id" name="opinion_id" value="{{ $patient_opinion->id??'' }}" type="hidden">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <!-- Portlet card -->
                                                <div class="card bg-light p-3">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="form-group col-md-12">
                                                                <label for="checkbox2" class="text-dark font-weight-bold">
                                                                    2nd Opinion
                                                                </label>
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label for="advice">Advice <span class="text-danger">*</span></label>

                                                                <input id="advice" type="text" placeholder="Advice *" class="form-control{{ $errors->has('advice') ? ' is-invalid' : '' }}" name="advice" value="{{ old('advice', $patient_opinion->advice??'') }}" required autofocus autocomplete="off">

                                                                @if ($errors->has('advice'))
                                                                    <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('advice') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="next_visit_date">Next Visit Date <span class="text-danger">*</span></label>

                                                                <input id="humanfd-datepicker" type="text" placeholder="yyyy-mm-dd *" class="form-control {{ $errors->has('next_visit_date') ? ' is-invalid' : '' }}" name="next_visit_date" value="{{ old('next_visit_date', $patient_opinion->next_visit_date??'') }}" required autocomplete="off">

                                                                @if ($errors->has('next_visit_date'))
                                                                    <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('next_visit_date') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label for="next_visit_after_day">Next Visit After Day(s) <span class="text-danger">*</span></label>

                                                                <input id="next_visit_after_day" type="number" placeholder="Next Visit After Day(s) *" class="form-control{{ $errors->has('next_visit_after_day') ? ' is-invalid' : '' }}" name="next_visit_after_day" value="{{ old('next_visit_after_day', $patient_opinion->next_visit_after_day??'') }}" required autofocus autocomplete="off">

                                                                @if ($errors->has('next_visit_after_day'))
                                                                    <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('next_visit_after_day') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div class="form-group col-md-12 mt-3">
                                                                <label class="text-dark font-weight-bold">For Further Referral (If Any) :</label>
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label for="referred_to">Referred To: (Physician Name) <span class="text-danger">*</span></label>

                                                                <input id="referred_to" type="text" placeholder="Referred To *" class="form-control{{ $errors->has('referred_to') ? ' is-invalid' : '' }}" name="referred_to" value="{{ old('referred_to', $patient_opinion->referred_to??'') }}" required autofocus autocomplete="off">

                                                                @if ($errors->has('referred_to'))
                                                                    <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('referred_to') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label for="speciality">Speciality <span class="text-danger">*</span></label>

                                                                <input id="speciality" type="text" placeholder="Speciality *" class="form-control{{ $errors->has('speciality') ? ' is-invalid' : '' }}" name="speciality" value="{{ old('speciality', $patient_opinion->speciality??'') }}" required autofocus autocomplete="off">

                                                                @if ($errors->has('speciality'))
                                                                    <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('speciality') }}</strong>
                                                                </span>
                                                                @endif
                                                            </div>
                                                            <div class="form-group col-md-12 mt-2 text-right">
                                                                <button type="submit" class="btn btn-primary" id="btnOpinionSubmit">
                                                                    <i class="fa fa-save" aria-hidden="true"></i> Save
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end card-->
                                            </div> <!-- end col -->
                                        </div>
                                    </form>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <!-- Portlet card -->
                                            <div class="card bg-light p-3">
                                                <div class="card-body">
                                                    <h5 class="card-title mb-0 text-dark">Diagnosis List</h5>

                                                    <!-- Visit History List Starts Here -->
                                                    <table id="visit_history_table" class="table table-bordered mt-2">
                                                        <thead class="thead-dark">
                                                            <tr>
                                                                <th scope="col" class="text-light">ICD Name</th>
                                                                <th scope="col" class="text-light">Type</th>
                                                                <th scope="col" class="text-light">Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="supplier_contact_table_body">
                                                            @if(!blank($patient_diagnosis))
                                                                @foreach($patient_diagnosis as $diagnosis)
                                                                <tr id="field_row_0" data-index="0">
                                                                    <td>{{ $diagnosis->icd_name??'' }}</td>
                                                                    <td>{{ $diagnosis->type??'' }}</td>
                                                                    <td>{{ $diagnosis->status??'' }}</td>
                                                                </tr>
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                    <!-- Visit History List Ends Here -->
                                                </div>
                                            </div>
                                            <!-- end card-->
                                        </div> <!-- end col -->
                                    </div> <!-- end row -->
                                </div>
                                <!-- ./Diagnosis -->

                                <!-- Prescription -->
                                <div class="tab-pane" id="tab71">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <!-- Portlet card -->
                                            <div class="card bg-light p-3">
                                                <div class="card-body">
                                                    <form id="patientPrescriptionForm" method="POST" action="{{ url('patient-prescription') }}" enctype="multipart/form-data" autocomplete="off">
                                                        @csrf

                                                        <input id="patient_id" name="patient_id" value="{{ $row->id }}" type="hidden">

                                                        <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <label for="name_of_medicine">Name Of Medicine <span class="text-danger">*</span></label>

                                                            <input id="name_of_medicine" type="text" placeholder="Name Of Medicine *" class="form-control{{ $errors->has('name_of_medicine') ? ' is-invalid' : '' }}" name="name_of_medicine" value="{{ old('name_of_medicine') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="name_of_medicineError"></span>
                                                            @if ($errors->has('name_of_medicine'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('name_of_medicine') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-2">
                                                            <label for="dose">Dose <span class="text-danger">*</span></label>

                                                            <input id="dose" type="text" placeholder="Dose *" class="form-control{{ $errors->has('dose') ? ' is-invalid' : '' }}" name="dose" value="{{ old('dose') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="doseError"></span>
                                                            @if ($errors->has('dose'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('dose') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-2">
                                                            <label for="total_units">Units <span class="text-danger">*</span></label>

                                                            <input id="total_units" type="number" placeholder="Units *" class="form-control{{ $errors->has('total_units') ? ' is-invalid' : '' }}" name="total_units" value="{{ old('total_units') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="total_unitsError"></span>
                                                            @if ($errors->has('total_units'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('total_units') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-2">
                                                            <label for="type">Type <span class="text-danger">*</span></label>

                                                            <input id="type" type="text" placeholder="Type *" class="form-control{{ $errors->has('type') ? ' is-invalid' : '' }}" name="type" value="{{ old('type') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="typeError"></span>
                                                            @if ($errors->has('type'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('type') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label for="morning">Morning <span class="text-danger">*</span></label>

                                                            <input id="morning" type="text" placeholder="Morning *" class="form-control{{ $errors->has('morning') ? ' is-invalid' : '' }}" name="morning" value="{{ old('morning') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="morningError"></span>
                                                            @if ($errors->has('morning'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('morning') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label for="afternoon">Afternoon <span class="text-danger">*</span></label>

                                                            <input id="afternoon" type="text" placeholder="Afternoon *" class="form-control{{ $errors->has('afternoon') ? ' is-invalid' : '' }}" name="afternoon" value="{{ old('afternoon') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="afternoonError"></span>
                                                            @if ($errors->has('afternoon'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('afternoon') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label for="evening">Evening <span class="text-danger">*</span></label>

                                                            <input id="evening" type="text" placeholder="Evening *" class="form-control{{ $errors->has('evening') ? ' is-invalid' : '' }}" name="evening" value="{{ old('evening') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="eveningError"></span>
                                                            @if ($errors->has('evening'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('evening') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label for="night">Night <span class="text-danger">*</span></label>

                                                            <input id="night" type="text" placeholder="Night *" class="form-control{{ $errors->has('night') ? ' is-invalid' : '' }}" name="night" value="{{ old('night') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="nightError"></span>
                                                            @if ($errors->has('night'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('night') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label for="af_bf">AF/BF <span class="text-danger">*</span></label>

                                                            <div class="form-group">
                                                                <select class="form-control {{ $errors->has('af_bf') ? ' is-invalid' : '' }}" id="af_bf" name="af_bf" required autofocus autocomplete="off" data-toggle="select2">
                                                                    <option value="">Select AF/BF *</option>
                                                                    <option <?php if(old('af_bf')=='after_food'){echo 'selected';};?> value="after_food">After Food</option>
                                                                    <option <?php if(old('af_bf')=='before_food'){echo 'selected';};?> value="before_food">Before Food</option>
                                                                </select>
                                                            </div>
                                                            <span class="text-danger" id="af_bfError"></span>
                                                            @if ($errors->has('af_bf'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('af_bf') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label for="start_date">Start Date <span class="text-danger">*</span></label>

                                                            <input id="start_date" type="text" placeholder="yyyy-mm-dd *" class="form-control {{ $errors->has('start_date') ? ' is-invalid' : '' }}" name="start_date" value="{{ old('start_date') }}" required autocomplete="off" data-provide="datepicker">
                                                            <span class="text-danger" id="start_dateError"></span>
                                                            @if ($errors->has('start_date'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('start_date') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label for="duration">Duration <span class="text-danger">*</span></label>

                                                            <input id="duration" type="text" placeholder="Duration *" class="form-control{{ $errors->has('duration') ? ' is-invalid' : '' }}" name="duration" value="{{ old('duration') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="durationError"></span>
                                                            @if ($errors->has('duration'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('duration') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label for="units">Units <span class="text-danger">*</span></label>

                                                            <input id="units" type="number" placeholder="Units *" class="form-control{{ $errors->has('units') ? ' is-invalid' : '' }}" name="units" value="{{ old('units') }}" required autofocus autocomplete="off">
                                                            <span class="text-danger" id="unitsError"></span>
                                                            @if ($errors->has('units'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('units') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <div class="form-group col-md-12">
                                                            <label for="notes">Notes <span class="text-danger">*</span></label>

                                                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Notes *" required=""></textarea>
                                                            <span class="text-danger" id="notesError"></span>
                                                        </div>

                                                        <div class="form-group col-md-12 mt-2 text-right">
                                                            <button type="button" class="btn btn-primary" id="add_prescription_item">
                                                                <i class="fa fa-plus-circle" aria-hidden="true"></i> Add
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Requisition Product Item List Starts Here -->
                                                    <div class="col-md-12" id="prescription_item_area" style="display: none;">
                                                        <div class="row justify-content-between mt-4">
                                                            <table id="product_table" class="table table-bordered">
                                                                <thead class="thead-dark">
                                                                <tr>
                                                                    <th colspan="14" class="text-center text-light"><i class="fa fa-list mr-2"></i> Prescription Items</th>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="col" class="text-light">Medicine</th>
                                                                    <th scope="col" class="text-light">Dose</th>
                                                                    <th scope="col" class="text-light">Units</th>
                                                                    <th scope="col" class="text-light">Type</th>
                                                                    <th scope="col" class="text-light">Morning</th>
                                                                    <th scope="col" class="text-light">Afternoon</th>
                                                                    <th scope="col" class="text-light">Evening</th>
                                                                    <th scope="col" class="text-light">Night</th>
                                                                    <th scope="col" class="text-light">AF/BF</th>
                                                                    <th scope="col" class="text-light">Start Date</th>
                                                                    <th scope="col" class="text-light">Duration</th>
                                                                    <th scope="col" class="text-light">Units</th>
                                                                    <th scope="col" class="text-light">Notes</th>
                                                                    <th scope="col" class="text-light">Action</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody id="product_table_body">
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-12 mt-2 text-right">
                                                        <button type="submit" class="btn btn-primary" id="btnPrescriptionSubmit" style="display: none;">
                                                            <i class="fa fa-save" aria-hidden="true"></i> Save
                                                        </button>
                                                    </div>
                                                    <!-- Requisition Product Item List Ends Here -->
                                                    </form>
                                                </div>
                                            </div>
                                            <!-- end card-->
                                        </div> <!-- end col -->
                                        <div class="col-md-12">
                                            <!-- Portlet card -->
                                            <div class="card bg-light p-3">
                                                <div class="card-body">
                                                    <div id="btnwizard">
                                                        <ul class="nav nav-pills bg-light nav-justified form-wizard-header mb-1">
                                                            <li class="nav-item">
                                                                <a href="#current_prescription" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2 active">
                                                                    <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                                    <span class="d-none d-sm-inline">Current Prescription</span>
                                                                </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a href="#previous_prescription" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                                    <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                                    <span class="d-none d-sm-inline">Previous Prescription</span>
                                                                </a>
                                                            </li>
                                                            @php /*<li class="nav-item">
                                                                <a href="#general_notes" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                                                    <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                                                    <span class="d-none d-sm-inline">General Notes</span>
                                                                </a>
                                                            </li>*/ @endphp
                                                        </ul>

                                                        <div class="tab-content mb-0 b-0">
                                                            <div class="tab-pane fade active show" id="current_prescription">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light">
                                                                    <div class="card-body">
                                                                        <!-- Portlet card -->
                                                                        <div class="card bg-light">
                                                                            <div class="card-body ">
                                                                                <h5 class="card-title mb-0 text-dark">Current Prescription Medications List</h5>
                                                                                <!-- Visit History List Starts Here -->
                                                                                <div class="table-responsive">
                                                                                    <table id="visit_history_table" class="table table-bordered mt-2">
                                                                                        <thead class="thead-dark">
                                                                                        <tr>
                                                                                            <th scope="col" class="text-light">Medicine</th>
                                                                                            <th scope="col" class="text-light">Dose</th>
                                                                                            <th scope="col" class="text-light">Units</th>
                                                                                            <th scope="col" class="text-light">Type</th>
                                                                                            <th scope="col" class="text-light">Morning</th>
                                                                                            <th scope="col" class="text-light">Afternoon</th>
                                                                                            <th scope="col" class="text-light">Evening</th>
                                                                                            <th scope="col" class="text-light">Night</th>
                                                                                            <th scope="col" class="text-light">AF/BF</th>
                                                                                            <th scope="col" class="text-light">Start Date</th>
                                                                                            <th scope="col" class="text-light">Duration</th>
                                                                                            <th scope="col" class="text-light">Units</th>
                                                                                            <th scope="col" class="text-light">Notes</th>
                                                                                        </tr>
                                                                                        </thead>
                                                                                        <tbody id="supplier_contact_table_body">
                                                                                        @if(!blank($patient_current_prescription->getPrescriptionItems??''))
                                                                                            @foreach($patient_current_prescription->getPrescriptionItems??'' as $pcp)
                                                                                                <tr id="field_row_0" data-index="0">
                                                                                                    <td>{{ $pcp->name_of_medicine??'' }}</td>
                                                                                                    <td>{{ $pcp->dose??'' }}</td>
                                                                                                    <td>{{ $pcp->total_units??'' }}</td>
                                                                                                    <td>{{ $pcp->type??'' }}</td>
                                                                                                    <td>{{ $pcp->morning??'' }}</td>
                                                                                                    <td>{{ $pcp->afternoon??'' }}</td>
                                                                                                    <td>{{ $pcp->evening??'' }}</td>
                                                                                                    <td>{{ $pcp->night??'' }}</td>
                                                                                                    <td>{{ $pcp->af_bf??'' }}</td>
                                                                                                    <td>{{ $pcp->start_date??'' }}</td>
                                                                                                    <td>{{ $pcp->duration??'' }}</td>
                                                                                                    <td>{{ $pcp->units??'' }}</td>
                                                                                                    <td>{{ $pcp->notes??'' }}</td>
                                                                                                </tr>
                                                                                            @endforeach
                                                                                        @endif
                                                                                        </tbody>
                                                                                    </table>
                                                                                </div>
                                                                                <!-- Visit History List Ends Here -->
                                                                            </div>
                                                                        </div>
                                                                        <!-- end card-->
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div>
                                                            <div class="tab-pane fade" id="previous_prescription">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light">
                                                                    <div class="card-body">
                                                                        <h5 class="card-title mb-0 text-dark">Previous Prescription Medications List</h5>
                                                                        <!-- Visit History List Starts Here -->
                                                                        <div class="table-responsive">
                                                                            <table id="visit_history_table" class="table table-bordered mt-2">
                                                                                <thead class="thead-dark">
                                                                                <tr>
                                                                                    <th scope="col" class="text-light">Medicine</th>
                                                                                    <th scope="col" class="text-light">Dose</th>
                                                                                    <th scope="col" class="text-light">Units</th>
                                                                                    <th scope="col" class="text-light">Type</th>
                                                                                    <th scope="col" class="text-light">Morning</th>
                                                                                    <th scope="col" class="text-light">Afternoon</th>
                                                                                    <th scope="col" class="text-light">Evening</th>
                                                                                    <th scope="col" class="text-light">Night</th>
                                                                                    <th scope="col" class="text-light">AF/BF</th>
                                                                                    <th scope="col" class="text-light">Start Date</th>
                                                                                    <th scope="col" class="text-light">Duration</th>
                                                                                    <th scope="col" class="text-light">Units</th>
                                                                                </tr>
                                                                                </thead>
                                                                                <tbody id="supplier_contact_table_body">
                                                                                <tr id="field_row_0" data-index="0">
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                        <!-- Visit History List Ends Here -->
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div>
                                                            @php /*<div class="tab-pane" id="general_notes">
                                                                <!-- Portlet card -->
                                                                <div class="card bg-light">
                                                                    <div class="card-body">
                                                                        <p>Test General Notes</p>
                                                                    </div>
                                                                </div>
                                                                <!-- end card-->
                                                            </div>*/ @endphp
                                                            <div class="clearfix"></div>
                                                        </div> <!-- tab-content -->
                                                    </div> <!-- end #btnwizard-->
                                                </div>
                                            </div>
                                            <!-- end card-->
                                        </div> <!-- end col -->
                                    </div> <!-- end row -->
                                </div>
                                <!-- ./Prescription -->

                                @php /*<!-- Report -->
                                <div class="tab-pane" id="tab81">
                                    <!-- Portlet card -->
                                    <div class="card bg-light p-3">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-sm-12 col-xs-12">
                                                    <p>Coming Soon !!!</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- end row -->
                                </div>
                                <!-- ./Report --> */ @endphp

                                <div class="clearfix"></div>

                            </div> <!-- tab-content -->
                        </div> <!-- end #btnwizard-->
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
    <!-- /.row (main row) -->
</div><!-- /.container-fluid -->
@endsection
@section('script')
    <!-- Select 2 Plugin-->
    <script src="{{ URL::asset('assets/libs/select2/select2.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/form-advanced.init.js')}}"></script>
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

            var index = 1;
            $("#add-more").click(function(e){
                e.preventDefault();
                var newIn = '' +
                    '<tr id="field_row_'+ index +'" data-index="'+ index +'">' +
                    '<td>' +
                    '<input id="contact_person_name_'+ index +'" type="text" placeholder="Contact Person Name *" class="form-control" name="contact_person_name[]" value="" autofocus autocomplete="off">' +
                    '</td>' +
                    '<td>' +
                    '<input id="contact_person_email_'+ index +'" type="text" placeholder="Email *" class="form-control" name="contact_person_email[]" value="" autofocus autocomplete="off">' +
                    '</td>' +
                    '<td>' +
                    '<input id="contact_person_mobile_'+ index +'" type="text" placeholder="Mobile *" class="form-control" name="contact_person_mobile[]" value="" autofocus autocomplete="off">' +
                    '</td>' +
                    '<td>' +
                    '<input id="contact_person_designation_'+ index +'" type="text" placeholder="Designation *" class="form-control" name="contact_person_designation[]" value="" autofocus autocomplete="off">' +
                    '</td>' +
                    '<td>' +
                    '<button type="button" id="remove_'+ index +'" name="add-more[]" class="btn btn-sm btn-outline-danger" onclick="removeMe('+ index +')"><i class="fa fa-times"></i></button>\n' +
                    '</td>' +
                    '</tr>';

                var newInput = $(newIn);
                $('#supplier_contact_table_body').append(newInput);
                index++;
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

        function removePiTr(id){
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
                        url: "/remove-prescription-item/"+id,
                        success: function (result) {
                            Swal.fire("Congratulations!", "Status successfully updated.", "success");
                            var rowCount = $('#product_table_body tr').length;
                            if(rowCount==1){
                                $('#prescription_item_area').hide();
                                $('#btnPrescriptionSubmit').hide();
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

        $(function() {
            $('#add_prescription_item').click(function () {
                var patient_id = $('#patient_id').val();
                var name_of_medicine = $('#name_of_medicine').val();
                var dose = $('#dose').val();
                var total_units = $('#total_units').val();
                var type = $('#type').val();
                var morning = $('#morning').val();
                var afternoon = $('#afternoon').val();
                var evening = $('#evening').val();
                var night = $('#night').val();
                var af_bf = $('#af_bf').val();
                var start_date = $('#start_date').val();
                var duration = $('#duration').val();
                var units = $('#units').val();
                var notes = $('#notes').val();

                if(name_of_medicine === '') {
                    $('#name_of_medicineError').html('Please Input Name Of Medicine');
                } else if(dose === '') {
                    $('#doseError').html('Please Input Dose');
                } else if(total_units === '' && total_units<0) {
                    $('#total_unitsError').html('Please Input Total Units');
                } else if(type === '') {
                    $('#typeError').html('Please Input Type');
                }   else if(morning === '') {
                    $('#morningError').html('This Field Is Required');
                }   else if(afternoon === '') {
                    $('#afternoonError').html('This Field Is Required');
                }   else if(evening === '') {
                    $('#eveningError').html('This Field Is Required');
                }   else if(night === '') {
                    $('#nightError').html('This Field Is Required');
                }   else if(af_bf === '') {
                    $('#af_bfError').html('This Field Is Required');
                }   else if(start_date === '') {
                    $('#start_dateError').html('This Field Is Required');
                }   else if(duration === '') {
                    $('#durationError').html('This Field Is Required');
                }   else if(units === '') {
                    $('#unitsError').html('This Field Is Required');
                }   else if(notes === '') {
                    $('#notesError').html('This Field Is Required');
                }   else {
                    $.ajax({
                        type: "POST",
                        url: "{{ url('patient-prescription-items') }}",
                        data: {
                            '_token': '<?= csrf_token() ?>',
                            patient_id : patient_id,
                            name_of_medicine : name_of_medicine,
                            dose : dose,
                            total_units : total_units,
                            type : type,
                            morning : morning,
                            afternoon : afternoon,
                            evening : evening,
                            night : night,
                            af_bf : af_bf,
                            start_date : start_date,
                            duration : duration,
                            units : units,
                            notes : notes,
                        },
                        success: function( result ) {
                            $('#prescription_item_area').show();
                            $('#btnPrescriptionSubmit').show();
                            $("#product_table_body").empty();
                            $.each(result.data, function (index, value) {
                                $('#product_table_body').append( '<tr id="ptr_'+value.id+'">' +
                                    '<td>' +  value.name_of_medicine + '</td>' +
                                    '<td>' +  value.dose + '</td>' +
                                    '<td>' +  value.total_units + '</td>' +
                                    '<td>' +  value.type + '</td>' +
                                    '<td>' +  value.morning + '</td>' +
                                    '<td>' +  value.afternoon + '</td>' +
                                    '<td>' +  value.evening + '</td>' +
                                    '<td>' +  value.night + '</td>' +
                                    '<td>' +  value.af_bf + '</td>' +
                                    '<td>' +  value.start_date + '</td>' +
                                    '<td>' +  value.duration + '</td>' +
                                    '<td>' +  value.units + '</td>' +
                                    '<td>' +  value.notes + '</td>' +
                                    '<td><button type="button" ' +
                                    'class="btn btn-outline-danger btn-sm remove-button" onclick="removePiTr('+value.id+')">' +
                                    '<i class="fa fa-window-close mr-2" aria-hidden="true"></i>Remove Item</button></td>' +
                                    '</tr>' );
                            });

                        }
                    });
                }
            });
        });
    </script>
@endsection






