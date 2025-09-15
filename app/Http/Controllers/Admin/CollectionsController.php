<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Collections;

use Validator;
use Str;

class CollectionsController extends Controller
{
    public function index()
    {
        $getData=Collections::orderBy('id','desc')->get();
        return view('admin.collections.index')->with('getData',$getData);
    }

    public function addData(Request $request)
    {
        if($request->isMethod('post')){
            $data=$request->all();

            $rules = [
                'category_name' => 'required',
                'category_image' => 'required|image',
            ];

            $customMessages = [
                'category_name.required' => 'Category name is Required',
                'category_image.required' => 'Category image is required',
                'category_image.image' => 'Please select an image'
            ];

            $validator = Validator::make($data, $rules, $customMessages);
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $category_name=$request['category_name'];
            $description=strip_tags($request['description']);

            if($request->hasFile('category_image')){
                $category_image=$request->file('category_image');
                
                if($category_image->isValid())
                {
                $extension = $category_image->getClientOriginalExtension();
                $categoryImage=time().rand(1111,9999).'.'.$extension;
                $uploadPath = public_path('assets/uploads/category')."/".$categoryImage;

                $extension = $category_image->getClientOriginalExtension();
                $categoryImage=time().rand(1111,9999).'.'.$extension;
                $target_file='public/assets/uploads/collections/'.$categoryImage;
                move_uploaded_file($_FILES["category_image"]["tmp_name"], $target_file);
                }
                $slug = Str::slug($category_name);

                $insertData=array('category_name' => $category_name, 'image' => $categoryImage, 'description' => $description, 'slug' => $slug, 'status' => 1);
                Collections::insert($insertData);

                return redirect('/admin/collections')->with("success_message","Category added Successfully");
            }else{
                return redirect('/admin/add-collections')->with("error_message","Invalid Image");
            }
        }
        return view('admin.collections.add-data');
    }

    public function editData($rowId,Request $request)
    {
        $getData = Collections::find($rowId);

        if (!$getData) {
            return redirect('/admin/category')->with("error_message", "Category not found!");
        }

        if ($request->isMethod('post')) {
        $data = $request->all();

        $rules = [
            'category_name' => 'required',
        ];
        $customMessages = [
            'category_name.required' => 'Category name is required',
        ];

        $validator = Validator::make($data, $rules, $customMessages);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput(); 
        }

        $category_name = $request->category_name;
        $description = strip_tags($request['description']);
        $slug = Str::slug($category_name);

        $updateData = [
            'category_name' => $category_name,
            'description' => $description,
            'slug' => $slug,
        ];

        if ($request->hasFile('category_image')) {
            $category_image = $request->file('category_image');

            if ($category_image->isValid()) {
                $extension = $category_image->getClientOriginalExtension();
                $categoryImage = time() . rand(1111, 9999) . '.' . $extension;
                $target_path = public_path('assets/uploads/collections/') . $categoryImage;
                $category_image->move(public_path('assets/uploads/collections/'), $categoryImage);
                $updateData['image'] = $categoryImage;

                // Delete old image
                if ($getData->image && file_exists(public_path('assets/uploads/collections/' . $getData->image))) {
                    unlink(public_path('assets/uploads/collections/' . $getData->image));
                }
            } else {
                return redirect()->back()->with("warning_message", "Invalid image file.");
            }
        }

        Collections::where('id', $rowId)->update($updateData);
        return redirect('/admin/collections')->with("success_message", "Collections Updated");
        }
        return view('admin.collections.edit-data')->with('getData', $getData);
    }
}
