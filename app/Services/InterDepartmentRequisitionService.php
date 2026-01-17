<?php

namespace App\Services;

use App\Models\IdrSerial;
use App\Models\InterDepartmentRequisition;
use App\Models\InterDepartmentRequisitionItems;
use App\Models\TempInterDepartmentRequisitionItems;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class InterDepartmentRequisitionService
{
    public function createInterDepartmentRequisitionValidator($request){
        $validator = Validator::make($request->all(), [
            'requisition_number' => ['required', 'string', 'max:255', 'unique:inter_department_requisitions'],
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

    public function editInterDepartmentRequisitionValidator($request,$id=''){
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

    public function createInterDepartmentRequisition($request){
        try {
            DB::beginTransaction();
            $tab = new InterDepartmentRequisition;
            $tab->requisition_number = $request->requisition_number;
            $tab->requisition_date = $request->requisition_date;
            $tab->requested_by = Auth::user()->id;
            $tab->department_id = $request->department_id;
            $tab->branch_id = $request->branch_id;
            $tab->store_id = $request->store_id;
            $tab->expected_delivery_date = $request->expected_delivery_date;
            $tab->remarks = $request->remarks;
            $tab->is_active = 0;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            if($success){
                $tabs= new IdrSerial;
                $tabs->serial = $request->new_idr_serial;
                $result = $tabs->save();

                $requisition_items = TempInterDepartmentRequisitionItems::where('requisition_number', $tab->requisition_number)->get();
                if(count($requisition_items)>0){
                    foreach ($requisition_items as $key=>$requisition_item){
                        $tabs = TempInterDepartmentRequisitionItems::find($requisition_item->id);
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

    public function editInterDepartmentRequisition($request,$id){
        try {
            DB::beginTransaction();
            $tab = InterDepartmentRequisition::find($id);;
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
                $requisition_items = TempInterDepartmentRequisitionItems::where('requisition_number', $tab->requisition_number)->get();
                if(count($requisition_items)>0){
                    foreach ($requisition_items as $key=>$requisition_item){
                        $tabs = TempInterDepartmentRequisitionItems::find($requisition_item->id);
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

    public function exportInterDepartmentRequisition($rows){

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

    public function approveInterDepartmentRequisition($requisition_id){
        $role_id= Auth::user()->role_id;
        $permitted_roles = array(4,8);
        if (in_array($role_id, $permitted_roles)) {
            try {
                DB::beginTransaction();
                $tab = InterDepartmentRequisition::find($requisition_id);

                if($role_id==8 && $tab->admin_recommendation==0){
                    $tab->admin_recommendation = 1;
                    $tab->updated_by = Auth::user()->id;
                    $success = $tab->save();
                    if ($success){
                        DB::commit();
                        return true;
                    }
                }elseif($role_id==4 && $tab->admin_recommendation==1 && $tab->facility_director_approval==0){
                    $requisition_items = TempInterDepartmentRequisitionItems::where('requisition_id',$requisition_id)->get();
                    if($requisition_items) {
                        foreach ($requisition_items as $key => $requisition_item) {
                            $tab2 = new InterDepartmentRequisitionItems;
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
                            $tab->facility_director_approval = 1;
                            $tab->is_active = 1;
                            $tab->updated_by = Auth::user()->id;
                            $success2 = $tab->save();
                            if($success2){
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
        } else {
            return false;
        }
    }
}
