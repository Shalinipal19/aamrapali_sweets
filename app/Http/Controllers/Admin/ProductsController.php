<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\ProductPrice;
use App\Models\ProductGallery;
use Validator;
use Str;
use DB;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductsController extends Controller
{
    public function index(){
        $getData=Products::orderBy('id','desc')->get();
        $size = ProductPrice::select('size')->distinct()->get();
        $getCategories = Category::pluck('category_name', 'id')->toArray();
        $getSubCategories = SubCategory::pluck('subcategory_name', 'id')->toArray();
        return view('admin.product.index')->with('getData', $getData)->with('size',$size)->with('getCategories', $getCategories)->with('getSubCategories', $getSubCategories);
    }

    public function addData(Request $request)
    {
        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules = [
                'category_id' => 'required',
                'name' => 'required',
                'size' => 'required',
                'price' => 'required',
                
                'cover_image' => 'required|image',
            ];

            $customMessages = [
                'category_id.required' => 'Category is required',
                'name.required' => 'Product name is required',
                'size.required' => 'Size is required',
                'price.required' => 'Price is required',
                
                'cover_image.required' => 'Product image is required',
                'cover_image.image' => 'Please select an image',
            ];
            $validator = Validator::make($data, $rules, $customMessages);
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $category_id = is_array($request['category_id']) ? implode(',', $request['category_id']) : $request['category_id'];
            $sub_category_id = is_array($request['sub_category_id']) ? implode(',', $request['sub_category_id']) : $request['sub_category_id'];
            $product_name=$request['name'];
            $size=$request['size'];
            $price=$request['price'];
            $any_discount=$request['any_discount'];
            $description = strip_tags($request['description']);
            $ingredients=$request['ingredients'];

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
            if($request->hasFile('cover_image'))
            {
                $cover_image=$request->file('cover_image');
                if($cover_image->isValid()){
                    $extension = $cover_image->getClientOriginalExtension();
                    $coverImage = time() . rand(1111, 9999) . '.' . $extension;
                    
                    $manager = new ImageManager(new Driver());

                    $image = $manager->read($cover_image);

                      if ($image->width() < 1000 || $image->height() < 1000) {
                        return back()->with("error_message", "Image must be at least 1000x1000 px");
                    }

                    $fileName = time() . rand(1111, 9999) . '.' . $cover_image->getClientOriginalExtension();
                    $image->cover(1000, 1000) 
                        ->save(public_path('assets/uploads/product/' . $fileName));
                        
                    $cover_image->move(public_path('assets/uploads/product'), $coverImage);
                    $slug = Str::slug($product_name);

                    $insertData=array('category_id' => $category_id,'sub_category_id' => $sub_category_id,'name' => $product_name,'image' => $coverImage,'price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'description' => $description,'ingredients' => $ingredients,'slug' => $slug,'status' => 1);
                    $productId=Products::insertGetId($insertData);

                    $insertPrcData=array('product_id' => $productId,'size' => $size,'price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'status'=>1);
                    $product_price_id=ProductPrice::insertGetId($insertPrcData);
                    
                    $imgData=array('product_id' => $productId,'image' => $coverImage);
                    ProductGallery::insert($imgData);
                    
                    return redirect('/admin/products')->with("success_message","Product added");
                }
                else{
                    $slug = Str::slug($product_name);
                    $coverImage="No_Image_Available.jpg";

                    $insertData=array('category_id' => $category_id,'sub_category_id' => $sub_category_id,'name' => $product_name,'image' => $coverImage,'price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'description' => $description,'ingredients' => $ingredients,'slug' => $slug,'status' => 1);
                    $productId=Products::insertGetId($insertData);
                    
                    $insertPrcData=array('product_id' => $productId,'size' => $size,'price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'status'=>1);
                    $product_price_id=ProductPrice::insertGetId($insertPrcData);
                    
                    $imgData=array('product_id' => $productId,'image' => $coverImage);
                    ProductGallery::insert($imgData);

                    return redirect('/admin/products')->with("error_message","Product added but image has invalid extension.Please edit the product for image.");
                }
            }
            else{
                $slug = Str::slug($product_name);
                $coverImage="No_Image_Available.jpg";

                    $insertData=array('category_id' => $category_id,'sub_category_id' => $sub_category_id,'name' => $product_name,'image' => $coverImage,'price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'description' => $description,'ingredients' => $ingredients,'slug' => $slug,'status' => 1);
                    $productId=Products::insertGetId($insertData);

                    $insertPrcData=array('product_id' => $productId,'size' => $size,'price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'status'=>1);
                    $product_price_id=ProductPrice::insertGetId($insertPrcData);
                    
                    $imgData=array('product_id' => $productId,'image' => $coverImage);
                    ProductGallery::insert($imgData);
                    
                return redirect('/admin/products')->with("warning_message","Product added but please upload an image");
            }
        }
        $getCategory=Category::where('status',1)->get();
        $getSubCategory=SubCategory::where('status',1)->get();
        $getSize=ProductPrice::select(DB::raw('DISTINCT(size)'))->get();

        return view('admin.product.add-data')->with(['getCategory' => $getCategory,'getSubCategory' => $getSubCategory, 'getSize' => $getSize]); 
    }

    public function editData($rowId,Request $request)
    {
        $getData = Products::where('id', $rowId)->first();
        $getCategory = Category::where('status', 1)->get();
        $getSubCategory = SubCategory::where('status', 1)->get();
        
        $categoryIds = $getData->category_id ?? '';
        $categoryId = explode(',', $categoryIds);

        $subcategoryIds = $getData->sub_category_id ?? '';
        $subcategoryId = explode(',', $subcategoryIds);

        if($request->isMethod('post'))
        {
        $data=$request->all();

        $rules = [
            'name' => 'required',
            
        ];

        $customMessages = [
            'name.required' => 'Product name is required',
            
        ];

        $validator = Validator::make($data, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $rowId=$request['rowId'];
            $category_id = isset($data['category_id']) && is_array($data['category_id']) 
                ? implode(',', $data['category_id']) : $getData->category_id;

            $sub_category_id = isset($data['sub_category_id']) && is_array($data['sub_category_id']) 
            ? implode(',', $data['sub_category_id']) : $getData->sub_category_id;
            
            $size=$request['size'];
            $product_name=$request['name'];
            $any_discount=$request['any_discount'];
            $description = strip_tags($request['description']);
            $ingredients=$request['ingredients'];

            $slug = Str::slug($product_name);
        if($request->hasFile('cover_image'))
        {
            $cover_image=$request->file('cover_image');
            $oldImage=$request['old_image'];

            if($cover_image->isValid())
            {
                $extension = $cover_image->getClientOriginalExtension();
                $coverImage = time() . rand(1111, 9999) . '.' . $extension;
                $cover_image->move(public_path('assets/uploads/product'), $coverImage);
                $slug = Str::slug($product_name);

                $insertData=array('category_id' => $category_id,'sub_category_id' => $sub_category_id, 'name' => $product_name,'image' => $coverImage,'description' => $description,'ingredients' => $ingredients,'slug' => $slug);
                    Products::where('id',$rowId)->update($insertData);
                    
                    $getGalData=ProductGallery::where('product_id',$rowId)->where('image',$oldImage)->get();
                    if(count($getGalData)!=0)
                    {
                        $galId=$getGalData[0]['id'];
                        $galData=array('image' => $newName);
                        ProductGallery::where('id',$galId)->update($galData);
                    }

                    if(($oldImage!="") && (file_exists('public/assets/uploads/product/'.$oldImage)))
                    {
                        unlink('public/assets/uploads/product/'.$oldImage);
                    }

                return redirect('/admin/products')->with("success_message","Product detail updated");
            }
            else
            {
                $insertData=array('category_id' => $category_id, 'sub_category_id' => $sub_category_id, 'name' => $product_name,'description' => $description,'ingredients' => $ingredients,'slug' => $slug);
                Products::where('id',$rowId)->update($insertData);
               return redirect('/admin/products')->with("success_message","Product detail updated");
            }
        }
        else
        {
            $insertData=array('category_id' => $category_id, 'sub_category_id' => $sub_category_id, 'name' => $product_name,'description' => $description,'ingredients' => $ingredients,'slug' => $slug);
            Products::where('id',$rowId)->update($insertData);
            return redirect('/admin/products')->with("success_message","Product detail updated");
        }
        }
        return view('admin.product.edit-data')->with(['getData' => $getData,'getCategory' => $getCategory, 
        'getSubCategory' => $getSubCategory, 'categoryId' => $categoryId,'subcategoryId' => $subcategoryId,]);
    }

    public function getSubCategories(Request $request)
    {
        $categoryIds = is_array($request->category_ids) 
            ? $request->category_ids : explode(',', $request->category_ids);

        $subCategories = SubCategory::whereIn('category_id', $categoryIds)->get();
        $grouped = $subCategories->groupBy(function($item) {
            return $item->category->category_name ?? 'Other';
        });
        return response()->json($grouped);
    }

    


}
