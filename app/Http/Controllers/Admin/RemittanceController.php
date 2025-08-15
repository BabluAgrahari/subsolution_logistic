<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Libraries\Charges;
use App\Http\Validation\B2CShipmentValidation;
use App\Models\B2BCodAmount;
use App\Models\ApiList;
use App\Models\Charges as ChargesModal;
use App\Models\Outlet;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use App\Models\ZoneArea;
use App\Libraries\Couriers\Delhivery;
use App\Models\Shipment;
use App\Models\Remittance;
use App\Models\PickupAddress;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrackB2bExportDelhivery;
use App\Libraries\B2CCharges;
use App\Libraries\Couriers\DelhiveryB2C;

class RemittanceController extends Controller
{
    public function index(Request $request)
    {

        $shipments = Shipment::userAccess()->whereNull('cod_settlement')->where('status', 'delivered')->where('payment_mode', 'cod')->get();
        $outletIds = [];
        foreach ($shipments as $ship) {
            $outletIds[] = $ship->outlet_id;
        }
        $data['outlets'] = Outlet::userAccess()->whereIn('_id', $outletIds)->get();

        $outlet_id = $request->outlet_id;
        if (empty($request->outlet_id)) {
            $outlet_id = $data['outlets'][0]->_id ?? 0;
            $request->merge(['outlet_id' => $outlet_id]);
        }
        // ->where('status', 'delivered')
        $query = Shipment::with('outlet')->userAccess()->where('status', 'delivered')->where('payment_mode', 'cod')->where('outlet_id', $outlet_id);
        $query->whereNull('cod_settlement');

        $data['records'] = $query->get();

        $data['status'] = $request->status;
        $data['filter'] =  $request->all();
        $data['type'] = $request->type;

        return view('admin.shipment.remittance.index', $data);
    }

    public function store(Request $request)
    {
        try {
            $records = Shipment::select('_id', 'cod_amount', 'retailer_id', 'franchisee_id')->where('outlet_id', $request->outlet_id)
                ->where('payment_mode', 'cod')->where('status', 'delivered')
                ->userAccess()->whereNull('cod_settlement')
                ->whereIn('_id', $request->shipment_ids)->get();

            $amount = 0;
            $retailer_id = '';
            $franchisee_id = '';
            $outlet_id = $request->outlet_id;
            $ids = [];
            foreach ($records as $record) {
                $ids[] = $record->_id;
                $amount += $record->cod_amount;

                $retailer_id = $record->retailer_id ?? '';
                $franchisee_id = $record->franchisee_id ?? '';
            }

            $save = new Remittance();
            $save->remittance_id = 'REM' . time() . rand(11, 22);
            $save->amount = (float)$amount;
            $save->shipment_ids = $ids;
            $save->outlet_id = $outlet_id;
            $save->retailer_id = $retailer_id;
            if (!empty($franchisee_id))
                $save->franchisee_id = $franchisee_id;

            $save->status = 'pending';
            $res = $save->save();

            foreach ($save->shipment_ids as $id) {
                $b2c = Shipment::find($id);
                $b2c->cod_settlement = 1; //for upcomming
                $b2c->remittance_id = $save->_id;
                $b2c->save();
            }

            if ($res)
                return response(['status' => true, 'msg' => 'Remittance Generated Successfully.']);

            return response(['status' => false, 'msg' => 'Something Went Wrong,Remittance not created.']);
        } catch (Exception $e) {

            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function remittanceList(Request $request)
    {
        $query = Remittance::userAccess()->orderBy('created', 'DESC');
        if ($request->type == 'completed') {
            $query->where('status', 'completed');
        } else {
            $query->where('status', 'pending');
        }
        $remittance = $query->get();
        $outletIds = [];
        foreach ($remittance as $remi) {
            $outletIds[] = $remi->outlet_id;
        }
        
        $data['outlets'] = Outlet::userAccess()->whereIn('_id', $outletIds)->get();

        $outlet_id = $request->outlet_id;
        if (empty($request->outlet_id)) {
            $outlet_id = $data['outlets'][0]->_id ?? 0;
            $request->merge(['outlet_id' => $outlet_id]);
        }

        $query =  Remittance::userAccess()->where('outlet_id', $outlet_id)->orderBy('created', 'DESC');

        if ($request->type == 'completed') {
            $query->where('status', 'completed');
        } else {
            $query->where('status', 'pending');
        }
        $data['outletData'] = Outlet::find($outlet_id);
        $data['records'] = $query->get();
        $data['filter'] = $request->all();
        $data['type'] = $request->type;

        return view('admin.shipment.remittance.list', $data);
    }


    public function remShipment(Request $request, $id)
    {
        try {
            $bill = Remittance::find($id);
            $shipment_ids = $bill->shipment_ids ?? array();

            $shipments = Shipment::whereIn('_id', $shipment_ids)->get();

            // <a href="javascript:void(0);" _id="' . $shipment->_id . '" class="text-info edit" title="Edit"><i class="fas fa-pencil-alt"></i></a>
            $shipmentsOption = Shipment::select('awb', '_id')->userAccess()->where('outlet_id', $bill->outlet_id)->where('payment_mode', 'cod')->where('status', 'delivered')->whereNull('cod_settlement')->get();
            $option = '';
            foreach ($shipmentsOption as $shipment) {
                if ($shipment->awb) {
                    $option .= '<option value="' . $shipment->_id . '">' . $shipment->awb . '</option>';
                }
            }

            $tr = '<tr>';
            $total_amount = 0;
            foreach ($shipments as $shipment) {
                if ($bill->status != 'completed')
                    $action = '<a href="javascript:void(0);" _id="' . $id . '" shipment_id="' . $shipment->_id . '" class="text-danger remove" title="Remove"><i class="fas fa-trash-alt"></i></a>';
                $status = $shipment->cod_settlement == 2 ? '<span class="badge bg-success">Completed</span>' : '<span class="badge bg-danger">UP-Comming</span>';
                $delhivery_date = !empty($shipment->exp_del_date) ? date('d M, Y', strtotime($shipment->exp_del_date)) : '-';
                $tr .= '<tr>
            <td>' . $shipment->awb . '<br><small>' . $shipment->product_description . '</small></td>
            <td>' . $delhivery_date . '</td>
            <td>' . $shipment->final_weight . '</td>
            <td>' . mSign($shipment->cod_amount) . '</td>
            <td>' . ucwords(str_replace('_', ' ', $shipment->courier)) . '</td>
              <td>' . $status . '</td>
            <td>
            ' . $action . '
            </td>
            </tr>';
                $total_amount += $shipment->cod_amount;
            }

            $tr .= '</tr>';

            $payBtn = '';
            if ($request->type != 'completed')
                $payBtn = '<th><a href="javascript:void(0);" class="btn btn-sm btn-success" id="pay">Pay</a></th>';

            if (!empty($total_amount))
                $tr .= '<tr><th colspan="5" class="text-right">Total Amount:</th><th>' . mSign($total_amount) . '</th>
            ' . $payBtn . '
            </tr>';

            return response(['status' => true, 'html' => $tr, 'option' => $option]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function RemAddShipment(Request $request, $id)
    {
        try {

            if (empty($request->ids) || !is_array($request->ids))
                return response(['status' => false, 'msg' => 'Shipment Ids must be in array!']);

            $bill = Remittance::find($id);

            $exist_bill = $bill->shipment_ids;

            $shipment_ids = $request->ids;
            $mainArr = array_merge($exist_bill, $shipment_ids);

            $bill->shipment_ids = $mainArr;
            if (!$bill->save())
                return response(['status' => false, 'msg' => 'Shipment not Added!']);

            foreach ($request->ids as $id) {
                $Ship = Shipment::find($id);
                $Ship->cod_settlement = 1; //for upcomming
                $Ship->remittance_id  = $bill->_id;
                $Ship->save();
            }

            //for add addon shipment codeAmount
            $codAmount = 0;
            foreach ($bill->shipment_ids as $_id) {
                $Ship = Shipment::find($_id);
                $codAmount += $Ship->cod_amount;
            }
            $remittance = Remittance::find($bill->_id);
            $remittance->amount = $codAmount;
            $remittance->save();

            return response(['status' => true, 'msg' => 'Shipment Added Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function removeRemShipment(Request $request, $id)
    {
        try {
            $bill = Remittance::find($id);

            $exist_bill = $bill->shipment_ids;

            $flipArr = array_flip($exist_bill);
            unset($flipArr[$request->shipment_id]);
            $mainArr = array_flip($flipArr);

            $bill->shipment_ids = $mainArr;
            if (!$bill->save())
                return response(['status' => false, 'msg' => 'Shipment not Removed!']);

            $save = Shipment::find($request->shipment_id);
            $save->cod_settlement = null;
            $save->remittance_id  = null;
            $save->save();

            //for add addon shipment codeAmount
            $codAmount = 0;
            foreach ($bill->shipment_ids as $_id) {
                $Ship = Shipment::find($_id);
                $codAmount += $Ship->cod_amount;
            }
            $remittance = Remittance::find($bill->_id);
            $remittance->amount = $codAmount;
            $remittance->save();

            return response(['status' => true, 'msg' => 'Shipment Removed Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    // public function generateRem(Request $request, $bill_id)
    // {
    //     try {

    //         $bill = B2CRemittance::find($bill_id);

    //         $query = B2CShipment::with('Pickup')->whereNotNull('cod_settlement');
    //         $query->where('outlet_id', $bill->outlet_id);
    //         $query->whereIn('_id', $bill->shipment_ids);
    //         $query->where('status', 'delivered')->where('payment_mode', 'cod');
    //         $lists = $query->orderBy('created', 'DESC')->get();

    //         $shipments = [];
    //         $total_gst = 0;
    //         $sub_total = 0;
    //         $grand_total = 0;

    //         $shipment_ids = [];
    //         foreach ($lists as $list) {
    //             $gstCharges = $list->cod_amount ?? 0;
    //             $grand_total += $gstCharges;

    //             $shipments[] = [
    //                 'date'        => $list->dFormat($list->created),
    //                 'awb'         => $list->awb,
    //                 'origin'      => $list->Pickup->city ?? '',
    //                 'destination' => $list->delivery['city'] ?? '',
    //                 'box'         => count($list->invoices),
    //                 'weight'      => $list->final_weight > $list->minimum_weight ? $list->final_weight : $list->minimum_weight
    //             ];
    //         }
    //         $bill_no  = time();
    //         $bill->amount  = $grand_total;

    //         $data['shipments']    = $shipments;
    //         $data['total_gst']    = number_format($total_gst, 2);
    //         $data['sub_total']    = number_format($sub_total, 2);
    //         $data['grand_total']  = number_format($grand_total, 2);
    //         $data['bill_no']      = $bill->bill_no;
    //         $data['created_date'] = $bill->dFormat($bill->created);

    //         $data['outlet'] = Outlet::find($bill->outlet_id);

    //         $dompdf = new Dompdf();
    //         $dompdf->loadHtml(View::make('admin.b2c_shipment.remittance.pdf', $data)->render());
    //         $dompdf->setPaper('A4');
    //         $dompdf->render();

    //         $_path = 'b2b_shipment_bill/shipment_bill_' . $bill_no . '.pdf';
    //         $bill->attachment = url($_path);
    //         $bill->status = 'completed';
    //         $res = $bill->save();

    //         $pdfPath = public_path($_path);
    //         file_put_contents($pdfPath, $dompdf->output());
    //         $dompdf->stream('shipment_bill_' . $bill_no . '.pdf', ['Attachment' => true]);
    //         return $dompdf->stream();
    //     } catch (Exception $e) {
    //         return response(['status' => false, 'msg' => $e->getMessage()]);
    //     }
    // }

    public function payRemittance(Request $request)
    {
        try {

            $rem_id = $request->rem_id;
            $rem = Remittance::find($rem_id);

            $query = Shipment::where('cod_settlement', 1);
            $query->where('outlet_id', $rem->outlet_id);
            $query->whereIn('_id', $rem->shipment_ids);
            $query->where('status', 'delivered')->where('payment_mode', 'cod');
            $lists = $query->userAccess()->orderBy('created', 'DESC')->get();

            $totalCodAmt = 0;
            foreach ($lists as $list) {
                $codAmt = $list->cod_amount ?? 0;
                $totalCodAmt += $codAmt;
            }
            $rem->status = 'completed';
            $rem->amount = (float)$totalCodAmt;
            $rem->mode = 'bank_account';
            $rem->bank_name = $request->bank_name;
            $rem->account_no = $request->account_no;
            $rem->ifsc       = $request->ifsc_code;
            $rem->transaction_id = $request->trans_id;
            $rem->remark = $request->remark;
            $res = $rem->save();
            if ($res) {

                foreach ($rem->shipment_ids as $ship_id) {
                    $b2c = Shipment::find($ship_id);
                    $b2c->cod_settlement = 2; //for completed
                    // $b2c->amount = $totalCodAmt;
                    $b2c->save();
                }

                return response(['status' => true, 'msg' => 'Remittance Updated Successfully.']);
            }
            return response(['status' => false, 'msg' => 'Remittance not Updated.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function paymentDate(Request $request, $id)
    {
        try {

            $update = Remittance::find($id);
            $update->payment_date = strtotime($request->date);
            if ($update->save())
                return response(['status' => true, 'msg' => 'Payment Date Updated Successfully.']);

            return response(['status' => false, 'msg' => 'Payment Date Not Updated.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
