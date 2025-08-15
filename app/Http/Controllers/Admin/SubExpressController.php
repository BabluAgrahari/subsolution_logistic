<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Libraries\Couriers\Trackon;
use App\Libraries\Couriers\BlueDart;
use App\Libraries\Couriers\Trackon2;
use App\Libraries\Couriers\Delhivery;
use App\Libraries\Couriers\DelhiveryB2C;
use App\Models\ApiList;
use App\Models\B2Boutlet;
use App\Models\Outlet;
use App\Models\Api\SubExpress;
use App\Models\Api\OfflinePayoutApi;
use App\Models\PaymentMode\BankAccount;
use App\Models\PaymentMode\Upi;
use App\Models\Shipment;
use App\Models\Transaction;
use App\Models\PickupAddress;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ZoneArea;
use App\Models\User;

class SubExpressController extends Controller
{

    public function index(Request $request)
    {
        $query = SubExpress::with(['subexpress']);

        if (!empty($request->status) && $request->status == 'pending') {
            $query->whereNull('status')->where('status', 'accepted');
        } elseif (!empty($request->status)) {
            $query->where('courier_status', $request->status);
        }

        if (!empty($request->ref_id))
            $query->where('ref_no', $request->ref_id);

        if (!empty($request->box_remarks))
            $query->where('box_remarks', 'LIKE', "%$request->box_remarks%");

        if (!empty($request->name)) {

            $name = $request->name;

            $query =  $query->whereHas('subexpress', function ($query) use ($name) {

                $query->where('full_name', 'LIKE', '%' . $name . '%');
            });
        }

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $data['orderlists'] = $query->dateRange($request->date_range)->orderBy('created', 'DESC')->latest()->paginate($perPage);

        $data['pickuplocation'] = PickupAddress::get();

        $data['api'] = ApiList::get();

        $request->request->remove('page');
        $request->request->remove('perPage');
        $data['status'] = $request->status;
        $data['filter']  = $request->all();


        return view('admin.subexpress.index', $data);
    }

    public function manualShip(Request $request)
    {
        try {
            $save = SubExpress::find($request->_id);
            if (strtolower($request->courier) == 'delhivery') {
                $save->lrn = $request->awb_no;
            }
            $save->awb = $request->awb_no;
            $save->courier = strtolower($request->courier ?? 'manual');
            $save->courier_status = $request->status;
            $save->status = $request->status;
            $save->message = $request->remarks;
            // $save->courier = 'manual';
            if (!$save->save())
                return response(['status' => false, 'msg' => 'AWB/Status not updated']);

            $shipment = Shipment::find($save->shipment_id);
            if (strtolower($request->courier) == 'delhivery') {
                $shipment->lrn = $request->awb_no;
            }
            $shipment->awb = $request->awb_no;
            $shipment->sub_express_courier = strtolower($request->courier);
            $shipment->courier_status = $request->status;
            $shipment->status = $request->status;
            $shipment->message = $request->remarks;
            if ($shipment->save())
                return response(['status' => true, 'msg' => 'AWB/Status updated Successfully!']);

            return response(['status' => false, 'msg' => 'Something went wrong, not updated!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function courierList(Request $request, $id)
    {
        try {
            $b2b =  SubExpress::where('shipment_id', $id)->first();

            $query = ApiList::query();

            if ($b2b->type == 'b2b')
                $query->whereNull('type');

            $data['apis'] = $query->orderBy('sort', 'ASC')->get();

            $html = view('admin.subexpress.api', $data)->render();

            return response(['status' => true, 'html' => $html]);
        } catch (Exception $e) {

            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function ship(Request $request)
    {
        try {
            $sub_api = 'normal';
            if (empty($request->courier))
                return response(['status' => false, 'msg' => 'Courier not Found.']);

            switch (strtolower($request->courier)) {
                case 'delhivery_express':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_express');
                    break;
                case 'delhivery_surface':
                    $delhivery = new DelhiveryB2C();
                    $res = $delhivery->shipOrder($request->order_id, 'delhivery_surface');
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

            $shipment_id = $request->order_id;
            $sub = SubExpress::where('shipment_id', $shipment_id)->first();

            $sub->courier             = $res['courier'] ?? '';
            $sub->courier_status      = $res['courier_status'] ?? '';
            $sub->job_id              = $res['job_id'] ?? '';
            $sub->message             = $res['message'] ?? '';
            $sub->response            = $res['api'] ?? '';

            if (!$sub->save())
                return response(['status' => false, 'msg' => 'Sub not updated']);

            if ($res['courier_status'] == 'fail' || $res['courier_status'] == 'failed')
                return response(['status' => 'error', 'msg' => $res['message']]);

            $this->Shipment($sub->shipment_id, $res);

            return response(['status' => $status, 'msg' => $msg]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    private function Shipment($_id, $res)
    {
        $ship = Shipment::find($_id);

        $courier_status =  $res['courier_status'] ?? '';
        if (!empty(config('global.b2cStatus')[$courier_status]))
            $ship->status = config('global.b2cStatus')[$courier_status];

        $ship->courier_status = $res['courier_status'] ?? '';
        $ship->job_id         = $res['job_id'] ?? '';
        $ship->message        = $res['message'] ?? '';
        $ship->response       = $res['api'] ?? '';
        if ($ship->save()) {

            if ($ship->status == 'rto' && $ship->courier_status == 'rto') {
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
                /*end passbook debit functionality*/
            }
        }
    }

    public function status(Request $request, $id)
    {
        $save = SubExpress::find($id);
        $save->status = $request->status;
        $save->courier_status = $request->status;
        if (!$save->save())
            return response(['status' => false, 'msg' => 'Status not updated.']);

        $res = [
            'courier_status' => $save->courier_status,
            'status'  => $save->status,
            'message' => 'Status updated.',
            'api' => array(),
        ];
        $this->Shipment($save->shipment_id, $res);
        return response(['status' => true, 'msg' => 'Status updated successfully!']);
    }
}
