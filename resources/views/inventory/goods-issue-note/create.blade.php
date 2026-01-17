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
                        <li class="breadcrumb-item"><a href="{{ url('/goods-issue-note') }}">Goods Issue Note</a></li>
                        <li class="breadcrumb-item active">Create New</li>
                    </ol>
                </div>
                <h4 class="page-title">Goods Issue Note</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Create New Goods Issue Note</h4>
                    </div>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        {{ implode('', $errors->all('<div>:message</div>')) }}
                    @endif
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between needs-validation" id="createform" method="POST" action="{{ url('goods-issue-note') }}" enctype="multipart/form-data" autocomplete="off" novalidate>
                        @csrf

                        <input id="requisition_id" name="requisition_id" value="{{ $row->id }}" type="hidden">
                        <input id="new_gin_serial" name="new_gin_serial" value="{{ $new_gin_serial }}" type="hidden">

                        <div class="form-group col-md-4">
                            <label for="issue_date">Date <span class="text-danger">*</span></label>

                            <input id="issue_date" type="text" placeholder="Date *" class="form-control{{ $errors->has('issue_date') ? ' is-invalid' : '' }}" name="issue_date" value="{{ old('issue_date', date('yy-m-d')) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('issue_date'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('issue_date') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="requisition_number">Inter Department Requisition Number <span class="text-danger">*</span></label>

                            <input id="requisition_number" type="text" placeholder="Requisition Number *" class="form-control{{ $errors->has('requisition_number') ? ' is-invalid' : '' }}" name="requisition_number" value="{{ old('requisition_number', $row->requisition_number) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('requisition_number'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('requisition_number') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="issue_number">Goods Issue Number <span class="text-danger">*</span></label>

                            <input id="issue_number" type="text" placeholder="Issue Number *" class="form-control{{ $errors->has('issue_number') ? ' is-invalid' : '' }}" name="issue_number" value="{{ old('issue_number', generate_custom_serial('GIN',4,'Ymd',5).sprintf("%05d", $new_gin_serial)) }}" required autofocus autocomplete="off" readonly>

                            @if ($errors->has('issue_number'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('issue_number') }}</strong>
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
                                    <option <?php if(old('store_id')==$store->id){echo 'selected';};?> value="{{ $store->id }}">{{ $store->name }} - {{ $store->id }}</option>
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
                                        <th scope="col">Category</th>
                                        <th scope="col">Brand</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Unit</th>
                                        <th scope="col">Requested Quantity</th>
                                        <th scope="col">Issued Quantity</th>
                                        <th scope="col">Usage(Monthly)</th>
                                        <th scope="col">Present Stock</th>

                                    </tr>
                                    </thead>
                                    <tbody id="product_table_body">
                                    @if(!blank($row->getInterDepartmentRequisitionItems))
                                        @foreach($row->getInterDepartmentRequisitionItems as $item)
                                            <tr id="ptr_{{$item->id}}">
                                                <td>
                                                    {{ $item->getCategory->name??'' }}
                                                    <input id="category_id_{{$item->id}}" name="category_id[]" value="{{ $item->category_id }}" type="hidden">
                                                </td>
                                                <td>
                                                    {{ $item->getBrand->name??'' }}
                                                    <input id="brand_id_{{$item->id}}" name="brand_id[]" value="{{ $item->brand_id }}" type="hidden">
                                                </td>
                                                <td>
                                                    {{ $item->getProduct->name??'' }} - {{ $item->getProduct->id??'' }}
                                                    <input id="product_id_{{$item->id}}" name="product_id[]" value="{{ $item->product_id }}" type="hidden">
                                                </td>
                                                <td>
                                                    {{ $item->getUnit->name??'' }}
                                                    <input id="unit_id_{{$item->id}}" name="unit_id[]" value="{{ $item->unit_id }}" type="hidden">
                                                </td>
                                                <td>
                                                    {{ $item->quantity }}
                                                    <input id="requested_quantity_{{$item->id}}" name="requested_quantity[]" value="{{ $item->quantity }}" type="hidden">
                                                </td>
                                                <td>
                                                    <input id="issued_quantity_{{$item->id}}" type="number" placeholder="Quantity *" class="form-control" name="issued_quantity[]"  value="{{ old('issued_quantity',$item->quantity??'') }}" required autofocus autocomplete="off" min="1" max="{{$item->quantity}}">
                                                </td>
                                                <td></td>
                                                <td>{{ $item->getItemPresentStock() }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Requisition Product Item List Ends Here -->
                        @if(has_access('GoodsIssueNoteController@store'))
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
        function showLocalQuantityInput(id){
            var old_qty = $('#old_quantity_'+id).val();
            var new_qty = $('#new_quantity_'+id).val();
            if(old_qty!=new_qty){
                // $('input#local_purchase_'+id).prop('checked', true);
                $('input#is_local_purchase_'+id).val(1);
                var local_qty = (old_qty-new_qty);
                $('#local_quantity_'+id).val(local_qty);
                $('#local_quantity_'+id).show();
            } else {
                $('input#is_local_purchase_'+id).val(0);
                $('input#local_purchase_'+id).prop('checked', false);
                $('#local_quantity_'+id).hide();
                Swal.fire("Cancelled!", "Old item quantity and new item quantity is same. Please reduce new item quantity to split and process this item to local purchase.", "error");
            }
        }

        function splitItemQuantity(id){
            var old_qty = $('#old_quantity_'+id).val();
            var new_qty = $('#new_quantity_'+id).val();
            var local_qty = (old_qty - new_qty);
            if(local_qty>=0){
                $('#local_quantity_' + id).val(local_qty);
                $('#local_quantity_' + id).show();
            }

            if(old_qty!=new_qty){
                // $('input#local_purchase_'+id).prop('checked', true);
            } else {
                $('input#local_purchase_'+id).prop('checked', false);
                $('#local_quantity_'+id).hide();
                Swal.fire("Cancelled!", "Old item quantity and new item quantity is same. Please reduce new item quantity to split and process this item to local purchase.", "error");
            }
        }

        function splitItemQuantityAlt(id){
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
        }

        $(function() {
            $("#btnSubmit").on('click', function (event) {
                event.preventDefault();
                var el = $(this);
                el.prop('disabled', true);

                $('#createform').submit();
                setTimeout(function(){el.prop('disabled', false); }, 3000);
                //Swal.fire("Cancelled!", "Please Fill Up All Required Fields Properly!", "error");
            });
        });
    </script>
@endsection







