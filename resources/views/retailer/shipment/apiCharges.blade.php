<style type="text/css">
    .ul-price {
        list-style: none;
        padding: 10px;
        font-size: 11px;
    }
</style>
<?php

use App\Libraries\Couriers\DelhiveryB2C; ?>
@if (!$apis->isEmpty())
@php
$api_flag = false;
@endphp

@foreach ($apis as $key=>$api)
@php
$total_vol_without_cft = 0;
@endphp

<?php

if (!in_array($api->name, config('global.delhiveryDomestic'))) {
    continue;
}
?>

@if(!empty($dimensions))
@foreach($dimensions as $dimension)
<?php
$type    = $dimensions[0]['type'] ?? '';
$divide  = ($type == 'cm') ? 27000 : 1728;

$box     = (int)$dimension['box'] ?? 0;
$length  = (float)$dimension['length'] ?? 0;
$height  = (float)$dimension['height'] ?? 0;
$width   = (float)$dimension['width'] ?? 0;

$total_vol_without_cft = $total_vol_without_cft + ((($length * $height * $width) * $box) / $divide); //'weight
?>
@endforeach
@endif

<?php
$from_zone_id =  getZoneId($from_pincode, $api->_id);
$to_zone_id   =  getZoneId($to_pincode, $api->_id);
$total_vol_with_cft = weightWitCft(['api' => $api->name, 'from_zone_id' => $from_zone_id, 'to_zone_id' => $to_zone_id, 'weight' => $total_vol_without_cft]);

$total_w = $total_vol_with_cft;
if ((float)$parcel_weight > (float)$total_vol_with_cft)
    $total_w = $parcel_weight;
if ($total_w == 0)
    continue;

$otherArray = [
    'api_type' => $api->api,
    'mode'     => $mode,
    'o_pin'    => $pickup_pincode,
    'd_pin'    => $to_pincode ?? '',
    'weight'   => $total_w,
    'cod_amount' => $cod_amount,
    'persantage' => $charge_per,
];
// $charges = new Charges();
// $calculateCharges = $charges->calculatedCharge($total_w, auth()->user()->outlet_id, $otherArray);

// $weight_charge =0;// $calculateCharges['allCharges']['weight_charge'] ?? 0;
//$total_charges = 0;//$calculateCharges['totalCharges'] ?? 0;

$delhiveryB2C = new DelhiveryB2C();
$total_charges = $delhiveryB2C->getCharges($otherArray);
if ($total_charges == 0)
    continue;
$api_flag = true;
?>
<div class="col-md-6">
    <div class="card  api-parent">
        <div class="card-header p-1">
            <div class="form-group">
                <div class="custom-control custom-radio">
                    <input class="custom-control-input api-class" type="radio" id="customRadio{{$key}}" class="courier" name="courier" value="{{$api->name}}">
                    <input type="hidden" id="" name="final_weight[{{$api->name}}]" value="<?= number_format($total_w, 2, '.', ''); ?>">
                    <label for="customRadio{{$key}}" class="custom-control-label mt-1 pt-1">{{ucwords(str_replace('_',' ',str_replace('in_targos','int_',$api->name)))}}</label>
                </div>
            </div>
        </div>

        <div class="card-body p-2">
            <div class="pl-2"><label>Weight(kg) :</label><?= number_format($total_w, 2, '.', ''); ?></div>
            <div class="pl-2"><label>Charges :</label><?= mSign($total_charges) ?></div>
        </div>
        <input type="hidden" id="" name="total_charge" value="<?= number_format(($total_charges), 2, '.', '') ?>">
        <input type="hidden" id="" name="charge_type" value="api_charge">
    </div>
</div>
@endforeach
@if(!$api_flag)
<div class="col-md-12"><span>We regret to inform you that our service is currently not enable.</span></div>
@endif
@else
<div class="col-md-12"><span>Please Enable Api.</span></div>
@endif