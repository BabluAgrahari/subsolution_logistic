@extends(layout())
@section('content')
@section('page_heading', 'Spent Amount Topup List')
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<style type="text/css">
    .ui-autocomplete {
        z-index: 100;
    }

    .cod-parent {
        display: none;
    }

    .address-text {
        height: 40px;
    }

    .card-box {
        box-shadow: rgba(0, 0, 0, 0.15) 0px 5px 15px;
        padding: 20px;
        margin-bottom: 30px;
    }

    .card-box label {
        margin-bottom: 5px !important;
    }

    select.form-control-sm~.select2-container--default .select2-selection--single {
        height: calc(3.7125rem + 2px) !important;
        /* height: auto; */
    }
</style>
<?php
$invoice_date = date('Y-m-d', time());
?>
<!-- Main content -->
<section class="content py-2">

    <!-- Default box -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Shipment</h3>

            <div class="card-tools">
                <a href="{{url('retailer/shipment')}}" class="btn btn-sm btn-warning"><i class="fas fa-hand-point-left"></i>&nbsp;Back</a>
            </div>
        </div>

        <form id="form" method="post" action="{{ url('retailer/shipment') }}/{{$order->_id}}" class="form-horizontal form-label-left" enctype="multipart/form-data" autocomplete="off">
            <div class="card-body">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4">
                        <div class="card-box">
                            <h6>Docket Information:</h6>
                            <div class="row mb-2">
                                <div class="form-group col-sm-6">
                                    <label for="phone">Reference No<span class="requride_cls">*</span></label>
                                    <input type="number" name="ref_no" readonly class="form-control form-control-sm" id="ref_no" value="{{$order->ref_no??''}}" placeholder="Reference No">
                                    <span class="requride_cls" id="ref_no_msg"></span>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Actual Weight(Kg)<span class="requride_cls">*</span></label>
                                    <input type="text" name="parcel_weight" class="box_weight calculate_crf_weight form-control form-control-sm" placeholder="Actual Weight" value="{{$order->parcel_weight}}">
                                    <span class="requride_cls" id="parcel_weight_msg"></span>
                                </div>
                            </div>
                            @if(!empty($outlet->risk_type) && $outlet->risk_type=='both')
                            <div class="col-sm-12">
                                <label>Risk Type<span class="requride_cls">*</span></label>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label>Owner Risk</label>
                                        <input type="radio" name="risk_type" value="owner_risk" checked="" />
                                        <span class="requride_cls" id="risk_type_msg"></span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Carrier Risk</label>
                                        <input type="radio" name="risk_type" value="carrier_risk" {{$order->risk_type == 'carrier_risk' ? 'checked' : ''}} />
                                        <span class="requride_cls" id="risk_type_msg"></span>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if(!empty($charge->min_cod_charge) && !empty($charge->cod_charge_per))
                            <hr class="mt-0">
                            <div class="form-group col-md-12">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label>Prepaid</label>
                                        <input type="radio" name="cod" value="prepaid" checked="" />
                                    </div>
                                    <div class="col-sm-3">
                                        <label>COD</label>
                                        <input type="radio" name="cod" value="cod" {{$order->cod == 'cod' ? 'checked' : ''}} />
                                    </div>

                                    <div class="col-sm-5">
                                        <div class="{{$order->cod == 'prepaid' ? 'cod-parent' : ''}}">
                                            <!-- <label>COD Amount <span class="requride_cls">*</span></label> -->
                                            <input type="number" name="cod_amount" class="form-control form-control-sm" placeholder="Enter COD amount" value="{{$order->cod_amount}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="card-box">
                                <div class="row">
                                    <div class="form-group col-sm-12">
                                        <!-- <div class=""> -->
                                        <label>Select Pickup Address<span class="requride_cls">*</span></label>
                                        <select id="pickup_address_pincode" class="form-control form-control-sm" name="pickup_address_id">
                                            @if(!empty($order->Pickup))
                                            <option value="{{$order->pickup_address_id}}">{{$order->Pickup->warehouse_location??''}}/{{$order->Pickup->pincode??''}}</option>
                                            @endif
                                        </select>

                                        <span class="requride_cls" id="pickup_address_id_msg"></span>
                                    </div>
                                    @if(!empty($order->Pickup))
                                    <div class="col-sm-12">
                                        <div class="pickup-address">
                                            <div><span><b>Warehouse: </b></span><span>{{$order->Pickup->warehouse_location??''}}</span></div>
                                            <div>{{$order->Pickup->city}}, {{$order->Pickup->state??''}}, {{$order->Pickup->pincode??''}}</div>
                                            <div>{{$order->Pickup->address_1}}</div>
                                        </div>
                                    </div>
                                    @endif

                                </div>


                                <div class="row mt-3">
                                    <div class="form-group col-md-12">
                                        <label><input type="checkbox" name="sameRto" id="rtoAddressCheckbox" value="1" {{empty($order->same_rto_address)?'':'checked="checked"'}} class="checkbox"> RTO address same as pickup address.</label>
                                    </div>

                                    <div class="form-group col-sm-12 showRTO {{empty($order->same_rto_address)?'':'d-none'}}">
                                        <label>Select RTO Address<span class="requride_cls">*</span></label>
                                        <select id="rto_address_pincode" class="form-control form-control-sm" name="rto_address_id" style="width: 100% !important; height:auto !important">
                                            @if(!empty($order->Rto))
                                            <option value="{{$order->rto_address_id}}">{{$order->Rto->warehouse_location??''}}/{{$order->Rto->pincode??''}}</option>
                                            @else
                                            <option value="{{$order->pickup_address_id}}">{{$order->Pickup->warehouse_location??''}}/{{$order->Pickup->pincode??''}}</option>
                                            @endif
                                        </select>
                                        <span class="requride_cls cl" id="rto_address_id_msg"></span>
                                    </div>
                                    @if(!empty($order->Rto))
                                    <div class="col-sm-12 showRTO {{empty($order->same_rto_address)?'':'d-none'}}">
                                        <div class="rto-address">
                                            <div><span><b>Warehouse: </b></span><span>{{$order->Rto->warehouse_location??''}}</span></div>
                                            <div>{{$order->Rto->city}}, {{$order->Rto->state??''}}, {{$order->Rto->pincode??''}}</div>
                                            <div>{{$order->Rto->address_1}}</div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-sm-12 showRTO {{empty($order->same_rto_address)?'':'d-none'}}">
                                        <div class="rto-address">
                                            <div><span><b>Warehouse: </b></span><span>{{$order->Pickup->warehouse_location??''}}</span></div>
                                            <div>{{$order->Pickup->city}}, {{$order->Pickup->state??''}}, {{$order->Pickup->pincode??''}}</div>
                                            <div>{{$order->Pickup->address_1}}</div>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                            </div>

                            <div class="card-box">
                                <h6>Product Description:<span class="requride_cls">*</span></h6>
                                <div class="row mb-2">
                                    <div class="form-group col-md-12">
                                        <textarea class="form-control form-control-sm product_description" name="product_description" placeholder="Enter Product Description">{{$order->product_description}}</textarea>
                                        <span class="requride_cls" id="product_description_msg"></span>
                                    </div>
                                </div>

                                <!-- <div class="row">
                                    <div class="col-md-12">
                                        <label><input type="checkbox" name="external_shipment" {{$order->external_shipment=='1'?'checked':''}} value="1">&nbsp;External Shipment</label>
                                    </div>
                                </div> -->

                            </div>
                        </div>

                    </div>
                    <div class="col-md-8">
                        <div class="card-box">
                            <h6>Delivery Location Information:</h6>
                            <hr class="mt-0">
                            <div class="row mb-2">
                                <div class="form-group col-md-4">
                                    <label>Phone Number<span class="requride_cls">*</span></label>
                                    <input type="number" class="form-control form-control-sm" name="delivery[phone]" value="{{$order->delivery['phone']??''}}" placeholder="Phone Number">
                                    <span class="requride_cls" id="delivery_phone_msg"></span>
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Alternate Phone No</label>
                                    <input type="number" class="form-control form-control-sm" id="delivery_phone" value="{{$order->delivery['alternate_phone']??''}}" name="delivery[alternate_phone]" placeholder="Alternate Phone">
                                    <span class="requride_cls cl" id="delivery_alternate_phone_msg"></span>
                                </div>


                                <div class="form-group col-md-4">
                                    <label>Email</label>
                                    <input type="email" class="form-control form-control-sm" name="delivery[email]" value="{{$order->delivery['email']??''}}" placeholder="Email">
                                    <span class="requride_cls cl" id="email_msg"></span>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Receiver Name<span class="requride_cls">*</span></label>
                                    <input type="text" class="form-control form-control-sm" name="delivery[name]" value="{{$order->delivery['name']??''}}" placeholder="Receiver Name">
                                    <span class="requride_cls" id="delivery_name_msg"></span>
                                </div>

                                <div class="form-group col-md-6"></div>


                                <div class="form-group col-md-6">
                                    <label>Address<span class="requride_cls">*</span></label>
                                    <input type="text" class="form-control form-control-sm" name="delivery[address]" value="{{$order->delivery['address']??''}}" placeholder="Address">
                                    <span class="requride_cls" id="delivery_address_msg"></span>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Landmark</label>
                                    <input type="text" class="form-control form-control-sm" value="{{$order->delivery['landmark']??''}}" name="delivery[landmark]" placeholder="Landmark">
                                    <span class="requride_cls cl" id="landmark_msg"></span>
                                </div>

                                <div class="form-group col-md-3">
                                    <label>Pincode<span class="requride_cls">*</span></label>
                                    <input type="text" class="form-control form-control-sm" name="delivery[pincode]" id="pin_code" value="{{$order->delivery['pincode']??''}}" placeholder="Pincode">
                                    <span class="requride_cls" id="delivery_pincode_msg"></span>
                                </div>

                                <div class="form-group col-md-3">
                                    <label>Area<span class="requride_cls">*</span></label>
                                    <input type="text" class=" area_name form-control form-control-sm" readonly name="delivery[area]" id="area" value="{{$order->delivery['area']??''}}" placeholder="Area">
                                    <span class="requride_cls" id="delivery_area_msg"></span>
                                </div>

                                <div class="form-group col-md-3">
                                    <label>City<span class="requride_cls">*</span></label>
                                    <input type="text" class=" city form-control form-control-sm" readonly name="delivery[city]" id="city" value="{{$order->delivery['city']??''}}" placeholder="City">
                                    <span class="requride_cls" id="delivery_city_msg"></span>
                                </div>

                                <div class="form-group col-md-3">
                                    <label>State<span class="requride_cls">*</span></label>
                                    <input type="text" class="state form-control form-control-sm" readonly name="delivery[state]" id="state" value="{{$order->delivery['state']??''}}" placeholder="State">
                                    <span class="requride_cls" id="delivery_state_msg"></span>
                                </div>
                                <input type="hidden" name="delivery[zone_id]" id="zone_id" value="{{$order->delivery['zone_id']??''}}">

                            </div>
                        </div>


                        <div class="card-box">

                            <h6 class="mb-2">Invoices:</h6>

                            <div id="shipper_invoice" class="mb-2">
                                <hr class="mt-0">
                                @if(!empty($order->invoices))
                                @foreach($order->invoices as $key=>$invoice)
                                <?php $invoice = (object)$invoice; ?>
                                <div class="row remove-ele">
                                    <div class="form-group col-md-2">
                                        @if($loop->first)<label>E-Way bill no.</label>@endif
                                        <input type="text" class="form-control form-control-sm" name="invoices[{{$key}}][eway_bill_no]" value="{{$invoice->eway_bill_no??''}}" placeholder="E-Way bill no.">
                                        <span class="requride_cls" id="invoices_{{$key}}_eway_bill_no_msg"></span>
                                    </div>

                                    <div class="form-group col-md-2">
                                        @if($loop->first)<label>Invoice No.<span class="requride_cls">*</span></label>@endif
                                        <input type="text" class="form-control form-control-sm" name="invoices[{{$key}}][invoice_no]" value="{{$invoice->invoice_no??''}}" placeholder="Invoice No.">
                                        <span class="requride_cls" id="invoices_{{$key}}_invoice_no_msg"></span>
                                    </div>

                                    <div class="form-group col-md-2">
                                        @if($loop->first)<label>Invoice Amt<span class="requride_cls">*</span></label>@endif
                                        <input type="text" class="form-control form-control-sm" name="invoices[{{$key}}][invoice_amount]" value="{{$invoice->invoice_amount??''}}" placeholder="Invoice Amount">
                                        <span class="requride_cls" id="invoices_{{$key}}_invoice_amount_msg"></span>
                                    </div>

                                    <div class="form-group col-md-2">
                                        @if($loop->first)<label>Invoice Date<span class="requride_cls">*</span></label>@endif
                                        <input type="date" class="form-control form-control-sm" name="invoices[{{$key}}][invoice_date]" value="{{$invoice->invoice_date??''}}" placeholder="Invoice Date">
                                        <span class="requride_cls" id="invoices_{{$key}}_invoice_date_msg"></span>
                                    </div>

                                    <!-- <div class="form-group col-md-2">
                                    @if($loop->first) <label>GST No</label>@endif
                                    <input type="text" class="form-control form-control-sm" name="invoices[{{$key}}][gst_no]" value="{{$invoice->gst_no??''}}" placeholder="GST No">
                                    <span class="requride_cls" id="invoices_{{$key}}_gst_no_msg"></span>
                                     </div> -->

                                    <div class="form-group col-md-3">
                                        @if($loop->first) <label>Attachment </label>@endif
                                        <input type="file" class="form-control form-control-sm" name="invoices[{{$key}}][invoice_attachment]">
                                        @if(!empty($invoice->invoice_attachment))<a href="{{$invoice->invoice_attachment}}" class="text-center" title="{{$invoice->attachment_name}}" data-toggle="tooltip" data-placement="bottom" target="_blank">&nbsp;&nbsp;<i class="fas fa-paperclip"></i></a>@endif
                                        <span class="requride_cls" id="invoices_{{$key}}_invoice_attachment_msg"></span>
                                    </div>

                                    <div class="form-group col-md-1 {{$loop->first?'mt-4':''}}">
                                        @if($loop->first)
                                        <a href="javascript:void(0);" id="add-more" class="btn btn-sm btn-success"><i class="fas fa-plus-circle"></i></a>
                                        @else
                                        <button type="button" class="remove btn-sm btn btn-danger"><i class="fas fa-minus-circle"></i></button>
                                        @endif
                                    </div>

                                </div>
                                @endforeach
                                @else
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label>E-Way bill no.<span class="requride_cls">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="invoices[0][eway_bill_no]" placeholder="E-Way bill no.">
                                        <span class="requride_cls" id="invoices_0_eway_bill_no_msg"></span>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label>Invoice No.<span class="requride_cls">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="invoices[0][invoice_no]" placeholder="Invoice No.">
                                        <span class="requride_cls" id="invoices_0_invoice_no_msg"></span>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label>Invoice Amt<span class="requride_cls">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="invoices[0][invoice_amount]" placeholder="Invoice Amount">
                                        <span class="requride_cls" id="invoices_0_invoice_amount_msg"></span>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label>Invoice Date<span class="requride_cls">*</span></label>
                                        <input type="date" class="form-control form-control-sm" name="invoices[0][invoice_date]" placeholder="Invoice Date" value="{{$invoice_date}}">
                                        <span class="requride_cls" id="invoices_0_invoice_date_msg"></span>
                                    </div>

                                    <!-- <div class="form-group col-md-2">
                                    <label>GST No</label>
                                    <input type="text" class="form-control form-control-sm" name="invoices[0][gst_no]" value="" placeholder="GST No">
                                    <span class="requride_cls" id="invoices_0_gst_no_msg"></span>
                                    </div> -->

                                    <div class="form-group col-md-3">
                                        <label>Attachment</label>
                                        <input type="file" class="form-control form-control-sm" name="invoices[0][invoice_attachment]">
                                        <span class="requride_cls" id="invoices_0_invoice_attachment_msg"></span>
                                    </div>

                                    <div class="form-group col-md-1 mt-4">
                                        <a href="javascript:void(0);" id="add-more" class="btn btn-sm btn-success"><i class="fas fa-plus-circle"></i></a>
                                    </div>

                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="card-box">
                            <h6>Dimensions:</h6>
                            <hr class="mt-0">

                            <div class="row mb-2">
                                <div id="qtyDiv" class="col-md-12">
                                    @php
                                    $total_dim = 0;
                                    @endphp
                                    @if(!empty($order->dimensions))
                                    @php
                                    $k = 1;
                                    @endphp
                                    @foreach($order->dimensions as $j=>$dim)

                                    <?php

                                    $dim = (object)$dim;

                                    ?>
                                    <div class="remove-ele">
                                        @if($k == 1)
                                        <div class="row d-none">
                                            <div class="form-group col-md-2">
                                                <div class="form-check">
                                                    <label class="form-check-label">
                                                        <label class="form-check-label">
                                                            <input type="radio" name="dimensions[{{$j}}][type]" value="cm" {{ !empty($dim->type) && $dim->type=='cm'?'checked':''}} id="typecm" class="dimension_type shipment_mode  form-check-input calculate_crf_weight cm">Cm
                                                        </label>

                                                </div>
                                            </div>

                                            <div class="form-group col-md-2">

                                                <div class="form-check">
                                                    <input type="radio" name="dimensions[{{$j}}][type]" value="inch" id="typeinch" {{ !empty($dim->type) && $dim->type=='inch'?'checked':''}} class="dimension_type shipment_mode form-check-input calculate_crf_weight inch">Inch
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                        $k++;
                                        @endphp
                                        @endif
                                        <div class="qty-card row">
                                            <!-- <input type="hidden" name="dimensions[{{$j}}][type]" value="{{!empty($dim->type)?$dim->type:''}}"> -->
                                            <div class="form-group col-md-2">
                                                @if($loop->first)<label>Box<span class="requride_cls">*</span></label>@endif
                                                <input type="text" name="dimensions[{{$j}}][box]" value="{{$dim->box??''}}" class="box calculate_crf_weight form-control form-control-sm" placeholder="Box">
                                                <span class="requride_cls" id="dimensions_{{$j}}_box_msg"></span>
                                            </div>

                                            <span class="requride_cls" id="dimensions_{{$j}}_invoice_date_msg"></span>
                                            <div class="form-group col-md-3">
                                                @if($loop->first)<label>Length(<span class="inch_cm">{{$dim->type}}</span>)<span class="requride_cls">*</span></label>@endif
                                                <input type="number" name="dimensions[{{$j}}][length]" value="{{$dim->length??''}}" class="length calculate_crf_weight form-control form-control-sm" placeholder="Length">
                                                <span class="requride_cls" id="dimensions_{{$j}}_length_msg"></span>
                                            </div>

                                            <div class="form-group col-md-3">
                                                @if($loop->first)<label>Height(<span class="inch_cm">{{$dim->type}}</span>)<span class="requride_cls">*</span></label>@endif
                                                <input type="number" name="dimensions[{{$j}}][height]" value="{{$dim->height??''}}" class="height calculate_crf_weight form-control form-control-sm" placeholder="Height">
                                                <span class="requride_cls" id="dimensions_{{$j}}_height_msg"></span>
                                            </div>
                                            <div class="form-group col-md-3">
                                                @if($loop->first)<label>Width(<span class="inch_cm">{{$dim->type}}</span>)<span class="requride_cls">*</span></label>@endif
                                                <input type="number" name="dimensions[{{$j}}][width]" value="{{$dim->width??''}}" class="width calculate_crf_weight form-control form-control-sm" placeholder="Width">
                                                <span class="requride_cls" id="dimensions_{{$j}}_width_msg"></span>
                                            </div>
                                            <!-- <div class="form-group col-md-3">
                                        @if($loop->first)<label title="Without CFT">Total Width(<span class="inch_cm">Kg</span>)<span class="requride_cls">*</span></label>@endif
                                        <input type="text" name="dimensions[{{$j}}][total_weight_wc]" class="total_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Weight" value="{{$dim->total_weight_wc ?? '0.00'}}">
                                        <span class="requride_cls" id="dimensions_{{$j}}_total_weight_wc_msg"></span>
                                    </div> -->
                                            <input type="hidden" name="dimensions[{{$j}}][volumetric_weight_box]" value="{{$dim->volumetric_weight_box??''}}" class="volumetric_weight_box calculate_crf_weight form-control form-control-sm" placeholder="Vol Weight/Box">
                                            <input type="hidden" name="dimensions[{{$j}}][volumetric_weight]" value="{{$dim->volumetric_weight??''}}" class="volumetric_weight calculate_crf_weight form-control form-control-sm" placeholder="Volumetric Weight">

                                            <div class="form-group col-md-1 {{$loop->first?'mt-4':''}}">
                                                @if($loop->first)
                                                <a href="javascript:void(0);" id="add-more-qty" class="btn btn-sm btn-success"><i class="fas fa-plus-circle"></i></a>
                                                @else
                                                <button type="button" class="remove btn-sm btn btn-danger"><i class="fas fa-minus-circle"></i></button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else

                                    <div class="qty-card row">
                                        <div class="form-group col-md-2">
                                            <label>Box<span class="requride_cls">*</span></label>
                                            <input type="numeric" name="dimensions[0][box]" value="1" class="box calculate_crf_weight form-control form-control-sm" placeholder="Box">
                                            <span class="requride_cls" id="dimensions_0_box_msg"></span>
                                        </div>
                                        {{--<div class="form-group col-md-2">
                                            <label>Box Weight<span class="requride_cls">*</span></label>
                                            <input type="text" name="dimensions[0][box_weight]" class="box_weight calculate_crf_weight form-control form-control-sm" placeholder="Box Weight">
                                            <span class="requride_cls" id="dimensions_0_box_weight_msg"></span>
                                        </div>--}}
                                        <div class="form-group col-md-3">
                                            <label id>Length(<span class="inch_cm">{{$dim->type}}</span>)<span class="requride_cls">*</span></label>
                                            <input type="number" value="10" name="dimensions[0][length]" class="length calculate_crf_weight form-control form-control-sm" placeholder="Length">
                                            <span class="requride_cls" id="dimensions_0_length_msg"></span>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Height(<span class="inch_cm">{{$dim->type}}<span class="requride_cls">*</span></span>)</label>
                                            <input type="number" value="9" name="dimensions[0][height]" class="height calculate_crf_weight form-control form-control-sm" placeholder="Height">
                                            <span class="requride_cls" id="dimensions_0_height_msg"></span>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>Width(<span class="inch_cm">{{$dim->type}}<span class="requride_cls">*</span></span>)</label>
                                            <input type="number" value="10" name="dimensions[0][width]" class="width calculate_crf_weight form-control form-control-sm" placeholder="Width">
                                            <span class="requride_cls" id="dimensions_0_height_msg"></span>
                                        </div>
                                    </div>
                                    <!-- <div class="form-group col-md-2">
                                    <label title="Without CFT">Total Width(<span class="inch_cm">Kg</span>)<span class="requride_cls">*</span></label>
                                    <input type="text" name="dimensions[0][total_weight_wc]" class="total_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Weight" value="0.00">
                                    <span class="requride_cls" id="dimensions_0_total_weight_wc_msg"></span>
                                    </div> -->
                                    <input type="hidden" name="dimensions[0][volumetric_weight_box]" class="volumetric_weight_box calculate_crf_weight form-control form-control-sm" placeholder="Vol Weight/Box">
                                    <input type="hidden" name="dimensions[0][volumetric_weight]" class="volumetric_weight calculate_crf_weight form-control form-control-sm" placeholder="Volumetric Weight">
                                    <div class="form-group col-md-1 mt-4">
                                        <a href="javascript:void(0);" id="add-more-qty" class="btn btn-sm btn-success"><i class="fas fa-plus-circle"></i></a>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <input type="hidden" name="total_weight" value="{{$order->total_weight??''}}" id="total_weight" class="form-control form-control-sm" placeholder="Total Weight">
                        </div>
                    </div>
                </div>
            </div>

            <!-- /.card-body -->
            <div class="card-footer text-center">
                <a href="{{url('retailer/shipment')}}" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn btn-success" id="save">Update</button>
            </div>
        </form>
    </div>
</section>
<!-- /.content -->

@push('custom-script')
<script>
    $(document).ready(function() {

        $('#pickup_address_pincode').select2({
            ajax: {
                url: "{{url('retailer/getpickup-address')}}",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                delay: 250,
                type: 'GET',
                data: function(params) {
                    return {
                        'retailer_id': '{{$order->retailer_id}}',
                        pincode: params.term, // search term
                    };
                },
                processResults: function(data) {
                    var arr = []
                    $.each(data, function(index, value) {
                        arr.push({
                            id: value?.pickup_id,
                            text: value?.value + '<br>' + value?.city + ', ' + value?.state + ', ' + value.address + ', ' + value?.pincode
                        })
                    })
                    return {
                        results: arr
                    };
                },
                cache: true
            },
            escapeMarkup: function(markup) {
                return markup;
            },
            minimumInputLength: 2,
            templateSelection: function(selected) {
                if (selected) {
                    return selected.text;
                }
                return 'Select pickup address';
            }
        }).on('select2:open', function(e) {
            if ($('#pickup_address_pincode').val().length < 2) {
                $('.select2-dropdown').html('<div class="select2-results__message">Please enter Warehouse/Pincode minimum 2 Characters.</div>');
            }
        }).on('select2:select', function(e) {
            var selectedData = e.params.data;
            let id = selectedData.id;
            $.ajax({
                url: "{{url('retailer/get-pickup-detail')}}/" + id,
                type: 'GET',
                dataType: 'JSON',
                beforeSend: function() {
                    $('.pickup-address').html(`<div class="text-center"><span class="text-center spinner-border spinner-border-sm" role="status" aria-hidden="true"></span></div>`);
                },
                success: function(res) {
                    if (res.status) {
                        $('.pickup-address').html(`
                        <div><span><b>Warehouse: </b></span><span>${res.record.warehouse_location}</span></div>
                        <div>${res.record.city}, ${res.record.state}, ${res.record.pincode}</div>
                        <div>${res.record.address_1}</div>
                    `);
                    } else {
                        $('.pickup-address').html(`${res.msg}`);
                    }
                }
            })
        });



        $('#rtoAddressCheckbox').click(function() {

            var rtoAddress = $('#rtoAddressCheckbox').is(':checked') ? $('#rtoAddressCheckbox').val() : null;
            if (rtoAddress == 1) {
                $('.showRTO').addClass('d-none').removeClass('d-block');
                // $('#rto_address_pincode').html('').select2();
            } else {
                $('.showRTO').removeClass('d-none').addClass('d-block');
            }
        });

        $('#rto_address_pincode').select2({
            ajax: {
                url: "{{ url('retailer/getpickup-address') }}",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                delay: 250,
                type: 'GET',
                data: function(params) {
                    return {
                        'pickup_id': $('#pickup_address_pincode').val(),
                        pincode: params.term, // search term
                    };
                },
                processResults: function(data) {
                    var arr = []
                    $.each(data, function(index, value) {
                        arr.push({
                            id: value?.pickup_id,
                            text: value?.value + '<br>' + value?.city + ', ' + value?.state + ', ' + value.address + ', ' + value?.pincode
                        })
                    })
                    return {
                        results: arr
                    };
                },
                cache: true
            },
            escapeMarkup: function(markup) {
                return markup;
            },
            minimumInputLength: 0,
            templateSelection: function(selected) {
                if (selected) {
                    return selected.text;
                }
                return 'Select RTO address';
            }
        }).on('select2:open', function(e) {
            // alert($('#pickup_address_pincode').val());
            if ($('#rto_address_pincode').val() != null) {
                if ($('#rto_address_pincode').val().length <= 2) {
                    $('.select2-dropdown').html(
                        '<div class="select2-results__message">Please enter Warehouse/Pincode minimum 2 Characters.</div>'
                    );
                }
            }
        }).on('select2:select', function(e) {
            var selectedData = e.params.data;
            let id = selectedData.id;
            $.ajax({
                url: "{{ url('retailer/get-pickup-detail') }}/" + id,
                type: 'GET',
                dataType: 'JSON',
                beforeSend: function() {
                    $('.rto-address').html(
                        `<div class="text-center"><span class="text-center spinner-border spinner-border-sm" role="status" aria-hidden="true"></span></div>`
                    );
                },
                success: function(res) {
                    if (res.status) {
                        $('.rto-address').html(`
            <div><span><b>Warehouse: </b></span><span>${res.record.code}</span>, <span>${res.record.warehouse_location}</span></div>
            <div>${res.record.city}, ${res.record.state}, ${res.record.pincode}</div>
            <div>${res.record.address_1}</div>
        `);
                    } else {
                        $('.rto-address').html(`${res.msg}`);
                    }
                }
            })
        });



        $('body').on('change', '[name="cod"]', function() {
            var cod = $('input[name="cod"]:checked').val(); //cod-parent
            if (cod == 'cod') {
                $('.cod-parent').show();
                $('input[name="cod_amount"]').prop('required', true);
            } else {
                $('.cod-parent').hide();
                $('input[name="cod_amount"]').prop('required', false);
            }
            //console.log($('input[name="cod"]:checked').val());
        });

        $('#pin_code').keyup(function() {
            $('#state').val('');
            $('#area').val('');
            $('#zone_id').val('');
            $('#city').val('');
            let pincode = $(this).val();
            if (pincode.length < 6)
                return false;
            $.ajax({
                url: "{{url('retailer/getpincode')}}",
                dataType: "json",
                data: {
                    pincode: pincode
                },
                success: function(res) {
                    $('#city').val(res[0].city);
                    $('#state').val(res[0].state);
                    $('#area').val(res[0].area_name);
                    $('#zone_id').val(res[0].zone_id);
                }
            });
        })

        $('.product_description').autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{url('retailer/get-product')}}",
                    dataType: "json",
                    data: {
                        name: request.term
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
            minLength: 2,
            select: function(event, ui) {},
            change: function(event, ui) {},
            open: function() {},
            close: function() {}
        });

        $(document).on('change', '.shipment_mode', function() {
            $('.box').trigger('keyup')
        });

        $(document).on('keyup change', '.calculate_crf_weight,.box', function(e) {
            let div = 27000;
            if ($('#typeinch').is(':checked')) {
                var type = 'inch';
                div = 1728;
            } else if ($('#typecm').is(':checked')) {
                var type = 'cm';
                div = 27000;
            }
            //console.log('type ',type);
            $('#qtyDiv').find('.qty-card').each(function() {
                let box = $(this).find('.box').val();
                let l = $(this).find('.length').val();
                let w = $(this).find('.width').val();
                let h = $(this).find('.height').val();
                let total_weight = ((l * w * h) * box) / div;
                $(this).find('.total_weight').val(total_weight.toFixed(2));
                //let total_weight_wc = $(this).find('.box').val();
            });
            $('.inch_cm').each(function() {
                $(this).text(type);
            });

        });

        $(document).on('keyup change', '.calculate', function() {

            let selector = $(this).parent().parent();
            let qty = selector.find('.qty').val();
            let price = selector.find('.box_value').val();
            if (qty < 0 || price < 0)
                return false;

            qty = qty ? qty : 0; //qty.replace(/\s/g, '');
            price = price ? price : 0; //price.replace(/\s/g, '');

            let amount = parseInt(qty) * parseFloat(price);
            selector.find('.total_value').val(amount);

            let amountV = 0;
            $('.product-card').each(function(e) {
                let V = $(this).find('.total_value').val();
                amountV = parseFloat(amountV) + parseFloat(V);
            })
            $('#total_amount').val(amountV);
        });



        $('#pin_code').on('keyup change show', function() {
            let pincode = $(this).val();
            $.ajax({
                url: "{{url('retailer/getpincode')}}",
                method: 'GET',
                dataType: 'JSON',
                success: function(res) {
                    if (res.status == 'success')
                        $.each(res.data, (index, val) => {
                            if (val.pincode == pincode) {
                                $('.city').val(val.city);
                                $('.state').val(val.state);
                                $('.area_name').val(val.area_name);
                            } else {
                                $('.city').val('');
                                $('.state').val('');
                                $('.area_name').val('');
                            }
                        })
                }
            })
        })

        var i = <?= !empty($key) ? $key + 1 : 1 ?>;
        $(document).on('click', '#add-more', function() {

            let html = `<div class="qty-card row remove-ele">
                        <div class="form-group col-md-2">
                            <input type="text" class="form-control form-control-sm" name="invoices[${i}][eway_bill_no]" placeholder="E-Way bill no.">
                            <span class="requride_cls" id="invoices_${i}_eway_bill_no_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            <input type="text" class="form-control form-control-sm" value="{{rand(11111,99999)}}${i}" name="invoices[${i}][invoice_no]" placeholder="Invoice No.">
                            <span class="requride_cls" id="invoices_${i}_invoice_no_msg"></span>
                        </div>
                        <div class="form-group col-md-2">
                            <input type="text" class="form-control form-control-sm" name="invoices[${i}][invoice_amount]" placeholder="Invoice Amount">
                            <span class="requride_cls" id="invoices_${i}_invoice_amount_msg"></span>
                        </div>
                        <div class="form-group col-md-2">
                            <input type="date" class="form-control form-control-sm" name="invoices[${i}][invoice_date]" placeholder="Invoice Date" value="{{$invoice_date}}">
                            <span class="requride_cls" id="invoices_${i}_invoice_date_msg"></span>
                        </div>

                       <!-- <div class="form-group col-md-2">
                            <input type="text" class="form-control form-control-sm" name="invoices[${i}][gst_no]" value="{{$order->delivery['gst_no']??''}}" placeholder="GST No">
                            <span class="requride_cls" id="invoices_${i}_gst_no_msg"></span>
                        </div>-->

                        <div class="form-group col-md-3">
                            <input type="file" class="form-control form-control-sm" name="invoices[${i}][invoice_attachment]">
                            <span class="requride_cls" id="invoices_${i}_invoice_attachment_msg"></span>
                        </div>

                        <div class="form-group col-md-1">
                        <button type="button" class="remove btn-sm btn btn-danger"><i class="fas fa-minus-circle"></i></button>
                        </div>

                    </div>`;

            // <div class="form-group col-md-2">
            //         <input type="text" class="form-control form-control-sm" name="invoices[${i}][invoice_amount]" placeholder="Invoice Amount">
            //         <span class="requride_cls" id="invoice_amount_msg"></span>
            //     </div>

            i++;
            $('#shipper_invoice').append(html);
        });


        var j = <?= !empty($j) ? $j + 1 : 1 ?>;
        $(document).on('click', '#add-more-qty', function() {
            var type = $('.dimension_type:checked').val();
            let html = `<div class=" qty-card row remove-ele">
            <input type="hidden" name="dimensions[${j}][type]" value="${type}" >
                            <div class="form-group col-md-2">
                                <input type="text" name="dimensions[${j}][box]" class="box calculate_crf_weight form-control form-control-sm" placeholder="Box">
                                <span class="requride_cls" id="dimensions_${j}_box_msg"></span>
                            </div>
                           <!-- <div class="form-group col-md-2">
                                <input type="text" name="dimensions[${j}][box_weight]" class="box_weight calculate_crf_weight form-control form-control-sm" placeholder="Box Weight">
                            </div>-->
                            <div class="form-group col-md-3">
                                <input type="number" name="dimensions[${j}][length]" class="length calculate_crf_weight form-control form-control-sm" placeholder="Length">
                                <span class="requride_cls" id="dimensions_${j}_length_msg"></span>
                            </div>

                            <div class="form-group col-md-3">
                                <input type="number" name="dimensions[${j}][height]" class="height calculate_crf_weight form-control form-control-sm" placeholder="Height">
                                <span class="requride_cls" id="dimensions_${j}_height_msg"></span>
                            </div>
                            <div class="form-group col-md-3">
                                <input type="number" name="dimensions[${j}][width]" class="width calculate_crf_weight form-control form-control-sm" placeholder="Width">
                                <span class="requride_cls" id="dimensions_${j}_width_msg"></span>
                            </div>
                             <!--<div class="form-group col-md-2">
                                    <input type="text" name="dimensions[${j}][total_weight_wc]" class="total_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Weight">
                                    <span class="requride_cls" id="dimensions_${j}_total_weight_wc_msg"></span>
                            </div>-->
                            <input type="hidden" readonly name="dimensions[${j}][volumetric_weight_box]" class="volumetric_weight_box calculate_crf_weight form-control form-control-sm" placeholder="Vol Weight/Box">
                            <input type="hidden" readonly name="dimensions[${j}][volumetric_weight]" class="volumetric_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Vol Weight">

                            <div class="form-group col-md-1">
                            <button type="button" class="remove btn-sm btn btn-danger"><i class="fas fa-minus-circle"></i></button>
                            </div>
                        </div>`;
            j++;
            $('#qtyDiv').append(html);
        });

        $(document).on('click', '.remove', function() {
            $(this).closest('.remove-ele').remove();
        });

        /*start form submit functionality*/
        $("#form").submit(function(e) {
            e.preventDefault();
            formData = new FormData(this);
            var url = $(this).attr('action');
            $.ajax({
                data: formData,
                type: "POST",
                url: url,
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#save').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Saving...`).attr('disabled', true);
                },
                success: function(res) {
                    //hide loader
                    $('#save').html('Save').removeAttr('disabled');

                    /*Start Validation Error Message*/
                    $('span.custom-text-danger').html('');
                    $.each(res.validation, (index, msg) => {
                        $(`#${index.replaceAll(".", "_")}_msg`)
                            .html(`${msg}`)
                            .addClass('text-danger');
                    })
                    /*Start Validation Error Message*/

                    /*Start Status message*/
                    if (res.status == 'success' || res.status == 'error') {
                        Swal.fire(
                            `${res.status}!`,
                            res.msg,
                            `${res.status}`,
                        )
                    }
                    /*End Status message*/

                    //for reset all field
                    if (res.status == 'success') {
                        $('#custom-file-label').html('');
                    }
                }
            });
        });
        /*end form submit functionality*/

        $('#e-way-bill').click(function() {
            if ($(this).is(':checked')) {
                $('#shipper_invoice').removeClass('d-none');
            } else {
                $('#shipper_invoice').addClass('d-none');
            }
        })

        $('#pincode').keyup(function() {
            let pincode = $(this).val();
            var sel = $(this).parent().parent();
            if (pincode.length != 6)
                return false;

            $.ajax({
                url: "{{url('retailer/get-pincode')}}/" + pincode,
                method: 'GET',
                dataType: 'JSON',
                success: function(res) {
                    if (res.status) {
                        $('#area').val(res.data.area);
                        $('#state').val(res.data.state);
                        $('#distic').val(res.data.city);
                    }
                    // 
                }
            })
        })

    });
</script>
@endpush
@endsection