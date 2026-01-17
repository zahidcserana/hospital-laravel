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
                        <li class="breadcrumb-item"><a href="{{ url('/inter-department-requisition') }}">Inter Department Requisition</a></li>
                        <li class="breadcrumb-item active">Create New</li>
                    </ol>
                </div>
                <h4 class="page-title">Inter Department Requisition</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Create New Inter Department Requisition</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" id="createform" method="POST" action="{{ url('inter-department-requisition') }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf

                        <input id="new_prn_serial" name="new_prn_serial" value="{{ $new_idr_serial }}" type="hidden">

                        <div class="form-group col-md-4">
                            <label for="requisition_number">Requisition Number <span class="text-danger">*</span></label>

                            <input id="requisition_number" type="text" placeholder="Requisition Number *" class="form-control{{ $errors->has('requisition_number') ? ' is-invalid' : '' }}" name="requisition_number" value="{{ old('requisition_number', generate_custom_serial('IDR',4,'Ymd',5).sprintf("%05d", $new_idr_serial)) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('requisition_number'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('requisition_number') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="requisition_date">Requisition Date <span class="text-danger">*</span></label>

                            <input id="requisition_date" type="text" placeholder="Requisition Date *" class="form-control{{ $errors->has('requisition_date') ? ' is-invalid' : '' }}" name="requisition_date" value="{{ old('requisition_date', date('yy-m-d')) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('requisition_date'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('requisition_date') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="branch_id">Branch <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('branch_id') ? ' is-invalid' : '' }}" id="branch_id" name="branch_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Branch *</option>
                                @foreach($branches as $branch)
                                    <option <?php if(old('branch_id',$auth_user->branch_id)==$branch->id){echo 'selected';};?> value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('branch_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('branch_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="store_id">Store <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('store_id') ? ' is-invalid' : '' }}" id="store_id" name="store_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Store *</option>
                                @foreach($stores as $store)
                                    <option <?php if(old('store_id')==$store->id){echo 'selected';};?> value="{{ $store->id }}">{{ $store->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('store_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('store_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="department_id">Department <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('department_id') ? ' is-invalid' : '' }}" id="department_id" name="department_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Department *</option>
                                @foreach($departments as $department)
                                    <option <?php if(old('department_id',$auth_user->department_id)==$department->id){echo 'selected';};?> value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('department_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('department_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="expected_delivery_date">Expected Delivery Date <span class="text-danger">*</span></label>

                            <input id="expected_delivery_date" type="text" placeholder="Expected Delivery Date *" class="form-control{{ $errors->has('expected_delivery_date') ? ' is-invalid' : '' }}" name="expected_delivery_date" value="{{ old('expected_delivery_date', date('yy-m-d')) }}" required autocomplete="off" data-provide="datepicker" data-date-format="yyyy-mm-dd">

                            @if ($errors->has('expected_delivery_date'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('expected_delivery_date') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-12">
                            <label for="description">Remarks </label>

                            <textarea class="form-control" id="remarks"
                                      name="remarks" rows="3"
                                      placeholder="Remarks">{{old('remarks')}}</textarea>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="category_id">Category <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('category_id') ? ' is-invalid' : '' }}" id="category_id" name="category_id" autocomplete="off" data-toggle="select2">
                                <option value=''>Select Category *</option>
                                @foreach($categories as $category)
                                    <option <?php if(old('category_id')==$category->id){echo 'selected';};?> value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger" id="category_idError"></span>
                        </div>

                        <div class="form-group col-md-3">
                            <label for="brand_id">Brand <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('brand_id') ? ' is-invalid' : '' }}" id="brand_id" name="brand_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Brand *</option>
                                @foreach($brands as $brand)
                                    <option <?php if(old('brand_id')==$brand->id){echo 'selected';};?> value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('brand_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('brand_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="product_id">Product <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('product_id') ? ' is-invalid' : '' }}" id="product_id" name="product_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Product *</option>
                            </select>

                            @if ($errors->has('product_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('product_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-2">
                            <label for="quantity">Quantity <span class="text-danger">*</span></label>

                            <input id="quantity" type="number" placeholder="Quantity *" class="form-control{{ $errors->has('quantity') ? ' is-invalid' : '' }}" name="quantity" value="{{ old('quantity') }}" required autofocus autocomplete="off" min="1">

                            @if($errors->has('quantity'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('quantity') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-2">
                            <label for="add_product">&nbsp;</label>

                            <button id="add_product" type="button" class="btn btn-primary btn-block"><i class="fe-plus-square mr-2"></i> Add More Item</button>
                        </div>

                        <!-- Requisition Product Item List Starts Here -->
                        <div class="col-md-12" id="requisition_item_area" style="display: none;">
                            <div class="row justify-content-between mt-4">
                                <table id="product_table" class="table table-bordered">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th colspan="8" class="text-center text-light"><i class="fa fa-list mr-2"></i> Requisition Items</th>
                                        </tr>
                                        <tr>
                                            <th scope="col">Code</th>
                                            <th scope="col">Product</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Category</th>
                                            <th scope="col">Brand</th>
                                            <th scope="col">Quantity</th>
                                            <th scope="col">Unit</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="product_table_body">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Requisition Product Item List Ends Here -->
                        @if(has_access('InterDepartmentRequisitionController@store'))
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
                    url: "/remove-inter-department-requisition-item/"+id,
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







