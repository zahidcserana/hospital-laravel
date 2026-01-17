@extends('layouts.master')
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
                        <li class="breadcrumb-item"><a href="{{ url('/corporate-discount') }}">Corporate Discount</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Corporate Discount</h4>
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
                    <h3 class="card-title text-light"><i class="fa fa-pencil-square" aria-hidden="true"></i> Edit Corporate Discount</h3>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" method="POST" action="{{ url('corporate-discount') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group col-md-4">
                            <label for="company_name">Company Name <span class="text-danger">*</span></label>
                            <input id="company_name" type="text" placeholder="Company Name *" class="form-control{{ $errors->has('company_name') ? ' is-invalid' : '' }}" name="company_name" value="{{ old('company_name', $row->company_name) }}" required autofocus autocomplete="off">
                            @if ($errors->has('company_name'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('company_name') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="contact_person_name">Contact Person Name <span class="text-danger">*</span></label>
                            <input id="contact_person_name" type="text" placeholder="Contact Person Name *" class="form-control{{ $errors->has('contact_person_name') ? ' is-invalid' : '' }}" name="contact_person_name" value="{{ old('contact_person_name', $row->contact_person_name) }}" required autofocus autocomplete="off">
                            @if ($errors->has('contact_person_name'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('contact_person_name') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="contact_person_mobile">Contact Person Mobile <span class="text-danger">*</span></label>
                            <input id="contact_person_mobile" type="text" placeholder="Contact Person Mobile *" class="form-control{{ $errors->has('contact_person_mobile') ? ' is-invalid' : '' }}" name="contact_person_mobile" value="{{ old('contact_person_mobile', $row->contact_person_mobile) }}" required autofocus autocomplete="off">
                            @if ($errors->has('contact_person_mobile'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('contact_person_mobile') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="contact_person_email">Contact Person Email <span class="text-danger">*</span></label>
                            <input id="contact_person_email" type="text" placeholder="Contact Person Email *" class="form-control{{ $errors->has('contact_person_email') ? ' is-invalid' : '' }}" name="contact_person_email" value="{{ old('contact_person_email', $row->contact_person_email) }}" required autofocus autocomplete="off">
                            @if ($errors->has('contact_person_email'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('contact_person_email') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="discount_percent">Discount Percent(%) <span class="text-danger">*</span></label>
                            <input id="discount_percent" type="text" placeholder="Discount Percent *" class="form-control{{ $errors->has('discount_percent') ? ' is-invalid' : '' }}" name="discount_percent" value="{{ old('discount_percent', $row->discount_percent) }}" required autofocus autocomplete="off">
                            @if ($errors->has('discount_percent'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('discount_percent') }}</strong>
                                </span>
                            @endif
                        </div>
                        <div class="form-group col-md-4">
                            &nbsp;
                        </div>

                        @if(has_access('DesignationController@update'))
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
</script>
@endsection






