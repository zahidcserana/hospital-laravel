@extends('layouts.master')

@section('css')
    <!-- Select 2 Plugin-->
    <link href="{{ URL::asset('assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- Sweet Alert-->
    <link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />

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
                        <li class="breadcrumb-item"><a href="{{ url('/incidence-report') }}">Incidence Report</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Incidence Report</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Edit Incidence Report</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" id="editform" method="POST" action="{{ url('incidence-report') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group col-md-4">
                            <label for="date_of_report">Date Of Report <span class="text-danger">*</span></label>

                            <input id="date_of_report" type="text" placeholder="Date Of Report *" class="form-control{{ $errors->has('date_of_report') ? ' is-invalid' : '' }}" name="date_of_report" value="{{ old('date_of_report', $row->date_of_report) }}" required autocomplete="off" data-provide="datepicker" data-date-format="yyyy-mm-dd">

                            @if ($errors->has('date_of_report'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('date_of_report') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="place">Incident Place <span class="text-danger">*</span></label>

                            <input id="place" type="text" placeholder="Incident Place *" class="form-control{{ $errors->has('place') ? ' is-invalid' : '' }}" name="place" value="{{ old('place', $row->place) }}" required autofocus autocomplete="off">

                            @if ($errors->has('place'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('place') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="time">Incident Date & Time <span class="text-danger">*</span></label>

                            <input type="text" id="datetime-datepicker" class="form-control{{ $errors->has('time') ? ' is-invalid' : '' }}" placeholder="Incident Date & Time *" name="time" value="{{ old('time', $row->time) }}" required autocomplete="off">
                            @if ($errors->has('time'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('time') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="reporting_person">Reporting Person <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('reporting_person') ? ' is-invalid' : '' }}" id="reporting_person" name="reporting_person" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Reporting Person *</option>
                                @foreach($users as $user)
                                    <option @php if(old('reporting_person', $row->reporting_person)==$user->id){echo 'selected';};@endphp value="{{ $user->id }}">{{ $user->full_name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('reporting_person'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('reporting_person') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="report_type">Report Type <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('report_type') ? ' is-invalid' : '' }}" id="report_type" name="report_type" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Report Type *</option>
                                <option @php if(old('report_type', $row->report_type)=='theft'){echo 'selected';};@endphp value="theft">Theft</option>
                                <option @php if(old('report_type', $row->report_type)=='breakage'){echo 'selected';};@endphp value="breakage">Breakage</option>
                                <option @php if(old('report_type', $row->report_type)=='expiry'){echo 'selected';};@endphp value="expiry">Expiry</option>

                            </select>

                            @if ($errors->has('report_type'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('report_type') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="recommendation">Recommendation <span class="text-danger">*</span></label>

                            <input id="recommendation" type="text" placeholder="Recommendation *" class="form-control{{ $errors->has('recommendation') ? ' is-invalid' : '' }}" name="recommendation" value="{{ old('recommendation', $row->recommendation) }}" required autofocus autocomplete="off">

                            @if ($errors->has('recommendation'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('recommendation') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-12">
                            <label for="report_description">Report Description  <span class="text-danger">*</span></label>

                            <textarea class="form-control" id="report_description"
                                      name="report_description" rows="3"
                                      placeholder="Report Description *">{{old('report_description', $row->report_description)}}</textarea>
                        </div>
                        @if(has_access('IncidenceReportController@update'))
                        <div class="form-group col-md-12 mt-2">
                            <button type="submit" class="btn btn-primary" id="formSubmit">
                                <i class="fa fa-floppy-o" aria-hidden="true"></i> Update
                            </button>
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
    <!-- Sweet Alerts js -->
    <script src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>

    <!-- Sweet alert init js-->
    <script src="{{ URL::asset('assets/js/pages/sweet-alerts.init.js')}}"></script>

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
@endsection
@section('script-bottom')
    <script type="text/javascript">
        $(function() {
            /*
            *  prevent multiple form submit
            */
            $("#formSubmit").on('click', function (event) {
                event.preventDefault();
                var el = $(this);
                el.prop('disabled', true);

                $('#editform').submit();
                setTimeout(function(){el.prop('disabled', false); }, 3000);
            });
        });
    </script>
@endsection







