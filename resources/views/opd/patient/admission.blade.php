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
                                    <a href="#tab21" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                        <i class="mdi mdi-checkbox-marked-circle-outline mr-1"></i>
                                        <span class="d-none d-sm-inline">Admission</span>
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content mb-0 b-0">

                                <!-- Admissions -->
                                <div class="tab-pane fade" id="tab21">
                                    <form id="patientAdmissionsForm" method="POST" action="{{ url('patient/admission') }}" enctype="multipart/form-data" autocomplete="off">
                                        @csrf

                                        <input id="patient_id" name="patient_id" value="{{ $row->id }}" type="hidden">
                                        <input id="patient_id" name="id" value="{{ $formData->id ?? null }}" type="hidden">

                                        <div class="row">
                                            <div class="col-md-4">
                                                <!-- Portlet card -->
                                                <div class="card bg-light p-3">
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label for="doctor_id">Cabin/ Bed No <span class="text-danger">*</span></label>
                                                            <div class="form-group">
                                                                <input id="cabin_no" type="text" placeholder="Cabin/ Bed No *" class="form-control{{ $errors->has('cabin_no') ? ' is-invalid' : '' }}" name="cabin_no" value="{{ old('cabin_no', $formData->cabin_no ?? '') }}" required autofocus autocomplete="off">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="doctor_id">Floor No <span class="text-danger">*</span></label>
                                                            <div class="form-group">
                                                                <input id="floor_no" type="text" placeholder="Floor No *" class="form-control{{ $errors->has('floor_no') ? ' is-invalid' : '' }}" name="floor_no" value="{{ old('floor_no', $formData->floor_no ?? '') }}" required autofocus autocomplete="off">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="doctor_id">Admitted for Medical Management/ Package <span class="text-danger">*</span></label>
                                                            <div class="form-group">
                                                                <input id="admitted_for" type="text" placeholder="Admitted for Medical Management/ Package *" class="form-control{{ $errors->has('admitted_for') ? ' is-invalid' : '' }}" name="admitted_for" value="{{ old('admitted_for', $formData->admitted_for ?? '') }}" required autofocus autocomplete="off">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="doctor_id">Admitted from <span class="text-danger">*</span></label>
                                                            <div class="form-group">
                                                                <input id="admitted_from" type="text" placeholder="Admitted from *" class="form-control{{ $errors->has('admitted_from') ? ' is-invalid' : '' }}" name="admitted_from" value="{{ old('admitted_from', $formData->admitted_from ?? '') }}" required autofocus autocomplete="off">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="doctor_id">Under Dr <span class="text-danger">*</span></label>

                                                            <select class="form-control {{ $errors->has('doctor_id') ? ' is-invalid' : '' }}" id="doctor_id" name="doctor_id" required autofocus autocomplete="off" data-toggle="select2" style="width: 100% !important;">
                                                                <option value="">Under Dr *</option>
                                                                @foreach($doctors as $doctor)
                                                                    <option <?php if($formData->doctor_id ?? ''==$doctor->id){echo 'selected';};?> value="{{ $doctor->id }}">
                                                                        {{ $doctor->full_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>

                                                            @if ($errors->has('doctor_id'))
                                                                <span class="text-danger" role="alert">
                                                                    <strong>{{ $errors->first('doctor_id') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="doctor_id">Relative Name <span class="text-danger">*</span></label>
                                                            <div class="form-group">
                                                                <input id="relative_name" type="text" placeholder="Relative Name *" class="form-control{{ $errors->has('relative_name') ? ' is-invalid' : '' }}" name="relative_name" value="{{ old('relative_name', $formData->relative_name ?? '') }}" required autofocus autocomplete="off">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="doctor_id">Relative relation <span class="text-danger">*</span></label>
                                                            <div class="form-group">
                                                                <input id="relative_relation" type="text" placeholder="Relative relation *" class="form-control{{ $errors->has('relative_relation') ? ' is-invalid' : '' }}" name="relative_relation" value="{{ old('relative_relation', $formData->relative_relation ?? '') }}" required autofocus autocomplete="off">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="doctor_id">Relative Mobile <span class="text-danger">*</span></label>
                                                            <div class="form-group">
                                                                <input id="relative_mobile" type="text" placeholder="Relative relation *" class="form-control{{ $errors->has('relative_mobile') ? ' is-invalid' : '' }}" name="relative_mobile" value="{{ old('relative_mobile', $formData->relative_mobile ?? '') }}" required autofocus autocomplete="off">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="doctor_id">Remarks</label>
                                                            <div class="form-group">
                                                                <textarea class="form-control" id="remarks"
                                                                name="remarks" rows="3"
                                                                placeholder="Address *" required>{{old('remarks', $formData->remarks ?? '')}}</textarea>                                                            </div>
                                                        </div>

                                                        @if ($formData)
                                                            <div class="form-group">
                                                                <label for="doctor_id">Is Release</label>
                                                                <select class="form-control" id="status" name="status" autofocus autocomplete="off" data-toggle="select2" style="width: 100% !important;">
                                                                    <option value="close">Yes</option>
                                                                    <option value="open">No</option>
                                                                </select>
                                                            </div>
                                                        @endif

                                                        <div class="form-group col-md-12 mt-2 text-right">
                                                            <button type="submit" class="btn btn-primary" id="btnAdmissionSubmit">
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
                                                        <h5 class="card-title mb-0 text-dark">Admission History</h5>

                                                        <!-- Admission History List Starts Here -->
                                                        <table id="visit_history_table" class="table table-bordered mt-2">
                                                            <thead class="thead-dark">
                                                                <tr>
                                                                    <th scope="col" class="text-light">Date</th>
                                                                    <th scope="col" class="text-light">Floor No</th>
                                                                    <th scope="col" class="text-light">Bed No</th>
                                                                    <th scope="col" class="text-light">Relative Name</th>
                                                                    <th scope="col" class="text-light">Relative Mobile</th>
                                                                    <th scope="col" class="text-light">Under Dr</th>
                                                                    <th scope="col" class="text-light">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="supplier_contact_table_body">
                                                                @if(!blank($admissions))
                                                                    @foreach($admissions as $row)
                                                                    <tr id="field_row_0" data-index="0">
                                                                        <td>{{ $row->admitted_datetime }}</td>
                                                                        <td>{{ $row->floor_no }}</td>
                                                                        <td>{{ $row->cabin_no }}</td>
                                                                        <td>{{ $row->relative_name }}</td>
                                                                        <td>{{ $row->relative_mobile }}</td>
                                                                        <td>{{ $row->doctor->full_name }}</td>
                                                                        <td>
                                                                            <a title="Admission" class="btn btn-outline-danger btn-sm" href="{{ url('/patient/facesheet') }}/{{ $row->id }}/print" target="_blank" role="button"><i class="fa fa-print" aria-hidden="true"></i></a>
                                                                            @if ($row->status == 'open')
                                                                                <a title="Admission" class="btn btn-outline-primary btn-sm" href="{{ url('/patient') }}/{{ $row->patient_id }}/admission/{{ $row->id }}" role="button"><i class="fa fa-pencil-alt" aria-hidden="true"></i></a>
                                                                            @endif

                                                                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#recycle_modal_{{ $row->id }}"><i class="fa fa-eye" aria-hidden="true"></i></button>
                                                                            <!-- Modal -->
                                                                            <div id="recycle_modal_{{ $row->id }}" class="modal fade bs-example-modal-center" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                                                                                <div class="modal-dialog modal-dialog-centered modal-full modal-dialog-scrollable">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header bg-primary">
                                                                                            <h3>Facesheet Details</h3>
                                                                                            <button type="button" class="close text-light" data-dismiss="modal" aria-hidden="true">×</button>
                                                                                        </div>
                                                                                        <div class="modal-body">
                                                                                            <section class="invoice" style="padding: 0 5%">
                                                                                                <!-- title row -->
                                                                                                <div class="row border-dark border-bottom pb-2">
                                                                                                    <div class="col-12">
                                                                                                        <h2 class="page-header" style="text-align: center">
                                                                                                            <p style="font-size: 20px">FORTIS ESCORTS HEART INSTITUTE</p>
                                                                                                            <p style="font-size: 18px">A-17, MOJID SARANI,SONADANGA,KHULNA-9100</p>
                                                                                                        </h2>
                                                                                                    </div>
                                                                                                    <!-- /.col -->
                                                                                                </div>
                                                                                                <!-- title row -->
                                                                                                <div class="row border-dark border-bottom pb-2">
                                                                                                    <div class="col-12">
                                                                                                        <h2 class="page-header" style="text-align: center">
                                                                                                            <p style="font-size: 18px">Admission Form</p>
                                                                                                        </h2>
                                                                                                    </div>
                                                                                                    <!-- /.col -->
                                                                                                </div>
                                                                                                <!-- info row -->
                                                                                                <div class="row invoice-info mt-4 border-dark border-bottom">
                                                                                                    <div class="col-sm-2 invoice-col patient-div">
                                                                                                        <p>Patient Reg. ID</p>
                                                                                                        <p>Patient IPID</p>
                                                                                                        <p>Patient Name</p>
                                                                                                        <p>Age</p>
                                                                                                        <p>Religion</p>
                                                                                                        <p>Gender</p>
                                                                                                        <p>Father's Name</p>
                                                                                                        <p>Occupation</p>
                                                                                                    </div>
                                                                                                    <div class="col-sm-4 invoice-col patient-details">
                                                                                                        <p>: {{ $row->patient->patient_number }}</p>
                                                                                                        <p>: {{ $row->uid }}</p>
                                                                                                        <p>: {{ $row->patient->full_name }}</p>
                                                                                                        <p>: {{ $row->patient->age }}</p>
                                                                                                        <p>: {{ $row->patient->religion }}</p>
                                                                                                        <p>: {{ $row->patient->gender }}</p>
                                                                                                        <p>: {{ $row->patient->father_name }}</p>
                                                                                                        <p>: {{ $row->patient->occupation }}</p>
                                                                                                    </div>
                                                                                                    <div class="col-sm-2 invoice-col patient-div">
                                                                                                        <p>Adm.Date</p>
                                                                                                        <p>Time</p>
                                                                                                        <p>Admitted From</p>
                                                                                                        <p>Telephone</p>
                                                                                                        <p>Present Address</p>
                                                                                                        <p>Relative's Name</p>
                                                                                                        <p>Relation</p>
                                                                                                        <p>Relative's Mobile No. :</p>
                                                                                                    </div>
                                                                                                    <div class="col-sm-4 invoice-col patient-details">
                                                                                                        <p>: {{ Carbon\Carbon::parse($row->admitted_datetime)->format('d M Y') }}</p>
                                                                                                        <p>: {{ Carbon\Carbon::parse($row->admitted_datetime)->format('g:i A') }}</p>
                                                                                                        <p>: {{ $row->admitted_from }}</p>
                                                                                                        <p>: {{ $row->patient->mobile_number }}</p>
                                                                                                        <p>: {{ $row->patient->address }}</p>
                                                                                                        <p>: {{ $row->relative_name }}</p>
                                                                                                        <p>: {{ $row->relative_relation }}</p>
                                                                                                        <p>: {{ $row->relative_mobile }}</p>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <!-- /.row -->

                                                                                                <!-- title row -->
                                                                                                <div class="row border-dark border-bottom pb-2">
                                                                                                    <div class="col-12">
                                                                                                        <h2 class="page-header" style="text-align: center">
                                                                                                            <p style="font-size: 18px">Bed Information</p>
                                                                                                        </h2>
                                                                                                    </div>
                                                                                                    <!-- /.col -->
                                                                                                </div>
                                                                                                <!-- info row -->
                                                                                                <div class="row invoice-info mt-4 border-dark border-bottom">
                                                                                                    <div class="col-sm-4 invoice-col patient-div">
                                                                                                        <p>Cabin / Bed No</p>
                                                                                                        <p>Admitted for Medical Management/ Package</p>
                                                                                                    </div>
                                                                                                    <div class="col-sm-4 invoice-col patient-details">
                                                                                                        <p>: {{ $row->cabin_no }}</p>
                                                                                                        <p>: {{ $row->admitted_for }}</p>
                                                                                                    </div>
                                                                                                    <div class="col-sm-1 invoice-col patient-div">
                                                                                                        <p>Floor No</p>
                                                                                                    </div>
                                                                                                    <div class="col-sm-1 invoice-col patient-details">
                                                                                                        <p>: {{ $row->floor_no }}</p>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <!-- /.row -->

                                                                                                <!-- title row -->
                                                                                                <div class="row border-dark border-bottom pb-2">
                                                                                                    <div class="col-12">
                                                                                                        <h2 class="page-header" style="text-align: center">
                                                                                                            <p style="font-size: 18px">Doctor's Information</p>
                                                                                                        </h2>
                                                                                                    </div>
                                                                                                    <!-- /.col -->
                                                                                                </div>
                                                                                                <!-- info row -->
                                                                                                <div class="row invoice-info mt-4 border-dark border-bottom">
                                                                                                    <div class="col-sm-2 invoice-col patient-div">
                                                                                                        <p>Under Dr</p>
                                                                                                        <p>Remarks</p>
                                                                                                    </div>
                                                                                                    <div class="col-sm-10 invoice-col patient-details">
                                                                                                        <p>: {{ $row->doctor->full_name. ',' . $row->doctor->getSpeciality->name }}</p>
                                                                                                        <p>: {{ $row->remarks }}</p>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <!-- /.row -->


                                                                                                <div class="row mt-4 border-dark border-bottom">
                                                                                                    <!-- accepted payments column -->
                                                                                                    <div class="col-12">
                                                                                                        <p>I / We do hereby abide by the rules and regulation of the Hospital. The above information given by myself is true and if
                                                                                                            my information proven to be false i shall be liable for that. I also know about treatment procedure and expenses,which
                                                                                                            are explained both oral & written form.</p>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="row mt-4 border-dark border-bottom">
                                                                                                    <!-- accepted payments column -->
                                                                                                    <div class="col-1">&nbsp;</div>
                                                                                                    <div class="col-6">
                                                                                                       <p>
                                                                                                        ----------------------------------------------- <br>
                                                                                                        Full Name in Block Letter & Signature of EMO
                                                                                                       </p>
                                                                                                    </div>
                                                                                                    <div class="col-5">
                                                                                                        <p><strong>Admitted By : </strong>{{ $row->createdBy->full_name }} </p>
                                                                                                    </div>

                                                                                                </div>
                                                                                                <!-- /.row -->
                                                                                            </section>
                                                                                        </div>
                                                                                        <div class="modal-footer">
                                                                                            <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Close</button>
                                                                                        </div>
                                                                                    </div><!-- /.modal-content -->
                                                                                </div><!-- /.modal-dialog -->
                                                                            </div>
                                                                            <!-- /.modal -->
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                        <!-- Admission History List Ends Here -->
                                                    </div>
                                                </div>
                                                <!-- end card-->
                                            </div> <!-- end col -->
                                        </div> <!-- end row -->
                                    </form>
                                </div>
                                <!-- ./Admissions -->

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

    </script>
@endsection

<style>
    .patient-div {
        font-weight: bold;
        font-size: 15px;
    }
    .patient-details {
        font-size: 15px;
    }
    .modal {
        position: fixed;
        top: 0;
        left: 25%!important;
        z-index: 1050;
        display: none;
        width: 50%!important;
        height: 100%;
        overflow: hidden;
        outline: 0;
    }
</style>




