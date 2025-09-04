<?php

namespace App\Http\Controllers;


use App\Models\Product;
use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;
class CartController extends Controller
{
    public function add(Request $request)
    {
       
      // cart::store('hamada-cart');
      // $product=Product::find($request->productId);
    //Cart::instance('hamada-cart')->add($product->id,$product->name,$request->qty,$product->price);
    //Cart::instance('hamada-cart')->add('253ad','product 1',1,9.99);
   // Cart::instance('hamada-cart')->add('253ad','product 1',1,9.99);
       
       // return response()->json(Cart::count());
       //return response()->json(["data"=>Cart::content()=>Cart::instance('hamada-cart'),"count",Cart::count()]);
       return response()->json([
     "data" => Cart::content(),"count",
     "content"=>Cart::instance('hamada-cart')->content()
]);
    }

 public function index(){

   }

   public function update(){

   }
   public function remove(){

   }

}
























