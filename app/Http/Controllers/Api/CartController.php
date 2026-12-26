<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\products;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $cart=Cart::with(['user.orders','user.review'])->get();
        return response()->json([
            'success' => true,
            'data' => $cart,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    //   public function store(Request $request )
    // {
    //     try {
    //         $request->validate([
    //         'product_id' => 'required|exists:products,id',
    //         'quantity' =>'required|integer|min:1',
    //     ]);
    //      $user=$request->user();
    //      if (!$user) {
    //         $cartdata=Cart::create([
    //             'user_id'=>$user,
    //             'order_id'=>$request->order_id,
    //         ]);
    //        $cartdata->CartItem()->create([
    //             'cart_id' => $cartdata->id,
    //             'product_id' =>$request->product,
    //             'quantity' => $request->quantity,
    //             'price'=> $request->price,
    //         ]);
    //        }
    //       else{
    //         $foundcart=CartItem::where('cart_id','cartdata')->first();
    //          $foundcart->quantity += $request->quantity;
    //          $foundcart->save();
    //          return response()->json([
    //         'success' => true,
    //         'message' => 'Product added to cart successfully',
    //         'cart' => $user,
    //     ]);
    //       }
    
    //     } catch (Exception $error) {
    //         return response()->json([
    //             'data'=>$error->getMessage(),
    //             'user'=>$user
    //         ]);
    //     }
    // }

    public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'order_id' => 'required|integer|min:1',
        ]);

        // Get logged-in user
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User is not authenticated.',
            ], 401);
        }
        $cart = Cart::firstOrCreate([
            'user_id' => $user->id,
            'order_id'=>$request->order_id,
            'status' => 'active',
        ]);
        $cartItem = CartItem::where('cart_id', $cart->id)->where('product_id', $validated['product_id'])->first();
        if ($cartItem) {
            $cartItem->quantity += $validated['quantity'];
            $cartItem->save();
        } else {
            $product = products::findOrFail($validated['product_id']);
            $cart->cartItems()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'price' => $product->price,
            ]);
        }

        $cart->load('cartIems.product');

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully.',
            'cart' => $cart,
        ], 200);

    } catch (\Exception $error) {

        return response()->json([
            'success' => false,
            'message' => $error->getMessage(),
        ], 500);
    }
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order=Order::FindOrFail($id);
        return response()->json(
            [
                'order'=>$order,
                'succsss'=>true,
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(
        Request $request,
        int $item
    ) {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->getCart($request);

        $cartItem = $cart->items()
            ->with('product.inventory')
            ->findOrFail($item);

        $availableQuantity = $cartItem->product->inventory?->quantity ?? 0;

        if ($validated['quantity'] > $availableQuantity) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available.',
            ], 422);
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully.',
            
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        int $item
    ) {
        $cart = $this->getCart($request);

        $cartItem = $cart->items()->findOrFail($item);

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart.',
        ]);
    }

      public function clear(Request $request)
    {
        $cart = $this->getCart($request);

        $cart->items()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully.',
        ]);

    }
        private function getCart(Request $request){
        return $request->user()->cart()->firstOrCreate([]);
 }   

//  new code .

   public function addToCart(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1',
    ]);

    $user = $request->user();

    $product = products::findOrFail(
        $request->product_id
    );

    if (!$product->is_active ||
        $product->stock < $request->quantity) {
        return response()->json([
            'message' => 'محصول موجود نیست.'
        ], 422);
    }

    $cart = Cart::firstOrCreate([
        'user_id' => $user->id,
        'status' => 'active',
    ]);

    $cartItem = CartItem::where('cart_id', $cart->id)
        ->where('product_id', $product->id)
        ->first();

    if ($cartItem) {

        $cartItem->increment(
            'quantity',
            $request->quantity
        );

    } else {

        $cart->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'price' => $product->price,
        ]);

    }

    return response()->json([
        'message' => 'محصول به سبد خرید اضافه شد.',
        'cart' => $cart->load('cartItems.product'),
    ]);
}
}

