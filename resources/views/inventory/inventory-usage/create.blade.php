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
                        <li class="breadcrumb-item"><a href="{{ url('/inventory-usage') }}">Inventory Usage</a></li>
                        <li class="breadcrumb-item active">Create New</li>
                    </ol>
                </div>
                <h4 class="page-title">Inventory Usage</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Create New Inventory Usage</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" id="createform" method="POST" action="{{ url('inventory-usage') }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf

                        <div class="form-group col-md-4">
                            <label for="usage_date">Usage Date <span class="text-danger">*</span></label>

                            <input id="basic-datepicker" type="text" placeholder="yyyy-mm-dd *" class="form-control {{ $errors->has('usage_date') ? ' is-invalid' : '' }}" name="usage_date" value="{{ old('usage_date') }}" required autocomplete="off">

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
                                    <option <?php if(old('patient_id')==$patient->id){echo 'selected';};?> value="{{ $patient->id }}">{{ $patient->full_name }}</option>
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
                                    <option <?php if(old('department_id')==$department->id){echo 'selected';};?> value="{{ $department->id }}">{{ $department->name }}</option>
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
                                    <option <?php if(old('product_id')==$product->id){echo 'selected';};?> value="{{ $product->id }}">{{ $product->name }}</option>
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

                            <input id="usage_type" type="text" placeholder="Duration *" class="form-control{{ $errors->has('usage_type') ? ' is-invalid' : '' }}" name="usage_type" value="{{ old('usage_type') }}" required autofocus autocomplete="off">

                            @if ($errors->has('usage_type'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('usage_type') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="product_quantity">Product Quantity <span class="text-danger">*</span></label>

                            <input id="product_quantity" type="number" placeholder="Product Quantity *" class="form-control{{ $errors->has('product_quantity') ? ' is-invalid' : '' }}" name="product_quantity" value="{{ old('product_quantity') }}" required autofocus autocomplete="off">

                            @if ($errors->has('product_quantity'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('product_quantity') }}</strong>
                                </span>
                            @endif
                        </div>

                        @if(has_access('InventoryUsageController@store'))
                        <div class="form-group col-md-12 mt-2">
                            <button type="submit" class="btn btn-primary" id="btnSubmit">
                                <i class="fa fa-floppy-o" aria-hidden="true"></i> Save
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
        // $("#btnSubmit").on('click', function (event) {
        //     event.preventDefault();
        //     var el = $(this);
        //     el.prop('disabled', true);
        //     $('#createform').submit();
        //     setTimeout(function(){el.prop('disabled', false); }, 3000);
        // });

        $('#brand_id').change(function () {
            var brand_id = $('#brand_id').val();
            var category_id = $('#category_id').val();

            $('#product_id').empty().data('options');
            $('#product_id').append('<option value="">Select Product *</option>');

            if(category_id != '' && brand_id != ''){
                $.ajax({
                    type: "GET",
                    url: "{{ url('get-products') }}",
                    data: {'_token': '<?= csrf_token() ?>', category_id: category_id, brand_id: brand_id},
                    success: function( data ) {
                        var dataArray = data.data;
                        if(dataArray.length>0){
                            $.each(data.data, function (index, value) {
                                $('#product_id').append('<option value="'+value.id+'">'+value.name+'</option>');
                            });
                        }
                    }
                });
            }
        });

        $('#add_product').click(function () {
            var requisition_number = $('#requisition_number').val();
            var category_id = $('#category_id').val();
            var brand = $('#batch').val();
            var product_id = $('#product_id').val();
            var quantity = $('#quantity').val();

            if(category_id === '') {
                $('#category_idError').html('Please Select Category');
            } else if(product_id === '') {
                $('#product_idError').html('Please Select Product');
            } else if(brand === '') {
                $('#brandError').html('Please Select Batch');
            } else if(quantity === '' && quantity>0) {
                $('#quantityError').html('Please Select Quantity');
            }  else {
                if(requisition_number != ''){
                    $.ajax({
                        type: "POST",
                        url: "{{ url('store-temp-inter-department-requisition-items') }}",
                        data: {
                            '_token': '<?= csrf_token() ?>',
                            requisition_number : requisition_number,
                            product_id : product_id,
                            quantity : quantity,
                        },
                        success: function( result ) {
                            $('#requisition_item_area').show();
                            $("#product_table_body").empty();
                            $.each(result.data, function (index, value) {
                                $('#product_table_body').append( '<tr id="ptr_'+value.temp_id+'">' +
                                    '<td>' +  value.code + '</td>' +
                                    '<td>' +  value.name + '</td>' +
                                    '<td>' +  value.description + '</td>' +
                                    '<td>' +  value.category + '</td>' +
                                    '<td>' +  value.brand + '</td>' +
                                    '<td>' +  value.quantity + '</td>' +
                                    '<td>' +  value.unit + '</td>' +
                                    '<td><button type="button" ' +
                                    'class="btn btn-outline-danger btn-sm remove-button" onclick="removeTr('+value.temp_id+')">' +
                                    '<i class="fa fa-window-close mr-2" aria-hidden="true"></i>Remove Item</button></td>' +
                                    '</tr>' );
                            });

                        }
                    });
                }
            }
        });
    });
</script>
@endsection







