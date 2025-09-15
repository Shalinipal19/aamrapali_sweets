<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Validator;
use Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class CategoryController extends Controller
{
    public function index()
    {
        $getData=Category::orderBy('id','desc')->get();
        return view('admin.category.index')->with('getData',$getData);
    }

    public function addData(Request $request)
    {
        if($request->isMethod('post')){
            $data=$request->all();

            $rules = [
                'category_name' => 'required',
                'category_type' => 'required',
                'category_image' => 'required|image',
            ];

            $customMessages = [
                'category_name.required' => 'Category name is Required',
                'category_type.required' => 'Category type is Required',
                'category_image.required' => 'Category image is required',
                'category_image.image' => 'Please select an image'
            ];

            $validator = Validator::make($data, $rules, $customMessages);
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $category_name=$request['category_name'];
            $category_type=$request['category_type'];
            $description=strip_tags($request['description']);

            if($request->hasFile('category_image')){
                $category_image=$request->file('category_image');
                
                if($category_image->isValid())
                {
                $extension = $category_image->getClientOriginalExtension();
                $categoryImage=time().rand(1111,9999).'.'.$extension;
                $manager = new ImageManager(new Driver());

                    $image = $manager->read($category_image);

                      if ($image->width() < 640 || $image->height() < 640) {
                        return back()->with("error_message", "Image must be at least 640x640 px");
                    }
                    $fileName = time() . rand(1111, 9999) . '.' . $category_image->getClientOriginalExtension();
                    $image->cover(640, 640)->save(public_path('assets/uploads/category/' . $fileName));

                }
                $slug = Str::slug($category_name);

                $insertData=array('category_name' => $category_name,'category_type' => $category_type, 'image' => $fileName, 'description' => $description, 'slug' => $slug, 'status' => 1);
                Category::insert($insertData);

                return redirect('/admin/category')->with("success_message","Category added Successfully");
            }
            return redirect('/admin/add-category')->with("error_message","Invalid Image");
        }
        return view('admin.category.add-data');
    }

    public function editData($rowId,Request $request)
    {
        $getData = Category::find($rowId);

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
            return redirect()->back()->withErrors($validator)->withInput(); // fix: withErrors, not "eithErrors"
        }

        $category_name = $request->category_name;
        $category_type = $request->category_type;
        $description = strip_tags($request['description']);
        $slug = Str::slug($category_name);

        $updateData = [
            'category_name' => $category_name,
            'category_type' => $category_type,
            'description' => $description,
            'slug' => $slug,
        ];

        if ($request->hasFile('category_image')) {
            $category_image = $request->file('category_image');

            if ($category_image->isValid()) {
                $extension = $category_image->getClientOriginalExtension();
                $categoryImage = time() . rand(1111, 9999) . '.' . $extension;
                $target_path = public_path('assets/uploads/category/') . $categoryImage;
                $category_image->move(public_path('assets/uploads/category/'), $categoryImage);
                $updateData['image'] = $categoryImage;

                // Delete old image
                if ($getData->image && file_exists(public_path('assets/uploads/category/' . $getData->image))) {
                    unlink(public_path('assets/uploads/category/' . $getData->image));
                }
            } else {
                return redirect()->back()->with("warning_message", "Invalid image file.");
            }
        }

        Category::where('id', $rowId)->update($updateData);
        return redirect('/admin/category')->with("success_message", "Category Updated");
        }
        return view('admin.category.edit-data')->with('getData', $getData);
    }

    
}
