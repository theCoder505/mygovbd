<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Models\ConversationUser;
use Illuminate\Support\Facades\Session;

class ConversationController extends Controller
{
    //

    public function index(Request $request){
        session_start();

       if(isset($_SESSION['user_id'])){
        $conversations=conversation::where('sender_id',$_SESSION['user_id'])->orWhere('receiver_id',$_SESSION['user_id'])->get();
   
       }else{
        $conversations=[];
       }
    
        return view('conversations.index',compact('conversations'));
    }

    public function store(Request $request){
     

        ConversationUser::updateOrCreate(['user_id'=>$request->sender_id]);
     $conversation=Conversation::create(['message'=>$request->message,'sender_id'=>$request->sender_id]);
        return $conversation;
    }

    public function conversation(){
    if(auth()->user()->role!=1){
        return 'Unauthorized';
    }
    $users=ConversationUser::with('sender')->get();
    // dd($users);
        return view('conversations.all-conversations',compact('users'));
    }
    public function conversation_for_user($id){
    if(auth()->user()->role!=1){
        return 'Unauthorized';
    }
        $users=ConversationUser::with('sender')->get();
      
        $current_user=ConversationUser::where('user_id',$id)->first();
        Conversation::where('sender_id',$id)->update(['read_status'=>1]);
        $conversations=conversation::where('sender_id',$id)->orWhere('receiver_id',$id)->get();

        return view('conversations.user-conversation',compact('users','id','conversations','current_user'));
      
    }


    public function conversation_store(Request $request){
        if(auth()->user()->role!=1){
            return 'Unauthorized';
        }

        // return $request->all();
     $conversation=Conversation::create(['message'=>$request->message,'receiver_id'=>$request->receiver_id]);
        return $conversation;
    }

    public function add_credit(Request $request){
        $request->validate([
            'credit'=>'required'
        ]);
        if(auth()->user()->role!=1){
            return 'Unauthorized';
        }

        $user=User::find($request->user_id);
        $old_c=$user->credits;
        $user->credits=$request->credit+$old_c;
        $user->save();
        return back()->withSuccess('Creadit added successfully !');
        
        }
}
