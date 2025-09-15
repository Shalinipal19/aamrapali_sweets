<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Category;
use Validator;
use Str;

class SubCategoryController extends Controller
{
    public function index()
    {
        $getData=SubCategory::orderBy('id','desc')->get();
        return view('admin.subcategory.index')->with('getData',$getData);
    }

    public function addData(Request $request)
    {
        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules = [
                'category_id' => 'required',
                'subcategory_name' => 'required',
                'subcategory_image' => 'required',
            ];

            $customMessages = [
                'category_id.required' => 'Category is required',
                'subcategory_name.required' => 'Subcategory is required',
                'subcategory_image.required' => 'Subcategory image is required',
                'subcategory.image.image' => 'Please select an image',
            ];

            $validator = Validator::make($data, $rules, $customMessages, );
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $category_id=$request['category_id'];
            $subcategory_name=$request['subcategory_name'];

            if($request->hasFile('subcategory_image'))
            {
                $subcategory_image=$request->file('subcategory_image');
                if($subcategory_image->isValid())
                {
                    $extension = $subcategory_image->getClientOriginalExtension();
                    $subcategoryImage=time().rand(1111,9999).'.'.$extension;
                    $uploadPath = public_path('assets/uploads/subcategory')."/".$subcategoryImage;

                    $extension = $subcategory_image->getClientOriginalExtension();
                    $subcategoryImage=time().rand(1111,9999).'.'.$extension;
                    $target_file='public/assets/uploads/subcategory/'.$subcategoryImage;
                    move_uploaded_file($_FILES["subcategory_image"]["tmp_name"], $target_file);
                    $slug = Str::slug($subcategory_name);

                    $insertData=array('category_id' => $category_id, 'subcategory_name' => $subcategory_name, 'image' => $subcategoryImage,'slug' => $slug,'status' => 1);
                    SubCategory::insert($insertData);

                    return redirect('/admin/subcategory')->with("success_message","Category added");
                }
                else{
                    return redirect('/admin/add-subcategory')->with("error_message","Invalid Image");
                }
            }
            else{
                return redirect('/admin/add-subcategory')->with("error_message","Please upload an image");
            }
        }
        $getCategory = Category::where('status', 1)->get();
        return view('admin.subcategory.add-data')->with('getCategory',$getCategory);
    }

    public function editData($rowId, Request $request)
    {
        $getData=SubCategory::where('id',$rowId)->first();
		
		$getCategory=Category::where('status',1)->get();

        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules=[
                 'category_id' => 'required',
                 'subcategory_name' => 'required',
                 'rowId' => 'required '
            ];

            $customMessages = [
                'category_id.required' => 'Category is required',
                'subcategory_name.required' => 'Sub Category name is required',
            ];


            $validator = Validator::make($data, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $category_id=$request['category_id'];
            $subcategory_name=$request['subcategory_name'];

            if($request->hasFile('subcategory_image'))
            {
                $subcategory_image=$request->file('subcategory_image');
                
                $oldImage=$request['old_image'];

                if($subcategory_image->isValid())
                {
                    $extension = $subcategory_image->getClientOriginalExtension();
                    $subcategoryImage=time().rand(1111,9999).'.'.$extension;
                    $uploadPath = Public_path('assets/uploads/subcategory')."/".$subcategoryImage;

                    $extension = $subcategory_image->getClientOriginalExtension();
                    $subcategoryImage=time().rand(1111,9999).'.'.$extension;
                    $target_file='public/assets/uploads/subcategory/'.$subcategoryImage;
                    move_uploaded_file($_FILES["subcategory_image"]["tmp_name"], $target_file);
                    $slug = Str::slug($subcategory_name);

                    $insertData=array('category_id' => $category_id,'subcategory_name' => $subcategory_name,'image' => $subcategoryImage,'slug' => $slug);
                    SubCategory::where('id',$rowId)->update($insertData);

                    if(($oldImage!="") && (file_exists('public/assets/uploads/subcategory/'.$oldImage)))
                    {
                        unlink('public/assets/uploads/subcategory/'.$oldImage);
                    }

                    return redirect('/admin/subcategory')->with("success_message"," Sub Category updated");
                }
                else
                {
                    $insertData=array('category_id' => $category_id,'subcategoryname' => $subcategory_name,'slug' => $slug);
                    SubCategory::where('id',$rowId)->update($insertData);

                    return redirect('/admin/subcategory')->with("warning_message","Image is invalid but category name updated");
                }
            }
            else
            {
               
                $insertData=array('subcategory_name' => $subcategory_name,'slug' => $slug);
                SubCategory::where('id',$rowId)->update($insertData);

                return redirect('/admin/subcategory')->with("success_message","Sub Category name updated");
            }
        }

        return view('admin.subcategory.edit-data')->with('getCategory',$getCategory)->with('getData',$getData);
    }
}
