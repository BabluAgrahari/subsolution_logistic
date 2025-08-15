<?php

namespace App\Http\Controllers\Retailer;

use App\Exports\ShipmentExport;
use App\Http\Controllers\Controller;
use App\Imports\DisputeShipmentImport;
use App\Libraries\Charges;
use App\Http\Validation\B2CShipmentValidation;
use App\Libraries\Couriers\Warehouse;
use App\Models\Api\SubExpress as SubExpressModal;

use App\Libraries\Couriers\SubExpress;
use App\Libraries\Staff\Commission;
use App\Models\ApiList;
use App\Models\Charges as ChargesModal;
use App\Models\Outlet;
use App\Models\StaffCommission;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use App\Models\ZoneArea;
use App\Libraries\Couriers\Delhivery;
use App\Libraries\Couriers\BlueDart;
use App\Models\Shipment;
use App\Models\PickupAddress;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrackB2bExportDelhivery;
use App\Libraries\B2CCharges;
use App\Libraries\Couriers\DelhiveryB2C;
use App\Models\ShipmentReceipt;

class DisputeShipmentController extends Controller
{
    public function index(Request $request)
    {
        $filter = array('start_date' => '', 'end_date' => '', 'lrn' => '', 'date_range' => '');

        $data['apiLists'] = ApiList::userAccess()->orderBy('sort', 'ASC')->get();

        $query = Shipment::query()->with(['Pickup', 'outlet'])->where('is_dispute', 1)->where('status', '!=', 'cancelled');

        // if ($request->status == 'ofd') {
        //     $query->where('courier_status', 'dispatched');
        // } elseif ($request->status == 'shipped') {
        //     $query->where('status', $request->status)->where('courier_status', '!=', 'dispatched');
        // } elseif (!empty($request->status)) {
        //     $query->where('status', $request->status);
        // }

        if (!empty($request->outlet_id)) {
            $query->where('outlet_id', $request->outlet_id);
            $filter['outlet_id'] = $request->outlet_id;
        }

        if (!empty($request->courier)) {
            $courier = $request->courier;
            $query->where(function ($q) use ($courier) {
                $q->whereIn('courier', [ucfirst($courier), strtolower($courier), $courier])
                    ->orWhereIn('ship_courier', [ucfirst($courier), strtolower($courier), $courier]);
            });
        }

        if (!empty($request->date_range)) {
            list($startdate, $enddate) = explode('-', $request->date_range);
            $startdate = strtotime(trim($startdate) . " 00:00:00");
            $enddate   = strtotime(trim($enddate) . " 23:59:59");
            $query->whereBetween('created', [$startdate, $enddate]);
            $filter['date_range'] = $request->date_range;
        }

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');

        $data['orderlists'] = $query->userAccess()->orderBy('created', 'DESC')->paginate($perPage);
        //    echo "<pre>"; print_r($data['orderlists']->toArray());die;
        $data['outlets'] = Outlet::userAccess()->get();
        $data['status'] = $request->status;
        $filter['courier'] = $request->courier;
        $data['filter'] =  $filter;

        return view('retailer/shipment/dispute_shipment', $data);
    }


    public function import(Request $request)
    {
        try {
            $import = new DisputeShipmentImport($request->all());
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
                return response(['status' => true, 'msg' => $import->status . 'Dispute Shipment Imported Successfully!']);
            } else {
                return response(['status' => false, 'msg' => ' Shipment not Imported!']);
            }
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function dismissShipment(Request $request)
    {
        try {
            $shipment_id = $request->shipment_id;
            $shipment = Shipment::find($shipment_id);
            $shipment->is_dispute = 0;
            if ($shipment->save())
                return response(['status' => true, 'msg' => 'Shipment Dismissed Successfully.']);

            return response(['status' => false, 'msg' => 'Something Went wrong shipment not dismissed']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
