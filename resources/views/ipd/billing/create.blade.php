@extends('layouts.master')

@section('css')
    <!-- Select 2 Plugin-->
    <link href="{{ URL::asset('assets/libs/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Sweet Alert-->
    <link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Plugins css -->
    <link href="{{ URL::asset('assets/libs/flatpickr/flatpickr.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ URL::asset('assets/libs/clockpicker/clockpicker.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet"
        type="text/css" />
    <style>
        .select2-container {
            box-sizing: border-box;
            display: block;
            margin: 0;
            position: relative;
            vertical-align: middle;
        }

    </style>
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
                            <li class="breadcrumb-item"><a href="{{ url('/ipd-billing') }}">IPD Billing</a></li>
                            <li class="breadcrumb-item active">Create New</li>
                        </ol>
                    </div>
                    <h4 class="page-title">IPD Billing</h4>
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
                            <h4 class="mr-auto pl-2 text-light"><i class="fa fa-cog" aria-hidden="true"></i>
                                Bill#{{ sprintf('%05d', $new_bill_serial) }} - {{ date('l, jS F, Y') }}</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="border border-secondary p-4 rounded-lg row" id="createform" method="POST"
                            action="{{ url('ipd-billing') }}" enctype="multipart/form-data" autocomplete="off">
                            @csrf

                            <input id="new_bill_serial" name="new_bill_serial" value="{{ $new_bill_serial }}" type="hidden">
                            <input id="billing_number" name="billing_number"
                                value="{{ old('billing_number', 'BILL' . sprintf('%05d', $new_bill_serial)) }}"
                                type="hidden">
                            <input id="date" name="date" value="{{ date('yy-m-d') }}" required autocomplete="off"
                                type="hidden">

                            {{-- <div class="form-group col-md-2">
                                --}}
                                {{-- <label for="billing_number">Bill Number <span
                                        class="text-danger">*</span></label>--}}

                                {{-- <input id="billing_number" type="text"
                                    placeholder="Bill Number *"
                                    class="form-control{{ $errors->has('billing_number') ? ' is-invalid' : '' }}"
                                    name="billing_number"
                                    value="{{ old('billing_number', 'BILL' . sprintf('%05d', $new_bill_serial)) }}" required
                                    autofocus autocomplete="off" readonly>--}}

                                {{-- @if ($errors->has('billing_number'))--}}
                                    {{-- <span class="text-danger"
                                        role="alert">--}}
                                        {{--
                                        <strong>{{ $errors->first('billing_number') }}</strong>--}}
                                        {{-- </span>--}}
                                    {{-- @endif
                                --}}
                                {{-- </div>--}}

                            {{-- <div class="form-group col-md-2">
                                --}}
                                {{-- <label for="date">Date <span
                                        class="text-danger">*</span></label>--}}

                                {{-- <input id="basic-datepicker" type="text"
                                    placeholder="yyyy-mm-dd *"
                                    class="form-control {{ $errors->has('date') ? ' is-invalid' : '' }}" name="date"
                                    value="{{ old('date', date('yy-m-d')) }}" required
                                    autocomplete="off">--}}

                                {{-- @if ($errors->has('date'))
                                    --}}
                                    {{-- <span class="text-danger"
                                        role="alert">--}}
                                        {{--
                                        <strong>{{ $errors->first('date') }}</strong>--}}
                                        {{-- </span>--}}
                                    {{-- @endif
                                --}}
                                {{-- </div>--}}

                            <div class="form-group col-md-4">
                                <label for="patient_id">Patient <span class="text-danger">*</span></label>

                                <select class="w-100 form-control {{ $errors->has('patient_id') ? ' is-invalid' : '' }}"
                                    id="patient_id" name="patient_id" required autofocus autocomplete="off"
                                    data-toggle="select2" onchange="getPatientBill()">
                                    <option value=''>Select Patient *</option>
                                    @foreach ($patients as $patient)
                                        <option <?php if (old('patient_id')==$patient->id) {
                                            echo 'selected';
                                            } ?>
                                            value="{{ $patient->id }}">{{ $patient->patient_number }}-{{ $patient->full_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @if ($errors->has('patient_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('patient_id') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group col-md-4">
                                <label for="service_id">IPD Products/Services <span class="text-danger">*</span></label>

                                <select class="w-100 form-control {{ $errors->has('service_id') ? ' is-invalid' : '' }}"
                                    id="service_id" name="service_id" required autofocus autocomplete="off"
                                    data-toggle="select2">
                                    <option value=''>Select Products/Services *</option>
                                    @foreach ($services as $service)
                                        <option <?php if (old('service_id')==$service->id) {
                                            echo 'selected';
                                            } ?>
                                            value="{{ $service->id }}">{{ $service->service_code }}-{{ $service->name }} (BDT. {{ $service->charge }})
                                        </option>
                                    @endforeach
                                </select>

                                @if ($errors->has('service_id'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $errors->first('service_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="form-group col-md-1">
                                <label for="service_id">Quantity <span class="text-danger">*</span></label>
                                <input type="number" value="1" name="quantity" id="quantity" class="form-control" min="1">
                            </div>
                            <div class="form-group col-md-3">
                                <label for="add_product">&nbsp;</label>

                                <button id="add_product" type="button" class="btn btn-primary btn-block"><i
                                        class="fe-plus-square mr-2"></i> Add Item</button>
                            </div>

                            <!-- Requisition Product Item List Starts Here -->
                            <div class="col-md-12" id="requisition_item_area" style="display: none;">
                                <div class="row justify-content-between mt-4">
                                    <table id="product_table" class="table table-bordered">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th colspan="7" class="text-center text-light"><i
                                                        class="fa fa-list mr-2"></i>IPD Billing Items</th>
                                            </tr>
                                            <tr>
                                                <th scope="col">Type</th>
                                                <th scope="col">Service Code</th>
                                                <th scope="col">Service</th>
                                                <th scope="col">Tarrif</th>
                                                <th scope="col">Quantity</th>
                                                <th scope="col">Sub Total</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="product_table_body">
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="discount">Discount</label>

                                        <input id="discount" type="number" placeholder="Discount *"
                                            class="form-control{{ $errors->has('discount') ? ' is-invalid' : '' }}"
                                            name="discount" value="{{ old('discount') ?? 0 }}" autofocus autocomplete="off"
                                            min="0">

                                        @if ($errors->has('discount'))
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $errors->first('discount') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label for="is_paid">Payment Status <span class="text-danger">*</span></label>

                                        <div class="form-group">
                                            <select class="form-control {{ $errors->has('is_paid') ? ' is-invalid' : '' }}"
                                                id="is_paid" name="is_paid" autofocus autocomplete="off"
                                                data-toggle="select2">
                                                <option <?php if (old('is_paid')=='1' ) { echo 'selected' ; }
                                                    ?> value="1">Paid</option>
                                                <option <?php if (old('is_paid')=='0' ) { echo 'selected' ; }
                                                    ?> value="0">Unpaid</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label for="doctor_id">Refered doctor &nbsp;&nbsp;&nbsp;
                                            <a class="btn btn-xs btn-success" href="{{ url('/doctor/create') }}"
                                                role="button">
                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                            </a>
                                        </label>

                                        <select
                                            class="w-100 form-control {{ $errors->has('doctor_id') ? ' is-invalid' : '' }}"
                                            id="doctor_id" name="doctor_id" required autofocus autocomplete="off"
                                            data-toggle="select2">
                                            <option value=''>--Select-- </option>
                                            @foreach ($doctors as $doctor)
                                                <option <?php if (old('doctor_id')==$doctor->id) {
                                                    echo 'selected';
                                                    } ?>
                                                    value="{{ $doctor->id }}">{{ $doctor->doctor_number }}:
                                                    {{ $doctor->full_name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @if ($errors->has('doctor_id'))
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $errors->first('doctor_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="is_paid">Remarks</label>

                                        <div class="form-group">
                                            <textarea class="form-control" id="remarks" name="remarks" rows="3"
                                                placeholder="Remarks">{{ old('remarks') }}</textarea>
                                        </div>
                                    </div>

                                    @if (has_access('InventoryUsageController@store'))
                                        <div class="form-group col-md-12 mt-2">
                                            <button type="submit" class="btn btn-primary" id="btnSubmit">
                                                <i class="fa fa-floppy-o" aria-hidden="true"></i> Save
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <!-- Requisition Product Item List Ends Here -->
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
    <script src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <!-- Sweet alert init js-->
    <script src="{{ URL::asset('assets/js/pages/sweet-alerts.init.js') }}"></script>

    <!-- Select 2 Plugin-->
    <script src="{{ URL::asset('assets/libs/select2/select2.min.js') }}"></script>

    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/form-advanced.init.js') }}"></script>

    <!-- Plugins js-->
    <script src="{{ URL::asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/clockpicker/clockpicker.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>

    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/form-pickers.init.js') }}"></script>
@endsection
@section('script-bottom')
    <script type="text/javascript">
        function removeTr(id) {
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
            }).then(function(result) {
                if (result.value) {
                    $.ajax({
                        type: "GET",
                        dataType: "json",
                        url: "/remove-ipd-billing-items/" + id,
                        success: function(result) {
                            Swal.fire("Congratulations!", "Status successfully updated.", "success");
                            var rowCount = $('#product_table_body tr').length;

                            if (result.data.count == 0) {
                                $('#requisition_item_area').hide();
                                $('#ttl_bill_td').hide();
                            } else {
                                $('#ttl_bill_td').text(result.data.ttl_bill);
                                $('#ptr_' + id).hide();
                            }
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire("Cancelled!", "Your data is not updated :)", "error");
                }
            });
        }

        function getPatientBill() {
            var billing_number = $('#billing_number').val();
            var patient_id = $('#patient_id').val();
            $.ajax({
                type: "GET",
                url: "{{ url('get-ipd-billing-items') }}",
                data: {
                    '_token': '<?= csrf_token() ?>',
                    billing_number: billing_number,
                    patient_id: patient_id,
                },
                success: function(result) {
                    $('#requisition_item_area').show();
                    $("#product_table_body").empty();

                    if (result.success == true) {
                         if (result.data.length !== 0) {
                            appendTable(result);
                        }
                    }
                }
            });
        }

        function appendProduct(result) {
            $('#product_table_body').append('<tr>' +
                '<td colspan="7" class="product">Product</td>' +
                '</tr>');

            $.each(result.data.product, function(index, value) {

                $('#product_table_body').append('<tr id="ptr_' +
                    value.id + '">' +
                    '<td>&nbsp;</td>' +
                    '<td>' + value.code + '</td>' +
                    '<td>' + value.name + '</td>' +
                    '<td>' + value.unit_price + '</td>' +
                    '<td>' + value.quantity + '</td>' +
                    '<td>' + value.subtotal + '</td>' +
                    '<td><button type="button" ' +
                    'class="btn btn-outline-danger btn-sm remove-button" onclick="removeTr(' +
                    value.id + ')">' +
                    '<i class="fa fa-window-close mr-2" aria-hidden="true"></i>Remove Item</button></td>' +
                    '</tr>');
            });
        }

        function appendService(result) {
            $('#product_table_body').append('<tr>' +
                '<td colspan="7" class="service">Service</td>' +
                '</tr>');

            $.each(result.data.service, function(index, value) {

                $('#product_table_body').append('<tr id="ptr_' +
                    value.id + '">' +
                    '<td>&nbsp;</td>' +
                    '<td>' + value.code + '</td>' +
                    '<td>' + value.name + '</td>' +
                    '<td>' + value.unit_price + '</td>' +
                    '<td>' + value.quantity + '</td>' +
                    '<td>' + value.subtotal + '</td>' +
                    '<td><button type="button" ' +
                    'class="btn btn-outline-danger btn-sm remove-button" onclick="removeTr(' +
                    value.id + ')">' +
                    '<i class="fa fa-window-close mr-2" aria-hidden="true"></i>Remove Item</button></td>' +
                    '</tr>');
            });
        }

        function appendTable(result) {
            if (typeof result.data.product !== 'undefined' && result.data.product.length !== 0) {
                appendProduct(result);
            }

            if (typeof result.data.service !== 'undefined' && result.data.service.length !== 0) {
               appendService(result);
            }

            $('#product_table_body').append('<tr>' +
                '<td colspan="5" class="col-right amount-value">Total</td>' +
                '<td class="amount-value" id="ttl_bill_td">'+result.ttl_bill+'</td>' +
                '<td class="">&nbsp;</td>' +
                '</tr>');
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

            $('#add_product').click(function() {
                var date = $('#basic-datepicker').val();
                var billing_number = $('#billing_number').val();
                var patient_id = $('#patient_id').val();
                var service_id = $('#service_id').val();
                var quantity = $('#quantity').val();

                if (date === '') {
                    $('#category_idError').html('Please Select Category');
                } else if (billing_number === '') {
                    $('#product_idError').html('Please Select Product');
                } else if (patient_id === '') {
                    $('#brandError').html('Please Select Batch');
                } else if (service_id === '') {
                    $('#quantityError').html('Please Select Quantity');
                } else {
                    $.ajax({
                        type: "POST",
                        url: "{{ url('store-ipd-billing-items') }}",
                        data: {
                            '_token': '<?= csrf_token() ?>',
                            date: date,
                            billing_number: billing_number,
                            patient_id: patient_id,
                            service_id: service_id,
                            quantity: quantity,
                        },
                        success: function(result) {
                            $('#requisition_item_area').show();
                            $("#product_table_body").empty();


                            if (result.data.length !== 0) {
                                appendTable(result);
                            }

                            if (result.success == false) {
                                Swal.fire("Cancelled!", result.msg, "error");

                                // if (result.data.length > 0) {
                                //     $.each(result.data, function(index, value) {
                                //         $('#product_table_body').append('<tr id="ptr_' +
                                //             value.id + '">' +
                                //             '<td>' + value.code + '</td>' +
                                //             '<td>' + value.name + '</td>' +
                                //             '<td>' + value.unit_price + '</td>' +
                                //             '<td>' + value.quantity + '</td>' +
                                //             '<td>' + value.subtotal + '</td>' +
                                //             '<td><button type="button" ' +
                                //             'class="btn btn-outline-danger btn-sm remove-button" onclick="removeTr(' +
                                //             value.id + ')">' +
                                //             '<i class="fa fa-window-close mr-2" aria-hidden="true"></i>Remove Item</button></td>' +
                                //             '</tr>');
                                //     });
                                // }
                            } else {
                                Swal.fire("Congratulations!", result.msg, "success");

                                // $.each(result.data, function(index, value) {
                                //     $('#product_table_body').append('<tr id="ptr_' +
                                //         value.id + '">' +
                                //         '<td>' + value.code + '</td>' +
                                //         '<td>' + value.name + '</td>' +
                                //         '<td>' + value.unit_price + '</td>' +
                                //         '<td>' + value.quantity + '</td>' +
                                //         '<td>' + value.subtotal + '</td>' +
                                //         '<td><button type="button" ' +
                                //         'class="btn btn-outline-danger btn-sm remove-button" onclick="removeTr(' +
                                //         value.id + ')">' +
                                //         '<i class="fa fa-window-close mr-2" aria-hidden="true"></i>Remove Item</button></td>' +
                                //         '</tr>');
                                // });
                            }
                        }
                    });
                }
            });
        });

    </script>
@endsection

<style>
    .product {
        background: cyan
    }

    .service {
        background: burlywood
    }
    .amount-value {
        font-weight: bold
    }
    .col-right {
        text-align: right;
    }

</style>
