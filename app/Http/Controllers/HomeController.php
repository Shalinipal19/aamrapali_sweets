<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use App\Models\Slider;

use App\Models\Category;

use App\Models\SubCategory;

use App\Models\Products;

use App\Models\ProductPrice;

use App\Models\ProductGallery;

use App\Models\ContactRequests;

use App\Models\Testimonial;

use App\Models\Blog;

use App\Models\Enquiry;

use App\Models\TermsandCondition;

use App\Models\PrivacyPolicy;

use App\Models\ReturnandRefund;

use App\Models\ShippingPolicy;

use App\Helpers\helper;

use Validator;

use URL;

use Mail;

use Illuminate\Support\Facades\DB;

use Str;



class HomeController extends Controller

{

    public function index()

    {             

        $slider=Slider::where('status',1)->orderBy('id','DESC')->get();

        $category=Category::where('category_type','category')->where('status',1)->limit(4)->get();

        $categoryIds = $category->pluck('id');

        $getProduct=Products::where(function($query) use ($categoryIds) {

            foreach ($categoryIds as $catId) {

                $query->orWhereRaw('FIND_IN_SET(?, category_id)', [$catId]);

            }

        })->where('status', 1)->get();

        $proDiscount=Products::with('latestPrice')->where('status',1)->where('discount_type', '!=', 0)->where('discount', '>', 0)->get();

        $newProduct=Products::where('status', 1)->where('newly_launched_status',1)->get();

        $bestProduct=Products::where('status', 1)->where('best_seller_status',1)->limit(2)->get();

        $testimonials=Testimonial::where('status',1)->get();

        $blog=Blog::where('status',1)->get();

        return view('front.index')->with(['slider' => $slider, 'category' => $category, 'getProduct' => $getProduct, 'proDiscount' => $proDiscount,

            'newProduct' => $newProduct, 'bestProduct' => $bestProduct, 'testimonials' => $testimonials, 'blog' => $blog]);

    }



    public function searchResult(Request $request)
    {
        $search_value = $request->input('search_result', $request->input('search', ''));
        $searchValue  = strtolower($search_value);

        $getProduct = Products::with([
            'category',
            'productPrice' => function($q){
                $q->where('status', 1);
            }
        ])
        ->where('status', 1)
        ->when($searchValue, function ($query) use ($searchValue) {
            $query->where(function($q) use ($searchValue) {
                 $q->whereRaw('LOWER(name) = ?', [$searchValue])
                  ->orWhereRaw('LOWER(name) LIKE ?', ["%{$searchValue}%"])
                  ->orWhereHas('category', function ($q2) use ($searchValue) {
                      $q2->whereRaw('LOWER(category_name) LIKE ?', ["%{$searchValue}%"]);
                  });
            });
        })
        ->paginate(6);

        $getProduct->getCollection()->transform(function ($product) {
            $product->max_offer_price = $product->productPrice->max('offer_price');
            $product->max_price       = $product->productPrice->max('price');
            return $product;
        });

        $matchedCategory = Category::whereRaw('LOWER(category_name) LIKE ?', ["%{$searchValue}%"])->first();
        $matchedProduct  = Products::whereRaw('LOWER(name) LIKE ?', ["%{$searchValue}%"])->first();

        $category = (object)[
            'id' => $matchedCategory ? $matchedCategory->id 
                : ($matchedProduct ? $matchedProduct->category_id : 0),
            'category_name' => $search_value ? 'Search Result' : 'All Products',
            'slug' => 'search-result',
            'description' => $search_value ? "Results for '{$search_value}'" : "",
        ];

        $productCount     = $getProduct = Products::with([
            'category',
            'productPrice' => function($q){
                $q->where('status', 1);
            }
        ])
        ->where('status', 1)
        ->when($searchValue, function ($query) use ($searchValue) {
            $query->where(function($q) use ($searchValue) {
                 $q->whereRaw('LOWER(name) = ?', [$searchValue])
                  ->orWhereRaw('LOWER(name) LIKE ?', ["%{$searchValue}%"])
                  ->orWhereHas('category', function ($q2) use ($searchValue) {
                      $q2->whereRaw('LOWER(category_name) LIKE ?', ["%{$searchValue}%"]);
                  });
            });
        })
        ->count();
        $categories       = Category::where('status', 1)->get();
        $maxPrice         = ProductPrice::whereIn('product_id', $getProduct->pluck('id'))->max('offer_price');
        $minPrice         = ProductPrice::whereIn('product_id', $getProduct->pluck('id'))->min('offer_price');
        $minPrice         = $minPrice > 1100 ? $minPrice - 1000 : $minPrice;
        $inStockCount     = ProductPrice::where('status', 1)->count();
        $outOfStockCount  = ProductPrice::where('status', 0)->count();
        

        if ($request->ajax()) {
            return view('front.product_ajax_list', compact(
                'category','getProduct','categories','maxPrice',
                'inStockCount','outOfStockCount','productCount'
            ));
        }

        return view('front.collections_details', compact(
            'category','getProduct','categories',
            'maxPrice','minPrice','inStockCount','outOfStockCount','productCount'
        ))->with('metaTitle', 'Search Products :: ' . getCompanyData('company_name'));
    }



    public function searchSuggestions(Request $request)

    {

        $term = strtolower($request->input('q', ''));



        $results = [];



        // Categories

        $categories = Category::where('status', 1)

            ->whereRaw('LOWER(category_name) LIKE ?', ["%{$term}%"])

            ->limit(5)

            ->get();



        foreach ($categories as $category) {

            $results[] = [

                'name' => $category->category_name,

                'detail_url' => url('collections/' . $category->slug),

                // 'type' => 'Category'

            ];

        }

        // SubCategories

        $subcategories = SubCategory::where('status', 1)
        ->whereRaw('LOWER(subcategory_name) LIKE ?', ["%{$term}%"])
        ->limit(5)
        ->get();

        foreach ($subcategories as $subcategory) {
            $results[] = [
                'name' => $subcategory->subcategory_name,
                'detail_url' => url('collections/' . $subcategory->slug),
                'type' => 'SubCategory'
            ];
        }

        // Products

        $products = Products::where('status', 1)

            ->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"])

            ->limit(5)

            ->get();



        foreach ($products as $product) {

            $results[] = [

                'name' => $product->name,

                'detail_url' => url('products/' . $product->slug), 

                // 'type' => 'Product'

            ];

        }



        return response()->json($results);

    }



    public function about()

    {

        return view('front.about-us');

    }



    public function collections()

    {

        $getCategory = Category::where('category_type', 'category')->where('status', 1)->get();



        $getCollection = Category::where('category_type', 'collection')->where('status', 1)->get();



        foreach ($getCategory as $cat) {

            $cat->products_count = Products::whereRaw("FIND_IN_SET(?, category_id)", [$cat->id])->count();

        }



        foreach ($getCollection as $coll) {

            $coll->products_count = Products::whereRaw("FIND_IN_SET(?, category_id)", [$coll->id])->count();

        }



        return view('front.collections')->with(['getCategory' => $getCategory,'getCollection' => $getCollection,]);

    }



    public function blog()

    {

        $blogCart=Blog::where('status',1)->orderBy('blog_date','DESC')->paginate(9);

        return view('front.blog')->with('blogCart',$blogCart);

    }



    public function blogDetail($slug)

    {

        $blog = Blog::where('slug', $slug)->get();

        if (!$blog) {

            abort(404, 'Blog not found');

        }

        $currentBlogId = $blog[0]->id;

        $relatedBlog = Blog::where('status', 1)->where('id', '!=', $currentBlogId)->orderBy('blog_date', 'DESC')->get();



        $firstBlog = $blog[0];



        $metaTitle = $firstBlog->title ?? getCompanyData('company_name');

        $metaDescription = Str::limit(strip_tags($firstBlog->description) , 250, '...' );   

        $metaKeywords = $firstBlog->meta_keywords ?? getCompanyData('company_name');

        $metaImage = $firstBlog->image ? asset('public/assets/uploads/blog/' . $firstBlog->image) : '';

        return view('front.blog-detail')->with(['getBlog' => $blog,'relatedBlog' => $relatedBlog,

        'metaTitle'=> $metaTitle, 'metaDescription' => $metaDescription, 'metaKeywords' => $metaKeywords, 'metaImage' => $metaImage, 

        'pageBlade' => 'pageDetailPage', ]);

    }



    public function gifting()

    {

        $getGifting=Category::withCount('products')->where('status',1)->where('gifting_status',2)->get();

        return view('front.gifting')->with(['getGifting' => $getGifting,]);

    }



    public function ourCollections()

    {

        $getOurCollection=Category::withCount('products')->where('category_type','collection')->where('status',1)->get();

        return view('front.our-collections')->with(['getOurCollection' => $getOurCollection,]);

    }



   public function collectionsDetails($slug) 

    {   

        $category = Category::where('slug', $slug)->first();
        $subcategory = SubCategory::where('slug', $slug)->first();

         $categories = Category::with(['subcategories' => function($q){
                $q->where('status', 1);
        }])->where('status', 1)->get();

        if ($category) {
                $getProduct = Products::with(['productPrice'])->whereRaw('FIND_IN_SET(?, category_id)', [$category->id])
                    ->where('status', 1)->distinct()->paginate(3);
                $productCount = Products::with(['productPrice'])->whereRaw('FIND_IN_SET(?, category_id)', [$category->id])
                    ->where('status', 1)->distinct()->count();

            } elseif ($subcategory) {
                $getProduct = Products::with(['productPrice'])
                    ->whereRaw('FIND_IN_SET(?, sub_category_id)', [$subcategory->id])->where('status', 1)
                    ->distinct()->paginate(9);
                $productCount = Products::with(['productPrice'])
                    ->whereRaw('FIND_IN_SET(?, sub_category_id)', [$subcategory->id])->where('status', 1)
                    ->distinct()->count();

            } else {
                abort(404); 
            }


        $getProduct->each(function ($product) {

            $product->max_offer_price = $product->productPrice->max('offer_price');

            $product->max_price = $product->productPrice->max('price');

        });



        $maxPrice = ProductPrice::whereIn('product_id', $getProduct->pluck('id'))->max('offer_price');

        $minPrice = ProductPrice::whereIn('product_id', $getProduct->pluck('id'))->min('offer_price');

            if($minPrice>1100)

            {

            $minPrice=$minPrice - 1000;

            }

            else

            {

            $minPrice=$minPrice;

            }

        $productIds = $getProduct->pluck('id');

        $inStockCount = ProductPrice::whereIn('product_id', $productIds)->where('stock_status', 1)->count();

        $outOfStockCount = ProductPrice::whereIn('product_id', $productIds)->where('stock_status', 2)->count();



        return view('front.collections_details')->with([

            'category' => $category,

            'categories' => $categories,

            'subcategory' => $subcategory,

            'getProduct' => $getProduct,
            
            'productCount' => $productCount,

            'maxPrice' => $maxPrice,

            'minPrice' => $minPrice,

            'inStockCount' => $inStockCount,

            'outOfStockCount' => $outOfStockCount,
           

        ]);

    }



    public function productDetails($slug)

    {

        $product = Products::where('slug', $slug)->first();

        $categoryName = '';

        $categorySlug = '';



        if ($product && $product->category_id) {

            $category = Category::find($product->category_id);

            if ($category) {

                $categoryName = $category->category_name;

                $categorySlug = $category->slug;

            }

        }



        if (!$product) {

            abort(404, 'Product not found');

        }

        $proId = $product->id;

        $categoryId = $product->category_id;

        $getSizes = ProductPrice::where('product_id', $proId)->where('status', 1)->get();

        $getGallery = ProductGallery::where('product_id', $proId)->get();

        $relatedProducts = Products::where('status', 1)->where('id', '!=', $proId)

            ->where('status', 1)->get();



        $prices = ProductPrice::where('product_id', $proId)->get();

        $categoryIds = explode(',', $product->category_id); 

        $categories = Category::whereIn('id', $categoryIds)->pluck('category_name')->toArray();



        $metaTitle = $product->product_name;

        $metaDescription = Str::limit(strip_tags($product->description) ,250 , '...');   

        $metaKeywords = $product->meta_keywords ;

        $metaImage = $product->image ? asset('public/assets/uploads/product/' . $product->image) : '';

        return view('front.products')->with(['product' => $product,'prices' => $prices,'getSizes' => $getSizes,

            'getGallery' => $getGallery,'relatedProducts' => $relatedProducts,'categoryNames' => $categories,

            'categoryName' => $categoryName,'categorySlug' => $categorySlug,'slug' => $slug, 'metaTitle' => $metaTitle,

        'metaDescription' => $metaDescription,

        'metaKeywords' => $metaKeywords,

        'metaImage' => $metaImage,

        'pageBlade' => 'pageDetailPage',

        ]);

    }



    public function filterProducts(Request $request)

    {

        $min = $request->min_price ?? 0;

        $max = $request->max_price ?? 999999;

        $categoryId = $request->category_id;



        $getProduct = Products::with('productPrice') 

        ->whereRaw('FIND_IN_SET(?, category_id)', [$categoryId])

        ->where('status', 1)

        ->whereHas('productPrice', function ($q) use ($min, $max) {

            $q->whereBetween('offer_price', [$min, $max]);

        })

        ->paginate(3)

        ->appends($request->all());



        $getProduct->each(function ($product) {

            $product->max_offer_price = $product->productPrice->max('offer_price');

            $product->max_price  = $product->productPrice->max('price');

        });



        $maxPrice = ProductPrice::whereIn('product_id', $getProduct->pluck('id'))->max('offer_price');

        $minPrice = ProductPrice::whereIn('product_id', $getProduct->pluck('id'))->min('offer_price');

        if($minPrice>1100)

            {

            $minPrice=$minPrice - 1000;

            }

            else

            {

            $minPrice=$minPrice;

            }

        

        return response()->json([

            'html'     => view('front.product_ajax_list', compact('getProduct'))->render(),

            'maxPrice' => $maxPrice,

            'minPrice' => $minPrice,

            'productCount' => $getProduct->count(),

            

        ]);

    }



    public function termsandCondition()

    {

        $getCondition=TermsandCondition::where('status',1)->get();

        return view('front.terms-and-condition')->with('getCondition', $getCondition);

    }

    public function privacyPolicy()

    {

        $getPolicy=PrivacyPolicy::where('status',1)->get();

        return view('front.privacy-policy')->with('getPolicy', $getPolicy);

    }

    public function returnandRefund()

    {

        $getRefund=ReturnandRefund::where('status',1)->get();

        return view('front.return-and-refund')->with('getRefund', $getRefund);

    }

    public function shippingPolicy()

    {

        $getShipping=ShippingPolicy::where('status',1)->get();

        return view('front.shipping-policy')->with('getShipping', $getShipping);

    }



    public function contact()

    {

        return view('front.contact');

    }



    public function contactRequest(Request $request)

    {

        if($request->isMethod('post'))

        {

            $postData=$request->all();



            $rules = [

                'name' => 'required',

                'email' => 'required',

                'contact' => 'required',

                'message' => 'required',

            ];

            $customMessages = [

                'name.required' => 'Name is Required',

                'email.required' => 'Email is Required',

                'contact.required' => 'Contact is Required',

                'message.required' => 'Message is Required'

            ];



            $validator = Validator::make($postData, $rules, $customMessages);

            if($validator->fails()){

                return redirect()->back()->withErrors($validator)->withInput();

            }



            $email=$postData['email'];

            $contact=$postData['contact'];

            $name=$postData['name'];

            $message=$postData['message'];



            $insert=array('name' => $name, 'email' => $email, 'contact' => $contact, 'message' => $message);

            $lastId=ContactRequests::insertGetId($insert);

            if(!is_null($lastId))

            {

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

                                                    <h4>Hi '.$name.',</h4>

                                                    <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">Thank You for contacting us.Your request has been saved and our team will get back to you soon.</p>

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

                        $subject="Contact Request Submitted Successfully on ".$fromName;

                        $headers = "MIME-Version: 1.0" . "\r\n";

                        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

                        // More headers

                        $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";

                        mail($email,$subject,$html,$headers, '-f '.$from);

                          



                        $htmlAdmin='<div>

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

                                                        <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">You have received a new contact request.See the details below : </p>

                                                        </td>

                                                    </tr>



                                                    <tr>

                                                        <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;">

                                                            <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><b>Name : </b> '.$name.'</p>

                                                            <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><b>Email : </b> '.$email.'</p>

                                                            <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><b>Contact : </b> '.$contact.'</p>

                                                            <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><b>Message : </b> '.$message.'</p>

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

                                    $toAdminEmail=config('constants.to_admin_mail');

                                    $fromName=config('constants.from_mail_name');

                                    $subjectAdmin="New Contact Request Received on ".$fromName;

                                    

                                    $headers = "MIME-Version: 1.0" . "\r\n";

                                    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

                                    // More headers

                                    $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";

                                    mail($toAdminEmail,$subjectAdmin,$htmlAdmin,$headers, '-f '.$from);



                                    

                        return redirect('/contact')->with("success_message","Request Submitted Successfully.");

                    }

                    else{

                return redirect('/contact')->with("front_error_message","Something went wrong.Please try again.");

            }

        }

    }



    public function enquiry(Request $request)

    {

        if($request->isMethod('post'))

        {

            $postData=$request->all();

            $rules = [
                'name' => 'required',
                'contact' => 'required',
                'email' => 'required|email|unique:enquiries,email',

            ];

            $customMessages = [

                'name.required' => 'Name is Required',
                'contact.required' => 'Contact is required',
                'email.required' => 'Email is Required',
                'email.email' => 'Please enter a valid Email Address',
                'email.unique' => 'This Email ID is already subscribed',

            ];

            $validator = Validator::make($postData, $rules, $customMessages);

            if($validator->fails()){

                return redirect()->back()->withErrors($validator)->withInput();

            }

            $name=$postData['name'];
            $contact=$postData['contact'];
            $email=$postData['email'];
            $message=$postData['message'];

            $insert=array('name' => $name,'contact'=>$contact,'email' => $email,'message'=>$message);

            $lastId=Enquiry::insertGetId($insert);

            if(!is_null($lastId))

            {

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

                                                    <h4>Hi,</h4>

                                                    <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">Thank You for subscribing us.Your request has been saved and our team will get back to you with every new update.</p>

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

                        $subject="Subscription Request Submitted Successfully on ".$fromName;

                        $headers = "MIME-Version: 1.0" . "\r\n";

                        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

                        // More headers

                        $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";

                        mail($toEmail,$subject,$html,$headers, '-f '.$from);





                        $htmlAdmin='<div>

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

                                                        <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">You have received a new subscription request.See the details below : </p>

                                                        </td>

                                                    </tr>



                                                    <tr>

                                                        <td style="padding-left: 5px;padding-top: 9px;padding-bottom: 9px;">

                                                            <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><b>Name : </b> '.$name.'</p>
                                                            <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><b>Contact : </b> '.$contact.'</p>
                                                            <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><b>Email : </b> '.$email.'</p>
                                                            <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><b>Message : </b> '.$message.'</p>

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

                                    $toAdminEmail=config('constants.to_admin_mail');

                                    $fromName=config('constants.from_mail_name');

                                    $subjectAdmin="New Subscription Request Received on ".$fromName;

                                    

                                    $headers = "MIME-Version: 1.0" . "\r\n";

                                    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

                                    // More headers

                                    $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";

                                    mail($toAdminEmail,$subjectAdmin,$htmlAdmin,$headers, '-f '.$from);

                                    

                        return redirect()->back()->with("success_message","Thank you for subscribing!");

                    }

                    else{

                return redirect()->back()->with("front_error_message","Something went wrong.Please try again.");

            }

        }

    }

    

}

