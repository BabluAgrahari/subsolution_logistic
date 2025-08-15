<?php

namespace App\Http\Controllers\Retailer;

use App\Exports\ShipmentExport;
use App\Exports\BillShipmentExport;
use App\Http\Controllers\Controller;
use App\Imports\ShipmentImport;
use App\Libraries\Api\Webhook;
use App\Libraries\Charges;
use App\Libraries\Couriers\Ecomm;
use App\Libraries\Couriers\EshipzBlueDart;
use App\Libraries\Couriers\Parcelx;
use App\Libraries\Message\Whatsapp;
use Illuminate\Support\Facades\Log;
use App\Http\Validation\B2CShipmentValidation;
use App\Libraries\Couriers\Warehouse;
use App\Models\Api\SubExpress as SubExpressModal;


use App\Libraries\Couriers\SubExpress;
use App\Libraries\Staff\Commission;
use App\Models\ApiList;
use App\Models\Pincode;
use App\Models\Charges as ChargesModal;
use App\Models\Outlet;
use App\Models\StaffCommission;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use App\Models\User;
use App\Libraries\Couriers\Delhivery;
use App\Libraries\Couriers\BlueDart;
use App\Libraries\Couriers\Smartr;
use App\Libraries\Couriers\SafeExpress;
use App\Models\Shipment;
use App\Models\PickupAddress;
use App\Libraries\Channel\Shopify;
use Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrackB2bExportDelhivery;
use App\Libraries\B2CCharges;
use App\Libraries\Couriers\DelhiveryB2C;
use App\Libraries\Couriers\InTargos;
use App\Models\ShipmentReceipt;
use PSpell\Config;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $filter = array('start_date' => '', 'end_date' => '', 'lrn' => '', 'date_range' => '');

        $data['apiLists'] = ApiList::userAccess()->orderBy('sort', 'ASC')->get();

        $query = Shipment::query()->with(['Pickup', 'outlet', 'Franchisee']);

        if ($request->status == 'ofd') {
            $query->where('courier_status', 'dispatched');
        } elseif ($request->status == 'shipped') {
            $query->where('status', $request->status)->where('courier_status', '!=', 'dispatched');
        } elseif (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->outlet_id)) {
            $query->where('outlet_id', $request->outlet_id);
            $filter['outlet_id'] = $request->outlet_id;
        }

        if (!empty($request->warehouse_id)) {
            $query->where('pickup_address_id', $request->warehouse_id);
            $filter['warehouse_id'] = $request->warehouse_id;
        }

        if (!empty($request->payment_mode)) {
            $query->where('payment_mode', $request->payment_mode);
            $filter['payment_mode'] = $request->payment_mode;
        }

        if (!empty($request->franchisee_id)) {
            $query->where('franchisee_id', $request->franchisee_id);
            $filter['franchisee_id'] = $request->franchisee_id;
        }

        if (!empty($request->courier)) {
            $courier = $request->courier;
            $query->where(function ($q) use ($courier) {
                $q->whereIn('courier', [ucfirst($courier), strtolower($courier), $courier])
                    ->orWhereIn('ship_courier', [ucfirst($courier), strtolower($courier), $courier]);
            });
        }

        if (!empty($request->d_date)) {
            $startdate = strtotime(trim($request->d_date) . " 00:00:00");
            $enddate = strtotime(trim($request->d_date) . " 23:59:59");
            $startDateTime = date('Y-m-d\TH:i:s', $startdate);
            $endDateTime = date('Y-m-d\TH:i:s', $enddate);
            $query->whereBetween('exp_del_date', [$startDateTime, $endDateTime])->where('status', 'delivered');
            $filter['d_date'] = $request->d_date;
        } else {
            if (!empty($request->date_range)) {
                list($startdate, $enddate) = explode('-', $request->date_range);
                $startdate = strtotime(trim($startdate) . " 00:00:00");
                $enddate = strtotime(trim($enddate) . " 23:59:59");
                $query->whereBetween('created', [$startdate, $enddate]);
                $filter['date_range'] = $request->date_range;
            }
        }

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');

        $data['orderlists'] = $query->userAccess()->orderBy('created', 'DESC')->paginate($perPage);
        $data['outlets'] = Outlet::userAccess()->get();
        $data['status'] = $request->status;
        $filter['courier'] = $request->courier;
        $data['addresses'] = PickupAddress::userAccess()->where('status', 1)->first();
        $data['pickup_location'] = PickupAddress::userAccess()->where('status', 1)->get();
        $data['franchisee'] = User::where('role', 'franchisee')->get();
        $data['filter'] = $filter;

        return view('retailer/shipment/index', $data);
    }

    public function create()
    {
        $data['addresses'] = PickupAddress::userAccess()->where('status', 1)->first();
        $data['outlet'] = Outlet::find(Auth::user()->outlet_id);
        $data['charge'] = ChargesModal::where('outlet_id', Auth::user()->outlet_id)->where('type', 'agreement')->where('agreement_type', 'cod')->first();
        return view('retailer/shipment/create', $data);
    }

    public function store(B2CShipmentValidation $request)
    {
        try {

            $risk_type = $request->risk_type;
            if (empty($risk_type)) {
                $outlet = Outlet::find(Auth::user()->outlet_id);
                $risk_type = $outlet->risk_type ?? 'owner_risk';
            }

            foreach ($request->invoices as $k => $invoice) {
                $invoiceAmt = $invoice['invoice_amount'] ?? 0;
                if ($invoiceAmt > 50000) {
                    $ewayBill = $invoice['eway_bill_no'] ?? '';
                    if (empty($ewayBill))
                        return response(['status' => false, 'validation' => ['invoices.' . $k . '.eway_bill_no' => 'Eway Bill No is Required.']]);
                }
            }
            $invoices = [];
            foreach ($request->invoices as $invoice) {
                $invoiceArr = $invoice;
                if (!empty($invoice['invoice_attachment'])) {
                    $file_name = singleFile($invoice['invoice_attachment'], 'shipment');
                    $attachment_url = asset('shipment/' . $file_name);
                    $original_name = $invoice['invoice_attachment']->getClientOriginalName();
                    $invoiceArr['invoice_attachment'] = $attachment_url;
                    $invoiceArr['attachment_name'] = $original_name;
                }
                $invoices[] = $invoiceArr;
            }

            $shipment = new Shipment();
            $shipment->pickup_address_id = $request->pickup_address_id;
            $shipment->rto_address_id = (!empty($request->rto_address_id) && empty($request->sameRto)) ? $request->rto_address_id : $request->pickup_address_id;
            $shipment->same_rto_address = !empty($request->sameRto) ? 1 : 0;

            $shipment->ref_no = $request->ref_no;
            // $shipment->courier             = $request->courier;
            $shipment->invoices = $invoices;
            $shipment->product_description = $request->product_description;
            $shipment->dimensions = $request->dimensions;
            $shipment->delivery = $request->delivery;
            $shipment->total_weight = $request->total_weight;
            $shipment->eway_bill = $request->eway_bill ? 1 : '';
            $shipment->parcel_value = $request->parcel_value;
            $shipment->retailer_id = Auth::user()->role == 'admin' || Auth::user()->isSupperAdmin() ? $request->retailer_id : Auth::user()->_id;
            $shipment->outlet_id = Auth::user()->role == 'admin' || Auth::user()->isSupperAdmin() ? $request->outlet_id : Auth::user()->outlet_id;
            $shipment->franchisee_id = Auth::user()->role == 'admin' || Auth::user()->isSupperAdmin() ? $request->franchisee_id : Auth::user()->franchisee_id;
            $shipment->cod = $request->cod;
            $shipment->payment_mode = $request->cod ?? 'prepaid';
            if ($request->cod)
                $shipment->cod_amount = (float) $request->cod_amount ?? '';

            $shipment->status = 'accepted';
            $shipment->risk_type = $risk_type;
            $shipment->parcel_weight = $request->parcel_weight;
            // if (!empty($request->external_shipment))
            //     $shipment->external_shipment = 1;

            if (!$shipment->save())
                return response(['status' => 'error', 'msg' => 'Shipment not Created!']);


            if ($shipment->payment_mode == 'cod') {

                $ship = Shipment::with(['Outlet'])->find($shipment->_id);
                $data = [
                    'event' => 'order_confirmation',
                    'shipment_id' => $ship->_id,
                    'order_id' => $ship->ref_no ?? '',
                    'tracking_link' => $ship->tracking_link ?? '',
                    'customer_phone' => $ship->delivery['phone'] ?? '',
                    'customer_name' => $ship->delivery['name'] ?? '',
                    'brand_name' => $ship->Outlet->outlet_name ?? '',
                ];
                Log::channel('whatsapp')->info('REquest', [$data]);
                $whatsapp = new Whatsapp();
                $whatsapp->sendMsg($data);
            }
            return response(['status' => 'success', 'msg' => 'Shipment Created Successfully!']);
        } catch (Exception $e) {

            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $data['order'] = Shipment::with(['Pickup', 'Rto'])->find($id);
        $retailer_id = $data['order']->retailer_id;
        $outlet_id = $data['order']->outlet_id;

        $data['addresses'] = PickupAddress::userAccess()->where('status', 1)->get();

        $data['outlet'] = Outlet::find($outlet_id);
        $data['charge'] = ChargesModal::where('outlet_id', $outlet_id)->where('type', 'agreement')->where('agreement_type', 'cod')->first();

        return view('retailer.shipment.edit', $data);
    }

    public function shipmentView($id)
    {
        $order = Shipment::find($id);
        $pickup_address = PickupAddress::find($order->pickup_address_id);
        return view('retailer.shipment.view', compact('order', 'pickup_address'));
    }

    public function update(B2CShipmentValidation $request, $id)
    {
        try {
            // Log::info('shipmetn b2c ,',[$request->all()]);
            $shipment = Shipment::find($id);

            $outlet_id = $shipment->outlet_id;
            $risk_type = $request->risk_type;
            if (empty($risk_type)) {
                $outlet = Outlet::find($outlet_id);
                $risk_type = $outlet->risk_type ?? 'owner_risk';
            }

            foreach ($request->invoices as $k => $invoice) {
                $invoiceAmt = $invoice['invoice_amount'] ?? 0;
                if ($invoiceAmt > 50000) {
                    $ewayBill = $invoice['eway_bill_no'] ?? '';
                    if (empty($ewayBill))
                        return response(['status' => false, 'validation' => ['invoices.' . $k . '.eway_bill_no' => 'Eway Bill No is Required.']]);
                }
            }

            $invoices = [];
            foreach ($request->invoices as $invoice) {
                $invoiceArr = $invoice;
                if (!empty($invoice['invoice_attachment'])) {
                    $file_name = singleFile($invoice['invoice_attachment'], 'shipment');
                    $attachment_url = asset('shipment/' . $file_name);
                    $original_name = $invoice['invoice_attachment']->getClientOriginalName();
                    $invoiceArr['invoice_attachment'] = $attachment_url;
                    $invoiceArr['attachment_name'] = $original_name;
                }
                $invoices[] = $invoiceArr;
            }


            $shipment->pickup_address_id = $request->pickup_address_id;
            $shipment->rto_address_id = (!empty($request->rto_address_id) && empty($request->sameRto)) ? $request->rto_address_id : $request->pickup_address_id;
            $shipment->same_rto_address = empty($request->sameRto) ? 1 : 0;

            $shipment->ref_no = $request->ref_no;
            // $shipment->courier             = $request->courier;
            $shipment->invoices = $invoices;
            $shipment->product_description = $request->product_description;
            $shipment->dimensions = $request->dimensions;
            $shipment->total_weight = $request->total_weight;
            $shipment->delivery = $request->delivery;
            $shipment->eway_bill = $request->eway_bill ? 1 : '';
            $shipment->parcel_value = $request->parcel_value;
            // $shipment->retailer_id         = Auth::user()->_id;
            // $shipment->outlet_id           = Auth::user()->outlet_id;
            $shipment->cod = $request->cod ?? 'prepaid';
            $shipment->payment_mode = $request->cod ?? 'prepaid';

            if ($request->cod)
                $shipment->cod_amount = (float) $request->cod_amount ?? '';

            $shipment->risk_type = $risk_type;
            $shipment->parcel_weight = $request->parcel_weight;
            // $shipment->external_shipment   = $request->external_shipment;
            // $shipment->status              = 'accepted';
            if (!$shipment->save())
                return response(['status' => 'error', 'msg' => 'Shipment not updated!']);

            return response(['status' => 'success', 'msg' => 'Shipment Updated Successfully!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

     public function label(Request $request)
    {
        $api = ApiList::whereIn('name', [$request->courier, ucfirst($request->courier), strtolower($request->courier)])->first();
        if (empty($api))
            abort('Invaliad Courier Name');

        $parentCourier = $api->parent_courier;
        $data['parentCourier'] = $parentCourier;
        $data['courier'] = $request->courier;

        $franchisee_id = $api->franchisee_id ?? '0';
        $data['franchisee'] =Franchisee::where('_id', $franchisee_id)->first();
       
        if ($request->courier == 'delhivery' || in_array($request->courier, config('global.bluedart')) || $request->courier == 'bluedart_surface' || $request->courier == 'bluedart_docx' || $request->courier == 'bluedart_apex' || in_array(strtolower($request->courier), config('global.intargos')) || in_array(strtolower($request->courier), ['parcelx']) || in_array(strtolower($request->courier), config('global.eshipz'))) {
            $dimensions_count = 0;
            $data['order'] = Shipment::with(['Pickup', 'Rto'])->where('_id', $request->shipment_id)->first();
            if (!empty($data['order'])) {
                if (count($data['order']->dimensions)) {
                    foreach ($data['order']->dimensions as $dimension) {
                        $dimensions_count = $dimensions_count + $dimension['box'];
                    }
                }
                $data['pickup_address'] = PickupAddress::find($data['order']->pickup_address_id);
            }
            $data['total_dimensions'] = ($dimensions_count != 0) ? $dimensions_count : 1;

            if ($request->courier == 'bluedart_surface' || $request->courier == 'bluedart_docx' || $request->courier == 'bluedart_apex' || in_array($request->courier, config('global.bluedart')) || in_array(strtolower($request->courier), config('global.eshipz'))) {
                return view('retailer/shipment/labelBlue', $data);
            } elseif (in_array(strtolower($request->courier), config('global.intargos'))) {
                // $intargos = new InTargos();
                // $res = $intargos->shippingLabel($data['order']->awb ?? '');
                // return redirect($res['url'] ?? '');
                $ids = explode(',', $request->shipment_id);
                $shipments = Shipment::with(['Pickup', 'Rto'])->whereIn('_id', $ids)->get();
                $data['shipments'] = $shipments;
                $data['type'] = 'intargos';
                return view('retailer/shipment/label', $data);
            } elseif (in_array(strtolower($request->courier), ['parcelx'])) {
                $parcelx = new Parcelx();
                $res = $parcelx->shippingLabel($data['order']->awb ?? '');

                return redirect($res['url'] ?? '');
            } else {
                return view('retailer/shipment/labelDoc', $data);
            }
        } elseif (in_array(strtolower($request->courier), config('global.delhiveryDomestic'))) {
            $ids = explode(',', $request->shipment_id);
            $shipments = Shipment::with(['Pickup', 'Rto'])->whereIn('_id', $ids)->get();
            $data['shipments'] = $shipments;
            return view('retailer/shipment/label', $data);
        } else {
            echo 'Issue in Label Generating.';
        }
    }


    public function bulkShipmentLabel(Request $request)
    {
        $courier = $request->courier;
        $api = ApiList::whereIn('name', [$courier, ucfirst($courier), strtolower($courier)])->first();
        if (empty($api))
            abort('Invaliad Courier Name');

        $parentCourier = $api->parent_courier;

        $ids = explode(',', $request->shipment_id);
        $shipments = Shipment::with(['Pickup', 'Rto'])->whereIn('_id', $ids)->whereNotIn('awb', ['', null])->whereNotIn('status', ['cancelled', 'fail', 'failed'])->orderBy('created', 'DESC')->get();

        $data['parentCourier'] = $parentCourier;
        $data['courier'] = $courier;
        $data['shipments'] = $shipments;

        if ($parentCourier == 'delhivery') {
            return view('retailer/shipment/bulkLabelDelhivery', $data);
        } elseif ($parentCourier == 'bluedart') {
            return view('retailer/shipment/bulkLabelBlue', $data);
        } else {
            return view('retailer/shipment/bulkLabel', $data);
        }
    }

    public function courierList(Request $request, $id)
    {
        try {
            $b2b = Shipment::find($id);

            $amount = 0;
            if (!empty($b2b->invoices)) {
                foreach ($b2b->invoices as $invoice) {
                    $amount += $invoice['invoice_amount'] ?? 0;
                }
            }
            $data['id'] = $id;
            $pickup = PickupAddress::find($b2b->pickup_address_id);

            // $data['from_zone_id']  =  $pickup->zone_id ?? '';
            // $data['to_zone_id']    =  $b2b->delivery['zone_id'] ?? '';
            // $data['from_zone_id']  =  getZoneId($pickup->pincode ?? '');
            // $data['to_zone_id']    =  getZoneId($b2b->delivery['pincode'] ?? '');

            $data['from_pincode'] = $pickup->pincode ?? '';
            $data['to_pincode'] = $b2b->delivery['pincode'] ?? '';

            $data['weight'] = $b2b->total_weight ?? 0;
            $data['parcel_value'] = $amount;
            $data['dimensions'] = $b2b->dimensions ?? array();
            $data['invoices'] = $b2b->invoices ?? array();
            $data['risk_type'] = $b2b->risk_type;
            $data['parcel_weight'] = $b2b->parcel_weight ?? 0;
            $data['cod_type'] = $b2b->cod;
            $data['cod_amount'] = $b2b->cod_amount ?? 0;
            $data['outlet_id'] = $b2b->outlet_id ?? '';
            $data['apis'] = ApiList::where('retailer_ids', 'all', [$b2b->retailer_id])->whereIn('status', [1, '1'])->orderBy('sort', 'ASC')->get(); //userAccess()
            // if (Auth::user()->role == 'admin')
                // $data['apis'] = ApiList::whereIn('status', [1, '1'])->orderBy('sort', 'ASC')->get();

            //changes for api and distance
            /*need to remove than comment form here*/
            $outlet = Outlet::select('b2c_charge_type', 'api_charge_per','hide_charges_breakup')->find($b2b->outlet_id);
            $data['hide_charges_breakup'] = $outlet->hide_charges_breakup ?? 0;
            // pr($outlet);
            $charge_type = $outlet->b2c_charge_type;

            if (!empty($charge_type) && $charge_type == 'api') {
                $data['charge_per'] = $outlet->api_charge_per;
                $data['mode'] = $b2b->shipment_type;
                $data['pickup_pincode'] = $pickup->pincode;
                $html = view('retailer.shipment.apiCharges', $data)->render();
            } elseif (!empty($charge_type) && $charge_type == 'distance') {

                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($pickup->pincode, $b2b->delivery['pincode'] ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    return response(['status' => true, 'html' => $res['message'] ?? '']);

                $data['distance'] = $res['distance'] ?? 0;
                $data['charge_type'] = 'distance';

                $html = view('retailer.shipment.api', $data)->render();
            } else {
                /*need to remove than comment form till*/

                //for backend
                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($pickup->pincode, $b2b->delivery['pincode'] ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    Log::info('Weight Distance api Response form shipment - ' . $b2b->ref_no, [$res['message'] ?? '']);

                $data['distance'] = $res['distance'] ?? 0;

                $data['charge_type'] = 'weight';
                
                $html = view('retailer.shipment.api', $data)->render();

                /*need to remoce than comment form here*/
            }
            /*need to remove than comment form till*/

            return response(['status' => true, 'html' => $html]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function shipOrderBkp(Request $request)
    {
        try {
            if (empty($request->courier))
                return response(['status' => false, 'msg' => 'Courier not Found.']);

            //this is only for buledart docs
            if ($request->courier == 'bluedart_docx') {
                $shipment = Shipment::find($request->order_id);
                $shipment->pickup_address_id = $request->warehouse_id;
                $shipment->save();
            }

            $grand_weight = $request->final_weight[$request->courier];

            $type = !empty($request->type[$request->courier]) ? 1 : 0;

            $shipOrderData = Shipment::find($request->order_id);

            $pickup = PickupAddress::find($shipOrderData->pickup_address_id);

            //start create warehouse if warehouse not created
            if (in_array(strtolower($request->courier), config('global.delhiveryDomestic')) || in_array(strtolower($request->courier), config('global.delhivery'))) {
                $warehouse = new Warehouse();
                $warehouseRes = $warehouse->DelhiveryWarehouse($shipOrderData->pickup_address_id, $request->courier);

                if (empty($warehouseRes['status']) || !$warehouseRes['status']) {
                    Log::info('Delhivery Warehouse creatation Response', [$warehouseRes]);
                    return response(['status' => false, 'msg' => $warehouseRes['msg'] ?? '']);
                } else if (!empty($warehouseRes['status']) && $warehouseRes['type'] == 'created') {
                    return response(['status' => false, 'type' => 'warehouse', 'msg' => 'Warehouse Created in Courier Panel, Please click again on Ship button (It is first time process)']);
                }
            } elseif (in_array(strtolower($request->courier), config('global.intargos'))) {
                $warehouse = new Warehouse();
                $warehouseRes = $warehouse->intargoWarehouse($shipOrderData->pickup_address_id, $request->courier);
                if (empty($warehouseRes['status']) || !$warehouseRes['status']) {
                    Log::info('Intargo Warehouse creatation Response', [$warehouseRes]);
                    return response(['status' => false, 'msg' => $warehouseRes['msg'] ?? '']);
                } else if (!empty($warehouseRes['status']) && $warehouseRes['type'] == 'created') {
                    return response(['status' => false, 'type' => 'warehouse', 'msg' => 'Warehouse Created in Courier Panel, Please click again on Ship button (It is first time process)']);
                }
            }
            //end create warehouse if warehouse not created

            $commission_amount = 0;
            //for distance and api
            /*need to remove than comment form here*/
            $outlet = Outlet::select('b2c_charge_type', 'api_charge_per')->find($shipOrderData->outlet_id);
            $charge_type = $outlet->b2c_charge_type;
            if (!empty($charge_type) && $charge_type == 'api') { //for api 
                $otherArray = [
                    'api_type' => $request->courier,
                    'mode' => $shipOrderData->shipment_type,
                    'o_pin' => $pickup->pincode,
                    'd_pin' => $shipOrderData->delivery['pincode'] ?? '',
                    'weight' => $grand_weight,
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


                $api = ApiList::select('_id')->whereIn('name', [ucfirst($request->courier), $request->courier])->first();
                $otherArray = [
                    'api_name' => $request->courier,
                    // 'from_zone_id' => $pickup->zone_id ?? '',
                    // 'to_zone_id'   => $shipOrderData->delivery['zone_id'] ?? '',
                    'from_zone_id' => getZoneId($pickup->pincode, $api->_id ?? ''),
                    'to_zone_id' => getZoneId($shipOrderData->delivery['pincode'], $api->_id ?? ''),
                    'type' => 'weight',
                    'pincode' => $shipOrderData->delivery['pincode'] ?? '',
                    'risk_type' => $shipOrderData->risk_type,
                    'invoices' => $shipOrderData->invoices
                ];




                /*need to remove than comment form here*/
                if ($charge_type == 'distance') {
                    $b2c_delhivery = new DelhiveryB2C();
                    $res = $b2c_delhivery->getDistance($pickup->pincode, $shipOrderData->delivery['pincode'] ?? '');
                    if (!empty($res['status']) && $res['status'] == 'failed')
                        return response(['status' => false, 'msg' => $res['message'] ?? '']);

                    $otherArray['distance'] = $res['distance'] ?? 0;
                    $otherArray['type'] = 'distance';
                } else {/*need to remove than comment form till*/
                    $b2c_delhivery = new DelhiveryB2C();
                    $res = $b2c_delhivery->getDistance($pickup->pincode, $shipOrderData->delivery['pincode'] ?? '');
                    if (!empty($res['status']) && $res['status'] == 'failed')
                        Log::info('Weight Distance api Response form shipment Ship Shipment - ' . $shipOrderData->ref_no, [$res['message'] ?? '']);

                    $otherArray['distance'] = $res['distance'] ?? 0;
                }


                $otherArray['cod_amount'] = $shipOrderData->cod_amount ?? 0;
                $charges = new B2CCharges();
                $calculateCharges = $charges->calculatedCharge($grand_weight, $shipOrderData->outlet_id, $otherArray);
                // pr($calculateCharges);
                $allCharges = $calculateCharges['allCharges'];
                $totalCharges = $calculateCharges['totalCharges'];
                $commission_amount = $calculateCharges['allCharges']['commission_amount'] ?? 0;
                $charge_type = $calculateCharges['charge_type'] ?? '';


                /* start check fsc, docket and cod charge is not set*/
                if (!empty($shipOrderData->cod_amount) && empty($allCharges['cod_charge']))
                    return response(['status' => false, 'msg' => 'COD Charge not set, Please Contact to Admin.']);

                if (empty($allCharges['docket_charge']))
                    return response(['status' => false, 'msg' => 'Docket Charge not set, Please Contact to Admin.']);

                if (empty($allCharges['fsc_charge']))
                    return response(['status' => false, 'msg' => 'FSC Charge not set, Please Contact to Admin.']);
                /*end check fsc, docket and cod charge is not set*/

                /*start docs charge calculation*/
                $sub_api = $request->sub_api;
                // echo $sub_api;die;
                if (!empty($sub_api) && in_array($sub_api, ['tdd', 'critical']) && ($request->courier == 'bluedart_docx' || $request->courier == 'bluedart_apex')) {

                    $weightGrm = (float) $grand_weight * 1000;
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
            if ($totalCharges < 0)
                return response(['status' => false, 'msg' => 'Something went wrong, Shipment not pushed!']);

            if (!checkWallet($shipOrderData->retailer_id, (int) $totalCharges))
                return response(['status' => false, 'msg' => 'You have not sufficent Amount!']);

            // pr($request->courier);die;
            switch (strtolower($request->courier)) {
                case 'delhivery_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_express');
                    break;
                case 'delhivery_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_surface');
                    break;
                case 'delhivery_without_oda':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_without_oda');
                    break;
                case 'bluedart_surface':
                    $delhivery = new BlueDart();
                    $res = $delhivery->shipOrder($request->order_id, 'surface');
                    break;
                case 'bluedart_apex':
                    $delhivery = new BlueDart();
                    $res = $delhivery->shipOrder($request->order_id, 'apex', $sub_api);
                    break;
                case 'bluedart_docx':
                    $delhivery = new BlueDart();
                    $res = $delhivery->shipOrder($request->order_id, 'docx', $sub_api);
                    break;
                case 'delhivery_0.5kg_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_0.5kg_express');
                    break;
                case 'delhivery_0.5kg_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_0.5kg_surface');
                    break;
                case 'delhivery_1kg_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_1kg_express');
                    break;
                case 'delhivery_1kg_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_1kg_surface');
                    break;
                case 'delhivery_5kg_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_5kg_express');
                    break;
                case 'delhivery_5kg_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_5kg_surface');
                    break;
                case 'delhivery_10kg_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_10kg_express');
                    break;
                case 'delhivery_10kg_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_10kg_surface');
                    break;
                case 'delhivery':
                    $delhivery = new Delhivery();
                    $res = $delhivery->shipOrder($request->order_id);
                    break;
                case 'sub-express':
                    $SubExpress = new SubExpress();
                    $res = $SubExpress->shipOrder($request->order_id);
                    break;
                case 'safe_express_air':
                    $safeExpress = new SafeExpress();
                    $res = $safeExpress->shipOrder($request->order_id, 'air');
                    break;
                case 'safe_express_surface':
                    $safeExpress = new SafeExpress();
                    $res = $safeExpress->shipOrder($request->order_id, 'surface');
                    break;
                case 'smartr_surface':
                    $smartr = new Smartr();
                    $res = $smartr->shipOrder($request->order_id, 'surface');
                    break;
                case 'smartr_air':
                    $smartr = new Smartr();
                    $res = $smartr->shipOrder($request->order_id, 'air');
                    break;
                case 'in_targos_delhivery_surface_0.5kg':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_delhivery_surface_0.5kg');
                    break;
                case 'in_targos_bluedart-dartplus':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_bluedart-dartplus');
                    break;
                case 'in_targos_dtdc_surface_0.5kg':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_surface_0.5kg');
                    break;
                case 'in_targos_dtdc_air_0.5kg':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_air_0.5kg');
                    break;
                case 'in_targos_ecomexpress_1kg':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_ecomexpress_1kg');
                    break;
                case 'in_targos_ecomexpress_0.5kg':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_ecomexpress_0.5kg');
                    break;

                case 'in_targos_dtdc_priority_0.5x':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_priority_0.5x');
                    break;
                case 'in_targos_dtdc_premium_0.5v':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_premium_0.5v');
                    break;
                case 'in_targos_dtdc_priority_5x':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_priority_5x');
                    break;
                case 'in_targos_dtdc_premium_5v':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_premium_5v');
                    break;
                case 'in_targos_dtdc_ground_xpress_3d':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_ground_xpress_3d');
                    break;
                case 'in_targos_dtdc_surface_10kg':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_surface_10kg');
                    break;
                case 'delhiveryrw':
                    $delhivery = new Delhivery();
                    $res = $delhivery->shipOrder($request->order_id, 'delhiveryrw');
                    break;
                case 'ecomm_express':
                    $ecomm = new Ecomm();
                    $res = $ecomm->shipOrder($request->order_id);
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

            $minimum_weight = getMinWeight(['outlet_id' => $shipOrderData->outlet_id, 'api' => $request->courier, 'from_zone_id' => $pickup->zone_id ?? '', 'to_zone_id' => $shipOrderData->delivery['zone_id'] ?? '']);
            $shipment_id = $request->order_id;
            $shipment = Shipment::find($shipment_id);
            if (!empty($sub_api))
                $shipment->sub_courier = $sub_api;

            $shipment->courier = $res['courier'] ?? '';
            $shipment->courier_status = $res['courier_status'] ?? '';

            if (!empty(config('global.b2cStatus')[$shipment->courier_status]))
                $shipment->status = config('global.b2cStatus')[$shipment->courier_status];

            $shipment->awb = $res['waybill'] ?? '';
            $shipment->message = $res['message'] ?? '';
            $shipment->response = $res['api'] ?? '';
            $shipment->job_id = $res['job_id'] ?? '';
            $shipment->sticker_url = $res['sticker_url'] ?? '';
            $shipment->label_url = $res['label_url'] ?? '';
            $shipment->pickup_req_id = $res['pickup_req_id'] ?? '';
            if (!empty($res['_id']))
                $shipment->sub_express_id = $res['_id'];
            $shipment->total_charges = $totalCharges;
            $shipment->final_weight = $grand_weight;
            $shipment->$minimum_weight = $minimum_weight ?? 0;
            $shipment->all_charges = $allCharges;
            $shipment->from_zone_id = $otherArray['from_zone_id'] ?? '';
            $shipment->to_zone_id = $otherArray['to_zone_id'] ?? '';
            $shipment->courier_id = $api->_id ?? '';
            $shipment->charge_type = $charge_type;

            if (!$shipment->save())
                return response(['status' => false, 'msg' => 'Shipment not updated']);

            if ($res['courier_status'] == 'fail' || $res['courier_status'] == 'failed')
                return response(['status' => false, 'msg' => $res['message']]);

            if (!spentTopupAmount($shipment->retailer_id, $totalCharges))
                return response(['status' => false, 'msg' => 'Something went wrong!']);

            /*start passbook debit functionality*/
            $para = [
                'retailer_id' => $shipment->retailer_id,
                'amount' => $totalCharges,
                'date' => $shipment->created,
                'fees' => 0,
                'type' => 'debit',
                'mode' => 'Shipment',
                'shipment_id' => $shipment_id,
                'remark' => 'Shipment Shiped',
            ];
            transferHistory($para);
            /*end passbook debit functionality*/

            $paymentPayload = [
                "amount" => $totalCharges,
                "currency" => "INR",
                "reference_id" => $shipment->ref_no,
                "description" => "Amount Debit by Shipment Shipped",
                "metadata" => "",
                "remarks" => [
                    "status" => 'Shipment Shipped',
                    "remark" => $shipment->message,
                    "shipment_id" => $shipment->_id,
                    "shipment_ref_no" => $shipment->ref_no
                ]
            ];
            $wallet = new Wallet();
            $result = $wallet->debitAmount($paymentPayload, $shipment->retailer_id);

            /*start staff commission functionality*/
            $staffCms = new Commission();
            $cmsRes = $staffCms->getStaffCommision($shipment->outlet_id, $commission_amount);
            if (!empty($cmsRes['staff_id'])) {
                $array = [
                    'staff_id' => $cmsRes['staff_id'] ?? '',
                    'amount' => $cmsRes['amount'] ?? '',
                    'shipment_id' => $shipment->_id,
                    'outlet_id' => $shipment->outlet_id,
                    'retailer_id' => $shipment->retailer_id,
                    'mode' => 'shipment_shipped'
                ];
                $staffCms->creditCms($array);
            }
            /*end staff commission functionality*/

            return response(['status' => $status, 'msg' => $msg]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function shipOrder(Request $request)
    {
        try {

            $parcelx = !empty($request->type[$request->courier]) ? 1 : 0;
            if ($parcelx) {
                $parcelxRes = $this->parcelxShip($request->all());

                return response(['status' => $parcelxRes['status'], 'msg' => $parcelxRes['msg']]);
            }

            $api = ApiList::whereIn('name', [ucfirst($request->courier), $request->courier])->first();
            if (empty($api))
                return response(['status' => false, 'msg' => 'Courier not Found.']);

            $parentCourier = $api->parent_courier;
            $api_id = $api->_id;
            //this is only for buledart docs
            if ($request->courier == 'bluedart_docx') {
                $shipment = Shipment::find($request->order_id);
                $shipment->pickup_address_id = $request->warehouse_id;
                $shipment->save();
            }

            $grand_weight = $request->final_weight[$request->courier];
            $shipOrderData = Shipment::find($request->order_id);

            $pickup = PickupAddress::find($shipOrderData->pickup_address_id);

            //start create warehouse if warehouse not created
            if (in_array(strtolower($parentCourier), config('global.delhiveryDomestic')) || in_array(strtolower($parentCourier), config('global.delhivery'))) {
                $warehouse = new Warehouse();
                $warehouseRes = $warehouse->DelhiveryWarehouse($shipOrderData->pickup_address_id, $request->courier);

                if (empty($warehouseRes['status']) || !$warehouseRes['status']) {
                    Log::info('Delhivery Warehouse creatation Response', [$warehouseRes]);
                    return response(['status' => false, 'msg' => $warehouseRes['msg'] ?? '']);
                } else if (!empty($warehouseRes['status']) && $warehouseRes['type'] == 'created') {
                    return response(['status' => false, 'type' => 'warehouse', 'msg' => 'Warehouse Created in Courier Panel, Please click again on Ship button (It is first time process)']);
                }
            } elseif (in_array(strtolower($request->courier), config('global.intargos'))) {
                $warehouse = new Warehouse();
                $warehouseRes = $warehouse->intargoWarehouse($shipOrderData->pickup_address_id, $request->courier);
                if (empty($warehouseRes['status']) || !$warehouseRes['status']) {
                    Log::info('Intargo Warehouse creatation Response', [$warehouseRes]);
                    return response(['status' => false, 'msg' => $warehouseRes['msg'] ?? '']);
                } else if (!empty($warehouseRes['status']) && $warehouseRes['type'] == 'created') {
                    return response(['status' => false, 'type' => 'warehouse', 'msg' => 'Warehouse Created in Courier Panel, Please click again on Ship button (It is first time process)']);
                }
            }
            //end create warehouse if warehouse not created

            $commission_amount = 0;
            //for distance and api
            /*need to remove than comment form here*/
            $outlet = Outlet::select('b2c_charge_type', 'api_charge_per')->find($shipOrderData->outlet_id);
            $charge_type = $outlet->b2c_charge_type;

            $otherArray = [
                'api_name' => $request->courier,
                'from_zone_id' => getZoneId($pickup->pincode, $api->_id ?? ''),
                'to_zone_id' => getZoneId($shipOrderData->delivery['pincode'], $api->_id ?? ''),
                'type' => 'weight',
                'pincode' => $shipOrderData->delivery['pincode'] ?? '',
                'risk_type' => $shipOrderData->risk_type,
                'invoices' => $shipOrderData->invoices
            ];

            /*need to remove than comment form here*/
            $b2c_delhivery = new DelhiveryB2C();
            $res = $b2c_delhivery->getDistance($pickup->pincode, $shipOrderData->delivery['pincode'] ?? '');

            if ($charge_type == 'distance') {
                if (!empty($res['status']) && $res['status'] == 'failed')
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                $otherArray['type'] = 'distance';
            } else {/*need to remove than comment form till*/
                if (!empty($res['status']) && $res['status'] == 'failed')
                    Log::info('Weight Distance api Response form shipment Ship Shipment - ' . $shipOrderData->ref_no, [$res['message'] ?? '']);
            }
            $otherArray['distance'] = $res['distance'] ?? 0;
            $otherArray['cod_amount'] = $shipOrderData->cod_amount ?? 0;

            $charges = new B2CCharges();
            $calculateCharges = $charges->calculatedCharge($grand_weight, $shipOrderData->outlet_id, $otherArray);
            // pr($calculateCharges);
            $allCharges = $calculateCharges['allCharges'];
            $totalCharges = $calculateCharges['totalCharges'];
            $commission_amount = $calculateCharges['allCharges']['commission_amount'] ?? 0;
            $charge_type = $calculateCharges['charge_type'] ?? '';

            /* start check fsc, docket and cod charge is not set*/
            if (!empty($shipOrderData->cod_amount) && empty($allCharges['cod_charge']))
                return response(['status' => false, 'msg' => 'COD Charge not set, Please Contact to Admin.']);

            // if (empty($allCharges['docket_charge']))
            //     return response(['status' => false, 'msg' => 'Docket Charge not set, Please Contact to Admin.']);

            // if (empty($allCharges['fsc_charge']))
            //     return response(['status' => false, 'msg' => 'FSC Charge not set, Please Contact to Admin.']);
            /*end check fsc, docket and cod charge is not set*/

            /*start docs charge calculation*/
            $sub_api = $request->sub_api;
            if (!empty($sub_api) && in_array($sub_api, ['tdd', 'critical'])) {

                $weightGrm = (float) $grand_weight * 1000;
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

            /*need to remove than comment form till*/
            if ($totalCharges < 0)
                return response(['status' => false, 'msg' => 'Something went wrong, Shipment not pushed!']);

            if (!checkWallet($shipOrderData->retailer_id, (int) $totalCharges))
                return response(['status' => false, 'msg' => 'You have not sufficent Amount!']);

            switch (strtolower($parentCourier)) {
                case 'delhivery':
                    $delhivery = new Delhivery($api_id);
                    $res = $delhivery->shipOrder($request->order_id);
                    break;
                case 'delhivery_small':
                    $delhivery = new DelhiveryB2C($api_id);
                    $res = $delhivery->shipOrder($request->order_id);
                    break;
                case 'bluedart':
                    $blue = new BlueDart($api_id);
                    $res = $blue->shipOrder($request->order_id, $sub_api);
                    break;
                case 'eshipz':
                    $bluedart = new EshipzBlueDart($api_id);
                    $res = $bluedart->shipOrder($request->order_id);
                    break;
                default:
                    $res = [];
                    break;
            }

            if (empty($res)) {
                switch (strtolower($request->courier)) {
                    // case 'bluedart_surface':
                    //     $delhivery = new BlueDart();
                    //     $res = $delhivery->shipOrder($request->order_id, 'surface');
                    //     break;
                    // case 'bluedart_apex':
                    //     $delhivery = new BlueDart();
                    //     $res = $delhivery->shipOrder($request->order_id, 'apex', $sub_api);
                    //     break;
                    // case 'bluedart_docx':
                    //     $delhivery = new BlueDart();
                    //     $res = $delhivery->shipOrder($request->order_id, 'docx', $sub_api);
                    //     break;
                    case 'in_targos_delhivery_surface_0.5kg':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_delhivery_surface_0.5kg');
                        break;
                    case 'in_targos_bluedart-dartplus':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_bluedart-dartplus');
                        break;
                    case 'in_targos_dtdc_surface_0.5kg':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_surface_0.5kg');
                        break;
                    case 'in_targos_dtdc_air_0.5kg':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_air_0.5kg');
                        break;
                    case 'in_targos_ecomexpress_1kg':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_ecomexpress_1kg');
                        break;
                    case 'in_targos_ecomexpress_0.5kg':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_ecomexpress_0.5kg');
                        break;
                    case 'in_targos_dtdc_priority_0.5x':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_priority_0.5x');
                        break;
                    case 'in_targos_dtdc_premium_0.5v':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_premium_0.5v');
                        break;
                    case 'in_targos_dtdc_priority_5x':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_priority_5x');
                        break;
                    case 'in_targos_dtdc_premium_5v':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_premium_5v');
                        break;
                    case 'in_targos_dtdc_ground_xpress_3d':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_ground_xpress_3d');
                        break;
                    case 'in_targos_dtdc_surface_10kg':
                        $smartr = new InTargos();
                        $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_surface_10kg');
                        break;
                    case 'ecomm_express':
                        $ecomm = new Ecomm();
                        $res = $ecomm->shipOrder($request->order_id);
                        break;
                    default:
                        $res = '';
                        break;
                }
            }

            $msg = 'Shipment pushed Successfully!';
            $status = true;
            Log::info('oDA Response-' . $parentCourier, [$res]);
            if ($res['courier_status'] == 'failed') {
                $msg = $res['message'];
                $status = false;
            }

            $minimum_weight = getMinWeight(['outlet_id' => $shipOrderData->outlet_id, 'api' => $request->courier, 'from_zone_id' => $pickup->zone_id ?? '', 'to_zone_id' => $shipOrderData->delivery['zone_id'] ?? '']);
            $shipment_id = $request->order_id;
            $shipment = Shipment::find($shipment_id);
            if (!empty($sub_api))
                $shipment->sub_courier = $sub_api;

            $shipment->courier = $res['courier'] ?? '';
            $shipment->courier_status = $res['courier_status'] ?? '';

            if (!empty(config('global.b2cStatus')[$shipment->courier_status]))
                $shipment->status = config('global.b2cStatus')[$shipment->courier_status];

            $shipment->awb = $res['waybill'] ?? '';
            $shipment->message = $res['message'] ?? '';
            $shipment->response = $res['api'] ?? '';
            $shipment->job_id = $res['job_id'] ?? '';
            $shipment->sticker_url = $res['sticker_url'] ?? '';
            $shipment->label_url = $res['label_url'] ?? '';
            $shipment->pickup_req_id = $res['pickup_req_id'] ?? '';
            $shipment->tracking_no = $res['tracking_no'] ?? '';
            $shipment->slug = $res['slug'] ?? '';
            $shipment->order_id = $res['order_id'] ?? '';
            if (!empty($res['_id']))
                $shipment->sub_express_id = $res['_id'];
            $shipment->total_charges = $totalCharges;
            $shipment->final_weight = $grand_weight;
            $shipment->minimum_weight = $minimum_weight ?? 0;
            $shipment->all_charges = $allCharges;
            $shipment->from_zone_id = $otherArray['from_zone_id'] ?? '';
            $shipment->to_zone_id = $otherArray['to_zone_id'] ?? '';
            $shipment->courier_id = $api->_id ?? '';
            $shipment->charge_type = $charge_type;

            if (!$shipment->save())
                return response(['status' => false, 'msg' => 'Shipment not updated']);

            if ($res['courier_status'] == 'fail' || $res['courier_status'] == 'failed')
                return response(['status' => false, 'msg' => $res['message']]);

            if (!spentTopupAmount($shipment->retailer_id, $totalCharges))
                return response(['status' => false, 'msg' => 'Something went wrong!']);

            /*start passbook debit functionality*/
            $para = [
                'retailer_id' => $shipment->retailer_id,
                'amount' => $totalCharges,
                'date' => $shipment->created,
                'fees' => 0,
                'type' => 'debit',
                'mode' => 'Shipment',
                'shipment_id' => $shipment_id,
                'remark' => 'Shipment Shipped',
            ];
            transferHistory($para);
            /*end passbook debit functionality*/

            $paymentPayload = [
                "amount" => $totalCharges,
                "currency" => "INR",
                "reference_id" => $shipment->ref_no,
                "description" => "Amount Debit by Shipment Shipped",
                "metadata" => "",
                "remarks" => [
                    "status" => 'Shipment Shipped',
                    "remark" => $shipment->message,
                    "shipment_id" => $shipment->_id,
                    "shipment_ref_no" => $shipment->ref_no
                ]
            ];
            $wallet = new Wallet();
            $result = $wallet->debitAmount($paymentPayload, $totalCharges->retailer_id);

            /*start staff commission functionality*/
            $staffCms = new Commission();
            $cmsRes = $staffCms->getStaffCommision($shipment->outlet_id, $commission_amount);
            if (!empty($cmsRes['staff_id'])) {
                $array = [
                    'staff_id' => $cmsRes['staff_id'] ?? '',
                    'amount' => $cmsRes['amount'] ?? '',
                    'shipment_id' => $shipment->_id,
                    'outlet_id' => $shipment->outlet_id,
                    'retailer_id' => $shipment->retailer_id,
                    'mode' => 'shipment_shipped'
                ];
                $staffCms->creditCms($array);
            }
            /*end staff commission functionality*/
            if(!empty($shipment->awb)){
                $shopify = new Shopify();
                $shopify->createFullFillment($shipment->_id);
            }
            return response(['status' => $status, 'msg' => $msg]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    private function parcelxShip($request)
    {
        $request = (object) $request;
        // $grand_weight = $request->final_weight[$request->courier] ?? 0;
        // $total_charge = $request->total_charge[$request->courier] ?? 0;
        $courier_code = $request->courier;
        $ship_courier = $request->ship_courier[$request->courier] ?? '';
        // $express_type = $request->express_type[$request->courier] ?? 'surface';
        $express_type = $request->px_type ?? 'surface';
        $total_charge = $request->px_charge ?? 0;
        $grand_weight = $request->px_weight ?? 0;

        if ($total_charge <= 0)
            return ['status' => false, 'msg' => 'Something went wrong, Charges is not applied.'];

        if ($grand_weight <= 0)
            return ['status' => false, 'msg' => 'Something went wrong, weight is not applied.'];


        $api = ApiList::where('name', 'parcelx')->first();
        $apicommission_per = $api->commission ?? 0;

        $shipOrderData = Shipment::find($request->order_id);

        $user = User::find($shipOrderData->retailer_id);
        $usercommission_per = $user->parcelx_commission ?? 0;

        $commission_per = !empty($usercommission_per) ? $usercommission_per : $apicommission_per;
        // $pickup        = PickupAddress::find($shipOrderData->pickup_address_id);

        //start create warehouse if warehouse not created
        $warehouse = new Warehouse();
        $warehouseRes = $warehouse->parcelx($shipOrderData->pickup_address_id);
        if (empty($warehouseRes['status']) || !$warehouseRes['status']) {
            Log::info('Parcelx Warehouse creatation Response', [$warehouseRes]);

            return ['status' => false, 'msg' => $warehouseRes['msg'] ?? ''];
        } else if (!empty($warehouseRes['status']) && $warehouseRes['type'] == 'created') {
            return ['status' => false, 'type' => 'warehouse', 'msg' => 'Warehouse Created in Courier Panel, Please click again on Ship button (It is first time process)'];
        }
        //end create warehouse if warehouse not created

        // $parcelx = new Parcelx();
        // $resData = $parcelx->calculator($request->order_id);
        // print_r($resData);die;

        $persantage_value = getPerValue($commission_per, $total_charge);
        $allCharges = ['base_charge' => $total_charge, 'commission_per_val' => $persantage_value, 'total_charges' => ($total_charge + $persantage_value)];
        $totalCharges = ($total_charge + $persantage_value);

        $commission_amount = 0;
        if ($totalCharges < 0)
            return ['status' => false, 'msg' => 'Something went wrong, Shipment not pushed!'];

        if (!checkWallet($shipOrderData->retailer_id, (int) $totalCharges))
            return ['status' => false, 'msg' => 'You have not sufficent Amount!'];

        $parcelx = new Parcelx();
        $res = $parcelx->shipOrder($request->order_id, $courier_code, $express_type);

        $msg = 'Shipment pushed Successfully!';
        $status = true;
        if ($res['courier_status'] == 'failed') {
            $msg = $res['message'];
            $status = false;
        }

        $minimum_weight = 0; //getMinWeight(['outlet_id' => $shipOrderData->outlet_id, 'api' => $request->courier, 'from_zone_id' => $pickup->zone_id ?? '', 'to_zone_id' => $shipOrderData->delivery['zone_id'] ?? '']);
        $shipment_id = $request->order_id;

        $shipment = Shipment::find($shipment_id);
        $shipment->courier = $res['courier'] ?? '';
        $shipment->courier_status = $res['courier_status'] ?? '';
        $shipment->ship_courier = 'px' . $ship_courier;
        $shipment->express_type = $express_type;

        if (!empty(config('global.b2cStatus')[$shipment->courier_status]))
            $shipment->status = config('global.b2cStatus')[$shipment->courier_status];

        $shipment->awb = $res['waybill'] ?? '';
        $shipment->message = $res['message'] ?? '';
        $shipment->response = $res['api'] ?? '';
        $shipment->job_id = $res['job_id'] ?? '';
        $shipment->lrn_no = $res['lrn_no'] ?? '';
        $shipment->sticker_url = $res['sticker_url'] ?? '';
        $shipment->label_url = $res['label_url'] ?? '';
        $shipment->pickup_req_id = $res['pickup_req_id'] ?? '';
        $shipment->total_charges = $totalCharges;
        $shipment->final_weight = $grand_weight;
        $shipment->minimum_weight = $minimum_weight ?? 0;
        $shipment->all_charges = $allCharges;
        $shipment->courier_id = $api->_id ?? '';
        $shipment->charge_type = 'courier_charge';

        if (!$shipment->save())
            return ['status' => false, 'msg' => 'Shipment not updated'];

        if ($res['courier_status'] == 'fail' || $res['courier_status'] == 'failed')
            return ['status' => false, 'msg' => $res['message']];

        if (!spentTopupAmount($shipment->retailer_id, $totalCharges))
            return ['status' => false, 'msg' => 'Something went wrong!'];

        /*start passbook debit functionality*/
        $para = [
            'retailer_id' => $shipment->retailer_id,
            'amount' => $totalCharges,
            'date' => $shipment->created,
            'fees' => 0,
            'type' => 'debit',
            'mode' => 'Shipment',
            'shipment_id' => $shipment_id,
            'remark' => 'Shipment Shipped',
        ];
        transferHistory($para);
        /*end passbook debit functionality*/

        $paymentPayload = [
            "amount" => $totalCharges,
            "currency" => "INR",
            "reference_id" => $shipment->ref_no,
            "description" => "Amount Debit by Shipment Shipped - parcelx",
            "metadata" => "",
            "remarks" => [
                "status" => 'Shipment Shipped',
                "remark" => $shipment->message,
                "shipment_id" => $shipment->_id,
                "shipment_ref_no" => $shipment->ref_no
            ]
        ];
        $wallet = new Wallet();
        $result = $wallet->debitAmount($paymentPayload, $shipment->retailer_id);


        /*start staff commission functionality*/
        $staffCms = new Commission();
        $cmsRes = $staffCms->getStaffCommision($shipment->outlet_id, $commission_amount);
        if (!empty($cmsRes['staff_id'])) {
            $array = [
                'staff_id' => $cmsRes['staff_id'] ?? '',
                'amount' => $cmsRes['amount'] ?? '',
                'shipment_id' => $shipment->_id,
                'outlet_id' => $shipment->outlet_id,
                'retailer_id' => $shipment->retailer_id,
                'mode' => 'shipment_shipped'
            ];
            $staffCms->creditCms($array);
        }
        /*end staff commission functionality*/

        if(!empty($shipment->awb)){
            $shopify = new Shopify();
            $shopify->createFullFillment($shipment->_id);
        }

        return ['status' => $status, 'msg' => $msg];
    }

    public function getpincode(Request $request)
    {
        // $request->pincode = $request->pincode;
        if (!empty($request->pincode)) {

            // $record = ZoneArea::whereIn('pincode', [(int)$request->pincode, "$request->pincode"])->get()

            $record = Pincode::with(['city', 'city.state'])->whereIn('pincode', [(int) $request->pincode, "$request->pincode"])->get()

                ->map(function ($record) {

                    $city = $record->city->city ?? '';
                    $state = $record->city->state->state ?? '';
                    return [
                        'value' => $record->pincode,
                        'label' => $record->pincode . '/' . $city . '/' . $state,
                        'city' => $record->city->city ?? '',
                        'area_name' => $record->city->city ?? '',
                        'state' => $record->city->state->state ?? '',
                        'dist' => $record->city->city ?? '',
                        'zone_id' => ''
                    ];

                    // return [
                    //     'value' => $record->pincode,
                    //     'label' => $record->pincode . '/' . $record->city . '/' . $record->area_name . '/' . $record->state,
                    //     'city'  =>  $record->city,
                    //     'area_name' =>  $record->area_name,
                    //     'state' =>  $record->state,
                    //     'dist' => $record->dist,
                    //     'zone_id' => $record->zone_id
                    // ];
                });

            return response($record);
        }

        return response([]);
    }

    public function getProduct(Request $request)
    {
        try {
            $b2c = Shipment::select('product_description')->where('product_description', 'LIKE', "%$request->name%")->get();
            $records = [];
            foreach ($b2c as $b) {
                $records[] = $b->product_description;
            }
            $new_array = array_unique($records);
            $array = [];
            foreach ($new_array as $a) {
                $array[] = ['label' => $a, 'value' => $a];
            }
            return response($array);
        } catch (Exception $e) {

            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function trackShipment(Request $request, $id)
    {
        // try {
        $ship = Shipment::with(['outlet'])->find($id);
        // pr($ship->toArray());
        if (empty($ship))
            return response(['status' => false, 'msg' => 'Something wrong, Please try again']);

        if (empty($ship->awb))
            return response(['status' => false, 'msg' => 'Something wrong, Awb not found.']);

        $res = ['status' => false, 'message' => 'Invalid Courier found.'];

        $courier_id = $ship->courier_id;
        $old_courier = $ship->courier;
        $api = ApiList::find($courier_id);
        $parentCourier = $api->parent_courier ?? '';

        if ($ship->courier == 'sub_express')
            $ship->courier = strtolower($ship->sub_express_courier);

        if (in_array($parentCourier, config('global.delhiveryDomestic'))) {
            $delhivery = new DelhiveryB2C($courier_id);
            $res = $delhivery->trackShipment($ship->awb, $ship->courier);
        } elseif (in_array($parentCourier, config('global.delhivery'))) {
            if (empty($ship->lrn))
                return response(['status' => 'error', 'msg' => 'Something wrong, LRN not found.']);

            $delhivery = new Delhivery($courier_id);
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

            $pod = $delhivery->downloadPOD($ship->lrn);
            $ship->pod_url = $pod['url'] ?? '';
        } elseif ($parentCourier == 'eshipz') {
            $eshipz = new EshipzBlueDart($courier_id);
            $res = $eshipz->track($ship->tracking_no);
        } elseif (in_array($ship->courier, config('global.bluedart'))) {
             $api = ApiList::whereIn('name',[$ship->courier,ucfirst($ship->courier),strtolower($ship->courier)])->first();
            $bluedart = new BlueDart($api->_id);
            $res = $bluedart->track($ship->awb);
        } elseif (in_array($ship->courier, config('global.smartr'))) {
            $smartr = new Smartr();
            $res = $smartr->track($ship->awb, $ship->courier);
        } elseif (in_array(strtolower($ship->courier), config('global.intargos'))) {
            $inTargos = new InTargos();
            $res = $inTargos->track($ship->awb);
        } elseif ($ship->courier == 'parcelx') {
            $parcelx = new Parcelx();
            $res = $parcelx->track($ship->awb);
        } else {
            return response(['status' => false, 'msg' => 'Courier not found']);
        }
        if (empty($res['status']))
            return response(['status' => false, 'msg' => $res['message']]);

        $ship->courier = $old_courier;

        $ship->courier_status = strtolower($res['status'] ?? '');
        $ship->message = $res['message'] ?? '';
        $ship->track_response = $res['api_res'] ?? [];
        $ship->exp_del_date = $res['exp_del_date'] ?? '';
        if (!empty($res['pod_url']))
            $ship->pod_url = $res['pod_url'];

        $ship->del_date = $res['del_date'] ?? '';

        $courier_status = strtolower(str_replace(' ', '_', $res['status']));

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
            return response(['status' => false, 'msg' => 'Track not Updated!']);


        /*start update subexpress shipment*/
        if (!empty($ship->sub_express_id)) {
            $subExpress = SubExpressModal::where('shipment_id', $ship->_id)->where('_id', $ship->sub_express_id)->first();
            $subExpress->courier_status = $ship->courier_status ?? '';
            $subExpress->est_delivery_date = $ship->est_delivery_date ?? '';
            $subExpress->message = $ship->message ?? '';
            $subExpress->track_response = $ship->track_response ?? array();
            $subExpress->status = $ship->status;
            $subExpress->save();
        }
        /*end update subexpress shipment*/

        if ($ship->courier_status == 'rto' && empty($ship->rto_charges)) {
            /*start passbook debit functionality*/
            if (empty($ship->outlet->rto_charge)) {
                $cod_charge = !empty($ship->all_charges['cod_charge']) ? $ship->all_charges['cod_charge'] : 0;
                $amount = $ship->total_charges - $cod_charge;

                spentTopupAmount($ship->retailer_id, $amount);
                $para = [
                    'retailer_id' => $ship->retailer_id,
                    'amount' => $amount,
                    'date' => $ship->created,
                    'fees' => 0,
                    'type' => 'debit',
                    'mode' => 'Shipment',
                    'shipment_id' => $ship->_id,
                    'remark' => 'Shipment Marked in RTO',
                ];
                transferHistory($para);
                /*end passbook debit functionality*/

                $paymentPayload = [
                    "amount" => $amount,
                    "currency" => "INR",
                    "reference_id" => $ship->ref_no,
                    "description" => "Amount Debit by Shipment Status RTO",
                    "metadata" => "",
                    "remarks" => [
                        "status" => 'Shipment Status RTO',
                        "remark" => $ship->message,
                        "shipment_id" => $ship->_id,
                        "shipment_ref_no" => $ship->ref_no
                    ]
                ];
                $wallet = new Wallet();
                $result = $wallet->debitAmount($paymentPayload, $ship->retailer_id);
            }


            $update = Shipment::find($ship->_id);
            $update->rto_charges = 1;
            $update->save();
        }

        //push data to webhook
        if (!empty($ship->source) && $ship->source == 'api') {
            $webhook = new Webhook();
            $webhook->trigger($ship->_id);
        }

        //trigger whatsapp Msg
        if (in_array($ship->status, ['shipped', 'delivered', 'rto', 'rto_delivered'])) {

            $event = match ($ship->status) {
                'shipped' => 'order_shipped',
                'delivered' => 'order_delivered',
                'rto_delivered', 'rto' => 'delivery_failed',
                default => '',
            };

            $data = [
                'event' => $event,
                'shipment_id' => $ship->_id,
                'customer_phone' => $ship->delivery['phone'] ?? '',
                'customer_name' => $ship->delivery['name'] ?? '',
                'business_name' => $ship->Outlet->outlet_name ?? '',
                'courier' => ucwords($parentCourier ?? ''),
                'tracking_number' => $ship->tracking_no ?? ''
            ];
            $whatsapp = new Whatsapp();
            $whatsapp->sendMsg($data);
        }

        return response(['status' => true, 'msg' => 'Status : ' . $res['status'], 'data' => $res['status']]);
        // } catch (Exception $e) {
        //     return response(['status' => false, 'msg' => $e->getMessage()]);
        // }
    }


    public function cancel($shipment_id)
    {
        try {

            $shipment = Shipment::find($shipment_id);

            Log::info('Shipment cancel Request', [$shipment->ref_no ?? '']);
            $courierStatus = strtolower(str_replace(' ', '_', $shipment->courier_status));
            if ($shipment->status == 'cancelled' && $courierStatus != 'not_picked') {
                Log::info('Shipment is Alreay Cancelled', [$shipment->ref_no ?? '']);
                return response(['status' => false, 'msg' => 'Shipment is Alreay Cancelled.']);
            }

            $role = Auth::user()->role;
            if ($shipment->status == 'accepted' && empty($shipment->awb)) {
                $shipment->status = config('global.b2cStatus.cancelled');
                $shipment->courier_status = config('global.b2cStatus.cancelled');
                $shipment->message = 'Shipment Cancelled By ' . ucwords($role);
                if ($shipment->save()) {
                    return response(['status' => 'success', 'msg' => 'Shipment cancelled successfully!']);
                }
            }

            $courier_id = $shipment->courier_id;
            $api = ApiList::find($courier_id);
            $parentCourier = $api->parent_courier;
            // $parentCourier = 'delhivery_0.5kg_surface';
            if (in_array(strtolower($parentCourier), config('global.delhivery'))) {
                $delhivery = new Delhivery($courier_id);
                $res = $delhivery->cancel($shipment->awb);
            } elseif (in_array(strtolower($parentCourier), config('global.delhiveryDomestic'))) {
                $delhiveryB2C = new DelhiveryB2C($courier_id);
                $res = $delhiveryB2C->cancelShipment($shipment->awb);
            } elseif (in_array(strtolower($shipment->courier), config('global.intargos'))) {
                $intargos = new InTargos();
                $res = $intargos->cancelShipment($shipment->awb);
            }

            // if (!empty($res) && $res['status'] == 'failed')
            // return $this->failRes($res['message'] ?? '');


            $shipment->status = config('global.b2cStatus.cancelled');
            $shipment->courier_status = config('global.b2cStatus.cancelled');
            $shipment->message = 'Shipment Cancelled By ' . ucwords($role);
            if (!$shipment->save())
                return response(['status' => 'error', 'msg' => 'Something weng wrong.']);

            if ($shipment->status == 'cancelled') {

                if (empty($shipment->amount_refunded)) {
                    //add topup amount in retailer wallet
                    addTopupAmount($shipment->retailer_id, $shipment->total_charges);

                    /*start passbook debit functionality*/
                    $para = [
                        'retailer_id' => $shipment->retailer_id,
                        'amount' => $shipment->total_charges,
                        'date' => time(),
                        'fees' => 0,
                        'type' => 'credit',
                        'shipment_id' => $shipment->_id,
                        'mode' => 'Shipment Cancelled',
                        'remark' => 'Mark shipment Status in Cancelled',
                    ];
                    transferHistory($para);
                    /*end passbook debit functionality*/

                    //amount Refunded Code
                    $ship = Shipment::find($shipment->_id);
                    $ship->amount_refunded = 1;
                    $ship->save();

                    /*start staff commission functionality*/
                    $staffCms = new Commission();
                    $cmsRes = $staffCms->getStaffCommision($shipment->outlet_id, $shipment->all_charges['commission_amount'] ?? 0);
                    if (!empty($cmsRes['staff_id'])) {
                        $array = [
                            'staff_id' => $cmsRes['staff_id'] ?? '',
                            'amount' => $cmsRes['amount'] ?? '',
                            'shipment_id' => $shipment->_id,
                            'outlet_id' => $shipment->outlet_id,
                            'retailer_id' => $shipment->retailer_id,
                            'mode' => 'shipment_cancelled'
                        ];
                        $staffCms->debitCms($array);
                    }
                    /*end staff commission functionality*/
                }

                //push data to webhook
                if (!empty($shipment->source) && $shipment->source == 'api') {
                    $webhook = new Webhook();
                    $webhook->trigger($shipment->_id);
                }
            }
            return response(['status' => 'success', 'msg' => 'Shipment cancelled successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function getCharges($id)
    {
        $order = Shipment::find($id);
        $data = '';
        if (!empty($order->all_charges) && (!empty($order->lrn) || !empty($order->awb))) {
            $charges = $order->all_charges;
            $total_weight = $charges['weight_charge']['weight'] ?? $charges['total_weight'];
            $_totalWeight = $total_weight > $order->minimum_weight ? $total_weight : $order->minimum_weight;
            $risk_type = is_array($charges['risk_charges']) ? $charges['risk_charges']['risk_type'] : $charges['risk_type'];
            $risk_charges = is_array($charges['risk_charges']) ? $charges['risk_charges']['amount'] : $charges['risk_charges'];
            $oda_charges = is_array($charges['oda_charges']) ? ($charges['oda_charges']['amount'] ?? 0) : $charges['oda_charges'];
            $data = '   <ul>
                            <li>Total Weight : ' . $_totalWeight . '</li>
                            <li>Total Weight Charge : ' . mSign($charges['weight_charge']['amount'] ?? $charges['weight_charge']) . '</li>
                            <li>Insurance Charges : ' . mSign($charges['insurance_charge']) . '</li>
                            <li>FSC Charges : ' . mSign($charges['fsc_charge']) . '</li>
                            <li>Docket Charges : ' . mSign($charges['docket_charge']) . '</li>
                            <li>Risk Type : ' . ucwords(str_replace('_', ' ', $risk_type)) . '</li>
                            <li>Risk Charges :' . mSign($risk_charges) . '</li>
                            <li>FM Charges : ' . mSign($charges['first_mile_charges']) . '</li>
                            <li>Handling Charges :' . mSign($charges['handling_charges']) . '</li>
                            <li>ODA Charges : ' . mSign($oda_charges) . '</li>
                            <li>GST Charges : ' . mSign($charges['gst_amount']) . '</li>
                            <li><span>Total Charges : ' . mSign($charges['total_charges']) . '</span></li>
                        </ul>';
        }
        echo json_encode(array('status' => true, 'html' => $data));
    }

    public function manifest(Request $request)
    {

        $shipment_ids = explode(',', $request->shipment_ids);

        $data['shipments'] = Shipment::whereIn('_id', $shipment_ids)->get();
        $outlet_id = $data['shipments'][0]->outlet_id ?? '';
        $data['outlet'] = Outlet::find($outlet_id);

        // $dompdf = new Dompdf();
        // $dompdf->loadHtml(View::make('retailer.b2c_shipment.manifest', $data)->render());
        // $dompdf->setPaper('A4');
        // $dompdf->render();

        // // Set the filename for the downloaded PDF
        // $filename = $data['outlet']->outlet_name . '_manifest' .rand(1111,9999);
        // // Stream the file for download
        // $dompdf->stream($filename, ['Attachment' => true]);

        return view('retailer.shipment.manifest', $data);
    }


    public function getPickupDetail($pickup_id)
    {
        try {
            $record = PickupAddress::find($pickup_id);
            if (!empty($record))
                return response(['status' => true, 'record' => $record]);
            return response(['status' => false, 'msg' => 'Pickup Address not found.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function getPickupAddress(Request $request)
    {
        $pincode = $request->pincode;

        $query = PickupAddress::userAccess()->where('status', 1);

        if (!empty($request->pickup_id))
            $query->where('_id', '!=', $request->pickup_id);

        if (!empty($pincode))
            $query->orWhere('pincode', 'like', '%' . $pincode . '%')->orWhere('warehouse_location', 'like', '%' . $pincode . '%')
                ->orWhere('code', 'like', '%' . $pincode . '%')
                ->orWhere('city', 'like', '%' . $pincode . '%')->orWhere('address_1', 'like', '%' . $pincode . '%')->orWhere('state', 'like', '%' . $pincode . '%');

        $record = $query->get()->map(function ($record) {
            return [
                'code' => $record->code,
                'value' => $record->code . ', ' . $record->warehouse_location,
                'label' => $record->pincode . '/' . $record->warehouse_location . '/' . $record->city,
                'city' => $record->city,
                'pincode' => $record->pincode,
                'state' => $record->state,
                'warehouse_location' => $record->warehouse_location,
                'address' => $record->address_1,
                //'pincode' =>  $record->pincode,
                'pickup_id' => $record->_id
            ];
        });
        return response($record);

        return response([]);
    }


    public function challen($id)
    {
        $shipment = Shipment::with(['outlet'])->find($id);
        $data['shipment'] = $shipment;
        if (empty($shipment->invoices[0]))
            return back();

        return view('retailer.shipment.delivery_challen', $data);

        $dompdf = new Dompdf();

        // $dompdf->loadHtml(View::make('retailer.shipment.challen', $data)->render());
        //  $dompdf->loadHtml(View::make('retailer.shipment.delivery_challen', $data)->render());
        $dompdf->setPaper('A4');
        $dompdf->render();
        // Set the filename for the downloaded PDF
        $filename = $shipment->outlet->outlet_name . '_' . $shipment->invoices[0]['invoice_no'];
        // Stream the file for download
        $dompdf->stream($filename, ['Attachment' => true]);
    }

    public function trackByJobId($job_id = false, $shipment_id)
    {
        try {
            if (!$job_id)
                return response(['status' => false, 'msg' => 'Job ID not found.']);

            $shipment = Shipment::find($shipment_id);
            $courier_id = $shipment->courier_id;

            $delhivery = new Delhivery($courier_id);
            $res = $delhivery->getResponseByJobId($job_id);
            if ($res['status'] == 'failed')
                return response(['status' => false, 'msg' => $res['message']]);


            $shipment->courier_status = $res['courier_status'] ?? '';
            $shipment->awb = $res['awb'] ?? '';
            $shipment->lrn = $res['lrn'] ?? '';
            $shipment->awbm = $res['awbm'] ?? '';
            $shipment->master_waybill = $res['master_waybill'] ?? '';
            $shipment->message = $res['message'] ?? '';
            $shipment->response = $res['response'] ?? '';

            if (!$shipment->save())
                return response(['status' => false, 'msg' => 'Awb no not fetched!']);

            /*start update subexpress shipment*/
            if (!empty($shipment->sub_express_id)) {
                $subExpress = SubExpressModal::where('shipment_id', $shipment->_id)->where('_id', $shipment->sub_express_id)->first();
                $subExpress->courier_status = $res['courier_status'] ?? '';
                $subExpress->awb = $res['awb'] ?? '';
                $subExpress->master_waybill = $res['master_waybill'] ?? ''; //for getting master waybill
                $subExpress->lrn = $res['lrn'] ?? '';
                $subExpress->awbm = $res['awbm'] ?? '';
                $subExpress->message = $res['message'] ?? '';
                $subExpress->response = $res['response'];
                $subExpress->save();
            }
            /*end update subexpress shipment*/

            //push data to webhook
            if (!empty($shipment->source) && $shipment->source == 'api') {
                $webhook = new Webhook();
                $webhook->trigger($shipment->_id);
            }

            if(!empty($shipment->awb)){
                $shopify = new Shopify();
                $shopify->createFullFillment($shipment->_id);
            }

            return response(['status' => true, 'msg' => 'Awb no fetched successfully!']);
        } catch (Exception $e) {

            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function downloadPOD($lrn_no = false)
    {
        try {
            if (!$lrn_no)
                return response(['status' => false, 'msg' => 'LRN No missing.']);

            $delhivery = new Delhivery();
            $res = $delhivery->downloadPOD($lrn_no);

            if (!empty($res['url']) && $res['status'] == 'success') {
                $shipment = Shipment::where('lrn', $lrn_no ?? '')->first();
                $shipment->pod_url = $res['url'] ?? '';
                $shipment->save();
                return response(['status' => true, 'msg' => $res['message'] ?? '', 'url' => $res['url'] ?? '']);
            } else {
                return response(['status' => false, 'msg' => $res['message'] ?? '']);
            }
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function NDRAction(Request $request)
    {
        try {
            $b2c = Shipment::where('awb', $request->awb)->first();
            $courier_id = $b2c->courier_id ?? '';

            $delhivery = new DelhiveryB2C($courier_id);
            $res = $delhivery->NDRAction($request->all(), $b2c->courier);

            if (!empty($res) && $res['status'] == 'failed') {
                return response(['status' => false, 'msg' => $res['message'] ?? '']);
            }

            $b2c->upl_id = $res['request_id'] ?? '';
            $b2c->ndr_msg = $res['message'] ?? '';
            $b2c->ndr_request = $res['ndr_request'] ?? '';
            if ($b2c->save())
                return response(['status' => true, 'msg' => $res['message'] ?? '']);

            return response(['status' => false, 'msg' => 'Something went wrong']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function trackHistory(Request $request)
    {
        //$awb = $request->pincode;
        // $request->id = '660d37a79235525ce7664e32';

        $data = Shipment::find($request->id);
        if ($data) {
            $courier_id = $data->courier_id;
            $api = ApiList::find($courier_id);
            $parentCourier = $api->parent_courier ?? '';

            switch (strtolower($parentCourier)) {
                case 'delhivery':
                    $delhivery = new Delhivery($courier_id);
                    $res = $delhivery->trackHistory($data->master_waybill ?? $data->awb);
                    $res_data = json_decode($res, true);
                    Log::info('Delhivery Api tracking history Response -' . $data->ref_no, [$res_data]);
                    if (isset($res_data['ShipmentData']) && !empty($res_data['ShipmentData'])) {
                        $html = self::responseTrackHistory($res_data['ShipmentData'][0]['Shipment']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res_data['Error'] ?? '']);
                    break;
            }

            switch (strtolower($data->courier)) {
                case 'delhivery_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_express');
                    break;
                case 'delhivery_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_surface');
                    break;
                case 'delhivery_0.5kg_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_0.5kg_express');
                    break;
                case 'delhivery_0.5kg_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_0.5kg_surface');
                    break;
                case 'delhivery_1kg_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_1kg_express');
                    break;
                case 'delhivery_1kg_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_1kg_surface');
                    break;
                case 'delhivery_5kg_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_5kg_express');
                    break;
                case 'delhivery_5kg_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_5kg_surface');
                    break;
                case 'delhivery_10kg_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_10kg_express');
                    break;
                case 'delhivery_10kg_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->trackShipment($data->awb, 'delhivery_10kg_surface');
                    break;
                case 'smartr_surface':
                    $smarter = new Smartr();
                    $res = $smarter->trackingHistory($data->awb, 'smartr_surface');
                    if ($res['status']) {
                        $html = View('retailer.shipment.tracking', ['tracking' => $res['tracking']])->render();
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'smartr_air':
                    $smarter = new Smartr();
                    $res = $smarter->trackingHistory($data->awb, 'smartr_air');
                    if ($res['status']) {
                        $html = View('retailer.shipment.tracking', ['tracking' => $res['tracking']])->render();
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;

                case 'in_targos_delhivery_surface_0.5kg':
                    $intargos = new InTargos();
                    $res = $intargos->trackHistory($data->awb);
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_bluedart-dartplus':
                    $intargos = new InTargos();
                    $res = $intargos->trackHistory($data->awb);
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_dtdc_surface_0.5kg':
                    $intargos = new InTargos();
                    $res = $intargos->trackHistory($data->awb);
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_dtdc_air_0.5kg':
                    $intargos = new InTargos();
                    $res = $intargos->trackHistory($data->awb);
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_ecomexpress_1kg':
                    $intargos = new InTargos();
                    $res = $intargos->trackHistory($data->awb);
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_ecomexpress_0.5kg':
                    $intargos = new InTargos();
                    $res = $intargos->trackHistory($data->awb);
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;


                case 'in_targos_dtdc_priority_0.5x':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_priority_0.5x');
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_dtdc_premium_0.5v':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_premium_0.5v');
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_dtdc_priority_5x':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_priority_5x');
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_dtdc_premium_5v':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_premium_5v');
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_dtdc_ground_xpress_3d':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_ground_xpress_3d');
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;
                case 'in_targos_dtdc_surface_10kg':
                    $smartr = new InTargos();
                    $res = $smartr->shipOrder($request->order_id, 'in_targos_dtdc_surface_10kg');
                    if ($res['status'] == 'success' && !empty($res['tracking'])) {
                        $html = $this->TrackHistoryPage($res['tracking']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
                    break;

                default:
                    $res['api_res']['error'] = 'Tracking Service comming soon for this courier - ' . $data->courier;
                    break;
            }

            if (isset($res['api_res']['ShipmentData']) && !empty($res['api_res']['ShipmentData'])) {
                $html = self::responseTrackHistory($res['api_res']['ShipmentData'][0]['Shipment']);
                return response(['status' => true, 'msg' => '', 'data' => $html]);
            }
            return response(['status' => false, 'msg' => $res['api_res']['error'] ?? '']);
        }
        return response(['status' => 'false', 'Shipment not found']);
    }


    private function responseTrackHistory($res_data)
    {
        $scan_data = array_reverse($res_data['Scans'], true);

        // pr($res_data);
        $table = '
        <div class="mb-2">
            <span><b>Pickup Date :</b> </span> <span>' . date('d M,Y h:i A', strtotime($res_data['PickUpDate'])) . '</span>
        </div>
        <div class="mb-2">
            <span><b>Pickup Destination :</b> </span> <span>' . $res_data['Destination'] . '</span>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Date Time</th>
                    <th>Status</th>
                    <th>Location</th>   
                    <th>Details</th>   
                </tr>
            </thead>
            <tbody>
        ';
        if (count($scan_data)) {
            foreach ($scan_data as $scan) {
                $scanDetail = $scan['ScanDetail'];
                $table .= '<tr>
                    <td>' . date('d M,Y h:i A', strtotime($scanDetail['ScanDateTime'])) . '</td>
                    <td>' . $scanDetail['Scan'] . '</td>
                    <td>' . str_replace('_', ' ', $scanDetail['ScannedLocation']) . '</td>
                    <td>' . $scanDetail['Instructions'] . '</td>
               </tr>';
            }
        }
        $table .= '</tbody>
            </table>
        ';
        return $table;
        // $shipment = $res_data[]
    }

    private function TrackHistoryPage($res_data)
    {
        $scan_data = array_reverse($res_data, true);

        $table = '
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Date Time</th>
                    <th>Status</th>
                    <th>Location</th>   
                    <th>Details</th>   
                </tr>
            </thead>
            <tbody>
        ';
        if (!empty($scan_data)) {
            foreach ($scan_data as $scan) {
                $table .= '<tr>
                    <td>' . date('d M,Y h:i A', strtotime($scan['DateandTime'])) . '</td>
                    <td>' . $scan['Status'] . '</td>
                    <td>' . str_replace('_', ' ', $scan['Location']) . '</td>
                    <td>' . $scan['Remark'] . '</td>
               </tr>';
            }
        }
        $table .= '</tbody>
            </table>';
        return $table;
    }


    public function preShipmentCheck()
    {
        $data['apis'] = ApiList::userAccess()->whereIn('status', [1, '1'])->orderBy('sort', 'ASC')->get();
        return view('retailer.shipment.pre_shipment_check', $data);
    }
    public function preShipmentCalculation(Request $request)
    {
        try {
            $to_pincode = $request->delivery_address;
            $from_pincode = $request->pickup_address;
            $invoices = $request->invoices;
            $risk_type = $request->risk_type;
            // pr($risk_type);
            // $api_id = $request->api_id;

            // $from_zone_id = '';
            // $fromZone = ZoneArea::select('zone_id')->where('pincode', (int)$from_pincode)->first();

            // if (!empty($fromZone))
            //     $from_zone_id = $fromZone->zone_id;

            // $to_zone_id = '';
            // $toZone = ZoneArea::select('zone_id', 'is_oda', 'hill_status', 'pincode')->where('pincode', (int)$to_pincode)->first();
            // if (!empty($toZone))
            //     $to_zone_id = $toZone->zone_id;

            // $amount = 0;
            // if (!empty($invoices)) {
            //     foreach ($invoices as $invoice) {
            //         $amount += $invoice['invoice_amount'] ?? 0;
            //     }
            // }
            // $data['from_zone_id'] = getZoneId($to_pincode, $api_id ?? '');
            // $data['to_zone_id']   = getZoneId($from_pincode, $api_id ?? '');
            $data['from_pincode'] = $from_pincode ?? '';
            $data['to_pincode'] = $to_pincode ?? '';
            // $data['to_pincode']    = $to_pincode;
            $data['parcel_value'] = 0;
            $data['dimensions'] = $request->dimensions ?? array();
            $data['invoices'] = $invoices ?? array();
            $data['risk_type'] = $risk_type;
            $data['parcel_weight'] = $request->parcel_weight;
            $data['cod_type'] = $request->cod;
            $data['cod_amount'] = $request->cod_amount ?? 0;
            $data['charge_type'] = 'weight';
            $data['outlet_id'] = Auth::user()->outlet_id;
            $data['apis'] = ApiList::userAccess()->whereIn('status', [1, '1'])->orderBy('sort', 'ASC')->get();


            $outlet = Outlet::select('b2c_charge_type', 'api_charge_per')->find(Auth::user()->outlet_id);
            // pr($outlet);
            $charge_type = $outlet->b2c_charge_type;

            if (!empty($charge_type) && $charge_type == 'api') {
                $data['charge_per'] = Auth::user()->api_charge_per;
                $data['mode'] = '';
                $data['pickup_pincode'] = $from_pincode;
                $html = view('retailer.shipment.apiCharges', $data)->render();
            } elseif (!empty($charge_type) && $charge_type == 'distance') {

                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($from_pincode, $to_pincode ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    return response(['status' => true, 'html' => $res['message'] ?? '']);

                $data['distance'] = $res['distance'] ?? 0;
                $data['charge_type'] = 'distance';

                $html = view('retailer.shipment.api', $data)->render();
            } else {

                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($from_pincode, $to_pincode ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    Log::info('Weight Distance api Response form shipment - calculator');

                $data['distance'] = $res['distance'] ?? 0;


                $html = view('retailer.shipment.api', $data)->render();
            }


            return response(['status' => true, 'html' => $html]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function getLrn(Request $request)
    {
        $para = $request->para;

        $shipments = Shipment::where('retailer_id', Auth::user()->_id)
            ->where('lrn', 'LIKE', "%$para%")
            // ->orWhere('awb', 'LIKE', "%$para%")
            ->get()
            ->map(function ($result) {
                return [
                    'id' => $result->id,
                    'value' => $result->lrn ?? $result->awb,
                ];
            });

        return response($shipments);
    }


    public function export(Request $request)
    {
        return Excel::download(new ShipmentExport($request->all()), 'shipments.csv');
    }

    public function receiptModal(Request $request, $shipment_id)
    {
        try {
            $record = ShipmentReceipt::where('shipment_id', $shipment_id)->first();
            return response(['status' => true, 'record' => $record]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
    public function saveReceiptAddress(Request $request)
    {
        try {
            $save = new ShipmentReceipt();
            if (!empty($request->receipt_id))
                $save = ShipmentReceipt::find($request->receipt_id);

            $save->shipment_id = $request->shipment_id;
            $save->name = $request->name;
            $save->phone = $request->phone;
            $save->address = $request->address;
            if ($save->save())
                return response(['status' => true, 'shipment_id' => $save->_id, 'msg' => 'Address updated Successfully!']);
            return response(['status' => false, 'msg' => 'Address not updated.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function generateReceipt($id)
    {
        $receipt = ShipmentReceipt::find($id);
        $data['order'] = Shipment::with(['Pickup', 'Rto'])->find($receipt->shipment_id);
        $data['receipt'] = $receipt;
        return view('retailer.shipment.receipt', $data);
    }



    public function couriers($id)
    {

        $shipment = Shipment::find($id);
        $apis = ApiList::where('retailer_ids', 'all', [$shipment->retailer_id])->whereIn('status', [1, '1'])->orderBy('sort', 'ASC')->get();

        $option = '';
        foreach ($apis as $api) {
            $option .= '<option value="' . $api->_id . '">' . ucwords(str_replace('_', ' ', $api->name)) . '</option>';
        }

        return response(['status' => true, 'html' => $option]);
    }

    public function updateAwb(Request $request)
    {
        $api = ApiList::find($request->courier_id);
        if (empty($api))
            return response(['status' => false, 'msg' => 'Invaliad Courier!']);

        $shipment = Shipment::find($request->_id);
        $pickup = PickupAddress::find($shipment->pickup_address_id);

        $total_vol_without_cft = 0;
        if (count($shipment->dimensions)) {
            foreach ($shipment->dimensions as $dimension) {
                $type = $shipment->dimensions[0]['type'] ?? '';
                $divide = ($type == 'cm') ? 27000 : 1728;
                $box = (int) $dimension['box'] ?? 0;
                $length = (float) $dimension['length'] ?? 0;
                $height = (float) $dimension['height'] ?? 0;
                $width = (float) $dimension['width'] ?? 0;
                // $total_vol_without_cft = $total_vol_without_cft + ((($length * $height * $width) / $divide) * $box);
                $total_vol_without_cft = $total_vol_without_cft + ((($length * $height * $width) * $box) / $divide);
            }
        }
        $from_zone_id = getZoneId($pickup->pincode, $api->_id ?? '');
        $to_zone_id = getZoneId($shipment->delivery['pincode'], $api->_id ?? '');
        $total_vol_with_cft = weightWitCft(['api' => $api->name, 'outlet_id' => $shipment->outlet_id, 'from_zone_id' => $from_zone_id, 'to_zone_id' => $to_zone_id, 'weight' => $total_vol_without_cft]);

        $total_w = $total_vol_with_cft;
        if ((float) $shipment->parcel_weight > (float) $total_vol_with_cft)
            $total_w = $shipment->parcel_weight;
        $grand_weight = $total_w;

        $commission_amount = 0;
        //for distance and api
        /*need to remove than comment form here*/
        $outlet = Outlet::select('b2c_charge_type', 'api_charge_per')->find($shipment->outlet_id);
        $charge_type = $outlet->b2c_charge_type;
        if (!empty($charge_type) && $charge_type == 'api') { //for api 
            $otherArray = [
                'api_type' => $request->courier,
                'mode' => $shipment->shipment_type,
                'o_pin' => $pickup->pincode,
                'd_pin' => $shipment->delivery['pincode'] ?? '',
                'weight' => $grand_weight,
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
                'api_name' => $api->name,
                'from_zone_id' => getZoneId($pickup->pincode, $api->_id ?? ''),
                'to_zone_id' => getZoneId($shipment->delivery['pincode'], $api->_id ?? ''),
                'type' => 'weight',
                'pincode' => $shipment->delivery['pincode'] ?? '',
                'risk_type' => $shipment->risk_type,
                'invoices' => $shipment->invoices
            ];

            /*need to remove than comment form here*/
            if ($charge_type == 'distance') {
                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($pickup->pincode, $shipment->delivery['pincode'] ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);

                $otherArray['distance'] = $res['distance'] ?? 0;
                $otherArray['type'] = 'distance';
            } else {/*need to remove than comment form till*/
                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($pickup->pincode, $shipment->delivery['pincode'] ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    Log::info('Weight Distance api Response form shipment Ship Shipment - ' . $shipment->ref_no, [$res['message'] ?? '']);

                $otherArray['distance'] = $res['distance'] ?? 0;
            }

            $otherArray['cod_amount'] = $shipment->cod_amount ?? 0;
            $charges = new B2CCharges();
            $calculateCharges = $charges->calculatedCharge($grand_weight, $shipment->outlet_id, $otherArray);
            // print_r($otherArray);
            // pr($calculateCharges);
            $allCharges = $calculateCharges['allCharges'];
            $totalCharges = $calculateCharges['totalCharges'];
            $commission_amount = $calculateCharges['allCharges']['commission_amount'] ?? 0;


            /* start check fsc, docket and cod charge is not set*/
            if (!empty($shipment->cod_amount) && empty($allCharges['cod_charge']))
                return response(['status' => false, 'msg' => 'COD Charge not set, Please Contact to Admin.']);

            if (empty($allCharges['docket_charge']))
                return response(['status' => false, 'msg' => 'Docket Charge not set, Please Contact to Admin.']);

            if (empty($allCharges['fsc_charge']))
                return response(['status' => false, 'msg' => 'FSC Charge not set, Please Contact to Admin.']);
            /*end check fsc, docket and cod charge is not set*/

            /*start docs charge calculation*/
            $sub_api = $request->sub_api;
            if (!empty($sub_api) && in_array($sub_api, ['tdd', 'critical']) && ($request->courier == 'bluedart_docx' || $request->courier == 'bluedart_apex')) {

                $weightGrm = (float) $grand_weight * 1000;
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
        if ($totalCharges < 0)
            return response(['status' => false, 'msg' => 'Something went wrong, Shipment not pushed!']);

        if (!checkWallet($shipment->retailer_id, (int) $totalCharges))
            return response(['status' => false, 'msg' => 'You have not sufficent Amount!']);

        $minimum_weight = getMinWeight(['outlet_id' => $shipment->outlet_id, 'api' => $api->name, 'from_zone_id' => $pickup->zone_id ?? '', 'to_zone_id' => $shipment->delivery['zone_id'] ?? '']);

        $shipment_id = $request->_id;
        $shipment = Shipment::find($shipment_id);
        // if (!empty($sub_api))
        //     $shipment->sub_courier         = $sub_api;

        $shipment->courier_id = $request->courier_id;
        $shipment->courier = $api->name;
        $shipment->awb = $request->awb;
        $shipment->lrn = $request->lrn;
        $shipment->status = $request->status;
        $shipment->courier_status = $request->status;
        $shipment->message = $request->message;
        $shipment->update_awb = 'manual';

        $shipment->total_charges = $totalCharges;
        $shipment->final_weight = $grand_weight;
        $shipment->$minimum_weight = $minimum_weight ?? 0;
        $shipment->all_charges = $allCharges;
        $shipment->from_zone_id = $otherArray['from_zone_id'] ?? '';
        $shipment->to_zone_id = $otherArray['to_zone_id'] ?? '';

        if (!$shipment->save())
            return response(['status' => false, 'msg' => 'AWB/LRN not updated.']);

        if (!spentTopupAmount($shipment->retailer_id, $totalCharges))
            return response(['status' => false, 'msg' => 'Something went wrong!']);

        /*start passbook debit functionality*/
        $para = [
            'retailer_id' => $shipment->retailer_id,
            'amount' => $totalCharges,
            'date' => $shipment->created,
            'fees' => 0,
            'type' => 'debit',
            'mode' => 'Shipment',
            'shipment_id' => $shipment_id,
            'remark' => 'Shipment Shiped',
        ];
        transferHistory($para);
        /*end passbook debit functionality*/

        $paymentPayload = [
            "amount" => $totalCharges,
            "currency" => "INR",
            "reference_id" => $shipment->ref_no,
            "description" => "Amount Debit by Shipment Manual AWB/LRN Update",
            "metadata" => "",
            "remarks" => [
                "status" => 'Manual AWB/LRN Update',
                "remark" => $shipment->message,
                "shipment_id" => $shipment->_id,
                "shipment_ref_no" => $shipment->ref_no
            ]
        ];
        $wallet = new Wallet();
        $result = $wallet->debitAmount($paymentPayload, $shipment->retailer_id);

        /*start staff commission functionality*/
        $staffCms = new Commission();
        $cmsRes = $staffCms->getStaffCommision($shipment->outlet_id, $commission_amount);
        if (!empty($cmsRes['staff_id'])) {
            $array = [
                'staff_id' => $cmsRes['staff_id'] ?? '',
                'amount' => $cmsRes['amount'] ?? '',
                'shipment_id' => $shipment->_id,
                'outlet_id' => $shipment->outlet_id,
                'retailer_id' => $shipment->retailer_id,
                'mode' => 'shipment_shipped'
            ];
            $staffCms->creditCms($array);
        }
        /*end staff commission functionality*/
        return response(['status' => true, 'msg' => 'Awb/LRN updated successfully!']);
    }

    public function cloneShipment($shipment_id)
    {
        $data['order'] = Shipment::with(['Pickup', 'Rto'])->find($shipment_id);
        $outlet_id = $data['order']->outlet_id;
        $data['outlet'] = Outlet::find($outlet_id);
        $data['charge'] = ChargesModal::where('outlet_id', $outlet_id)->where('type', 'agreement')->where('agreement_type', 'cod')->first();

        return view('retailer.shipment.clone_shipment', $data);
    }


    public function bulkImport(Request $request)
    {
        try {
            $import = new ShipmentImport($request->all());
            Excel::import($import, $request->file('file'));

            if (!empty($import->validation)) {
                $msg = '';
                foreach ($import->validation->getMessages() as $field => $messages) {
                    foreach ($messages as $message) {
                        // $msg[] =  [$field => $message];
                        $msg .= '<p>' . $message . '</pr>';
                    }
                }
                return response(['status' => false, 'type' => 'validation', 'msg' => $msg]);
            }
            if ($import->status) {
                return response(['status' => true, 'msg' => $import->status . ' Shipment Imported Successfully!']);
            } else {
                return response(['status' => false, 'msg' => ' Shipment not Imported!']);
            }
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function pincodeService()
    {
        $data['apiLists'] = ApiList::userAccess()->whereIn('status', [1, '1'])->orderBy('sort', 'ASC')->get();
        return view('retailer.shipment.pincode_service', $data);
    }
    public function getPincodeService(Request $request)
    {
        $pincode = $request->pincode;
        switch ($request->api_name) {
            case 'delhivery':
                $delhivery = new Delhivery();
                $res = $delhivery->serviceability($pincode);
                break;
            default:
                $res = ['status' => false];
                break;
        }

        if (!empty($res) && $res['status']) {
            return response(['status' => true, 'record' => $res]);
        } else {
            return response(['status' => false, 'record' => $res]);
        }
    }

   public function getParcelx($id)
    {
        try {
            if (Auth::user()->role == 'retailer') {
                $api = ApiList::where('retailer_ids', 'all', [Auth::user()->_id])->where('name', 'parcelx')->whereIn('status', [1, '1'])->first();  // userAccess()
                if (empty($api))
                    return response(['status' => false, 'msg' => 'ParcelX is not available for this retailer.']);
            } else {
                $api = ApiList::where('name', 'parcelx')->whereIn('status', [1, '1'])->first();
            }

            $shipment = Shipment::find($id);

            if (!empty($shipment->franchisee_id)) {
               return response(['status' => false, 'msg' => 'ParcelX is not available for franchisee shipments.']);
            }

            $dimensions = $shipment->dimensions;
            $parcelWeight = $shipment->parcel_weight;

            $lengthVal = 0;
            $heightVal = 0;
            $widthVal = 0;
            foreach ($shipment->dimensions as $piece => $dimension) {
                $type = $shipment->dimensions[0]['type'];
                $lengthVal += $type == 'inch' ? ((int) $dimension['length'] * 2.5) : (int) $dimension['length'];
                $heightVal += $type == 'inch' ? ((int) $dimension['height'] * 2.5) : (int) $dimension['height'];
                $widthVal += $type == 'inch' ? ((int) $dimension['width'] * 2.5) : (int) $dimension['width'];
            }
            $length[] = $lengthVal;
            $height[] = $heightVal;
            $width[] = $widthVal;

            $total_vol_without_cft = 0;
            foreach ($dimensions as $dimension) {
                $type = $dimensions[0]['type'] ?? '';
                $divide = $type == 'cm' ? 27000 : 1728;
                $box = (int) $dimension['box'] ?? 0;
                $length_ = (float) $dimension['length'] ?? 0;
                $height_ = (float) $dimension['height'] ?? 0;
                $width_ = (float) $dimension['width'] ?? 0;
                $total_vol_without_cft = $total_vol_without_cft + ($length_ * $height_ * $width_ * $box) / $divide;
            }
            $total_vol_with_cft = $total_vol_without_cft * 6;

            $total_w = $total_vol_with_cft;
            if ((float) $parcelWeight > (float) $total_vol_with_cft)
                $total_w = $parcelWeight;

            $total_w = number_format($total_w, 2, '.', '');

            $amount = (float) ($shipment->invoices[0]['invoice_amount'] ?? 0);
            $finalAmount = $amount > 0 ? $amount : '100';
            $payload = [
                'source_pincode' => $shipment->Pickup->pincode,
                'destination_pincode' => $shipment->delivery['pincode'],
                'cod_amount' => (int) $shipment->cod_amount ?? 0,
                'payment_mode' => strtolower($shipment->payment_mode) == 'prepaid' ? 'Prepaid' : 'COD',
                'invoice_amount' => $finalAmount,
                'courier_type' => '1',
                'shipment_width' => $width,
                'shipment_height' => $height,
                'shipment_length' => $length,
                'shipment_weight' => [$total_w]
            ];
            Log::info('ParcelX Weight', [$payload]);
            // print_r($payload);
            $types = ['surface', 'air'];
            $res = [];
            $parcelx = new Parcelx();
            foreach ($types as $typeD) {
                $payload['express_type'] = $typeD;
                $res = $parcelx->calculator($payload);
                $data[$typeD] = $res['records'] ?? array();
            }

            Log::info('ParcelX Weight Response', [$data]);
            if (!empty($res['status'])) {
                // $total_vol_without_cft = 0;
                // foreach ($dimensions as $dimension) {
                //     $type = $dimensions[0]['type'] ?? '';
                //     $divide = $type == 'cm' ? 27000 : 1728;
                //     $box    = (int) $dimension['box'] ?? 0;
                //     $length = (float) $dimension['length'] ?? 0;
                //     $height = (float) $dimension['height'] ?? 0;
                //     $width  = (float) $dimension['width'] ?? 0;
                //     $total_vol_without_cft = $total_vol_without_cft + ($length * $height * $width * $box) / $divide;
                // }
                // $total_vol_with_cft = $total_vol_without_cft * 7;

                // $total_w = $total_vol_with_cft;
                // if ((float) $parcelWeight > (float) $total_vol_with_cft)
                //     $total_w = $parcelWeight;

                $user = User::find($shipment->retailer_id);
                $commission_per = $user->parcelx_commission ?? 0;
                $data['records'] = $res['records'] ?? '';
                $data['commission_per'] = !empty($commission_per) ? (float) $commission_per : (float) ($api->commission ?? 0);
                $data['total_weight'] = $total_w;

                $html = view('retailer.shipment.parcelx', $data)->render();

                return response(['status' => true, 'html' => $html]);
            } else {
                return response(['status' => false, 'html' => '']);
            }
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function shpmentData($ref_no)
    {

        $shipment = Shipment::where('ref_no', $ref_no)->first();

        if (!empty($shipment)) {
            pr($shipment->toArray());
        }
        echo 'Not Found ';
    }
}
