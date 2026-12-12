<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\SelectedDoseDate;
use App\Models\PaymentTransaction;

class HomeController extends Controller
{

    public $message='<div style="    width: 100%;
    text-align: center;
    margin-top: 50px;
    font-size: 22px;
    color: #6c6969;
    font-weight: bold;">Unauthorized</div>';
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    public function set_dose_date_1(Request $request){
        if(auth()->user()->role==1){
          SelectedDoseDate::updateOrCreate(['id'=>1],['date_1'=>$request->date]);
        }
    }
    public function set_dose_date_2(Request $request){
         if(auth()->user()->role==1){
        SelectedDoseDate::updateOrCreate(['id'=>1],['date_2'=>$request->date]);
         }
    }

    public function set_dose_date_3(Request $request){
         if(auth()->user()->role==1){
        SelectedDoseDate::updateOrCreate(['id'=>1],['date_3'=>$request->date]);
         }
    }


    
    public function recharge(){
       
        return view('bkash.recharge');
    }

    public function setting(){
        if(auth()->user()->role!=1){
            return abort(response($this->message, 401) );
        }
        $setting= Setting::get()->first();
        return view('settings.setting',compact('setting'));
    }

    public function setting_store(Request $request){
        if(auth()->user()->role!=1){
            return abort(response($this->message, 401) );
        }
       $setting= Setting::get()->first();
       if($setting){
        $setting->amount=$request->amount;
        $setting->save();
        return back()->with('success','File cost updated successfully !');

       }else{
        Setting::create(['amount'=>$request->amount]);
       }

       return back()->with('success','File cost added successfully !');
    }


    public function add_amount(Request $request){
        if(!$request->amount)  return back()->with('error','Amount field is requred !');
        $request->validate([
            'amount'=>'required'
        ]);
        if(auth()->user()->role!=1){
            return 'Unauthorized';
        }
        PaymentTransaction::create([
            'user_id'=>$request->user_id,
            'paymentID'=>'No PaymentId',
            'trxID'=>'No TrxID',
            'paymentExecuteTime'=>\Carbon\Carbon::now()->format('Y-m-d'),
            'amount'=>$request->amount,
            'currency'=>'BDT',
            'merchantInvoice'=>'No Invoice Numver',
            'transactionStatus'=>'Complete for manual',
        ]);
        return back()->with('success','Amount added successfully !');
    }
}
