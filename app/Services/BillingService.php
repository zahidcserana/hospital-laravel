<?php

namespace App\Services;

use App\Models\Billing;
use App\Models\BillingItems;
use App\Models\BillingSerial;
use App\Models\Patients;
use App\Models\PatientSerials;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Shanto\Acl\Models\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BillingService
{
    public function createBillingValidator($request){
        $validator = Validator::make($request->all(), [
            'date' => ['required'],
            'billing_number' => ['required', 'string', 'max:255'],
            'patient_id' => ['required'],
            'is_paid' => ['required']
        ]);

        return $validator;
    }

    public function createBilling($request){
        try {
            DB::beginTransaction();

            $billing = new Billing;
            $billing->branch_id = Auth::user()->branch_id;
            $billing->date = $request->date;
            $billing->billing_number = $request->billing_number;
            $billing->patient_id = $request->patient_id;
            $billing->discount = $request->discount;
            $billing->remarks = $request->remarks;
            $billing->is_paid = $request->is_paid;
            $billing->created_by = Auth::user()->id;
            $billing->updated_by = Auth::user()->id;
            $success = $billing->save();

            if($success){
                $tabs= new BillingSerial;
                $tabs->serial = $request->new_bill_serial;
                $result = $tabs->save();

                if($result){
                    $billing_items = BillingItems::where('billing_number', $billing->billing_number)->get();
                    if(count($billing_items)>0){
                        foreach ($billing_items as $key=>$billing_item){
                            $tabs2 = BillingItems::find($billing_item->id);
                            $tabs2->billing_id = $billing->id;
                            if($billing->is_paid==true){
                                $tabs2->is_paid = true;
                            }
                            $success2 = $tabs2->save();
                        }
                        if ($success2){
                            DB::commit();
                            return true;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function exportBilling($rows){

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
