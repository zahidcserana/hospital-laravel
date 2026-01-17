<?php

namespace App\Http\Controllers;

use App\Models\CorporateDiscount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class CorporateDiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = CorporateDiscount::select();

        if($q =$request->q){
            $query =$query
                ->where('company_name','like','%' . $q. '%');
        }

        $rows = $query->paginate(10);

        return view('settings.corporate_discount.index',compact('rows'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('settings.corporate_discount.create');
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = new CorporateDiscount;
        $tab->company_name = $request->company_name;
        $tab->contact_person_name = $request->contact_person_name;
        $tab->contact_person_mobile = $request->contact_person_mobile;
        $tab->contact_person_email = $request->contact_person_email;
        $tab->discount_percent = $request->discount_percent;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/corporate-discount')->with('success','New CorporateDiscount Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\CorporateDiscount  $corporateDiscount
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = CorporateDiscount::find($id);

        return view('settings.corporate_discount.view',compact('row'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\CorporateDiscount  $corporateDiscount
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = CorporateDiscount::find($id);

        return view('settings.corporate_discount.edit',compact('row'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\CorporateDiscount  $corporateDiscount
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = CorporateDiscount::find($id);;
        $tab->company_name = $request->company_name;
        $tab->contact_person_name = $request->contact_person_name;
        $tab->contact_person_mobile = $request->contact_person_mobile;
        $tab->contact_person_email = $request->contact_person_email;
        $tab->discount_percent = $request->discount_percent;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/corporate-discount')->with('success','New CorporateDiscount Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\CorporateDiscount  $corporateDiscount
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = CorporateDiscount::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }

    public function changeCorporateDiscountStatus(Request $request)
    {
        $corporateDiscount = CorporateDiscount::find($request->corporate_discount_id);

        if($corporateDiscount->is_active==1){
            $corporateDiscount->is_active = 0;
        }else{
            $corporateDiscount->is_active = 1;
        }

        $result = $corporateDiscount->save();

        if($result){
            return response()->json(array('data'=>$result));
        }else{
            return response()->json(array('data'=>false));
        }
    }

}
