<?php

namespace App\Services;

use App\Models\Billing;
use App\Models\BillingItems;
use App\Models\BillingSerial;
use App\Models\ClinicalEvaluation;
use App\Models\Diagnosis;
use App\Models\DiagnosisOpinion;
use App\Models\OpSerials;
use App\Models\Patients;
use App\Models\PatientSerials;
use App\Models\PatientTests;
use App\Models\Prescription;
use App\Models\PrescriptionItems;
use App\Models\Services;
use App\Models\Symptoms;
use App\Models\Tests;
use App\Models\User;
use App\Models\Visits;
use Illuminate\Support\Facades\DB;
// use Shanto\Acl\Models\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PatientService
{
    public function createPatientValidator($request){
        $validator = Validator::make($request->all(), [
            'patient_number' => ['required', 'string', 'max:255', 'unique:patients'],
            'full_name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'mother_name' => ['sometimes'],
            'mobile_number' => ['required'],
            'email' => ['sometimes', 'email', 'max:255'],
            'date_of_birth' => ['required'],
            'age' => ['required'],
            'blood_group' => ['required'],
            'gender' => ['required'],
            'marital_status' => ['sometimes'],
            'country' => ['sometimes'],
            'nationality' => ['sometimes'],
            'division_id' => ['sometimes'],
            'district_id' => ['sometimes'],
            'upazila_id' => ['sometimes'],
            'postal_code' => ['sometimes'],
            'address' => ['required'],
            'nid' => ['sometimes'],
            'religion' => ['sometimes'],
            'occupation' => ['sometimes'],
            'referred' => ['sometimes'],
            'profile_image' => ['nullable','mimes:jpeg,jpg,png']
        ]);

        return $validator;
    }

    public function createPatientVisitsValidator($request){
        $validator = Validator::make($request->all(), [
//            'date' => ['required'],
            'patient_id' => ['required'],
            'doctor_id' => ['required'],
            'visit_category' => ['required'],
            'op_number' => ['required'],
            'referred_by' => ['required'],
        ]);

        return $validator;
    }

    public function updatePatientVisitsValidator($request){
        $validator = Validator::make($request->all(), [
//            'date' => ['required'],
            'patient_id' => ['required'],
            'doctor_id' => ['required'],
            'visit_category' => ['required'],
            'op_number' => ['required'],
            'referred_by' => ['required'],
        ]);

        return $validator;
    }

    public function updatePatientValidator($request,$id=''){
        $validator = Validator::make($request->all(), [
            'full_name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'mother_name' => ['required', 'string', 'max:255'],
            'mobile_number' => ['required'],
            'email' => ['required', 'email', 'max:255'],
            'date_of_birth' => ['required'],
            'age' => ['required'],
            'blood_group' => ['required'],
            'gender' => ['required'],
            'marital_status' => ['required'],
            'birth_country' => ['required'],
            'country' => ['required'],
            'nationality' => ['required'],
            'division_id' => ['required'],
            'district_id' => ['required'],
            'upazila_id' => ['required'],
            'postal_code' => ['required'],
            'address' => ['required'],
            'nid' => ['required'],
            'religion' => ['required'],
            'occupation' => ['required'],
            'referred' => ['required'],
            'profile_image' => ['nullable','mimes:jpeg,jpg,png']
        ]);

        return $validator;
    }

    public function createPatient($request){
        try {
            DB::beginTransaction();
            if($request->profile_image){
                $fileName = $this->_uploadProfileImage($request);
            }else{
                $fileName ='';
            }

            $patient = new Patients;
            $patient->branch_id = Auth::user()->branch_id;
            $patient->patient_number = $request->patient_number;
            $patient->full_name = $request->full_name;
            $patient->father_name = $request->father_name;
            $patient->mother_name = $request->mother_name;
            $patient->mobile_number = $request->mobile_number;

            $patient->spouse_name = $request->spouse_name;
            $patient->emg_cont_name = $request->emg_cont_name;
            $patient->emg_cont_mobile = $request->emg_cont_mobile;
            $patient->emg_cont_email = $request->emg_cont_email;
            $patient->emg_cont_relation = $request->emg_cont_relation;

            $patient->email = $request->email;
            $patient->date_of_birth = $request->date_of_birth;
            $patient->age = $request->age;
            $patient->gender = $request->gender;
            $patient->blood_group = $request->blood_group;
            $patient->marital_status = $request->marital_status;
            $patient->birth_country = $request->birth_country;
            $patient->country = $request->country;
            $patient->nationality = $request->nationality;
            $patient->division_id = $request->division_id;
            $patient->district_id = $request->district_id;
            $patient->upazila_id = $request->upazila_id;
            $patient->postal_code = $request->postal_code;
            $patient->address = $request->address;
            $patient->nid = $request->nid;
            $patient->religion = $request->religion;
            $patient->occupation = $request->occupation;
            $patient->referred = $request->referred;
            $patient->profile_image = $fileName;
            $patient->created_by = Auth::user()->id;
            $patient->updated_by = Auth::user()->id;
            $success = $patient->save();

            if($success){
                $tabs= new PatientSerials();
                $tabs->serial = $request->new_patient_serial;
                $result = $tabs->save();

                if ($result){
                    DB::commit();
                    return true;
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function createPatientVisits($request){
        try {
            DB::beginTransaction();

            $patient_visits = new Visits;
            $patient_visits->date = date('yy-m-d');
            $patient_visits->patient_id = $request->patient_id;
            $patient_visits->doctor_id = $request->doctor_id;
            $patient_visits->visit_category = $request->visit_category;
            $patient_visits->op_number = $request->op_number;
            $patient_visits->referred_by = $request->referred_by;
            $patient_visits->created_by = Auth::user()->id;
            $patient_visits->updated_by = Auth::user()->id;
            $success = $patient_visits->save();

            if($success){
                $tabs5= new OpSerials();
                $tabs5->serial = $request->new_op_serial;
                $tabs5->date = date('yy-m-d');
                $result5 = $tabs5->save();

//                $last_bill_serial = BillingSerial::select('serial')->latest('created_at')->first();
//                $new_bill_serial = ($last_bill_serial->serial??0-0)+1;
                $bill_serial = 'BILL'.sprintf("%05d", $request->new_bill_serial);
                $visit_service_id = 1;

                $services = Services::where('id', $visit_service_id)->where('is_active', 1)->first();

                $tab = new BillingItems;
                $tab->date = $request->date;
                $tab->billing_number = $bill_serial;
                $tab->patient_id = $request->patient_id;
                $tab->service_id = $visit_service_id;
                $tab->unit_price = $services->charge;
                $tab->quantity = 1;
                $tab->subtotal = $services->charge;
                $tab->created_by = Auth::user()->id;
                $tab->updated_by = Auth::user()->id;
                $result = $tab->save();

                if($result){
                    $billing = new Billing;
                    $billing->branch_id = Auth::user()->branch_id;
                    $billing->date = date('yy-m-d');
                    $billing->billing_number = $bill_serial;
                    $billing->patient_id = $request->patient_id;
                    $billing->discount = 0;
                    $billing->is_paid = 1;
                    $billing->created_by = Auth::user()->id;
                    $billing->updated_by = Auth::user()->id;
                    $success2 = $billing->save();

                    if($success2){
                        $tabs= new BillingSerial;
                        $tabs->serial = $request->new_bill_serial;
                        $result = $tabs->save();

                        if($result){
                            $tabs55= Visits::find($patient_visits->id);
                            $tabs55->billing_id = $billing->id;
                            $result55 = $tabs55->save();

                            $billing_items = BillingItems::where('billing_number', $billing->billing_number)->get();
                            if(count($billing_items)>0){
                                foreach ($billing_items as $key=>$billing_item){
                                    $tabs2 = BillingItems::find($billing_item->id);
                                    $tabs2->billing_id = $billing->id;
                                    if($billing->is_paid==true){
                                        $tabs2->is_paid = true;
                                    }
                                    $success3 = $tabs2->save();
                                }
                            }
                        }
                    }
                }

                DB::commit();
                return true;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function editPatientVisits($id, $request){
        try {
            DB::beginTransaction();

            $patient_visits = Visits::find($id);
            $patient_visits->date = $request->date;
            $patient_visits->patient_id = $request->patient_id;
            $patient_visits->doctor_id = $request->doctor_id;
            $patient_visits->visit_category = $request->visit_category;
            $patient_visits->op_number = $request->op_number;
            $patient_visits->referred_by = $request->referred_by;
            $patient_visits->updated_by = Auth::user()->id;
            $success = $patient_visits->save();

            if($success){
                DB::commit();
                return true;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }


    public function createPatientVitals($request){
        try {
            DB::beginTransaction();

            $ex_vitals = ClinicalEvaluation::where('patient_id', $request->patient_id)->get();

            if (count($ex_vitals)>0 && !empty($request->evaluation_id)){
                foreach ($request->parameter_id as $key=>$vitalvalues){
                    $patient_vitals = ClinicalEvaluation::find($request->evaluation_id[$key]);
                    $patient_vitals->patient_id = $request->patient_id;
                    $patient_vitals->parameter_id = $vitalvalues;
                    $patient_vitals->values = $request->values[$key];
                    $patient_vitals->notes = $request->notes[$key];
                    $patient_vitals->created_by = Auth::user()->id;
                    $patient_vitals->updated_by = Auth::user()->id;
                    $success = $patient_vitals->save();
                }
            } else {
                foreach ($request->parameter_id as $key=>$vitalvalues){
                    $patient_vitals = new ClinicalEvaluation;
                    $patient_vitals->patient_id = $request->patient_id;
                    $patient_vitals->parameter_id = $vitalvalues;
                    $patient_vitals->values = $request->values[$key];
                    $patient_vitals->notes = $request->notes[$key];
                    $patient_vitals->created_by = Auth::user()->id;
                    $patient_vitals->updated_by = Auth::user()->id;
                    $success = $patient_vitals->save();
                }
            }

            if($success){
                DB::commit();
                return true;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function createPatientSymptoms($request){
        try {
            DB::beginTransaction();

            $patient_symptoms = new Symptoms;
            $patient_symptoms->patient_id = $request->patient_id;
            $patient_symptoms->description = $request->description;
            $patient_symptoms->created_by = Auth::user()->id;
            $patient_symptoms->updated_by = Auth::user()->id;
            $success = $patient_symptoms->save();

            if($success){
                DB::commit();
                return true;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function createPatientTests($request){
        try {
            DB::beginTransaction();

            $patient_tests = new PatientTests;
            $patient_tests->patient_id = $request->patient_id;
            $patient_tests->test_name = $request->test_name;
            $patient_tests->notes = $request->notes;
            $patient_tests->comments = $request->comments;
            $patient_tests->created_by = Auth::user()->id;
            $patient_tests->updated_by = Auth::user()->id;
            $success = $patient_tests->save();

            if($success){
                DB::commit();
                return true;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function createPatientDiagnosis($request){
        try {
            DB::beginTransaction();

            $patient_diagnosis = new Diagnosis;
            $patient_diagnosis->patient_id = $request->patient_id;
            $patient_diagnosis->icd_name = $request->icd_name;
            $patient_diagnosis->type = $request->type;
            $patient_diagnosis->status = $request->status;
            $patient_diagnosis->created_by = Auth::user()->id;
            $patient_diagnosis->updated_by = Auth::user()->id;
            $success = $patient_diagnosis->save();

            if($success){
                DB::commit();
                return true;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function createPatientPrescription($request){
        try {
            DB::beginTransaction();

            $patient_prescription = new Prescription;
            $patient_prescription->patient_id = $request->patient_id;
            $patient_prescription->date = date('yy-m-d');
            $patient_prescription->is_current = 1;
            $patient_prescription->created_by = Auth::user()->id;
            $patient_prescription->updated_by = Auth::user()->id;
            $success = $patient_prescription->save();

            if($success){
                $prescription_items = PrescriptionItems::where('patient_id', $request->patient_id)->where('is_active', 0)->get();
                if(count($prescription_items)>0){
                    foreach ($prescription_items as $key=>$prescription_item){
                        $tabs2 = PrescriptionItems::find($prescription_item->id);
                        $tabs2->prescription_id = $patient_prescription->id;
                        if($patient_prescription->is_active==false){
                            $tabs2->is_active = true;
                        }
                        $success2 = $tabs2->save();
                    }
                    if ($success2){
                        DB::commit();
                        return true;
                    }
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function createPatientOpinion($request){
        try {
            DB::beginTransaction();

            $ex_opinion = DiagnosisOpinion::where('patient_id', $request->patient_id)->get();

            if (count($ex_opinion)>0 && !empty($request->opinion_id)){
                $patient_diagnosis_opinion = DiagnosisOpinion::find($request->opinion_id);
                $patient_diagnosis_opinion->patient_id = $request->patient_id;
                $patient_diagnosis_opinion->advice = $request->advice;
                $patient_diagnosis_opinion->next_visit_date = $request->next_visit_date;
                $patient_diagnosis_opinion->next_visit_after_day = $request->next_visit_after_day;
                $patient_diagnosis_opinion->referred_to = $request->referred_to;
                $patient_diagnosis_opinion->speciality = $request->speciality;
                $patient_diagnosis_opinion->updated_by = Auth::user()->id;
                $success = $patient_diagnosis_opinion->save();
            } else {
                $patient_diagnosis_opinion = new DiagnosisOpinion;
                $patient_diagnosis_opinion->patient_id = $request->patient_id;
                $patient_diagnosis_opinion->advice = $request->advice;
                $patient_diagnosis_opinion->next_visit_date = $request->next_visit_date;
                $patient_diagnosis_opinion->next_visit_after_day = $request->next_visit_after_day;
                $patient_diagnosis_opinion->referred_to = $request->referred_to;
                $patient_diagnosis_opinion->speciality = $request->speciality;
                $patient_diagnosis_opinion->created_by = Auth::user()->id;
                $patient_diagnosis_opinion->updated_by = Auth::user()->id;
                $success = $patient_diagnosis_opinion->save();
            }

            if($success){
                DB::commit();
                return true;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function editPatient($id, $request){
        try {
            DB::beginTransaction();
            if($request->profile_image){
                $fileName = $this->_uploadProfileImage($request);
            }else{
                $fileName ='';
            }

            $patient = Patients::find($id);
            $patient->full_name = $request->full_name;
            $patient->father_name = $request->father_name;
            $patient->mother_name = $request->mother_name;
            $patient->mobile_number = $request->mobile_number;
            $patient->email = $request->email;
            $patient->date_of_birth = $request->date_of_birth;
            $patient->age = $request->age;
            $patient->gender = $request->gender;
            $patient->blood_group = $request->blood_group;
            $patient->marital_status = $request->marital_status;

            $patient->spouse_name = $request->spouse_name;
            $patient->emg_cont_name = $request->emg_cont_name;
            $patient->emg_cont_mobile = $request->emg_cont_mobile;
            $patient->emg_cont_email = $request->emg_cont_email;
            $patient->emg_cont_relation = $request->emg_cont_relation;

            $patient->birth_country = $request->birth_country;
            $patient->country = $request->country;
            $patient->nationality = $request->nationality;
            $patient->division_id = $request->division_id;
            $patient->district_id = $request->district_id;
            $patient->upazila_id = $request->upazila_id;
            $patient->postal_code = $request->postal_code;
            $patient->address = $request->address;
            $patient->nid = $request->nid;
            $patient->religion = $request->religion;
            $patient->occupation = $request->occupation;
            $patient->referred = $request->referred;
            $patient->profile_image = $fileName;
            $patient->updated_by = Auth::user()->id;
            $success = $patient->save();

            if($success){
                DB::commit();
                return true;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    private function _uploadProfileImage($request){
        $fileName = '';
        if($request->profile_image){
            if ($request->file('profile_image')->isValid()) {
                $destinationPath = public_path('uploads/files/profile');
                $extension = $request->file('profile_image')->getClientOriginalExtension();
                $fileName = 'uploads/files/profile/'. time() .'.'.$extension;

                $request->file('profile_image')->move($destinationPath, $fileName);
            }
        }

        return $fileName;
    }

    public function exportUsers($rows){

        Excel::create('User List', function($excel) use($rows) {
            $excel->sheet('User List', function($sheet) use($rows) {
                $a = '<table>
                        <tr>
                            <th>'.trans('user.ID') .'</th>
                            <th>'.trans('user.Name') .'</th>
                            <th>'.trans('user.Email') .'</th>
                            <th>'.trans('user.Mobile') .'</th>
                            <th>'.trans('user.Role') .'</th>
                            <th>'.trans('user.Created At') .'</th>
                            <th>'.trans('user.Updated At') .'</th>

                        </tr>';

                $index = 1;
                foreach ($rows as $r) {
                    $a .= ' <tr>
                            <td>' . $index++ . '</td>
                            <td>' . $r->name . '</td>
                            <td>' . $r->email . '</td>
                            <td>' . $r->mobile_number . '</td>
                            <td>' . $r->getRole->name . '</td>
                            <td>' . $r->created_at . '</td>
                            <td>' . $r->updated_at . '</td>
                            </tr>';
                }
                $a .= '</table>';
                $sheet->loadView('excel', compact('a'));
            });
        })->export('xlsx');
    }
}
