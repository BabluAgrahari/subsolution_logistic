<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Outlet;
use App\Models\ApiList;
use App\Models\Topup;
use App\Models\Transaction;

use App\Models\Remittance;
use App\Models\PackageCharges;
use App\Models\State;
use App\Models\Pincode;

use App\Models\Transaction\CustomerTrans;
use App\Models\Transaction\RetailerTrans;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        try {

            if (!empty($request->date_range)) {
                list($startdate, $enddate) = explode('-', $request->date_range);
                $start_date = strtotime(trim($startdate) . " 00:00:00");
                $end_date   = strtotime(trim($enddate) . " 23:59:59");
            } else {
                $end_date = strtotime(date('Y-m-d'));
                $start_date = strtotime('-30 days', $end_date);
                $startdate = strtotime(trim(date('Y-m-d 00:00:00', $start_date)));
                $enddate = strtotime(trim(date('Y-m-d 23:59:59', $end_date)));
                $request->merge(['date_range' => date('m/d/Y', $start_date) . '-' . date('m/d/Y', $end_date)]);
            }

            $data['filter'] = $request->all();
            $topups = Topup::userAccess()->where('status', 'pending')->get();
            $data['topup_request'] = $topups;

            $data['total_outlet'] = Outlet::userAccess()->count();
            $data['total_staff'] = User::where('role', 'staff')->count();

            // $remittances = Remittance::whereBetween('created', [$start_date, $end_date])->get();
            // $upCommingRemi = 0;
            // $completedRemi = 0;
            // foreach ($remittances as $remi) {
            //     if ($remi->status == 'pending') {
            //         $upCommingRemi += $remi->amount;
            //     } elseif ($remi->status == 'completed') {
            //         $completedRemi += $remi->amount;
            //     }
            // }
            // $data['completedRemi'] = $completedRemi;
            // $data['upCommingRemi'] = $upCommingRemi;


            $couriers = ApiList::select('_id', 'name')->userAccess()->orderBy('sort', 'ASC')->where('status', 1)->get();
            $data['couriers'] = $couriers;

            // $courierName = $request->courier;
            // if (empty($request->courier)) {
            //     $courierName = $couriers[0]->name ?? 0;
            // }

            $courierLoad = [];
            $courierStatus = [];

            foreach ($couriers as $api) {
                $apiname = str_replace('in_targos', 'Int', $api->name);
                $courier = ucwords(str_replace('_', ' ', $apiname));

                $statusArr = [];
                $shipCount = 0;
                $finalWeight = 0;

                foreach (config('global.status') as $status) {
                    $query = Shipment::select('final_weight', 'status', 'courier', '_id')->userAccess()->whereIn('courier', [ucfirst($api->name), strtolower($api->name), $api->name]);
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
                    $shipmentDataCount = Shipment::userAccess()->whereIn('delivery.pincode', array_unique($pincode))->whereBetween('created', [$start_date, $end_date])->count();
                    if ($shipmentDataCount > 0)
                        $stateShipment[] = ['state' => $state->state, 'shipment' => $shipmentDataCount];
                }
            }
            $data['stateShipment'] = $stateShipment;
            /*end state wise shipment*/


            /*start courier wise state shipment*/
            // $courierStateShipment = [];
            // foreach ($states as $state) {
            //     $pincodes = Pincode::select('pincode')->where('state_id', $state->_id)->get();
            //     if ($pincodes->isNotEmpty()) {
            //         $pincode = [];
            //         foreach ($pincodes as $pin) {
            //             $pincode[] = (string)$pin->pincode ?? 0;
            //         }
            //         $shipments = Shipment::whereIn('delivery.pincode', array_unique($pincode))->whereIn('courier', [ucfirst($courierName), strtolower($courierName), $courierName])->whereBetween('created', [$start_date, $end_date])->get();

            //         $finalWeight = 0;
            //         foreach ($shipments as $shipment) {
            //             $finalWeight += $shipment->final_weight ?? 0;
            //         }
            //         $shipmentCount  = $shipments->count();
            //         if ($shipmentCount > 0) {
            //             $courierStateShipment[] = ['state' => $state->state, 'weight' => $finalWeight, 'shipment' => $shipmentCount];
            //         }
            //     }
            // }
            // $data['courierStateShipment'] = $courierStateShipment;
            /*end courier wise state shipment*/




            $data['allShipment']  = Shipment::userAccess()->whereBetween('created', [$start_date, $end_date])->count();
            $data['allPending']   = Shipment::userAccess()->whereIn('status', ['accepted', 'success', 'draft', 'pending'])->whereBetween('created', [$start_date, $end_date])->count();
            $data['allInTransit'] = Shipment::userAccess()->where('status', 'in_transit')->whereBetween('created', [$start_date, $end_date])->count();
            $data['allDelivered'] = Shipment::userAccess()->where('status', 'delivered')->whereBetween('created', [$start_date, $end_date])->count();
            $data['allRto']       = Shipment::userAccess()->where('status', 'rto')->whereBetween('created', [$start_date, $end_date])->count();
            $data['allNdr']       = Shipment::userAccess()->where('status', 'ndr')->whereBetween('created', [$start_date, $end_date])->count();

            Session::forget('previewTransaction');
            Session::forget('transaction_ids');
            // pr($data);
            return view('admin.dashboard', $data);
        } catch (Exception $e) {
            return redirect('500');
        }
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
                    $weight[] =  number_format($finalWeight, 2, '.', '');
                    // $stateShipment[] = ['state' => $state->state, 'shipment' => $shipmentDataCount];
                }
            }
        }
        return response(['status' => true, 'weight' => $weight, 'state' => $stateData, 'shipment' => $shipmentData]);
        // $data['stateShipment'] = $stateShipment;
    }

    public function commentedFunction()
    {

        // /*start zone wire courier*/
        // $outlets = Outlet::select('package_ids')->get();

        // $package_ids = [];
        // foreach ($outlets as $outlet) {
        //     if (!empty($outlet->package_ids) && is_array($outlet->package_ids)) {
        //         foreach ($outlet->package_ids as $package_id) {
        //             $package_ids[] = $package_id;
        //         }
        //     }
        // }
        // $packageCharges = PackageCharges::with(['ToZone'])->whereIn('package_id', array_unique($package_ids))->whereIn('api_id', $api_ids)->get();

        // $zoneShipment = [];
        // foreach ($packageCharges as $charge) {
        //     $pincodes = Pincode::select('pincode')->whereIn('city_id', array_unique($charge->ToZone->city_ids ?? array()))->get();
        //     $pincode = [];
        //     foreach ($pincodes as $pin) {
        //         $pincode[] = (string)$pin->pincode ?? 0;
        //     }
        //     $shipmentDataCount = Shipment::whereIn('delivery.pincode', array_unique($pincode))->count();
        //     $zoneShipment[] = ['zone' => $charge->ToZone->name, 'shipment' => $shipmentDataCount];
        // }

        // $data['zoneShipment'] = $zoneShipment;
        /*end zone wire courier*/
    }
    public function export(Request $request)
    {
        try {
            $file_name = 'transaction-report';

            $delimiter = ","; //dfine delimiter

            if (!file_exists('exportCsv')) //
                mkdir('exportCsv', 0777, true);

            $f = fopen('exportCsv/' . $file_name . '.csv', 'w'); //open file

            $transactionArray = [
                'Has ID',
                'Transaction ID',
                'Customer Name',
                'Customer Phone',
                'Mode',
                'Amount',
                'Fees',
                'Beneficiary',
                'IFSC',
                'Account No.',
                'Bank Name',
                'Channel',
                'UTR Number',
                'Status',
                'Datetime'
            ];

            fputcsv($f, $transactionArray, $delimiter); //put heading here

            $query = Transaction::where('status', 'pending');
            $transactions = $query->orderBy('created', 'DESC')->get();

            $transactionArr = [];
            foreach ($transactions as $transaction) {

                $payment = (object)$transaction->payment_channel;

                $transaction_val[] = $transaction->_id;
                $transaction_val[] = $transaction->transaction_id;
                $transaction_val[] = ucwords($transaction->sender_name);
                $transaction_val[] = $transaction->mobile_number;
                $transaction_val[] = ucwords(str_replace('_', ' ', $transaction->type));
                $transaction_val[] = $transaction->amount;
                $transaction_val[] = (!empty($transaction->transaction_fees)) ? $transaction->transaction_fees : '';
                $transaction_val[] = ucwords($transaction->receiver_name);
                $transaction_val[] = (!empty($payment->ifsc_code)) ? $payment->ifsc_code : '';
                $transaction_val[] = (!empty($payment->account_number)) ? $payment->account_number : $payment->upi_id;
                $transaction_val[] = (!empty($payment->bank_name)) ? $payment->bank_name : '';
                $transaction_val[] = (!empty($transaction->response['payment_mode'])) ? $transaction->response['payment_mode'] : '';
                $transaction_val[] = (!empty($transaction->response['utr_number'])) ? $transaction->response['utr_number'] : '';
                $transaction_val[] = strtoupper($transaction->status);
                $transaction_val[] = date('Y-m-d H:i:s A', $transaction->created);

                $transactionArr = $transaction_val;

                fputcsv($f, $transactionArr, $delimiter); //put heading here
                $transaction_val = [];
            }
            // Move back to beginning of file
            fseek($f, 0);

            // headers to download file
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $file_name . '.csv"');
            readfile('exportCsv/' . $file_name . '.csv');

            //remove file form server
            $path = 'exportCsv/' . $file_name . '.csv';
            if (file_exists($path))
                unlink($path);
        } catch (Exception $e) {
            return redirect('500');
        }
    }


    public function import()
    {
        try {
            $filename = $_FILES['file']['name'];

            if (!empty($filename)) {
                $file = fopen($_FILES['file']['tmp_name'], "r");
                $ctr = 1;
                while (($getData = fgetcsv($file, 10000, ",")) !== FALSE) {
                    if ($ctr != 1) {
                        if (!empty($getData[11]) && !empty($getData[12])) {
                            $response = ['payment_mode' => $getData[11], 'utr_number' => $getData[12], 'msg' => 'This is Approved.'];
                            $transaction = Transaction::find($getData[0]);
                            $transaction->status       = 'success';
                            $transaction->response     =  $response;
                            $transaction->save();
                        }
                    }
                    $ctr++;
                }
                return response(['status' => 'success', 'msg' => 'Status Updated Succcessfully!']);
            }
            return response(['status' => 'error', 'msg' => 'File not Found.']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    public function serverError()
    {

        return view('admin.500');
    }
}
