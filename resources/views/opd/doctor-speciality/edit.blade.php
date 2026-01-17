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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Opd</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/doctor-speciality') }}">Doctor Speciality</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Doctor Speciality</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Edit Doctor Speciality</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" method="POST" action="{{ url('doctor-speciality') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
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

                        <div class="form-group col-md-6">
                            <label for="description">Description <span class="text-danger">*</span></label>

                            <input id="description" type="text" placeholder="Description *" class="form-control{{ $errors->has('description') ? ' is-invalid' : '' }}" name="description" value="{{ old('description', $row->description) }}" required autofocus autocomplete="off">

                            @if ($errors->has('description'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('description') }}</strong>
                                </span>
                            @endif
                        </div>
                        @if(has_access('CategoryController@update'))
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






