@extends('layouts.invoice_view')
@section('content')
    <div class="wrapper" style="padding: 5%">
        <!-- Main content -->
        <section class="invoice mt-5">
            <!-- title row -->
            <div class="row border-dark border-bottom pb-2">
                <div class="col-12">
                    <h3 class="page-header">
                        <span class="float-left">
                            <img src="{{ URL::asset('assets/images/hospital-logo.png') }}" alt="HOSPIFORT"
                                style="height: 45px;">
                            <img src="{{ URL::asset('assets/images/analyticalj.png') }}" alt="HOSPIFORT" style="height: 45px;">
                            <span style="vertical-align: -webkit-baseline-middle">{{ env('CLIENT_NAME') }}</span>
                        </span>
                        <small class="float-right">Date: @php echo date('d/m/Y') @endphp</small>
                    </h3>
                </div>
                <!-- /.col -->
            </div>
            <!-- info row -->
            <div style="display: block!important;text-align: center;" class="row mt-1">
                <p style="font-size: medium;">
                    <strong>{{ $branch->name }}</strong>,
                    {!! nl2br($branch->address) !!}
                </p>
                <p>
                <h3>BILLING RECEIPT</h3>
                </p>
            </div>
            <div class="row invoice-info mt-2 border-dark border-bottom">
                <table class="table" width="100">
                    <tr>
                        <td>
                            <address>
                                <strong>Patient Details:</strong><br>
                                MR Number: {{ $row->getPatient->patient_number ?? '' }} <br>
                                Name: {{ $row->getPatient->full_name ?? '' }} <br>
                                Age: {{ $row->getPatient->age ?? '' }} <br>
                                Sex: {{ $row->getPatient->gender ?? '' }} <br>
                                Phone: {{ $row->getPatient->mobile_number ?? '' }} <br>
                                Address: {{ $row->getPatient->address ?? '' }}
                            </address>
                        </td>
                        <td>
                            <b>Receipt ID:</b> {{ $row->billing_number }}<br>
                            <b>Date:</b> {{ date('d/m/Y', strtotime($row->date)) }}<br>
                            <b>Payment Status:</b> {{ $row->is_paid ? 'Paid' : 'Unpaid' }}<br>
                            <br>
                            <br>
                            <br>
                        </td>
                        <td>
                            <address>
                                <strong>{{ $branch->name }}</strong><br>
                                {!! nl2br($branch->address) !!}<br>
                                Phone: {{ $branch->mobile }}<br>
                                Email: {{ $branch->email }} <br>
                                <br>
                                <br>
                            </address>
                        </td>
                    </tr>
                </table>
                <!-- /.col -->
            </div>
            <!-- /.row -->

            <!-- Table row -->
            <div class="row mt-4 border-dark border-bottom">
                <div class="col-12 table-responsive">
                    <table id="product_table" class="table table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">Type</th>
                                <th scope="col">Service Code</th>
                                <th scope="col">Service</th>
                                <th scope="col">Tarrif</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($list['service']) && sizeof($list['service']) > 0)
                                <tr>
                                    <td colspan="6"><b class="lead font-weight-bold">Service:</b></td>
                                </tr>
                                @foreach ($list['service'] as $item)
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>{{ $item['service_code'] }}</td>
                                        <td>{{ $item['name'] ?? '' }}</td>
                                        <td>{{ $item['unit_price'] ?? '' }}</td>
                                        <td>{{ $item['quantity'] ?? '' }}</td>
                                        <td>{!! number_format($item['subtotal'], 2) !!}</td>
                                    </tr>
                                @endforeach
                            @endif
                            @if (!empty($list['product']) && sizeof($list['product']) > 0)
                                <tr>
                                    <td colspan="6"><b class="lead font-weight-bold">Product:</b></td>
                                </tr>
                                @foreach ($list['product'] as $item)
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>{{ $item['service_code'] }}</td>
                                        <td>{{ $item['name'] ?? '' }}</td>
                                        <td>{!! number_format($item['subtotal'], 2) !!}</td>
                                    </tr>
                                @endforeach
                            @endif
                            <tr>
                                <td colspan="4"></td>
                                <td>Discount =</td>
                                <td>{!! number_format($row->discount ?? '00', 2) !!}</td>
                            </tr>
                            <tr>
                                <td colspan="4"></td>
                                <td>Total =</td>
                                <td>{!! number_format($ttl_bill, 2) !!}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->

            <div class="row mt-4 border-dark border-bottom">
                <!-- accepted payments column -->
                <div class="col-6 pt-5 pb-5" style="border-right: 1px solid #000 !important;">
                    <h4 class="lead font-weight-bold font-italic"><i class="fa fa-star"></i> Note :</h4>
                    <p class="text-muted well well-sm no-shadow font-italic font-weight-bold" style="margin-top: 10px;">
                        This is an electronically generated document and does not require any signature.
                    </p>
                </div>
                <!-- /.col -->
                <div class="col-6">
                    <p class="lead font-weight-bold">Consultation Details:</p>


                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </section>
        <!-- /.content -->
    </div>
    <!-- ./wrapper -->
@endsection
