<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\cards;
use App\Models\card;
use App\Models\order;
use App\Models\OrderDetels;

class cartController extends Controller
{

    public function cart()
{
    $user_id = auth()->user()->id;
    $cartproduct = card::with('product')->where('user_id',$user_id)->get();

    return view('cart', ['cartproduct'=>$cartproduct]);
}

    public function delcart($cart_id)
{
card::find($cart_id)->delete();
    return redirect('/cart');
}

public function addproducttocart($request) {
    $user_id = auth()->user()->id;
  $result= card::where('user_id',$user_id)->where('product_id',$request)->first();
  if($result){
    $result->quantity+=1;
    $result->save();
  }
  else{
       $newcart = new card();
        $newcart->product_id = $request;
        $newcart->user_id = auth()->user()->id;
        $newcart->quantity = 1;
        $newcart->save();
  }


    return redirect('/cart');
}
 public function checkout(){
  $user_id = auth()->user()->id;
    $cartproduct = card::with('product')->where('user_id',$user_id)->get();

    return view('checkout', ['cartproduct'=>$cartproduct]);

    // return view('checkout');


}
 public function storeOrder( Request $request){

    if ($request->isMethod('post')) {


            $validatedData = $request->validate([
            'name'    => 'required|string|max:50',
            'email'   => 'required|email|max:100',
            'phone'   => 'required|string|max:20',
            'address' => 'required|string|max:100',
            'bill' => 'required|string|max:500',
        ]);

        // order::create($validatedData);

$neworder = new order();
$neworder->name = $request->name;
$neworder->email = $request->email;
$neworder->address = $request->address;
$neworder->phone = $request->phone;
$neworder->bill = $request->bill;
$neworder->user_id = auth()->user()->id;

$neworder->save();
$cardpruduct = card::with('product')->where('user_id',auth()->user()->id)->get();
foreach($cardpruduct as $item){
    $neworderdetails=new OrderDetels();
    $neworderdetails->order_id=$neworder->id;
    $neworderdetails->product_id=$item->product_id;
    $neworderdetails->quantity=$item->quantity;
    $neworderdetails->price=$item->product->price;

    $neworderdetails->save();


}

card::where('user_id',auth()->user()->id)->delete();
return redirect('/')->with('success', 'Order placed successfully!');


}
 }
}
