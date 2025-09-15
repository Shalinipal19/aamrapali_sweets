<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PrivacyPolicy;
use Validator;

class PrivacyPolicyController extends Controller
{
    public function index()
    {
        $getData=PrivacyPolicy::orderBy('id','desc')->get();
        return view('admin.privacy-policy.index')->with('getData', $getData);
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
            PrivacyPolicy::insert($insertData);
            return redirect('/admin/privacy-policy')->with("success_message","Privacy Policy added Successfully");
        }
        return view('admin.privacy-policy.add-data');
    }

    public function editData($rowId,Request $request)
    {
        $getData = PrivacyPolicy::find($rowId);

        if (!$getData) {
            return redirect('/admin/privacy-policy')->with("error_message", "Privacy Policy not found!");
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
        PrivacyPolicy::where('id', $rowId)->update($updateData);

        return redirect('/admin/privacy-policy')->with("success_message", "Privacy Policy Updated");
        }
        return view('admin.privacy-policy.edit-data')->with('getData', $getData);
    }
}
