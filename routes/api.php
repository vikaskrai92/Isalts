<?php

use App\Http\Controllers\addons\BlogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\OtherPagesController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\RattingController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\PromocodeController;
use App\Http\Controllers\addons\MercadoPagoController;
use App\Http\Controllers\addons\ToyyibPayController;
use App\Http\Controllers\addons\PaytabController;
use App\Http\Controllers\addons\PhonepeController;
use App\Http\Controllers\addons\MollieController;
use App\Http\Controllers\addons\KhaltiController;
use App\Http\Controllers\addons\PaypalController;
use App\Http\Controllers\addons\GoogleLoginController;
use App\Http\Controllers\addons\FacebookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::group(['namespace'=>'Api'],function (){
    
        Route::post('login',[UserController::class,'login']);
        Route::post('register',[UserController::class,'register']);
        Route::post('otpverify',[UserController::class,'otpverify']);
        Route::post('editprofile',[UserController::class,'editprofile']);
        Route::post('changepassword',[UserController::class,'changepassword']);
        Route::post('forgotPassword',[UserController::class,'forgotPassword']);
        Route::post('resendotp',[UserController::class,'resendotp']);
        Route::post('contact',[UserController::class,'contact']);
        Route::post('isnotification',[UserController::class,'isnotification']);
        Route::post('deleteaccount',[UserController::class,'deleteaccount']);
        // order
        Route::post('paymentmethodlist',[CheckoutController::class,'paymentmethodlist']);
        Route::post('summary',[CheckoutController::class,'summary']);
        Route::post('order',[CheckoutController::class,'order']);
        Route::post('orderhistory',[CheckoutController::class,'orderhistory']);
        Route::post('getorderdetails',[CheckoutController::class,'getorderdetails']);
        Route::post('ordercancel',[CheckoutController::class,'ordercancel']);
        Route::post('checkdeliveryzone',[CheckoutController::class,'checkdeliveryzone']);
        
        //Vendor
        Route::get('getdrivers',[AdminController::class,'getdrivers']);
        Route::post('vendorlogin',[AdminController::class,'login']);
        Route::post('vendorhome',[AdminController::class,'home']);
        Route::post('vendororderhistory',[AdminController::class,'orderhistory']);
        Route::post('vendoreditprofile',[AdminController::class,'editprofile']);
        Route::post('vendorchangepassword',[AdminController::class,'changepassword']);
        Route::post('vendorforgotpassword',[AdminController::class,'forgotPassword']);
        Route::post('updatestatus',[AdminController::class,'updatestatus']);
        Route::post('assigndriver',[AdminController::class,'assigndriver']);
        Route::post('editcustomerinfo',[AdminController::class,'editcustomerinfo']);
        Route::post('editdeliveryinfo',[AdminController::class,'editdeliveryinfo']);
        Route::post('editvendornote',[AdminController::class,'editvendornote']);


         //Payment-Gateway
         
        Route::post('mercadorequest', [MercadoPagoController::class,'mercadorequest']);
        Route::post('toyyibpayrequest', [ToyyibPayController::class,'toyyibpayrequest']);
        Route::post('paytabrequest', [PaytabController::class,'paytabrequest']);
        Route::post('paytabcheckpaymentstatusapi', [PayTabController::class,'checkpaymentstatusapi']);
        Route::post('phoneperequest', [PhonepeController::class,'phoneperequest']);
        Route::post('phonepecallback', [PhonepeController::class,'phonepecallbackapi']);
        Route::post('mollierequest', [MollieController::class,'mollierequest']);
        Route::post('molliecheckpaymentstatusapi', [MollieController::class,'checkpaymentstatusapi']);
        Route::post('khaltirequest', [KhaltiController::class,'khaltirequestapi']);
        Route::post('gettransactionid', [KhaltiController::class,'gettransactionid']);
         
         Route::get('paymentsuccess', [CheckoutController::class,'paymentsuccess']);
         Route::get('paymentfail', [CheckoutController::class,'paymentfail']);

        Route::post('paypalrequest', [PaypalController::class,'paypalrequest']);
    
    // promocode
    Route::get('promocodelist',[PromocodeController::class,'promocodelist']);
    Route::post('checkpromocode',[PromocodeController::class,'checkpromocode']);     
    // otherpages
    Route::get('blogs',[BlogController::class,'apiblogs']);
    Route::post('blogdetails',[BlogController::class,'blogdetails']);
    Route::get('ourteam',[OtherPagesController::class,'ourteam']);
    Route::get('tutorial',[OtherPagesController::class,'tutorial']);
    Route::get('faq',[OtherPagesController::class,'faq']);
    Route::get('gallery',[OtherPagesController::class,'gallery']);
    Route::get('cmspages',[OtherPagesController::class,'cmspages']);
    // home
    Route::post('isopenclose',[HomeController::class,'isopenclose']);
    Route::post('home',[HomeController::class,'newhome']);
  
    Route::post('booktable',[HomeController::class,'booktable']);
    // ratting
    Route::post('postreview',[RattingController::class,'postreview']);
    Route::post('rattinglist',[RattingController::class,'rattinglist']);
    // item || favorite
    Route::post('searchitem',[ItemController::class,'searchitem']);
    Route::post('itemdetails',[ItemController::class,'itemdetails']);
    Route::post('categoryitems',[ItemController::class,'category_items']);
    Route::post('managefavorite',[ItemController::class,'managefavorite']);
    Route::post('favoritelist',[ItemController::class,'favoritelist']);
    // wallet
    Route::post('/addwallet',[WalletController::class,'addwallet']);
    Route::post('/wallettransactions',[WalletController::class,'transactions']);
    // cart
    Route::post('addtocart',[CartController::class,'addtocart']);
    Route::post('qtyupdate',[CartController::class,'qtyupdate']);
    Route::post('deletecartitem',[CartController::class,'deletecartitem']);
    // address
    Route::post('getaddress',[AddressController::class,'getaddress']);
    Route::post('addaddress',[AddressController::class,'addaddress']);
    Route::post('updateaddress',[AddressController::class,'updateaddress']);
    Route::post('deleteaddress',[AddressController::class,'deleteaddress']);
    Route::post('addressstatus',[AddressController::class,'address_status']);


    //Driver
    Route::post('driverlogin',[DriverController::class,'login']);
    Route::post('driverongoingorder',[DriverController::class,'ongoingorder']);
    Route::post('driverorder',[DriverController::class,'orderhistory']);
    Route::post('driverorderdetails',[DriverController::class,'getorderdetails']);
    Route::post('delivered',[DriverController::class,'delivered']);
    Route::post('drivergetprofile',[DriverController::class,'getprofile']);
    Route::post('drivereditprofile',[DriverController::class,'editprofile']);
    Route::post('driverchangepassword',[DriverController::class,'changepassword']);
    Route::post('driverforgotPassword',[DriverController::class,'forgotPassword']);

    Route::post('getvariationprice', [ItemController::class,'getvariationprice']);
    Route::post('systemaddon', [HomeController::class,'systemaddon']);
    Route::post('googlelogin', [GoogleLoginController::class,'googlelogin']);
    Route::post('facebooklogin', [FacebookController::class,'facebooklogin']);
});