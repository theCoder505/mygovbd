<?php

use App\Models\Order;
use App\Models\Setting;
use App\Models\PaymentTransaction;

if(!function_exists('total_recharge_amount')){
    function total_recharge_amount(){
        return PaymentTransaction::where('user_id',auth()->user()->id)->get()->sum('amount');
    }
}


if(!function_exists('total_order_amount')){
    function total_order_amount(){
        return Order::where('user_id',auth()->user()->id)->get()->sum('amount');
    }
}

if(!function_exists('total_amount')){
    function total_amount(){
        return total_recharge_amount()-total_order_amount();
    }
}

if(!function_exists('file_cost')){
    function file_cost(){
        $setting=Setting::get()->first();
        return number_format($setting?->amount,2);
    }
}

if(!function_exists('able_to_work')){
    function able_to_work(){
        $setting=Setting::get()->first();
        if(total_amount()>=$setting?->amount){
        
            return true;
        }else{
        
            return false;
        }
       
    }
}




