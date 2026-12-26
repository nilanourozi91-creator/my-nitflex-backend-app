<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\products;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
     public function index()
    {
        $orders =Order::with(['user','payment'])->latest()->paginate('10');
        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }

    public function show( string $id)
    {
       $order =Order::findOrFail($id);
       return response()->json([
        'data'=>$order->load(['user','items','payment']),
       ]);
    }

    public function store(Request $request){

    $user=$request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User is not authenticated.',
            ], 401);
        }
    try {
        // 1. Create Order
        $order = Order::create([
            'shipping_address' => $request->shipping_address,
            'city'=>$request->city,
            'province' => $request->province,
            'delivery_instructions' =>$request->delivery_instructions ?? null,
            'payment_method' => $request->payment_method,
            'subtotal' => $request->subtotal,
            'discount' => $request->discount ?? 0,
            'delivery_fee' => $request->delivery_fee,
            'total' => $request->total,
            'total_amount'=>$request->total_amount,
            ]);
            // create user
        $order->user()->create([
            'user_id' =>$user->id,
            'name' => $request->name,
            'email' => $request->email,
            'password'=>$request->password,
            'phoneNumber' => $request->phoneNumber,
        ]); 

        foreach ($request->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }
        $order->load('items.product');
        return response()->json([
            'success' => true,
            'message' => 'Order created successfully.',
            'order' => $order,
        ], 201);

    } catch (\Throwable $e) {

        return response()->json([
            'success' => $user,
            'message' => 'Failed to create order.',
            'error' => $e->getMessage(),
        ], 500);
    }
}


 public function GetCountOrder(){
     $order =Order::all()->count();
     return response()->json([
        'data'=>$order
     ]);
  }
    


}
    

