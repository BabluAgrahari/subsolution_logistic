<?php

use App\Http\Controllers\Admin\DistanceChargesController;
use App\Http\Controllers\Admin\WeightDiscountController;
use App\Http\Controllers\Retailer\CodToPrepaidController;
use App\Http\Controllers\Ticket\TicketController;
use App\Mail\SendMail;

use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ShipmentController as AdminShipments;
use App\Http\Controllers\Api\EcollectionController;
use App\Http\Controllers\Retailer\PickupAddressController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\SubExpressController;
use App\Http\Controllers\Admin\B2BPickupRequestController as b2bpickupRequest;
use App\Http\Controllers\Admin\FranchiseeController;

use App\Http\Controllers\Admin\LoginController as AdminLogin;

use App\Http\Controllers\Admin\OutletController as AdminOutlet;

use App\Http\Controllers\Admin\ApiListController as AdminApiList;

use App\Http\Controllers\Admin\EmployeeController as AdminEmployee;

use App\Http\Controllers\Admin\PassbookController as AdminPassbook;

use App\Http\Controllers\Employee\LoginController as EmployeeLogin;

use App\Http\Controllers\Retailer\TopupController as RetailerTopup;

use App\Http\Controllers\Admin\Action\DebitController as AdminDebit;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

use App\Http\Controllers\Admin\TransfershipmentController;
use App\Http\Controllers\Admin\ZoneController;
use App\Http\Controllers\Admin\ZoneAreaController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PackageChargesController;
use App\Http\Controllers\Admin\WithdrawalController  as AdminWithdrawal;
use App\Http\Controllers\Admin\EarnHistoryController as AdminEarnHistory;
use App\Http\Controllers\Admin\PaymentGatwayIntegrationController;


//for retailer panel

use App\Http\Controllers\Admin\PaymentMode\UpiController as AdminUpi;
use App\Http\Controllers\Retailer\ShipmentController;
use App\Http\Controllers\Retailer\WebhookApiController as WebhookApi;
use App\Http\Controllers\Retailer\B2BPickupRequestController;
use App\Http\Controllers\Retailer\TransfershipmentController as Transfershipment;
use App\Http\Controllers\Admin\Action\CreditController as AdminCredit;
use App\Http\Controllers\Admin\ShipmentBillGenController as AdminShipmentBillGen;
use App\Http\Controllers\Retailer\ShipmentBillController as RetailerShipmentBill;
use App\Http\Controllers\Distributor\MakeTopupController as MakeTopup;

use App\Http\Controllers\Employee\ProfileController as EmployeeProfile;

use App\Http\Controllers\Retailer\ProfileController as RetailerProfile;

use App\Http\Controllers\Admin\EcollectionController as AdminECollection;
use App\Http\Controllers\Admin\ShipmentController as RetailerShipments;
//for employee panel

use App\Http\Controllers\Distributor\WebhookApiController as DWebhookApi;

use App\Http\Controllers\Retailer\PassbookController as RetailerPassbook;

use App\Http\Controllers\Admin\PaymentMode\QrCodeController as AdminQrCode;

use App\Http\Controllers\Admin\TopupRequestController as AdminTopupRequest;

use App\Http\Controllers\Distributor\OutletController as DistributorOutlet;

//for Staff
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\OutletController;
use App\Http\Controllers\Staff\PassbookController;
use App\Http\Controllers\Staff\B2bshipmentController as b2bOrder;
use App\Http\Controllers\Staff\B2bbillhistoryController;
use App\Http\Controllers\Staff\PickuprequestController;



//for Distributor panel

use App\Http\Controllers\Employee\DashboardController as EmployeeDashboard;

use App\Http\Controllers\Retailer\DashboardController as RetailerDashboard;

use App\Http\Controllers\Admin\TransactionCommentController as AdminComment;

use App\Http\Controllers\Distributor\ProfileController as DistributorProfile;

use App\Http\Controllers\Admin\PaymentChannelController as AdminPaymentChannel;

use App\Http\Controllers\Distributor\PassbookController as DistributorPassbook;

use App\Http\Controllers\Employee\TransactionController as EmployeeTransaction;

use App\Http\Controllers\Retailer\EcollectionController as RetailerECollection;
use App\Http\Controllers\Distributor\DashboardController as DistributorDashboard;



use App\Http\Controllers\Employee\TopupRequestController as EmployeeTopupRequest;

use App\Http\Controllers\Distributor\MakeTransactionController as MakeTransaction;

use App\Http\Controllers\Admin\PaymentMode\BankAccountController as AdminBankAccount;
use App\Http\Controllers\Distributor\TransactionController as DistributorTransaction;

use App\Http\Controllers\Distributor\TopupRequestController as DistributorTopupRequest;
use App\Http\Controllers\Retailer\RemittanceController;
use App\Http\Controllers\Admin\RemittanceController as AdminRemittanceController;
use App\Http\Controllers\Admin\LocationController;

use App\Http\Controllers\TransportController;
use App\Http\Controllers\Admin\CourierZoneController;
use App\Http\Controllers\Retailer\DisputeShipmentController;
use App\Http\Controllers\Retailer\ReferEarnLoginController;
use App\Models\Franchisee;

Route::get('payment-link-success',[CodToPrepaidController::class,'successPage']);
Route::get('payment-link-failed',[CodToPrepaidController::class,'failedPage']);


Route::get("email",       [Controller::class, "show"]);
Route::get("get-blance0", [Controller::class, "getBlance0"]);
Route::get("get-blance1", [Controller::class, "getBlance1"]);
Route::get("get-blance2", [Controller::class, "getBlance2"]);
Route::get('500',         [AdminDashboard::class, 'serverError']);
// Route::get('404', [AdminDashboard::class, 'notFound']);

Route::get('verify-web-login/{token}', [AdminLogin::class, 'webLogin']);
Route::get('otp-sent',       [AdminLogin::class, 'otpSent']);
Route::post('verify-mobile', [AdminLogin::class, 'verifyMobile']);
Route::get('shipment-label', [ShipmentController::class, 'label']);

Route::group(['middleware' => 'adminRedirect'], function () {

  Route::get('/',                     [AdminLogin::class, 'index']);
  Route::resource('/login',      AdminLogin::class);
  Route::get('/send-link',            [AdminLogin::class, 'sendLinkview']);
  Route::get('/resend-otp',           [AdminLogin::class, 'resendOtp']);
  Route::get('/remove-otp',           [AdminLogin::class, 'removeOtp']);
  Route::post('/send-link',           [AdminLogin::class, 'sendLink']);
  Route::get('/forgot-password/{id}', [AdminLogin::class, 'forgotPassword']);
  Route::post('/forgot-password',     [AdminLogin::class, 'forgotPasswordSave']);
});

Route::group(['middleware' => 'global'], function () {

  Route::get('ticket-list',         [TicketController::class, 'index']);
  Route::get('ticket-create',       [TicketController::class, 'create']);
  Route::post('ticket-save',        [TicketController::class, 'store']);
  Route::get('ticket-view/{id}',    [TicketController::class, 'view']);
  Route::post('ticket-reply',       [TicketController::class, 'replyMessage']);
  Route::get('ticket-sub-issue',    [TicketController::class, 'ticketSubIssue']);
  Route::get('ticket-close/{id}',   [TicketController::class, 'ticketClose']);
  Route::get('ticket/validate-awb', [TicketController::class, 'validateAwb']);

  Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);
});

Route::group(['prefix' => 'retailer', 'middleware' => ['global']], function () {
  Route::resource('shipment',     ShipmentController::class);
  Route::get('courier-list/{id}',      [ShipmentController::class, 'courierList']);
  Route::post('ship-order',            [ShipmentController::class, 'shipOrder']);
  Route::get('shipment-track/{id}',    [ShipmentController::class, 'trackShipment']);
  Route::get('shipment-label',         [ShipmentController::class, 'label']);
  Route::post('shipment-label',        [ShipmentController::class, 'label']);
  Route::post('bulk-shipment-label',   [ShipmentController::class,'bulkShipmentLabel']);
  Route::get('challen/{id}',           [ShipmentController::class, 'challen']);
  Route::get('get-charges/{id}',       [ShipmentController::class, 'getCharges']);
  Route::get('shipment-view/{id}',     [ShipmentController::class, 'shipmentView']);
  Route::get('get-product',            [ShipmentController::class, 'getProduct']);
  Route::get('getpickup-address',      [ShipmentController::class, 'getPickupAddress']);
  Route::post('manifest',              [ShipmentController::class, 'manifest']);
  Route::post('ndr-action',            [ShipmentController::class, 'NDRAction']);
  Route::get('getpincode',             [ShipmentController::class, 'getpincode']);
  Route::get('download-pod/{lrn}',     [ShipmentController::class, 'downloadPOD']);
  Route::get('pre-shipment-check',     [ShipmentController::class, 'preShipmentCheck']);
  Route::post('pre-shipment-calculaton',            [ShipmentController::class, 'preShipmentCalculation']);
  Route::get('track-by-job/{job_id}/{shipment_id}', [ShipmentController::class, 'trackByJobId']);
  Route::get('shipment-cancel/{id}',   [ShipmentController::class, 'cancel']);
  Route::get('getLrn',                 [ShipmentController::class, 'getLrn']);
  Route::get('track-history',          [ShipmentController::class, 'trackHistory']);
  Route::get('shipment-export',        [ShipmentController::class, 'export']);

  Route::get('receipt-modal/{id}',     [ShipmentController::class, 'receiptModal']);
  Route::get('generate-receipt/{id}',  [ShipmentController::class, 'generateReceipt']);
  Route::post('save-receipt-address',  [ShipmentController::class, 'saveReceiptAddress']);
  Route::get('get-pincode1',           [ShipmentController::class, 'getPincodeDatadfd']);

  Route::post('weight-charges/{id}',   [AdminShipmentBillGen::class, 'checkWeightCharges']);
  Route::get('weight-update/{id}',     [AdminShipmentBillGen::class, 'weightUpdate']);

  Route::get('courier/{id}',          [ShipmentController::class, 'couriers']);
  Route::post('update-awb',           [ShipmentController::class, 'updateAwb']);
  Route::get('clone-shipment/{id}',   [ShipmentController::class, 'cloneShipment']);
  Route::post('bulk-import',          [ShipmentController::class, 'bulkImport']);

  Route::get('get-pickup-detail/{id}', [ShipmentController::class, 'getPickupDetail']);

  Route::get('pincode-service',   [ShipmentController::class, 'pincodeService']);
  Route::post('get-pincode-service',   [ShipmentController::class, 'getPincodeService']);

  Route::get('get-parcelx/{id}', [ShipmentController::class, 'getParcelx']);

  Route::resource('dispute-shipment',    DisputeShipmentController::class);
  Route::post('import-dispute-shipment', [DisputeShipmentController::class, 'import']);
  Route::get('dismiss-shipment',         [DisputeShipmentController::class, 'dismissShipment']);
});

Route::group(['prefix' => 'retailer', 'middleware' => 'retailer'], function () {

  Route::get('refer-login/{id}', [ReferEarnLoginController::class, 'login']);
  Route::resource('pickup-address',    PickupAddressController::class);
  Route::get('warehouse-apis/{id}',         [PickupAddressController::class, 'warehouseApis']);
  Route::post('warehouse-assign-apis',      [PickupAddressController::class, 'assignApis']);

  Route::resource('pickup-request', B2BPickupRequestController::class);
  Route::get('tra-shipment', [Transfershipment::class, 'index']);

  Route::resource('remittance',         RemittanceController::class);
  Route::get('remittance-shipment/{id}',     action: [RemittanceController::class, 'shipment']);
  Route::post('collect-amount',              [RemittanceController::class, 'collectAmount']);
  Route::get('remittance-list',              [RemittanceController::class, 'remittanceList']);

  Route::resource('shipment-bill', RetailerShipmentBill::class);
  Route::get('bill-shipment/{id}',      [RetailerShipmentBill::class, 'billShipment']);
});

Route::group(['prefix' => 'admin', 'middleware' => ['global']], function () {

  Route::get('shipment-data/{ref_no}', [ShipmentController::class, 'shpmentData']);
  Route::resource('outlets',      AdminOutlet::class);
  // Route::get('outlets/{id}/edit', [AdminOutlet::class, 'edit']);
  Route::get('outlets-ajax',               [AdminOutlet::class, 'ajaxList']);
  Route::post('save-staff-commission',     [AdminOutlet::class, 'staffCommission']);
  Route::post('save-franchisee-commission', [AdminOutlet::class, 'franchiseeCommission']);
  Route::post('outlets-status',            [AdminOutlet::class, 'outletStatus']);
  Route::get('retailer-login/{id}',        [AdminOutlet::class, 'retailerLogin']);

  Route::get('passbook',         [AdminPassbook::class, 'index']);
  Route::get('passbook-export',  [AdminPassbook::class, 'export']);

  Route::resource('pickup-request',      b2bpickupRequest::class);
  Route::get('get_pickuplocation',       [b2bpickupRequest::class, 'get_outlet_pickup_location']);


  Route::get('shipment-bill/{type}',        [AdminShipmentBillGen::class, 'index']);
  Route::post('weight-charges/{id}',        [AdminShipmentBillGen::class, 'checkWeightCharges']);
  Route::get('weight-update/{id}',          [AdminShipmentBillGen::class, 'weightUpdate']);
  Route::post('multi-weight-update',        [AdminShipmentBillGen::class, 'multWeightUpdate']);
  Route::post('shipment-bill-genrate',      [AdminShipmentBillGen::class, 'billGenrate']);
  Route::get('bill-history',                [AdminShipmentBillGen::class, 'F']);
  Route::get('bill-shipment/{id}',          [AdminShipmentBillGen::class, 'billShipment']);
  Route::post('bill-add-shipment/{id}',     [AdminShipmentBillGen::class, 'b2bBillAddShipment']);
  Route::get('remove-bill-shipment/{id}',   [AdminShipmentBillGen::class, 'removeBillShipment']);
  Route::get('send-bill/{id}',              [AdminShipmentBillGen::class, 'sendBill']);
  Route::get('re-generate-bill/{id}',       [AdminShipmentBillGen::class, 'reGenerateBill']);
  Route::get('freight-export/{id}',         [AdminShipmentBillGen::class, 'freightExport']);
  Route::post('shipment-send-mail',         [AdminShipmentBillGen::class, 'sendMail']);
  Route::get('payment-history',             [AdminShipmentBillGen::class, 'paymentHistory']);;
  Route::post('payment-received',           [AdminShipmentBillGen::class,  'ReceivedPayment']);
  Route::get('bill-shipment-export/{type}', [AdminShipmentBillGen::class, 'billShipmentListExport']);
  Route::post('update-bill-data/{id}',      [AdminShipmentBillGen::class, 'updateBillData']);

  Route::get('charge-csv-export/{id}', [AdminShipmentBillGen::class, 'chargesCsvExport']);

  Route::resource('remittance',          AdminRemittanceController::class);
  Route::get('remittance-history',       [AdminRemittanceController::class, 'remittanceList']);
  Route::get('rem-shipment/{id}',        [AdminRemittanceController::class, 'remShipment']);
  Route::post('rem-add-shipment/{id}',   [AdminRemittanceController::class, 'RemAddShipment']);
  Route::get('remove-rem-shipment/{id}', [AdminRemittanceController::class, 'removeRemShipment']);
  Route::get('generate-ship/{id}',       [AdminRemittanceController::class, 'generateRem']);
  Route::post('pay-remittance',          [AdminRemittanceController::class, 'payRemittance']);
  Route::get('rem-payment-date/{id}',    [AdminRemittanceController::class, 'paymentDate']);

  Route::resource('withdrawal',          AdminWithdrawal::class);
  Route::post('approve-payment',         [AdminWithdrawal::class, 'approvePayment']);
  Route::resource('earn-history',        AdminEarnHistory::class);
  Route::get('earn-history-export',      [AdminEarnHistory::class, 'export']);
});


Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {

  Route::resource('weight-discount', WeightDiscountController::class);
  Route::get('courier-wise-state',   [AdminDashboard::class, 'courierWiseState']);

  Route::get('pdf-downlode/{id}',           [AdminOutlet::class, 'pdfDownlode']);
  Route::get('outlet-charges/{id}/{type}',  [AdminOutlet::class, 'outletCharges']);
  Route::get('outlet-charges-list',         [AdminOutlet::class, 'outletChargesList']);
  Route::post('outlet-add-charges',         [AdminOutlet::class, 'outletAddCharges']);
  Route::get('outlet-edit-charges/{id}',    [AdminOutlet::class, 'outletEditCharges']);
  Route::post('outlet-update-charges/{id}', [AdminOutlet::class, 'outletUpdateCharges']);
  Route::post('assign-package',             [AdminOutlet::class, 'assignPackage']);
  Route::get('outlet-packages/{id}',        [AdminOutlet::class, 'packages']);
  Route::get('get-zone-by-api/{id}',        [AdminOutlet::class, 'getZone']);

  Route::resource('transfer-shipment', TransfershipmentController::class);

  Route::resource('staff',               StaffController::class);
  Route::post('update-outlet',                [StaffController::class, 'updateOutlet']);
  Route::get('show-outlet',                   [StaffController::class, 'showoutlet']);
  Route::get('staff-commission/{id}',         [StaffController::class, 'commission']);
  Route::post('staff-add-commission',         [StaffController::class, 'staffAddCommission']);
  Route::get('staff-edit-commission/{id}',    [StaffController::class, 'staffEditCommission']);
  Route::post('staff-update-commission',      [StaffController::class, 'staffUpdateCommission']);
  Route::get('staff-commission-status/{id}/{key}/{status}', [StaffController::class, 'staffCommissionStatus']);

  Route::resource('franchisee',                    FranchiseeController::class);
  Route::get('franchisee-courier/{id}',           [FranchiseeController::class, 'courierList']);
  Route::post('franchisee-courier',               [FranchiseeController::class, 'courierSave']);
  Route::get('franchisee-courier-show/{id}',      [FranchiseeController::class, 'courierShow']);
  Route::put('franchisee-courier/{id}',           [FranchiseeController::class, 'courierUpdate']);
  Route::get('assign-courier-to-franchisee/{id}', [FranchiseeController::class, 'assignCourier']);
  Route::post('save-assign-courier',              [FranchiseeController::class, 'saveAssignCourier']);
  Route::get('franchisee-channel/{id}',           [FranchiseeController::class, 'channelList']);
  Route::post('franchisee-channel',               [FranchiseeController::class, 'channelSave']);
  Route::get('franchisee-channel/{id}/edit',      [FranchiseeController::class, 'channelEdit']);
  Route::put('franchisee-channel/{id}',           [FranchiseeController::class, 'channelUpdate']);
  Route::get('franchisee-channel/{id}/delete',    [FranchiseeController::class, 'channelDelete']);
  Route::get('franchisee-channel/{id}/set-webhook', [FranchiseeController::class, 'setWebhook']);


  Route::get('payment-gatway/{id}',       [PaymentGatwayIntegrationController::class, 'index']);
  Route::post('payment-gatway',           [PaymentGatwayIntegrationController::class, 'store']);
  Route::get('payment-gatway/{id}/edit',  [PaymentGatwayIntegrationController::class, 'edit']);
  Route::put('payment-gatway/{id}',       [PaymentGatwayIntegrationController::class, 'update']);

  Route::resource('sub-express',             SubExpressController::class);
  Route::post('pickup-request-create',       [SubExpressController::class, 'pickup_create']);
  Route::get('pickup-request/{id}',          [SubExpressController::class, 'pickup_list']);
  Route::post('subexpress-manual-ship',      [SubExpressController::class, 'manualShip']);
  Route::get('subexpress-courier-list/{id}', [SubExpressController::class, 'courierList']);
  Route::post('subexpress-ship',             [SubExpressController::class, 'ship']);
  Route::get('sub-express-status/{id}',      [SubExpressController::class, 'status']);

  Route::resource('distance-charge', DistanceChargesController::class);

  //resource zone
  Route::resource('zone',      ZoneController::class);
  Route::post('import-zone',        [ZoneController::class, 'importZone']);
  Route::resource('zone-area', ZoneAreaController::class);

  Route::resource('package',         PackageController::class);
  Route::get('get-package-by-api/{id}',   [PackageController::class, 'packageByApi']);
  Route::resource('package-charges', PackageChargesController::class);
  Route::get('get-zone-by-package/{id}',  [PackageChargesController::class, 'getZone']);

  Route::get('state',                [LocationController::class, 'state']);
  Route::post('store-state',         [LocationController::class, 'store_state']);
  Route::get('edit-state/{id}',      [LocationController::class, 'edit_state']);
  Route::post('update-state/{id}',   [LocationController::class, 'update_state']);
  Route::delete('delete-state/{id}', [LocationController::class, 'delete_state']);

  Route::get('city',                 [LocationController::class, 'city']);
  Route::post('store-city',          [LocationController::class, 'store_city']);
  Route::get('edit-city/{id}',       [LocationController::class, 'edit_city']);
  Route::post('update-city/{id}',    [LocationController::class, 'update_city']);
  Route::delete('delete-city/{id}',  [LocationController::class, 'delete_city']);
  Route::post('import-file',         [LocationController::class, 'import_city']);

  Route::get('pincode',                [LocationController::class, 'pincode']);
  Route::post('store-pincode',         [LocationController::class, 'store_pincode']);
  Route::get('edit-pincode/{id}',      [LocationController::class, 'edit_pincode']);
  Route::post('update-pincode/{id}',   [LocationController::class, 'update_pincode']);
  Route::delete('delete-pincode/{id}', [LocationController::class, 'delete_pincode']);
  Route::post('import-pincode',        [LocationController::class, 'import_pincode']);
  Route::get('get-city/{id}',          [LocationController::class, 'getCity']);

  Route::resource('courier-zone', CourierZoneController::class);
  Route::post('get-city',              [CourierZoneController::class, 'getCity']);
});


Route::get('zone-area/postal-name', [ZoneAreaController::class, 'getPostalBrach']);
Route::get('zone-area/postal-pincode', [ZoneAreaController::class, 'getPostalBrachByPincode']);

Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {

  Route::resource('dashboard', AdminDashboard::class);
  Route::get('export',              [AdminDashboard::class, 'export']);
  Route::post('import',             [AdminDashboard::class, 'import']);

  Route::get('/transport', [TransportController::class, 'index'])->name('transport.index');

  Route::get('transport/create', [TransportController::class, 'create'])->name('transport.create');

  Route::post('transport/store', [TransportController::class, 'store'])->name('transport.store');

  Route::get('transport/{id}/edit', [TransportController::class, 'edit'])->name('transport.edit');

  Route::put('transport/update/{id}', [TransportController::class, 'update'])->name('transport.update');

  Route::get('transport/{id}/changeStatus', [TransportController::class, 'changeStatus'])->name('transport.changeStatus');


  // Route::resource('shipments', AdminShipments::class);


  Route::resource('bank-account', AdminBankAccount::class);

  Route::get('bank-account-ajax', [AdminBankAccount::class, 'ajaxList']);

  Route::post('bank-account-status', [AdminBankAccount::class, 'bankAccountStatus']);

  Route::get('b-allocate-retailer', [AdminBankAccount::class, 'allocateRetailer']);

  Route::post('b-save-allocate-retailer', [AdminBankAccount::class, 'saveAllocateRetailer']);



  Route::resource('qr-code', AdminQrCode::class);

  Route::get('qr-code-ajax', [AdminQrCode::class, 'ajaxList']);

  Route::post('qr-code-status', [AdminQrCode::class, 'qrCodeStatus']);

  Route::get('q-allocate-retailer', [AdminQrCode::class, 'allocateRetailer']);

  Route::post('q-save-allocate-retailer', [AdminQrCode::class, 'saveAllocateRetailer']);



  Route::resource('upi', AdminUpi::class);

  Route::get('upi-ajax', [AdminUpi::class, 'ajaxList']);

  Route::post('upi-status', [AdminUpi::class, 'upiStatus']);

  Route::get('u-allocate-retailer', [AdminUpi::class, 'allocateRetailer']);

  Route::post('u-save-allocate-retailer', [AdminUpi::class, 'saveAllocateRetailer']);



  Route::resource('payment-channel', AdminPaymentChannel::class);

  Route::get('payment-channel-ajax', [AdminPaymentChannel::class, 'ajaxList']);

  Route::post('payment-channel-status', [AdminPaymentChannel::class, 'paymentChannelStatus']);



  Route::resource('comment', AdminComment::class);

  Route::get('comment-ajax', [AdminComment::class, 'ajaxList']);

  Route::post('comment-status', [AdminComment::class, 'commentStatus']);



  Route::resource('topup', AdminTopupRequest::class);
  Route::get('topup-list', [AdminTopupRequest::class, 'index']);
  Route::get('topup-list-export', [AdminTopupRequest::class, 'export']);
  Route::post('topup-request', [AdminTopupRequest::class, 'topupRequest']);
  Route::get('topup-request-details/{id}', [AdminTopupRequest::class, 'topupRequestDetials']);


  Route::resource('credit',           AdminCredit::class);

  Route::get('credit-export',         [AdminCredit::class, 'export']);

  Route::get('credit-show',           [AdminCredit::class, 'showBlance']);

  Route::resource('debit',            AdminDebit::class);

  Route::get('debit-show/{id}',       [AdminDebit::class, 'showBlance']);

  Route::get('debit-export',          [AdminDebit::class, 'export']);

  Route::post('credit-paid-status',   [AdminCredit::class, 'creditPaidStatus']);


  Route::resource('api-list',        AdminApiList::class);
  Route::post('api-list-editApi',         [AdminApiList::class, 'editApi']);
  Route::get('a-allocate-retailer',       [AdminApiList::class, 'allocateRetailer']);
  Route::post('a-save-allocate-retailer', [AdminApiList::class, 'saveAllocateRetailer']);
  Route::get('edit-api/{id}',                  [AdminApiList::class, 'edit']);
  Route::post('update-api',               [AdminApiList::class, 'updateApi']);


  Route::resource('e-collection', AdminECollection::class);



  Route::resource('employee', AdminEmployee::class);

  Route::post('employee-status', [AdminEmployee::class, 'employeeStatus']);
  Route::post('logout',  [AdminLogin::class, 'logout']);
});


//for retailer
Route::group(['prefix' => 'retailer', 'middleware' => 'retailer'], function () {

  Route::resource('profile', RetailerProfile::class);
  Route::post('bank-details', [RetailerProfile::class, 'bankDetails']);


  Route::post('wallet-recharge',     [RetailerProfile::class, 'WalletRecharge']);

  Route::get('profile-certificate/{id}', [RetailerProfile::class, 'profileCertificate']);

  Route::get('pin-password', [RetailerProfile::class, 'pinPassword']);


  Route::post('change-password', [RetailerProfile::class, 'changePassword']);

  Route::post('change-pin', [RetailerProfile::class, 'ChangePin']);

  Route::post('send-email-link', [RetailerProfile::class, 'sendLink']);

  Route::get('/forgot-pin/{id}', [RetailerProfile::class, 'forgotPin']);

  Route::post('/forgot-pin', [RetailerProfile::class, 'forgotPinSave']);

  Route::get('/dashboard', [RetailerDashboard::class, 'index']);
  Route::get('courier-wise-state', [RetailerDashboard::class, 'courierWiseState']);

  Route::get('passbook',  [RetailerPassbook::class, 'index']);

  Route::get('passbook-export',  [RetailerPassbook::class, 'export']);


  Route::resource('shipments', RetailerShipments::class);


  Route::resource('e-collection', RetailerECollection::class);


  Route::resource('topup', RetailerTopup::class);
  Route::get('outlet-payment-mode',  [RetailerTopup::class, 'outletPaymentMode']);
  Route::get('payment-details',      [RetailerTopup::class, 'paymentDetails']);
  Route::get('topup-history',        [RetailerTopup::class, 'topupHistory']);
  Route::get('transaction-history',  [RetailerTopup::class, 'transactionHistory']);
  Route::get('topup-history-ajax',   [RetailerTopup::class, 'topupHistoryAjax']);
  Route::get('topup-history-export', [RetailerTopup::class, 'export']);


  Route::resource('webhook-api', WebhookApi::class);

  Route::post('base-url-api', [WebhookApi::class, 'baseUrlApi']);
  Route::post('logout',  [AdminLogin::class, 'logout']);
});

// for Staff

Route::group(['prefix' => 'staff', 'middleware' => 'staff'], function () {

  Route::get('retailer-login/{id}', [ReferEarnLoginController::class, 'retailerLogin']);

  Route::get('dashboard', [DashboardController::class, 'index']);
  Route::get('courier-wise-state', [DashboardController::class, 'courierWiseState']);
  Route::resource('outlet', OutletController::class);
  Route::resource('passbook', PassbookController::class);
  Route::resource('pickup-request', PickuprequestController::class);
  Route::resource('b2border', b2bOrder::class);
  Route::resource('b2b-bill-history', B2bbillhistoryController::class);
  Route::resource('outlet', OutletController::class);
  Route::get('b2bgetpincode', [b2bOrder::class, 'b2bgetpincode']);
  Route::post('logout',  [AdminLogin::class, 'logout']);

  Route::get('b2border-label/{id}',   [b2bOrder::class, 'label']);
  Route::get('b2border-labelblue/{id}',   [b2bOrder::class, 'labelblue']);
  Route::get('b2b-challen/{id}',           [b2bOrder::class, 'challen']);
  Route::get('b2b-shipment-track/{id}', [b2bOrder::class, 'tracking']);
  Route::get('track-b2b-shipment/{id}',   [b2bOrder::class, 'trackShipment']);
});
Route::get('trackb2bhistory',   [b2bOrder::class, 'trackHistory']);


//for employee

Route::group(['prefix' => 'employee', 'middleware' => 'employee'], function () {



  Route::resource('e-profile', EmployeeProfile::class);



  Route::get('dashboard',  [EmployeeDashboard::class, 'index']);

  Route::get('export', [EmployeeDashboard::class, 'export']);

  Route::post('import', [EmployeeDashboard::class, 'import']);



  Route::get('topup-list',        [EmployeeTopupRequest::class, 'index']);

  Route::get('topup-list-export', [EmployeeTopupRequest::class, 'export']);

  Route::post('topup-request',    [EmployeeTopupRequest::class, 'topupRequest']);

  Route::get('topup-request-details/{id}', [EmployeeTopupRequest::class, 'topupRequestDetials']);



  Route::resource('a-transaction', EmployeeTransaction::class);

  Route::post('a-store-api',        [EmployeeTransaction::class, 'storeApi']);

  Route::get('a-trans-detail',      [EmployeeTransaction::class, 'viewDetail']);

  Route::get('a-trans-comment',     [EmployeeTransaction::class, 'Comment']);

  Route::get('a-transaction-export', [EmployeeTransaction::class, 'export']);

  Route::post('bulk-action',        [EmployeeTransaction::class, 'bulkAction']);

  Route::get('change-channel',      [EmployeeTransaction::class, 'ChangeChannel']);

  Route::get('payment-status',      [EmployeeTransaction::class, 'PaymentStatus']);

  Route::get('check-bulk-status',   [EmployeeTransaction::class, 'checkBulkStatus']);

  Route::get('update-utr',          [EmployeeTransaction::class, 'updateUtrNo']);



  Route::post('logout',  [EmployeeLogin::class, 'logout']);
});





//for Distributor

Route::group(['prefix' => 'distributor', 'middleware' => 'distributor'], function () {



  // Route::resource('e-profile', DistributorProfile::class);



  Route::post('logout',  [DistributorProfile::class, 'logout']);



  Route::resource('profile',     DistributorProfile::class);

  Route::get('pin-password',     [DistributorProfile::class, 'pinPassword']);

  Route::post('change-password', [DistributorProfile::class, 'changePassword']);

  Route::post('change-pin',      [DistributorProfile::class, 'ChangePin']);

  Route::post('send-email-link', [DistributorProfile::class, 'sendLink']);

  Route::get('/forgot-pin/{id}', [DistributorProfile::class, 'forgotPin']);

  Route::post('/forgot-pin',     [DistributorProfile::class, 'forgotPinSave']);



  Route::resource('outlets', DistributorOutlet::class);

  Route::post('outlets-status', [DistributorOutlet::class, 'outletStatus']);

  Route::get('outlets-ajax',     [DistributorOutlet::class, 'ajaxList']);




  Route::get('dashboard',  [DistributorDashboard::class, 'index']);

  Route::get('export',     [DistributorDashboard::class, 'export']);

  Route::post('import',    [DistributorDashboard::class, 'import']);



  Route::get('passbook',  [DistributorPassbook::class, 'index']);

  Route::get('passbook-export',  [DistributorPassbook::class, 'export']);



  Route::get('topup-list',        [DistributorTopupRequest::class, 'index']);

  Route::get('topup-list-export', [DistributorTopupRequest::class, 'export']);

  Route::post('topup-request',    [DistributorTopupRequest::class, 'topupRequest']);

  Route::get('topup-request-details/{id}', [DistributorTopupRequest::class, 'topupRequestDetials']);



  Route::resource('a-transaction',  DistributorTransaction::class);

  Route::post('a-store-api',        [DistributorTransaction::class, 'storeApi']);

  Route::get('a-trans-detail',      [DistributorTransaction::class, 'viewDetail']);

  Route::get('a-trans-comment',     [DistributorTransaction::class, 'Comment']);

  Route::get('a-transaction-export', [DistributorTransaction::class, 'export']);

  Route::post('bulk-action',        [DistributorTransaction::class, 'bulkAction']);

  Route::get('change-channel',      [DistributorTransaction::class, 'ChangeChannel']);

  Route::get('payment-status',      [DistributorTransaction::class, 'PaymentStatus']);

  Route::get('check-bulk-status',   [DistributorTransaction::class, 'checkBulkStatus']);

  Route::get('update-utr',          [DistributorTransaction::class, 'updateUtrNo']);





  //for make payment

  Route::resource('make-transaction', MakeTransaction::class);

  Route::post('dmt-trans',          [MakeTransaction::class, 'dmtStore']);

  Route::post('payout-trans',       [MakeTransaction::class, 'payoutStore']);

  Route::post('payout-api',         [MakeTransaction::class, 'payoutApiStore']);

  Route::get('sample-csv',          [MakeTransaction::class, 'sampleCsv']);

  Route::post('payout-import',      [MakeTransaction::class, 'import']);

  Route::get('import-sequence',     [MakeTransaction::class, 'importSequence']);

  Route::get('verify-mobile',       [MakeTransaction::class, 'verifyMobile']);

  Route::get('send-otp',            [MakeTransaction::class, 'sendOtp']);

  Route::get('fee-details',         [MakeTransaction::class, 'feeDetails']);

  Route::get('transaction-export',  [MakeTransaction::class, 'export']);



  //for make topup

  Route::resource('make-topup',      MakeTopup::class);

  Route::get('outlet-payment-mode',  [MakeTopup::class, 'outletPaymentMode']);

  Route::get('payment-details',      [MakeTopup::class, 'paymentDetails']);

  Route::get('topup-history',        [MakeTopup::class, 'topupHistory']);

  Route::get('transaction-history',  [MakeTopup::class, 'transactionHistory']);

  Route::get('topup-history-ajax',   [MakeTopup::class, 'topupHistoryAjax']);

  Route::get('topup-history-export', [MakeTopup::class, 'export']);



  Route::resource('webhook-api', DWebhookApi::class);

  Route::post('base-url-api', [DWebhookApi::class, 'baseUrlApi']);



  // Route::post('logout',  [DistributorLogin::class, 'logout']);

});





// test payment

route::get('link-storage', function () {
  $exitCode = Artisan::call('storage:link');
  return "Storage link created with exit code: $exitCode";
});

Route::get('/test-payment', function () {

  return view('test-payment');
})->name('payment');



Route::get('/eCollectionProcess/{amount}/{txn}/{id}/{hash}', [EcollectionController::class, 'eCollectionNew']);
