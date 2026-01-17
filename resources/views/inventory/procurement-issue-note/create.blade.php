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
                            <li class="breadcrumb-item"><a href="{{ url('/procurement-requisition') }}">Procurement Issue Note</a></li>
                            <li class="breadcrumb-item active">Create New</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Procurement Issue Note</h4>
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
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Create New Procurement Issue Note</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($errors->any())
                            {{ implode('', $errors->all('<div>:message</div>')) }}
                        @endif
                        <form class="border border-secondary p-4 rounded-lg row justify-content-between needs-validation" id="createform" method="POST" action="{{ url('procurement-issue-note') }}" enctype="multipart/form-data" autocomplete="off" novalidate>
                            @csrf

                            <input id="branch_id" name="branch_id" value="{{ $row->branch_id??'' }}" type="hidden">
                            <input id="store_id" name="store_id" value="{{ $row->store_id??'' }}" type="hidden">
                            <input id="requisition_id" name="requisition_id" value="{{ $row->id??'' }}" type="hidden">
                            <input id="new_pin_serial" name="new_pin_serial" value="{{ $new_pin_serial }}" type="hidden">

                            <div class="form-group col-md-3">
                                <label for="issue_date">Date <span class="text-danger">*</span></label>

                                <input id="issue_date" type="text" placeholder="Date *" class="form-control{{ $errors->has('issue_date') ? ' is-invalid' : '' }}" name="issue_date" value="{{ old('issue_date', date('yy-m-d')) }}" required autofocus autocomplete="off" readonly>

                                @if ($errors->has('issue_date'))
                                    <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('issue_date') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="requisition_number">Requisition Number <span class="text-danger">*</span></label>

                                <input id="requisition_number" type="text" placeholder="Requisition Number *" class="form-control{{ $errors->has('requisition_number') ? ' is-invalid' : '' }}" name="requisition_number" value="{{ old('requisition_number', $row->requisition_number??'') }}" required autofocus autocomplete="off" readonly>

                                @if ($errors->has('requisition_number'))
                                    <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('requisition_number') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="issue_number">Procurement Issue Number <span class="text-danger">*</span></label>

                                <input id="issue_number" type="text" placeholder="Issue Number *" class="form-control{{ $errors->has('issue_number') ? ' is-invalid' : '' }}" name="issue_number" value="{{ old('issue_number', generate_custom_serial('PIN',4,'Ymd',5).sprintf("%05d", $new_pin_serial)) }}" required autofocus autocomplete="off" readonly>

                                @if ($errors->has('issue_number'))
                                    <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('issue_number') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3">
                                <label for="work_order_number">Work Order Number <span class="text-danger">*</span></label>

                                <input id="work_order_number" type="text" placeholder="Work Order Number *" class="form-control{{ $errors->has('work_order_number') ? ' is-invalid' : '' }}" name="work_order_number" value="{{ old('work_order_number') }}" required autofocus autocomplete="off">

                                @if ($errors->has('work_order_number'))
                                    <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('work_order_number') }}</strong>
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
                                            <th scope="col">Product</th>
                                            <th scope="col">Unit</th>
                                            <th scope="col">Unit Price</th>
                                            <th scope="col">Requisition Qty</th>
                                            <th scope="col">Purchased Qty</th>
                                            <th scope="col">Rest Qty</th>
                                            <th scope="col">Local Purchase</th>
                                            <th scope="col">Partial Purchase</th>
                                            <th scope="col">Supplier</th>
                                        </tr>
                                        </thead>
                                        <tbody id="product_table_body">
                                        @if(!blank($row->getRequisitionItems))
                                            @foreach($row->getRequisitionItems as $item)
                                                <tr id="ptr_{{$item->id}}">
                                                    <td>
                                                        <span class="font-weight-bold">{{ $item->getProduct->name??'' }}</span>
                                                        <br>
                                                        <span class="badge badge-pill badge-danger p-1">
                                                        {{ $item->getCategory->name??'' }}
                                                    </span><br>
                                                        ({{ $item->getBrand->name??'' }})

                                                        <input id="category_id_{{$item->id}}" name="category_id[]" value="{{ $item->category_id }}" type="hidden">
                                                        <input id="brand_id_{{$item->id}}" name="brand_id[]" value="{{ $item->brand_id }}" type="hidden">
                                                        <input id="product_id_{{$item->id}}" name="product_id[]" value="{{ $item->product_id }}" type="hidden">
                                                    </td>
                                                    <td>
                                                        {{ $item->getUnit->name??'' }}
                                                        <input id="unit_id_{{$item->id}}" name="unit_id[]" value="{{ $item->unit_id }}" type="hidden">
                                                    </td>
                                                    <td>
                                                        <input id="purchased_price_{{$item->id}}" type="number" placeholder="Price *" class="form-control price" name="purchased_price[]" value="{{ old('purchased_price') }}"  autocomplete="off" min="1" required>
                                                        <div class="valid-tooltip">
                                                            Looks good!
                                                        </div>
                                                        <div class="invalid-tooltip">
                                                            Please Enter Price.
                                                        </div>
                                                    </td>
                                                    <td>
                                                        {{ $item->quantity }}
                                                        <input id="old_quantity_{{$item->id}}" name="old_quantity[]" value="{{ $item->quantity }}" type="hidden">
                                                    </td>
                                                    <td>
                                                        <input id="new_quantity_{{$item->id}}" type="number" placeholder="Quantity *" class="form-control" name="new_quantity[]" onchange="showRestQuantityInput({{$item->id}})" value="{{ old('new_quantity',$item->quantity??'') }}" required autofocus autocomplete="off" min="1" max="{{$item->quantity}}">
                                                    </td>
                                                    <td>
                                                        <input id="rest_quantity_{{$item->id}}" type="number" placeholder="Rest Qty *" class="form-control" name="rest_quantity[]" value="{{ old('rest_quantity'),0 }}" min="0" readonly>
                                                        <input id="purchase_type_{{$item->id}}" type="hidden" class="form-control" name="purchase_type[]" value="" >
                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-3">
                                                            <div class="checkbox checkbox-success mb-2 mr-2">
                                                                <input onchange="splitItemQuantity({{$item->id}})" id="local_purchase_{{$item->id}}" name="local_purchase[]" value="{{ old('local_purchase', 0) }}" type="checkbox">
                                                                <label for="local_purchase_{{$item->id}}">Yes</label>
                                                            </div>
{{--                                                            <input id="is_local_purchase_{{$item->id}}" type="hidden" class="form-control" name="is_local_purchase[]" value="0" >--}}
                                                            {{--<input id="local_quantity_{{$item->id}}" type="number" placeholder="Quantity *" class="form-control" name="local_quantity[]" onchange="splitItemQuantityAlt({{$item->id}})" value="{{ old('local_quantity'),0 }}" autofocus autocomplete="off" min="0" max="{{$item->quantity}}" style="display:none;">--}}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-3">
                                                            <div class="checkbox checkbox-success mb-2 mr-2">
                                                                <input onchange="splitItemQuantity({{$item->id}})" id="partial_purchase_{{$item->id}}" name="partial_purchase[]" value="{{ old('partial_purchase', 0) }}" type="checkbox">
                                                                <label for="partial_purchase_{{$item->id}}">Yes</label>
                                                            </div>
{{--                                                            <input id="is_partial_purchase_{{$item->id}}" type="hidden" class="form-control" name="is_partial_purchase[]" value="0" >--}}
                                                            {{--<input id="partial_quantity_{{$item->id}}" type="number" placeholder="Quantity *" class="form-control" name="partial_quantity[]" onchange="splitItemQuantityAlt({{$item->id}})" value="{{ old('partial_purchase'),0 }}" autofocus autocomplete="off" min="0" max="{{$item->quantity}}" style="display:none;">--}}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <select class="w-100 form-control supplier" id="supplier_id_{{$item->id}}" name="supplier_id[]" autocomplete="off" data-toggle="select2" required>
                                                            <option value=''>Select Supplier *</option>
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
                                                </tr>
                                            @endforeach
                                        @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- Requisition Product Item List Ends Here -->
                            @if(has_access('ProcurementIssueNoteController@store'))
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

    <!-- Plugin js-->
    <script src="{{ URL::asset('assets/libs/parsleyjs/parsleyjs.min.js')}}"></script>

    <!-- Validation init js-->
    <script src="{{ URL::asset('assets/js/pages/form-validation.init.js')}}"></script>
@endsection
@section('script-bottom')
    <script type="text/javascript">
        function showRestQuantityInput(id){
            var old_qty = $('#old_quantity_'+id).val();
            var new_qty = $('#new_quantity_'+id).val();
            if(old_qty!=new_qty){
                var rest_qty = ((old_qty-0)-(new_qty-0));
                $('#rest_quantity_'+id).val(rest_qty);
            } else {
                $('input#is_local_purchase_'+id).val(0);
                $('input#is_partial_purchase_'+id).val(0);
                var new_rest_qty = ((old_qty-0)-(new_qty-0));
                if(new_rest_qty===0){
                    $('#rest_quantity_'+id).val('');
                }else{
                    $('#rest_quantity_'+id).val(new_rest_qty);
                }
                $('input#local_purchase_'+id).prop('checked', false);
                $('input#partial_purchase_'+id).prop('checked', false);
                Swal.fire("Cancelled!", "Old item quantity and new item quantity is same. Please reduce new item quantity to split and process this item.", "error");
            }
        }

        function splitItemQuantity(id){
            var old_qty = $('#old_quantity_'+id).val();
            var new_qty = $('#new_quantity_'+id).val();

            if(old_qty!=new_qty){
                if($('input#local_purchase_'+id).is(":checked")){
                    $('input#partial_purchase_'+id).prop('checked', false);
                    // $('input#partial_purchase_'+id).val(0);
                    $('#purchase_type_'+id).val('local');
                }else if($('input#partial_purchase_'+id).is(":checked")){
                    $('input#local_purchase_'+id).prop('checked', false);
                    // $('input#local_purchase_'+id).val(0);
                    $('#purchase_type_'+id).val('partial');
                } else {
                    $('#purchase_type_'+id).val('');
                    // $('input#partial_purchase_'+id).val(0);
                    // $('input#local_purchase_'+id).val(0);
                }
            } else {
                // $('input#partial_purchase_'+id).val(1);
                // $('input#local_purchase_'+id).val(1);
                $('input#local_purchase_'+id).prop('checked', false);
                $('input#partial_purchase_'+id).prop('checked', false);
                Swal.fire("Cancelled!", "Old item quantity and new item quantity is same. Please reduce new item quantity to split and process this item.", "error");
            }
        }

        /*function splitItemQuantityAlt(id){
            var old_qty = $('#old_quantity_'+id).val();
            var local_qty = $('#local_quantity_' + id).val();
            var new_qty = (old_qty - local_qty);
            if(new_qty>=0){
                $('#new_quantity_' + id).val(new_qty);
            }

            if(old_qty!=new_qty){
                // $('input#local_purchase_'+id).prop('checked', true);
            } else {
                $('input#local_purchase_'+id).prop('checked', false);
                $('#local_quantity_'+id).hide();
                Swal.fire("Cancelled!", "Old item quantity and new item quantity is same. Please reduce new item quantity to split and process this item to local purchase.", "error");
            }
        }*/

        $(function() {
            $("#btnSubmit").on('click', function (event) {
                event.preventDefault();
                var el = $(this);
                el.prop('disabled', true);

                $('#createform').submit();
                setTimeout(function(){el.prop('disabled', false); }, 3000);
            });
        });
    </script>
@endsection







