<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\PinSerial;
use App\Models\ProcurementIssueItems;
use App\Models\ProcurementIssueNote;
use App\Models\ProcurementRequisition;
use App\Models\ProcurementRequisitionItems;
use App\Services\ProcurementIssueService;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\TempRequisitionItems;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProcurementIssueNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = ProcurementIssueNote::select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getBranch', 'getStore'])
                    ->orWhere('issue_number','like','%' . $q. '%')
                    ->orWhere('issue_date','like','%' . $q. '%')
                    ->orWhere('requisition_number','like','%' . $q. '%')
                    ->orWhereHas('getBranch', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    })
                    ->orWhereHas('getStore', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q. '%');
                    });
            });
        }
        $rows = $query->paginate(10);
        $auth_user = Auth::user();

        return view('inventory.procurement-issue-note.index',compact('rows', 'auth_user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $suppliers = Supplier::where('is_active', 1)->get();
        $auth_user_branch = Auth::user()->branch_id;

        $last_pin_serial = PinSerial::select('serial')->latest('created_at')->first();
        $new_pin_serial = ($last_pin_serial->serial??0-0)+1;

        $row = ProcurementRequisition::with('getRequisitionItems')->where('id', $id)->first();

        return view('inventory.procurement-issue-note.create',compact('suppliers', 'auth_user_branch', 'row', 'new_pin_serial'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, ProcurementIssueService $service)
    {
        $validator = $service->createProcurementIssueValidator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $result = $service->createProcurementIssueNote($request);

        if($result){
            return Redirect('/procurement-issue-note')->with('success','New Procurement Issue Note Added Successfully');
        }else{
            return back()->withInput()->with('error','Something is went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ProcurementIssueNote  $procurementIssueNote
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = ProcurementIssueNote::find($id);

        return view('inventory.procurement-issue-note.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ProcurementIssueNote  $procurementIssueNote
     * @return \Illuminate\Http\Response
     */
    public function edit(ProcurementIssueNote $procurementIssueNote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ProcurementIssueNote  $procurementIssueNote
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProcurementIssueNote $procurementIssueNote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ProcurementIssueNote  $procurementIssueNote
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProcurementIssueNote $procurementIssueNote)
    {
        //
    }


    public function updateProcurementStatus(Request $request){
        try {
            DB::beginTransaction();
            $tabs = ProcurementIssueNote::find($request->id);
            $tabs->status = $request->status;
            $tabs->updated_by = Auth::user()->id;
            $success = $tabs->save();
            if ($success){
                DB::commit();
                return response()->json(array('msg'=>'Procurement Issue Note Status Successfully Updated', 'data'=>1));
            } else {
                DB::rollBack();
                return response()->json(array('msg'=>'Sorry Failed To Update', 'data'=>0));
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(array('msg'=>$e->getMessage(), 'data'=>0));
        }
    }
}
