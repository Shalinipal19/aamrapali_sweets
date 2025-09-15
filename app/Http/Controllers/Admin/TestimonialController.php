<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Validator;


class TestimonialController extends Controller
{
    public function index()
    {
        $getData=Testimonial::orderBy('id','desc')->get();
        return view('admin.testimonial.index')->with('getData', $getData);
    }

    public function addData(Request $request)
    {
        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules=[
                 'name' => 'required',
                 'rate' => 'required',
                 'comment' => 'required',
                 'cover_image' => 'required|image '
            ];

            $customMessages = [
                'name.required' => 'Name is required',
                'rate.required' => 'Rate is required',
                'comment.required' => 'Comment is required',
                'cover_image.required' => 'User Image is required',
                'cover_image.image' => 'Please select an image',
            ];


            $validator = Validator::make($data, $rules, $customMessages);
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $name=$request['name'];
            $rate=$request['rate'];
            
            $comment=strip_tags($request['comment']);

            if($request->hasFile('cover_image'))
            {
                $cover_image=$request->file('cover_image');

                if($cover_image->isValid())
                {
                    $extension = $cover_image->getClientOriginalExtension();
                    $coverImage=time().rand(1111,9999).'.'.$extension;
                    $uploadPath = public_path('assets/uploads/testimonial')."/".$coverImage;

                    $extension = $cover_image->getClientOriginalExtension();
                    $coverImage=time().rand(1111,9999).'.'.$extension;
                    $target_file='public/assets/uploads/testimonial/'.$coverImage;
                    move_uploaded_file($_FILES["cover_image"]["tmp_name"], $target_file);
                   
                    $insertData=array('name' => $name,'image' => $coverImage,'rating' => $rate,'comment' => $comment,'status' => 1);
                    Testimonial::insert($insertData);

                    return redirect('/admin/testimonial')->with("success_message","Testimonials added");
                }
                else
                {
                    $insertData=array('name' => $name,'image' => '','rating' => $rate,'comment' => $comment,'status' => 1);
                    Testimonial::insert($insertData);

                    return redirect('/admin/testimonial')->with("error_message","Testimonials added but image has invalid extension.Please edit the testimonial for image.");
                }
            }
            else
            {
                    $insertData=array('name' => $name,'image' => '','rating' => $rate,'comment' => $comment,'status' => 1);
                    Testimonial::insert($insertData);
                    return redirect('/admin/testimonial')->with("warning_message","Testimonial added but please upload an image");
            }
        }

        return view('admin.testimonial.add-data');
    }

    public function editData($rowId,Request $request)
    {
        $getData=Testimonial::where('id',$rowId)->get();

        if (!$getData) {
            return redirect('/admin/category')->with("error_message", "Category not found!");
        }

        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules=[
                 'name' => 'required',
                 'rate' => 'required',
                 'comment' => 'required'
            ];

             $customMessages = [
                'name.required' => 'Name is required',
                'rate.required' => 'Rate is required',
                'comment.required' => 'Comment is required'
            ];


            $validator = Validator::make($data, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput(); // fix: withErrors, not "eithErrors"
            }

            $rowId=$request['rowId'];
            $name=$request['name'];
            $rate=$request['rate'];
            $comment=$request['comment'];

            if ($request->hasFile('cover_image')) {
            $cover_image = $request->file('cover_image');

            if ($cover_image->isValid()) {
                $extension = $cover_image->getClientOriginalExtension();
                $coverImage = time() . rand(1111, 9999) . '.' . $extension;
                $target_path = public_path('assets/uploads/testimonial/') . $coverImage;
                $cover_image->move(public_path('assets/uploads/testimonial/'), $coverImage);
                $updateData['image'] = $coverImage;

                // Delete old image
                if ($getData->image && file_exists(public_path('assets/uploads/testimonial/' . $getData->image))) {
                    unlink(public_path('assets/uploads/testimonial/' . $getData->image));
                }
            } else {
                return redirect()->back()->with("warning_message", "Invalid image file.");
            }
        }
            $updateData=array('name' => $name,'rating' => $rate,'comment' => $comment);
            Testimonial::where('id', $rowId)->update($updateData);
            return redirect('/admin/testimonial')->with("success_message", "Testimonial Updated");
        }
        return view('admin.testimonial.edit-data')->with('getData',$getData);
    }
}
