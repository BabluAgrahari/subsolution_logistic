<?php

namespace App\Http\Controllers\Retailer;

use App\Http\Controllers\Controller;
use App\Models\ShipmentBill;
use Illuminate\Http\Request;
use App\Models\Shipment;
use Exception;
use Illuminate\Support\Facades\Auth;

class ShipmentBillController extends Controller
{
    public function index(Request $request)
    {
        $query = ShipmentBill::where('retailer_id', Auth::user()->_id);
        $data['lists'] = $query->OrderBy('created', 'DESC')->get();
        $data['filter'] = $request->all();
        return view('retailer/shipment/bill/index', $data);
    }


    public function billShipment($id)
    {

        try {
            $bill = ShipmentBill::find($id);
            $shipment_ids = $bill->shipment_ids ?? array();

            $shipments = Shipment::whereIn('_id', $shipment_ids)->get();
            $tr = '<tr>';
            foreach ($shipments as $shipment) {
                $tr .= '<tr>
            <td>' . $shipment->awb . '</td>
            <td>' . date('d-m-Y', $shipment->created) . '</td>
            <td>' . $shipment->box_remarks . '</td>
            <td>' . $shipment->final_weight . '</td>
            <td>' . $shipment->total_charges . '</td>
            <td>' . ucwords($shipment->courier) . '</td>
            </tr>';
            }

            $tr .= '</tr>';

            return response(['status' => true, 'html' => $tr]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
