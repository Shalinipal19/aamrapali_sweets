<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\UserAddressesController;
use App\Http\Controllers\User\UserOrderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Middleware\Admin;
use App\Http\Middleware\User;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CollectionsController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\ProductPriceController;
use App\Http\Controllers\Admin\ProductGalleryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\TermsandConditionController;
use App\Http\Controllers\Admin\PrivacyPolicyController;
use App\Http\Controllers\Admin\ReturnandRefundController;
use App\Http\Controllers\Admin\ShippingPolicyController;
use App\Http\Controllers\Admin\CommonAjaxController;

Route::get('/', function () {
    return view('welcome');
});

/* -----****** Front Route Start ******-----*/
Route::get('/', [HomeController::class, 'index']);
Route::get('/about-us', [HomeController::class, 'about']);
Route::get('/collections', [HomeController::class, 'collections']);
Route::get('/blog', [HomeController::class, 'blog']);
Route::get('/blog/{slug}', [HomeController::class, 'blogDetail']);
Route::match(['get','post'],"/search-result", [HomeController::class,'searchResult']);
Route::get('/search-suggestions', [HomeController::class, 'searchSuggestions']);
Route::get('/gifting', [HomeController::class, 'gifting']);
Route::get('/our-collections', [HomeController::class, 'ourCollections']);
Route::get('/collections/{slug}', [HomeController::class, 'collectionsDetails']);
Route::get('/filter-products', [HomeController::class, 'filterProducts']);
Route::get('/products/{slug}', [HomeController::class, 'productDetails']);
Route::get('/contact', [HomeController::class, 'contact']);
Route::post('/contact-request', [HomeController::class, 'contactRequest']);
Route::post('/add-to-cart', [CartController::class, 'addToCart']);
Route::post('/cart-detail', [CartController::class, 'cartDetail']);
Route::get('/view-cart', [CartController::class, 'viewCart']);
Route::post("/remove-cart", [CartController::class, 'removeCart']);
Route::post("/check-size-in-cart", [CartController::class,'checkSizeInCart']);
Route::get('/checkout', [CheckoutController::class,'checkout']);
Route::post("/save-address", [CheckoutController::class,'saveAddress']);
Route::match(['get','post'],'payment-success', [CheckoutController::class, 'handlePayment']);
Route::get("/thank-you", [CheckoutController::class,'thankYou']);
Route::post('/letter-enquiry',[HomeController::class,'enquiry']);
Route::get('/terms-and-condition', [HomeController::class,'termsandCondition']);
Route::get('/privacy-policy', [HomeController::class,'privacyPolicy']);
Route::get('/return-and-refund', [HomeController::class,'returnandRefund']);
Route::get('/shipping-policy', [HomeController::class,'shippingPolicy']);

/* -----****** User Route Start ******-----*/

Route::match(['post' , 'get'],'register',[UserController::class,'register']);
Route::get("/verify-account/{token}", [UserController::class,'verifyAccount']);
Route::match(['get','post'],"/forgot-password", [UserController::class,'forgotPassword']);
Route::match(['get','post'],"/reset-password/{token}", [UserController::class,'resetPassword']);

Route::prefix('/user')->group(function() {
    Route::match(['post' , 'get'],'login',[UserController::class,'login']);
        Route::middleware('user')->group(function () {
            Route::get('my-order',[UserOrderController::class,'myOrder']);
            Route::get('order_detail/{orderId}',[UserOrderController::class,'orderDetail']);
            Route::get('profile',[UserController::class,'profile']);
            Route::Post('edit-profile', [UserController::class,'editProfile']);
            Route::match(['get','post'],'change-password',[UserController::class,'changePassword']); 
            Route::get('address-book',[UserAddressesController::class,'addressBook']);
            Route::post('save-address',[UserAddressesController::class,'saveAddress']);
            Route::post('edit-address',[UserAddressesController::class,'editAddress']);
            Route::post('delete-address',[UserAddressesController::class,'deleteAddress']);
            
            Route::get('logout',[UserController::class, 'logout']);

        });

});

/* -----****** Admin Route Start ******-----*/
Route::prefix('/admin')->group(function() {
    Route::match(['post' , 'get'],'login',[AdminController::class,'login']);
        Route::middleware('admin')->group(function () {

            Route::get('/', [AdminController::class, 'dashboard']);
            Route::get('dashboard', [AdminController::class, 'dashboard']);
            Route::match(['post','get'],'update_password',[AdminController::class,'updatePassword']);
            Route::get('company_profile', [AdminController::class, 'updateProfile']);
            Route::match(['post','get'],'edit_company_profile',[AdminController::class,'editCompanyProfile']);

            Route::get('slider', [SliderController::class, 'index']);
            Route::match(['post','get'],'add-slider',[SliderController::class, 'addData']);
            Route::match(['post','get'],'edit-slider/{id}',[SliderController::class, 'editData']);

            Route::get('category',[CategoryController::class, 'index']);
            Route::match(['post','get'],'add-category',[CategoryController::class, 'addData']);
            Route::match(['post','get'],'edit-category/{id}',[CategoryController::class, 'editData']);

            Route::get('collections',[CollectionsController::class, 'index']);
            Route::match(['post','get'],'add-collections',[CollectionsController::class, 'addData']);
            Route::match(['post','get'],'edit-collections/{id}',[collectionsController::class, 'editData']);

            Route::get('subcategory',[SubCategoryController::class, 'index']);
            Route::match(['post','get'],'add-subcategory',[SubCategoryController::class, 'addData']);
            Route::match(['post','get'],'edit-subcategory/{id}',[SubCategoryController::class, 'editData']);

            Route::get('products', [ProductsController::class, 'index']);
            Route::match(['post','get'],'add-product',[ProductsController::class, 'addData']);
            Route::match(['post','get'],'edit-product/{id}',[ProductsController::class, 'editData']);
            Route::get('/product/get-subcategory', [ProductsController::class, 'getSubCategories']);

            Route::get('product-price/{id}', [ProductPriceController::class, 'index']);
            Route::match(['post','get'],'add-product-price/{id}',[ProductPriceController::class, 'addData']);
            Route::match(['post','get'],'edit-product-price/{id}',[ProductPriceController::class, 'editData']);

            Route::get('product-gallery/{id}', [ProductGalleryController::class, 'index']);
            Route::match(['post','get'],'add-product-gallery/{id}',[ProductGalleryController::class, 'addData']);

            Route::get('blog',[BlogController::class, 'index']);
            Route::match(['post','get'],'add-blog',[BlogController::class, 'addData']);
            Route::match(['post','get'],'edit-blog/{id}',[BlogController::class, 'editData']);

            Route::get('testimonial',[TestimonialController::class, 'index']);
            Route::match(['get', 'post'], 'add-testimonial', [TestimonialController::class, 'addData']);
            Route::match(['get','post'],'edit-testimonial/{id}',[TestimonialController::class, 'editData']);

            Route::get('confirmed-orders',[OrdersController::class, 'index']);
            Route::get('order-detail/{id}',[OrdersController::class, 'orderDetail']); 
            Route::post('/update-order-status',[OrdersController::class, 'updateOrderStatus']);

            Route::get('enquiry',[EnquiryController::class, 'index']);
            Route::get('contact-enquiry',[ContactEnquiryController::class, 'index']);

            Route::get('terms-and-condition',[TermsandConditionController::class, 'index']);
            Route::match(['get','post'], 'add-termsandcondition',[TermsandConditionController::class,'addData']);
            Route::match(['get','post'], 'edit-termsandcondition/{id}',[TermsandConditionController::class,'editData']);

            Route::get('privacy-policy',[PrivacyPolicyController::class, 'index']);
            Route::match(['get','post'], 'add-privacy-policy', [PrivacyPolicyController::class,'addData']);
            Route::match(['get','post'], 'edit-privacy-policy/{id}', [PrivacyPolicyController::class,'editData']);

            Route::get('return-and-refund',[ReturnandRefundController::class, 'index']);
            Route::match(['get','post'], 'add-return-and-refund', [ReturnandRefundController::class,'addData']);
            Route::match(['get','post'], 'edit-return-and-refund/{id}', [ReturnandRefundController::class,'editData']);

            Route::get('shipping-policy',[ShippingPolicyController::class, 'index']);
            Route::match(['get','post'], 'add-shipping-policy', [ShippingPolicyController::class,'addData']);
            Route::match(['get','post'], 'edit-shipping-policy/{id}', [ShippingPolicyController::class,'editData']);

            // Ajax Routes Starts//
            Route::post('change-status', [CommonAjaxController::class, 'toggleStatus']);
            Route::post('product-price/change-status', [CommonAjaxController::class, 'toggleStatus']);
            Route::post('/delete-data',[CommonAjaxController::class, 'deleteData']);
            Route::post('product-price/delete-data',[CommonAjaxController::class, 'deleteData']);
            Route::post('product-gallery/delete-data',[CommonAjaxController::class, 'deleteData']);
            Route::get('logout', [AdminController::class, 'logout']);
        });
});




