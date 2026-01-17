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
                        <li class="breadcrumb-item"><a href="{{ url('/inventory-usage') }}">Inventory Usage</a></li>
                        <li class="breadcrumb-item active">Edit</li>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Edit Inventory Usage</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" id="editform" method="POST" action="{{ url('inventory-usage') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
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
        function removeTr(id){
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
                        url: "/remove-requisition-item/"+id,
                        success: function (result) {
                            Swal.fire("Congratulations!", "Status successfully updated.", "success");
                            var rowCount = $('#product_table_body tr').length;
                            if(rowCount==1){
                                $('#requisition_item_area').hide();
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
            /*
            *  prevent multiple form submit
            */
            $("#formSubmit").on('click', function (event) {
                event.preventDefault();
                var el = $(this);
                el.prop('disabled', true);

                var can_update = $('#can_update').val();
                if(can_update!=false){
                    $('#editform').submit();
                    setTimeout(function(){el.prop('disabled', false); }, 3000);
                } else {
                    Swal.fire("Failed!", "This requisition can not be updated. It is already in approval process", "error");
                }
            });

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
                var requisition_id = $('#old_requisition_id').val();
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
                    if(requisition_number != '' && requisition_id != ''){
                        $.ajax({
                            type: "POST",
                            url: "{{ url('store-temp-requisition-items') }}",
                            data: {
                                '_token': '<?= csrf_token() ?>',
                                requisition_id : requisition_id,
                                requisition_number : requisition_number,
                                product_id : product_id,
                                quantity : quantity,
                            },
                            success: function( result ) {
                                if(result.data!=''){
                                    $('#requisition_item_area').show();
                                    $("#product_table_body").empty();
                                    $.each(result.data, function (index, value) {
                                        $('#product_table_body').append( '<tr class="ptr" id="ptr_'+value.temp_id+'">' +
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
                                    Swal.fire("Success!", result.msg, "success");
                                } else {
                                    Swal.fire("Failed!", result.msg, "error");
                                }
                            }
                        });
                    }
                }
            });
        });
    </script>
@endsection







