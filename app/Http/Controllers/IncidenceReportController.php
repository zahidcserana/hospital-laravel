<?php

namespace App\Http\Controllers;

use App\Models\IncidenceReport;
use App\Notifications\IncidenceReportSubmitted;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class IncidenceReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $notificationid = $request->notification_id;

        $notification = auth()->user()->unreadNotifications->find($notificationid);
        if($notification) {
            $notification->markAsRead();
        }

        $query = IncidenceReport::select();

        if($q =$request->q){
            $query =$query->where(function ($query)use($q){
                $query->with(['getBranch', 'getStore'])
                    ->orWhere('date_of_report','like','%' . $q. '%')
                    ->orWhere('place','like','%' . $q. '%')
                    ->orWhere('time','like','%' . $q. '%')
                    ->orWhere('report_type','like','%' . $q. '%')
                    ->orWhere('report_description','like','%' . $q. '%')
                    ->orWhere('recommendation','like','%' . $q. '%')
                    ->orWhereHas('getReportingPerson', function ($query) use ($q) {
                        $query->where('full_name', 'like', '%' . $q. '%');
                    });
            });
        }

        if($id =$request->id){
            $query =$query->where('id', $id);
        }

        $rows = $query->paginate(10);
        $auth_user = Auth::user();

        return view('inventory.incidence-report.index',compact('rows', 'auth_user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users = User::where('branch_id',Auth::user()->branch_id)->get();
        return view('inventory.incidence-report.create', compact('users'));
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
            'date_of_report' => ['required', 'string', 'max:255'],
            'place' => ['required'],
            'time' => ['required'],
            'reporting_person' => ['required'],
            'report_type' => ['required'],
            'report_description' => ['required'],
            'recommendation' => ['required']
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = new IncidenceReport;
        $tab->date_of_report = $request->date_of_report;
        $tab->place = $request->place;
        $tab->time = $request->time;
        $tab->reporting_person = $request->reporting_person;
        $tab->report_type = $request->report_type;
        $tab->report_description = $request->report_description;
        $tab->recommendation = $request->recommendation;
        $tab->created_by = Auth::user()->id;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            $users = User::find(1);
            $users->notify(new IncidenceReportSubmitted($tab));
            return Redirect('/incidence-report')->with('success','New Incident Report Added Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\IncidenceReport  $incidenceReport
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $row = IncidenceReport::find($id);

        return view('inventory.incidence-report.view',compact('row'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\IncidenceReport  $incidenceReport
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = IncidenceReport::find($id);
        $users = User::where('branch_id',Auth::user()->branch_id)->get();
        return view('inventory.incidence-report.edit',compact('row', 'users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\IncidenceReport  $incidenceReport
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'date_of_report' => ['required', 'string', 'max:255'],
            'place' => ['required'],
            'time' => ['required'],
            'reporting_person' => ['required'],
            'report_type' => ['required'],
            'report_description' => ['required'],
            'recommendation' => ['required']
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tab = IncidenceReport::find($id);;
        $tab->date_of_report = $request->date_of_report;
        $tab->place = $request->place;
        $tab->time = $request->time;
        $tab->reporting_person = $request->reporting_person;
        $tab->report_type = $request->report_type;
        $tab->report_description = $request->report_description;
        $tab->recommendation = $request->recommendation;
        $tab->updated_by = Auth::user()->id;
        $result = $tab->save();

        if($result){
            return Redirect('/incidence-report')->with('success','Incidence Report Updated Successfully');
        }else{
            return back()->withInput()->with('error','Something went wrong!!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\IncidenceReport  $incidenceReport
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $del = IncidenceReport::destroy($id);
        if($del){
            return 1;
        } else {
            return 0;
        }
    }
}
