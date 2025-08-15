<?php

namespace App\Libraries;

use App\Models\B2BShipment;
use App\Models\ZoneArea;
use App\Models\Charges as ChargesModal;
use App\Models\Api\SubExpress;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Outlet;
use Illuminate\Http\Request;

class Charges
{

    public function calculatedCharge($weight, $outlet_id = '', $otherArray = array())
    {
        $request = array('weight' => $weight, 'outlet_id' => $outlet_id);
        $first_mile_charges = $this->otherCharges($request, 'First Mile Charges');
        // echo "/";
        $handling_charges = $this->otherCharges($request, 'Handling Charges');
        $reverse_pick_charges = 0; //$this->otherCharges($request, 'Reverse Pick Charges');
        $reattempt_charges = 0; //$this->otherCharges($request, 'Reattempt');

        $oda_charges = 0;
        $other_charges = 0;
        if (!empty($otherArray['pincode'])) {
            $zone_area = ZoneArea::select('is_oda', 'hill_status')->where('pincode', (int) $otherArray['pincode'])->first();

            if (!empty($zone_area->is_oda)) {
                $oda_charges = $this->otherCharges($request, 'oda');
            }
            if (!empty($zone_area->hill_status)) {
                $other_charges = $this->otherCharges($request, 'Other Charge');
            }
        }
        // echo $other_charges;
        // echo '/';
        $weight_charge = $this->weightCharges($weight, $outlet_id, $otherArray);

        //get getting outlet
        $outlet = Outlet::select('gst', 'fsc_charge', 'docket_charge')->find($outlet_id);

        $fsc_charge = $this->fscCharges(['type' => 'fsc', 'amount' => $weight_charge, 'api_name' => $otherArray['api_name'], 'outlet_id' => $outlet_id, 'fm' => $first_mile_charges]);
        // $docket_charge = $outlet->docket_charge ?? 0;
        $docket_charge = $this->fscCharges(['type' => 'docket', 'amount' => $weight_charge, 'api_name' => $otherArray['api_name'], 'outlet_id' => $outlet_id]);


        //for getting risk charges
        $risk_type = $otherArray['risk_type'] ?? '';
        $invoices = $otherArray['invoices'] ?? array();
        $risk_charges = 0;
        if (!empty($risk_type) && !empty($invoices)) {
            $incType = $risk_type == 'owner_risk' ? 1 : 0;
            $risk_charges = $this->riskCharges($invoices, ['inc_type' => $incType, 'outlet_id' => $outlet_id]);
        }


        $cod_charge = 0;
        if (!empty($otherArray['cod_amount'])) {
            $otherArray['amount'] = $otherArray['cod_amount'];
            $otherArray['outlet_id'] = $outlet_id;
            $cod_charge = $this->codCharge($otherArray);
        }

        $insurance_charge = 0;
        $charges = $weight_charge + $insurance_charge + $fsc_charge + $docket_charge + $risk_charges + $first_mile_charges + $handling_charges + $oda_charges + $other_charges + $reverse_pick_charges + $reattempt_charges + $cod_charge;
        $gst_amount = $this->findGST(['amount' => $charges, 'gst' => $outlet->gst ?? 0]);

        $chargesBreakup = [
            'cod_charge' => $cod_charge,
            'first_mile_charges' => $first_mile_charges,
            'handling_charges' => $handling_charges,
            'reverse_pick_charges' => $reverse_pick_charges,
            'reattempt_charges' => $reattempt_charges,
            'oda_charges' => $oda_charges,
            'hill_charges' => $other_charges,
            'total_weight' => $weight,
            'weight_charge' => $weight_charge,
            'fsc_charge' => $fsc_charge,
            'docket_charge' => $docket_charge,
            'risk_type' => $risk_type,
            'risk_charges' => $risk_charges,
            'insurance_charge' => $insurance_charge,
            'gst_per' => $outlet->gst ?? 0,
            'gst_amount' => $gst_amount,
            'sub_total' => $charges,
            'total_charges' => $charges + $gst_amount,
        ];
        return ['totalCharges' => $charges + $gst_amount, 'allCharges' => $chargesBreakup];
        // return number_format($gst_amount + $charges, 2);
    }

    public function otherCharges($request, $type)
    {
        $request = (object) $request;
        $weight = $request->weight;
        $other_type = $type;
        $outlet_id = $request->outlet_id ?? Auth::user()->outlet_id;

        $charges_amount = 0;
        $charges = ChargesModal::select('max_kg', 'min_kg', 'charge_type', 'charge', 'outlet_id')
            ->where('type', 'other-charges')
            ->where('other_type', $other_type)
            ->whereIn('status', ['1', 1])
            ->where('outlet_id', $outlet_id)->get();
        // pr($charges->toArray());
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

    public function weightCharges($weight, $outlet_id, $request)
    {
        // $request= ['api_name'=>'','$from_zone_id'=>'','$to_zone_id'=>'','type'=>'','outlet_id'=>'']
        $request = (object) $request;
        $api_name = $request->api_name;
        $from_zone_id = $request->from_zone_id;
        $to_zone_id = $request->to_zone_id;
        $type = $request->type;
        $amount = 0;

        $charges = 0;
        $addon_price = 0;
        if ($type == 'weight') {
            $query = ChargesModal::where('type', $type)->where('outlet_id', $outlet_id)->whereIn('api', [ucfirst($api_name), $api_name]);
            $result = $query->where('from_zone_id', $from_zone_id ?? '')->where('to_zone_id', $to_zone_id ?? '')->first();

            if (empty($result))
                return 0;

            $charges1 = 0;
            if ($weight <= $result->minimum_weight) {
                return $result->weight_charge;
            } else {
                $charges1 = $result->weight_charge;
                $addon_weight = $result->addon_weight;
                $addonCount = $weight / $addon_weight;
                $addon_price = ceil($addonCount) * $result->addon_charge;
            }
            if ($charges1 > $addon_price) {
                return $charges1;
            } else {
                return $addon_price;
            }
        } else if ($type == 'insurance') {
            $query = ChargesModal::where('type', $type)->where('outlet_id', $outlet_id);
            $result = $query->where('api', $api_name)->get();

            foreach ($result as $res) {
                if ($res->charge_type == 'flat') {
                    if ($res->from_amount <= $amount && $res->to_amount >= $amount) {
                        $charges = $res->charge;
                        break;
                    }
                } else if ($res->charge_type == 'persantage') { //calculate persantage here

                    if ($res->from_amount <= $amount && $res->to_amount >= $amount) {
                        $charges = ($res->charge / 100) * $amount;
                        break;
                    }
                }
            }
        }
        // pr($charges);die;
        return $charges;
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

        if (empty($charges))
            return 0;

        if ($type == 'fsc') {
            $fm = $request->fm ?? 0;
            $fscCharge = $charges->charge ?? 0;
            if ($fscCharge == 0) {
                return 0;
            } else {
                return ($fscCharge / 100) * ($amount + $fm);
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
}
