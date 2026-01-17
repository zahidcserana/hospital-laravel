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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Ipd</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/ipd-service') }}">Service</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Service</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-edit" aria-hidden="true"></i> Edit Service</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" method="POST" action="{{ url('ipd-service') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group col-md-2">
                            <label for="service_code">Service Code <span class="text-danger">*</span></label>

                            <input id="service_code" type="text" placeholder="Service Code *" class="form-control{{ $errors->has('service_code') ? ' is-invalid' : '' }}" name="service_code" value="{{ old('service_code', $row->service_code) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('service_code'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('service_code') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="name">Service Name <span class="text-danger">*</span></label>

                            <input id="name" type="text" placeholder="Service Name *" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name', $row->name) }}" required autofocus autocomplete="off">

                            @if ($errors->has('name'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="unit">Unit <span class="text-danger">*</span></label>

                            <input id="unit" type="number" placeholder="Unit *" class="form-control{{ $errors->has('unit') ? ' is-invalid' : '' }}" name="unit" value="{{ old('unit', $row->unit) }}" required autofocus autocomplete="off">

                            @if ($errors->has('unit'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('unit') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="charge">Charge <span class="text-danger">*</span></label>

                            <input id="charge" type="number" placeholder="Charge *" class="form-control{{ $errors->has('charge') ? ' is-invalid' : '' }}" name="charge" value="{{ old('charge', $row->charge) }}" required autofocus autocomplete="off">

                            @if ($errors->has('charge'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('charge') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-12">
                            <label for="description">Description <span class="text-danger">*</span></label>

                            <textarea class="form-control" id="description"
                                      name="description" rows="3"
                                      placeholder="Description *" required>{{old('description', $row->description)}}</textarea>

                            @if ($errors->has('description'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('description') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="service_status">Service Status <span class="text-danger">*</span></label><br>

                            <select class="form-control {{ $errors->has('service_status') ? ' is-invalid' : '' }}" id="service_status" name="service_status" required autofocus autocomplete="off" data-toggle="select2">
                                <option value="">Select Service Status *</option>
                                <option <?php if(old('service_status', $row->service_status)=='fixed'){echo 'selected';};?> value="fixed">Fixed</option>
                                <option <?php if(old('service_status', $row->service_status)=='open'){echo 'selected';};?> value="open">Open</option>
                            </select>

                            @if ($errors->has('service_status'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('service_status') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="package_type">Package Type <span class="text-danger">*</span></label><br>

                            <select class="form-control {{ $errors->has('package_type') ? ' is-invalid' : '' }}" id="package_type" name="package_type" required autofocus autocomplete="off" data-toggle="select2">
                                <option value="">Select Package Type *</option>
                                <option <?php if(old('package_type', $row->package_type)=='single'){echo 'selected';};?> value="single">Single</option>
                                <option <?php if(old('package_type', $row->package_type)=='package'){echo 'selected';};?> value="package">Package</option>
                            </select>

                            @if ($errors->has('package_type'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('package_type') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="product_type">Product Type <span class="text-danger">*</span></label><br>

                            <select class="form-control {{ $errors->has('product_type') ? ' is-invalid' : '' }}" id="product_type" name="product_type" required autofocus autocomplete="off" data-toggle="select2">
                                <option value="">Select Product Type *</option>
                                <option <?php if(old('product_type', $row->product_type)=='service'){echo 'selected';};?> value="service">Service</option>
                                <option <?php if(old('product_type', $row->product_type)=='product'){echo 'selected';};?> value="product">Product</option>
                            </select>

                            @if ($errors->has('product_type'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('product_type') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="department_id">Department <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('department_id') ? ' is-invalid' : '' }}" id="department_id" name="department_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Department *</option>
                                @foreach($departments as $department)
                                    <option <?php if(old('department_id', $row->department_id)==$department->id){echo 'selected';};?> value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('department_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('department_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-12">
                            <label for="package_details">Package Details <span class="text-danger">*</span></label>

                            <textarea class="form-control" id="package_details"
                                      name="package_details" rows="3"
                                      placeholder="Package Details *" required>{{old('package_details', $row->package_details)}}</textarea>

                            @if ($errors->has('package_details'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('package_details') }}</strong>
                                </span>
                            @endif
                        </div>

                        @if(has_access('BrandController@update'))
                        <div class="form-group col-md-12 mt-2">
                            <button type="submit" class="btn btn-primary" id="formSubmit">
                                <i class="fa fa-edit" aria-hidden="true"></i> Update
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






