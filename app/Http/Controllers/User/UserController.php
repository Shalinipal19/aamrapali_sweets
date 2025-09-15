<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Cart;
use App\Models\UserAddresses;
use URL;
use Auth;
use Hash;
use Validator;
use Session;
use Illuminate\Support\Facades\Password;

class UserController extends Controller
{
    public function login(Request $request)
    {
        if (Auth::guard('web')->check()) {
        return redirect('user/my-order');
        }

        $metaTitle='Login : :'.getCompanyData('company_name');

        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules = [
                'email' => 'required|email|max:255',
                'password' => 'required',
            ];

            $customMessages = [
                'email.required' => 'Email is required',
                'email.email' => 'Valid email is required',
                'password.required' => 'Password is required',
            ];


            $validator = Validator::make($data, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            if(Auth::guard('web')->attempt(['email' => $data['email'],'password' => $data['password'],'status' => 1,'user_type' => 1]))
            {
                $sessionId=getBrowserSessionId();
                $userId=Auth::guard('web')->user()->id;

                Cart::where('session_id',$sessionId)->update(['user_id' => $userId]);

                UserAddresses::where('session_id', $sessionId)->update(['user_id' => $userId]);

                $getSum=Cart::selectRaw('SUM(total_price) as grandTotal')->where('user_id',$userId)->get();
                $grand_total=$getSum[0]['grandTotal'];

                $shipping_charge=config('constants.shipping_charge',0);
                $payable_amount=$grand_total + $shipping_charge;

                //$upData=array('grand_total' => $grand_total,'shipping_charge' => $shipping_charge,'payable_amount' => $payable_amount);
                $upData=array('grand_total' => $grand_total,'shipping_charge' => $shipping_charge);
                Cart::where('user_id',$userId)->update($upData);
                
                $page_type=$data['page_type'];

                if((isset($page_type)) && ($page_type=='checkout'))
                {
                   return redirect("checkout");
                }
                else
                {
                  return redirect("/");
                }
            }
            else
            {
                return redirect()->back()->with("front_error_message","Invalid Login Credentials");
            }
        }

        return view('front.login')->with('metaTitle', $metaTitle);
       // return view('front.otp-less')->with('metaTitle', $metaTitle);
    }

    public function register(Request $request)
    {
        if($request->isMethod('post'))
        {
            $postData=$request->all();

            
            
            if((!empty($email)) && ($email!="") && ($emailCount!=0))
            {
                $rules = [
                    'name' => 'required',
                    'contact' => 'required|unique:users,contact',
                    'password' => 'required',
                ];

                $customMessages = [
                    'password.required' => 'Password is required',
                    'name.required' => 'Name is required',
                    'contact.required' => 'Contact is required',
                    'contact.unique' => 'Contact Number already exists.Try another contact',
                ];


                $validator = Validator::make($postData, $rules, $customMessages);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
               
                 

                  $email=$postData['email'];
                  $name=$postData['name'];
                  $contact=$postData['contact'];
                  $password=$postData['password'];

                  $new_password=Hash::make($postData['password']);
                  $token = Str::random(64);

                  $inArray=array('name' => $name,'contact' => $contact,'password' => $new_password,'decrypt_password' => $password,'remember_token' => $token,'user_type' => 1,'status' => 1);
                  User::where('id',$userId)->update($inArray);
            }
            else
            {

                $rules = [
                    'email' => 'required|email|max:255|unique:users,email',
                    'name' => 'required',
                    'contact' => 'required|unique:users,contact',
                    'password' => 'required',
                ];

                $customMessages = [
                    'email.required' => 'Email is required',
                    'email.email' => 'Valid email is required',
                    'email.unique' => 'Email already exists.Try another email',
                    'password.required' => 'Password is required',
                    'name.required' => 'Name is required',
                    'contact.required' => 'Contact is required',
                    'contact.unique' => 'Contact Number already exists.Try another contact',
                ];


                $validator = Validator::make($postData, $rules, $customMessages);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                $email=$postData['email'];
                $name=$postData['name'];
                $contact=$postData['contact'];
                $password=$postData['password'];

                $new_password=Hash::make($postData['password']);
                $token = Str::random(64);

                $inArray=array('name' => $name,'email' => $email,'contact' => $contact,'password' => $new_password,'decrypt_password' => $password,'remember_token' => $token,'status' => 1);
                User::insert($inArray);

            }

            $html='<div>
                              <table align="center" cellspacing="0"  cellpadding="0" style="width: 540px;margin: 0 auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 2px;border-color: grey;font: small/1.5 Arial,Helvetica,sans-serif;background:#edf5eddd">
                                <tbody>
                                <tr>
                                  <td style="margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                                    <table cellspacing="0" cellpadding="0" style="width: 100%;margin: auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 0px;border-color: grey;">
                                      <tbody>
                                      <tr>
                                        <td  style="border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;background:#eff6ef">
                                          <table cellspacing="0" cellpadding="0" style="width:100%">
                                            <tbody>
                                            <tr>
                                              <td align="center" >
                                                <img src="'.URL::asset('/public/assets/uploads/'. getCompanyData('company_logo')).'" alt="'.getCompanyData('company_name').'"id="m_5617374659433518123amazonLogo" style="width:80px" class="CToWUd">
                                              </td>
                                            </tr>
                                            </tbody>
                                          </table>
                                        </td>
                                      </tr>

                                      <tr>
                                        <td style="padding:10px;">
                                          <h4>Hi ,</h4>
                                          <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">Thank you for registering  with us.Please verify your email and login to your account.</p>

                                           <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><a href="'.url('verify-account/'.$token).'" style="text-decoration:none;background:#000;color:white;padding:10px;border-radius:10px;font-family:Trebuchet MS" target="_blank">Verify Email</a></p>
                                        </td>
                                      </tr>

                                      <tr>
                                        <td style="padding:10px;">
                                          <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">We hope to see you again soon.
                                          </p>
                                        </td>
                                      </tr>
                                      <tr>
                                        <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;border-top: 1px solid #eaeaea;">
                                          <p style="line-height: 24px;font-size: 9px;color: #9e9e9e;font-family: &quot;arial&quot;,&quot;sans-serif&quot;">This email was sent from a notification-only address that cannot accept incoming email. Please do not reply to this message.
                                          </p>
                                        </td>
                                      </tr>
                                      </tbody>
                                    </table>
                                  </td>
                                </tr>
                                </tbody>
                </table>
            </div>';

            $from=config('constants.from_mail');
            $toEmail=$email;
            $fromName=config('constants.from_mail_name');
            $subject="Verify your email on ".$fromName;

            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                       
            $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";
            mail($email,$subject,$html,$headers,"no-reply@maydtechnologies.com");

           return redirect('/register')->with("front_success_message","Registered Successfully.Please check your email for verification link.");

        }
        return view('front.register');
    }

    public function verifyAccount($token)
    {
        $verifyUser=User::where('remember_token',$token)->first();

        if(!is_null($verifyUser) )
        {
          if($verifyUser->email_verified_at==null)    
          {
            $verifyUser->email_verified_at = now();
            $verifyUser->status = 1;
            $verifyUser->save();

            return redirect('/user/login')->with("front_success_message","Account Verified Successfully.");
          }
          else
          {
            return redirect('/user/login')->with("front_warning_message","Your email is already verified.");
          }
       }
       else
       {
         return redirect('/register')->with("front_error_message","This email is not registered with us.Register Now.");
       }
    }

    public function forgotPassword(Request $request)
    {
        

        if($request->isMethod('post'))
        {
            $postData=$request->all();

            $rules = [
                'email' => 'required|email|max:255',
            ];

            $customMessages = [
                'email.required' => 'Email is required',
                'email.email' => 'Valid email is required',
            ];


            $validator = Validator::make($postData, $rules, $customMessages);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

            $email=$postData['email'];

            $getUser=User::where('email',$email)->first();

            if(!is_null($getUser) )
            {
                   $token = Str::random(64);
                   $getUser->remember_token = $token;
                   $getUser->save();

                   $html='<div>
                                  <table align="center" cellspacing="0"  cellpadding="0" style="width: 540px;margin: 0 auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 2px;border-color: grey;font: small/1.5 Arial,Helvetica,sans-serif;background:#edf5eddd">
                                    <tbody>
                                    <tr>
                                      <td style="margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                                        <table cellspacing="0" cellpadding="0" style="width: 100%;margin: auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 0px;border-color: grey;">
                                          <tbody>
                                          <tr>
                                            <td  style="border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;background:#eff6ef">
                                              <table cellspacing="0" cellpadding="0" style="width:100%">
                                                <tbody>
                                                <tr>
                                                  <td align="center" >
                                                    <img src="'.URL::asset('/public/assets/uploads/'. getCompanyData('company_logo')).'" alt="'.getCompanyData('company_name').'"id="m_5617374659433518123amazonLogo" style="width:80px" class="CToWUd">
                                                  </td>
                                                </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>

                                          <tr>
                                            <td style="padding:10px;">
                                              <h4>Hi ,</h4>
                                              <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">Did you forget your password ?. We have received a request to reset password.Click on the button to reset your password.</p>

                                               <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><a href="'.url('reset-password/'.$token).'" style="text-decoration:none;background:#000;color:white;padding:10px;border-radius:10px;font-family:Trebuchet MS" target="_blank">Reset Password</a></p>
                                            </td>
                                          </tr>

                                          <tr>
                                            <td style="padding:10px;">
                                              <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">We hope to see you again soon.
                                              </p>
                                            </td>
                                          </tr>
                                          <tr>
                                            <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;border-top: 1px solid #eaeaea;">
                                              <p style="line-height: 24px;font-size: 9px;color: #9e9e9e;font-family: &quot;arial&quot;,&quot;sans-serif&quot;">This email was sent from a notification-only address that cannot accept incoming email. Please do not reply to this message.
                                              </p>
                                            </td>
                                          </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>';

                $from=config('constants.from_mail');
                $toEmail=$email;
                $fromName=config('constants.from_mail_name');
                $subject="Reset Password Link on ".$fromName;

                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                           
                $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";
                mail($email,$subject,$html,$headers,"no-reply@maydtechnologies.com");
                        
               return redirect()->back()->with("front_success_message","A reset password link has been sent to your mail.");
            }
            else
            {
               return redirect()->back()->with("front_error_message","This Email is not registered with us.");
            }
        }

        return redirect()->back();
    }
    
    public function forgotPassworda(Request $request)
    {
        if ($request->isMethod('post')) {
            $postData = $request->all();

            $rules = [
                'email' => 'required|email|max:255',
            ];

            $customMessages = [
                'email.required' => 'Email is required',
                'email.email' => 'Valid email is required',
            ];

            $validator = Validator::make($postData, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $email = $postData['email'];

            $user = User::where('email', $email)->first();
            if (!$user) {
                return redirect()->back()->with('front_error_message', 'This email is not registered.');
            }

            $status = Password::sendResetLink(['email' => $email]);

            if ($status === Password::RESET_LINK_SENT) {
                return redirect()->back()->with('front_success_message', 'Password reset link sent to your email.');
            } else {
                return redirect()->back()->with('front_error_message', 'Unable to send reset link. Try again later.');
            }
        }

        return redirect()->back();
    }

    public function resetPassword($token,Request $request)
    {
        $metaTitle='Reset Password : :'.getCompanyData('company_name');
        
            if($request->isMethod('post'))
            {
                $postData=$request->all();

                $rules=['password' => 'required|confirmed','password_confirmation' => 'required'];
                
                $customMessage=[
                     'password.required' => 'Password is required',
                     'password.confirmed' => 'Confirm Password do not match',
                     'password_confirmation.required' => 'Confirm Password is required',
                ];

                $validator = Validator::make($postData, $rules, $customMessages);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                $password=$postData['password'];
                $new_password=Hash::make($postData['password']);
                $rowId=$postData['user_id'];

                $upData=array('password' => $new_password,'decrypt_password' => $password);
                User::where('id',$rowId)->update($upData);

                $getUser=User::where('id',$rowId)->get();
                // $email=$getUser[0]->email;

                $html='<div>
                                      <table align="center" cellspacing="0"  cellpadding="0" style="width: 540px;margin: 0 auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 2px;border-color: grey;font: small/1.5 Arial,Helvetica,sans-serif;background:#edf5eddd">
                                        <tbody>
                                        <tr>
                                          <td style="margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                                            <table cellspacing="0" cellpadding="0" style="width: 100%;margin: auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 0px;border-color: grey;">
                                              <tbody>
                                              <tr>
                                                <td  style="border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;background:#eff6ef">
                                                  <table cellspacing="0" cellpadding="0" style="width:100%">
                                                    <tbody>
                                                    <tr>
                                                      <td align="center" >
                                                        <img src="'.URL::asset('/public/assets/uploads/'. getCompanyData('company_logo')).'" alt="'.getCompanyData('company_name').'"id="m_5617374659433518123amazonLogo" style="width:80px" class="CToWUd">
                                                      </td>
                                                    </tr>
                                                    </tbody>
                                                  </table>
                                                </td>
                                              </tr>

                                              <tr>
                                                <td style="padding:10px;">
                                                  <h4>Hi ,</h4>
                                                  <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">Your password has been reset.Please contact admin if it was not you.</p>
                                                </td>
                                              </tr>

                                              <tr>
                                                <td style="padding:10px;">
                                                  <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">We hope to see you again soon.
                                                  </p>
                                                </td>
                                              </tr>
                                              <tr>
                                                <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;border-top: 1px solid #eaeaea;">
                                                  <p style="line-height: 24px;font-size: 9px;color: #9e9e9e;font-family: &quot;arial&quot;,&quot;sans-serif&quot;">This email was sent from a notification-only address that cannot accept incoming email. Please do not reply to this message.
                                                  </p>
                                                </td>
                                              </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>';

                    $from=config('constants.from_mail');
                    $toEmail=$email;
                    $fromName=config('constants.from_mail_name');
                    $subject="Password Changed on ".$fromName;

                    $headers = "MIME-Version: 1.0" . "\r\n";
                    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                               
                    $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";
                    mail($email,$subject,$html,$headers,"no-reply@maydtechnologies.com");
                            
                return redirect('/user/login')->with("front_success_message","Password reset successfully");

            }

        $verifyUser=User::where('remember_token',$token)->first();

        if(!is_null($verifyUser) )
        {
            return view('front.reset-password')->with('metaTitle', $metaTitle)->with('verifyUser',$verifyUser)->with('token',$token);
        }
        else
        {
            return view('front.error-page')->with('metaTitle', $metaTitle)->with('errorMessage', 'This link has been expired.');
        }
    }

    public function profile()
    {
      if(!Auth::guard('web')->check())
        {
            return redirect('/user/login');
        }
		
        $userId=Auth::guard('web')->user()->id;

        $getData=User::where('id',$userId)->get();

        return view('front.user.profile')->with('getData',$getData);
    }

    public function editProfile(Request $request)
    {
		if(!Auth::guard('web')->check())
        {
            return redirect('/user/login');
        }
		
        if($request->isMethod('post'))
        {
            $postData=$request->all();

            $userId=Auth::guard('web')->user()->id;

            $rules = [
                'email' => 'required|email|max:255|unique:users,email,'.$userId,
                'contact' => 'required|unique:users,contact,'.$userId,
                'name' => 'required'
            ];

            $customMessages = [
                'email.required' => 'Email is required',
                'email.email' => 'Valid email is required',
                'email.unique' => 'Email already exists.Try another email',
                'name.required' => 'Name is required',
                'contact.required' => 'Contact is required',
                'contact.unique' => 'Contact Number already exists.Try another number',
            ];


            $validator = Validator::make($postData, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $email=$postData['email'];
            $name=$postData['name'];
            $contact=$postData['contact'];

            $inArray=array('name' => $name,'email' => $email,'contact' => $contact,'user_type' => 1);
            User::where('id',$userId)->update($inArray);

           return redirect('/user/profile')->with("front_success_message","Profile Updated");

        }
    }

    public function changePassword(Request $request)
    {
		if(!Auth::guard('web')->check())
        {
            return redirect('/user/login');
        }
		
        if($request->isMethod('post'))
        {
            $postData=$request->all();

            $rules=['password' => 'required|confirmed','password_confirmation' => 'required'];

            $customMessages=[
                 'password.required' => 'Password is required',
                 'password.confirmed' => 'Confirm Password do not match',
                 'password_confirmation.required' => 'Confirm Password is required',
            ];

            $validator = Validator::make($postData, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $password=$postData['password'];
            $new_password=Hash::make($postData['password']);
            $rowId=Auth::guard('web')->user()->id;

            $upData=array('password' => $new_password,'decrypt_password' => $password);
            User::where('id',$rowId)->update($upData);
            return redirect('/user/change-password')->with("front_success_message","Password updated successfully");
        }

        $metaTitle="Change Password ::".getCompanyData('company_name');

        return view('front.user.change-password')->with('metaTitle',$metaTitle);
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        session()->invalidate();  
        session()->regenerateToken();

        return redirect('/user/login');
    }
}
