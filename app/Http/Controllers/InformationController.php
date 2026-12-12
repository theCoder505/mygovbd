<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Gender;
use App\Models\Setting;
use App\Models\Vaccine;
use App\Models\Hospital;
use App\Models\Information;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Crypt;

class InformationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($uid = null)
    {
        if (auth()->user()->role == 1 && $uid) {
            $uid = Crypt::decrypt($uid);
            $user = User::findOrFail($uid);
            $user_name = $user->name;
        } else {
            $uid = auth()->id();
            $user_name = "yours";
        }
        return view('information.index', [
            'informations' => Information::where('created_by', $uid)->orderBy('id','desc')->get(),
            'user_name' => $user_name,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $hospitals = Hospital::all();
        $genders = Gender::all();
        $vaccines = Vaccine::all();
        return view('information.create', compact(['hospitals', 'genders', 'vaccines']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'certificate_no' => 'required|max:20',
            'nid' => 'nullable|max:30|unique:information',
            'birth_certificate' => 'nullable|max:30',
            'passport' => 'nullable|max:30|unique:information',
            'name' => 'required|max:255',
            'nationality' => 'required|max:255',
            'dob' => 'required',
            'gender_id' => 'required',
            'date_of_dose1' => 'required',
            'name_of_dose1' => 'required',
            'date_of_dose2' => 'required',
            'name_of_dose2' => 'required',
            'date_of_dose3' => 'nullable',
            'name_of_dose3' => 'nullable',
            'hospital_id' => 'required',
            'total_dose' => 'required|integer|min:1|max:3',
        ], [
            'gender_id.required' => 'please select a gender',
            'hospital_id.required' => 'please select a hospital',
            'total_dose.integer' => 'only number will excepted',
        ]);
    // $user=User::find(auth()->user()->id);
    //    if($user->credits<1 && auth()->user()->role!=1){
    //         return back()->with('error', 'Your credit is zero, Please renew your credit !');
    //    }
    
       
if(auth()->user()->role!=1){
    
    // $total_c=$user->credits-1;

    // $user->credits=$total_c;
    $setting=Setting::get()->first();
    if(total_amount() >= $setting->amount){
        Order::create([
            'user_id'=>auth()->user()->id,
            'amount'=>$setting->amount,
        ]);
    }else{
         return back()->with('error', 'Your balance is low, Please recharge you account');
    }
    // $user->save();
}
        $randstr=Str::random(150);
        $data=Information::create([
            'certificate_no' => $request->certificate_no,
            'nid' => $request->nid,
            'birth_certificate' => $request->birth_certificate,
            'passport' => $request->passport,
            'name' => $request->name,
            'nationality' => $request->nationality,
            'dob' => $request->dob,
            'gender_id' => $request->gender_id,
            'date_of_dose1' => $request->date_of_dose1,
            'name_of_dose1' => $request->name_of_dose1,
            'date_of_dose2' => $request->date_of_dose2,
            'name_of_dose2' => $request->name_of_dose2,
            'date_of_dose3' => $request->date_of_dose3,
            'name_of_dose3' => $request->name_of_dose3,
            'hospital_id' => $request->hospital_id,
            'total_dose' => $request->total_dose,
            'url'=>$randstr,
            'created_at' => now(),
            'created_by' => auth()->id(),

        ]);
       
        

        
             $pdf=new \Mpdf\Mpdf(['mode' => 'utf-8','default_font'=>'solaimanlipi', 'format' =>[210,300]]);
        $html=\View::make('surokkha.pdf-generated')->with(['data'=>$data]);
        $html->render();

        $pdf->WriteHTML($html);



        $pdf->Output($data->name.'.pdf','D');
    
        // return back()->with('success', 'submited successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Information  $information
     * @return \Illuminate\Http\Response
     */
    public function verify_online($id)
    {
       
        $data = Information::where('url', $id)->first();
        return view('surokkha.show-certificate', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Information  $information
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $information = Information::findOrFail($id);

        $hospitals = Hospital::all();
        $genders = Gender::all();
        $vaccines = Vaccine::all();
        return view('information.edit', compact(['information', 'hospitals', 'genders', 'vaccines']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Information  $information
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
       
        $id = Crypt::decrypt($id);
        $request->validate([
            'certificate_no' => 'required|max:20',
            'nid' => 'nullable|max:30|unique:information,nid,' . $id,
            'birth_certificate' => 'nullable|max:30',
            'passport' => 'nullable|max:30|unique:information,passport,' . $id,
            'name' => 'required|max:255',
            'nationality' => 'required|max:255',
            'dob' => 'required',
            'gender_id' => 'required',
            'date_of_dose1' => 'required',
            'name_of_dose1' => 'required',
            'date_of_dose2' => 'required',
            'name_of_dose2' => 'required',
            'date_of_dose3' => 'nullable',
            'name_of_dose3' => 'nullable',
            'hospital_id' => 'required',
            'total_dose' => 'required|integer|min:1|max:3',
        ], [
            'gender_id.required' => 'please select a gender',
            'hospital_id.required' => 'please select a hospital',
            'total_dose.integer' => 'only number will excepted',
        ]);

        
        $information = Information::findOrFail($id);
        if ($information->created_by == auth()->id()) {
            $information->certificate_no = $request->certificate_no;
            $information->nid = $request->nid;
            $information->birth_certificate = $request->birth_certificate;
            $information->passport = $request->passport;
            $information->name = $request->name;
            $information->dob = $request->dob;
            if ($request->nationality) {
                $information->nationality = $request->nationality;
            }
            $information->gender_id = $request->gender_id;
            $information->date_of_dose1 = $request->date_of_dose1;
            $information->name_of_dose1 = $request->name_of_dose1;
            $information->date_of_dose2 = $request->date_of_dose2;
            $information->name_of_dose2 = $request->name_of_dose2;
            $information->date_of_dose3 = $request->date_of_dose3;
            $information->name_of_dose3 = $request->name_of_dose3;
            $information->hospital_id = $request->hospital_id;
            $information->total_dose = $request->total_dose;
            $information->updated_by =  auth()->id();
            $information->save();
            return back()->with('success', 'updated successfully');
        }
        abort(403);
    }

    public function delete($id){
        if(auth()->user()->role==1){
            
        
        $info=Information::find($id);
        if(!is_null($info)){
            $info->delete();
             return back()->with('success', 'deleted successfully');
        }
    }
    }
    
    public function all_information(){
        $informations=Information::latest()->get();
 
        return view('information.all-informations',compact('informations'));
    }
}
