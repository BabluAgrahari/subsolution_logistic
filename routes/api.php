<?php

use App\Http\Controllers\Api\B2BOrderController;
use App\Http\Controllers\Api\KYC\CashFreeController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\TrackB2BShipmentController;
use App\Http\Controllers\Api\B2COrderController;
use App\Http\Controllers\Api\EcollectionController;
use App\Http\Controllers\Api\SubExpressController;
use App\Http\Controllers\Retailer\CodToPrepaidController;
use App\Http\Controllers\WebhookController;
use App\Libraries\Message\Whatsapp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OfflinePayoutController as offlinePayout;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Retailer\OrderController;
use App\Libraries\Couriers\Delhivery;
use App\Http\Controllers\Admin\TopupRequestController as AdminTopupRequest;
use App\Http\Controllers\Api\CarrierListController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Retailer\ProfileController as RetailerProfile;
use App\Http\Controllers\Retailer\PaymentController;
use App\Libraries\Channel\Shopify;
use Illuminate\Support\Facades\Log;


Route::post('attendance-punch', function (Request $request) {
    Log::info("Attendance Punch Data", [$request->all()]);

    return response(['status' => true, 'data' => $request->all()]);
});

Route::get('payment-link-generate/{ref_no}', [Whatsapp::class, 'generatePaymentLink']);
Route::post('whatsapp-msg-webhook',          [Whatsapp::class, 'webhook']);

Route::post('cod-to-prepaid-response/{payment}',       [CodToPrepaidController::class, 'codToPrepaidResponse']);
Route::post('cod-to-prepaid-webhook/{payment}',        [CodToPrepaidController::class, 'callback']);

Route::post('shopify-order-create/{outlet_id}', [Shopify::class, 'order']);

Route::post('order-webhook/{any}', [OrderController::class, 'webhook']);

Route::post('/login', [LoginController::class, 'store']);
Route::post('/web-login', [LoginController::class, 'webLoginFunction']);

Route::group(['middleware' => ['jwt.verify']], function () {

    Route::resource('b2c-order', B2COrderController::class);
    Route::resource('b2b-order', B2BOrderController::class);
    Route::get('b2b-tracking/{id}', [TrackB2BShipmentController::class, 'index']);
    Route::post('payout',      [offlinePayout::class, 'payout']);
    Route::post('bulk-payout', [offlinePayout::class, 'bulkPayout']);
    Route::post('eCollection', [EcollectionController::class, 'eCollection']);

    Route::get('warehouse/list',         [WarehouseController::class, 'index']);
    Route::post('warehouse/create',       [WarehouseController::class, 'store']);
    Route::post('warehouser/update/{id}', [WarehouseController::class, 'update']);

    Route::get('shipment/list',                 [ShipmentController::class, 'index']);
    Route::post('shipment/create',              [ShipmentController::class, 'store']);
    Route::post('delhivery-awb-fetch',          [ShipmentController::class, 'trackByJobId']);
    Route::get('track-shipment/{shipment_id}',  [ShipmentController::class, 'trackShipment']);
    Route::get('track-history/{shipment_id}',   [ShipmentController::class, 'trackHistory']);
    Route::get('cancel-shipment/{shipment_id}', [ShipmentController::class, 'cancel']);
    Route::get('shipment-label/{shipment_id}',  [ShipmentController::class, 'shipmentLabel']);
    Route::post('create-pickup-request',         [ShipmentController::class, 'pickupRequest']);

    // Route::post('warehouser/update/{id}', [WarehouseController::class, 'update']);

    Route::get('carrier-list', [CarrierListController::class, 'index']);


    // Route::resource('warehouser', WarehouseController::class);
});

Route::post('shipment-calculator', [ShipmentController::class, 'shipmentCalculator']);
Route::post('user-create', [RegisterController::class, 'store']);
Route::post('register', [RegisterController::class, 'store']);
Route::post('validate-first-step',[RegisterController::class,'validateFirstStep']);
// Route::post('user-update/{id}', [RegisterController::class, 'update']);

Route::resource('self-shipment', SubExpressController::class);
Route::post('webhook-one-delivery', [Delhivery::class, 'getWebhook']);

Route::post('b2c-webhook/{api}', [WebhookController::class, 'b2cWebhook'])->where('api', 'delhivery');
Route::post('b2b-webhook/{api}', [WebhookController::class, 'b2bWebhook'])->where('api', 'delhivery');

Route::post('webhook/smartr',    [WebhookController::class, 'samrtrWebhook']);
Route::post('webhook/intargos',  [WebhookController::class, 'intargosWebhook']);


Route::any('phonepe-callback', [RetailerProfile::class, 'phonePeCallback'])->name('phonepe-callback');
Route::any('phonepe-redirect', [RetailerProfile::class, 'phonePeRedirect'])->name('phonepe-redirect');

Route::any('paywebsiteduniya-redirect', [PaymentController::class, 'redirect']);
Route::any('paywebsiteduniya-callback', [PaymentController::class, 'callback']);

//Route::post('self-shipment-detail', [SelfShipmentController::class, 'detail']);


//KYC Process Validation Api
Route::post('send-aadhar-otp', [CashFreeController::class, 'aadharOtpSend']);
Route::post('verify-aadhar-otp', [CashFreeController::class, 'verifyAadharOtp']);
Route::post('verify-pan', [CashFreeController::class, 'panVerify']);
Route::post('verify-gstin', [CashFreeController::class, 'GSTINVerify']);
