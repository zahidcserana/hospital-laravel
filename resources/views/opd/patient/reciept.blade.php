@extends('layouts.invoice')
@section('content')
    <div class="wrapper">
        <!-- Main content -->
        <section class="invoice mt-5">
            <!-- title row -->
            <div class="row border-dark border-bottom pb-5">
                <div class="col-12">
                    <h2 class="page-header">
                        <img src="{{ URL::asset('assets/images/analyticalj.png')}}" alt="HOSPIFORT" style="height: 45px;">
                        <img src="{{ URL::asset('assets/images/hospital-logo.png')}}" alt="HOSPIFORT" style="height: 45px;">
                        <small class="float-right">Date: @php echo date('d/m/Y') @endphp</small>
                    </h2>
                </div>
                <!-- /.col -->
            </div>
            <!-- info row -->
            <div class="row invoice-info mt-4 border-dark border-bottom">
                <div class="col-sm-4 invoice-col">
                    <address>
                        <strong>{{ $branch->name }}</strong><br>
                        {!! nl2br($branch->address) !!}<br>
                        Phone: {{ $branch->mobile }}<br>
                        Email: {{ $branch->email }}
                    </address>
                </div>
                <!-- /.col -->

                <div class="col-sm-4 invoice-col">
                    <address>
                        <strong>Patient Details:</strong><br>
                        MR Number: {{ $row->getPatient->patient_number??'' }} <br>
                        Name: {{ $row->getPatient->full_name??'' }} <br>
                        Age: {{ $row->getPatient->age??'' }} <br>
                        Sex: {{ $row->getPatient->gender??'' }} <br>
                        Phone: {{ $row->getPatient->mobile_number??'' }} <br>
                        Address: {{ $row->getPatient->address??'' }}
                    </address>
                </div>
                <!-- /.col -->

                <div class="col-sm-4 invoice-col">
                    <b>Reciept ID:</b> {{ $row->getBilling->billing_number??'' }}<br>
                    <b>OP Number:</b> {{ $row->op_number??'' }}<br>
                    <b>Date:</b> {{ date("d/m/Y", strtotime($row->date)) }}<br>
                    <b>Doctor:</b> {{ $row->getDoctor->full_name??'' }}-{{ $row->getDoctor->doctor_number??'' }}<br>
                    <b>Referred By:</b> {{ $row->getReferredBy->full_name??'' }}-{{ $row->getReferredBy->doctor_number??'' }}<br>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->

            <div class="row mt-4 border-dark border-bottom">
                <!-- accepted payments column -->
                <div class="col-2" style="border-right: 1px solid #000 !important; min-height: 95vh !important;">
                    <p class="lead font-weight-bold">Remarks:</p>
                </div>
                <!-- /.col -->
                <div class="col-10" style="min-height: 95vh !important;">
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






