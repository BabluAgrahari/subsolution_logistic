<?php

namespace App\Http\Controllers\Retailer;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Remittance;
use App\Models\Outlet;
use App\Models\PackageCharges;
use App\Models\State;
use App\Models\Pincode;
use App\Models\Zone;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ApiList;
use Illuminate\Support\Facades\Log;
use App\Models\PickupAddress;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        if (!empty($request->date_range)) {
            list($startdate, $enddate) = explode('-', $request->date_range);
            $start_date = strtotime(trim($startdate) . " 00:00:00");
            $end_date   = strtotime(trim($enddate) . " 23:59:59");
        } else {
            $end_date = time();
            $start_date = strtotime('-30 days', $end_date);
            $startdate = strtotime(trim(date('Y-m-d 00:00:00', $start_date)));
            $enddate = strtotime(trim(date('Y-m-d 23:59:59', $end_date)));
            $request->merge(['date_range' => date('m/d/Y', $start_date) . '-' . date('m/d/Y', $end_date)]);
        }
        $data['filter'] = $request->all();

        $couriers = ApiList::select('_id', 'name')->where('retailer_ids', 'all', [Auth::user()->_id])->orderBy('sort', 'ASC')->where('status', 1)->get();

        $data['couriers'] = $couriers;
        $courierLoad = [];
        $courierStatus = [];

        $api_ids = [];
        foreach ($couriers as $api) {
            $api_ids[] = $api->_id;
            // $courier = ucwords(str_replace('_', ' ', $api->name));
            $apiname = str_replace('in_targos', 'Int', $api->name);
            $courier = ucwords(str_replace('_', ' ', $apiname));

            $statusArr = [];
            $shipCount = 0;
            $finalWeight = 0;
            foreach (config('global.status') as $status) {
                $query = Shipment::whereIn('courier', [ucfirst($api->name), strtolower($api->name), $api->name]);
                $query->where('retailer_id', Auth::user()->_id);

                if ($status == 'ofd') {
                    $query->where('courier_status', 'dispatched');
                } elseif ($status == 'shipped') {
                    $query->where('status', $status)->where('courier_status', '!=', 'dispatched');
                } elseif ($status == 'pending') {
                    $query->whereIn('status', ['accepted', 'success', 'draft', 'pending']);
                } elseif ($status == 'cancelled') {
                    $query->whereIn('status', ['failed', 'fail', 'cancelled']);
                } elseif (!empty($status)) {
                    $query->where('status', $status);
                }

                $shipments = $query->whereBetween('created', [$start_date, $end_date])->get();
                foreach ($shipments as $shipment) {
                    $finalWeight += $shipment->final_weight ?? 0;
                }
                $shipmentCount  = $shipments->count();

                $statusArr[$status] = $shipmentCount;

                $shipCount += $shipmentCount;
            }

            $courierStatus[] = ['courier' => $courier, 'total' => $shipCount, 'statusArr' => $statusArr];
            $courierLoad[] = ['courier' => $courier, 'shipment' => $shipCount, 'weight' => $finalWeight];
        };
        $data['courierLoad'] = $courierLoad;
        $data['courierStatus'] = $courierStatus;


        $remittances = Remittance::where('outlet_id', Auth::user()->outlet_id)->whereBetween('created', [$start_date, $end_date])->get();
        $upCommingRemi = 0;
        $completedRemi = 0;
        foreach ($remittances as $remi) {
            if ($remi->status == 'pending') {
                $upCommingRemi += $remi->amount;
            } elseif ($remi->status == 'completed') {
                $completedRemi += $remi->amount;
            }
        }
        $data['completedRemi'] = $completedRemi;
        $data['upCommingRemi'] = $upCommingRemi;


        /*start zone wire courier*/
        // $outlet = Outlet::select('package_ids')->where('_id', Auth::user()->outlet_id)->first();
        // $package_ids = $outlet->package_ids ?? array();
        // $packageCharges = PackageCharges::with(['ToZone'])->whereIn('package_id', $package_ids)->whereIn('api_id', $api_ids ?? array())->get();
        // $zoneShipment = [];
        // foreach ($packageCharges as $charge) {
        //     $pincodes = Pincode::select('pincode')->whereIn('city_id', array_unique($charge->ToZone->city_ids ?? array()))->get();
        //     $pincode = [];
        //     foreach ($pincodes as $pin) {
        //         $pincode[] = (string)$pin->pincode ?? 0;
        //     }
        //     $shipmentDataCount = Shipment::whereIn('delivery.pincode', array_unique($pincode))->where('retailer_id', Auth::user()->_id)->whereBetween('created', [$start_date, $end_date])->count();
        //     $zoneShipment[$charge->ToZone->name] = ['zone' => $charge->ToZone->name, 'shipment' => $shipmentDataCount];
        // }
        // $data['zoneShipment'] = $zoneShipment;
        /*end zone wire courier*/


        /*start state wise shipment*/
        $stateShipment = [];
        $states = State::get();
        foreach ($states as $state) {
            $pincodes = Pincode::select('pincode')->where('state_id', $state->_id)->get();
            if ($pincodes->isNotEmpty()) {
                $pincode = [];
                foreach ($pincodes as $pin) {
                    $pincode[] = (string)$pin->pincode ?? 0;
                }
                $shipmentDataCount = Shipment::whereIn('delivery.pincode', array_unique($pincode))->whereBetween('created', [$start_date, $end_date])->where('retailer_id', Auth::user()->_id)->count();
                if ($shipmentDataCount > 0)
                    $stateShipment[] = ['state' => $state->state, 'shipment' => $shipmentDataCount];
            }
        }
        $data['stateShipment'] = $stateShipment;
        /*end state wise shipment*/

        $data['allShipment']  = Shipment::where('retailer_id', Auth::user()->_id)->whereBetween('created', [$start_date, $end_date])->count();
        $data['allPending']   = Shipment::whereIn('status', ['accepted', 'success', 'draft', 'pending'])->where('retailer_id', Auth::user()->_id)->whereBetween('created', [$start_date, $end_date])->count();
        $data['allInTransit'] = Shipment::where('status', 'in_transit')->where('retailer_id', Auth::user()->_id)->whereBetween('created', [$start_date, $end_date])->count();
        $data['allDelivered'] = Shipment::where('status', 'delivered')->where('retailer_id', Auth::user()->_id)->whereBetween('created', [$start_date, $end_date])->count();
        $data['allRto']       = Shipment::where('status', 'rto')->where('retailer_id', Auth::user()->_id)->whereBetween('created', [$start_date, $end_date])->count();
        $data['allNdr']       = Shipment::where('status', 'ndr')->where('retailer_id', Auth::user()->_id)->whereBetween('created', [$start_date, $end_date])->count();





        $query = Shipment::with('Pickup')->where('status', 'accepted')->whereNull('awb');
        $data['lists'] = $query->where('retailer_id', Auth::user()->_id)->orderBy('created', 'DESC')->limit(10)->get();
        $data['status'] = $request->status;


        $data['disputeShipments'] = Shipment::query()->with(['Pickup', 'outlet'])->where('is_dispute', 1)->where('status', '!=', 'cancelled')->userAccess()->orderBy('created', 'DESC')->get();

        return view('retailer.dashboard', $data);
    }


    public function courierWiseState(Request $request)
    {

        if (!empty($request->date_range)) {
            list($startdate, $enddate) = explode('-', $request->date_range);
            $start_date = strtotime(trim($startdate) . " 00:00:00");
            $end_date   = strtotime(trim($enddate) . " 23:59:59");
        } else {
            $end_date = time();
            $start_date = strtotime('-30 days', $end_date);
            $startdate = strtotime(trim(date('Y-m-d 00:00:00', $start_date)));
            $enddate = strtotime(trim(date('Y-m-d 23:59:59', $end_date)));
            $request->merge(['date_range' => date('m/d/Y', $start_date) . '-' . date('m/d/Y', $end_date)]);
        }

        // $stateShipment = [];
        $stateData = [];
        $shipmentData = [];
        $weight = [];
        $states = State::get();
        foreach ($states as $state) {
            $pincodes = Pincode::select('pincode')->where('state_id', $state->_id)->get();
            if ($pincodes->isNotEmpty()) {
                $pincode = [];
                foreach ($pincodes as $pin) {
                    $pincode[] = (string)$pin->pincode ?? 0;
                }
                $shipments = Shipment::whereIn('delivery.pincode', array_unique($pincode))->whereIn('courier', [ucfirst($request->courier), strtolower($request->courier), $request->courier])
                    ->where('retailer_id', Auth::user()->_id)
                    ->whereBetween('created', [$start_date, $end_date])->get();

                $finalWeight = 0;
                foreach ($shipments as $shipment) {
                    $finalWeight += $shipment->final_weight ?? 0;
                }
                $shipmentDataCount = $shipments->count();
                if ($shipmentDataCount > 0) {
                    $stateData[] = $state->state;
                    $shipmentData[] = $shipmentDataCount;
                    $weight[] =  $finalWeight;
                    // $stateShipment[] = ['state' => $state->state, 'shipment' => $shipmentDataCount];
                }
            }
        }
        return response(['status' => true, 'weight' => $weight, 'state' => $stateData, 'shipment' => $shipmentData]);
        // $data['stateShipment'] = $stateShipment;
    }
}
