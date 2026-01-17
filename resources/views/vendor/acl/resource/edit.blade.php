@extends('layouts.master')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="/resource">Resource</a></li>
                            <li class="breadcrumb-item active">Edit Resource</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Resource</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->
    </div> <!-- container -->
    <div class="container-fluid">
    @if (count($errors) > 0)
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-primary">
            <h4 class="text-light">Edit Resource</h4>
        </div>
        <div class="card-body">
            <form class="form-horizontal" role="form" method="POST" action="{{ url('/resource/update',['id' => $id]) }}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <div class="form-group row">
                    <label class="col-md-2 control-label">Name</label>
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="name" value="{{ ($old = old('name'))?$old:$resource->name }}" required>
                        <small class="form-text text-muted">Example: Create Resource.</small>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-2 control-label">Controller</label>
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="controller" value="{{ ($old = old('controller'))?$old:$resource->controller }}" required>
                        <small class="form-text text-muted">Example: Resource.</small>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-2 control-label">Action</label>
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="action" value="{{ ($old = old('action'))?$old:$resource->action }}" required>
                        <small class="form-text text-muted">Example: App\Http\Controllers\ResourceController@create.</small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-10 offset-md-2">
                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
