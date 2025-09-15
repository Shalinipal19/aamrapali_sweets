<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Validator;
use Str;
use Image;

class BlogController extends Controller
{
    public function index()
    {
        $getData=Blog::orderBy('id','desc')->get();
        return view('admin.blog.index')->with('getData', $getData);
    }

    public function addData(Request $request)
    {
        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules=[
                 'title' => 'required',
                 'blog_date' => 'required',
                 'description' => 'required',
                 'cover_image' => 'required|image '
            ];

            $customMessages = [
                'title.required' => 'Title is required',
                'blog_date.required' => 'Blog Date is required',
                'description.required' => 'Description is required',
                'cover_image.required' => 'Blog Image is required',
                'cover_image.image' => 'Please select an image',
            ];


            $validator = Validator::make($data, $rules, $customMessages);
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $title=$request['title'];
            $blog_date = date('Y-m-d', strtotime($request->input('blog_date')));
            $tags=$request['tags'];
            $description=$request['description'];

            if($request->hasFile('cover_image'))
            {
                $cover_image=$request->file('cover_image');

                if($cover_image->isValid())
                {
                    $extension = $cover_image->getClientOriginalExtension();
                    $coverImage=time().rand(1111,9999).'.'.$extension;
                    $uploadPath = public_path('assets/uploads/blog')."/".$coverImage;

                    $extension = $cover_image->getClientOriginalExtension();
                    $coverImage=time().rand(1111,9999).'.'.$extension;
                    $target_file='public/assets/uploads/blog/'.$coverImage;
                    move_uploaded_file($_FILES["cover_image"]["tmp_name"], $target_file);
                    $slug = Str::slug($title);

                    $insertData=array('title' => $title,'image' => $coverImage,'blog_date' => $blog_date,'tags' => $tags,'description' => $description,'slug' => $slug,'status' => 1);
                    Blog::insert($insertData);

                    return redirect('/admin/blog')->with("success_message","Blog added");
                }
                else
                {
                    $slug = Str::slug($title);

                    $insertData=array('title' => $title,'image' => '','blog_date' => $blog_date,'tags' => $tags,'description' => $description,'slug' => $slug,'status' => 1);
                    Blog::insert($insertData);

                    return redirect('/admin/blog')->with("error_message","Blog added but image has invalid extension.Please edit the blog for image.");
                }
            }
            else
            {
                    $slug = Str::slug($title);

                    $insertData=array('title' => $title,'image' => '','blog_date' => $blog_date,'tags' => $tags,'description' => $description,'slug' => $slug,'status' => 1);
                    Blog::insert($insertData);
                    return redirect('/admin/blog')->with("warning_message","Blog added but please upload an image");
            }
        }

        return view('admin.blog.add-data');
    } 

    public function editData($rowId, Request $request)
{
    $getData = Blog::find($rowId);

    if (!$getData) {
        return redirect('/admin/blog')->with("error_message", "Blog not found!");
    }

    if ($request->isMethod('post')) {
        $data = $request->all();

        $rules = [
            'title' => 'required',
            'blog_date' => 'required',
            'description' => 'required'
        ];

        $customMessages = [
            'title.required' => 'Title is required',
            'blog_date.required' => 'Blog Date is required',
            'description.required' => 'Description is required'
        ];

        $validator = Validator::make($data, $rules, $customMessages);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Always prepare update data
        $updateData = [
            'title'       => $request->title,
            'tags'        => $request->tags,
            'blog_date'   => $request->blog_date,
            'description' => $request->description,
            'slug'        => Str::slug($request->title),
        ];

        // Handle image upload
        if ($request->hasFile('cover_image')) {
            $cover_image = $request->file('cover_image');
            if ($cover_image->isValid()) {
                $extension  = $cover_image->getClientOriginalExtension();
                $coverImage = time() . rand(1111, 9999) . '.' . $extension;
                $cover_image->move(public_path('assets/uploads/blog/'), $coverImage);

                // Delete old image
                if (!empty($getData->image) && file_exists(public_path('assets/uploads/blog/' . $getData->image))) {
                    unlink(public_path('assets/uploads/blog/' . $getData->image));
                }

                $updateData['image'] = $coverImage; // 👈 Add new image to DB update
            } else {
                return redirect()->back()->with("warning_message", "Invalid image file.");
            }
        }

        // Now update database (with or without image)
        Blog::where('id', $rowId)->update($updateData);

        return redirect('/admin/blog')->with("success_message", "Blog detail updated");
    }

    return view('admin.blog.edit-data')->with('getData', $getData);
}

}
