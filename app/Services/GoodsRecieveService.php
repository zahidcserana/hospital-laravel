<?php

namespace App\Services;

use App\Models\GoodsReceiveNote;
use App\Models\GoodsReceiveNoteItems;
use App\Models\GrnSerial;
use App\Models\Inventory;
use App\Models\PinSerial;
use App\Models\PrnSerial;
use App\Models\ProcurementIssueItems;
use App\Models\ProcurementIssueNote;
use App\Models\ProcurementRequisition;
use App\Models\ProcurementRequisitionItems;
use App\Models\TempRequisitionItems;
use \Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class GoodsRecieveService
{
    public function createGoodsRecieveValidator($request){
        $validator = Validator::make($request->all(), [
            'branch_id' => ['required'],
            'store_id' => ['required'],
            'requisition_id' => ['required'],
            'issue_id' => ['required'],
            'requisition_number' => ['required', 'string'],
            'issue_number' => ['required', 'string'],
            'goods_recieve_date' => ['required'],
            'goods_recieve_number' => ['required', 'string', 'max:255', 'unique:goods_receive_notes'],
        ],
        [
            'branch_id.required'=>"The branch field is required.",
            'store_id.required'=>"The store field is required.",
            'requisition_id.required'=>"The procurement requisition id field is required.",
            'issue_id.required'=>"The procurement issue id field is required.",
            'requisition_number.required'=>"The procurement requisition number field is required.",
            'issue_number.required'=>"The procurement issue number field is required.",
            'goods_recieve_number.required'=>"The goods recieve number field is required.",
            'goods_recieve_number.unique'=>"The goods recieve number field must be unique.",
            'goods_recieve_date.required'=>"The goods recieve date field is required.",

        ]);

        return $validator;
    }

    public function createGoodsRecieveNote($request){
        try {
            DB::beginTransaction();
            $tab = new GoodsReceiveNote;
            $tab->branch_id = $request->branch_id;
            $tab->store_id = $request->store_id;
            $tab->requisition_id = $request->requisition_id;
            $tab->requisition_number = $request->requisition_number;
            $tab->issue_id = $request->issue_id;
            $tab->issue_number = $request->issue_number;
            $tab->goods_recieve_number = $request->goods_recieve_number;
            $tab->goods_recieve_date = $request->goods_recieve_date;
            $tab->remarks = $request->remarks;
            $tab->created_by = \Auth::user()->id;
            $tab->updated_by = \Auth::user()->id;
            $success = $tab->save();

            $goods_recieve_id = $tab->id;

            if($success){
                $tab2= new GrnSerial;
                $tab2->serial = $request->new_grn_serial;
                $result = $tab2->save();

                if(count($request->product_id)>0 && $result){

                    foreach ($request->accepted as $key=>$issue_item){
                        $tab3 = new GoodsReceiveNoteItems;
                        $tab3->receive_id = $goods_recieve_id;
                        $tab3->category_id = $request->category_id[$key];
                        $tab3->brand_id = $request->brand_id[$key];
                        $tab3->product_id = $request->product_id[$key];
                        $tab3->unit_id = $request->unit_id[$key];
                        $tab3->purchased_price = $request->purchased_price[$key];
                        $tab3->challan_quantity = $request->challan_quantity[$key];
                        $tab3->physical_quantity = $request->physical_quantity[$key];
                        $tab3->challan_no = $request->challan_no[$key];
                        $tab3->challan_date = $request->challan_date[$key];
                        $tab3->supplier_id = $request->supplier_id[$key];
                        $tab3->supplier_contact_id = $request->supplier_contact_id[$key];
                        $tab3->created_by = \Auth::user()->id;
                        $tab3->updated_by = \Auth::user()->id;
                        $success2 = $tab3->save();

                        if($success2){
                            $tab4 = new Inventory;
                            $tab4->branch_id = $request->branch_id;
                            $tab4->store_id = $request->store_id;
                            $tab4->supplier_id = $request->supplier_id[$key];
                            $tab4->product_id = $request->product_id[$key];
                            $tab4->batch = $request->goods_recieve_number;
                            $tab4->quantity = $request->physical_quantity[$key];
                            $tab4->unit_price = $request->purchased_price[$key];
                            $tab4->total_price = $request->physical_quantity[$key] * $request->purchased_price[$key];
                            $tab4->created_by = \Auth::user()->id;
                            $tab4->updated_by = \Auth::user()->id;
                            $result2 = $tab4->save();
                        }
                    }
                }
                if($result2){
                    DB::commit();
                    return true;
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
