<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\CompanyProfile;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Hash;


class AdminController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard');
    }

    public function login(Request $request){
        if (Auth::guard('admin')->check()) {
        return redirect('admin/dashboard');
        }

        if($request->isMethod('post')){
            $data=$request->all();

            $rules=[
                'email' => 'required|email|max:255',
                'password' => 'required|max:30'
            ];

            $customMessages = [
                'email.required' => 'Email is required',
                'email.email' => 'Valid email is required',
                'password.required' => 'Password is required',
            ];

            $validator = validator::make($data,$rules,$customMessages);

            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if(Auth::guard('admin')->attempt(['email' => $data['email'], 'password' => $data['password']])){
                return redirect('admin/dashboard');
            }else{
                return redirect()->back()->with("error_message","Invalid Email or Password!");
            }
        }
        return view('admin.login');
    }

    public function updatePassword(Request $request) {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login')->with('error_message', 'Please login first.');
        }
    
        if ($request->isMethod('post')) {
            $postData = $request->all();
    
            $rules = [
                'password' => 'required|confirmed',
                'password_confirmation' => 'required'
            ];
            $customMessage = [
                'password.required' => 'Password is required',
                'password.confirmed' => 'Confirm Password do not match',
                'password_confirmation.required' => 'Confirm Password is required',
            ];
    
            $validator = Validator::make($postData, $rules, $customMessage);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
    
            $new_password = Hash::make($postData['password']);
            $rowId = Auth::guard('admin')->user()->id; 
    
            Admin::where('id', $rowId)->update(['password' => $new_password]);
    
            return redirect('/admin/update_password')->with("success_message", "Password updated successfully");
        }
    
        return view('admin.update_password');
    }

    public function updateProfile(){
        $getData = CompanyProfile::all();
        return view('admin.company_profile')->with('getData',$getData);
    }

    public function editCompanyProfile(Request $request){
        if($request->isMethod('post')){
            $data = $request->all();

            $rules=[
                'company_name'=> 'required',
                'company_email' => 'required|email',
                'company_contact' => 'required|numeric',
                'company_whatsapp' => 'required|numeric',
                'company_address' => 'required',
                'company_logo' => 'image',
                'company_favicon' => 'image',
            ];

            $customMessage = [
                'company_name.required' => 'Company Name is required',
                'company_email.required' => 'Company Email is required',
                'company_email.email' => 'Please enter a valid email id',
                'company_contact.required' => 'Company Number is required',
                'company_contact.numeric' => 'Company Number is invalid',
                'company_whatsapp.required' => 'Company Number is required',
                'company_whatsapp.numeric' => 'Company Number is invalid',
                'company_address.required' => 'Company Address is required',
                'company_logo.image' => 'Logo should be image',
                'company_favicon.image' => 'Favicon should be image',
            ];

            $validator = Validator::make($data,$rules,$customMessage);
            if ($validator->fails()){
               return redirect()->back()->withErrors($validator)->withInput();
            }

            $rowId = $data['row_id'];
            $company_name = $data['company_name'];
            $company_email = $data['company_email'];
            $company_contact = $data['company_contact'];
            $company_whatsapp = $data['company_whatsapp'];
            $company_address = strip_tags($data['company_address']);
            $facebook_link = $data['facebook_link'];
            $instagram_link = $data['instagram_link'];
            $linkedin_link = $data['linkedin_link'];
            $youtube_link = $data['youtube_link'];
            $twitter_link = $data['twitter_link'];

            $upData =[
                'company_name' => $company_name,
                'company_email' => $company_email,
                'company_contact' => $company_contact,
                'company_whatsapp' => $company_whatsapp,
                'company_address' => $company_address,
                'facebook_link' => $facebook_link,
                'instagram_link' => $instagram_link,
                'linkedin_link' => $linkedin_link,
                'youtube_link' => $youtube_link,
                'twitter_link' => $twitter_link,
            ];
            // Handle Favicon
            if ($request->hasFile('company_favicon')) {
                $logo_fav = $request->file('company_favicon');
                $companyFav = time() . '_' . $logo_fav->getClientOriginalName();
                $logo_fav->move(public_path('assets/uploads'), $companyFav);

                // Delete old logo if exists
                $oldFav = CompanyProfile::find($rowId)->company_favicon;
                if ($oldFav && file_exists(public_path('assets/uploads/' . $oldFav))) {
                    unlink(public_path('assets/uploads/' . $oldFav));
                }
    
               $upData['company_favicon'] = $companyFav;
            }
    
            // Handle Logo Image
            if ($request->hasFile('company_logo')) {
                $logo = $request->file('company_logo');
                $companyLogo = time() . '_' . $logo->getClientOriginalName();
                $logo->move(public_path('assets/uploads'), $companyLogo);
    
                // Delete old logo if exists
                $oldLogo = CompanyProfile::find($rowId)->company_logo;
                if ($oldLogo && file_exists(public_path('assets/uploads/' . $oldLogo))) {
                    unlink(public_path('assets/uploads/' . $oldLogo));
                }
    
                $upData['company_logo'] = $companyLogo;
            }

            // update company profile data

            CompanyProfile::where('id',$rowId)->update($upData);
            return redirect('admin/edit_company_profile')->with("success_message", "Profile updated successfully");

        }
        $getData = CompanyProfile::where('id',1)->get();
        return view('admin.edit_company_profile')->with('getData',$getData);
    }

    // Logout Functionality
    public function logout(){
        Auth::guard('admin')->logout();
        return redirect('admin/login');
    }
}
