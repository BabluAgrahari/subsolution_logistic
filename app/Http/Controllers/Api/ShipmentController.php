<?php

namespace App\Http\Controllers\Api;

use App\Exports\ShipmentExport;
use App\Http\Controllers\Controller;
use App\Http\Validation\Api\CalculatorValidation;
use App\Http\Validation\Api\PickupRequestValidation;
use App\Http\Validation\Api\ShipmentValidation;
use App\Models\B2BPickupRequest;
use Illuminate\Support\Facades\Log;
use App\Libraries\Couriers\Warehouse;
use App\Models\Api\SubExpress as SubExpressModal;

use App\Libraries\Couriers\SubExpress;
use App\Libraries\Staff\Commission;
use App\Models\ApiList;
use App\Models\Outlet;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use App\Libraries\Couriers\Delhivery;
use App\Libraries\Couriers\BlueDart;
use App\Libraries\Couriers\Smartr;
use App\Models\Shipment;
use App\Models\PickupAddress;
use Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Libraries\B2CCharges;
use App\Libraries\Couriers\DelhiveryB2C;
use App\Libraries\Couriers\InTargos;
use App\Libraries\Wallet;

class ShipmentController extends Controller
{

    public function index()
    {
        try {
            $record = Shipment::latest()->get();

            if ($record->isEmpty())
                return $this->notFoundRes();

            return $this->recordsRes($record);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }


    public function store(ShipmentValidation $request)
    {
        // Shipment::whereIn('_id', ['66a8d0e24c60c576c3149292','66a8cf1a380dfe5ada0c28f2','66a8ccda23a0dd00f0244f02'])->forcedelete();
        try {

            Log::info('Api- Shipment request Payload -' . $request->ref_no, [$request->all()]);
            if (!empty($request->is_oda)) {
                Log::warning('Api- Shipment is ODA, can not process -' . $request->ref_no);
                return ['status' => false, 'msg' => 'Shipment is ODA, can not process'];
            }
            //start create warehouse if warehouse not created
            $api     = ApiList::userAccess()->where('_id', $request->carrier_id)->first();
            if (empty($api)) {
                Log::warning('Api- Invaliad Carrier Id -' . $request->ref_no);
                return ['status' => false, 'msg' => 'Invaliad Carrier Id'];
            }
            $courier = strtolower($api->name);
            if (in_array(strtolower($courier), config('global.delhiveryDomestic')) || in_array(strtolower($courier), config('global.delhivery'))) {
                $warehouse = new Warehouse();
                $warehouseRes = $warehouse->DelhiveryWarehouse($request->warehouse_id, $courier);
                if (empty($warehouseRes['status']) || !$warehouseRes['status']) {
                    Log::warning('Api-' . $warehouseRes['msg'] . ' -' . $request->ref_no);
                    return ['status' => false, 'msg' => $warehouseRes['msg'] ?? ''];
                } else if (!empty($warehouseRes['status']) && $warehouseRes['type'] == 'created') {
                    Log::info('Api- Warehouse Created in Courier Panel- ' . $request->ref_no);
                }
            }
            //end create warehouse if warehouse not created

            if (($courier == 'bluedart_docx' || $courier == 'bluedart_apex') && empty($request->carrier_type)) {
                Log::warning('Api- Courier Type is required -' . $request->ref_no);
                return ['status' => false, 'msg' => 'Carrier Type is required '];
            }
            $risk_type = $request->risk_type;
            if (empty($risk_type)) {
                $outlet = Outlet::find(Auth::user()->outlet_id);
                $risk_type = $outlet->risk_type ?? 'owner_risk';
            }

            $invoices = [];
            foreach ($request->invoices as $invoice) {
                $invoiceArr = $invoice;
                if (!empty($invoice['invoice_attachment'])) {
                    $file_name  = singleFile($invoice['invoice_attachment'], 'shipment');
                    $attachment_url = asset('shipment/' . $file_name);
                    $original_name = $invoice['invoice_attachment']->getClientOriginalName();
                    $invoiceArr['invoice_attachment'] = $attachment_url;
                    $invoiceArr['attachment_name'] = $original_name;
                }
                $invoices[] = $invoiceArr;
            }

            $count = Shipment::where('ref_no', $request->ref_no)->count();
            if ($count > 0) {
                Log::warning('Api-This Ref No already Exist -' . $request->ref_no);
                return ['status' => false, 'msg' => 'This Ref No already Exist.'];
            }

            $shipment = new Shipment();
            $shipment->pickup_address_id   = $request->warehouse_id;
            $shipment->ref_no              = $request->ref_no;
            $shipment->invoices            = $invoices;
            $shipment->product_description = $request->product_description;
            $shipment->dimensions          = $request->dimensions;
            $shipment->delivery            = $request->delivery;
            $shipment->retailer_id         = Auth::user()->_id;
            $shipment->outlet_id           = Auth::user()->outlet_id;
            $shipment->cod                 = $request->payment_mode;
            $shipment->payment_mode        = $request->payment_mode ?? 'prepaid';
            $shipment->cod_amount          = (float)$request->cod_amount ?? '';

            $shipment->status              = 'accepted';
            $shipment->risk_type           = $risk_type;
            $shipment->parcel_weight       = $request->parcel_weight;
            $shipment->source              = 'api';
            $shipment->carrier_id          = $request->carrier_id;
            $shipment->carrier_type        = $request->carrier_type;
            $shipment->is_oda              = $request->is_oda;

            if (!$shipment->save())
                return $this->failRes('Something Went wrong, Shipment not Created!');

            $carrier_type = $request->carrier_type ?? '';
            $response =  $this->ship(['shipment_id' => $shipment->_id, 'courier' => $courier, 'api_id' => $api->_id, 'sub_api' => $carrier_type ?? '']);

            $updateShip = Shipment::with('Api')->find($shipment->_id);
            $carrier = ['carrier_id' => $updateShip->carrier_id, 'name' => $updateShip->Api->name ?? '', 'lable' => ucwords(str_replace('_', ' ', $updateShip->Api->name))];

            if (empty($response['status']) || !$response['status']) {

                $res    = [
                    'ref_no'         => $shipment->ref_no,
                    'shipment_id'    => $shipment->_id,
                    'courier_status' => $updateShip->courier_status,
                    'status'         => $updateShip->status,
                    'carrier'        => $carrier
                ];
                $msg    = $response['msg'] ?? 'Something Went wrong shipment not created';
                $status = false;
                $error  = true;
                $type   = $response['type'] ?? '';
                if ($type == 'remove')
                    Shipment::where('_id', $shipment->_id)->forcedelete();

                Log::warning('Api-' . $response['msg'] . ' -' . $request->ref_no);
            } else {
                $res = [
                    'ref_no'         => $shipment->ref_no,
                    'shipment_id'    => $shipment->_id,
                    'awb_no'         => $updateShip->awb,
                    'job_id'         => $updateShip->job_id,
                    'message'        => $updateShip->message,
                    'pickup_req_id'  => $updateShip->pickup_req_id,
                    'courier_status' => $updateShip->courier_status,
                    'status'         => $updateShip->status,
                    'carrier'        => $carrier
                ];
                $msg    = $response['msg'] ?? 'Shipment Shipped successfully!';
                $status = true;
                $error  = false;
                Log::info('Api-' . $response['msg'] . ' -' . $request->ref_no);
            }

            $updateShip->error = $error;
            $updateShip->save();

            return response()->json(['status' => $status, 'msg' => $msg, 'record' => $res]);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }


    private function ship($request)
    {
        $request = (object)$request;

        $courier       = $request->courier;
        $api_id        = $request->api_id;
        $shipment      = Shipment::find($request->shipment_id);
        $grand_weight  = $shipment->parcel_weight;
        $pickup        = PickupAddress::find($shipment->pickup_address_id);

        $commission_amount = 0;
        //for distance and api
        /*need to remove than comment form here*/
        $outlet = Outlet::select('b2c_charge_type', 'api_charge_per')->find($shipment->outlet_id);
        $charge_type = $outlet->b2c_charge_type;
        if (!empty($charge_type) && $charge_type == 'api') { //for api 
            $otherArray = [
                'api_type'   => $request->courier,
                'mode'       => $shipment->shipment_type,
                'o_pin'      => $pickup->pincode,
                'd_pin'      => $shipment->delivery['pincode'] ?? '',
                'weight'     => $grand_weight,
                'persantage' => $outlet->api_charge_per ?? 0,
            ];

            $delhivery = new DelhiveryB2C();
            $charges = $delhivery->getCharges($otherArray, $request->courier);

            $allCharges = [
                'total_weight' => $grand_weight,
                'total_charges' => $charges
            ];
            $totalCharges = $charges;
        } else {
            /*need to remove than comment form till*/

            $otherArray = [
                'api_name'     => $courier,
                'from_zone_id' => getZoneId($pickup->pincode, $api_id ?? ''),
                'to_zone_id'   => getZoneId($shipment->delivery['pincode'], $api_id ?? ''),
                'type'         => 'weight',
                'pincode'      => $shipment->delivery['pincode'] ?? '',
                'risk_type'    => $shipment->risk_type,
                'invoices'     => $shipment->invoices
            ];

            /*need to remove than comment form here*/
            $b2c_delhivery = new DelhiveryB2C();
            $res = $b2c_delhivery->getDistance($pickup->pincode, $shipment->delivery['pincode'] ?? '');

            if ($charge_type == 'distance') {
                if (!empty($res['status']) && $res['status'] == 'failed')
                    return ['status' => false, 'type' => 'remove', 'msg' => $res['message'] ?? 'Distance Not Found'];

                $otherArray['type'] = 'distance';
            } else {
                if (!empty($res['status']) && $res['status'] == 'failed')
                    Log::warning('Api- Weight Distance api Response form shipment Ship Shipment - ' . $shipment->ref_no, [$res['message'] ?? '']);
            }

            $otherArray['distance']   = $res['distance'] ?? 0;
            $otherArray['cod_amount'] = $shipment->cod_amount ?? 0;
            $charges = new B2CCharges();
            $calculateCharges  = $charges->calculatedCharge($grand_weight, $shipment->outlet_id, $otherArray);
            $allCharges        = $calculateCharges['allCharges'];
            $totalCharges      = $calculateCharges['totalCharges'];
            $commission_amount = $calculateCharges['allCharges']['commission_amount'] ?? 0;


            /* start check fsc, docket and cod charge is not set*/
            if (!empty($shipment->cod_amount) && empty($allCharges['cod_charge']))
                return ['status' => false, 'type' => 'remove', 'msg' => 'COD Charge not set, Please Contact to sales@subsolution.in.'];

            if (empty($allCharges['docket_charge']))
                return ['status' => false,  'type' => 'remove', 'msg' => 'Docket Charge not set, Please Contact to sales@subsolution.in.'];

            if (empty($allCharges['fsc_charge']))
                return ['status' => false, 'type' => 'remove', 'msg' => 'FSC Charge not set, Please Contact to sales@subsolution.in.'];
            /*end check fsc, docket and cod charge is not set*/

            /*start docs charge calculation*/
            $sub_api  = $request->sub_api;
            if (!empty($sub_api) && in_array($sub_api, ['tdd', 'critical']) && ($courier == 'bluedart_docx' || $courier == 'bluedart_apex')) {

                $weightGrm = (float)$grand_weight * 1000;
                $addon_charge = 200;
                if ($weightGrm > 500) {
                    $divWeight = $weightGrm / 500;
                    $addon_charge = ceil($divWeight) * 200;
                }

                $allCharges = $calculateCharges['allCharges'];
                $allCharges['addon_charge'] = $addon_charge;
                $allCharges['total_charges'] = $allCharges['total_charges'] + $addon_charge;
                $totalCharges = $calculateCharges['totalCharges'] + $addon_charge;
            }
            /*end docs charge calculation*/

            /*need to remove than comment form here*/
        }
        /*need to remove than comment form till*/
        if ($totalCharges <= 0)
            return ['status' => false, 'type' => 'remove', 'msg' => 'Charges not Calculated, Shipment not pushed!'];

        if (!checkWallet($shipment->retailer_id, (int)$totalCharges))
            return ['status' => false, 'type' => 'remove',  'msg' => 'You have not sufficent Amount!'];

        switch (strtolower($courier)) {
            case 'delhivery_express':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_express');
                break;
            case 'delhivery_surface':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_surface');
                break;
            case 'delhivery_without_oda':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_without_oda');
                break;
            case 'bluedart_surface':
                $delhivery = new BlueDart();
                $res = $delhivery->shipOrder($shipment->_id, 'surface');
                break;
            case 'bluedart_apex':
                $delhivery = new BlueDart();
                $res = $delhivery->shipOrder($shipment->_id, 'apex', $sub_api);
                break;
            case 'bluedart_docx':
                $delhivery = new BlueDart();
                $res = $delhivery->shipOrder($shipment->_id, 'docx', $sub_api);
                break;
            case 'delhivery_0.5kg_express':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_0.5kg_express');
                break;
            case 'delhivery_0.5kg_surface':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_0.5kg_surface');
                break;
            case 'delhivery_1kg_express':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_1kg_express');
                break;
            case 'delhivery_1kg_surface':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_1kg_surface');
                break;
            case 'delhivery_5kg_express':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_5kg_express');
                break;
            case 'delhivery_5kg_surface':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_5kg_surface');
                break;
            case 'delhivery_10kg_express':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_10kg_express');
                break;
            case 'delhivery_10kg_surface':
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->shipOrder($shipment->_id, 'delhivery_10kg_surface');
                break;
            case 'delhivery':
                $delhivery = new Delhivery();
                $res = $delhivery->shipOrder($shipment->_id);
                break;
            case 'sub-express':
                $SubExpress = new SubExpress();
                $res = $SubExpress->shipOrder($shipment->_id);
                break;
            case 'smartr_surface':
                $smartr = new Smartr();
                $res = $smartr->shipOrder($shipment->_id, 'surface');
                break;
            case 'smartr_air':
                $smartr = new Smartr();
                $res = $smartr->shipOrder($shipment->_id, 'air');
                break;
            case 'in_targos_delhivery_surface_0.5kg':
                $smartr = new InTargos();
                $res = $smartr->shipOrder($shipment->_id, 'in_targos_delhivery_surface_0.5kg');
                break;
            case 'in_targos_bluedart-dartplus':
                $smartr = new InTargos();
                $res = $smartr->shipOrder($shipment->_id, 'in_targos_bluedart-dartplus');
                break;
            case 'in_targos_dtdc_surface_0.5kg':
                $smartr = new InTargos();
                $res = $smartr->shipOrder($shipment->_id, 'in_targos_dtdc_surface_0.5kg');
                break;
            case 'in_targos_dtdc_air_0.5kg':
                $smartr = new InTargos();
                $res = $smartr->shipOrder($shipment->_id, 'in_targos_dtdc_air_0.5kg');
                break;
            case 'in_targos_ecomexpress_1kg':
                $smartr = new InTargos();
                $res = $smartr->shipOrder($shipment->_id, 'in_targos_ecomexpress_1kg');
                break;
            case 'in_targos_ecomexpress_0.5kg':
                $smartr = new InTargos();
                $res = $smartr->shipOrder($shipment->_id, 'in_targos_ecomexpress_0.5kg');
                break;
            default:
                $res = '';
                break;
        }

        $msg = 'Shipment pushed Successfully!';
        $status = true;

        if ($res['courier_status'] == 'failed') {
            $msg = $res['message'];
            $status = false;
        }

        $minimum_weight = getMinWeight(['outlet_id' => $shipment->outlet_id, 'api' => $courier, 'from_zone_id' => $pickup->zone_id ?? '', 'to_zone_id' => $shipment->delivery['zone_id'] ?? '']);
        $shipment = Shipment::find($shipment->_id);
        if (!empty($sub_api))
            $shipment->sub_courier         = $sub_api;

        $shipment->courier             = $res['courier'] ?? '';
        $shipment->courier_status      = $res['courier_status'] ?? '';
        $shipment->awb                 = $res['waybill'] ?? '';
        $shipment->message             = $res['message'] ?? '';
        $shipment->response            = $res['api'] ?? '';
        $shipment->job_id              = $res['job_id'] ?? '';
        $shipment->sticker_url         = $res['sticker_url'] ?? '';
        $shipment->label_url           = $res['label_url'] ?? '';
        $shipment->pickup_req_id       = $res['pickup_req_id'] ?? '';
        if (!empty($res['_id']))
            $shipment->sub_express_id      =  $res['_id'];
        $shipment->total_charges       = $totalCharges;
        $shipment->final_weight        = $grand_weight;
        $shipment->$minimum_weight     = $minimum_weight ?? 0;
        $shipment->all_charges         = $allCharges;

        if (!$shipment->save())
            return ['status' => false, 'type' => 'not_remove', 'msg' => 'Shipment not updated'];

        if ($res['courier_status'] == 'fail' || $res['courier_status'] == 'failed')
            return ['status' => false, 'type' => 'not_remove', 'msg' => $res['message']];

        if (!spentTopupAmount($shipment->retailer_id, $totalCharges))
            return ['status' => false, 'type' => 'not_remove', 'msg' => 'Something went wrong!, Charges not Applied'];

        /*start passbook debit functionality*/
        $para = [
            'retailer_id' => $shipment->retailer_id,
            'amount'      => $totalCharges,
            'date'        => $shipment->created,
            'fees'        => 0,
            'type'        => 'debit',
            'mode'        => 'Shipment',
            'shipment_id' => $shipment->_id,
            'remark'      => 'Shipment Shiped',
        ];
        transferHistory($para);
        /*end passbook debit functionality*/


        $paymentPayload = [
            "amount" => $totalCharges,
            "currency" => "INR",
            "reference_id" => $shipment->ref_no,
            "description" => "Amount Debit by Admin Shipment Shipped",
            "metadata" => "",
            "remarks" => [
                "status" => 'Shipment Shipped',
                "admin_comment" => 'Shipment Shipped',
                "payment_date" => time(),
                "payment_mode" => 'Shipment Shipped',
                "payment_channel" => 'admin_shipment_shipped',
                'channel'=> 'admin_shipment_shipped',
                "shipment_id"=> $shipment->_id,
                "shipment_ref_no"=> $shipment->ref_no
            ]
        ];
        $wallet = new Wallet();
        $result = $wallet->debitAmount($paymentPayload,$shipment->retailer_id);

        /*start staff commission functionality*/
        $staffCms = new Commission();
        $cmsRes = $staffCms->getStaffCommision($shipment->outlet_id, $commission_amount);
        if (!empty($cmsRes['staff_id'])) {
            $array = [
                'staff_id'    => $cmsRes['staff_id'] ?? '',
                'amount'      => $cmsRes['amount'] ?? '',
                'shipment_id' => $shipment->_id,
                'outlet_id'   => $shipment->outlet_id,
                'retailer_id' => $shipment->retailer_id,
                'mode'        => 'shipment_shipped'
            ];
            $staffCms->creditCms($array);
        }
        /*end staff commission functionality*/

        return ['status' => $status, 'type' => 'not_remove', 'msg' => $msg];
    }


    public function trackByJobId(Request $request)
    {
        try {
            if (empty($request->shipment_id) || empty($request->job_id))
                return $this->failRes('Shipment Id/Job Id is required.');

            $shipment = Shipment::userAccess()->find($request->shipment_id);
            if (empty($shipment))
                return $this->failRes('Invalid Shipment Id');

            $delhivery = new Delhivery();
            $res = $delhivery->getResponseByJobId($request->job_id);
            if ($res['status'] == 'failed') {
                Log::info('Api- ' . $res['message'] . '- ' . $shipment->ref_no);
                return $this->failRes($res['message']);
            }

            $shipment->courier_status      = $res['courier_status'] ?? '';
            $shipment->awb                 = $res['awb'] ?? '';
            $shipment->lrn                 = $res['lrn'] ?? '';
            $shipment->awbm                = $res['awbm'] ?? '';
            $shipment->master_waybill      = $res['master_waybill'] ?? '';
            $shipment->message             = $res['message'] ?? '';
            $shipment->response            = $res['response'] ?? '';

            if (!$shipment->save())
                return $this->failRes('Awb no not fetched!');

            $res = [
                'shipment_id'    => $shipment->_id,
                'awb'            => $shipment->awb,
                'lrn'            => $shipment->lrn,
                'awbm'           => $shipment->awbm,
                'master_waybill' => $shipment->master_waybill,
                'message'        => $shipment->message,
                'status'         => $shipment->status,
                'courier_status' => $shipment->courier_status
            ];
            return $this->successRes('Awb no fetched successfully!', $res);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }


    public function trackShipment(Request $request, $id)
    {
        try {
            $ship = Shipment::where('_id', $id)->where('retailer_id', Auth::user()->_id)->first();

            if (empty($ship))
                return $this->failRes('Invalid Shipment Id.');

            if (empty($ship->awb))
                return $this->failRes('Something wrong, Awb not found.');


            $old_courier = $ship->courier;
            if ($ship->courier == 'sub_express')
                $ship->courier = strtolower($ship->sub_express_courier);

            if (in_array($ship->courier, config('global.delhiveryDomestic'))) {
                $delhivery = new DelhiveryB2C();
                $res = $delhivery->trackShipment($ship->awb, $ship->courier);
            } elseif (in_array($ship->courier, config('global.delhivery'))) {
                if (empty($ship->lrn))
                    return $this->failRes('Something wrong, LRN not found.');

                $delhivery = new Delhivery();
                $res = $delhivery->track_api($ship->lrn);

                $final_weight = $ship->final_weight;
                $applied_weight = $res['weight'] ?? 0;
                $ship->courier_applied_weight = $applied_weight;
                if ($final_weight < $applied_weight) { //for mark shipment
                    $diffWeight = $applied_weight - $final_weight;
                    $ship->is_dispute = 0;
                    if (($diffWeight * 1000) >= 500)
                        $ship->is_dispute = 1;
                }
            } elseif (in_array($ship->courier, config('global.bluedart'))) {
                $bluedart = new BlueDart();
                $res = $bluedart->track($ship->awb);
            } elseif (in_array($ship->courier, config('global.smartr'))) {
                $smartr = new Smartr();
                $res = $smartr->track($ship->awb, $ship->courier);
            } else {
                $res = ['status' => false, 'message' => 'Invalid Courier found.'];
            }

            if (empty($res['status']))
                return $this->failRes($res['message'] ?? '');

            $ship->courier = $old_courier;

            $ship->courier_status = strtolower($res['status']);
            $ship->message        = $res['message'];
            $ship->track_response = $res['api_res'];
            $ship->exp_del_date   = $res['exp_del_date'] ?? '';
            $courier_status       = strtolower(str_replace(' ', '_', $res['status']));

            if (!empty($res['message']) && $res['status'] == 'rto' && strtolower($res['message']) == 'return accepted')
                $courier_status = 'rto_delivered';

            if (!empty(config('global.b2cStatus')[$courier_status]))
                $ship->status = config('global.b2cStatus')[$courier_status];

            if (empty($ship->master_waybill) && !empty($ship->sub_express_id)) {
                $master_waybill = $res['api_res']['data']['wbns'][0]['wbn'] ?? '';
                $ship->master_waybill = $master_waybill;
                $ship->awb = $master_waybill;
            }

            if (!$ship->save())
                return $this->failRes('Track not Updated, Pleae try again.');

            /*start update subexpress shipment*/
            if (!empty($ship->sub_express_id)) {
                $subExpress = SubExpressModal::where('shipment_id', $ship->_id)->where('_id', $ship->sub_express_id)->first();
                $subExpress->courier_status  = $ship->courier_status ?? '';
                $subExpress->est_delivery_date = $ship->est_delivery_date ?? '';
                $subExpress->message         = $ship->message ?? '';
                $subExpress->track_response  = $ship->track_response ?? array();
                $subExpress->status          = $ship->status;
                $subExpress->save();
            }
            /*end update subexpress shipment*/

            if ($ship->courier_status == 'rto' && empty($ship->rto_charges)) {
                /*start passbook debit functionality*/
                $cod_charge = !empty($ship->all_charges['cod_charge']) ? $ship->all_charges['cod_charge'] : 0;
                $amount = $ship->total_charges - $cod_charge;

                spentTopupAmount($ship->retailer_id, $amount);
                $para = [
                    'retailer_id' => $ship->retailer_id,
                    'amount'      => $amount,
                    'date'        => $ship->created,
                    'fees'        => 0,
                    'type'        => 'debit',
                    'mode'        => 'Shipment',
                    'shipment_id' => $ship->_id,
                    'remark'      => 'Shipment Marked in RTO',
                ];
                transferHistory($para);

                $paymentPayload = [
                    "amount" => $amount,
                    "currency" => "INR",
                    "reference_id" => $ship->ref_no,
                    "description" => "Amount Debit by Admin Shipment RTO",
                    "metadata" => "",
                    "remarks" => [
                        "status" => 'Shipment RTO',
                        "admin_comment" => 'Shipment Marked in RTO',
                        "payment_date" => time(),
                        "payment_mode" => 'Shipment RTO',
                        "payment_channel" => 'admin_shipment_rto',
                        'channel'=> 'admin_shipment_rto',
                        "shipment_id"=> $ship->_id,
                        "shipment_ref_no"=> $ship->ref_no
                    ]
                ];
                $wallet = new Wallet();
                $result = $wallet->debitAmount($paymentPayload,$ship->retailer_id);

                /*end passbook debit functionality*/

                $update = Shipment::find($ship->_id);
                $update->rto_charges = 1;
                $update->save();
            }
            $res = [
                'shipment_id'    => $ship->_id,
                'awb'            => $ship->awb,
                'lrn'            => $ship->lrn,
                'awbm'           => $ship->awbm,
                'master_waybill' => $ship->master_waybill,
                'message'        => $ship->message,
                'status'         => $ship->status,
                'courier_status' => $ship->courier_status,
                'exp_del_date'   => $ship->exp_del_date,
            ];
            return $this->successRes('Shipment Track Successfully!', $res);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }


    public function trackHistory(Request $request, $id)
    {
        $data = Shipment::with('Api')->userAccess()->where('_id', $id)->first();

        if (empty($data))
            return $this->failRes('Invalid Shipment Id.');

        $courier = strtolower($data->courier);

        if (in_array($courier, config('global.delhivery'))) {

            $delhivery = new Delhivery();
            $res       = $delhivery->trackHistory($data->master_waybill);
            $res_data  = json_decode($res, true);

            $res = [
                'status' => true,
                'scan'   => $this->trackingList($res_data['ShipmentData'][0]['Shipment'] ?? array(), $courier)
            ];
        } elseif (in_array($courier, config('global.delhiveryDomestic'))) {
            $delhivery = new DelhiveryB2C();
            $response = $delhivery->trackShipment($data->awb, $courier);

            $res = [
                'status' => true,
                'scan'   => $this->trackingList($response['api_res']['ShipmentData'][0]['Shipment'] ?? array(), $courier)
            ];
        } elseif (in_array($courier, config('global.smartr'))) {

            $smarter = new Smartr();
            $response = $smarter->trackingHistory($data->awb, $courier);
            $res = [
                'status' => true,
                'scan'   => $this->trackingList($response['tracking'] ?? array(), $courier)
            ];
        } else {
            $res = [
                'error' => 'Tracking Service comming soon for this courier - ' . $data->courier,
                'scan' => array()
            ];
        }

        $records = [
            'shipment_id'    => $data->_id,
            'awb'            => $data->awb,
            'courier_status' => $data->courier_status,
            'status'         => $data->status,
            'message'        => $res['error'] ?? '',
            'scans'          => $res['scan'] ?? array(),
            'carrier'        => ['carrier_id' => $data->carrier_id ?? '', 'name' => $data->Api->name ?? '', 'lable' => ucwords(str_replace('_', ' ', $data->Api->name ?? ''))]
        ];
        return $this->successRes('Fetch Tracking History successfuly!', $records);
    }



    public function cancel($shipment_id)
    {
        try {
            $shipment = Shipment::userAccess()->find($shipment_id);

            if (empty($shipment))
                return $this->failRes('Invalid Shipment Id.');

            if ($shipment->status == 'cancelled' || $shipment->courier_status == 'cancelled')
                return $this->failRes('Shipment Already Cancelled.');


            $res = '';
            if (in_array(strtolower($shipment->courier), config('global.delhivery'))) {
                $delhivery = new Delhivery();
                $res       = $delhivery->cancel($shipment->awb);
            } elseif (in_array(strtolower($shipment->courier), config('global.delhiveryDomestic'))) {
                $delhiveryB2C = new DelhiveryB2C();
                $res          = $delhiveryB2C->cancelShipment($shipment->awb, $shipment->courier);
            } elseif (in_array(strtolower($shipment->courier), config('global.bluedart'))) {

                return $this->failRes('Our team is working on cancel Api.');
            }

            if (!empty($res) && $res['status'] == 'failed')
                return $this->failRes($res['message'] ?? '');

            $order_id = $res['order_id'] ?? '';
            $shipment->status          = config('global.b2cStatus.cancelled');
            $shipment->courier_status  = config('global.b2cStatus.cancelled');
            $shipment->message         = 'Shipment Cancelled By Admin. -' . $order_id;
            $shipment->cancel_order_id = $order_id;
            if (!$shipment->save())
                return $this->failRes('Something weng wrong.');

            if ($shipment->status == 'cancelled') {
                //add topup amount in retailer wallet
                addTopupAmount($shipment->retailer_id, $shipment->total_charges);

                /*start passbook debit functionality*/
                $para = [
                    'retailer_id' => $shipment->retailer_id,
                    'amount'      => $shipment->total_charges,
                    'date'        => time(),
                    'fees'        => 0,
                    'type'        => 'credit',
                    'shipment_id' => $shipment->_id,
                    'mode'        => 'Shipment Cancelled',
                    'remark'      => 'Mark shipment Status in Cancelled',
                ];
                transferHistory($para);
                /*end passbook debit functionality*/

                $paymentPayload = [
                    "amount" => $shipment->total_charges,
                    "currency" => "INR",
                    "reference_id" => $shipment->ref_no,
                    "description" => "Amount Credit by Admin Shipment Cancelled",
                    "metadata" => "",
                    "remarks" => [
                        "status" => 'Shipment Cancelled',
                        "admin_comment" => 'Shipment Cancelled',
                        "payment_date" => time(),
                        "payment_mode" => 'Shipment Cancelled',
                        "payment_channel" => 'admin_shipment_cancelled',
                        'channel'=> 'admin_shipment_cancelled',
                        "shipment_id"=> $shipment->_id,
                        "shipment_ref_no"=> $shipment->ref_no
                    ]
                ];
                $wallet = new Wallet();
                $result = $wallet->creditAmount($paymentPayload,$shipment->retailer_id);    

                /*start staff commission functionality*/
                $staffCms = new Commission();
                $cmsRes = $staffCms->getStaffCommision($shipment->outlet_id, $shipment->all_charges['commission_amount'] ?? 0);
                if (!empty($cmsRes['staff_id'])) {
                    $array = [
                        'staff_id'    => $cmsRes['staff_id'] ?? '',
                        'amount'      => $cmsRes['amount'] ?? '',
                        'shipment_id' => $shipment->_id,
                        'outlet_id'   => $shipment->outlet_id,
                        'retailer_id' => $shipment->retailer_id,
                        'mode' => 'shipment_cancelled'
                    ];
                    $staffCms->debitCms($array);
                }
            }
            /*end staff commission functionality*/

            return $this->successRes('Shipment cancelled successfully!', ['cancel_order_id' => $shipment->cancel_order_id, 'shipment_id' => $shipment->_id]);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }



    private function trackingList($records, $courier)
    {
        $data = [];
        if (empty($records))
            return [];

        if (in_array($courier, config('global.delhivery')) || in_array($courier, config('global.delhiveryDomestic'))) {
            $scan_data  = array_reverse($records['Scans'], true);
            foreach ($scan_data as $scan) {
                $scanDetail = $scan['ScanDetail'] ?? array();
                $data[] = [
                    'scan_date'     => !empty($scanDetail['ScanDateTime']) ? strtotime($scanDetail['ScanDateTime']) : "",
                    'scan_type'     => $scanDetail['ScanType'] ?? '',
                    'status'        => $scanDetail['Scan'] ?? '',
                    'status_date'   => !empty($scanDetail['StatusDateTime']) ? strtotime($scanDetail['StatusDateTime']) : "",
                    'scan_location' => $scanDetail['ScannedLocation'] ?? '',
                    'remark'        => $scanDetail['Instructions'] ?? ''
                ];
            }
        } elseif (in_array($courier, config('global.smartr'))) {
            foreach ($records as $scan) {
                $data[] = [
                    'scan_date'     => !empty($scan['datetime']) ? strtotime($scan['datetime']) : "",
                    'scan_type'     => '',
                    'status'        => $scan['status'] ?? '',
                    'status_date'   => "",
                    'scan_location' => $scan['location'] ?? '',
                    'remark'        => $scan['details'] ?? ''
                ];
            }
        }

        return $data;
    }


    public function shipmentLabel($shipment_id)
    {
        $shipment = Shipment::userAccess()->find($shipment_id);

        if (empty($shipment))
            return $this->failRes('Invalid Shipment Id.');

        $url = url('shipment-label?shipment_id=' . $shipment->_id . '&courier=' . $shipment->courier);

        return $this->successRes('Shipment Label Generated Successfuly', ['shipment_id' => $shipment->_id, 'label' => $url]);
    }


    public function pickupRequest(PickupRequestValidation $request)
    {
        try {

            $timeSloat = ['14:00-18:00' => '14:30', '18:00-21:00' => '18:30', '06:00-10:00' => '06:30', '10:00-14:00' => '10:30'];
            foreach ($timeSloat as $key => $sloat) {
                if ($request->pickup_time == $key) {
                    $request->merge(['pickup_time' => $sloat]);
                    break;
                }
            }
            $pickup = PickupAddress::find($request->warehouse_id);
            if (empty($pickup))
                return $this->failRes('Invaliad Warehouse Id.');

            $request->merge(['pickup_location' => $pickup->warehouse_location]);

            $current_time  = strtotime('+2 hour');
            $request_time = strtotime($request->pickup_date . $request->pickup_time);
            if ($request_time < $current_time)
                return $this->failRes('Please choose next Slot or Future date.');

            $api = ApiList::userAccess()->find($request->carrier_id);
            if (empty($api))
                return $this->failRes('Invaliad Carrier Id.');

            $courier = $api->name ?? '';

            $res = ['status' => 'error', 'message' => 'Courier not found'];
            if (in_array(strtolower($courier), config('global.bluedart'))) {
                $blueDart = new BlueDart();
                $res = $blueDart->pickupRequest($request->all(), $courier);
            } elseif (in_array(strtolower($courier), config('global.delhivery'))) {
                $delhivery = new Delhivery();
                $res = $delhivery->B2b_pickup_request($request);
            }
            if (!empty($res['status']) && $res['status'] != 'success')
                return $this->failRes($res['message'] ?? '');

            // $pickup = PickupAddress::find($request->pickup_location);
            $save = new B2BPickupRequest();
            $save->courier            = $courier;
            $save->courier_id         = $request->carrier_id;
            $save->warehouse_id       = $request->warehouse_id;
            $save->pickup_location    = $request->pickup_location;
            $save->expected_packages  = $request->expected_packages;
            $save->pickup_date        = $request->pickup_date;
            $save->retailer_id        = Auth::user()->_id;
            $save->outlet_id          = Auth::user()->outlet_id;
            $save->pickup_time        = $request->pickup_time;
            $save->weight             = $request->weight;
            if (in_array(strtolower($courier), config('global.bluedart'))) {
                $save->pickup_id            = $res['pickup_id'] ?? '';
            } elseif (in_array(strtolower($courier), config('global.delhivery'))) {
                $save->client_name          = !empty($res['api']['client_name']) ? $res['api']['client_name'] : '';
                $save->pickup_id            = !empty($res['api']['pickup_id']) ? $res['api']['pickup_id'] : '';
                $save->incoming_center_name = !empty($res['api']['incoming_center_name']) ? $res['api']['incoming_center_name'] : '';
            }
            $save->status             = $res['status'] ?? '';
            $save->message            = $res['message'] ?? '';
            $save->api_response       = $res;
            if (!$save->save())
                return $this->failRes('Pickup Request not Save.');

            $record = [
                'pickup_request_id' => $save->_id,
                'pickup_id' => $save->pickup_id,
                'client_name' => $save->client_name ?? '',
                'incoming_center_name' => $save->incoming_center_name ?? '',
                'message' => $save->message,
                'status' => $save->status
            ];
            return $this->successRes('Pickup Request Save Successfully!', $record);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }



    public function shipmentCalculator(CalculatorValidation $request)
    {

        try {
            $to_pincode   = $request->to_pincode;
            $from_pincode = $request->from_pincode;
            $invoices     = $request->invoices;
            $risk_type    = $request->risk_type;

            $data['from_pincode']  = $from_pincode ?? '';
            $data['to_pincode']    = $to_pincode ?? '';
            $data['parcel_value']  = 0;
            $data['dimensions']    = $request->dimensions ?? array();
            $data['invoices']      = $invoices ?? array();
            $data['risk_type']     = $risk_type;
            $data['parcel_weight'] = $request->parcel_weight;
            $data['cod_type']      = $request->payment_mode;
            $data['cod_amount']    = $request->cod_amount ?? 0;
            $data['charge_type']   = 'weight';
            $data['outlet_id']     = '65115e92d84cab152f40ab82';
            $data['apis']          = ApiList::where('retailer_ids', 'all', ['65115e92d84cab152f40ab83'])->whereIn('status', [1, '1'])->orderBy('sort', 'ASC')->get();

            $b2c_delhivery = new DelhiveryB2C();
            $res = $b2c_delhivery->getDistance($from_pincode, $to_pincode ?? '');
            $data['distance'] = $res['distance'] ?? 0;

            $record = $this->calculateArray($data);
            return $this->successRes('Calculator Records', $record);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }

    private function calculateArray($data)
    {
        $data = (object)$data;
        $pickupAddress = PickupAddress::whereIn('code', ['PA2947', 'PA5835'])->get();

        $records = [];
        foreach ($data->apis as $key => $api) {
            $total_vol_without_cft = 0;

            if (count($data->dimensions)) {
                foreach ($data->dimensions as $dimension) {
                    $type = $data->dimensions[0]['type'] ?? '';
                    $divide = $type == 'cm' ? 27000 : 1728;

                    $box = (int) $dimension['box'] ?? 0;
                    $length = (float) $dimension['length'] ?? 0;
                    $height = (float) $dimension['height'] ?? 0;
                    $width = (float) $dimension['width'] ?? 0;

                    $total_vol_without_cft = $total_vol_without_cft + ($length * $height * $width * $box) / $divide;
                }
            }

            $from_zone_id = getZoneId($data->from_pincode, $api->_id);
            if ($api->name == 'bluedart_docx')
                $from_zone_id = getZoneId($pickupAddress[0]->pincode ?? '110032', $api->_id);

            $to_zone_id = getZoneId($data->to_pincode, $api->_id);
            $total_vol_with_cft = weightWitCft(['api' => $api->name, 'outlet_id' => $data->outlet_id, 'from_zone_id' => $from_zone_id, 'to_zone_id' => $to_zone_id, 'weight' => $total_vol_without_cft]);

            $total_w = $total_vol_with_cft;
            if ((float) $data->parcel_weight > (float) $total_vol_with_cft) {
                $total_w = $data->parcel_weight;
            }

            if ($total_w == 0)
                continue;

            $otherArray = [
                'api_name' => $api->name,
                'from_zone_id' => $from_zone_id ?? '',
                'to_zone_id' => $to_zone_id ?? '',
                'type' => $data->charge_type,
                'pincode' => $data->to_pincode ?? '',
                'risk_type' => $data->risk_type,
                'invoices' => $data->invoices,
                'cod_amount' => $data->cod_amount,
                'distance' => !empty($data->distance) ? $data->distance : 0,
            ];
            $charges = new B2CCharges();
            $record = $charges->calculatedCharge((float) $total_w, $data->outlet_id, $otherArray);
            $record['courier_id'] = $api->_id;
            $record['courier'] = $api->label ?? $api->name;
            $record['logo'] = $api->logo ?? '';
            $records[] = $record;
        }
        return $records;
    }
}
