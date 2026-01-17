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
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/supplier') }}">Supplier</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
                <h4 class="page-title">Supplier</h4>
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
                        <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i> Edit Supplier</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form class="border border-secondary p-4 rounded-lg row justify-content-between" method="POST" action="{{ url('supplier') }}/{{ $row->id }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">

                        <div class="form-group col-md-3">
                            <label for="code">Supplier Code <span class="text-danger">*</span></label>

                            <input id="code" type="text" placeholder="Supplier Code *" class="form-control{{ $errors->has('code') ? ' is-invalid' : '' }}" name="code" value="{{ old('code', $row->code) }}" required autofocus autocomplete="off">

                            @if ($errors->has('code'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('code') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="name">Supplier Name <span class="text-danger">*</span></label>

                            <input id="name" type="text" placeholder="Supplier Name *" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name', $row->name) }}" required autofocus autocomplete="off">

                            @if ($errors->has('name'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="name">Email <span class="text-danger">*</span></label>

                            <input id="email" type="email" placeholder="Email *" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email', $row->email) }}" required autocomplete="off">

                            @if ($errors->has('email'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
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

                        <div class="form-group col-md-3">
                            <label for="name">Division <span class="text-danger">*</span></label>

                            <div class="form-group">
                                <select class="form-control {{ $errors->has('division_id') ? ' is-invalid' : '' }}" id="division_id" name="division_id" required autofocus autocomplete="off" data-toggle="select2">
                                    <option value="">Select Division *</option>
                                    @foreach($divisions as $division)
                                        <option <?php if(old('division_id', $row->division_id)==$division->division_id){echo 'selected';};?> value="{{ $division->division_id }}">
                                            {{ $division->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @if ($errors->has('division_id'))
                                <span class="text-danger" role="alert">
                                    <strong>{{ $errors->first('division_id') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="name">District <span class="text-danger">*</span></label>

                            <div class="form-group">
                                <select class="form-control{{ $errors->has('district_id') ? ' is-invalid' : '' }}" id="district_id" name="district_id" district_id="{{old('district_id', $row->district_id)}}" required autofocus autocomplete="off" data-toggle="select2">
                                    <option value="">Select District *</option>
                                </select>
                            </div>

                            @if ($errors->has('district_id'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('district_id') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="name">Upazila <span class="text-danger">*</span></label>

                            <div class="form-group">
                                <select class="form-control{{ $errors->has('upazila_id') ? ' is-invalid' : '' }}" id="upazila_id" name="upazila_id" upazila_id="{{old('upazila_id', $row->upazila_id)}}" required autofocus autocomplete="off" data-toggle="select2">
                                    <option value="554">Select Upazila *</option>
                                </select>
                            </div>

                            @if ($errors->has('upazila_id'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('upazila_id') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-3">
                            <label for="postal_code">Postal Code <span class="text-danger">*</span></label>

                            <input id="postal_code" type="text" placeholder="Postal Code *" class="form-control{{ $errors->has('postal_code') ? ' is-invalid' : '' }}" name="postal_code" value="{{ old('postal_code', $row->postal_code) }}" required autofocus autocomplete="off">

                            @if ($errors->has('postal_code'))
                                <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('postal_code') }}</strong>
                                    </span>
                            @endif
                        </div>

                        <div class="form-group col-md-12">
                            <label for="name">Address <span class="text-danger">*</span></label>

                            <textarea class="form-control" id="address"
                                      name="address" rows="3"
                                      placeholder="Address *" required>{{old('address', $row->address)}}</textarea>

                            @if ($errors->has('address'))
                                <span class="text-danger" role="alert">
                                         <strong>{{ $errors->first('address') }}</strong>
                                     </span>
                            @endif
                        </div>

                        <!-- Product Selection Process Ends Here -->
                        <div class="col-md-12 mt-4">
                            <table id="supplier_contact_table" class="table table-bordered">
                                <thead class="thead-light">
                                <tr>
                                    <th scope="col" colspan="5" class="text-dark">Supplier Contact Person Detail :</th>
                                </tr>
                                </thead>
                                <thead class="thead-dark">
                                <tr>
                                    <th scope="col" class="text-light">Contact Person Name</th>
                                    <th scope="col" class="text-light">Email</th>
                                    <th scope="col" class="text-light">Mobile Number</th>
                                    <th scope="col" class="text-light">Designation</th>
                                    <th scope="col" class="text-light">Action</th>
                                </tr>
                                </thead>
                                <tbody id="supplier_contact_table_body">
                                    @if(!blank($row->getSupplierContacts))
                                        @php
                                        $index = 0;
                                        @endphp
                                        @foreach($row->getSupplierContacts as $key=>$value)
                                            <tr id="field_row_{{$index}}" data-index="{{$index}}">
                                                <td>
                                                    <input id="contact_person_name_{{$index}}" type="text" placeholder="Contact Person Name *" class="form-control" name="contact_person_name[{{$index}}]" value="{{$value->contact_person_name}}" autofocus autocomplete="off">
                                                </td>
                                                <td>
                                                    <input id="contact_person_email_{{$index}}" type="text" placeholder="Email *" class="form-control" name="contact_person_email[{{$index}}]" value="{{$value->contact_person_email}}" autofocus autocomplete="off">
                                                </td>
                                                <td>
                                                    <input id="contact_person_mobile_{{$index}}" type="text" placeholder="Mobile *" class="form-control" name="contact_person_mobile[{{$index}}]" value="{{$value->contact_person_mobile}}" autofocus autocomplete="off">
                                                </td>
                                                <td>
                                                    <input id="contact_person_designation_{{$index}}" type="text" placeholder="Designation *" class="form-control" name="contact_person_designation[{{$index}}]" value="{{$value->contact_person_designation}}" autofocus autocomplete="off">
                                                </td>
                                                <td>
                                                    <button type="button" id="remove_{{$index}}" name="add-more[]" class="btn btn-sm btn-outline-danger" onclick="removeMe({{$index}})"><i class="fa fa-times"></i></button>
                                                </td>
                                            </tr>
                                            @php
                                                $index++;
                                            @endphp
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            <div class="form-group row">
                                <div class="col-md-12 text-right">
                                    <button type="button" id="add-more" name="add-more" class="btn btn-primary">Add More Contact Person</button>
                                </div>
                            </div>
                        </div>
                        @if(has_access('SupplierController@update'))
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

    <script type="text/javascript">
        function removeMe(removeIndex) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: 'No, cancel!',
                backdrop: true,
                animation: true,
                reverseButtons: true
            }).then(function (result) {
                if (result.value) {
                    $('#field_row_' + removeIndex).remove();
                } else if (result.dismiss === Swal.DismissReason.cancel){
                    Swal.fire("Cancelled!", "Your data is safe :)", "error");
                }
            });
        }
    </script>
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

    $(function() {
        $(window).on('load', function() {
            var division_id = $('#division_id option:selected').val();
            var district_id = $("#district_id").attr("district_id");

            getDistricts(division_id, district_id);
            var upazila_id = $("#upazila_id").attr("upazila_id");

            getUpazilas(district_id, upazila_id);
        });

        //Ajax functions for loading location datas
        $('#division_id').on('change', function (e) {
            var division_id = this.value;
            getDistricts(division_id);
        });

        $('#district_id').on('change', function (e) {
            var district_id = this.value;
            getUpazilas(district_id);
        });

        var index = 1;
        $("#add-more").click(function(e){
            e.preventDefault();
            var newIn = '' +
                '<tr id="field_row_'+ index +'" data-index="'+ index +'">' +
                '<td>' +
                '<input id="contact_person_name_'+ index +'" type="text" placeholder="Contact Person Name *" class="form-control" name="contact_person_name[]" value="" autofocus autocomplete="off">' +
                '</td>' +
                '<td>' +
                '<input id="contact_person_email_'+ index +'" type="text" placeholder="Email *" class="form-control" name="contact_person_email[]" value="" autofocus autocomplete="off">' +
                '</td>' +
                '<td>' +
                '<input id="contact_person_mobile_'+ index +'" type="text" placeholder="Mobile *" class="form-control" name="contact_person_mobile[]" value="" autofocus autocomplete="off">' +
                '</td>' +
                '<td>' +
                '<input id="contact_person_designation_'+ index +'" type="text" placeholder="Designation *" class="form-control" name="contact_person_designation[]" value="" autofocus autocomplete="off">' +
                '</td>' +
                '<td>' +
                '<button type="button" id="remove_'+ index +'" name="add-more[]" class="btn btn-sm btn-outline-danger" onclick="removeMe('+ index +')"><i class="fa fa-times"></i></button>\n' +
                '</td>' +
                '</tr>';

            var newInput = $(newIn);
            $('#supplier_contact_table_body').append(newInput);
            index++;
        });
    });

    function getUpazilas(district_id,upazila_id='') {
        $('#upazila_id').empty().data('options');
        $('#upazila_id').append('<option value="">Select Upazila *</option>');

        $.ajax({
            type: "GET",
            url: "{{ url('get-upazilas') }}",
            data: {district_id: district_id},
            success: function( data ) {
                $.each(data.data, function (index, value) {
                    $('#upazila_id').append('<option value="'+value.upazila_id+'">'+value.name+'</option>');
                    if(upazila_id){
                        $('#upazila_id  option[value="'+upazila_id+'"]').attr('selected', true);
                    }
                });
            }
        });
    }

    function getDistricts(division_id,district_id='') {
        $('#district_id').empty().data('options');
        $('#district_id').append('<option value="">Select District *</option>');
        $('#upazila_id').empty().data('options');
        $('#upazila_id').append('<option value="">Select Upazila *</option>');

        $.ajax({
            type: "GET",
            url: "{{ url('get-districts') }}",
            data: {division_id: division_id},
            success: function( data ) {
                $.each(data.data, function (index, value) {
                    $('#district_id').append('<option value="'+value.district_id+'">'+value.name+'</option>');
                    if(district_id){
                        $('#district_id  option[value="'+district_id+'"]').attr('selected', true);
                    }
                });
            }
        });
    }
</script>
@endsection






