<?php

use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Cart;

function getCompanyData($col)
{
    $getData = DB::table('company_profiles')->where('id', 1)->first();
    return $getData ? $getData->$col : null;
}

function getHomeCategories()
{
    return Category::where('category_type','category')->where('status', 1)->limit(5)->get();
}
function getFooterCategories()
{
    return Category::where('category_type','category')->where('status', 1)->get();
}

function getCleanSentenceWordLimit($description,$limit)
{
    $desc=strip_tags(stripslashes($description));
    $line=$desc;
    if (preg_match('/^.{1,'.$limit.'}\b/s', $desc, $match))
    {
    $line=$match[0];
    }
    return $line;
}

function formatInr($amount)
{
    $amount = number_format((float)$amount, 2, '.', '');
    $parts = explode('.', $amount);
    $intPart = $parts[0];
    $decimalPart = isset($parts[1]) ? '.' . $parts[1] : '';

    $lastThree = substr($intPart, -3);
    $rest = substr($intPart, 0, -3);

    if ($rest != '') {
        $lastThree = ',' . $lastThree;
    }

    $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);

    return $rest . $lastThree . $decimalPart;
}

function getSingleCategory($rid)
{
    $getData=DB::table('categories')->where('id',$rid)->get();
    return $getData;
}

function getSingleProduct($proId)
{
    $getData=DB::table('products')->where('id',$proId)->get();
    return $getData;
}

function getProductPrice($proId)
{
    $getData=DB::table('product_prices')->where('product_id',$proId)->where('status',1)->get();
    return $getData;
}

function getSingleProductPrice($rowId)
{
    $getData=DB::table('product_prices')->where('id',$rowId)->get();
    return $getData;
}


function cartCount() {
        $sessionId=getBrowserSessionId();

    if(Auth::guard('web')->check())
    {
        $whereCol="user_id";
        $whereVal=Auth::guard('web')->user()->id;

        $getCartCount=DB::table('carts')->where($whereCol,$whereVal)->count();
        if($getCartCount==0)
        {
            $qty=0;
        }
        else
        {
            $getQty=DB::table('carts')->selectRaw('SUM(quantity) as qty')->where($whereCol,$whereVal)->get();
            $qty=$getQty[0]->qty;
        }
    }
    else
    {
        $whereCol="session_id";
        $whereVal=$sessionId;    

        $getCartCount=DB::table('carts')->where($whereCol,$whereVal)->where('user_id',0)->count();
        if($getCartCount==0)
        {
            $qty=0;
        }
        else
        {
            $getQty=DB::table('carts')->selectRaw('SUM(quantity) as qty')->where($whereCol,$whereVal)->where('user_id',0)->get();
            $qty=$getQty[0]->qty;
        }     
    }
    
    return $qty;
    }

    function getSingleUser($rid)
    {
        $getData=DB::table('users')->where('id',$rid)->get();
        return $getData[0];
    }

    function get_current_pageurl()
    {
        if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') 
        {
            $url = "https://";   
        }
        else
        {
            $url = "http://"; 
        }   

        $url.= $_SERVER['HTTP_HOST'];   
        
        $url.= $_SERVER['REQUEST_URI']; 
        
        return $url;
    }


function getBrowserSessionId()
{
    if(session()->get('browser_sessionId')=='')
    {
        $sessionId = session()->getId();
        session()->put('browser_sessionId',$sessionId);
    }
    else
    {
        $sessionId = session()->get('browser_sessionId');
    }
    return $sessionId;
}
