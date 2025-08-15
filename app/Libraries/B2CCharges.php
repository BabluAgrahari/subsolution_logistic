<?php

namespace App\Libraries;

use App\Models\B2BShipment;
use App\Models\ZoneArea;
use App\Models\Pincode;
use App\Models\Charges as ChargesModal;
use App\Models\PackageCharges;
use App\Models\Api\SubExpress;
use App\Models\DistanceCharges;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Outlet;
use App\Models\WeightDiscount;
use Illuminate\Http\Request;

class B2CCharges
{

    public function calculatedCharge($weight, $outlet_id = '', $otherArray = array())
    {
        $request = array('weight' => $weight, 'outlet_id' => $outlet_id);

        // $reverse_pick_charges = 0; //$this->otherCharges($request, 'Reverse Pick Charges');
        // $reattempt_charges = 0; //$this->otherCharges($request, 'Reattempt');

        $first_mile_charges = 0;
        $oda_charges = 0;
        $other_charges = 0;
        $handling_charges = 0;
        if (in_array(strtolower($otherArray['api_name']), ['delhivery'])) {

            $first_mile_charges = $this->otherCharges($request, 'First Mile Charges');
            $handling_charges = $this->otherCharges($request, 'Handling Charges');

            if (!empty($otherArray['pincode'])) {
                $zone_area = Pincode::select('is_oda', 'hill_status','pincode')->where('pincode', (int) $otherArray['pincode'])->first();
                if (!empty($zone_area->is_oda)) {
                    $oda_charges = $this->otherCharges($request, 'oda');
                }
                if (!empty($zone_area->hill_status)) {
                    $other_charges = $this->otherCharges($request, 'Other Charge');
                }
            }
        }

        // $weight_charge = $this->weightCharges($weight, $outlet_id, $otherArray);
        // //get getting outlet
        // $outlet = Outlet::select('gst', 'fsc_charge', 'docket_charge')->find($outlet_id);

        //get getting outlet
        $outlet = Outlet::select('gst', 'fsc_charge', 'docket_charge', 'package_ids', 'commission_type', 'commission_amount')->find($outlet_id);

        $otherArray['commission_type']   = $outlet->commission_type;
        $otherArray['commission_amount'] = $outlet->commission_amount;
        $weightChargeArr = $this->weightCharges($weight, $outlet_id, $otherArray, $outlet->package_ids ?? array());

        $weight_charge = $weightChargeArr['charge'] ?? 0;
        $without_commision_charge = $weightChargeArr['without_commision_charge'] ?? 0;
        $commission_amount = $weightChargeArr['commission_amount'] ?? 0;
        $charge_type = $weightChargeArr['type']??'';

        $discountAmount = $this->weightDiscount($otherArray['api_name'], $weight, $weight_charge);
        $withDiscountWeightCharge = $weight_charge;
        $weight_charge = $weight_charge - $discountAmount;


        $fsc_charge = $this->fscCharges(['type' => 'fsc', 'amount' => $weight_charge, 'api_name' => $otherArray['api_name'], 'outlet_id' => $outlet_id]);
        // $docket_charge = $outlet->docket_charge ?? 0;
        $docket_charge = $this->fscCharges(['type' => 'docket', 'amount' => $weight_charge, 'api_name' => $otherArray['api_name'], 'outlet_id' => $outlet_id]);


        //for getting risk charges
        $risk_charges = 0;
        $risk_type = '';
        if (in_array(strtolower($otherArray['api_name']), ['delhivery'])) {
            $risk_type = $otherArray['risk_type'] ?? '';
            $invoices = $otherArray['invoices'] ?? array();
            if (!empty($risk_type) && !empty($invoices)) {
                $incType = $risk_type == 'owner_risk' ? 1 : 0;
                $risk_charges = $this->riskCharges($invoices, ['inc_type' => $incType, 'outlet_id' => $outlet_id]);
            }
        }

        // $insurance_charge = 0;
        // $charges = $weight_charge + $insurance_charge + $fsc_charge + $docket_charge + $risk_charges + $first_mile_charges + $handling_charges + $oda_charges + $other_charges + $reverse_pick_charges + $reattempt_charges;

        $cod_charge = 0;
        if (!empty($otherArray['cod_amount'])) {
            $otherArray['amount'] = $otherArray['cod_amount'];
            $otherArray['outlet_id'] = $outlet_id;
            $cod_charge = $this->codCharge($otherArray);
        }

        $charges = $weight_charge + $fsc_charge + $docket_charge + $first_mile_charges + $risk_charges + $oda_charges + $other_charges + $handling_charges + $cod_charge;
        $gst_amount = $this->findGST(['amount' => $charges, 'gst' => $outlet->gst ?? 0]);

        // Log::info('calcuation-charges-'.$otherArray['api_name'],[$charges]);
        $chargesBreakup = [
            'charge_type'             => $charge_type,
            'first_mile_charges'      => $first_mile_charges,
            'handling_charges'        => $handling_charges,
            // 'reverse_pick_charges' => $reverse_pick_charges,
            // 'reattempt_charges'    => $reattempt_charges,
            'oda_charges'             => $oda_charges,
            'hill_charges'            => $other_charges,
            'cod_charge'              => $cod_charge,
            'without_commision_weight_charge' => $without_commision_charge,
            'without_discount_weight_charge' => $withDiscountWeightCharge,
            'weight_discount_charge'  => $discountAmount,
            'total_weight'            => $weight,
            'weight_charge'           => $weight_charge,
            'commission_amount'       => $commission_amount,
            'fsc_charge'              => $fsc_charge,
            'docket_charge'           => $docket_charge,
            'risk_type'               => $risk_type,
            'risk_charges'            => $risk_charges,
            // 'insurance_charge' => $insurance_charge,
            'gst_per'                 => $outlet->gst ?? 0,
            'gst_amount'              => $gst_amount,
            'sub_total'               => $charges,
            'total_charges'           => $charges + $gst_amount,
        ];
        // Log::info('calcuation1-' . $otherArray['api_name'], [$chargesBreakup]);
        // pr($chargesBreakup);
        return ['totalCharges' => $charges + $gst_amount, 'allCharges' => $chargesBreakup];
        // return number_format($gst_amount + $charges, 2);
    }

    public function otherCharges($request, $type)
    {
        $request = (object) $request;
        // echo $type;
        $weight = $request->weight;
        $other_type = $type;
        $outlet_id = $request->outlet_id;

        $charges_amount = 0;
        $charges = ChargesModal::select('max_kg', 'min_kg', 'charge_type', 'charge', 'outlet_id', 'other_type')
            ->where('type', 'other-charges')
            ->where('other_type', $other_type)
            ->whereIn('status', ['1', 1])
            ->where('outlet_id', $outlet_id)->get();
        // echo "work";
        // pr($charges->toArray());
        // Log::info('delhivery other Charege',[$charges]);
        foreach ($charges as $chargeVal) {
            if ($weight <= $chargeVal->max_kg && $weight >= $chargeVal->min_kg) {
                if ($chargeVal->charge_type == 'flat') {
                    $charges_amount = $charges_amount + $chargeVal->charge;
                } else {
                    $charges_amount = $charges_amount + ($weight * $chargeVal->charge);
                }
                break;
            }
        }
        return $charges_amount;
    }


    public function weightCharges($weight, $outlet_id, $request, $package_ids = array())
    {
        $request = (object) $request;
        $api_name = $request->api_name;
        $from_zone_id = $request->from_zone_id;
        $to_zone_id = $request->to_zone_id;
        $type = $request->type;
        $distance = !empty($request->distance) ? $request->distance : 1000;

        $charges = 0;
        $addon_price = 0;
        if ($type == 'weight' || $type == "distance") {
            if ($type == 'distance') {

                $query = ChargesModal::where('type', 'b2c_charge')->where('outlet_id', $outlet_id)->whereIn('api', [ucfirst($api_name), $api_name]);
                $result = $query->where('from_km', '<', (int)$distance)->where('to_km', '>', (int)$distance)->first();
                // print_r($result);
                // die;
                if (empty($result)) {

                    $query1 = DistanceCharges::whereIn('api', [ucfirst($api_name), $api_name]);
                    $query1->where('from_km', '<', (int)$distance)->where('to_km', '>', (int)$distance);
                    $result = $query1->first();
                }
                $charge_type = 'distance';
            } else {

                //get primary weight charges here
                $res = $this->primaryWightCharges($weight, $outlet_id, $request);
                if (!empty($res) && is_array($res))
                    return $res;

                $result = PackageCharges::whereIn('package_id', $package_ids)->where('from_zone_id', $from_zone_id ?? '')
                    ->whereIn('api', [ucfirst($api_name), $api_name])
                    ->where('to_zone_id', $to_zone_id ?? '')->whereIn('status', ['1', 1])->first();

                Log::info('get Backend Charges-' . $api_name, [$result]);
                //if not find weight charges than check in distance
                $charge_type = 'package_charge';
                if (empty($result)) {
                    $result = $this->getFromDistance($api_name, $distance);
                    $charge_type = 'package_charge_distance';
                }
            }

            if (empty($result))
                return 0;

            $charges1 = $result->weight_charge ?? 0;
            $addon_weight = $result->addon_weight;
            $addonCount = (float)$weight / (float)$addon_weight;
            $addon_price = ceil($addonCount) * $result->addon_charge;

            $staff_commission = $this->staffCommission($request->commission_type, $request->commission_amount, $addonCount, $result->addon_charge);

            if ($charges1 > $addon_price) {
                // return $charges1;
                return ['charge' => $charges1 + $staff_commission, 'type' => $charge_type, 'without_commision_charge' => $charges1, 'commission_amount' => $staff_commission];
            } else {
                // return $addon_price;
                return ['charge' => $addon_price + $staff_commission, 'type' => $charge_type, 'without_commision_charge' => $addon_price, 'commission_amount' => $staff_commission];
            }
        }
        return ['charge' => 0, 'without_commision_charge' => 0, 'commission_amount' => 0];
    }


    private function getFromDistance($api_name, $distance)
    {
        $query = DistanceCharges::whereIn('api', [ucfirst($api_name), $api_name]);
        $query->where('from_km', '<', (int)$distance)->where('to_km', '>=', (int)$distance);
        $result = $query->first();
        Log::info('getFromDistance-'.$api_name.'-'.$distance,[$result]);
        return !empty($result) ? $result : 0;
    }


    //for staff commission
    private function staffCommission($type, $value, $addonCount, $addon_charge)
    {
        if (empty($type) || empty($value))
            return 0;

        if ($type == 'persantage') {
            $_per = $value;
            $amount =  ($_per / 100) * $addon_charge;
        } else {
            $amount = $value;
        }
        return ($amount) * $addonCount;
        // return $total_amount + $addon_charge;
    }

    private function primaryWightCharges($weight, $outlet_id, $request)
    {
        // Log::info('Primary charge',['info']);
        $request = (object) $request;
        $api_name = $request->api_name;
        $from_zone_id = $request->from_zone_id;
        $to_zone_id = $request->to_zone_id;

        $addon_price = 0;
        $query = ChargesModal::where('outlet_id', $outlet_id)->whereIn('api', [ucfirst($api_name), $api_name]);
        $query->where('type', 'weight')->where('from_zone_id', $from_zone_id ?? '')->where('to_zone_id', $to_zone_id ?? '')->whereIn('status', ['1', 1]);
        $result = $query->first();
        // Log::info('Result - '.$api_name,[$result]);
        if (empty($result))
            return false;

        $charges1 = $result->weight_charge;
        $addon_weight = $result->addon_weight;
        $addonCount = (float)$weight / (float)$addon_weight;
        $addon_price = ceil($addonCount) * $result->addon_charge;

        $staff_commission = $this->staffCommission($request->commission_type, $request->commission_amount, $addonCount, $result->addon_charge);
        if ($charges1 > $addon_price) {
            Log::info('Primary Weight charge1-' . $api_name, [['charge' => $charges1 + $staff_commission, 'without_commision_charge' => $charges1, 'commission_amount' => $staff_commission]]);
            return ['charge' => $charges1 + $staff_commission, 'type' => 'outlet_weight', 'without_commision_charge' => $charges1, 'commission_amount' => $staff_commission];
        } else {
            Log::info('Primary Weight charge2-' . $api_name, [['charge' => $addon_price + $staff_commission, 'without_commision_charge' => $addon_price, 'commission_amount' => $staff_commission]]);
            return ['charge' => $addon_price + $staff_commission, 'type' => 'outlet_weight', 'without_commision_charge' => $addon_price, 'commission_amount' => $staff_commission];
        }
    }

    public function findGST($request)
    {
        $request = (object) $request;
        $_gstPer = $request->gst ?? 18;
        return ($_gstPer / 100) * $request->amount;
    }

    // public function fscCharge($request)
    // {
    //     $request = (object) $request;
    //     $fsc = $request->fsc_charge ?? 0;
    //     if ($fsc == 0) {
    //         return 0 * $request->amount;
    //     } else {
    //         return ($fsc / 100) * $request->amount;
    //     }
    // }

    public function fscCharges($request)
    {
        $request = (object) $request;
        $amount = $request->amount;
        $apiName = strtolower($request->api_name);
        $type = $request->type;
        $outlet_id = $request->outlet_id;

       

        $charges = ChargesModal::select('charge_type', 'charge', 'outlet_id', 'agreement_type')
            ->where('type', 'agreement')
            ->where('agreement_type', $type)
            ->whereIn('status', ['1', 1])
            ->where('api', $apiName)
            ->where('outlet_id', $outlet_id)->first();
            // Log::info('FSC Charge11',[$charges]);
        if (empty($charges))
            return 0;

        if ($type == 'fsc') {
            $fscCharge = $charges->charge ?? 0;
            if ($fscCharge == 0) {
                return 0;
            } else {
                return ($fscCharge / 100) * $amount;
            }
        }

        if ($type == 'docket')
            return $charges->charge ?? 0;
    }


    public function riskCharges($invoices, $data)
    {
        $data = (object) $data;
        $outlet_id = $data->outlet_id;
        $charges_amount = 0;
        $charges = ChargesModal::where('type', 'insurance')->whereIn('inc_type', [(string) $data->inc_type, (int) $data->inc_type])->whereIn('status', ['1', 1])->where('outlet_id', $outlet_id)->get();
        if ($charges->isEmpty())
            return 0;

        if (!empty($invoices)) {
            foreach ($invoices as $invoice) {
                foreach ($charges as $charge) {
                    if ((int) $invoice['invoice_amount'] <= (int) $charge->to_amount && (int) $invoice['invoice_amount'] >= (int) $charge->from_amount) {
                        if ($charge->charge_type == 'flat') {
                            $charges_amount = $charges_amount + $charge->charge;
                        } else {
                            $charges_amount = $charges_amount + ((int) $invoice['invoice_amount'] * $charge->charge) / 100;
                        }
                        break;
                    }
                }
            }
        }
        return $charges_amount;
    }

    public function codCharge($request)
    {
        $request = (object) $request;
        $amount = $request->amount;
        $apiName = strtolower($request->api_name);
        $outlet_id = $request->outlet_id;

        $charge = ChargesModal::select('charge_type', 'charge', 'cod_charge_per', 'min_cod_charge', 'outlet_id', 'agreement_type')
            ->where('type', 'agreement')
            ->where('agreement_type', 'cod')
            ->whereIn('status', ['1', 1])
            ->where('api', $apiName)
            ->where('outlet_id', $outlet_id)->first();
        // pr($charge);
        if (empty($charge))
            return 0;

        $min_cod_charge = $charge->min_cod_charge ?? 0;
        $min_cod_per = $charge->cod_charge_per ?? 0;
        if ($min_cod_per == 0) {
            $cod_per_amount = 0;
        } else {
            $cod_per_amount = ($min_cod_per / 100) * $amount;
        }

        if ($cod_per_amount > $min_cod_charge) {
            return $cod_per_amount;
        } else {
            return $min_cod_charge;
        }
    }

    private function weightDiscount($api, $weight, $amount)
    {

        $record = WeightDiscount::where('api', $api)->where('from_weight', '<=', (float)$weight)->where('to_weight', '>=', (float)$weight)->where('status', 1)->first();

        if (empty($record))
            return 0;

        $discount_amount = $record->discount;
        $discount_type = $record->discount_type;
        if ($discount_type == 'flat') {
            return (float)$discount_amount;
        } elseif ($discount_type == 'persantage') {
            $dis = ($discount_amount / 100) * $amount;
            return (float)number_format(num: $dis, decimals: 2, decimal_separator: '.', thousands_separator: '');
        } else {
            return 0;
        }
    }
}
