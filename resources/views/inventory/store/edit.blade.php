@extends('layouts.master')
@section('css')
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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/store') }}">Store</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Store</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Edit Store</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" method="POST" action="{{ url('store') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group col-md-6">
                            <label for="name">Name <span class="text-danger">*</span></label>

                            <input id="name" type="text" placeholder="Name *" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name', $row->name) }}" required autofocus autocomplete="off">

                            @if ($errors->has('name'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="branch_id">Branch <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('branch_id') ? ' is-invalid' : '' }}" id="branch_id" name="branch_id" required autofocus autocomplete="off" data-toggle="select2">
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
                            <label for="store_type_id">Store Type <span class="text-danger">*</span></label>

                            <select class="w-100 form-control {{ $errors->has('store_type_id') ? ' is-invalid' : '' }}" id="store_type_id" name="store_type_id" required autofocus autocomplete="off" data-toggle="select2">
                                <option value=''>Select Store Type *</option>
                                @foreach($storetypes as $storetype)
                                    <option <?php if(old('store_type_id', $row->store_type_id)==$storetype->id){echo 'selected';};?> value="{{ $storetype->id }}">{{ $storetype->name }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('store_type_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('store_type_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-6">
                            <label for="name">Email <span class="text-danger">*</span></label>

                            <input id="email" type="email" placeholder="Email *" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email', $row->email) }}" required autocomplete="off">

                            @if ($errors->has('email'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-6">
                            <label for="mobile">Mobile Number <span class="text-danger">*</span></label>

                            <input id="mobile" placeholder="Mobile Number *" type="text" class="form-control{{ $errors->has('mobile') ? ' is-invalid' : '' }}" name="mobile" value="{{ old('mobile', $row->mobile) }}" required autofocus autocomplete="off">

                            @if ($errors->has('mobile'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('mobile') }}</strong>
                                </span>
                            @endif

                            @if(session('invalidMobileNumber'))
                                <span style="color: red">
                                    <strong>{{ session('invalidMobileNumber') }}</strong>
                                </span>
                            @endif
                        </div>
                        @if(has_access('StoreController@update'))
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
    <!-- Select 2 Plugin-->
    <script src="{{ URL::asset('assets/libs/select2/select2.min.js')}}"></script>

    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/form-advanced.init.js')}}"></script>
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






