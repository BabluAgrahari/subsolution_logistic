<style type="text/css">
    .ul-price {
        list-style: none;
        padding: 10px;
        font-size: 11px;
    }
</style>
<?php

use App\Libraries\Charges; ?>
@if (!$apis->isEmpty())
@foreach ($apis as $key=>$api)
@if ($api->status == 1)
<div class="col-md-6">
    <div class="card  api-parent">
        <div class="card-header p-1">
            <div class="form-group">
                <div class="custom-control custom-radio">
                    <input class="custom-control-input api-class" type="radio" id="customRadio{{$key}}" class="courier" name="courier" value="{{$api->name}}">
                    <label for="customRadio{{$key}}" class="custom-control-label mt-1 pt-1">{{ucwords(str_replace('_',' ',$api->name))}}</label>
                </div>
            </div>
        </div>
        <!-- <div class="card-body p-2">
        </div> -->
    </div>
</div>
@endif
@endforeach
@else
<div class="col-md-12"><span>Please Enable Api.</span></div>
@endif