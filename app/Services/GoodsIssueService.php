<?php

namespace App\Services;

use App\Models\GinSerial;
use App\Models\Inventory;
use App\Models\PinSerial;
use App\Models\GoodsIssueNoteItems;
use App\Models\GoodsIssueNote;
use App\Models\InterDepartmentRequisition;
use App\Models\InterDepartmentRequisitionItems;
use App\Models\Product;
use App\Models\Store;
use App\Models\TempRequisitionItems;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class GoodsIssueService
{
    public function createGoodsIssueValidator($request){
        $validator = Validator::make($request->all(), [
            'requisition_id' => ['required'],
            'issue_date' => ['required'],
            'requisition_number' => ['required', 'string'],
            'issue_number' => ['required', 'string', 'max:255', 'unique:procurement_issue_notes'],
            'branch_id' => ['required'],
            'store_id' => ['required'],
            'department_id' => ['required'],
        ],
        [
            'requisition_number.required'=>"The requisition number field is required.",
            'issue_number.required'=>"The goods issue number field is required.",
            'issue_number.unique'=>"The goods issue number field must be unique.",
            'issue_date.required'=>"The goods issue date field is required.",
            'branch_id.required'=>"The branch field is required.",
            'store_id.required'=>"The store field is required.",
            'department_id.required'=>"The department field is required.",
        ]);

        return $validator;
    }

    public function createGoodsIssueNote($request){
        $low_value_departments = [1,7,8];

        try {
            DB::beginTransaction();
            $tab = new GoodsIssueNote;
            $tab->issue_date = $request->issue_date;
            $tab->issue_number = $request->issue_number;
            $tab->issued_by = Auth::user()->id;
            $tab->requisition_id = $request->requisition_id;
            $tab->requisition_number = $request->requisition_number;
            $tab->department_id = $request->department_id;
            $tab->branch_id = $request->branch_id;
            $tab->store_id = $request->store_id;
            $tab->remarks = $request->remarks;
            $tab->created_by = Auth::user()->id;
            $tab->updated_by = Auth::user()->id;
            $success = $tab->save();

            $issue_id = $tab->id;
            $branch_id = $tab->branch_id;
            $store_id = $tab->store_id;

            if($success){
                $tab2= new GinSerial;
                $tab2->serial = $request->new_gin_serial;
                $result = $tab2->save();

                $branch_central_store = Store::where('store_type_id',1)->where('branch_id',$branch_id)->first();

                if($request->product_id && $result){
                    foreach ($request->product_id as $index=>$value){
                        $tab3 = new GoodsIssueNoteItems;
                        $tab3->issue_id = $issue_id;
                        $tab3->category_id = $request->category_id[$index];
                        $tab3->brand_id = $request->brand_id[$index];
                        $tab3->product_id = $request->product_id[$index];
                        $tab3->unit_id = $request->unit_id[$index];
                        $tab3->requested_quantity = $request->requested_quantity[$index];
                        $tab3->issued_quantity = $request->issued_quantity[$index];
                        $tab3->unused_quantity = 0;
                        $tab3->created_by = Auth::user()->id;
                        $tab3->updated_by = Auth::user()->id;
                        $success2 = $tab3->save();

                        if($success2){
                            $inventory = Inventory::where('branch_id', '=', $branch_id)->where('store_id', '=', $branch_central_store->id)->where('product_id', '=', $request->product_id[$index])->first();
                            $new_inventory_unit_price = $inventory->unit_price;
                            $new_inventory_quantity = $inventory->quantity;
                            $new_inventory_quantity = ($new_inventory_quantity-0)-$request->issued_quantity[$index];
                            $new_inventory_total_price = ($new_inventory_unit_price-0)*$new_inventory_quantity;

                            if(in_array($request->department_id, $low_value_departments)){
                                $tab4 = Inventory::find($inventory->id);
                                $tab4->quantity = $new_inventory_quantity;
                                $tab4->total_price = $new_inventory_total_price;
                                $success3 = $tab4->save();
                            } else {
                                $tab5 = Inventory::find($inventory->id);
                                $tab5->quantity = $new_inventory_quantity;
                                $tab5->total_price = $new_inventory_total_price;
                                $success3 = $tab5->save();
                                if($success3){
                                    $tab6 = new Inventory;
                                    $tab6->branch_id = $request->branch_id;
                                    $tab6->store_id = $request->store_id;
                                    $tab6->supplier_id = $this->getSupplier($request->product_id[$index]);
                                    $tab6->product_id = $request->product_id[$index];
                                    $tab6->batch = $request->issue_number;
                                    $tab6->quantity = $request->issued_quantity[$index];
                                    $tab6->unit_price = $new_inventory_unit_price;
                                    $tab6->total_price = $request->issued_quantity[$index] * $new_inventory_unit_price;
                                    $tab6->created_by = Auth::user()->id;
                                    $tab6->updated_by = Auth::user()->id;
                                    $result2 = $tab6->save();
                                }
                            }
                        }
                    }

                    if($result2){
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

    public function editGoodsIssueValidator($request,$id=''){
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

    public function editGoodsIssueNote($request,$id){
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
                $requisition_items = InterDepartmentRequisitionItems::where('requisition_number', $tab->requisition_number)->get();
                if(count($requisition_items)>0){
                    foreach ($requisition_items as $key=>$requisition_item){
                        $tabs = InterDepartmentRequisitionItems::find($requisition_item->id);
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

    public function exportGoodsIssueNote($rows){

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
    public function getSupplier($product_id){
        $product = Product::where('id', $product_id)->first();
        $supplier = $product->getSupplier->id;
        return $supplier;
    }
}
