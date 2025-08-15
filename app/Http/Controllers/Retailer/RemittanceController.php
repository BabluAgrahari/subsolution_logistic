<?php



namespace App\Http\Controllers\Retailer;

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
        // 
        $query =  Remittance::where('outlet_id', Auth::user()->outlet_id)->orderBy('created', 'DESC');

        if ($request->type == 'completed') {
            $query->where('status', 'completed');
        } else {
            $query->where('status', 'pending');
        }
        $data['records'] = $query->get();
        $data['filter'] = $request->all();
        $data['type'] = $request->type;

        return view('retailer.shipment.remittance.index', $data);
    }


    public function shipment($id)
    {
        try {
            $bill = Remittance::find($id);
            $shipment_ids = $bill->shipment_ids ?? array();

            $shipments = Shipment::whereIn('_id', $shipment_ids)->get();
            $total_amount = 0;
            $tr = '<tr>';
            foreach ($shipments as $shipment) {
                $status = $shipment->cod_settlement == 2 ? '<span class="badge bg-success">Completed</span>' : '<span class="badge bg-danger">UP-Comming</span>';

                $delhivery_date = !empty($shipment->exp_del_date) ? date('d M, Y', strtotime($shipment->exp_del_date)) : '-';
                $tr .= '<tr>
            <td>' . $shipment->awb . '<br><small>' . $shipment->product_description . '</small></td>
            <td>' . $delhivery_date . '</td>
            <td>' . $shipment->final_weight . '</td>
            <td>' . $shipment->cod_amount . '</td>
            <td>' . ucwords(str_replace('_', ' ', $shipment->courier)) . '</td>
              <td>' . $status . '</td>
            </tr>';
                $total_amount += $shipment->cod_amount;
            }

            $tr .= '</tr>';
            if (!empty($total_amount))
                $tr .= '<tr><th colspan="5" class="text-right">Total Amount:</th><th>' . mSign($total_amount) . '</th>
        </tr>';
            return response(['status' => true, 'html' => $tr]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    // public function collectAmount(Request $request)
    // {
    //     try {
    //         $records = B2CShipment::select('_id', 'cod_amount')->where('retailer_id', Auth::user()->_id)->where('payment_mode', 'cod')->where('status', 'delivered')->whereNull('cod_settlement')->get();

    //         $amount = 0;
    //         $ids = [];
    //         foreach ($records as $record) {
    //             $ids[] = $record->_id;
    //             $amount += $record->cod_amount;
    //         }

    //         $save = new B2CRemittance();
    //         $save->remittance_id = 'REM' . time() . rand(11, 22);
    //         $save->amount = (float)$amount;
    //         $save->shipment_ids = $ids;
    //         $save->outlet_id = Auth::user()->outlet_id;
    //         $save->retailer_id = Auth::user()->_id;
    //         $save->status = 'pending';
    //         $res = $save->save();

    //         foreach ($save->shipment_ids as $id) {
    //             $b2c = B2CShipment::find($id);
    //             $b2c->cod_settlement = 1;
    //             $b2c->save();
    //         }

    //         if ($res)
    //             return response(['status' => true, 'msg' => 'Request Created for Collect Amount.']);

    //         return response(['status' => false, 'msg' => 'Something Went Wrong, Request not created.']);
    //     } catch (Exception $e) {

    //         return response(['status' => false, 'msg' => $e->getMessage()]);
    //     }
    // }
}
