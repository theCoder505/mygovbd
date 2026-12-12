<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Vaccine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 1)->with(['paymentTransaction','orderTransaction'])->get();
        return view('user.index', compact('users'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:20',
            'email' => 'required|max:30',
            'mobile' => 'nullable|max:30',
            'password' => 'required',
        ]);
        User::insert([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'created_at' => now(),
        ]);
        return back()->with('success', 'submited successfully');
    }
    public function store_hospital(Request $request)
    {
        $request->validate([
            'hospital_name' => 'required|max:255',
        ]);
        Hospital::insert([
            'hospital_name' => $request->hospital_name,
            'created_at' => now(),
        ]);
        return back()->with('success', 'submited successfully');
    }

    public function store_vaccine(Request $request)
    {
        $request->validate([
            'vaccine_name' => 'required',
        ]);
        Vaccine::insert([
            'v_name' => $request->vaccine_name,
            'created_at' => now(),
        ]);
        return back()->with('success', 'submited successfully');
    }
    
    
    public function all_users(){
        $users=User::where('role', '!=', 1)->get();
        return view('user.all-users',compact('users'));
    }
    public function user_delete($id){
        $user=User::find($id);
        $user->delete();
        return back()->with('success', 'user deleted successfully');
    }
    public function change_password(){
        return view('auth.change-password');
    }
    public function store_password(Request $request){
        $request->validate([
            'password'=>'required|confirmed|min:6'
        ]);
        $user=User::find(auth()->user()->id);
        $user->password=Hash::make($request->password);
        $user->save();
        return back()->with('success', 'password chenged successfully');
    }


    public function user_change_password($id){
           $user=User::find($id);
        return view('auth.user-change-password',compact('user'));
    }
    
    
    public function store_user_password(Request $request,$id){
        $request->validate([
            'password'=>'required|confirmed|min:6'
        ]);
        $user=User::find($id);
        $user->password=Hash::make($request->password);
        $user->save();
        return back()->with('success', 'password chenged successfully');
    }





}
