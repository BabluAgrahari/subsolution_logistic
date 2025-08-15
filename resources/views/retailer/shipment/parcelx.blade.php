<div class="col-md-12">
    <div class="card card-primary card-outline card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="custom-tabs-four-home-tab" data-toggle="pill" href="#custom-tabs-four-home" role="tab" aria-controls="custom-tabs-four-home" aria-selected="false">Surface</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " id="custom-tabs-four-profile-tab" data-toggle="pill" href="#custom-tabs-four-profile" role="tab" aria-controls="custom-tabs-four-profile" aria-selected="true">Air</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <input type="hidden" name="px_type" id="px_type">
            <input type="hidden" name="px_charge" id="px_charge">
            <input type="hidden" name="px_weight" id="px_weight">
            <div class="tab-content" id="custom-tabs-four-tabContent">
                <div class="tab-pane fade active show" id="custom-tabs-four-home" role="tabpanel" aria-labelledby="custom-tabs-four-home-tab">
                    <div class="row">
                        @if(!empty($surface))
                        @foreach($surface as $key=>$record)
                        <?php
                        $totalAmt = $record['total_amount'] ?? 0;
                        $perCommValue = getPerValue($commission_per, $totalAmt);
                        $totalAmount = $totalAmt + $perCommValue;
                        ?>
                        <div class="col-md-6">
                            <div class="card ">
                                <div class="card-header p-1" id="cardHeader{{ $key }}px">
                                    <div class="form-group">
                                        <div class="custom-control custom-radio">
                                            <input type="hidden" id="" name="final_weight[{{ $record['courier_code']??'' }}]"
                                                value="<?= number_format((float) $record['base_weight'] ?? 0, 2, '.', '') ?>">

                                            <input type="hidden" name="express_type[{{ $record['courier_code']??'' }}]" value="surface">
                                            <input type="hidden" name="type[{{ $record['courier_code']??'' }}]" value="1">
                                            <input type="hidden" name="ship_courier[{{ $record['courier_code']??'' }}]" value="{{$record['courier_name']??''}}">

                                            <input class="custom-control-input pxClass api-class api-class_" type="radio"
                                                id="customRadiopx{{ $key }}" class="courier" name="courier"
                                                value="{{ $record['courier_code']??'' }}" type_="surface" charge="{{ $totalAmt }}" weight="{{$total_weight}}">

                                            <label for="customRadiopx{{ $key }}"
                                                class="custom-control-label mt-1 pt-1">Px {{ ucwords($record['courier_name']??'') }}</label>

                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-2">

                                    <div class="pl-2"><label>Weight(kg):</label><?= number_format((float) $total_weight ?? 0, 2, '.', '') ?></div>
                                    <div class="pl-2"><label>Charges :</label><?= mSign($totalAmount ?? 0) ?></div>
                                    <input type="hidden" class="allCharge" _id="{{ $key }}px"
                                        value="{{ $record['total_amount']??0 }}">
                                    <div class="other-charges-list">
                                        <ul class="ul-price">
                                            <li><a href="javascript:void(0);" class="text-primary"><span>Total Charges
                                                        :</span><span>{!! mSign($totalAmount??0) !!}</span>
                                                </a></li>
                                        </ul>
                                    </div>
                                </div>
                                <input type="hidden" id="" name="total_charge[{{ $record['courier_code']??'' }}]"
                                    value="<?= number_format($record['total_amount'], 2, '.', '') ?>">
                            </div>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>
                <div class="tab-pane fade " id="custom-tabs-four-profile" role="tabpanel" aria-labelledby="custom-tabs-four-profile-tab">

                    @if(!empty($air))
                    <div class="row">
                        @foreach($air as $key=>$record)
                        <?php
                        $totalAmt = $record['total_amount'] ?? 0;
                        $perCommValue = getPerValue($commission_per, $totalAmt);

                        $totalAmount = $totalAmt + $perCommValue;
                        ?>
                        <div class="col-md-6">
                            <div class="card ">
                                <div class="card-header p-1" id="cardHeader{{ $key }}pxair">
                                    <div class="form-group">
                                        <div class="custom-control custom-radio">
                                            <input type="hidden" id="" name="final_weight[{{ $record['courier_code']??'' }}]"
                                                value="<?= number_format((float) $record['base_weight'] ?? 0, 2, '.', '') ?>">

                                            <input type="hidden" name="type[{{ $record['courier_code']??'' }}]" value="1">
                                            <input type="hidden" name="express_type[{{ $record['courier_code']??'' }}]" value="air">
                                            <input type="hidden" name="ship_courier[{{ $record['courier_code']??'' }}]" value="{{$record['courier_name']??''}}">

                                            <input class="custom-control-input pxClass api-class api-class_" type="radio"
                                                id="customRadiopxair{{ $key }}" class="courier" name="courier"
                                                value="{{ $record['courier_code']??'' }}" type_="air" charge="{{ $totalAmt }}" weight="{{$total_weight}}">

                                            <label for="customRadiopxair{{ $key }}"
                                                class="custom-control-label mt-1 pt-1">Px {{ ucwords($record['courier_name']??'') }}</label>

                                        </div>
                                    </div>
                                </div>

                                <div class="card-body p-2">

                                    <div class="pl-2"><label>Weight(kg):</label><?= number_format((float) $total_weight ?? 0, 2, '.', '') ?></div>
                                    <div class="pl-2"><label>Charges :</label><?= mSign($totalAmount ?? 0) ?></div>
                                    <input type="hidden" class="allCharge" _id="{{ $key }}pxair"
                                        value="{{ $record['total_amount']??0 }}">
                                    <div class="other-charges-list">
                                        <ul class="ul-price">
                                            <li><a href="javascript:void(0);" class="text-primary"><span>Total Charges
                                                        :</span><span>{!! mSign($totalAmount??0) !!}</span>
                                                </a></li>
                                        </ul>
                                    </div>
                                </div>
                                <input type="hidden" id="" name="total_charge[{{ $record['courier_code']??'' }}]"
                                    value="<?= number_format($record['total_amount'], 2, '.', '') ?>">
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
</div>