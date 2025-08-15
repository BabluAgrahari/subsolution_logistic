<?php

use App\Models\ApiList;
use App\Models\Charges;
use App\Models\CourierZone;
use App\Models\Franchisee;
use App\Models\Pincode;
use App\Models\Shipment;
use App\Models\PackageCharges;
use App\Models\Outlet;
use App\Models\TransferHistory;
use App\Models\User;
use App\Models\Webhook;
use Illuminate\Support\Facades\Auth;
use Ixudra\Curl\Facades\Curl;
use Illuminate\Support\Facades\Log;


if (!function_exists('uniqCode')) {
    function uniqCode($lenght)
    {
        // uniqCode
        if (function_exists("random_bytes")) {
            $bytes = random_bytes(ceil($lenght / 2));
        } elseif (function_exists("openssl_random_pseudo_bytes")) {
            $bytes = openssl_random_pseudo_bytes(ceil($lenght / 2));
        } else {
            throw new Exception("no cryptographically secure random function available");
        }
        return strtoupper(substr(bin2hex($bytes), 0, $lenght));
    }
}

if (!function_exists('singleFile')) {

    function singleFile($file, $folder)
    {
        if ($file) {
            if (!file_exists($folder))
                mkdir($folder, 0777, true);

            $destinationPath = public_path() . '/' . $folder;
            $profileImage = date('YmdHis') . "." . $file->getClientOriginalExtension();
            $file->move($destinationPath, $profileImage);
            $fileName = "$profileImage";
            return asset($folder . '/' . $fileName);
        }
        return false;
    }
}


if (!function_exists('pr')) {
    function pr($data)
    {
        echo "<pre>";
        print_r($data);
        echo '</pre>';
        die;
    }
}


if (!function_exists('profileImage')) {

    function profileImage()
    {
        $outlet_id = Auth::user()->outlet_id;
        $outlet = Outlet::select('profile_image')->find($outlet_id);
        return (!empty($outlet->profile_image)) ? asset('attachment') . '/' . $outlet->profile_image : asset('assets/profile/37.jpg');
    }
}


if (!function_exists('employeeImage')) {

    function employeeImage()
    {
        $user_id = Auth::user()->_id;
        $user = User::select('employee_img')->find($user_id);
        return (!empty($user->employee_img)) ? asset('attachment') . '/' . $user->employee_img : asset('assets/profile/37.jpg');
    }
}

if (!function_exists('transferHistory')) {
    // function transferHistory($retailer_id, $amount, $receiver_name, $payment_date, $status, $payment_mode, $transaction_type, $fees, $type, $remark = '', $bank_details = '')
    function transferHistory($request)
    {
        $request = (object)$request;

        $closing_amount = 0;
        $A_amount = User::select('available_amount', 'outlet_id', 'franchisee_id')->find($request->retailer_id);
        if (!empty($A_amount))
            $closing_amount = $A_amount->available_amount;

        $transferHistory = new TransferHistory();
        if (!empty($request->shipment_bill_id))
            $transferHistory->shipment_bill_id   = $request->shipment_bill_id;

        if (!empty($A_amount->franchisee_id))
            $transferHistory->franchisee_id = $A_amount->franchisee_id;

        $transferHistory->outlet_id      = $A_amount->outlet_id;
        $transferHistory->retailer_id    = $A_amount->_id;
        $transferHistory->amount         = $request->amount;
        $transferHistory->payment_date   = $request->date;
        $transferHistory->status         = 'success';
        $transferHistory->payment_mode   = $request->mode;
        $transferHistory->fees           = $request->fees;
        $transferHistory->type           = $request->type;
        $transferHistory->closing_amount = $closing_amount;
        if (!empty($request->shipment_id))
            $transferHistory->shipment_id    = $request->shipment_id;

        $transferHistory->remark         = $request->remark ?? '';

        $transferHistory->save();
    }
}


if (!function_exists('layout')) {
    function layout()
    {
        return (Auth::user()->role == 'admin' || Auth::user()->role == 'supperadmin' || Auth::user()->role == 'franchisee') ? 'admin.layouts.app' : (Auth::user()->role == 'staff' ? 'staff.layouts.app' : 'retailer.layouts.app');
    }
}

if (!function_exists('mSign')) {
    function mSign($val)
    {

        $val = ($val) ? number_format($val, 2, '.', '') : 0;

        return '&#x20b9;&nbsp;' . $val;
    }
}

if (!function_exists('spentTopupAmount')) {
    function spentTopupAmount($user_id, $amount)
    {
        try {
            $user = User::find($user_id);
            $avaliable_amount = ($user->available_amount) - ($amount);

            $spent_amount = ($user->spent_amount) + ($amount);

            $user->available_amount = $avaliable_amount;
            $user->spent_amount = $spent_amount;

            if ($user->save())
                return true;

            return false;
        } catch (Exception $e) {
            return false;
        }
    }
}


if (!function_exists('addTopupAmount')) {
    function addTopupAmount($user_id, $amount, $transaction_fees = 0, $reject = 0)
    {

        try {
            $user = User::find($user_id);

            $avaliable_amount = ($user->available_amount) + ($amount);

            $total_amount = ($user->total_amount) + ($amount);
            $spent_amount = $user->spent_amount;

            if ($reject && !empty($spent_amount)) {
                $t_amount = ($amount) + ($transaction_fees);
                $user->spent_amount = ($spent_amount) - ($t_amount);
                $avaliable_amount = ($avaliable_amount) + ($transaction_fees);
            } else {
                $user->total_amount     = $total_amount;
            }
            $user->available_amount = $avaliable_amount;

            if ($user->save())
                return true;

            return false;
        } catch (Exception $e) {
            return false;
        }
    }
}


if (!function_exists('ShipmentOption')) {
    function ShipmentOption()
    {
        $outlet = Outlet::select('shipment_option')->find(Auth::user()->outlet_id);
        if (!empty($outlet))
            return (object)$outlet->shipment_option;

        return false;
    }
}

if (!function_exists('outlet')) {
    function outlet()
    {
        $outlet = Outlet::find(Auth::user()->outlet_id);

        return $outlet;
    }
}


//for push data to using webhook url
function webhook($data)
{
    //get webhook url
    $webhook = Webhook::select('webhook_url')->where('retailer_id', $data->retailer_id)->first();

    $url = '';
    if (!empty($webhook))
        $url = $webhook->webhook_url;
    if (!empty($url)) {
        $response = Curl::to($url)
            ->withData(json_encode($data))
            ->post();
        return true;
    }
}

function verify_url($base_url)
{
    $url = Webhook::where('retailer_id', Auth::user()->_id)->where('type', 'base_url')->first();
    if (!empty($url->base_url) && $url->base_url == $base_url)
        return false;

    return true;
}


function getAPIName($id)
{
    return ApiList::find($id)->name;
}

//  function getDistance($addressFrom, $addressTo, $unit = ''){
//     // Google API key
//     $apiKey = 'AIzaSyBS7N6bugP8MssTKboANjmwS0XiRbPBxXo';

//     // Change address format
//     $formattedAddrFrom    = str_replace(' ', '+', $addressFrom);
//     $formattedAddrTo     = str_replace(' ', '+', $addressTo);

//     // Geocoding API request with start address
//     $geocodeFrom = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddrFrom.'&sensor=false&key='.$apiKey);
//     $outputFrom = json_decode($geocodeFrom);
//     if(!empty($outputFrom->error_message)){
//         return $outputFrom->error_message;
//     }

//     // Geocoding API request with end address
//     $geocodeTo = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddrTo.'&sensor=false&key='.$apiKey);
//     $outputTo = json_decode($geocodeTo);
//     if(!empty($outputTo->error_message)){
//         return $outputTo->error_message;
//     }

//     // Get latitude and longitude from the geodata
//     $latitudeFrom    = $outputFrom->results[0]->geometry->location->lat;
//     $longitudeFrom    = $outputFrom->results[0]->geometry->location->lng;
//     $latitudeTo        = $outputTo->results[0]->geometry->location->lat;
//     $longitudeTo    = $outputTo->results[0]->geometry->location->lng;

//     // Calculate distance between latitude and longitude
//     $theta    = $longitudeFrom - $longitudeTo;
//     $dist    = sin(deg2rad($latitudeFrom)) * sin(deg2rad($latitudeTo)) +  cos(deg2rad($latitudeFrom)) * cos(deg2rad($latitudeTo)) * cos(deg2rad($theta));
//     $dist    = acos($dist);
//     $dist    = rad2deg($dist);
//     $miles    = $dist * 60 * 1.1515;

//     // Convert unit and return distance
//     $unit = strtoupper($unit);
//     if($unit == "K"){
//         return round($miles * 1.609344, 2).' km';
//     }elseif($unit == "M"){
//         return round($miles * 1609.344, 2).' meters';
//     }else{
//         return round($miles, 2).' miles';
//     }
// }

function getDistance($from, $to, $unit = 'km')
{
    $curl = curl_init();
    $apiKey = 'AIzaSyBS7N6bugP8MssTKboANjmwS0XiRbPBxXo';
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://maps.googleapis.com/maps/api/distancematrix/json?units=" . $unit . "&origins=" . $from . "&destinations=" . $to . "&key=" . $apiKey . "",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            "cache-control: no-cache",
            "postman-token: fb4c7470-70d5-372b-9561-771d1f8bd73f"
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        return "cURL Error #:" . $err;
    } else {
        if (isset(json_decode($response)->rows[0])) {
            return str_replace('km', '', json_decode($response)->rows[0]->elements[0]->distance->text);
        } else {
            return $response;
        }
    }
}

// function getSlabRate($km, $apiId)
// {
//     $slab = Outlet::where('api_id', $apiId)->first()->bank_charges;
//     foreach($slab as $key => $val) {
//         if($km >= $val['from_amount'] &&  $km <= $val['to_amount']) {
//             return $val['charges'];
//         }
//     }

//     return 0;
// }


function rmvSpecialChar($string)
{
    $special_characters = ['&', '\\', '%', '#', ';', '/', ',', '_'];
    // Remove the special characters from the string
    return str_replace($special_characters, '', $string);
}

function checkWallet($retailer_id, $amount)
{
    $user = User::find($retailer_id);
    if (empty($user))
        return false;

    $exist_amount = $user->available_amount;

    $outlet = Outlet::select('account_type', 'limit_amount')->find($user->outlet_id);

    if ($outlet->account_type == 'prepaid') {
        $amount = (int)$outlet->limit_amount + $amount;
    } elseif ($outlet->account_type == 'postpaid') {
        $exist_amount = (int)$outlet->limit_amount + $exist_amount;
    }

    if ($exist_amount < $amount)
        return false;

    return true;
}

function getSlabRate($from, $to, $apiId, $weight, $vol_weight)
{
    try {

        $slab = Outlet::where('api_id', $apiId)->first()->bank_charges;
        $vol_weight = $vol_weight / 1000;
        $weight = $weight / 1000;

        foreach ($slab as $charge) {
            if (in_array($from, $charge['from_state']) && in_array($to, $charge['from_state'])) {
                foreach ($charge['weight_range'] as $data) {
                    if ($vol_weight > $weight) {
                        if ($data['min_weight'] <= $vol_weight && $data['max_weight'] >= $vol_weight) {
                            return $data['charges'];
                        }
                    } else {
                        if ($data['min_weight'] <= $weight && $data['max_weight'] >= $weight) {
                            return $data['charges'];
                        }
                    }
                }
            } else {
                return 'No Charges Available.';
            }
        }
    } catch (Exception $e) {
        return 'No Charges Found.';
    }
}

function getState($country = "IN")
{
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.countrystatecity.in/v1/countries/' . $country . '/states',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => array(
            'X-CSCAPI-KEY: TjI0c3NLbVFSUmRUckZhdlY2cmROSjNsSmFQR2RjRkR0YTEyTk5KQg=='
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);
    // pr($response);die;
    return json_decode($response);
}


function weightWitCft($data = array())
{
    if (empty($data))
        return 0;
    $data = (object)$data;
    $outlet_id = $data->outlet_id ?? Auth::user()->outlet_id;
    // $result = Charges::where('type', 'weight')->where('outlet_id', $outlet_id)->whereIn('api', [ucfirst($data->api), $data->api])->where('from_zone_id', $data->from_zone_id ?? '')->where('to_zone_id', $data->to_zone_id ?? '')->first();

    $outlet = Outlet::select('package_ids')->find($outlet_id);
    $package_ids = $outlet->package_ids ?? array();

    $result = PackageCharges::whereIn('package_id', $package_ids)->where('from_zone_id', $data->from_zone_id ?? '')
        ->whereIn('api', [ucfirst($data->api), $data->api])
        ->where('to_zone_id', $data->to_zone_id ?? '')->first();
    // Log::info('Cft Charge'.$data->api,[$data]);
    $cft = $result->cft ?? 7;

    return ($data->weight) * $cft;
}


function getMinWeight($data)
{
    $data = (object)$data;
    $outlet_id = $data->outlet_id;
    $query     = Charges::select('minimum_weight')->where('type', 'weight')->where('outlet_id', $outlet_id)->where('api', ucfirst($data->api));
    $result    = $query->where('from_zone_id', $data->from_zone_id)->where('to_zone_id', $data->to_zone_id)->first();
    return $result->minimum_weight ?? 0;
}

function charge($data, $type = false, $api = '')
{
    if (!$type)
        return false;

    $data = (object)$data;
    $outlet_id = $data->outlet_id ?? Auth::user()->outlet_id;

    $charges = 0;
    $addon_price = 0;

    if ($type == 'weight') {
        $query = Charges::where('type', $type)->where('outlet_id', $outlet_id);
        if (!empty($api)) {
            $query->where('api', $api ?? '');
        } else {
            $query->where('api', $data->api ?? '');
        }

        $result = $query->where('from_zone_id', $data->from_zone_id ?? '')->where('to_zone_id', $data->to_zone_id ?? '')->first();
        //echo 'ooooo';
        // pr($result);
        //  die;

        // echo $data->from_state;
        // echo $data->to_state;die;
        if (empty($result))
            return 0;
        // pr($result->toArray());
        // $new_charges = $result->charges;
        // $keys = array_column($new_charges, 'weight');
        // array_multisort($keys, SORT_DESC, $new_charges);

        $charges1 = 0;
        // if (!empty($new_charges)) {
        //     foreach ($new_charges as $charge) {
        //$data->weight = ($data->weight) * $result->cft;
        // pr($data);
        // pr($result->minimum_weight);die;
        if ($data->weight <= $result->minimum_weight) {
            return $result->weight_charge;
        } else {
            $charges1 = $result->weight_charge;
            // pr($result->weight_charge);die;
            $addon_weight = $result->addon_weight;
            $weight = $data->weight - $result->minimum_weight;
            // if ($addon_weight <= $weight) {
            // $addonCount = $weight / $addon_weight;.
            $addonCount = $data->weight / $addon_weight;
            $addon_price = ceil($addonCount) * $result->addon_charge;
            // } else {
            //     $addon_price = $result->addon_charge;
            // }
        }

        if ($charges1 > $addon_price) {
            return $charges1;
        } else {
            return $addon_price;
        }
        // pr($addon_price);


    } else if ($type == 'insurance') {
        $query = Charges::where('type', $type)->where('outlet_id', $outlet_id);
        if (!empty($api)) {
            $query->where('api', $api);
        } else {
            $query->where('api', $data->api);
        }
        $result = $query->get();
        // pr($result);die;
        foreach ($result as $res) {
            if ($res->charge_type == 'flat') {
                if ($res->from_amount <= $data->amount && $res->to_amount >= $data->amount) {
                    $charges = $res->charge;
                    break;
                }
            } else if ($res->charge_type == 'persantage') { //calculate persantage here

                if ($res->from_amount <= $data->amount && $res->to_amount >= $data->amount) {
                    $charges = ($res->charge / 100) * $data->amount;
                    break;
                }
            }
        }
    }
    // pr($charges);die;
    return $charges;
}


function fscCharge($amount = 0, $outlet_id = false)
{

    if (!$outlet_id)
        $outlet_id = Auth::user()->outlet_id;

    $outlet = Outlet::select('fsc_charge')->find($outlet_id);
    $fac = $outlet->fsc_charge ?? 0;

    if ($fac == 0) {
        return  0 * $amount;
    } else {
        return ($fac / 100) * $amount;
    }
}


function codCharge($amount = 0, $outlet_id = false)
{
    if (!$outlet_id)
        $outlet_id = Auth::user()->outlet_id;

    $outlet = Outlet::select('min_cod_charge', 'cod_charge_per')->find($outlet_id);

    $min_cod_charge = (float)$outlet->min_cod_charge;
    $cod_charge_per = (float)$outlet->cod_charge_per;

    $per_charge = 0;
    if ($cod_charge_per) {
        $per_charge = ((float)$outlet->cod_charge_per * $amount) / 100;
    }

    if ($per_charge < $min_cod_charge) {
        return $min_cod_charge;
    } else {
        return $per_charge;
    }
}

function fovCharge($amount = 0, $outlet_id = false)
{
    if (!$outlet_id)
        $outlet_id = Auth::user()->outlet_id;

    $outlet = Outlet::select('min_fov_charge', 'fov_charge_per', 'fov_type')->find($outlet_id);

    $min_fov_charge = $outlet->min_fov_charge;

    $fov_charge_per = $outlet->fov_charge_per;

    $per_charge = 0;
    if ($fov_charge_per) {
        $per_charge = ($outlet->fov_charge_per / 100) * $amount;
    }

    if ($per_charge < $min_fov_charge) {
        return $min_fov_charge;
    } else {
        return $per_charge;
    }
}

function docketCharge($outlet_id = false)
{
    if (!$outlet_id)

        $outlet_id = Auth::user()->outlet_id;
    $outlet = Outlet::find($outlet_id);

    return $outlet->docket_charge ?? 0;
}

function findGST($amount = 0, $outlet_id = false)
{
    if (!$outlet_id)
        $outlet_id = Auth::user()->outlet_id;

    $outlet = Outlet::select('gst', 'account_type')->find($outlet_id);

    $_gstPer = $outlet->gst ?? 18;

    return ($_gstPer / 100) * $amount;
}
function daterange($data)
{

    if (!empty($data['date_range'])) {
        $dateRange = $data['date_range'];
        $date = explode('-', $dateRange);
        list($start_date, $end_date) = $date;
        $start_date = date('m/d/Y', strtotime(trim($start_date)));
        $end_date   = date('m/d/Y', strtotime(trim($end_date)));
    } else {
        // strtotime('-29 days', 
        $crrMonth = date('2023-01-01'); //(date('Y-m-d'));
        $start_date = (trim(date("m/d/Y", strtotime($crrMonth))));
        $end_date   = (trim(date('m/d/Y')));
    }

    return '
    <input type="text" name="date_range" id="daterange-btn" class="form-control-sm form-control" value="' . $start_date . ' - ' . $end_date . '" />';
}

function riskCharges($invoices, $data)
{
    $data = (object)$data;
    $outlet_id = $data->outlet_id ?? Auth::user()->outlet_id;
    $charges_amount = 0;

    if (!empty($invoices)) {
        //pr($invoices);
        foreach ($invoices as $invoice) {
            $charges = Charges::where('type', 'insurance')->where('inc_type', (string)$data->inc_type)->where('status', '1')->where('outlet_id', $outlet_id)->get();

            if ($charges->count() !== 0) {
                foreach ($charges  as $charge) {
                    // pr($charge);

                    if ((int)$invoice['invoice_amount'] <= (int)$charge->to_amount  && (int)$invoice['invoice_amount'] >=  (int)$charge->from_amount) {

                        // pr($charge->charge_type);
                        if ($charge->charge_type == 'flat') {

                            $charges_amount = $charges_amount + $charge->charge;
                        } else {
                            $charges_amount = $charges_amount + ((int)$invoice['invoice_amount'] * $charge->charge) / 100;
                        }
                        break;
                    }
                    // pr($charge);
                }
            }
        }
    }
    return $charges_amount;
}
function shipment_other_charges($data, $other_type)
{
    $data = (object)$data;
    $charges_amount = 0;
    $outlet_id = $data->outlet_id ?? Auth::user()->outlet_id;
    $charges = Charges::where('type', 'other-charges')->where('other_type', $other_type)->where('status', '1')->where('outlet_id', $outlet_id)->get();
    if ($charges->count() !== 0) {
        foreach ($charges as $charge) {
            if ($data->weight <= $charge->max_kg  && $data->weight >=  $charge->min_kg) {
                if ($charge->charge_type == 'flat') {
                    $charges_amount = $charges_amount + $charge->charge;
                } else {
                    $charges_amount = $charges_amount + ($data->weight * $charge->charge);
                }
                break;
            }
        }
    }
    return $charges_amount;
}

function getPerValue($_per, $amount)
{
    return ($_per / 100) * $amount;
}


function getZoneId($pincode, $api_id)
{
    $pincode = Pincode::select('city_id', '_id')->where('pincode', (int)$pincode)->first();
    $city_id = $pincode->city_id ?? '';

    $zone = CourierZone::select('_id')->where('city_ids', 'all', [$city_id])->where('api_id', $api_id)->first();

    return $zone->_id ?? '';
}


function disputeCount()
{
    $count = Shipment::where('is_dispute', 1)->where('status', '!=', 'cancelled')->userAccess()->count();
    return $count ?? 0;
}

function franchisee()
{
    $franchisee = Franchisee::where('user_id', Auth::user()->franchisee_id)->first();
    return $franchisee;
}
