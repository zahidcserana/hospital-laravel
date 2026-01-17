@extends('layouts.invoice')
@section('content')
    <div class="wrapper">
        <!-- Main content -->
        <section class="invoice mt-5" style="padding: 0 5%">
            <!-- title row -->
            <div class="row border-dark border-bottom pb-2">
                <div class="col-12">
                    <h2 class="page-header" style="text-align: center">
                        <p style="font-size: 25px">FORTIS ESCORTS HEART INSTITUTE</p>
                        <p style="font-size: 20px">A-17, MOJID SARANI,SONADANGA,KHULNA-9100</p>
                    </h2>
                </div>
                <!-- /.col -->
            </div>

            <div class="row border-dark border-bottom pb-2">
                <div class="col-12">
                    <h2 class="page-header" style="text-align: center">
                        <p style="font-size: 25px">Admission Form</p>
                    </h2>
                </div>
                <!-- /.col -->
            </div>
            <!-- info row -->
            <div class="row invoice-info mt-4 border-dark border-bottom">
                <table class="table">
                    <tr>
                        <td class="patient-div">Patient Reg. ID</td>
                        <td class="patient-details">: {{ $row->patient->patient_number }}</td>
                        <td>&nbsp;</td>
                        <td class="patient-div">Adm.Date</td>
                        <td class="patient-details">: {{ Carbon\Carbon::parse($row->admitted_datetime)->format('d M Y') }}</td>
                    </tr>

                    <tr>
                        <td class="patient-div">Patient IPID</td>
                        <td class="patient-details">: {{ $row->uid }}</td>
                        <td>&nbsp;</td>
                        <td class="patient-div">Time</td>
                        <td class="patient-details">: {{ Carbon\Carbon::parse($row->admitted_datetime)->format('g:i A') }}</td>
                    </tr>

                    <tr>
                        <td class="patient-div">Patient Name</td>
                        <td class="patient-details">: {{ $row->patient->full_name }}</td>
                        <td>&nbsp;</td>
                        <td class="patient-div">Admitted From</td>
                        <td class="patient-details">: {{ $row->admitted_from }}</td>
                    </tr>

                    <tr>
                        <td class="patient-div">Age</td>
                        <td class="patient-details">: {{ $row->patient->age }}</td>
                        <td>&nbsp;</td>
                        <td class="patient-div">Telephone</td>
                        <td class="patient-details">: {{ $row->patient->mobile_number }}</td>
                    </tr>

                    <tr>
                        <td class="patient-div">Religion</td>
                        <td class="patient-details">: {{ $row->patient->religion }}</td>
                        <td>&nbsp;</td>
                        <td class="patient-div">Present Address</td>
                        <td class="patient-details">: {{ $row->patient->address }}</td>
                    </tr>

                    <tr>
                        <td class="patient-div">Gender</td>
                        <td class="patient-details">: {{ $row->patient->gender }}</td>
                        <td>&nbsp;</td>
                        <td class="patient-div">Relative's Name</td>
                        <td class="patient-details">: {{ $row->relative_name }}</td>
                    </tr>

                    <tr>
                        <td class="patient-div">Father's Name</td>
                        <td class="patient-details">: {{ $row->patient->father_name }}</td>
                        <td>&nbsp;</td>
                        <td class="patient-div">Relation</td>
                        <td class="patient-details">: {{ $row->relative_relation }}</td>
                    </tr>

                    <tr>
                        <td class="patient-div">Occupation</td>
                        <td class="patient-details">: {{ $row->patient->occupation }}</td>
                        <td>&nbsp;</td>
                        <td class="patient-div">Relative's Mobile No. :</td>
                        <td class="patient-details">: {{ $row->relative_mobile }}</td>
                    </tr>
                </table>
            </div>
            <!-- /.row -->

            <!-- title row -->
            <div class="row border-dark border-bottom pb-2">
                <div class="col-12">
                    <h2 class="page-header" style="text-align: center">
                        <p style="font-size: 25px">Bed Information</p>
                    </h2>
                </div>
                <!-- /.col -->
            </div>
            <!-- info row -->
            <div class="row invoice-info mt-4 border-dark border-bottom">
                <table class="table">
                    <tr>
                        <td class="patient-div">Cabin / Bed No</td>
                        <td class="patient-details">: {{ $row->cabin_no }}</td>
                        <td>&nbsp;</td>
                        <td class="patient-div">Floor No</td>
                        <td class="patient-details">: {{ $row->floor_no }}</td>
                    </tr>

                    <tr>
                        <td class="patient-div">Admitted for Medical Management/ Package</td>
                        <td colspan="4" class="patient-details">: {{ $row->admitted_for }}</td>
                    </tr>

                </table>
            </div>
            <!-- /.row -->

            <!-- title row -->
            <div class="row border-dark border-bottom pb-2">
                <div class="col-12">
                    <h2 class="page-header" style="text-align: center">
                        <p style="font-size: 25px">Doctor's Information</p>
                    </h2>
                </div>
                <!-- /.col -->
            </div>
            <!-- info row -->
            <div class="row invoice-info mt-4 border-dark border-bottom">
                <table class="table">
                    <tr>
                        <td class="patient-div">Under Dr</td>
                        <td class="patient-details">: {{ $row->doctor->full_name. ',' . $row->doctor->getSpeciality->name }}</td>
                    </tr>
                    <tr>
                        <td class="patient-div">Remarks</td>
                        <td class="patient-details">: {{ $row->remarks }}</td>
                    </tr>
                </table>
            </div>
            <!-- /.row -->


            <div class="row mt-4 border-dark border-bottom">
                <!-- accepted payments column -->
                <div class="col-12">
                    <p>I / We do hereby abide by the rules and regulation of the Hospital. The above information given by myself is true and if
                        my information proven to be false i shall be liable for that. I also know about treatment procedure and expenses,which
                        are explained both oral & written form.</p>
                </div>
            </div>

            <div class="row mt-4 border-dark border-bottom">
                <!-- accepted payments column -->
                <div class="col-1">&nbsp;</div>
                <div class="col-6">
                   <p>
                    ----------------------------------------------- <br>
                    Full Name in Block Letter & Signature of EMO
                   </p>
                </div>
                <div class="col-5">
                    <p><strong>Admitted By : </strong> {{ $row->createdBy->full_name }} </p>
                </div>

            </div>
            <!-- /.row -->
        </section>
        <!-- /.content -->
    </div>
    <!-- ./wrapper -->
@endsection

<style>
    .patient-div {
        font-weight: bold;
        font-size: 15px;
    }
    .patient-details {
        font-size: 15px;
    }
</style>




