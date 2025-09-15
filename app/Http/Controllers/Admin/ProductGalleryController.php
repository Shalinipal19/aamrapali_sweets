<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductGallery;
use App\Models\Products;
use Validator;
use DB;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductGalleryController extends Controller
{
    public function index($productId){
        $getData=ProductGallery::where('product_id',$productId)->get();
        return view('admin.product-gallery.index')->with(['getData'=> $getData, 'productId' => $productId]);
    }

    public function addData($productId,Request $request)
    {
    
        if($request->isMethod('post')){
            $data = $request->all();

            $rules = [
                'product_image.*' => 'required|image'
            ];

            $customMessages = [
                'product_image.required' => 'Product image is required',
                'product_image.image' => 'Please select a valid image',
            ];

            $validator = Validator::make($data, $rules, $customMessages);
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }

            if($request->hasFile('product_image')) {
                foreach ($request->file('product_image') as $product_image) {
                    if ($product_image->isValid()) {
                        $extension = $product_image->getClientOriginalExtension();
                        $productImageName = time() . rand(1111, 9999) . '.' . $extension;

                        $manager = new ImageManager(new Driver());

                        $image = $manager->read($product_image);

                        if ($image->width() < 1000 || $image->height() < 1000) {
                            return back()->with("error_message", "Image must be at least 1000x1000 px");
                        }

                        $fileName = time() . rand(1111, 9999) . '.' . $product_image->getClientOriginalExtension();
                        $image->cover(1000, 1000) 
                            ->save(public_path('assets/uploads/product/' . $fileName));
                        
                        $uploadPath = public_path('assets/uploads/product');
                        $product_image->move($uploadPath, $productImageName);

                        $insertGalData = [
                            'product_id' => (int) $productId,
                            'image' => $productImageName,
                        ];

                        ProductGallery::insert($insertGalData);
                    }
                }

                return redirect('/admin/product-gallery/' . $productId)->with("success_message", "Product Images Added Successfully");
            }
            return redirect()->back()->with("error_message", "No Image Uploaded");
        }
        return view('admin.product-gallery.add-data')->with('productId', $productId);
    }   
}
