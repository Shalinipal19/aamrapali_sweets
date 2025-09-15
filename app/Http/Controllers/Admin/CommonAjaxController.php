<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Slider;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Products;
use App\Models\ProductPrice;
use App\Models\ProductGallery;
use App\Models\Testimonial;
use App\Models\Blog;
use App\Models\Enquiry;
use App\Models\ContactRequests;
use App\Models\TermsandCondition;
use App\Models\PrivacyPolicy;
use App\Models\ReturnandRefund;
use App\Models\ShippingPolicy;

class CommonAjaxController extends Controller
{
    public function deleteData(Request $request)
    {
       $data=$request->all();
       $mode=$data['mode'];
       $rowId=$data['rowid'];

       switch($mode)
       {

          case "slider":

            $getOldData=Slider::where('id',$rowId)->get();
            $oldImage=$getOldData[0]['image'];

            Slider::where('id',$rowId)->delete();

            if(($oldImage!="") && (file_exists('public/assets/uploads/slider/'.$oldImage)))
            {
                unlink('public/assets/uploads/slider/'.$oldImage);
            }
            
          break;

          case "category":

            $getOldData=Category::where('id',$rowId)->get();
            $oldImage=$getOldData[0]['image'];

            Category::where('id',$rowId)->delete();

            if(($oldImage!="") && (file_exists('public/assets/uploads/category/'.$oldImage)))
            {
                unlink('public/assets/uploads/category/'.$oldImage);
            }
            
          break;

          case "subcategory":

            $getOldData=SubCategory::where('id',$rowId)->get();
            $oldImage=$getOldData[0]['image'];

            SubCategory::where('id',$rowId)->delete();

            if(($oldImage!="") && (file_exists('public/assets/uploads/subcategory/'.$oldImage)))
            {
                unlink('public/assets/uploads/subcategory/'.$oldImage);
            }
            
          break;

          case "product":

            $getOldData=Products::where('id',$rowId)->get();
            $oldImage=$getOldData[0]['image'];

            Products::where('id',$rowId)->delete();

            if(($oldImage!="") && (file_exists('public/assets/uploads/product/'.$oldImage)))
            {
                unlink('public/assets/uploads/product/'.$oldImage);
            }
            
          break;

          case "testimonial":

            $getOldData=Testimonial::where('id',$rowId)->get();
            $oldImage=$getOldData[0]['image'];

            Testimonial::where('id',$rowId)->delete();

            if(($oldImage!="") && (file_exists('public/assets/uploads/testimonial/'.$oldImage)))
            {
                unlink('public/assets/uploads/testimonial/'.$oldImage);
            }
            
          break;
          case "blog":

            $getOldData=Blog::where('id',$rowId)->get();
            $oldImage=$getOldData[0]['image'];

            Blog::where('id',$rowId)->delete();

            if(($oldImage!="") && (file_exists('public/assets/uploads/blog/'.$oldImage)))
            {
                unlink('public/assets/uploads/blog/'.$oldImage);
            }
            
          break;

          case "enquiry":

            $getOldData=Enquiry::where('id',$rowId)->get();
            Enquiry::where('id',$rowId)->delete();
          break;

          case "contact-enquiry":

            $getOldData=ContactRequests::where('id',$rowId)->get();
            ContactRequests::where('id',$rowId)->delete();
          break;

           case "terms_and_codition":

            $getOldData=TermsandCondition::where('id',$rowId)->get();
            TermsandCondition::where('id',$rowId)->delete();
           break;

           case "privacy-policy":

            $getOldData=PrivacyPolicy::where('id',$rowId)->get();
            PrivacyPolicy::where('id',$rowId)->delete();
           break;

           case "return-and-refund":

            $getOldData=ReturnandRefund::where('id',$rowId)->get();
            ReturnandRefund::where('id',$rowId)->delete();
           break;

           case "shipping-policy":

            $getOldData=ShippingPolicy::where('id',$rowId)->get();
            ShippingPolicy::where('id',$rowId)->delete();
           break;

          case "product-price":
            $getOldData=ProductPrice::where('id',$rowId)->get();            
            ProductPrice::where('id',$rowId)->delete();
          break;

          case "product-gallery":
            $getOldData=ProductGallery::where('id',$rowId)->get();
            ProductGallery::where('id',$rowId)->delete();
          break;
            
            
        }
    }

  public function toggleStatus(Request $request)
  {
        $data = $request->all();
        
        $mode=$data['mode'];
        $action = $data['action'];
        $rowId=$data['rowid']; // 1 for active, 2 for deactive

        \Log::info('Request Data:', $data);

        switch($mode){

                case "slider":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            Slider::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            Slider::where('id',$rowId)->update($upArray);
                            break;
                    }
                break;
                case "category":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            Category::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            Category::where('id',$rowId)->update($upArray);
                            break;
                    }
                break;
                case "subcategory":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            SubCategory::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            SubCategory::where('id',$rowId)->update($upArray);
                            break;
                }
                break;
                case "product":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            Products::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            Products::where('id',$rowId)->update($upArray);
                            break;
                }
                break;
                case "product-price":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            ProductPrice::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            ProductPrice::where('id',$rowId)->update($upArray);
                            break;
                }
                break;
                case "product_newly_launched":
                    switch($action){
                        case "activate":
                            $upArray=array('newly_launched_status' => 1);
                            Products::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray=array('newly_launched_status' => 2);
                            Products::where('id',$rowId)->update($upArray);
                            break;
                    }
                break;

                case "product_best_seller":
                    switch($action){
                        case "activate":
                            $upArray=array('best_seller_status' => 1);
                            Products::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray=array('best_seller_status' => 2);
                            Products::where('id',$rowId)->update($upArray);
                            break;
                    }
                break;

                case "gifting":
                    switch($action){
                        case "activate":
                            $upArray=array('gifting_status' => 1);
                            Category::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray=array('gifting_status' => 2);
                            Category::where('id',$rowId)->update($upArray);
                            break;
                    }
                break;
                                          
                case "stock":
                    switch($action){
                        case "activate":
                            $upArray=array('stock_status' => 1);
                            ProductPrice::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray=array('stock_status' => 2);
                            ProductPrice::where('id',$rowId)->update($upArray);
                            break;
                    }
                break;
                case "testimonial":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            Testimonial::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            Testimonial::where('id',$rowId)->update($upArray);
                        break;
                }
                break;
                case "blog":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            Blog::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            Blog::where('id',$rowId)->update($upArray);
                        break;
                }
                break;
                case "terms_and_codition":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            TermsandCondition::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            TermsandCondition::where('id',$rowId)->update($upArray);
                        break;
                }
                break;
                case "privacy-policy":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            PrivacyPolicy::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            PrivacyPolicy::where('id',$rowId)->update($upArray);
                        break;
                }
                break;
                case "return-and-refund":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            ReturnandRefund::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            ReturnandRefund::where('id',$rowId)->update($upArray);
                        break;
                }
                break;
                case "shipping-policy":
                    switch ($action){
                        case "activate":
                            $upArray = ['status'=> 1];
                            ShippingPolicy::where('id',$rowId)->update($upArray);
                            break;
                        case "deactivate":
                            $upArray = ['status'=> 2];
                            ShippingPolicy::where('id',$rowId)->update($upArray);
                        break;
                }
                break;
               
        }

        return view('admin.ajax-change-status')->with('mode',$mode)->with('rowId',$rowId)->with('action',$action);
    }
}
