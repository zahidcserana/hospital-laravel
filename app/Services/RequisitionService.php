<?php

namespace App\Services;

use App\Models\ProcurementRequisition;
use App\Models\ProcurementRequisitionItems;
use App\Models\TempRequisitionItems;
use App\Models\PrnSerial;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RequisitionService
{
    public function createProcurementRequisitionValidator($request){
        $validator = Validator::make($request->all(), [
            'requisition_number' => ['required', 'string', 'max:255', 'unique:procurement_requisitions'],
            'requisition_date' => ['required', 'string'],
            'branch_id' => ['required'],
            'store_id' => ['required'],
        ],
        [
            'requisition_number.required'=>"The requisition number field is required.",
            'requisition_number.unique'=>"The requisition number field must be unique.",
            'requisition_date.required'=>"The requisition date field is required.",
            'branch_id.required'=>"The branch field is required.",
            'store_id.required'=>"The store field is required.",
        ]);

        return $validator;
    }

    public function editProcurementRequisitionValidator($request,$id=''){
        $validator = Validator::make($request->all(), [
            'requisition_number' => ['required', 'string', 'max:255'],
            'requisition_date' => ['required', 'string'],
            'branch_id' => ['required'],
            'store_id' => ['required'],
        ],
            [
                'requisition_number.required'=>"The requisition number field is required.",
                'requisition_number.unique'=>"The requisition number field must be unique.",
                'requisition_date.required'=>"The requisition date field is required.",
                'branch_id.required'=>"The branch field is required.",
                'store_id.required'=>"The store field is required.",
            ]);

        return $validator;
    }

    public function createProcurementRequisition($request){
        try {
            DB::beginTransaction();
            $tab = new ProcurementRequisition;
            $tab->requisition_number = $request->requisition_number;
            $tab->requisition_date = $request->requisition_date;
            $tab->remarks = $request->remarks;
            $tab->branch_id = $request->branch_id;
            $tab->store_id = $request->store_id;
            $tab->is_active = 0;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            if($success){
                $tabs= new PrnSerial;
                $tabs->serial = $request->new_prn_serial;
                $result = $tabs->save();

                $requisition_items = TempRequisitionItems::where('requisition_number', $tab->requisition_number)->get();
                if(count($requisition_items)>0){
                    foreach ($requisition_items as $key=>$requisition_item){
                        $tabs = TempRequisitionItems::find($requisition_item->id);
                        $tabs->requisition_id = $tab->id;
                        $success2 = $tabs->save();
                    }
                    if ($success2){
                        DB::commit();
                        return true;
                    } else {
                        DB::rollBack();
                        return back()->withInput()->with('error_msg','Something is went wrong!!');
                    }
                }
            }else{
                DB::rollBack();
                return back()->withInput()->with('error_msg','Something is went wrong!!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function editProcurementRequisition($request,$id){
        try {
            DB::beginTransaction();
            $tab = ProcurementRequisition::find($id);;
            $tab->requisition_number = $request->requisition_number;
            $tab->requisition_date = $request->requisition_date;
            $tab->remarks = $request->remarks;
            $tab->branch_id = $request->branch_id;
            $tab->store_id = $request->store_id;
            $tab->is_active = 0;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            if($success){
                $requisition_items = TempRequisitionItems::where('requisition_number', $tab->requisition_number)->get();
                if(count($requisition_items)>0){
                    foreach ($requisition_items as $key=>$requisition_item){
                        $tabs = TempRequisitionItems::find($requisition_item->id);
                        $tabs->requisition_id = $tab->id;
                        $success2 = $tabs->save();
                    }
                    if ($success2){
                        DB::commit();
                        return true;
                    } else {
                        DB::rollBack();
                        return back()->withInput()->with('error_msg','Something is went wrong!!');
                    }
                }
            }else{
                DB::rollBack();
                return back()->withInput()->with('error_msg','Something is went wrong!!');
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

    public function exportProcurementRequisition($rows){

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

    public function approveProcurementRequisition($requisition_id){
        $role_id= Auth::user()->role_id;
        $permitted_roles = array(3,4,5,6);
        if (in_array($role_id, $permitted_roles)) {
            try {
                DB::beginTransaction();
                $tab = ProcurementRequisition::find($requisition_id);

                if($role_id==3 && $tab->store_manager_approval==0){
                    $tab->store_manager_approval = 1;
                    $tab->updated_by = Auth::user()->id;
                    $success = $tab->save();
                    if ($success){
                        DB::commit();
                        return true;
                    }
                }elseif($role_id==4 && $tab->store_manager_approval==1 && $tab->facility_director_approval==0){
                    $tab->facility_director_approval = 1;
                    $tab->updated_by = Auth::user()->id;
                    $success = $tab->save();
                    if ($success){
                        DB::commit();
                        return true;
                    }
                }elseif($role_id==5 && $tab->store_manager_approval==1 && $tab->facility_director_approval==1 && $tab->procurement_executive_ho_approval==0){
                    $tab->procurement_executive_ho_approval = 1;
                    $tab->updated_by = Auth::user()->id;
                    $success = $tab->save();
                    if ($success){
                        DB::commit();
                        return true;
                    }
                }elseif($role_id==6  && $tab->store_manager_approval==1 && $tab->facility_director_approval==1 && $tab->procurement_executive_ho_approval==1 && $tab->procurement_manager_ho_approval==0){
                    $requisition_items = TempRequisitionItems::where('requisition_id',$requisition_id)->get();
                    if($requisition_items) {
                        foreach ($requisition_items as $key => $requisition_item) {
                            $tab2 = new ProcurementRequisitionItems;
                            $tab2->requisition_id = $requisition_id;
                            $tab2->product_id = $requisition_item->product_id;
                            $tab2->brand_id = $requisition_item->brand_id;
                            $tab2->category_id = $requisition_item->category_id;
                            $tab2->unit_id = $requisition_item->unit_id;
                            $tab2->product_specification = 'none';
                            $tab2->quantity = $requisition_item->quantity;
                            $tab2->reason_for_requisition = 'none';
                            $tab2->created_by = Auth::user()->id;
                            $tab2->updated_by = Auth::user()->id;
                            $success = $tab2->save();
                        }
                        if ($success){
                            $tab->procurement_manager_ho_approval = 1;
                            $tab->is_active = 1;
                            $tab->updated_by = Auth::user()->id;
                            $success2 = $tab->save();
                            if($success2){
                                DB::commit();
                                return true;
                            }
                        }else{
                            echo 'hahaha';
                            exit;
                        }
                    }
                }
            } catch (\Exception $e) {
                DB::rollBack();
                echo 'Caught exception: ', $e->getMessage(), "\n";
            }
        } else {
            return false;
        }
    }
}
