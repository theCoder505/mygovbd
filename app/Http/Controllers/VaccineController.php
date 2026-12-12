<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VaccineDetails;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class VaccineController extends Controller
{

    public function show_user_create(){
        return view('auth.register');
    }
    public function user_create(Request $request){
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            User::create([
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>Hash::make($request->password)
            ]);

            return back()->with('success','user create success');
    }
    public function show_vaccine_form(){
        return view('vaccine-form');
    }


    public function show_vaccine_list(){
        $datas=VaccineDetails::all();
        return view('vaccine-list',compact('datas'));
    }


    public function create_vaccine(Request $request){
        $request->validate([
                'certificate_no'=>'required',
                'nationality'=>'required',
                'name'=>'required',
                'dob'=>'required',
                'gender'=>'required',
        ]);
        $request->request->add(['created_by'=>auth()->user()->name]);
      
        $randstr=Str::random(150);

        $request->request->add(['url' => $randstr]);


        $data=VaccineDetails::create($request->all());



         $pdf=new \Mpdf\Mpdf(['mode' => 'utf-8','default_font'=>'solaimanlipi', 'format' =>[210,300]]);
        $html=\View::make('pdf-generated-file')->with('data',$data);
        $html->render();

        $stylesheet=file_get_contents(url('/css/mpdf.css'));

        $pdf->WriteHTML($stylesheet,1);

        $pdf->WriteHTML($html);

        $mytime=Carbon::now();

        $pdf->Output($request->name.'.pdf','D');
        return back()->with('success','created successfully');
    }

    public function certificate($id){

        $data=VaccineDetails::where('url',$id)->first();
        if (!is_null($data)){
            return view('show-certificate',compact('data'));
        }
        return '<h2>Something worng</h2>';
    }


    public function certificate_edit($id){
        $data=VaccineDetails::find($id);
        return view('edit-vaccine-form',compact('data'));
    }

    public function certificate_download($id){
        $data=VaccineDetails::find($id);


         $pdf=new \Mpdf\Mpdf(['mode' => 'utf-8','default_font'=>'solaimanlipi', 'format' =>[210,300]]);
        $html=\View::make('pdf-generated-file')->with('data',$data);
        $html->render();

        $stylesheet=file_get_contents(url('/css/mpdf.css'));

        $pdf->WriteHTML($stylesheet,1);

        $pdf->WriteHTML($html);

        $mytime=Carbon::now();

        $pdf->Output($data->name.'.pdf','D');
        return back();
    }

    public function certificate_delete($id){
        $data=VaccineDetails::find($id);
        $data->delete();
        return back()->with('success','deleted success');
    }

    public function certificate_update(Request $request,$id){
        $request->validate([
            'certificate_no'=>'required',
            'nationality'=>'required',
            'name'=>'required',
            'dob'=>'required',
            'gender'=>'required',
        ]);

        $data=VaccineDetails::find($id);
        $data->update($request->all());
        return back()->with('success','update success');
    }
    
    public function user_list(){
        $datas=User::all();
        return view('user-list',compact('datas'));
    }
    
    public function user_delete($id){
        $data=User::find($id);
        $data->delete();
        return back();
    }


    public function check(){
        
        $pdf=new \Mpdf\Mpdf(['mode' => 'utf-8','default_font'=>'solaimanlipi', 'format' =>[210,300]]);
        $html=\View::make('chek-pdf');
        $html->render();

        $pdf->WriteHTML($html);
        $pdf->Output('check.pdf','D');
        return back();
    }
}
