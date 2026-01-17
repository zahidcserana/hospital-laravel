<?php

namespace App\Services;

use App\Models\Supplier;
use App\Models\SupplierContact;
use \Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SupplierService
{
    public function createSupplierValidator($request){
        $validator = Validator::make($request->all(), [
            'code' => ['required', 'unique:suppliers'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:suppliers'],
            'mobile' => ['required'],
            'division_id' => ['required'],
            'district_id' => ['required'],
            'upazila_id' => ['required'],
            'postal_code' => ['required'],
            'address' => ['required']
        ],
            [
                'division_id.required'=>"The division field is required.",
                'district_id.required'=>"The district field is required.",
                'upazila_id.required'=>"The upazila field is required."
            ]);

        return $validator;
    }

    public function updateSupplierValidator($request,$id=''){
        $validator = Validator::make($request->all(), [
            'code' => ['required', Rule::unique('suppliers')->ignore($id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('suppliers')->ignore($id)],
            'mobile' => ['required'],
            'division_id' => ['required'],
            'district_id' => ['required'],
            'upazila_id' => ['required'],
            'postal_code' => ['required'],
            'address' => ['required']
        ],
            [
                'division_id.required'=>"The division field is required.",
                'district_id.required'=>"The district field is required.",
                'upazila_id.required'=>"The upazila field is required."
            ]);

        return $validator;
    }

    public function createSupplier($request){
        try {
            DB::beginTransaction();
            $tab = new Supplier;
            $tab->code = $request->code;
            $tab->name = $request->name;
            $tab->email = $request->email;
            $tab->mobile = $request->mobile;
            $tab->division_id = $request->division_id;
            $tab->district_id = $request->district_id;
            $tab->upazila_id = $request->upazila_id;
            $tab->postal_code = $request->postal_code;
            $tab->address = $request->address;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            if($success){
                if(count($request->contact_person_name)>0){
                    foreach ($request->contact_person_name as $key=>$contact_person){
                        $supplier_contact = SupplierContact::create([
                            'supplier_id' => $tab->id,
                            'contact_person_name' => $contact_person,
                            'contact_person_email' => $request->contact_person_email[$key],
                            'contact_person_mobile' => $request->contact_person_mobile[$key],
                            'contact_person_designation' => $request->contact_person_designation[$key],
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::user()->id
                        ]);
                        if ($supplier_contact){
                            DB::commit();
                            return true;
                        } else {
                            DB::rollBack();
                            return back()->withInput()->with('error_msg','Something is went wrong!!');
                        }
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

    public function editSupplier($id, $request){
        try {
            DB::beginTransaction();
            $tab = Supplier::find($id);
            $tab->name = $request->name;
            $tab->email = $request->email;
            $tab->mobile = $request->mobile;
            $tab->division_id = $request->division_id;
            $tab->district_id = $request->district_id;
            $tab->upazila_id = $request->upazila_id;
            $tab->postal_code = $request->postal_code;
            $tab->address = $request->address;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            if($success){
                if(count($request->contact_person_name)>0){
                    SupplierContact::where('supplier_id', $id)->delete();

                    foreach ($request->contact_person_name as $key=>$contact_person){
                        $supplier_contact = SupplierContact::create([
                            'supplier_id' => $id,
                            'contact_person_name' => $contact_person,
                            'contact_person_email' => $request->contact_person_email[$key],
                            'contact_person_mobile' => $request->contact_person_mobile[$key],
                            'contact_person_designation' => $request->contact_person_designation[$key],
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::user()->id
                        ]);
                        if ($supplier_contact){
                            DB::commit();
                            return true;
                        } else {
                            DB::rollBack();
                            return back()->withInput()->with('error_msg','Something is went wrong!!');
                        }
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

    public function exportSuppliers($rows){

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
