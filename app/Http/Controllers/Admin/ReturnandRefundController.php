<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReturnandRefund;
use Validator;


class ReturnandRefundController extends Controller
{
    public function index()
    {
        $getData=ReturnandRefund::orderBy('id','desc')->get();
        return view('admin.return-and-refund.index')->with('getData', $getData);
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
            ReturnandRefund::insert($insertData);
            return redirect('/admin/return-and-refund')->with("success_message","Return and Refund added Successfully");
        }
        return view('admin.return-and-refund.add-data');
    }

    public function editData($rowId,Request $request)
    {
        $getData = ReturnandRefund::find($rowId);

        if (!$getData) {
            return redirect('/admin/return-and-refund')->with("error_message", "Return and Refund found!");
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
        $description = $request['description'];

        $updateData = ['title' => $title,'description' => $description,];
        ReturnandRefund::where('id', $rowId)->update($updateData);

        return redirect('/admin/return-and-refund')->with("success_message", "Return and Refund Updated");
        }
        return view('admin.return-and-refund.edit-data')->with('getData', $getData);
    }
}
