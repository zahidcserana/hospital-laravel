@extends('layouts.master')

@section('css')
    <!-- Select 2 Plugin-->
    <link href="{{ URL::asset('assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />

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
                        <li class="breadcrumb-item"><a href="{{ url('/billing') }}">Billing</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Billing</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Edit Billing</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" id="editform" method="POST" action="{{ url('billing') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group col-md-4">
                            <label for="usage_date">Usage Date <span class="text-danger">*</span></label>

                            <input id="basic-datepicker" type="text" placeholder="yyyy-mm-dd *" class="form-control {{ $errors->has('usage_date') ? ' is-invalid' : '' }}" name="usage_date" value="{{ old('usage_date', $row->usage_date) }}" required autocomplete="off" readonly>

                            @if ($errors->has('usage_date'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('usage_date') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="patient_id">Patient <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('patient_id') ? ' is-invalid' : '' }}" id="patient_id" name="patient_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Patient *</option>
                                @foreach($patients as $patient)
                                    <option <?php if(old('patient_id', $row->patient_id)==$patient->id){echo 'selected';};?> value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('patient_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('patient_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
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

                        <div class="form-group col-md-4">
                            <label for="product_id">Product <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('product_id') ? ' is-invalid' : '' }}" id="product_id" name="product_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Product *</option>
                                @foreach($products as $product)
                                    <option <?php if(old('product_id', $row->product_id)==$product->id){echo 'selected';};?> value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('product_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('product_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="usage_type">Usage Type <span class="text-danger">*</span></label>

                            <input id="usage_type" type="text" placeholder="Duration *" class="form-control{{ $errors->has('usage_type') ? ' is-invalid' : '' }}" name="usage_type" value="{{ old('usage_type', $row->usage_type) }}" required autofocus autocomplete="off">

                            @if ($errors->has('usage_type'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('usage_type') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="product_quantity">Product Quantity <span class="text-danger">*</span></label>

                            <input id="product_quantity" type="number" placeholder="Product Quantity *" class="form-control{{ $errors->has('product_quantity') ? ' is-invalid' : '' }}" name="product_quantity" value="{{ old('product_quantity', $row->product_quantity) }}" required autofocus autocomplete="off">

                            @if ($errors->has('product_quantity'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('product_quantity') }}</strong>
                                </span>
                            @endif
                        </div>

                        @if(has_access('InventoryUsageController@update'))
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
@section('script')
    <!-- Sweet Alerts js -->
    <script src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>

    <!-- Sweet alert init js-->
    <script src="{{ URL::asset('assets/js/pages/sweet-alerts.init.js')}}"></script>

    <!-- Select 2 Plugin-->
    <script src="{{ URL::asset('assets/libs/select2/select2.min.js')}}"></script>

    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/form-advanced.init.js')}}"></script>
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







