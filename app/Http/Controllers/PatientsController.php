<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\BillingSerial;
use App\Models\Branch;
use App\Models\ClinicalEvaluation;
use App\Models\ClinicalEvaluationParameters;
use App\Models\Diagnosis;
use App\Models\DiagnosisOpinion;
use App\Models\Division;
use App\Models\Doctor;
use App\Models\DoctorSpeciality;
use App\Models\OpSerials;
use App\Models\PatientAdmission;
use App\Models\Patients;
use App\Models\PatientSerials;
use App\Models\PatientTests;
use App\Models\Prescription;
use App\Models\PrescriptionItems;
use App\Models\Symptoms;
use App\Models\Visits;
use Illuminate\Http\Request;
use App\Services\PatientService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PatientsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Patients::select();

        if ($q = $request->q) {
            $query = $query
                ->where('patient_number', 'like', '%' . $q . '%')
                ->orWhere('full_name', 'like', $q . '%')
                ->orWhere('mobile_number', 'like', '%' . $q . '%');
        }

        $rows = $query->paginate(10);

        return view('opd.patient.index', compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $division_data = Division::orderBy('name', 'ASC')->get();

        $last_patient_serial = PatientSerials::select('serial')->latest('created_at')->first();
        $new_patient_serial = ($last_patient_serial->serial ?? 0 - 0) + 1;

        return view('opd.patient.create')->with(
            [
                'divisions' => $division_data,
                'new_patient_serial' => $new_patient_serial
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, PatientService $service)
    {
        $validator = $service->createPatientValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // $isValidMobile = invalidMobileNumber($request->mobile_number);
        // if ($isValidMobile) {;
        //     return back()->withInput()->with('invalidMobileNumber', 'Please input valid mobile number!');
        // }

        $result = $service->createPatient($request);
        
        if ($result) {
            return Redirect('/patient')->with('success', 'New Patient Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    public function AdmissionForm($id, $admissionId = null)
    {
        $formData = null;
        if ($admissionId) {
            $formData = PatientAdmission::findOrFail($admissionId);
        }
        $row = Patients::find($id);
        $doctors = Doctor::where('is_active', 1)->get();
        $admissions = PatientAdmission::where('patient_id', $id)->latest()->get();

        return view('opd.patient.admission', compact('row', 'doctors', 'admissions', 'formData'));
    }

    public function patientAdmission(Request $request)
    {
        $data = $request->all();

        if ($data['id']) {
            $result = PatientAdmission::findOrFail($data['id']);
            if ($data['status'] == 'close') {
                $data['release_datetime'] = date('Y-m-d H:i');
            }
            $result->update($data);
        } else {
            $data['admitted_datetime'] = date('Y-m-d H:i');
            $data['created_by'] = Auth::user()->id;

            $result = PatientAdmission::create($data, true);
            $result->uid = sprintf('IPID%05d', $result->id);
            $result->save();
        }

        if ($result) {
            return Redirect('/patient/' . $result->patient_id . '/admission')->with('success', 'Patient Admission Information Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    public function saveVisits(Request $request, PatientService $service)
    {
        $validator = $service->createPatientVisitsValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $result = $service->createPatientVisits($request);

        if ($result) {
            return Redirect('/patient')->with('success', 'New Patient Visits Information Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    public function saveVitals(Request $request, PatientService $service)
    {
        $result = $service->createPatientVitals($request);

        if ($result) {
            return Redirect('/patient')->with('success', 'New Patient Vitals Information Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    public function saveSymptoms(Request $request, PatientService $service)
    {
        $result = $service->createPatientSymptoms($request);

        if ($result) {
            return Redirect('/patient')->with('success', 'New Patient Symptoms Information Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    public function saveTests(Request $request, PatientService $service)
    {
        $result = $service->createPatientTests($request);

        if ($result) {
            return Redirect('/patient')->with('success', 'New Patient Tests Information Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    public function saveDiagnosis(Request $request, PatientService $service)
    {
        $result = $service->createPatientDiagnosis($request);

        if ($result) {
            return Redirect('/patient')->with('success', 'New Patient Diagnosis Information Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    public function saveOpinion(Request $request, PatientService $service)
    {
        $result = $service->createPatientOpinion($request);

        if ($result) {
            return Redirect('/patient')->with('success', 'New Patient Opinion Information Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }


    public function savePrescriptionItems(Request $request)
    {
        $tab = new PrescriptionItems();
        $tab->patient_id = $request->patient_id;
        $tab->name_of_medicine = $request->name_of_medicine;
        $tab->dose = $request->dose;
        $tab->total_units = $request->total_units;
        $tab->type = $request->type;
        $tab->morning = $request->morning;
        $tab->afternoon = $request->afternoon;
        $tab->evening = $request->evening;
        $tab->night = $request->night;
        $tab->af_bf = $request->af_bf;
        $tab->start_date = $request->start_date;
        $tab->duration = $request->duration;
        $tab->units = $request->units;
        $tab->notes = $request->notes;
        $tab->is_active = 0;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        $items = PrescriptionItems::where('patient_id', $request->patient_id)->orderBy('id', 'ASC')->get();

        return response()->json(array('data' => $items, 'msg' => 'Procurement requisition item updated successfully!'));
    }

    public function removePrescriptionItem($id)
    {
        $del = DB::table('prescription_items')->where('id', $id)->delete();
        if ($del) {
            return response()->json(array('data' => 1));
        } else {
            return response()->json(array('data' => 0));
        }
    }

    public function savePrescription(Request $request, PatientService $service)
    {
        $result = $service->createPatientPrescription($request);

        if ($result) {
            return Redirect('/patient')->with('success', 'New Patient Prescription Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    public function editVisits(Request $request, PatientService $service)
    {
        $validator = $service->updatePatientVisitsValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $result = $service->createPatientVisits($request);

        if ($result) {
            return Redirect('/patient')->with('success', 'New Patient Visits Information Added Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Patients  $patients
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = Patients::find($id);

        return view('opd.patient.view', compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Patients  $patients
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = Patients::find($id);
        $doctors = Doctor::where('is_active', 1)->get();
        $visits = Visits::where('patient_id', $id)->get();

        $vital_parameters = ClinicalEvaluationParameters::where('is_active', 1)->get();
        $patient_vitals = ClinicalEvaluation::where('patient_id', $id)->get();
        $patient_symptoms = Symptoms::where('patient_id', $id)->get();
        $patient_tests = PatientTests::where('patient_id', $id)->get();
        $patient_diagnosis = Diagnosis::where('patient_id', $id)->get();
        $patient_opinion = DiagnosisOpinion::where('patient_id', $id)->first();
        $patient_current_prescription = Prescription::where('patient_id', $id)->where('is_current', 1)->first();
        $divisions = Division::orderBy('name', 'ASC')->get();

        $last_op_number = OpSerials::select('serial')->where('date', date('yy-m-d'))->latest('created_at')->first();
        $new_op_number = ($last_op_number->serial ?? 0 - 0) + 1;

        $last_bill_serial = BillingSerial::select('serial')->latest('created_at')->first();
        $new_bill_serial = ($last_bill_serial->serial ?? 0 - 0) + 1;

        return view('opd.patient.edit', compact('row', 'divisions', 'doctors', 'visits', 'vital_parameters', 'patient_vitals', 'patient_symptoms', 'patient_tests', 'patient_diagnosis', 'patient_opinion', 'patient_current_prescription', 'new_op_number', 'new_bill_serial'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Patients  $patients
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id, PatientService $service)
    {
        $validator = $service->updatePatientValidator($request, $id);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // $isValidMobile = invalidMobileNumber($request->mobile_number);
        // if ($isValidMobile) {;
        //     return back()->withInput()->with('invalidMobileNumber', 'Please input valid mobile number!');
        // }

        $result = $service->editPatient($id, $request);

        if ($result) {
            return Redirect('/patient')->with('success', 'Patient Information Updated Successfully');
        } else {
            return back()->withInput()->with('error', 'Something is went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Patients  $patients
     * @return \Illuminate\Http\Response
     */
    public function destroy(Patients $patients)
    {
        //
    }

    public function printReciept($id)
    {
        $row = Visits::find($id);
        $auth_user_branch = Auth::user()->branch_id;
        $branch = Branch::find($auth_user_branch);

        return view('opd.patient.reciept', compact('row', 'branch'));
    }

    public function facesheet($id)
    {
        $row = PatientAdmission::find($id);

        return view('opd.patient.facesheet', compact('row'));
    }
}
