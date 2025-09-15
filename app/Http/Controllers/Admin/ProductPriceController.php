<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductPrice;
use App\Models\Products;
use Validator;
use DB;

class ProductPriceController extends Controller
{
    public function index($productId){
        $getData=ProductPrice::where('product_id',$productId)->orderBy('id','desc')->get();
        return view('admin.product-price.index')->with('productId', $productId)->with('getData', $getData);
    }

    public function addData($productId,Request $request)
    {
        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules=[
                // 'size' => 'required',
                'price' => 'required'
            ];
            $customMessages = [
                // 'size.required' => 'Size is Required',
                'price.required' => 'Price is Required',
            ];
            $validator = Validator::make($data, $rules, $customMessages);
            if ($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $size=$request['size'];
            $price=$request['price'];
            $productId=$request['product_id'];
            $any_discount=$request['any_discount'];
            switch($any_discount)
            {
                case 1:
                    $discount_type=$request['discount_type'];
                    $discount=$request['discount'];

                    switch($discount_type)
                    {
                        case 1:
                            $disPer=$discount/100;
                            $disAmount=$price * $disPer;
                        break;

                        case 2:
                            $disAmount=$discount;
                        break;
                    }
                    $offerPrice=$price - $disAmount;
                    $offer_price=round($offerPrice);
                break;
                case 2:
                    $discount_type=0;
                    $discount="";
                    $offer_price=$price;
                break;
            }

            $insertPrcData=array('product_id' => $productId,'size' => $size, 'price' => $price, 'discount_type' => $discount_type, 'discount' => $discount, 'offer_price' => $offer_price, 'status' => 1);  
            ProductPrice::insertGetId($insertPrcData);

            return redirect('/admin/product-price/'.$productId)->with("success_message","Price Added");

        }
        $getSize=ProductPrice::select(DB::raw('DISTINCT(size)'))->get();
        return view('admin.product-price.add-data')->with('getSize', $getSize)->with('productId', $productId);
    }

    public function editData($rowId, Request $request)
    {
        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules = [
            // 'size' => 'required',
            'price' => 'required',

            ];
            $customMessages = [
                // 'size.required' => 'Product size is required',
                'price.required' =>    'Product price is required',
            ];
            $validator = Validator::make($data, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $size=$request['size'];
            $price=$request['price'];
            $rowId=$request['rowId'];
            $productId=$request['product_id'];
            $any_discount=$request['any_discount'];

            switch($any_discount)
            {
                case 1:
                    $discount_type=$request['discount_type'];
                    $discount=$request['discount'];

                    switch($discount_type)
                    {
                        case 1:
                            $disPer=$discount/100;
                            $disAmount=$price * $disPer;
                        break;

                        case 2:
                            $disAmount=$discount;
                        break;
                    }

                    $offerPrice=$price - $disAmount;
                    $offer_price=round($offerPrice);
                break;

                case 2:
                    $discount_type=0;
                    $discount="";
                    $offer_price=$price;
                break;
            }
            ProductPrice::where('id', $rowId)->update([
                'size'          => $size,
                'price'         => $price,
                'discount_type' => $discount_type,
                'discount'      => $discount,
                'offer_price'   => $offer_price,
            ]);
            return redirect('/admin/product-price/'.$productId)->with("success_message","Price Updated");
        }

        $getData=ProductPrice::where('id',$rowId)->first();
        if (!$getData) {
            return redirect()->back()->with('error_message', 'Product not found.');
        }
    
        $productId=$getData->product_id;
        $getSize=ProductPrice::select(DB::raw('DISTINCT(size)'))->get();
       return view('admin.product-price.edit-data')->with('getData',$getData)->with('getSize',$getSize)->with('productId',$productId);
    }
}
