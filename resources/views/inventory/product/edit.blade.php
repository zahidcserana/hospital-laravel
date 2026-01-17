@extends('layouts.master')
@section('css')
    <!-- Plugins css -->
    <link href="{{ URL::asset('assets/libs/flatpickr/flatpickr.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/clockpicker/clockpicker.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- Select 2 Plugin-->
    <link href="{{ URL::asset('assets/libs/select2/select2.min.css')}}" rel="stylesheet" type="text/css" />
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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/product') }}">Product</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Product</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Edit Product</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" method="POST" action="{{ url('product') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group col-md-3">
                            <label for="code">Product Code <span class="text-danger">*</span></label>

                            <input id="code" type="text" placeholder="Product Code *" class="form-control{{ $errors->has('code') ? ' is-invalid' : '' }}" name="code" value="{{ old('code', $row->code) }}" required autofocus autocomplete="off">

                            @if ($errors->has('code'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('code') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="name">Product Name <span class="text-danger">*</span></label>

                            <input id="name" type="text" placeholder="Product Name *" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name', $row->name) }}" required autofocus autocomplete="off">

                            @if ($errors->has('name'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="description">Description </label>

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
                            <label for="supplier_id">Supplier <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('supplier_id') ? ' is-invalid' : '' }}" id="supplier_id" name="supplier_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Supplier *</option>
                                @foreach($suppliers as $supplier)
                                    <option <?php if(old('supplier_id', $row->supplier_id)==$supplier->id){echo 'selected';};?> value="{{ $supplier->id }}">{{ $supplier->code }} - {{ $supplier->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('supplier_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('supplier_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="unit_id">Unit <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('unit_id') ? ' is-invalid' : '' }}" id="unit_id" name="unit_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Unit *</option>
                                @foreach($units as $unit)
                                    <option <?php if(old('unit_id', $row->unit_id)==$unit->id){echo 'selected';};?> value="{{ $unit->id }}">{{ $unit->code }} - {{ $unit->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('unit_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('unit_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="brand_id">Brand <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('brand_id') ? ' is-invalid' : '' }}" id="brand_id" name="brand_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Brand *</option>
                                @foreach($brands as $brand)
                                    <option <?php if(old('brand_id', $row->brand_id)==$brand->id){echo 'selected';};?> value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('brand_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('brand_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="category_id">Category <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('category_id') ? ' is-invalid' : '' }}" id="category_id" name="category_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Category *</option>
                                @foreach($categories as $category)
                                    <option <?php if(old('category_id', $row->category_id)==$category->id){echo 'selected';};?> value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('category_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('category_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="expiry_date">Expiry Date </label>

                            <input id="basic-datepicker" type="text" placeholder="yyyy-mm-dd *" class="form-control {{ $errors->has('expiry_date') ? ' is-invalid' : '' }}" name="expiry_date" value="{{ old('expiry_date', $row->expiry_date) }}" required autocomplete="off">

                            @if ($errors->has('expiry_date'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('expiry_date') }}</strong>
                                    </span>
                            @endif
                        </div>
                        @if(has_access('ProductController@update'))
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
    <!-- Plugins js-->
    <script src="{{ URL::asset('assets/libs/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{ URL::asset('assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.js')}}"></script>
    <script src="{{ URL::asset('assets/libs/clockpicker/clockpicker.min.js')}}"></script>
    <script src="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/form-pickers.init.js')}}"></script>

    <!-- Select 2 Plugin-->
    <script src="{{ URL::asset('assets/libs/select2/select2.min.js')}}"></script>

    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/form-advanced.init.js')}}"></script>

    <script type="text/javascript">
        $(function() {
            /*
            *  prevent multiple form submit
            */

            function formSubmit(form)
            {
                $('#formSubmit').prop('disabled', true);
                return true;
            }
        });
    </script>
@endsection






