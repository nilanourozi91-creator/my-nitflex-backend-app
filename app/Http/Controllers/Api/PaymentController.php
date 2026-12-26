<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // index
    public function index(){
        $payment=Payment::all();
        return response()->json([
            'data'=>$payment,
            'seccess'=>true,
        ]);
    }
    // store
      public function store(Request $request){
    $user=$request->user();
    $order=Order::where('user_id',$user)->first();
    if (!$order) {
        return response()->json([
            'massege'=>'order not found',
            'success'=>false
        ]);
    }
      $createpayment=Payment::create([
            'order_id'=>$order->id,
            'amount'=>$request->amount,
            'method'=>$request->method,
            'transaction_id'=>$request->transaction_id,
            'notes'=>$request->notes,
        ]);

        return response()->json([
            'data'=>$createpayment,
            'user'=>$user,
            'order'=>$order,
            'success'=>true,
        ]);
}
}