<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiry;
class EnquiryController extends Controller
{
    public function index(){
        $getData = Enquiry::orderBy('id','desc')->get();
        
        return view ('admin.enquiry.index')->with('getData',$getData);
    }
}
