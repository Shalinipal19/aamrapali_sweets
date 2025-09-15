<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactRequests;

class ContactEnquiryController extends Controller
{
    public function index(){
        
        $getData = ContactRequests::orderBy('id','desc')->get();
        return view ('admin.contact-enquiry.index')->with('getData',$getData);
    }
}
