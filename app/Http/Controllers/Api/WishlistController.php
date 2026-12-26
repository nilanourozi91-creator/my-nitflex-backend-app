<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use Exception;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    // all wishlist
    public function index(){
       $wishlist = Wishlist::all();
        return response()->json([
            'data'=>$wishlist,
            'massege'=>'all wishlist is this',
        ]);
    }
      

    // add wishlist
    public function store(Request $request){
       $user=$request->user_id;
       $foundUser=User::where('id','===',$user)->get();
       if (!$foundUser) {
        return response()->json([
            'massge'=>'user not found',
        ]);
       }
        else{
           $wishlist= Wishlist::create([
               'user_id'=>$user,
            ]);
           $wishlstitem= $wishlist->items()->create([
                  'product_id'=>$request->product_id,
                  'wishlist_id'=>$wishlist->id,
            ]);
            return response()->json([
                'data'=>'data added successfuly',
                'wishlist item'=>$wishlstitem,
                'wishlist'=>$wishlist,
            ]);
        }
       
    }
}