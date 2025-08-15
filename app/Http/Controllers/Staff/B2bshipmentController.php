<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Api\ECollection;
use App\Models\Api\OfflinePayoutApi;
use App\Models\PaymentMode\BankAccount;
use App\Models\PaymentMode\Upi;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use App\Models\B2BShipment;
use App\Models\PickupAddress;
use App\Models\Outlet;
use App\Models\User;
use App\Models\ApiList;
use App\Models\ZoneArea;
use App\Libraries\Couriers\Delhivery;
use App\Exports\TrackB2bExportDelhivery;
use Maatwebsite\Excel\Facades\Excel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class B2bshipmentController extends Controller
{

    public function index(Request $request)
    {
        $filter = array('start_date' => '', 'end_date' => '', 'lrn' => '', 'date_range' => '');

        $data['apiLists'] = ApiList::Where('retailer_ids', 'all', [Auth::User()->_id])->orderBy('sort', 'ASC')->get();

        $query = B2BShipment::query();
        $query->with('Pickup');
        if (empty($request->status))
            $query->where('status', '!=', config('global.b2bStatus.draft'));
        if (!empty($request->status) && $request->status == 'pending') {
            $query->where('status', 'accepted')->orWhereIn('status', ['NOT_PICKED', 'not_picked']);
        } elseif (!empty($request->status)) {
            switch ($request->status) {
                case 'delivered':
                    $query->whereIn('status', ['DELIVERED', 'delivered']);
                    $query->orWhereIn('courier_status', ['DELIVERED', 'delivered']);
                    break;
                case 'shipped':
                    $query->whereIn('status', ['MANIFESTED', 'manifested']);
                    $query->orWhereIn('courier_status', ['MANIFESTED', 'manifested']);
                    break;
                case 'in transit':
                    $query->whereIn('status', ['LEFT_ORIGIN', 'left_origin', 'PICKED_UP', 'picked_up']);
                    $query->orWhereIn('courier_status', ['LEFT_ORIGIN', 'left_origin', 'PICKED_UP', 'picked_up']);
                    break;
                default:
                    $query->where('status', $request->status);
                    break;
            }
        }
        if (!empty($request->lrn)) {
            $query->where('lrn', 'like', '%' . $request->lrn . '%')
                ->orWhere('awb', 'like', '%' . $request->lrn . '%')
                ->orWhere('master_waybill', 'like', '%' . $request->lrn . '%');
            $filter['lrn'] = $request->lrn;
        }
        if (!empty($request->date_range)) {
            list($startdate, $enddate) = explode('-', $request->date_range);

            $startdate = strtotime(trim($startdate) . " 00:00:00");
            $enddate   = strtotime(trim($enddate) . " 23:59:59");
            $query->whereBetween('created', [$startdate, $enddate]);
            $filter['date_range'] = $request->date_range;
        }


        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $data['orderlists'] = $query->whereIn('outlet_id', Auth::User()->outlet_ids)->dateRange($request->date_range)->orderBy('created', 'DESC')->paginate($perPage);
        $data['status'] = $request->status;
        $data['filter'] =  $request->all();
        return view('staff.b2bshipment.index', $data);
    }


    public function create()
    {
        $data['addresses'] = PickupAddress::whereIn('outlet_id', Auth::user()->outlet_ids)->where('status', 1)->first();
        $data['outlet']    = Outlet::find(Auth::User()->outlet_id);
        return view('staff/b2bshipment/create', $data);
    }

    public function store(Request $request)
    {
        try {
            $risk_type = $request->risk_type;
            if (empty($risk_type)) {
                $outlet = Outlet::find(Auth::user()->outlet_id);
                $risk_type = $outlet->risk_type ?? 'owner_risk';
            }

            $invoices = [];
            foreach ($request->invoices as $invoice) {
                $invoiceArr = $invoice;
                if (!empty($invoice['invoice_attachment'])) {
                    $file_name  = singleFile($invoice['invoice_attachment'], 'b2b');
                    $attachment_url = asset('b2b/' . $file_name);
                    $original_name = $invoice['invoice_attachment']->getClientOriginalName();
                    $invoiceArr['invoice_attachment'] = $attachment_url;
                    $invoiceArr['attachment_name'] = $original_name;
                }
                $invoices[] = $invoiceArr;
            }
            $shipment = new B2BShipment();
            $shipment->pickup_address_id   = $request->pickup_address_id;
            $shipment->ref_no              = $request->ref_no;
            // $shipment->courier             = $request->courier;
            $shipment->invoices            = $invoices;
            $shipment->box_remarks         = $request->box_remarks;
            $shipment->dimensions          = $request->dimensions;
            $shipment->delivery            = $request->delivery;
            $shipment->total_weight        = $request->total_weight;
            $shipment->eway_bill           = $request->eway_bill ? 1 : '';
            $shipment->parcel_value        = $request->parcel_value;
            $shipment->staff_id            = Auth::user()->_id;
            $shipment->outlet_id           = Auth::user()->outlet_id;
            $shipment->cod                 = $request->cod;
            $shipment->payment_mode        = $request->cod ?? 'prepaid';
            if ($request->cod)
                $shipment->cod_amount      = (float)$request->cod_amount ?? '';
            $shipment->status              = 'accepted';
            $shipment->risk_type           = $risk_type;
            $shipment->parcel_weight       = $request->parcel_weight;
            if (!$shipment->save())
                return response(['status' => 'error', 'msg' => 'Shipment not Created!']);

            return response(['status' => 'success', 'msg' => 'Shipment Created Successfully!']);
        } catch (Exception $e) {

            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function edit($id)
    {
        $data['order']     = B2BShipment::with('Pickup')->find($id);
        $data['addresses'] = PickupAddress::whereIn('outlet_id', Auth::user()->outlet_ids)->where('status', 1)->get();
        $data['outlet']    = Outlet::find(Auth::user()->outlet_id);
        return view('staff/b2bshipment/edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {

            $risk_type = $request->risk_type;
            if (empty($risk_type)) {
                $outlet = Outlet::find(Auth::user()->outlet_id);
                $risk_type = $outlet->risk_type ?? 'owner_risk';
            }

            $invoices = [];
            foreach ($request->invoices as $invoice) {
                $invoiceArr     = $invoice;
                if (!empty($invoice['invoice_attachment'])) {
                    $file_name      = singleFile($invoice['invoice_attachment'], 'b2b');
                    $attachment_url = asset('b2b/' . $file_name);
                    $original_name  = $invoice['invoice_attachment']->getClientOriginalName();
                    $invoiceArr['invoice_attachment'] = $attachment_url;
                    $invoiceArr['attachment_name']    = $original_name;
                }
                $invoices[]     = $invoiceArr;
            }

            $shipment = B2BShipment::find($id);
            $shipment->pickup_address_id   = $request->pickup_address_id;
            $shipment->ref_no              = $request->ref_no;
            // $shipment->courier             = $request->courier;
            $shipment->invoices            = $invoices;
            $shipment->box_remarks         = $request->box_remarks;
            $shipment->dimensions          = $request->dimensions;
            $shipment->total_weight        = $request->total_weight;
            $shipment->delivery            = $request->delivery;
            $shipment->eway_bill           = $request->eway_bill ? 1 : '';
            $shipment->parcel_value        = $request->parcel_value;
            $shipment->staff_id            = Auth::user()->_id;
            $shipment->outlet_id           = Auth::user()->outlet_id;
            $shipment->cod                 = $request->cod ?? 'prepaid';
            $shipment->payment_mode        = $request->cod ?? 'prepaid';
            if ($request->cod)
                $shipment->cod_amount      = (float)$request->cod_amount ?? '';
            $shipment->risk_type           = $risk_type;
            $shipment->parcel_weight       = $request->parcel_weight;
            if (!$shipment->save())
                return response(['status' => 'error', 'msg' => 'Shipment not updated!']);

            return response(['status' => 'success', 'msg' => 'Shipment Updated Successfully!']);
        } catch (Exception $e) {

            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function trackHistory(Request $request)
    {
        $data =  B2BShipment::whereIn('outlet_id', Auth::user()->outlet_ids)->find($request->id);
        if ($data) {
            $data = $data->toArray();
            // pr($data);
            switch ($data['courier']) {
                case 'delhivery':
                    $delhivery = new Delhivery();
                    $res = $delhivery->trackHistory($data['master_waybill']);
                    $res_data =  json_decode($res, true);
                    //pr($res_data);
                    if (isset($res_data['ShipmentData']) && !empty($res_data['ShipmentData'])) {
                        $html = self::responseTrackB2BHistory($res_data['ShipmentData'][0]['Shipment']);
                        return response(['status' => true, 'msg' => '', 'data' => $html]);
                    }
                    return response(['status' => false, 'msg' => $res_data['error']]);

                    break;

                default:
                    # code...
                    break;
            }
        }
        return response(['status' => 'false', 'Shipment not found']);
    }


    private function  responseTrackB2BHistory($res_data)
    {
        $scan_data  = array_reverse($res_data['Scans'], true);

        // pr($res_data);
        $table = '
        <div class="mb-2">
            <span><b>Pickup Date :</b> </span> <span>' . date('d-M-Y h:i:sa', strtotime($res_data['PickUpDate'])) . '</span>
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
                    <th>Detail</th>   
                </tr>
            </thead>
            <tbody>
        ';
        if (count($scan_data)) {
            foreach ($scan_data as $scan) {
                $scanDetail = $scan['ScanDetail'];
                $table .= '<tr>
                    <td>' . date('d-M-Y h:i:sa', strtotime($scanDetail['ScanDateTime'])) . '</td>
                    <td>' . $scanDetail['Scan'] . '</td>
                    <td>' . $scanDetail['ScannedLocation'] . '</td>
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

    public function b2bgetpincode(Request $request)
    {
        $request->pincode = (int)$request->pincode;
        if (ZoneArea::where('pincode', $request->pincode)) {
            $record = ZoneArea::where('pincode', $request->pincode)->get()
                ->map(function ($record) {
                    return [
                        'value' => $record->pincode,
                        'label' => $record->pincode . '/' . $record->city . '/' . $record->area_name . '/' . $record->state,
                        'city' =>  $record->city,
                        'area_name' =>  $record->area_name,
                        'state' =>  $record->state,
                        'dist' => $record->dist,
                        'zone_id' => $record->zone_id
                    ];
                });
            return response($record);
        }
        return response([]);
    }


    public function label($id)
    {
        $dimensions_count = 0;
        $data['order'] = B2BShipment::where('_id', $id)->first();
        // pr($data['order']->toArray());die;
        if (!empty($data['order'])) {
            if (count($data['order']->dimensions)) {
                foreach ($data['order']->dimensions as $dimension) {
                    $dimensions_count = $dimensions_count + $dimension['box'];
                }
            }
            $data['pickup_address'] =  PickupAddress::find($data['order']->pickup_address_id);
        }

        //$dimensions_count = 0;
        $data['total_dimensions'] = ($dimensions_count  != 0) ? $dimensions_count : 1;
        // echo "<pre>";
        // print_r($data);
        // return ; 

        return view('staff/b2bshipment/label', $data);

        // $dompdf = new Dompdf();
        // $dompdf->loadHtml(View::make('retailer.b2b_shipment.label',$data)->render());
        // $dompdf->setPaper('A4');
        // $dompdf->render();

        // $dompdf->stream();
        // return $dompdf->stream();
    }

    public function labelblue($id)
    {
        $dimensions_count = 0;
        $data['order'] = B2BShipment::where('_id', $id)->first();
        if (!empty($data['order'])) {
            if (count($data['order']->dimensions)) {
                foreach ($data['order']->dimensions as $dimension) {
                    $dimensions_count = $dimensions_count + $dimension['box'];
                }
            }
            $data['pickup_address'] =  PickupAddress::find($data['order']->pickup_address_id);
        }

        $data['total_dimensions'] = ($dimensions_count  != 0) ? $dimensions_count : 1;

        return view('staff/b2bshipment/labelblue', $data);
    }

    public function challen($id)
    {
        $shipment = B2BShipment::with(['outlet'])->find($id);
        $data['shipment'] = $shipment;
        if (empty($shipment->invoices[0]))
            return back();

        $dompdf = new Dompdf();
        $dompdf->loadHtml(View::make('staff/b2bshipment/challen', $data)->render());
        $dompdf->setPaper('A4');
        $dompdf->render();
        // Set the filename for the downloaded PDF
        $filename = $shipment->outlet->outlet_name . '_' . $shipment->invoices[0]['invoice_no'];

        // Stream the file for download
        $dompdf->stream($filename, ['Attachment' => true]);
    }

    public function tracking(Request $request, $id)
    {
        try {

            $b2b = B2BShipment::find($id);
            if (empty($b2b->lrn))
                return response(['status' => 'error', 'msg' => 'Something wrong, Please try again']);

            $delhivery = new Delhivery();
            $res = $delhivery->track_api($b2b->lrn);
            if (empty($res['status']))
                return response(['status' => 'error', 'msg' => $res['message']]);

            $b2b->courier_status = $res['status'];
            $b2b->message = $res['message'];
            $b2b->track_response = $res['api_res'];

            if (strtolower(($res['status'])) == config('global.b2bStatus.delivered'))
                $b2b->status = config('global.b2bStatus.delivered');

            //mark shipment in Draft
            if (in_array(strtolower($res['status']), config('global.b2bDraftStatus')))
                $b2b->status = config('global.b2bStatus.draft');

            if (!$b2b->save())
                return response(['status' => 'error', 'msg' => 'Track not Updated!']);

            return response(['status' => 'success', 'msg' => 'Status : ' . $res['status'], 'data' => $res['status']]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function trackShipment(Request $request, $id)
    {
        try {
            $shipment = B2BShipment::find($id);

            $docket_no = $shipment->awb;
            $trackon = new Trackon2();
            $res = $trackon->track($docket_no);
            if (empty($res->summaryTrack))
                $res = $trackon->track($docket_no, 'api_2');

            $resData = array();
            $msg = '';
            if (!empty($res->summaryTrack)) {

                $resData = $res->summaryTrack;
            } else {
                $msg = !empty($res->ResponseStatus->Message) ? $res->ResponseStatus->Message : '';
            }

            $shipment->tracking_reponse = $resData;
            $shipment->courier_status = strtolower($resData->CURRENT_STATUS) ?? '';
            $exist_errors   = $shipment->errors;
            $errors = $exist_errors;
            $errors[] = $msg;
            $shipment->errors = array_unique($errors);
            if (!$shipment->save())
                return response(['status' => false, 'msg' => 'Order not updated']);

            if ($shipment->courier_status == 'delivery') {
                //add topup amount in retailer wallet
                $code_amount = codCharge($shipment->weight_charge);
                addTopupAmount($shipment->retailer_id, $code_amount);

                /*start passbook debit functionality*/
                $para = [
                    'retailer_id' => $shipment->retailer_id,
                    'amount'      => $code_amount,
                    'date'        => time(),
                    'fees'        => 0,
                    'type'        => 'credit',
                    'mode'        => 'Cod Charges',
                    'remarks'     => 'Shipment Cod Charge',
                ];
                transferHistory($para);
                /*end passbook debit functionality*/
            }



            return response(['status' => true, 'msg' => 'Order Track successfully!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function export(Request $request)
    {
        return Excel::download(new TrackB2bExportDelhivery($request), 'shipments.xlsx');
        //return Excel::download(new TrackB2bExport($request), 'shipments.xlsx');
    }
}
