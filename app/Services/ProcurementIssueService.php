<?php

namespace App\Services;

use App\Notifications\ProcurementRequisitionOnHold;
use App\Models\PinSerial;
use App\Models\ProcurementIssueItems;
use App\Models\ProcurementIssueNote;
use App\Models\ProcurementRequisition;
use App\Models\ProcurementRequisitionItems;
use App\Models\TempRequisitionItems;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class ProcurementIssueService
{
    public function createProcurementIssueValidator($request){
        $validator = Validator::make($request->all(), [
            'branch_id' => ['required'],
            'store_id' => ['required'],
            'requisition_id' => ['required'],
            'issue_date' => ['required'],
            'requisition_number' => ['required', 'string'],
            'issue_number' => ['required', 'string', 'max:255', 'unique:procurement_issue_notes'],
        ],
        [
            'issue_number.required'=>"The procurement issue number field is required.",
            'issue_number.unique'=>"The procurement issue number field must be unique.",
            'requisition_date.required'=>"The requisition date field is required.",
            'branch_id.required'=>"The branch field is required.",
            'store_id.required'=>"The store field is required.",
        ]);

        return $validator;
    }

    public function createProcurementIssueNote($request){

        try {
            DB::beginTransaction();
            $tab = new ProcurementIssueNote;
            $tab->branch_id = $request->branch_id;
            $tab->store_id = $request->store_id;
            $tab->requisition_id = $request->requisition_id;
            $tab->requisition_number = $request->requisition_number;
            $tab->issue_date = $request->issue_date;
            $tab->issue_number = $request->issue_number;
            $tab->work_order_number = $request->work_order_number;
            $tab->remarks = $request->remarks;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            $first_issue_id = $tab->id;
            if($success){
                $tabs= new PinSerial;
                $tabs->serial = $request->new_pin_serial;
                $result = $tabs->save();

                if(count($request->product_id)>0 && $result){
                    foreach ($request->product_id as $key=>$issue_item){
                        $tab2 = new ProcurementIssueItems;
                        $tab2->issue_id = $first_issue_id;
                        $tab2->category_id = $request->category_id[$key];
                        $tab2->brand_id = $request->brand_id[$key];
                        $tab2->product_id = $issue_item;
                        $tab2->unit_id = $request->unit_id[$key];
                        $tab2->purchased_quantity = $request->new_quantity[$key];
                        $tab2->purchased_price = $request->purchased_price[$key];
                        $tab2->supplier_id = $request->supplier_id[$key];
                        $tab2->created_by = Auth::user()->id;
                        $tab2->updated_by = Auth::user()->id;
                        $success2 = $tab2->save();
                    }

                    if($success2){
                        if($request->rest_quantity>0 && !empty($request->purchase_type)){

                            $last_pin_serial = PinSerial::select('serial')->latest('created_at')->first();
                            $new_pin_serial = ($last_pin_serial->serial??0-0)+1;
                            $new_pin_serial2 = generate_custom_serial('PIN',4,'Ymd',5).sprintf("%05d", $new_pin_serial);

                            $tab3 = new ProcurementIssueNote;
                            $tab3->branch_id = $request->branch_id;
                            $tab3->store_id = $request->store_id;
                            $tab3->requisition_id = $request->requisition_id;
                            $tab3->requisition_number = $request->requisition_number;
                            $tab3->issue_date = $request->issue_date;
                            $tab3->issue_number = $new_pin_serial2;
                            $tab3->remarks = $request->remarks;
                            $tab3->has_local_purchase = true;
                            $tab3->created_by = Auth::user()->id;
                            $tab3->updated_by = Auth::user()->id;
                            $success3 = $tab3->save();

                            $second_issue_id = $tab3->id;

                            if($success3) {
                                $tabs2 = new PinSerial;
                                $tabs2->serial = $new_pin_serial;
                                $result2 = $tabs2->save();

                                if($result2){
                                    foreach ($request->purchase_type as $key=>$value){

                                        if($request->purchase_type[$key]=='local'){
                                            $tab4 = new ProcurementIssueItems;
                                            $tab4->issue_id = $second_issue_id;
                                            $tab4->category_id = $request->category_id[$key];
                                            $tab4->brand_id = $request->brand_id[$key];
                                            $tab4->product_id = $request->product_id[$key];
                                            $tab4->unit_id = $request->unit_id[$key];
                                            $tab4->purchased_quantity = $request->rest_quantity[$key];
                                            $tab4->purchased_price = $request->purchased_price[$key];
                                            $tab4->supplier_id = $request->supplier_id[$key];
                                            $tab4->is_local_purchase = true;
                                            $tab4->created_by = Auth::user()->id;
                                            $tab4->updated_by = Auth::user()->id;
                                            $success4 = $tab4->save();
                                        }

                                        if($request->purchase_type[$key]=='partial'){
                                            $item_exists = ProcurementRequisitionItems::where('product_id', $request->product_id[$key])->where('requisition_id', $request->requisition_id)->first();

                                            if ($item_exists) {
                                                $tabs23 = ProcurementRequisitionItems::find($item_exists->id);
                                                $tabs23->partially_processed_quantity = $request->new_quantity[$key];
                                                $tabs23->updated_by = Auth::user()->id;
                                                $result = $tabs23->save();

                                                if($result){
                                                    $tabs24 = ProcurementRequisition::find($request->requisition_id);
                                                    $tabs24->status = 'onhold';
                                                    $tabs24->updated_by = Auth::user()->id;
                                                    $results2 = $tabs24->save();

                                                    if($results2){
                                                        $users = User::find(1);
                                                        $users->notify(new ProcurementRequisitionOnHold($tabs24));
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                DB::commit();
                return true;
            }else{
                DB::rollBack();
                return back()->withInput()->with('error_msg','Something is went wrong!!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function editProcurementIssueValidator($request,$id=''){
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

    public function editProcurementIssueNote($request,$id){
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

    public function exportProcurementIssueNote($rows){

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
