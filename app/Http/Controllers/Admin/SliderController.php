<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Validator;

class SliderController extends Controller
{
    public function index()
    {
        $getData=Slider::all();
        return view('admin.slider.index')->with('getData',$getData);
    }

    public function addData(Request $request)
   {
        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules = [
                'title' => 'required',
                'description' => 'required',
                'file_image' => 'required|image'
            ];

            $customMessages = [ 
                'title.required' =>'Title is required',
                'description.required' =>'description is required',
                'file_image.required' => 'Slider image is required',
                'file_image.image' => 'Please select an image'
            ];

            $validator = Validator::make($data,$rules,$customMessages);
            if($validator->fails())
            {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $title=$request['title'];
            $description=$request['description'];

            if($request->hasFile('file_image'))
            {
                $file_image=$request->file('file_image');
                $linked_url=$request['linked_url'] ?? '';

                if($file_image->isValid()){
                    $extension = $file_image->getClientOriginalExtension();
                $fileImage = time() . rand(1111, 9999) . '.' . $extension;
                $uploadPath = public_path('assets/uploads/slider') . "/" . $fileImage;

                $file_image->move(public_path('assets/uploads/slider'), $fileImage);

                    $insertData=array(['linked_url' => $linked_url,'title' => $title,'description' => $description ,'image' => $fileImage,'status' =>1]);
                    Slider::insert($insertData);

                    return redirect('/admin/slider')->with("success_message","Slider uploaded Successfully");
                }
                else{
                    return redirect('/admin/add-slider')->with("error_message","Please upload a valid file");
                }
            }
            else{
                return redirect('/admin/add-slider')->with("error_message","Please upload an image");
            }
        }
    return view('admin.slider.add-data');
   }

   public function editData($rowId, Request $request)
    {
        $getData = Slider::where('id', $rowId)->first();

        if ($request->isMethod('post')) {
            $data = $request->all();

            $rules = [
                'title' => 'required',
                'description' => 'required',
                'file_image' => 'nullable|image',
            ];

            $customMessages = [
                'title.required' => 'Title is required',
                'description.required' => 'Description is required',
                'file_image.image' => 'Please select a valid image',
            ];

            $validator = Validator::make($data, $rules, $customMessages);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $title = $request->title;
            $description = $request->description;
            $linked_url = $request->linked_url ?? '';
            $oldImage = $getData->image;

            $updateData = [
                'title' => $title,
                'description' => $description,
                'linked_url' => $linked_url,
                'status' => 1,
            ];

            // Handle file upload if new image is selected
            if ($request->hasFile('file_image')) {
                $file = $request->file('file_image');

                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $fileImage = time() . rand(1111, 9999) . '.' . $extension;
                    $file->move(public_path('assets/uploads/slider'), $fileImage);

                    // Delete old image if exists
                    if (!empty($oldImage) && file_exists(public_path('assets/uploads/slider/' . $oldImage))) {
                        unlink(public_path('assets/uploads/slider/' . $oldImage));
                    }

                    $updateData['image'] = $fileImage;
                }
            }

            Slider::where('id', $rowId)->update($updateData);

            return redirect('/admin/slider')->with('success_message', 'Data Updated Successfully');
        }

        return view('admin.slider.edit-data')->with('getData', $getData);
    }

}
