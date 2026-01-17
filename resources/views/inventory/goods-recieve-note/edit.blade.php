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
                        <li class="breadcrumb-item"><a href="{{ url('/goods-recieve-note') }}">Goods Receive Note</a></li>
                        <li class="breadcrumb-item active">Edit</li>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Edit Goods Receive Note</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" method="POST" action="{{ url('goods-recieve-note') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group col-md-3">
                            <label for="branch_id">Branch <span class="text-danger">*</span></label>

                            <select class="w-100 form-control select2{{ $errors->has('branch_id') ? ' is-invalid' : '' }}" id="branch_id" name="branch_id" required autofocus autocomplete="off">
                                <option value=''>Select Branch *</option>
                                @foreach($branches as $branch)
                                    <option <?php if(old('branch_id', $row->branch_id)==$branch->id){echo 'selected';};?> value="{{ $branch->id }}">{{ $branch->name }}</option>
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

                            <select class="w-100 form-control select2{{ $errors->has('store_id') ? ' is-invalid' : '' }}" id="store_id" name="store_id" required autofocus autocomplete="off">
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

                        <div class="form-group col-md-3">
                            <label for="supplier_id">Supplier <span class="text-danger">*</span></label>

                            <select class="w-100 form-control select2{{ $errors->has('supplier_id') ? ' is-invalid' : '' }}" id="supplier_id" name="supplier_id" required autofocus autocomplete="off">
                                <option value=''>Select Supplier *</option>
                                @foreach($suppliers as $supplier)
                                    <option <?php if(old('supplier_id', $row->supplier_id)==$supplier->id){echo 'selected';};?> value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('supplier_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('supplier_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="product_id">Product <span class="text-danger">*</span></label>

                            <select class="w-100 form-control select2{{ $errors->has('product_id') ? ' is-invalid' : '' }}" id="product_id" name="product_id" required autofocus autocomplete="off">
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

                        <div class="form-group col-md-3">
                            <label for="batch">Batch <span class="text-danger">*</span></label>

                            <input id="batch" type="text" placeholder="Batch *" class="form-control{{ $errors->has('batch') ? ' is-invalid' : '' }}" name="batch" value="{{ old('batch', $row->batch) }}" required autofocus autocomplete="off">

                            @if ($errors->has('batch'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('batch') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="quantity">Quantity <span class="text-danger">*</span></label>

                            <input id="quantity" type="number" placeholder="Quantity *" class="form-control{{ $errors->has('quantity') ? ' is-invalid' : '' }}" name="quantity" value="{{ old('quantity', $row->quantity) }}" required autofocus autocomplete="off">

                            @if ($errors->has('quantity'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('quantity') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="unit_price">Unit Price <span class="text-danger">*</span></label>

                            <input id="unit_price" type="number" placeholder="Unit Price *" class="form-control{{ $errors->has('unit_price') ? ' is-invalid' : '' }}" name="unit_price" value="{{ old('unit_price', $row->unit_price) }}" required autofocus autocomplete="off">

                            @if ($errors->has('unit_price'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('unit_price') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="total_price">Total Price <span class="text-danger">*</span></label>

                            <input id="total_price" type="number" placeholder="Total Price *" class="form-control{{ $errors->has('total_price') ? ' is-invalid' : '' }}" name="total_price" value="{{ old('total_price', $row->total_price) }}" required autofocus autocomplete="off">

                            @if ($errors->has('total_price'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('total_price') }}</strong>
                                </span>
                            @endif
                        </div>
                        @if(has_access('GoodsReceiveNoteController@update'))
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






