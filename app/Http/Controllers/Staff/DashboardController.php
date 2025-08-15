<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Api\ECollection;
use App\Models\Api\OfflinePayoutApi;
use App\Models\PaymentMode\BankAccount;
use App\Models\PaymentMode\Upi;
use App\Models\Remittance;
use App\Models\Topup;

use App\Models\ApiList;
use App\Models\Shipment;
use App\Models\Pincode;
use App\Models\State;
use App\Models\Outlet;
use App\Models\User;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $data['total_outlet'] = Outlet::userAccess()->count();

        $couriers = ApiList::select('_id', 'name')->userAccess()->orderBy('sort', 'ASC')->where('status', 1)->get();
        $data['couriers'] = $couriers;

        // $courierName = $request->courier;
        // if (empty($request->courier)) {
        //     $courierName = $couriers[0]->name ?? 0;
        // }

        $outlet_ids = Auth::user()->outlet_ids ?? array();
        $courierLoad = [];
        $courierStatus = [];

        foreach ($couriers as $api) {
            $courier = ucwords(str_replace('_', ' ', $api->name));

            $statusArr = [];
            $shipCount = 0;
            $finalWeight = 0;

            foreach (config('global.status') as $status) {
                $query = Shipment::select('final_weight', 'status', 'courier', '_id')->whereIn('courier', [ucfirst($api->name), strtolower($api->name), $api->name]);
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
                $shipments = $query->whereBetween('created', [$start_date, $end_date])->whereIn('outlet_id', $outlet_ids)->get();
                foreach ($shipments as $shipment) {
                    $finalWeight += $shipment->final_weight ?? 0;
                }
                $shipmentCount  = $shipments->count();

                $statusArr[$status] = $shipmentCount;

                $shipCount += $shipmentCount;
            }

            $courierStatus[] = ['courier' => $courier, 'total' => $shipCount, 'statusArr' => $statusArr];
            $courierLoad[] = ['courier' => $courier, 'shipment' => $shipCount, 'weight' => number_format((float)$finalWeight,2)];
        };
        $data['courierLoad'] = $courierLoad;
        $data['courierStatus'] = $courierStatus;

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
                $shipmentDataCount = Shipment::whereIn('delivery.pincode', array_unique($pincode))->whereIn('outlet_id', $outlet_ids)->whereBetween('created', [$start_date, $end_date])->count();
                if ($shipmentDataCount > 0)
                    $stateShipment[] = ['state' => $state->state, 'shipment' => $shipmentDataCount];
            }
        }
        $data['stateShipment'] = $stateShipment;
        /*end state wise shipment*/


        $data['allShipment']  = Shipment::whereBetween('created', [$start_date, $end_date])->whereIn('outlet_id', $outlet_ids)->count();
        $data['allPending']   = Shipment::whereIn('status', ['accepted', 'success', 'draft', 'pending'])->whereBetween('created', [$start_date, $end_date])->whereIn('outlet_id', $outlet_ids)->count();
        $data['allInTransit'] = Shipment::where('status', 'in_transit')->whereBetween('created', [$start_date, $end_date])->whereIn('outlet_id', $outlet_ids)->count();
        $data['allDelivered'] = Shipment::where('status', 'delivered')->whereBetween('created', [$start_date, $end_date])->whereIn('outlet_id', $outlet_ids)->count();
        $data['allRto']       = Shipment::where('status', 'rto')->whereBetween('created', [$start_date, $end_date])->whereIn('outlet_id', $outlet_ids)->count();
        $data['allNdr']       = Shipment::where('status', 'ndr')->whereBetween('created', [$start_date, $end_date])->whereIn('outlet_id', $outlet_ids)->count();

        return view('staff.dashboard', $data);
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
                $shipments = Shipment::userAccess()->whereIn('delivery.pincode', array_unique($pincode))->whereIn('courier', [ucfirst($request->courier), strtolower($request->courier), $request->courier])->whereBetween('created', [$start_date, $end_date])->get();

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
