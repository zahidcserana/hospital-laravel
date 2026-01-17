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
                        <li class="breadcrumb-item"><a href="{{ url('/procurement-requisition') }}">Procurement Requisition</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Procurement Requisition</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Edit Procurement Requisition</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" id="editform" method="POST" action="{{ url('procurement-requisition') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">
                        <input id="old_requisition_id" name="old_requisition_id" value="{{ $row->id }}" type="hidden">

                        @php
                            $can_update = true;
                            if($row->store_manager_approval == true || $row->facility_director_approval == true || $row->procurement_executive_ho_approval == true || $row->procurement_manager_ho_approval == true){
                                    $can_update = false;
                                }
                        @endphp

                        @if($can_update)
                            <input id="can_update" name="can_update" value="true" type="hidden">
                        @else
                            <input id="can_update" name="can_update" value="false" type="hidden">
                        @endif

                        <div class="form-group col-md-3">
                            <label for="requisition_number">Requisition Number <span class="text-danger">*</span></label>

                            <input id="requisition_number" type="text" placeholder="Requisition Number *" class="form-control{{ $errors->has('requisition_number') ? ' is-invalid' : '' }}" name="requisition_number" value="{{ old('requisition_number', $row->requisition_number) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('requisition_number'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('requisition_number') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="requisition_date">Requisition Date <span class="text-danger">*</span></label>

                            <input id="requisition_date" type="text" placeholder="Requisition Date *" class="form-control{{ $errors->has('requisition_date') ? ' is-invalid' : '' }}" name="requisition_date" value="{{ old('requisition_date', $row->requisition_date) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('requisition_date'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('requisition_date') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="branch_id">Branch <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('branch_id') ? ' is-invalid' : '' }}" id="branch_id" name="branch_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Branch *</option>
                                @foreach($branches as $branch)
                                    <option <?php if(old('branch_id',$row->branch_id)==$branch->id){echo 'selected';};?> value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('branch_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('branch_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="store_id">Store <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('store_id') ? ' is-invalid' : '' }}" id="store_id" name="store_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Store *</option>
                                @foreach($stores as $store)
                                    <option <?php if(old('store_id', $row->store_id)==$store->id){echo 'selected';};?> value="{{ $store->id }}">{{ $store->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('store_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('store_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-12">
                            <label for="description">Remarks </label>

                            <textarea class="form-control" id="remarks"
                                      name="remarks" rows="3"
                                      placeholder="Remarks">{{old('remarks', $row->remarks)}}</textarea>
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
                        <div class="col-md-12" id="requisition_item_area">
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
                                        @if(!blank($row->getTempRequisitionItems))
                                            @foreach($row->getTempRequisitionItems as $item)
                                            <tr id="ptr_{{$item->id}}">
                                                <td>{{ $item->getProduct->code??'' }}</td>
                                                <td>{{ $item->getProduct->name??'' }}</td>
                                                <td>{{ $item->getProduct->description??'' }}</td>
                                                <td>{{ $item->getCategory->name??'' }}</td>
                                                <td>{{ $item->getBrand->name??'' }}</td>
                                                <td>{{ $item->quantity??'' }}</td>
                                                <td>{{ $item->getUnit->name??'' }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-outline-danger btn-sm remove-button" onclick="removeTr({{ $item->id }})">
                                                    '<i class="fa fa-window-close mr-2" aria-hidden="true"></i>Remove Item</button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Requisition Product Item List Ends Here -->
                        @if(has_access('InterDepartmentRequisitionController@update'))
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







