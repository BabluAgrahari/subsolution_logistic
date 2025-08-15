<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BillShipmentListExport;
use App\Exports\BillShipmentExport;
use App\Http\Controllers\Controller;
use App\Libraries\B2CCharges;
use Carbon\Carbon;
use App\Libraries\Couriers\DelhiveryB2C;
use App\Libraries\Couriers\Trackon;
use App\Libraries\Couriers\BlueDart;
use App\Libraries\Couriers\Trackon2;
use App\Libraries\Couriers\Delhivery;
use Illuminate\Support\Facades\Log;
use App\Models\ApiList;
use App\Models\ShipmentBill;
use App\Models\TransferHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ShipmentBillPaymentHistory;
use App\Models\Outlet;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use App\Models\Shipment;
use App\Models\PickupAddress;
use App\Models\ZoneArea;
use App\Models\User;
use App\Support\Email;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendBill;
use Exception;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrackB2bExportDelhivery;
use Illuminate\Support\Facades\Storage;

class ShipmentBillGenController extends Controller
{
    public function index(Request $request, $type)
    {

        $data['apiLists'] = ApiList::userAccess()->orderBy('sort', 'ASC')->get();

        $query1 = Shipment::userAccess()->whereNotIn('status', ['fail', 'failed', 'cancelled'])->whereNotNull('awb');
        if ($type == 'generated') {
            $query1->whereNotNull('bill_generated');
        } else {
            $query1->whereNull('bill_generated');
        }
        $shipments = $query1->dateRange($request->date_range)->get();
        $outletIds = [];
        $warehouse_ids = [];
        foreach ($shipments as $ship) {
            $outletIds[] = $ship->outlet_id;
            $warehouse_ids[] = $ship->pickup_address_id;
        }
        $data['outlets'] = Outlet::userAccess()->whereIn('_id', $outletIds)->get();
        // pr($shipments->toArray());
        // $data['outlets'] = Outlet::userAccess()->get();

        $outlet_id = $request->outlet_id;
        if (empty($request->outlet_id))
            $outlet_id = $data['outlets'][0]->_id ?? '';

        $query = Shipment::with(['outlet', 'Pickup'])->userAccess()->whereNotIn('status', ['fail', 'failed', 'cancelled'])->whereNotNull('awb');
        if ($type == 'generated') {
            $query->whereNotNull('bill_generated');
        } else {
            $query->whereNull('bill_generated');
        }
        if (!empty($request->status))
            $query->where('status', strtolower($request->status));

        if (!empty($request->warehouse_id)) {
            $query->where('pickup_address_id', $request->warehouse_id);
        }

        if (!empty($request->courier)) {
            $courier = $request->courier;
            $query->where(function ($q) use ($courier) {
                $q->whereIn('courier', [ucfirst($courier), strtolower($courier), $courier])
                    ->orWhereIn('ship_courier', [ucfirst($courier), strtolower($courier), $courier]);
            });
        }

        $query->where('outlet_id', $outlet_id);

        // $query->whereBetween('created', [$startdate, $enddate]);

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $data['orderlists'] = $query->dateRange($request->date_range)->orderBy('created', 'DESC')->paginate($perPage);

        //  $request->merge(['start_date' => date('Y-m-d', $request->date_range), 'end_date' => date('Y-m-d', $request->date_range), 'outlet_id' => $outlet_id]);
        $request->merge(['outlet_id' => $outlet_id]);
        $data['filter'] = $request->all();
        // pr($data['filter']['outlet_id']);
        $data['pickup_location'] = PickupAddress::userAccess()->where('outlet_id', $outlet_id)->where('status', 1)->get();
        $data['type'] = $type;

        return view('admin/shipment/bill/index', $data);
    }

    public function checkWeightCharges(Request $request, $id)
    {
        try {
            $shipment = Shipment::find($id);
            $weight = $request->weight;

            $pickup = PickupAddress::select('zone_id', 'pincode')->find($shipment->pickup_address_id);
            $outlet = Outlet::select('b2c_charge_type', 'api_charge_per')->find($shipment->outlet_id);

            $charge_type = $outlet->b2c_charge_type;
            // if (!empty($charge_type) && $charge_type == 'api') {
            //     $otherArray = [
            //         'api_type' => $shipment->courier,
            //         'mode'     => $shipment->shipment_type,
            //         'o_pin'    => $pickup->pincode,
            //         'd_pin'    => $shipment->delivery['pincode'] ?? '',
            //         'weight'   => $weight,
            //         'persantage' => $outlet->api_charge_per ?? 0,
            //     ];

            //     $delhivery = new DelhiveryB2C();
            //     $charges = $delhivery->getCharges($otherArray);
            //     $totalCharges = $charges;
            // } else {

            $api = ApiList::select('_id')->whereIn('name', [ucfirst($shipment->courier), $shipment->courier])->first();
            $otherArray = [
                'api_name'     => $shipment->courier,
                // 'from_zone_id' => $pickup->zone_id ?? '',
                // 'to_zone_id'   => $shipment->delivery['zone_id'] ?? '',
                'from_zone_id' => getZoneId($pickup->pincode ?? '', $api->_id),
                'to_zone_id'   => getZoneId($shipment->delivery['pincode'] ?? '', $api->_id),
                'type'         => 'weight',
                'pincode'      => $shipment->delivery['pincode'] ?? '',
                'risk_type'    => $shipment->risk_type,
                'invoices'     => $shipment->invoices,
                'cod_amount'   => $shipment->cod_amount ?? 0,
            ];

            if ($charge_type == 'distance') {
                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($pickup->pincode, $shipment->delivery['pincode'] ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);

                $otherArray['distance'] = $res['distance'] ?? 0;
                $otherArray['type'] = 'distance';
            } else {
                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($pickup->pincode, $shipment->delivery['pincode'] ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    Log::info('Weight Distance api Response form shipment Ship Shipment - ' . $shipment->ref_no, [$res['message'] ?? '']);

                $otherArray['distance'] = $res['distance'] ?? 0;
            }

            $charges = new B2CCharges();
            $calculateCharges = $charges->calculatedCharge($weight, $shipment->outlet_id, $otherArray);

            // Log::info('invoice Charege brakup1',$calculateCharges);
            $totalCharges = $calculateCharges['totalCharges'];
            $weight = $calculateCharges['allCharges']['total_weight'] ?? 0;
            // }
            return response(['status' => true, 'total_charges' => mSign($totalCharges), 'totalCharges' => round($totalCharges, 2), 'weight' => $weight]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function weightUpdate(Request $request, $id)
    {
        try {
            $save = Shipment::find($id);
            $oldWeight = $save->final_weight;
            $weight = $request->weight;

            $pickup = PickupAddress::select('zone_id', 'pincode')->find($save->pickup_address_id);

            $outlet = Outlet::select('b2c_charge_type', 'api_charge_per')->find($save->outlet_id);
            $charge_type = $outlet->b2c_charge_type;
            // if (!empty($charge_type) && $charge_type == 'api') {
            //     $otherArray = [
            //         'api_type' => $save->courier,
            //         'mode'     => $save->shipment_type,
            //         'o_pin'    => $pickup->pincode,
            //         'd_pin'    => $save->delivery['pincode'] ?? '',
            //         'weight'   => $weight,
            //         'persantage' => $outlet->api_charge_per ?? 0,
            //         'cod_amount'   => $save->cod_amount ?? 0,
            //     ];

            //     $delhivery = new DelhiveryB2C();
            //     $charges = $delhivery->getCharges($otherArray);
            //     $totalCharges = $charges;
            //     $all_charges = [
            //         'total_weight' => $weight,
            //         'total_charges' => $charges
            //     ];
            // } else {
            $api = ApiList::select('_id')->whereIn('name', [ucfirst($save->courier), $save->courier])->first();
            $otherArray = [
                'api_name'     => $save->courier,
                // 'from_zone_id' => $pickup->zone_id ?? '',
                // 'to_zone_id'   => $save->delivery['zone_id'] ?? '',
                'from_zone_id' => getZoneId($pickup->pincode ?? '', $api->_id),
                'to_zone_id'   => getZoneId($save->delivery['pincode'] ?? '', $api->_id),
                'type'         => 'weight',
                'pincode'      => $save->delivery['pincode'] ?? '',
                'risk_type'    => $save->risk_type,
                'invoices'     => $save->invoices,
                'cod_amount'   => $save->cod_amount ?? 0,
            ];

            if ($charge_type == 'distance') {
                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($pickup->pincode, $save->delivery['pincode'] ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);

                $otherArray['distance'] = $res['distance'] ?? 0;
                $otherArray['type'] = 'distance';
            } else {
                $b2c_delhivery = new DelhiveryB2C();
                $res = $b2c_delhivery->getDistance($pickup->pincode, $save->delivery['pincode'] ?? '');
                if (!empty($res['status']) && $res['status'] == 'failed')
                    Log::info('Weight Distance api Response form shipment Ship Shipment - ' . $save->ref_no, [$res['message'] ?? '']);

                $otherArray['distance'] = $res['distance'] ?? 0;
            }

            $charges = new B2CCharges();
            $calculateCharges = $charges->calculatedCharge($weight, $save->outlet_id, $otherArray);

            $all_charges = $calculateCharges['allCharges'];
            $totalCharges = $calculateCharges['totalCharges'];
            // }

            $amount = 0;
            $type   = false;
            if ($save->total_charges > $totalCharges) {
                $amount = $save->total_charges - $totalCharges;
                $type = 'credit';
                addTopupAmount($save->retailer_id, $amount);
            } elseif ($save->total_charges < $totalCharges) {
                $amount = $totalCharges - $save->total_charges;
                $type = 'debit';
                spentTopupAmount($save->retailer_id, $amount);
            }
            $save->old_weight = $oldWeight;
            $save->differance_weight = number_format(abs($weight - $oldWeight), 2, '.', '');
            $save->all_charges   = $all_charges;
            $save->final_weight  = $request->weight;
            $save->total_charges = $totalCharges;

            if ((float)$save->courier_applied_weight <= (float)$save->final_weight)
                $save->is_dispute = 0;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Weight not updated!']);

            /*start passbook debit functionality*/
            $para = [
                'retailer_id' => $save->retailer_id,
                'amount'      => (float)$amount,
                'date'        => time(),
                'fees'        => 0,
                'type'        => $type,
                'mode'        => 'shipment',
                'shipment_id' => $save->_id,
                'remark'      => "Shipment($save->ref_no) Weight updated.",
            ];
            if ($type && $amount)
                transferHistory($para);

            if ($type == 'debit' && $amount) {
                $paymentPayload = [
                    "amount" => $amount,
                    "currency" => "INR",
                    "reference_id" => $save->ref_no,
                    "description" => "Amount Debit by Admin Shipment Weight Updated",
                    "metadata" => "",
                    "remarks" => [
                      "status" => 'Shipment Weight Updated',
                      "admin_comment" => $save->message,
                      "payment_date" => time(),
                      "payment_mode" => 'Shipment Weight Updated',
                      "payment_channel" => 'admin_shipment_weight_updated',
                      'channel'=> 'admin_shipment_weight_updated',
                      "shipment_id"=> $save->_id,
                      "shipment_ref_no"=> $save->ref_no
                    ]
               ];
               $wallet = new Wallet();
               $result = $wallet->debitAmount($paymentPayload,$save->retailer_id);
             }

             if ($type == 'credit' && $amount) {
                $paymentPayload = [
                    "amount" => $amount,
                    "currency" => "INR",
                    "reference_id" => $save->ref_no,
                    "description" => "Amount Credit by Admin Shipment Weight Updated",
                    "metadata" => "",
                    "remarks" => [
                      "status" => 'Shipment Weight Updated',
                      "admin_comment" => $save->message,
                      "payment_date" => time(),
                      "payment_mode" => 'Shipment Weight Updated',
                      "payment_channel" => 'admin_shipment_weight_updated',
                      'channel'=> 'admin_shipment_weight_updated',
                      "shipment_id"=> $save->_id,
                      "shipment_ref_no"=> $save->ref_no
                    ]
                ];
                $wallet = new Wallet();
                $result = $wallet->creditAmount($paymentPayload,$save->retailer_id);
            }
            /*end passbook debit functionality*/

            return response(['status' => true, 'msg' => 'Weight updated successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function multWeightUpdate(Request $request)
    {
        try {
            if (empty($request->data))
                return response(['status' => false, 'msg' => 'Invaliad Request.']);

            $successCounter = 0;
            $errorCounter = 0;
            foreach ($request->data as $request) {
                $request = (object)$request;
                if (empty($request->weight)) {
                    $errorCounter++;
                    continue;
                }
                $save = Shipment::find($request->_id);
                $weight = $request->weight;

                $pickup = PickupAddress::select('zone_id', 'pincode')->find($save->pickup_address_id);

                // $outlet = Outlet::select('b2c_charge_type', 'api_charge_per')->find($save->outlet_id);

                // $charge_type = $outlet->b2c_charge_type;
                // if (!empty($charge_type) && $charge_type == 'api') {
                //     $otherArray = [
                //         'api_type' => $save->courier,
                //         'mode'     => $save->shipment_type,
                //         'o_pin'    => $pickup->pincode,
                //         'd_pin'    => $save->delivery['pincode'] ?? '',
                //         'weight'   => $weight,
                //         'persantage' => $outlet->api_charge_per ?? 0,
                //     ];

                //     $delhivery = new DelhiveryB2C();
                //     $charges = $delhivery->getCharges($otherArray);
                //     $totalCharges = $charges;
                //     $all_charges = [
                //         'total_weight' => $weight,
                //         'total_charges' => $charges
                //     ];
                // } else {
                $api = ApiList::select('_id')->whereIn('name', [ucfirst($save->courier), $save->courier])->first();
                $otherArray = [
                    'api_name'     => $save->courier,
                    // 'from_zone_id' => $pickup->zone_id ?? '',
                    // 'to_zone_id'   => $save->delivery['zone_id'] ?? '',
                    'from_zone_id' => getZoneId($pickup->pincode ?? '', $api->_id),
                    'to_zone_id'   => getZoneId($save->delivery['pincode'] ?? '', $api->_id),
                    'type'         => 'weight',
                    'pincode'      => $save->delivery['pincode'] ?? '',
                    'risk_type'    => $save->risk_type,
                    'invoices'     => $save->invoices,
                    'cod_amount'   => $save->cod_amount ?? 0,
                ];

                // if ($charge_type == 'distance') {
                //     $b2c_delhivery = new DelhiveryB2C();
                //     $res = $b2c_delhivery->getDistance($pickup->pincode, $save->delivery['pincode'] ?? '');
                //     if (!empty($res['status']) && $res['status'] == 'failed')
                //         return response(['status' => false, 'msg' => $res['message'] ?? '']);

                //     $otherArray['distance'] = $res['distance'] ?? 0;
                //     $otherArray['type'] = 'distance';
                // }

                $charges = new B2CCharges();
                $calculateCharges = $charges->calculatedCharge($weight, $save->outlet_id, $otherArray);

                $all_charges = $calculateCharges['allCharges'];
                $totalCharges = $calculateCharges['totalCharges'];
                // }
                // $otherArray = [
                //     'api_name'     => $save->courier,
                //     'from_zone_id' => $pickup->zone_id ?? '',
                //     'to_zone_id'   => $save->delivery['zone_id'] ?? '',
                //     'type'         => 'weight',
                //     'pincode'      => $save->delivery['pincode'] ?? '',
                //     'risk_type'    => $save->risk_type,
                //     'invoices'     => $save->invoices
                // ];
                // $charges = new Charges();
                // $calculateCharges = $charges->calculatedCharge($request->weight, $save->outlet_id, $otherArray);

                // $totalCharges = $calculateCharges['totalCharges'];
                // $all_charges = $calculateCharges['allCharges'];


                $amount = 0;
                $type   = false;
                if ($save->total_charges > $totalCharges) {
                    $amount = $save->total_charges - $totalCharges;
                    $type = 'credit';
                    addTopupAmount($save->retailer_id, $amount);
                } elseif ($save->total_charges < $totalCharges) {
                    $amount = $totalCharges - $save->total_charges;
                    $type = 'debit';
                    spentTopupAmount($save->retailer_id, $amount);
                }
                $save->all_charges   = $all_charges;
                $save->final_weight  = $request->weight;
                $save->total_charges = $totalCharges;

                if ((float)$save->courier_applied_weight <= (float)$save->final_weight)
                    $save->is_dispute = 0;
                if ($save->save()) {
                    $successCounter++;
                } else {
                    $errorCounter++;
                }

                /*start passbook debit functionality*/
                $para = [
                    'retailer_id' => $save->retailer_id,
                    'amount'      => (float)$amount,
                    'date'        => time(),
                    'fees'        => 0,
                    'type'        => $type,
                    'mode'        => 'shipment',
                    'shipment_id' => $save->_id,
                    'remark'      => "Shipment($save->ref_no) Weight updated.",
                ];
                if ($type && $amount)
                    transferHistory($para);

                if ($type == 'debit' && $amount) {
                    $paymentPayload = [
                        "amount" => $amount,
                        "currency" => "INR",
                        "reference_id" => $save->ref_no,
                        "description" => "Amount Debit by Admin Shipment Weight Updated",
                        "metadata" => "",
                        "remarks" => [
                          "status" => 'Shipment Weight Updated',
                          "admin_comment" => $save->message,
                          "payment_date" => time(),
                          "payment_mode" => 'Shipment Weight Updated',
                          "payment_channel" => 'admin_shipment_weight_updated',
                          'channel'=> 'admin_shipment_weight_updated',
                          "shipment_id"=> $save->_id,
                          "shipment_ref_no"=> $save->ref_no
                        ]
                    ];
                    $wallet = new Wallet();
                    $result = $wallet->debitAmount($paymentPayload,$save->retailer_id);
                }

                if ($type == 'credit' && $amount) {
                    $paymentPayload = [
                        "amount" => $amount,
                        "currency" => "INR",
                        "reference_id" => $save->ref_no,
                        "description" => "Amount Credit by Admin Shipment Weight Updated",
                        "metadata" => "",
                        "remarks" => [
                          "status" => 'Shipment Weight Updated',
                          "admin_comment" => $save->message,
                          "payment_date" => time(),
                          "payment_mode" => 'Shipment Weight Updated',
                          "payment_channel" => 'admin_shipment_weight_updated',
                          'channel'=> 'admin_shipment_weight_updated',
                          "shipment_id"=> $save->_id,
                          "shipment_ref_no"=> $save->ref_no
                        ]
                    ];
                    $wallet = new Wallet();
                    $result = $wallet->creditAmount($paymentPayload,$save->retailer_id);
                }
                /*end passbook debit functionality*/
            }
            // return response(['status' => false, 'msg' => 'Weight not updated!']);  
            $msg1 = "$successCounter Shipment Weight updated successfully";
            $msg2 = $errorCounter > 0 ? "<br>$errorCounter Shipment Weight not updated!" : "";
            return response(['status' => true, 'msg' => $msg1 . $msg2]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function billGenrate(Request $request)
    {
        if (empty($request->shipment_ids))
            return back();

        $shipment_ids = explode(',', $request->shipment_ids);

        $query = Shipment::with('Pickup')->whereNotNull('awb')->whereNull('bill_generated');
        $query->whereIn('_id', $shipment_ids);
        $lists = $query->userAccess()->orderBy('created', 'DESC')->get();

        $franchisee_id = '';
        $retailer_id = '';
        $shipments = [];
        $total_gst = 0;
        $sub_total = 0;
        $grand_total = 0;

        $shipment_ids = [];
        $start_date = 0;
        $end_date = 0;
        foreach ($lists as $key => $list) {

            if ($key == 0)
                $end_date = $list->created;
            // $gstCharges = $list->all_charges['gst_charges'];
            $gstCharges = $list->all_charges['gst_amount'] ?? 0;
            $total_gst += $gstCharges;
            $freight =  $list->total_charges - $gstCharges;
            $sub_total += $freight;
            $grand_total += $list->total_charges;

            $shipments[] = [
                'date'        => !empty($list->exp_del_date) ? date('d M, Y', strtotime($list->exp_del_date)) : '', //$list->dFormat($list->created),
                'awb'         => !empty($list->lrn) ? $list->lrn : $list->awb,
                'origin'      => $list->Pickup->city ?? '',
                'destination' => $list->delivery['city'] ?? '',
                'box'         => count($list->invoices),
                'weight'      => $list->final_weight > $list->minimum_weight ? $list->final_weight : $list->minimum_weight,
                'freight'     => number_format($freight, 2)
            ];

            $shipment_ids[] = $list->_id;
            $retailer_id = $list->retailer_id ?? '';
            $franchisee_id = $list->franchisee_id ?? '';

            $lastKey = $lists->keys()->last();
            if ($key == $lastKey)
                $start_date = $list->created;
        }

        // echo date('y-m-d', $start_date);
        // echo '<br>';
        // echo date('y-m-d', $end_date);

        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['creditHistories'] = TransferHistory::where('outlet_id', $request->outlet_id)->whereBetween('created', [$start_date, $end_date])->where('type', 'credit')->get();

        //  pr($data['creditHistories']->toArray());

        $bill_no  = time();
        $save = new ShipmentBill();
        $save->bill_no      = $bill_no;
        $save->shipment_ids = $shipment_ids;
        $save->bill_amount  = $grand_total;
        $save->retailer_id  = $retailer_id;
        $save->outlet_id    = $request->outlet_id;
        if (!empty($franchisee_id))
            $save->franchisee_id = $franchisee_id;
        $save->sub_total    = $sub_total;
        $save->total_gst    = $total_gst;

        $data['shipments']   = $shipments;
        $data['total_gst']   = number_format($total_gst, 2);
        $data['sub_total']   = number_format($sub_total, 2);
        $data['grand_total'] = number_format($grand_total, 2);
        $data['bill_no'] = $bill_no;
        $data['created_date'] = $save->dFormat($save->created);

        //  $due_date = strtotime(trim($save->created) . " +5 days");
        $due_date = Carbon::createFromTimestamp(time())->addDays(5);

        $data['due_date'] =  $due_date->format('d M Y');

        $data['outlet'] = Outlet::find($request->outlet_id);

        //for getting franchisee if franchisee is logged in
        $data['franchisee'] = [];
        if (Auth::user()->role == 'franchisee') {
            $franchisee_id = Auth::user()->franchisee_id;
            $data['franchisee'] = Franchisee::where('_id', $franchisee_id)->first();
        }

        $dompdf = new Dompdf();
        $dompdf->loadHtml(View::make('admin.shipment.bill.pdf', $data)->render());
        $dompdf->setPaper('A4');
        $dompdf->render();

        $_path = 'b2c_shipment_bill/shipment_bill_' . $bill_no . '.pdf';

        $save->attachment = url($_path);
        $res = $save->save();

        if ($res) {
            if (!empty($shipment_ids)) {
                foreach ($shipment_ids as $id) {
                    $b2b_ship = Shipment::find($id);
                    $b2b_ship->bill_generated = 1;
                    $b2b_ship->bill_id        = $save->_id;
                    $b2b_ship->save();
                }
            }
            //generate price breakup in csv file
            $this->chargesCsv($save->_id);

            //start generate bll history
            $data = [
                'bill_id' => $save->_id,
                'amount' => $save->bill_amount,
                'retailer_id' => $save->retailer_id,
                'outlet_id' => $save->outlet_id,
            ];
            $this->savePaymentHistory($data);
            //end generate bll history
        }

        $pdfPath = public_path($_path);
        file_put_contents($pdfPath, $dompdf->output());
        $dompdf->stream('b2c_shipment_bill_' . $bill_no . '.pdf', ['Attachment' => true]);

        return $dompdf->stream();
    }


    public function reGenerateBill(Request $request, $bill_id)
    {
        try {

            $bill = ShipmentBill::find($bill_id);
            // $export = new BillShipmentExport(['shipment_ids' => $bill->shipment_ids, 'retailer_id' => $bill->retailer_id]);
            // return Excel::download($export, 'shipments1.csv');

            $query = Shipment::with('Pickup')->whereNotNull('awb');
            $query->where('outlet_id', $bill->outlet_id);
            $query->whereIn('_id', $bill->shipment_ids);
            $lists = $query->userAccess()->orderBy('created', 'DESC')->get();
            // pr($lists->toArray());die;
            $shipments = [];
            $total_gst = 0;
            $sub_total = 0;
            $grand_total = 0;

            $shipment_ids = [];
            $start_date = 0;
            $end_date = 0;
            foreach ($lists as $key => $list) {
                if ($key == 0)
                    $end_date = $list->created;
                // $gstCharges = !empty($list->gst_charge) ? $list->gst_charge : ($list->all_charges['gst_amount'] ?? 0);
                $gstCharges = $list->all_charges['gst_amount'] ?? 0;
                $total_gst += $gstCharges;
                $freight =  $list->total_charges - $gstCharges;
                $sub_total += $freight;
                $grand_total += $list->total_charges;

                $shipments[] = [
                    'date'        => !empty($list->exp_del_date) ? date('d M, Y', strtotime($list->exp_del_date)) : '', //$list->dFormat($list->created),
                    'awb'         => !empty($list->lrn) ? $list->lrn : $list->awb,
                    'origin'      => $list->Pickup->city ?? '',
                    'destination' => $list->delivery['city'] ?? '',
                    'box'         => count($list->invoices),
                    'weight'      => $list->final_weight > $list->minimum_weight ? $list->final_weight : $list->minimum_weight,
                    // 'gstPer'      => $list->all_charges['gst_per']??0,
                    // 'gst'         => $gstCharges,
                    'freight'     => number_format($freight, 2)
                ];

                $lastKey = $lists->keys()->last();
                if ($key == $lastKey)
                    $start_date = $list->created;
                // $shipment_ids[] = $list->_id;
                // $retailer_id = $list->retailer_i / d;
            }

            // echo date('y-m-d', $start_date);
            // echo '<br>';
            // echo date('y-m-d', $end_date);

            $data['start_date'] = $start_date;
            $data['end_date'] = $end_date;
            $data['creditHistories'] = TransferHistory::where('outlet_id', $bill->outlet_id)->whereBetween('created', [$start_date, $end_date])->where('type', 'credit')->get();
            // pr($data['creditHistories']->toArray());

            // $save = new ShipmentBill();
            // $save->bill_no      = $bill_no;
            // $save->shipment_ids = $shipment_ids;
            $bill->bill_amount  = $grand_total;
            // $save->retailer_id  = $retailer_id;
            // $save->outlet_id    = $request->outlet_id;
            // $save->start_date   = $startdate;
            // $save->end_date     = $enddate;
            $bill->sub_total    = $sub_total;
            $bill->total_gst    = $total_gst;

            $data['shipments']   = $shipments;
            $data['total_gst']   = number_format($total_gst, 2);
            $data['sub_total']   = number_format($sub_total, 2);
            $data['grand_total'] = number_format($grand_total, 2);
            $data['bill_no']     = $bill->bill_no;
            $bill_no  = $bill->bill_no;
            $date = !empty($bill->bill_date) ? $bill->bill_date : $bill->created;
            $data['created_date'] = $bill->dFormat($date);

            $due_date = Carbon::createFromTimestamp(time())->addDays(5);
            $data['due_date'] =  $due_date->format('d M Y');
            $data['outlet'] = Outlet::find($bill->outlet_id);

            //for getting franchisee if franchisee is logged in
            $data['franchisee'] = [];
            if (Auth::user()->role == 'franchisee') {
                $franchisee_id = Auth::user()->franchisee_id;
                $data['franchisee'] = Franchisee::where('_id', $franchisee_id)->first();
            }

            // return View::make('admin.shipment.bill.pdf', $data);
            $dompdf = new Dompdf();
            $dompdf->loadHtml(View::make('admin.shipment.bill.pdf', $data)->render());
            $dompdf->setPaper('A4');
            $dompdf->render();

            $_path = 'b2c_shipment_bill/shipment_bill_' . $bill_no . '.pdf';
            $bill->attachment = url($_path);
            $bill->modified = null;
            $res = $bill->save();
            if ($res) {
                //generate price breakup in csv file
                $this->chargesCsv($bill->_id);

                //start update bll history
                $data = [
                    'bill_id' => $bill->_id,
                    'amount' => $bill->bill_amount,
                    'retailer_id' => $bill->retailer_id,
                    'outlet_id' => $bill->outlet_id,
                ];
                $this->savePaymentHistory($data);
                //end update bll history
            }

            $pdfPath = public_path($_path);
            file_put_contents($pdfPath, $dompdf->output());
            $dompdf->stream('shipment_bill_' . $bill_no . '.pdf', ['Attachment' => true]);
            return $dompdf->stream();
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function F(Request $request)
    {
        $data['outlets'] = Outlet::userAccess()->get();

        $query = ShipmentBill::with('Outlet')->userAccess();
        if (!empty($request->outlet_id))
            $query->where('outlet_id', $request->outlet_id);

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $data['lists'] = $query->OrderBy('created', 'DESC')->paginate($perPage);
        $data['filter'] = $request->all();
        return view('admin/shipment/bill/bill_history', $data);
    }


    public function billShipment($id)
    {

        try {
            $bill = ShipmentBill::find($id);
            $shipment_ids = $bill->shipment_ids ?? array();

            $shipments = Shipment::userAccess()->whereIn('_id', $shipment_ids)->get();

            // <a href="javascript:void(0);" _id="' . $shipment->_id . '" class="text-info edit" title="Edit"><i class="fas fa-pencil-alt"></i></a>
            $shipmentsOption = Shipment::select('awb', '_id')->userAccess()->where('outlet_id', $bill->outlet_id)->whereNotNull('awb')->whereNull('bill_generated')->get();
            $option = '';
            foreach ($shipmentsOption as $shipment) {
                if ($shipment->awb) {
                    $option .= '<option value="' . $shipment->_id . '">' . $shipment->awb . '</option>';
                }
            }

            $tr = '<tr>';
            foreach ($shipments as $shipment) {
                $remove = '-';
                if (Auth::user()->isAdmin() || Auth::user()->isSupperAdmin())
                    $remove = '<a href="javascript:void(0);" _id="' . $id . '" shipment_id="' . $shipment->_id . '" class="text-danger remove" title="Remove"><i class="fas fa-trash-alt"></i></a>';

                $awb = !empty($shipment->lrn) ? $shipment->lrn : $shipment->awb;
                $exp_del_date = !empty($shipment->exp_del_date) ? date('d-m-Y', strtotime($shipment->exp_del_date)) : '';
                $tr .= '<tr>
            <td>' . $awb . '</td>
            <td>' . date('d-m-Y', $shipment->created) . '</td>
             <td>' . $exp_del_date . '</td>
            <td>' . $shipment->product_description . '</td>
            <td>' . $shipment->final_weight . '</td>
            <td>' . mSign($shipment->total_charges) . '</td>
            <td>' . ucwords(str_replace('_', ' ', $shipment->courier)) . '</td>
            <td>
            ' . $remove . '
            </td>
            </tr>';
            }

            $tr .= '</tr>';

            return response(['status' => true, 'html' => $tr, 'option' => $option]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function b2bBillAddShipment(Request $request, $id)
    {
        try {

            if (empty($request->ids) || !is_array($request->ids))
                return response(['status' => false, 'msg' => 'Shipment Ids must be in array!']);

            $bill = ShipmentBill::find($id);

            $exist_bill = $bill->shipment_ids;

            $shipment_ids = $request->ids;
            $mainArr = array_merge($exist_bill, $shipment_ids);

            $bill->shipment_ids = $mainArr;
            $bill->modified = 1;
            if (!$bill->save())
                return response(['status' => false, 'msg' => 'Shipment not Added!']);

            foreach ($request->ids as $id) {
                $Ship = Shipment::find($id);
                $Ship->bill_generated = 1;
                $Ship->bill_id        = $bill->_id;
                $Ship->save();
            }

            return response(['status' => true, 'msg' => 'Shipment Added Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function removeBillShipment(Request $request, $id)
    {
        try {
            $bill = ShipmentBill::find($id);

            $exist_bill = $bill->shipment_ids;

            $flipArr = array_flip($exist_bill);
            unset($flipArr[$request->shipment_id]);
            $mainArr = array_flip($flipArr);

            $bill->shipment_ids = $mainArr;
            $bill->modified = 1;
            if (!$bill->save())
                return response(['status' => false, 'msg' => 'Shipment not Removed!']);

            $save = Shipment::find($request->shipment_id);
            $save->bill_generated = null;
            $save->bill_id = null;
            $save->save();

            return response(['status' => true, 'msg' => 'Shipment Removed Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function sendBill($id)
    {
        try {

            $bill = ShipmentBill::find($id);
            $pdfAttachmentPath = $bill->attachment;
            $csvAttachmentPath = $bill->excel_attachment;

            $outlet = Outlet::select('email', '_id', 'retailer_name')->find($bill->outlet_id);
            if (empty($outlet))
                return response(['status' => false, 'msg' => 'Retailer not found.']);

            $to_email = $outlet->email ?? '';
            // $to_email = 'agraharibablu99@gmail.com';

            $subject = 'Shipment Bill';
            $data = [
                'subject' => $subject,
                'outlet' => $outlet->toArray(),
                'pdfAttachmentPath' => $pdfAttachmentPath,
                'csvAttachmentPath' => $csvAttachmentPath,
                'recipientEmail' => $to_email,
                'attachment' => 'both',
            ];

            $res = Mail::to($data['recipientEmail'])->send(new SendBill($data));

            // if ($res)
            return response(['status' => true, 'msg' => 'Bill sent to retailer email.']);

            // return response(['status' => false, 'msg' => 'Something weng wrong, Bill not sent.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function sendMail(Request $request)
    {
        $shipment_ids = $request->shipment_ids;
        $outlet_id    = trim($request->outlet_id);

        $outlet = Outlet::select('email', '_id', 'retailer_name', 'outlet_no')->find($outlet_id);
        if (empty($outlet))
            return response(['status' => false, 'msg' => 'Retailer not found.']);

        $export = new BillShipmentExport(['shipment_ids' => $shipment_ids]);

        $file_name = 'freight_statement_' . $outlet->outlet_no . '.csv';
        // $file_path = public_path('storage/' . $file_name);
        $res = Excel::store($export, $file_name, 'public');

        if ($res) {
            $attachmentPath = url('storage/' . $file_name);
            // echo $pdfPath;die;
            // $to_email = 'agraharibablu99@gmail.com';
            $to_email = $outlet->email ?? '';
            $subject = 'Freight Charges';
            $data = [
                'subject' => $subject,
                'outlet'  => $outlet->toArray(),
                'csvAttachmentPath' => $attachmentPath,
                'to'      => $to_email,
                'attachment' => 'csv',
            ];

            $res = Mail::to($data['to'])->send(new SendBill($data));

            return response(['status' => true, 'msg' => 'Mail send successfully!']);
        } else {
            return response(['status' => true, 'msg' => 'Something weng wrong, Mail not send.']);
        }
    }

    private function chargesCsv($id)
    {
        $bill = ShipmentBill::find($id);
        $export = new BillShipmentExport(['shipment_ids' => $bill->shipment_ids, 'retailer_id' => $bill->retailer_id]);

        $file_name = 'freight_statement_' . $bill->bill_no . '.csv';
        // $file_path = public_path('storage/' . $file_name); 
        $res = Excel::store($export, $file_name, 'public');

        if ($res) {
            $bill->excel_attachment = url('storage/' . $file_name);
            $bill->save();
            return true;
        }
        return false;
    }


    public function chargesCsvExport($bill_id)
    {
        $bill = ShipmentBill::find($bill_id);
        $file_name = 'freight_statement_' . $bill->bill_no . '.csv';
        $export = new BillShipmentExport(['shipment_ids' => $bill->shipment_ids, 'retailer_id' => $bill->retailer_id]);
        return Excel::download($export, $file_name);
    }


    public function freightExport(Request $request, $id)
    {
        $bill = ShipmentBill::find($id);
        $export = new BillShipmentExport(['shipment_ids' => $bill->shipment_ids, 'retailer_id' => $bill->retailer_id]);

        $file_name = 'freight_statement_' . $bill->bill_no . '.csv';
        $file_path = public_path('storage/' . $file_name);
        $res = Excel::store($export, $file_name, 'public');

        if ($res) {
            $bill->excel_attachment = url('storage/' . $file_name);
            $bill->save();

            return response()->download($file_path);
        }
    }


    private function savePaymentHistory($request)
    {
        //0-due
        //1-completed
        $request = (object)$request;
        $save = ShipmentBillPaymentHistory::userAccess()->where('bill_id', $request->bill_id)->where('status', 0)->first();
        if (empty($save))
            $save = new ShipmentBillPaymentHistory();

        $save->bill_id     = $request->bill_id;
        $save->amount      = (float)$request->amount;
        $save->due_amount  = (float)$request->amount;
        $save->retailer_id = $request->retailer_id;
        $save->outlet_id   = $request->outlet_id;
        if (Auth::user()->isFranchisee())
            $save->franchisee_id  = Auth::user()->_id;
        $save->status      = 0;
        $save->save();
    }

    public function paymentHistory(Request $request)
    {
        $data['outlets'] = Outlet::userAccess()->get();

        $query = ShipmentBillPaymentHistory::with('Bill')->userAccess();
        if (!empty($request->outlet_id))
            $query->where('outlet_id', $request->outlet_id);

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $data['lists'] = $query->OrderBy('created', 'DESC')->paginate($perPage);
        $data['filter'] = $request->all();
        return view('admin/shipment/bill/payment_history', $data);
    }

    public function ReceivedPayment(Request $request)
    {
        $id = $request->id;
        $paymentHistory = ShipmentBillPaymentHistory::find($id);

        $due_amount  = (float)$paymentHistory->due_amount;
        // $received_amount = $bill->received_amount ?? 0;

        $updateAmount = (float)$request->amount;

        $status = '';
        if ($updateAmount >= $due_amount) {
            $status = 1; //for completed
            $due_payable_amount = 0;

            //mark bill amount received
            $bill = ShipmentBill::find($paymentHistory->bill_id);
            $bill->payment_status = 'completed';
            $bill->save();
        } elseif ($updateAmount < $due_amount) {

            $due_payable_amount = $due_amount - $updateAmount;

            $save = new ShipmentBillPaymentHistory();
            $save->bill_id     = $paymentHistory->bill_id;
            $save->amount      = (float)$paymentHistory->amount;
            $save->due_amount  = (float)$due_payable_amount;
            $save->retailer_id = $paymentHistory->retailer_id;
            $save->outlet_id   = $paymentHistory->outlet_id;
            if (Auth::user()->isFranchisee())
                $save->franchisee_id  = Auth::user()->_id;
            $save->status      = 0; //for due
            $save->save();
            $status = 1;

            //mark bill amount partality completed
            $bill = ShipmentBill::find($paymentHistory->bill_id);
            $bill->payment_status = 'partially_completed';
            $bill->save();
        }

        $tds_amount = getPerValue($request->tds, $updateAmount);

        $paymentHistory->received_amount    = ((float)$request->amount - $tds_amount);
        // $paymentHistory->due_amount         = (float)$due_payable_amount;
        $paymentHistory->payment_date       = strtotime($request->payment_date);
        $paymentHistory->tds                = $request->tds;
        $paymentHistory->tds_amount         = $tds_amount;
        $paymentHistory->payment_comment    = $request->comment;
        $paymentHistory->status             = (int)$status;

        if ($paymentHistory->save()) {
            return response(['status' => true, 'msg' => 'Received Payment Marked Successfully!']);
        } else {
            return response(['status' => true, 'msg' => 'Something weng wrong.']);
        }
    }


    public function billShipmentListExport(Request $request, $type)
    {
        $outlets = Outlet::userAccess()->get();

        $outlet_id = $request->outlet_id;
        if (empty($request->outlet_id))
            $outlet_id = $outlets[0]->_id;

        $request->merge(['type' => $type, 'outlet_id' => $outlet_id]);

        $outlet = Outlet::find($outlet_id);
        $retailer_name = $outlet->retailer_name;

        $fileName = $retailer_name . '_bill_shipments.xlsx';
        return Excel::download(new BillShipmentListExport($request->all()), $fileName);
    }

    public function updateBillData(Request $request, $bill_id)
    {
        $bill = ShipmentBill::find($bill_id);

        if ($bill->bill_no == $request->bill_no && $request->type == 'billNo')
            return response(['status' => false, 'msg' => 'Bill No already exist!']);

        if (!empty($request->bill_no) && $request->type == 'billNo')
            $bill->bill_no = $request->bill_no;
        if (!empty($request->bill_date) && $request->type == 'billDate')
            $bill->bill_date = strtotime($request->bill_date);

        $bill->modified = 1;

        if ($bill->save()) {
            return response(['status' => true, 'msg' => 'Updated Successfully!']);
        } else {
            return response(['status' => false, 'msg' => 'Not updated.']);
        }
    }
}
