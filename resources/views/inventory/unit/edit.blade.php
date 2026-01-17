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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/unit') }}">Units</a></li>
                        <li class="breadcrumb-item active">Edit Unit</li>
                    </ol>
                </div>
                <h4 class="page-title">Units</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
</div> <!-- container -->
<!-- /.content-header -->
<div class="container-fluid">
    <!-- CRUD Messages -->
    @include('layouts.msg')
    <!-- Main row -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title text-light"><i class="fa fa-pencil-square" aria-hidden="true"></i> Edit Unit</h3>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" method="POST" action="{{ url('unit') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group col-md-6">
                            <label for="name">Unit Name <span class="text-danger">*</span></label>

                            <input id="name" type="text" placeholder="Unit Name *" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name', $row->name) }}" required autofocus autocomplete="off">

                            @if ($errors->has('name'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-6">
                            <label for="code">Unit Short Code <span class="text-danger">*</span></label>

                            <input id="code" type="text" placeholder="Unit Short Code *" class="form-control{{ $errors->has('code') ? ' is-invalid' : '' }}" name="code" value="{{ old('code', $row->code) }}" required autofocus autocomplete="off">

                            @if ($errors->has('code'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('code') }}</strong>
                                    </span>
                            @endif
                        </div>
                        @if(has_access('UnitController@update'))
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






