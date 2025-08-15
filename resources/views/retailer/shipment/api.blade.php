<style type="text/css">
    .ul-price {
        list-style: none;
        padding: 10px;
        font-size: 11px;
    }
</style>
<?php

use App\Libraries\B2CCharges;
use App\Models\PickupAddress;
use Illuminate\Support\Facades\Log;

$pickupAddress = PickupAddress::whereIn('code', ['PA2947', 'PA5835'])->get(); ?>
@if (!$apis->isEmpty())

    @php
        $api_flag = false;
    @endphp

    @foreach ($apis as $key => $api)
        @if ($api->status == 1)
            @php
                $total_vol_without_cft = 0;
            @endphp

            @if (count($dimensions))
                @foreach ($dimensions as $dimension)
                    <?php
                    
                    $type = $dimensions[0]['type'] ?? '';
                    
                    $divide = $type == 'cm' ? 27000 : 1728;
                    
                    $box = (int) $dimension['box'] ?? 0;
                    $length = (float) $dimension['length'] ?? 0;
                    $height = (float) $dimension['height'] ?? 0;
                    $width = (float) $dimension['width'] ?? 0;
                    
                    // $total_vol_without_cft = $total_vol_without_cft + ((($length * $height * $width) / $divide) * $box);
                    $total_vol_without_cft = $total_vol_without_cft + ($length * $height * $width * $box) / $divide;
                    ?>
                @endforeach
            @endif

            <?php
            $from_zone_id = getZoneId($from_pincode, $api->_id);
            if ($api->name == 'bluedart_docx') {
                $from_zone_id = getZoneId($pickupAddress[0]->pincode ?? '110032', $api->_id);
            }
            // echo"$api->name";
            $to_zone_id = getZoneId($to_pincode, $api->_id);
            $total_vol_with_cft = weightWitCft(['api' => $api->name, 'outlet_id' => $outlet_id, 'from_zone_id' => $from_zone_id, 'to_zone_id' => $to_zone_id, 'weight' => $total_vol_without_cft]);
            
            // Log::info('Weight Diff-' . $api->name, [$parcel_weight, $total_vol_without_cft]);
            
            // if ($total_vol_with_cft <= 0)
            //     continue;
            
            $total_w = $total_vol_with_cft;
            if ((float) $parcel_weight > (float) $total_vol_with_cft) {
                $total_w = $parcel_weight;
            }
            
            if ($total_w == 0) {
                continue;
            }
            //'weight',
            $otherArray = [
                'api_name' => $api->name,
                'from_zone_id' => $from_zone_id ?? '',
                'to_zone_id' => $to_zone_id ?? '',
                'type' => $charge_type,
                'pincode' => $to_pincode ?? '',
                'risk_type' => $risk_type,
                'invoices' => $invoices,
                'cod_amount' => $cod_amount,
                'distance' => !empty($distance) ? $distance : 0,
            ];
            
            $charges = new B2CCharges();
            $calculateCharges = $charges->calculatedCharge((float) $total_w, $outlet_id, $otherArray);
            // echo "<pre>";echo"$api->name";print_r($calculateCharges);echo "</pre>";
            $weight_charge = $calculateCharges['allCharges']['weight_charge'] ?? 0;
            $total_charges = $calculateCharges['totalCharges'] ?? 0;
            // echo 'weight_charge-',$weight_charge;
            if ($weight_charge == 0) {
                continue;
            }
            
            $api_flag = true;
            ?>
            <div class="col-md-6">
                <div class="card  api-parent">
                    <div class="card-header p-1" id="cardHeader{{ $api->_id }}">
                        <div class="form-group">
                            <div class="custom-control custom-radio">
                                <input type="hidden" id="" name="final_weight[{{ $api->name }}]"
                                    value="<?= number_format((float) $total_w, 2, '.', '') ?>">
                                @if (empty($api->sub_api))
                                    <input class="custom-control-input api-class api-class_" type="radio"
                                        id="customRadio{{ $key }}" class="courier" name="courier"
                                        value="{{ $api->name }}">
                                    <label for="customRadio{{ $key }}"
                                        class="custom-control-label mt-1 pt-1">{{ ucwords(str_replace('_', ' ', str_replace('in_targos', 'int_', $api->name))) }}</label>
                                @else
                                    <label
                                        class="mt-1 pt-1">{{ ucwords(str_replace('_', ' ', str_replace('in_targos', 'int_', $api->name))) }}</label>
                                @endif
                            </div>
                        </div>
                    </div>
                    <?php
                    $cod_charge = 0;
                    if ($cod_type == 'cod' && !empty($cod_amount)) {
                        $cod_charge = $calculateCharges['allCharges']['cod_charge'] ?? 0;
                    }
                    // $cod_charge = $charges->codCharge(['outlet_id' => auth()->user()->outlet_id, 'amount' => $cod_amount, 'api_name' => $api->name]);
                    
                    $fsc_charge = $calculateCharges['allCharges']['fsc_charge'] ?? 0;
                    $risk_charges = $calculateCharges['allCharges']['risk_charges'] ?? 0;
                    $oda_charges = $calculateCharges['allCharges']['oda_charges'] ?? 0;
                    $handling_charges = $calculateCharges['allCharges']['handling_charges'] ?? 0;
                    $first_mile_charges = $calculateCharges['allCharges']['first_mile_charges'] ?? 0;
                    $docket_charge = $calculateCharges['allCharges']['docket_charge'] ?? 0;
                    $gst_amount = $calculateCharges['allCharges']['gst_amount'] ?? 0;
                    $hill_charges = $calculateCharges['allCharges']['hill_charges'] ?? 0;
                    $risk_name = ucwords(str_replace('_', ' ', $calculateCharges['allCharges']['risk_type'] ?? 0));
                    
                    // $minus_charges = $risk_charges + $oda_charges + $handling_charges + $first_mile_charges + $hill_charges;
                    // $total_charges = $total_charges - $minus_charges;
                    
                    ?>
                    <div class="card-body p-2">

                        <div class="pl-2"><label>Weight(kg)
                                :</label><?= number_format((float) $total_w, 2, '.', '') ?></div>
                        <!-- start docx charge calucation -->
                        @if (!empty($api->sub_api))
                            <?php $weightGrm = (float) $total_w * 1000;
                            $addon_charge = 200;
                            if ($weightGrm > 500) {
                                $divWeight = $weightGrm / 500;
                                $addon_charge = ceil($divWeight) * 200;
                            }
                            ?>
                            <hr class="mb-0">
                            <input type="hidden" id="sub_api" class="sub_api" name="sub_api">
                            @foreach ($api->sub_api as $keyL => $sub)
                                <?php $addonCrg = $keyL != 'normal' ? $addon_charge : 0; ?>
                                <small>
                                    <div class="custom-control custom-radio">
                                        <input class="custom-control-input api-class docsApi docsApi_" type="radio"
                                            keyN="{{ $keyL }}"
                                            id="customRadio{{ $key }}{{ $keyL }}" name="courier"
                                            value="{{ $api->name }}">
                                        <label for="customRadio{{ $key }}{{ $keyL }}"
                                            class="custom-control-label mt-1 pt-1">{{ strtoupper(str_replace('_', ' ', $keyL)) }}</label>
                                    </div>
                                    <div class="pl-4">Charges:<?= mSign($total_charges + $addonCrg) ?></div>
                                    <input type="hidden" class="allCharge" _id="{{ $api->_id }}"
                                        value="{{ $total_charges + $addonCrg }}">
                                    @if ($addonCrg > 0)
                                        <a href="javascript:void(0);" class="pl-4 text-primary"><span>Addon Charges
                                                :</span><span>{!! mSign($addonCrg) !!}</span></a>
                                    @endif
                                </small>
                                <hr class="m-0">
                            @endforeach
                        @else
                            <div class="pl-2"><label>Charges :</label><?= mSign($total_charges) ?></div>
                            <input type="hidden" class="allCharge" _id="{{ $api->_id }}"
                                value="{{ $total_charges }}">
                        @endif
                        <!-- end docx charge calucation -->

                        <!-- <div class="pl-2"><label>Weight(kg) :</label><?= number_format((float) $total_w, 2, '.', '') ?></div>
            <div class="pl-2"><label>Charges :</label><?= mSign($total_charges) ?></div> -->
                        <div class="other-charges-list">
                            <ul class="ul-price">
                                <li><a href="javascript:void(0);" class="text-primary"><span>Base Freight Charges
                                            :</span><span>{!! mSign($weight_charge) !!}</span>
                                    </a></li>
                                @if (!empty($fsc_charge))
                                    <li><a href="javascript:void(0);" class="text-primary"><span>Fuel Charges :
                                            </span><span>{!! mSign($fsc_charge) !!}</span></a></li>
                                @endif
                                @if (!empty($risk_charges))
                                    <li><a href="javascript:void(0);" class="text-primary"><span> ROV
                                                {{ $risk_name }} : </span><span>{!! mSign($risk_charges) !!}</span></a>
                                    </li>
                                @endif
                                @if (!empty($oda_charges))
                                    <li><a href="javascript:void(0);" class="text-primary"><span>ODA Charges :
                                            </span><span>{!! mSign($oda_charges) !!}</span></a></li>
                                @endif
                                @if (!empty($handling_charges))
                                    <li><a href="javascript:void(0);" class="text-primary"><span>Handling Charges :
                                            </span><span>{!! mSign($handling_charges) !!}</span></a></li>
                                @endif
                                @if (!empty($first_mile_charges))
                                    <li><a href="javascript:void(0);" class="text-primary"><span>FM Charges :
                                            </span><span>{!! mSign($first_mile_charges) !!}</span></a></li>
                                @endif
                                {{-- <li><a href="javascript:void(0);" class="text-primary"><span>LM Charges : </span><span>{!!mSign(0)!!}</span></a></li>
                            <li><a href="javascript:void(0);" class="text-primary"><span>Green Tax : </span><span>{!!mSign(0)!!}</span></a></li>
                            <li><a href="javascript:void(0);" class="text-primary"><span>Pre-tax Freight Charges : </span><span>{!!mSign(0)!!}</span></a></li> --}}
                                @if (!empty($docket_charge))
                                    <li><a href="javascript:void(0);" class="text-primary"><span>Docket Charges :
                                            </span><span>{!! mSign($docket_charge) !!}</span></a></li>
                                @endif
                                <li><a href="javascript:void(0);" class="text-primary"><span>GST Charges :
                                        </span><span>{!! mSign($gst_amount) !!}</span></a></li>
                                @if (!empty($hill_charges))
                                    <li><a href="javascript:void(0);" class="text-primary"><span>Hill Charges :
                                            </span><span>{!! mSign($hill_charges) !!}</span></a></li>
                                @endif
                                @if (!empty($cod_charge))
                                    <br>
                                    <li><a href="javascript:void(0);" class="text-primary"><span
                                                class="text-danger"><b>*</b></span> <span>COD Charges :
                                                {!! mSign($cod_charge) !!}</span></a>
                                    </li>
                                @endif
                            </ul>
                        </div>


                        @if ($api->name == 'bluedart_docx')
                            <div id="docsAddress" class="d-none">
                                <label>Select Pickup Address</label>
                                <hr class="p-0 m-0">
                                @foreach ($pickupAddress as $d => $address)
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="customRadio{{ $d }}1r"
                                            class="custom-control-input addressRadion" value="{{ $address->_id }}"
                                            name="warehouse_id">
                                        <label for="customRadio{{ $d }}1r"
                                            class="custom-control-label mt-1 pt-1"><small>{{ $address->address_1 }}</small></label>
                                    </div>
                                    <hr class="p-0 m-0">
                                @endforeach
                            </div>
                        @endif


                    </div>
                    <input type="hidden" id="" name="total_charge"
                        value="<?= number_format($total_charges, 2, '.', '') ?>">
                </div>
            </div>
        @endif
    @endforeach
    @if (!$api_flag)
        <div class="col-md-12"><span>We regret to inform you that our service is currently not enable.</span></div>
    @endif
@else
    <div class="col-md-12"><span>Please Enable Api.</span></div>
@endif
