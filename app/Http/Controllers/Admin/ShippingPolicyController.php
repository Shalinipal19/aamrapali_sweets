<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShippingPolicy;
use Validator;

class ShippingPolicyController extends Controller
{
    public function index()
    {
        $getData=ShippingPolicy::orderBy('id','desc')->get();
        return view('admin.shipping-policy.index')->with('getData', $getData);
    }

    public function addData(Request $request)
    {
        if($request->isMethod('post')){
            $data=$request->all();

            $rules = [
                'title' => 'required',
                'description' => 'required',
            ];

            $customMessages = [
                'title.required' => 'Title is Required',
                'description' => 'Description is Required',
            ];

            $validator = Validator::make($data, $rules, $customMessages);
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $title=$request['title'];
            $description=$request['description'];

            $insertData=array('title' => $title,'description' => $description,'status' => 1);
            ShippingPolicy::insert($insertData);
            return redirect('/admin/shipping-policy')->with("success_message","Shipping Policy added Successfully");
        }
        return view('admin.shipping-policy.add-data');
    }

    public function editData($rowId,Request $request)
    {
        $getData = ShippingPolicy::find($rowId);

        if (!$getData) {
            return redirect('/admin/shipping-policy')->with("error_message", "Shipping not found!");
        }

        if ($request->isMethod('post')) {
        $data = $request->all();

        $rules = [
            'title' => 'required',
            'description' => 'required',
        ];
        $customMessages = [
            'title.required' => 'Title is required',
            'description' => 'Description is required'
        ];

        $validator = Validator::make($data, $rules, $customMessages);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput(); 
        }

        $title = $request->title;
        $description =$request['description'];

        $updateData = ['title' => $title,'description' => $description,];
        ShippingPolicy::where('id', $rowId)->update($updateData);

        return redirect('/admin/shipping-policy')->with("success_message", "Shipping Policy Updated");
        }
        return view('admin.shipping-policy.edit-data')->with('getData', $getData);
    }
}
