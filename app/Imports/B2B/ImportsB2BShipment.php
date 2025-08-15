<?php

namespace App\Imports\B2B;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use App\Models\Shipment;
use App\Models\PickupAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Outlet;
use App\Models\ApiList;
use Exception;
use App\Models\B2BPickupRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\B2BShipment;
use App\Models\ZoneArea;
class ImportsB2BShipment implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
    	$data['lrn'] = $row[0];
    	$data['order_id'] = $row[1];
    	$data['no_of_box'] = $row[2];
    	$data['client'] = $row[3];
    	$data['menifest_date'] = $row[4];
    	$data['pickup_date'] = $row[5];
    	$data['expected_date'] = $row[6];
    	$data['invoice_number'] = $row[7];
    	$data['consignee_name'] = $row[8];
    	$data['origin_city'] = $row[9];
    	$data['destination_city'] = $row[10];
    	$data['warehouse'] = $row[11];
    	$data['pickup_address'] = $row[12];
    	$data['pin_code'] = $row[13];
    	$data['dispatch_count'] = $row[14];
    	$data['first_dispatch_date'] = $row[15];
    	$data['last_dispatch_date'] = $row[16];
    	$data['last_scan_location'] = $row[17];
    	$data['last_scan_date'] = $row[18];
    	$data['current_status'] = $row[19];
    	$data['status_type'] = $row[20];
    	$data['remarks'] = $row[21];
    	$data['promise_date'] = $row[22];
    	$data['delivered_date'] = $row[23];
    	$data['payment_type'] = $row[24];
    	$data['master_waybill'] = $row[25];
    	$data['additional_remarks'] = $row[26];
    	$data['return_promise_date'] = $row[27];
    	$data['transaction_type'] = $row[28];
    	$data['transaction_mode'] = $row[29];
    	$data['transaction_amount'] = $row[30];
    	$data['package_amount'] = $row[31];
    	$data['weight'] = $row[32];
    	$data['first_attempt_date'] = $row[33];
    	$data['Last_attempt_date'] = $row[34];
    	$data['attempt_count'] = $row[35];
    	$data['first_return_date'] = $row[36];
    	$data['invoice_zone'] = $row[37];
    	$data['rvp_forward_identifier'] = $row[38];
    	$data['pur_id'] = $row[39];
        if(strtolower($data['current_status']) === 'delivered'){
            $b2b = B2BShipment::where('lrn', (string)$data['lrn'])->first();
            $data['b2b'] = $b2b;
           
            if(!$b2b){
              
               $pickup_address =  PickupAddress::where('warehouse_location','like',$data['warehouse'])->first();
                $request_data = B2BPickupRequest::where('pickup_id', $data['pur_id'])->first();
                 $data['pickup_address_data'] = array();
                if($pickup_address){
                    $data['pickup_address_data'] = $pickup_address->toArray();
                }
                 $data['pickup_request'] = array();
                if($request_data){
                     $data['pickup_request'] = $request_data->toArray();
                }
              
            // pr($data);
               self::storeData($data);

                //  echo "<pre>";
                // echo 'oooooooogggggggggg';
                // B2BPickupRequest::get()->toArray()
               // print_r($data);
               // echo "</pre>";
            }

            
        }
    	//$data['lrn'] = $row[0];
    	// echo "<pre>";
    	// print_r($data);
    	// echo "</pre>";

        //pr($row);
        // $pickup_address =PickupAddress::where('warehouse_location',$data['warehouse'] )->get()->toArray() ?? []; //$data['warehouse']
        //    // echo "<pre>";

        //     $request_data = B2BPickupRequest::where('pickup_id', $data['pur_id'] )->get()->toArray() ?? [];
        // print_r($request_data);
        // echo "</pre>";
        // echo "<pre>";
        // // print_r( PickupAddress::where(DB::raw('upper(warehouse_location)'),strtoupper($data['warehouse']))->get()->toArray() ?? []);
        //  $data2 = PickupAddress::where('warehouse_location','like',$data['warehouse'])->first();
        //  if($data2){
        //     $all_data = $data2->toArray();
        //     $all_data['all_data'] = $data;
        //    /* print_r($data2->toArray());*/
        //     print_r($all_data);
        //     echo '-------------------------------<br>';
        //  }
        // echo "</pre>";




      //  B2BPickupRequest::get();


    }
    private function storeData($data)
    {
        $delivery['name']  = $data['consignee_name'] ; 
        $delivery['phone']  = '' ; 
        $delivery['pincode']  = $data['pin_code'] ; 
        $delivery['address']  = $data['destination_city'] ; 
        $delivery['city']  = $data['destination_city'] ; 
        $is_oda = 0;
        $del_zone_data = ZoneArea::where('pincode', (int)$data['pin_code'])->first();
        $to_zone_id = '';
        $from_zone_id = '';
        if($del_zone_data){
            $del_zone_data = $del_zone_data->toArray();
            $delivery['state']  = $del_zone_data['state'] ; 
            $delivery['area']  = $del_zone_data['area_name'] ; 
            $delivery['zone_id']  = $del_zone_data['zone_id'] ; 
            $to_zone_id  = $del_zone_data['zone_id'] ; 
            $is_oda = $del_zone_data['is_oda'];
        }
        $pickup_address_id = '';
        
        if(!empty($data['pickup_address_data'])){
            $pickup_address_id = $data['pickup_address_data']['_id'];
            $from_zone_id = $data['pickup_address_data']['zone_id'];
            $from_pincode = $data['pickup_address_data']['pincode'];
            $from_pincode_data = ZoneArea::where('pincode', $to_pincode)->first();
           
            $user_data = User::find($data['pickup_address_data']['retailer_id']);
        }
        if(!empty($data['pickup_request'])){
            $user_data = User::find($data['pickup_request']['retailer_id']);
        }
        // pr($data);

        $all_charges = array(
            'weight_charge' => ['weight'  => (float)$data['weight'], 'amount' => 0],
            'insurance_charge' => 0,
            'fsc_charge' => 0,
            'docket_charge' => 0,
            'risk_charges' => ['risk_type' => '', 'amount' => 0],
            'first_mile_charges' => 0,
            'handling_charges' => 0,
            'oda_charges' => ['is_oda' => $is_oda  , 'amount' => 0],
            'gst_amount' => 0,
            'sub_total' => 0,
            'total_charges' => 0
        );
      
        $cod_type = 'cod';
        if($data['payment_type'] == 'Pre-paid'){
            $cod_type = 'prepaid';
        }
        if(!empty($from_zone_id) && !empty($to_zone_id)){
            $charge_data = ['api' => 'Delhivery', 'from_zone_id' => $from_zone_id, 'to_zone_id' =>  $to_zone_id , 'weight' => $data['weight'], 'outlet_id' => $user_data->outlet_id];
            $weight_charge =charge($charge_data,'weight');

             $insurance_charge = 0;
        // $insurance_charge = charge(['amount' => $request->total_amount], 'insurance');

            $fsc_charge    = fscCharge($weight_charge,$user_data->outlet_id);
            $docket_charge = docketCharge($user_data->outlet_id);
            $fov_charge    = fovCharge($shipOrderData->parcel_value,$user_data->outlet_id);

            // $inc_type = $shipOrderData->risk_type == 'owner_risk' ? 1 : 0;
            // $risk_name =  $shipOrderData->risk_type == 'owner_risk' ? "Owner Risk" : "Carrier Risk";
            // $inc_type_data = array('inc_type' => $inc_type);
            // $risk_charges = riskCharges($shipOrderData->invoices, $inc_type_data);
            $risk_charges = 0;
            $other_type_charge_data = array('weight' => $data['weight'],'outlet_id' => $user_data->outlet_id );
            $first_mile_charges = shipment_other_charges($other_type_charge_data,"First Mile Charges");
            $handling_charges = shipment_other_charges($other_type_charge_data,"Handling Charges");
            $reverse_pick_charges = shipment_other_charges($other_type_charge_data,"Reverse Pick Charges");
            $reattempt_charges = shipment_other_charges($other_type_charge_data,"Reattempt");
             $is_oda = 0;
           
            $oda_charges = 0;

            if($is_oda){
                $oda_charges = shipment_other_charges($other_type_charge_data,"oda");
            }

            $charges = $weight_charge + $insurance_charge + $fsc_charge + $docket_charge  + $risk_charges + $first_mile_charges + $handling_charges + $oda_charges;
            $sub_total = $charges;
            $gst_amount = findGST($charges);
            $total_charges = $charges + $gst_amount;
            $charges = number_format(($charges + $gst_amount), 2, '.', '');
             $all_charges = array(
            'weight_charge' => ['weight'  => $data['weight'], 'amount' => $weight_charge],
            'insurance_charge' => $insurance_charge,
            'fsc_charge' => $fsc_charge,
            'docket_charge' => $docket_charge,
            'risk_charges' => ['risk_type' =>$shipOrderData->risk_type, 'amount' => $risk_charges ],
            'first_mile_charges' => $first_mile_charges,
            'handling_charges' => $handling_charges,
            'oda_charges' => ['is_oda' => $is_oda, 'amount' => $oda_charges],
            'gst_amount' => $gst_amount,
            'sub_total' => $sub_total,
            'total_charges' => $total_charges
        );
            $shipment = new B2BShipment();
            $shipment->all_charges = $all_charges;
            $shipment->pickup_address_id   = $pickup_address_id;
            $shipment->ref_no              = date('Ymd',strtotime('now')) . rand(111111,999999);
            $shipment->courier             = 'delhivery';
            $shipment->courier_status      = $data['current_status'] ?? '';
            $shipment->invoices            = [];
            $shipment->box_remarks         = $data['remarks'];
            $shipment->dimensions          = [];
            
            $shipment->delivery            = $delivery;
            $shipment->eway_bill           =  '';
            $shipment->parcel_value        = $data['package_amount'];
            $shipment->retailer_id         = $user_data->_id ?? '';
            $shipment->outlet_id           = $user_data->outlet_id ?? '';
            $shipment->cod                 = $cod_type;
            $shipment->cod_amount          = '';
            $shipment->risk_type           = '';
            $shipment->parcel_weight      = $data['weight'];
            $shipment->no_of_box      = $data['no_of_box'];
            $shipment->lrn      = (string)$data['lrn'] ?? '';
            $shipment->pickup_address      = $data['pickup_address'] ?? '';
            $shipment->warehouse      = $data['warehouse'] ?? '';
            $shipment->import      = 1;
            $res = $shipment->save();
            if($res){
                spentTopupAmount($user_data->_id, $charges);
                 /*start passbook debit functionality*/
                $para = [
                    'retailer_id' => $user_data->_id,
                    'amount'      => $charges,
                    'date'        => time(),
                    'fees'        => 0,
                    'type'        => 'debit',
                    'mode'        => $data['lrn'],
                    'remarks'     => 'B2B Shipment imported',
                ];
                transferHistory($para);
                echo "Userid :  ". $user_data->_id ?? ''. "<br>";
                echo "Lrno  :  ". $data['lrn']. "<br>";
    
            }
        }else{
            $shipment = new B2BShipment();
            $shipment->all_charges = $all_charges;
            $shipment->pickup_address_id   = $pickup_address_id;
            $shipment->ref_no              = date('Ymd',strtotime('now')) . rand(111111,999999);
            $shipment->courier             = 'delhivery';
            $shipment->courier_status      = $data['current_status'] ?? '';
            $shipment->invoices            = [];
            $shipment->box_remarks         = $data['remarks'];
            $shipment->dimensions          = [];
            $shipment->parcel_value        = $data['package_amount'];
            $shipment->delivery            = $delivery;
            $shipment->eway_bill           =  '';
            $shipment->retailer_id         =  '';
            $shipment->outlet_id           =  '';
            $shipment->cod                 = $cod_type;
            $shipment->cod_amount          = '';
            $shipment->risk_type           = '';
            $shipment->parcel_weight      = $data['weight'];
            $shipment->no_of_box      = $data['no_of_box'];
            $shipment->lrn      = (string)$data['lrn'] ?? '';
            $shipment->pickup_address      = $data['pickup_address'] ?? '';
            $shipment->warehouse      = $data['warehouse'] ?? '';
            $shipment->import      = 1;
            $res = $shipment->save();
            if($res){
               echo "lrno : " .$data['lrn']. "<br>";
            }
        }
        

        // $B2BShipment->lrn = $data['lrn'] ?? '';
        // $B2BShipment->courier = 'delhivery';
        // $B2BShipment->courier_status =$data['current_status'] ?? '';
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->lrn = $data['lrn'];
        // $B2BShipment->import = 1;
      



        //pr($shipment);
    }
}