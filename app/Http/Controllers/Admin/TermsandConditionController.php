<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TermsandCondition;
use Validator;

class TermsandConditionController extends Controller
{
    public function index()
    {
        $getData=TermsandCondition::orderBy('id','desc')->get();
        return view('admin.termsandcondition.index')->with('getData', $getData);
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
            TermsandCondition::insert($insertData);
            return redirect('/admin/terms-and-condition')->with("success_message","Terms and Condition added Successfully");
        }
        return view('admin.termsandcondition.add-data');
    }

    public function editData($rowId,Request $request)
    {
        $getData = TermsandCondition::find($rowId);

        if (!$getData) {
            return redirect('/admin/terms-and-condition')->with("error_message", "Category not found!");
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
        TermsandCondition::where('id', $rowId)->update($updateData);

        return redirect('/admin/terms-and-condition')->with("success_message", "Terms and Conditions Updated");
        }
        return view('admin.termsandcondition.edit-data')->with('getData', $getData);
    }

}
