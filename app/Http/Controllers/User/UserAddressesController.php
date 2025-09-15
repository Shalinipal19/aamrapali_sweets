<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserAddresses;
use App\Models\States;
use Auth;
use Validator;

class UserAddressesController extends Controller
{
     public function addressBook()
    {
        $userId=Auth::guard('web')->user()->id;

        $getData=UserAddresses::where('user_id',$userId)->get();

        $getStates=States::where('country_id',105)->get();

        return view('front.user.address-book')->with('getData',$getData)->with('getStates',$getStates);
    }

    public function saveAddress(Request $request)
    {
        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules=[
                 'page_name' => 'required',
                 'name' => 'required',
                 'contact' => 'required',
                //  'country' => 'required',
                 'state' => 'required',
                 'city' => 'required',
                 'pincode' => 'required',
                 'address' => 'required',
                 'email' => 'required',
            ];

            $customMessages = [
                'page_name.required' => 'Page Name is required',
                'name.required' => 'Name is required',
                'contact.required' => 'Contact is required',
                'state.required' => 'State is required',
                'city.required' => 'City is required',
                'pincode.required' => 'Pincode is required',
                'address.required' => 'Address is required',
                'email.required' => 'Email is required',
            ];


           $validator = Validator::make($data, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $act_type=$request['act_type'];
            $redirectPage=$request['page_name'];
            $name=$request['name'];
            $contact=$request['contact'];
            $state=$request['state'];
            $city=$request['city'];
            $pincode=$request['pincode'];
            $address=$request['address'];
            $landmark=$request['landmark'];
            $email=$request['email'];
            $userId=Auth::guard('web')->user()->id;
            $sessionId=getBrowserSessionId();
            
            $insertData=array('session_id' => $sessionId,'user_id' => $userId,'name' => $name,'contact' => $contact,'state' => $state,'city' => $city,'pincode' => $pincode,'address' => $address,'landmark' => $landmark,'email' => $email);

            if($act_type=='edit_address')
            {
               $rowId=$request['row_id'];
               UserAddresses::where('id',$rowId)->update($insertData);
            }
            else
            { 
                $addressId=UserAddresses::insertGetId($insertData);

                session()->put('lastAddedAddress', $addressId);
            }

            return redirect($redirectPage)->with("front_success_message","Address Saved");
        }
    }


    public function editAddress(Request $request)
    {
        $data=$request->all();
        $rowId=$data['rId'];
        $account['shippingAddress']=UserAddresses::where('id',$rowId)->get();
        echo json_encode($account);
    }

    public function deleteAddress(Request $request)
    {
        $data=$request->all();
        $rowId=$data['rId'];
        $data=UserAddresses::where('id',$rowId)->delete();
        echo "1";
    }
}
