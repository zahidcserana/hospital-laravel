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
                        <li class="breadcrumb-item"><a href="{{ url('/goods-recieve-note') }}">Goods Receive Note</a></li>
                        <li class="breadcrumb-item active">Create New</li>
                    </ol>
                </div>
                <h4 class="page-title">Goods Receive Note</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Create New Goods Receive Note</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" id="createform" method="POST" action="{{ url('goods-recieve-note') }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf

                        <input id="branch_id" name="branch_id" value="{{ $row->branch_id }}" type="hidden">
                        <input id="store_id" name="store_id" value="{{ $row->store_id }}" type="hidden">
                        <input id="requisition_id" name="requisition_id" value="{{ $row->requisition_id }}" type="hidden">
                        <input id="issue_id" name="issue_id" value="{{ $row->id }}" type="hidden">
                        <input id="new_grn_serial" name="new_grn_serial" value="{{ $new_grn_serial }}" type="hidden">

                        <div class="form-group col-md-3">
                            <label for="goods_recieve_date">Date <span class="text-danger">*</span></label>

                            <input id="goods_recieve_date" type="text" placeholder="Date *" class="form-control{{ $errors->has('issue_date') ? ' is-invalid' : '' }}" name="goods_recieve_date" value="{{ old('goods_recieve_date', date('Y-m-d')) }}" required autocomplete="off"  data-provide="datepicker" data-date-format="yyyy-mm-dd">

                            @if ($errors->has('goods_recieve_date'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('goods_recieve_date') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="requisition_number">Procurement Requisition Number <span class="text-danger">*</span></label>

                            <input id="requisition_number" type="text" placeholder="Requisition Number *" class="form-control{{ $errors->has('requisition_number') ? ' is-invalid' : '' }}" name="requisition_number" value="{{ old('requisition_number', $row->requisition_number) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('requisition_number'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('requisition_number') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="issue_number">Procurement Issue Note Number <span class="text-danger">*</span></label>

                            <input id="issue_number" type="text" placeholder="Issue Number *" class="form-control{{ $errors->has('issue_number') ? ' is-invalid' : '' }}" name="issue_number" value="{{ old('issue_number', $row->issue_number) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('issue_number'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('issue_number') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="goods_recieve_number">Goods Recieve Note Number <span class="text-danger">*</span></label>

                            <input id="goods_recieve_number" type="text" placeholder="Goods Recieve Number *" class="form-control{{ $errors->has('goods_recieve_number') ? ' is-invalid' : '' }}" name="goods_recieve_number" value="{{ old('goods_recieve_number', generate_custom_serial('GRN',4,'Ymd',5).sprintf("%05d", $new_grn_serial)) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('goods_recieve_number'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('goods_recieve_number') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-12">
                            <label for="description">Remarks </label>

                            <textarea class="form-control" id="remarks"
                                      name="remarks" rows="3"
                                      placeholder="Remarks">{{old('remarks')}}</textarea>
                        </div>

                        <!-- Requisition Product Item List Starts Here -->
                        <div class="col-md-12" id="requisition_item_area mt-4">
                            <div class="table-responsive">
                                <table id="product_table" class="table table-bordered">
                                    <thead class="thead-dark">
                                    <tr>
                                        <th colspan="9" class="text-center text-light"><i class="fa fa-list mr-2"></i> Product List</th>
                                    </tr>
                                    <tr>
                                        <th scope="col">
                                            <input class="checkedAll" type="checkbox" name="checkedAll" onclick="checkAll()"> Accept All
                                        </th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Unit Price</th>
                                        <th scope="col">Challan Qty.</th>
                                        <th scope="col">Physical Qty.</th>
                                        <th scope="col">Challan No.</th>
                                        <th scope="col">Challan Date.</th>
                                        <th scope="col">Supplier</th>
                                        <th scope="col">Supplier Contact Person</th>
                                    </tr>
                                    </thead>
                                    <tbody id="product_table_body">
                                    @if(!blank($row->getIssueItems))
                                        @foreach($row->getIssueItems as $item)
                                            <tr id="ptr_{{$item->id}}">
                                                <td>
                                                    <div>
                                                        <input class="acceptedItems" id="acceptedItems_{{$item->id}}" type="checkbox" name="accepted[]" value="1"> Accept
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="font-weight-bold">{{ $item->getProduct->name??'' }}</span>
                                                    <br>
                                                    <span class="badge badge-pill badge-danger p-1">
                                                        {{ $item->getCategory->name??'' }}
                                                    </span><br>
                                                    ({{ $item->getBrand->name??'' }})
                                                    <input id="category_id_{{$item->id}}" name="category_id[]" value="{{ $item->category_id }}" type="hidden">
                                                    <input id="product_id_{{$item->id}}" name="product_id[]" value="{{ $item->product_id }}" type="hidden">
                                                    <input id="brand_id_{{$item->id}}" name="brand_id[]" value="{{ $item->brand_id }}" type="hidden">
                                                    <input id="unit_id_{{$item->id}}" name="unit_id[]" value="{{ $item->unit_id }}" type="hidden">
                                                </td>
                                                <td>
                                                    <input style="width: 100px;" id="purchased_price_{{$item->id}}" type="number" placeholder="Price *" class="form-control price" name="purchased_price[]" value="{{ old('purchased_price', $item->purchased_price??'') }}"  autocomplete="off" min="1" required>
                                                    <div class="valid-tooltip">
                                                        Looks good!
                                                    </div>
                                                    <div class="invalid-tooltip">
                                                        Please Enter Price.
                                                    </div>
                                                </td>
                                                <td>
                                                    <input id="challan_quantity_{{$item->id}}" name="challan_quantity[]" value="{{ old('challan_quantity',$item->purchased_quantity??'') }}" type="number" placeholder="Challan Quantity *" class="form-control" required autofocus autocomplete="off" min="1" max="{{$item->purchased_quantity}}">
                                                    {{ $item->getUnit->name??'' }}
                                                </td>
                                                <td>
                                                    <input id="physical_quantity_{{$item->id}}" type="number" placeholder="Physical Quantity *" class="form-control" name="physical_quantity[]" value="{{ old('physical_quantity',$item->purchased_quantity??'') }}" required autofocus autocomplete="off" min="1" max="{{$item->purchased_quantity}}">
                                                    {{ $item->getUnit->name??'' }}
                                                </td>
                                                <td>
                                                    <input id="challan_no_{{$item->id}}" type="text" placeholder="Challan No. *" class="form-control" name="challan_no[]" value="{{ old('challan_no') }}" required autofocus autocomplete="off">
                                                </td>
                                                <td>
                                                    <input id="challan_date_{{$item->id}}" type="text" placeholder="Challan Date *" class="form-control" name="challan_date[]" value="{{ old('challan_date', date('Y-m-d')) }}" required autocomplete="off"  data-provide="datepicker" data-date-format="yyyy-mm-dd">
                                                </td>
                                                <td>
                                                    <select style="width: 175px;" class="form-control" id="supplier_id_{{$item->id}}" name="supplier_id[]" onchange="getSupplierContact({{$item->id}}, this.value)" autocomplete="off" data-toggle="select2" required>
                                                        <option value=''>Select *</option>
                                                        @foreach($suppliers as $supplier)
                                                            <option <?php if(old('supplier_id')==$supplier->id){echo 'selected';};?> value="{{ $supplier->id }}">{{ $supplier->name }} ({{ $supplier->code }})</option>
                                                        @endforeach
                                                    </select>
                                                    <div class="valid-tooltip">
                                                        Looks good!
                                                    </div>
                                                    <div class="invalid-tooltip">
                                                        Please Select Supplier.
                                                    </div>
                                                </td>
                                                <td>
                                                    <select style="width: 175px;" class="form-control" id="supplier_contact_id_{{$item->id}}" name="supplier_contact_id[]" autocomplete="off" data-toggle="select2" required>
                                                        <option value=''>Select *</option>
                                                    </select>
                                                    <div class="valid-tooltip">
                                                        Looks good!
                                                    </div>
                                                    <div class="invalid-tooltip">
                                                        Please Select Supplier.
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Requisition Product Item List Ends Here -->
                        @if(has_access('GoodsReceiveNoteController@store'))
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
        function checkAll() {

            var checkedAll = $('input[name=checkedAll]:checked').val();
            if(checkedAll){
                $('.acceptedItems').attr('checked', true);
            }else{
                $('.acceptedItems').attr('checked', false);
            }

        }
        function getSupplierContact(item_id, supplier_id) {
            $('#supplier_contact_id_'+item_id).empty().data('options');
            $('#supplier_contact_id_'+item_id).append('<option value="">Select *</option>');

            //var supplier_id = $('#supplier_contact_id_'+item_id+'option:selected').val();

            $.ajax({
                type: "GET",
                url: "/get-supplier-contact/"+supplier_id,
                success: function( data ) {
                    $.each(data.data, function (index, value) {
                        $('#supplier_contact_id_'+item_id).append('<option value="'+value.id+'">'+value.contact_person_name+'</option>');
                    });
                }
            });
        }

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
                            url: "{{ url('store-temp-requisition-items') }}",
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







