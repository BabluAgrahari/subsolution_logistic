@extends('retailer.layouts.app')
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
</style>
<!-- Main content -->
<section class="content py-2">

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-3">
                    <div class="card-title">
                        <h3>Shipment Detail</h3>
                        <div><span>Reference No : </span><span>{{$order->ref_no ?? '' }}</span></div>
                    </div>

                </div>
                <div class="col-7">
                    <ul>
                        @if(isset($order->courier) && !empty($order->courier))
                        <li><span>Courier Name : </span><span>{{ucwords(str_replace('_',' ',$order->courier))}}</span></li>
                        @endif
                        @if(isset($order->courier_status) && !empty($order->courier_status))
                        <li><span> Status : </span><span>{{$order->courier_status}}</span></li>
                        @endif
                        @if($order->cod == 'prepaid')
                        <li>{{ucfirst($order->cod)}}</li>
                        @else
                        <li>{{ucfirst($order->cod)}} {{ $order->cod_amount }}</li>
                        @endif
                        @if(!empty($order->awb))
                        <li>AWB No : {{$order->awb}}</li>
                        @endif
                        @if(!empty($order->lrn))
                        <li>LR No : {{$order->lrn}}</li>
                        @endif
                    </ul>
                </div>

                <div class="card-tools col-2">
                    <a href="{{url('retailer/shipment')}}" class="btn btn-sm btn-warning"><i class="fas fa-hand-point-left"></i>&nbsp;Back</a>
                    <a href="javascript:void(0);" _id="{{$order->_id}}" class="receipt btn btn-info btn-sm" data-toggle="tooltip" data-placement="right" title="Generate Receipt"><i class="fas fa-receipt"></i></a>
                </div>
            </div>

        </div>

    </div>
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-6">
                    <div class="card-title">
                        <h6>Receiver Detail</h6>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-title">
                        <h6>Pickup Detail</h6>
                    </div>
                </div>
            </div>


        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-6">
                    <div class="col-12">
                        <div>
                            <span><strong>Name : </strong></span> {{$order->delivery['name'] ?? ''}}
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <span><strong>Phone No : </strong></span> {{$order->delivery['phone'] ?? ''}}
                        </div>
                    </div>

                    <div class="col-12">
                        <div>
                            <span><strong>Alternate Phone No : </strong></span>
                            {{!empty($order->delivery['alternate_phone'])?', '.$order->delivery['alternate_phone']:'' }}
                        </div>
                    </div>

                    <div class="col-12">
                        <div>
                            <span><strong>Address : </strong></span> {{$order->delivery['address'] ?? ''}}
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <span><strong>region : </strong></span> {{$order->delivery['area'] ?? ''}}
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <span><strong>Pincode : </strong></span> {{$order->delivery['pincode'] ?? ''}}
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <span><strong>State : </strong></span> {{$order->delivery['state'] ?? ''}}
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="col-12">
                        <div>
                            <span><strong>Name : </strong></span> {{$order->Pickup->name ?? '' }}
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <span><strong>Phone No : </strong></span> {{ $order->Pickup->phone ?? ''}}
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <span><strong>Address : </strong></span> {{$order->Pickup->address_1 ?? ''}}
                        </div>
                    </div>

                    <div class="col-12">
                        <div>
                            <span><strong>region : </strong></span> {{ $order->Pickup->area_name ?? ''}}
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <span><strong>Pincode : </strong></span> {{$order->Pickup->pincode ?? ''}}
                        </div>
                    </div>
                    <div class="col-12">
                        <div>
                            <span><strong>State : </strong></span> {{$order->Pickup->state ?? '' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--<div class="card">
  	<div class="card-header">
  		<div class="card-title"><h6>Pickup Detail</h6></div>
  	</div>
  	<div  class="card-body">
  		<div class="row">
  			<div class="col-12">
  				<div>
  					<span><strong>Name : </strong></span> {{$order->Pickup->name ?? '' }}
    </div>
    </div>
    <div class="col-12">
        <div>
            <span><strong>Phone No : </strong></span> {{ $order->Pickup->phone ?? ''}}
        </div>
    </div>
    <div class="col-12">
        <div>
            <span><strong>Address1 : </strong></span> {{$order->Pickup->address_1 ?? ''}}
        </div>
    </div>
    <div class="col-12">
        <div>
            <span><strong>Address2 : </strong></span> {{$order->Pickup->address_2 ?? ''}}
        </div>
    </div>
    <div class="col-12">
        <div>
            <span><strong>region : </strong></span> {{ $order->Pickup->area_name ?? ''}}
        </div>
    </div>
    <div class="col-12">
        <div>
            <span><strong>Pincode : </strong></span> {{$order->Pickup->pincode ?? ''}}
        </div>
    </div>
    <div class="col-12">
        <div>
            <span><strong>State : </strong></span> {{$order->Pickup->state ?? '' }}
        </div>
    </div>
    </div>
    </div>
    </div>--}}
    @if(!empty($order->invoices))
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <h6>Invoice Detail</h6>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Eway Bill no</th>
                                <th>Invoice No</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>GST No</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $i =1;
                            @endphp
                            @foreach($order->invoices as $invoice)
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$invoice['eway_bill_no'] ?? ''}}</td>
                                <td>{{$invoice['invoice_no'] ?? ''}}</td>
                                <td> &#x20b9;&nbsp;{{$invoice['invoice_amount'] ?? ''}}</td>
                                <td>{{$invoice['invoice_date'] ?? ''}}</td>
                                <td>{{$invoice['gst_no'] ?? ''}}</td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
    @if(!empty($order->dimensions))
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <h6>Dimensions Detail</h6>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div>
                        <span><strong>Type:</strong></span><span>{{$order->dimensions[0]['type']}}</span>
                    </div>
                    <br>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Box</th>
                                <th>Weight/Box</th>
                                <th>Length</th>
                                <th>Height</th>
                                <th>Width</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $i =1;
                            @endphp
                            @foreach($order->dimensions as $dimension)
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$dimension['box'] ?? ''}}</td>
                                <td>{{$dimension['box_weight'] ?? ''}}</td>
                                <td>{{$dimension['length'] ?? ''}}</td>
                                <td>{{$dimension['height'] ?? ''}}</td>
                                <td>{{$dimension['width'] ?? ''}}</td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
    @if(isset($order->all_charges) && !empty($order->all_charges) && (!empty($order->lrn) || !empty($order->awb)))
    @php
    $charges = $order->all_charges
    @endphp
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                All Charges
            </div>
        </div>
        <div class="card-body">

            <div class="row">
                <div class="col-md-4">
                    <table class="table-sm table">
                        <tr>
                            <th>Total Weight</th>
                            <th>:</th>
                            <td>{{$charges['weight_charge']['weight']??$charges['total_weight']??''}}</td>
                        </tr>
                        <tr>
                            <th>Weight Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['weight_charge']['amount']??$charges['weight_charge']??''}}</td>
                        </tr>
                        <tr>
                            <th>Insurance Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['insurance_charge']??0}}</td>
                        </tr>
                        <tr>
                            <th>FSC Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['fsc_charge']??0}}</td>
                        </tr>
                        <tr>
                            <th>Docket Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['docket_charge']??0}}</td>
                        </tr>

                        <tr>
                            <th>FM Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['first_mile_charges']??0}}</td>
                        </tr>
                        <tr>
                            <th>COD Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['cod_charge']??0}}</td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-4">
                    <table class="table-sm table">
                        <tr>
                            <th>Risk Type</th>
                            <th>:</th>
                            <td>{{$charges['risk_charges']['risk_type']??ucwords(str_replace('_',' ',$charges['risk_type']??''))}}</td>
                        </tr>
                        <tr>
                            <th>Risk Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['risk_charges']['amount']??$charges['risk_charges']??''}}</td>
                        </tr>

                        <tr>
                            <th>Handling Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['handling_charges']??''}}</td>
                        </tr>
                        <tr>
                            <th>ODA Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['oda_charges']['amount']??$charges['oda_charges']??''}}</td>
                        </tr>
                        <tr>
                            <th>GST Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['gst_amount']??''}}</td>
                        </tr>
                        <tr>
                            <th>Total Charges</th>
                            <th>:</th>
                            <td>&#x20b9;&nbsp;{{$charges['total_charges']??$charges['grand_total']??''}}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
    {{-- <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit B2B Shipment</h3>

            <div class="card-tools">
                <a href="{{url('retailer/b2b-shipment')}}" class="btn btn-sm btn-warning">Back</a>
    </div>
    </div>

    <form id="form" method="post" action="{{ url('retailer/b2b-shipment') }}/{{$order->_id}}" class="form-horizontal form-label-left" enctype="multipart/form-data" autocomplete="off">
        <div class="card-body">
            @csrf
            @method('PUT')

            <div class="card-box">
                <h6>Docket Information:</h6>
                <hr class="mt-0">
                <div class="row mb-2">
                    <div class="form-group col-sm-3">
                        <label for="phone">Reference No<span class="requride_cls">*</span></label>
                        <input type="text" name="ref_no" class="form-control form-control-sm" id="ref_no" value="{{$order->ref_no??''}}" placeholder="Reference No">
                        <span class="requride_cls" id="ref_no_msg"></span>
                    </div>



                </div>
            </div>

            <div class="card-box">
                <h6>Delivery Location Information:</h6>
                <hr class="mt-0">
                <div class="row mb-2">
                    <div class="form-group col-md-3">
                        <label>Receiver Name<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="delivery[name]" value="{{$order->delivery['name']??''}}" placeholder="Receiver Name">
                        <span class="requride_cls" id="receiver_name_msg"></span>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Phone Number<span class="requride_cls">*</span></label>
                        <input type="number" class="form-control form-control-sm" name="delivery[phone]" value="{{$order->delivery['phone']??''}}" placeholder="Phone Number">
                        <span class="requride_cls" id="phone_number_msg"></span>
                    </div>

                    <div class="form-group col-md-6">
                        <label>Address<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="delivery[address]" value="{{$order->delivery['address']??''}}" placeholder="Address">
                        <span class="requride_cls" id="address_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Pincode<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="delivery[pincode]" id="pin_code" value="{{$order->delivery['pincode']??''}}" placeholder="Pincode">
                        <span class="requride_cls" id="pincode_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Area<span class="requride_cls">*</span></label>
                        <input type="text" class=" area_name form-control form-control-sm" readonly="" name="delivery[area]" id="area" value="{{$order->delivery['area']??''}}" placeholder="Area">
                        <span class="requride_cls" id="area_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Distic<span class="requride_cls">*</span></label>
                        <input type="text" class=" city form-control form-control-sm" readonly="" name="delivery[distic]" id="distic" value="{{$order->delivery['distic']??''}}" placeholder="Distic">
                        <span class="requride_cls" id="distic_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>State<span class="requride_cls">*</span></label>
                        <input type="text" class="state form-control form-control-sm" readonly="" name="delivery[state]" id="state" value="{{$order->delivery['state']??''}}" placeholder="State">
                        <span class="requride_cls" id="state_msg"></span>
                    </div>
                    <input type="hidden" name="delivery[zone_id]" id="zone_id" value="{{$order->delivery['zone_id']??''}}">

                </div>
            </div>


            <div class="card-box">

                <h6 class="mb-2"><label>

                        &nbsp;Invoices</label></h6>

                <div id="shipper_invoice" class="mb-2">
                    <hr class="mt-0">
                    @if(!empty($order->invoices))
                    @foreach($order->invoices as $key=>$invoice)
                    <?php $invoice = (object)$invoice; ?>
                    <div class="row remove-ele">
                        <div class="form-group col-md-2">
                            @if($loop->first)<label>E-Way bill no.<span class="requride_cls">*</span></label>@endif
                            <input type="text" class="form-control form-control-sm" name="invoices[{{$key}}][eway_bill_no]" value="{{$invoice->eway_bill_no??''}}" placeholder="E-Way bill no.">
                            <span class="requride_cls" id="booking_date_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            @if($loop->first)<label>Invoice No.<span class="requride_cls">*</span></label>@endif
                            <input type="text" class="form-control form-control-sm" name="invoices[{{$key}}][invoice_no]" value="{{$invoice->invoice_no??''}}" placeholder="Invoice No.">
                            <span class="requride_cls" id="invoice_no_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            @if($loop->first)<label>Invoice Amount<span class="requride_cls">*</span></label>@endif
                            <input type="text" class="form-control form-control-sm" name="invoices[{{$key}}][invoice_amount]" value="{{$invoice->invoice_amount??''}}" placeholder="Invoice Amount">
                            <span class="requride_cls" id="invoice_amount_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            @if($loop->first)<label>Invoice Date<span class="requride_cls">*</span></label>@endif
                            <input type="date" class="form-control form-control-sm" name="invoices[{{$key}}][invoice_date]" value="{{$invoice->invoice_date??''}}" placeholder="Invoice Date">
                            <span class="requride_cls" id="invoice_date_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            @if($loop->first) <label>GST No</label>@endif
                            <input type="text" class="form-control form-control-sm" name="invoices[{{$key}}][gst_no]" value="{{$invoice->gst_no??''}}" placeholder="GST No">
                            <span class="requride_cls" id="gst_no_msg"></span>
                        </div>

                        <div class="form-group col-md-1">
                            @if($loop->first) <label>Attachment</label>@endif
                            <input type="file" class="form-control form-control-sm" name="invoices[0][invoice_attachment]">
                            <span class="requride_cls" id="invoice_attachment_msg"></span>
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
                            <span class="requride_cls" id="booking_date_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            <label>Invoice No.<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="invoices[0][invoice_no]" placeholder="Invoice No.">
                            <span class="requride_cls" id="invoice_no_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            <label>Invoice Amount<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="invoices[0][invoice_amount]" placeholder="Invoice Amount">
                            <span class="requride_cls" id="invoice_amount_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            <label>Invoice Date<span class="requride_cls">*</span></label>
                            <input type="date" class="form-control form-control-sm" name="invoices[0][invoice_date]" placeholder="Invoice Date">
                            <span class="requride_cls" id="invoice_date_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            <label>GST No</label>
                            <input type="text" class="form-control form-control-sm" name="invoices[0][gst_no]" value="" placeholder="GST No">
                            <span class="requride_cls" id="gst_no_msg"></span>
                        </div>

                        <div class="form-group col-md-1">
                            <label>Attachment</label>
                            <input type="file" class="form-control form-control-sm" name="invoices[0][invoice_attachment]">
                            <span class="requride_cls" id="invoice_attachment_msg"></span>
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
                            <div class="row">
                                <div class="form-group col-md-2">


                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" name="dimensions[{{$j}}][type]" value="inch" id="typeinch" {{ !empty($dim->type) && $dim->type=='inch'?'checked':''}} class="form-check-input calculate_crf_weight inch">Inch
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group col-md-2">

                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" name="dimensions[{{$j}}][type]" value="cm" {{ !empty($dim->type) && $dim->type=='cm'?'checked':''}} id="typecm" class="form-check-input calculate_crf_weight cm">Cm
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @php
                            $k++;
                            @endphp
                            @endif
                            <div class="qty-card row">
                                <div class="form-group col-md-2">
                                    @if($loop->first)<label>Box</label>@endif
                                    <input type="text" name="dimensions[{{$j}}][box]" value="{{$dim->box??''}}" class="box calculate_crf_weight form-control form-control-sm" placeholder="Box">
                                </div>
                                <div class="form-group col-md-2">
                                    @if($loop->first)<label>Weight/Box</label>@endif
                                    <input type="text" name="dimensions[{{$j}}][box_weight]" value="{{$dim->box_weight??''}}" class="box_weight calculate_crf_weight form-control form-control-sm" placeholder="Box Weight">
                                </div>
                                <div class="form-group col-md-2">
                                    @if($loop->first)<label>Length(<span class="inch_cm">{{$dim->type}}</span>)</label>@endif
                                    <input type="number" name="dimensions[{{$j}}][length]" value="{{$dim->length??''}}" class="length calculate_crf_weight form-control form-control-sm" placeholder="Length">
                                </div>

                                <div class="form-group col-md-2">
                                    @if($loop->first)<label>Height(<span class="inch_cm">{{$dim->type}}</span>)</label>@endif
                                    <input type="number" name="dimensions[{{$j}}][height]" value="{{$dim->height??''}}" class="height calculate_crf_weight form-control form-control-sm" placeholder="Height">
                                </div>
                                <div class="form-group col-md-2">
                                    @if($loop->first)<label>Width(<span class="inch_cm">{{$dim->type}}</span>)</label>@endif
                                    <input type="number" name="dimensions[{{$j}}][width]" value="{{$dim->width??''}}" class="width calculate_crf_weight form-control form-control-sm" placeholder="Width">
                                </div>
                                <input type="hidden" readonly name="dimensions[{{$j}}][volumetric_weight_box]" value="{{$dim->volumetric_weight_box??''}}" class="volumetric_weight_box calculate_crf_weight form-control form-control-sm" placeholder="Vol Weight/Box">
                                <input type="hidden" readonly name="dimensions[{{$j}}][volumetric_weight]" value="{{$dim->volumetric_weight??''}}" class="volumetric_weight calculate_crf_weight form-control form-control-sm" placeholder="Volumetric Weight">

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
                            <div class="form-group col-md-1">
                                <label>Box</label>
                                <input type="text" name="dimensions[0][box]" class="box calculate_crf_weight form-control form-control-sm" placeholder="Box">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Box Weight</label>
                                <input type="text" name="dimensions[0][box_weight]" class="box_weight calculate_crf_weight form-control form-control-sm" placeholder="Box Weight">
                            </div>
                            <div class="form-group col-md-2">
                                <label id>Length(<span class="inch_cm">{{$dim->type}}</span>)</label>
                                <input type="number" name="dimensions[0][length]" class="length calculate_crf_weight form-control form-control-sm" placeholder="Length">
                            </div>

                            <div class="form-group col-md-2">
                                <label>Height(<span class="inch_cm">{{$dim->type}}</span>)</label>
                                <input type="number" name="dimensions[0][height]" class="height calculate_crf_weight form-control form-control-sm" placeholder="Height">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Width(<span class="inch_cm">{{$dim->type}}</span>)</label>
                                <input type="number" name="dimensions[0][width]" class="width calculate_crf_weight form-control form-control-sm" placeholder="Width">
                            </div>
                            <input type="hidden" readonly name="dimensions[0][volumetric_weight_box]" class="volumetric_weight_box calculate_crf_weight form-control form-control-sm" placeholder="Vol Weight/Box">
                            <input type="hidden" readonly name="dimensions[0][volumetric_weight]" class="volumetric_weight calculate_crf_weight form-control form-control-sm" placeholder="Volumetric Weight">



                            <div class="form-group col-md-1 mt-4">
                                <a href="javascript:void(0);" id="add-more-qty" class="btn btn-sm btn-success"><i class="fas fa-plus-circle"></i></a>
                            </div>
                        </div>
                        @endif
                    </div>

                    <input type="hidden" name="total_weight" value="{{$order->total_weight??''}}" id="total_weight" class="form-control form-control-sm" placeholder="Total Weight">

                    <div class="form-group col-md-12 mt-2">
                        <div>
                            <label>Prepaid</label>
                            <input type="radio" name="cod" value="prepaid" checked="" />
                            <label>COD</label>
                            <input type="radio" name="cod" value="cod" {{$order->cod == 'cod' ? 'checked' : ''}} />


                            <div class="{{$order->cod == 'prepaid' ? 'cod-parent' : ''}}">
                                <label>COD Amount </label>
                                <input type="number" name="cod_amount" class="form-control" placeholder="Enter COD amount" value="{{$order->cod_amount}}" min="1">
                            </div>
                        </div>

                    </div>
                    <div class="form-group col-md-12 mt-2">
                        <div>
                            <h6>Risk:</h6>
                            <hr>
                            <label>Owner Risk</label>
                            <input type="radio" name="risk_type" value="owner_risk" checked="" />
                            <label>Carrier Risk</label>
                            <input type="radio" name="risk_type" value="carrier_risk" {{$order->risk_type == 'carrier_risk' ? 'checked' : ''}} />

                        </div>

                    </div>


                </div>
            </div>

            <div class="card-box">
                <h6>Box Remarks:</h6>
                <div class="row mb-2">
                    <div class="form-group col-md-12">
                        <textarea class="form-control form-control-sm" name="box_remarks" placeholder="Enter Box Remarks">{{$order->box_remarks}}</textarea>
                        <span class="requride_cls" id="box_remarks_msg"></span>
                    </div>
                </div>
            </div>

            <div class="card-box">
                <div class="row mb-2">
                    <div class="form-group col-md-6">
                        <label>Pickup Location</label>
                        <select name="pickup_address_id" class="form-control form-control-sm">
                            <option value="">Select Location</option>
                            @foreach($addresses as $address)
                            <option value="{{$address->_id}}" {{$order->pickup_address_id==$address->_id?'selected':''}}>{{ucwords($address->warehouse_location)}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="card-footer text-center">
            <a href="{{url('retailer/b2b-shipment')}}" class="btn btn-danger">Cancel</a>
            <button type="submit" class="btn btn-success" id="save">Update</button>
        </div>
    </form>
    </div>--}}
</section>
<!-- /.content -->

@push('modal')
<div class="modal " id="receiptModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Receipt</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
                <form id="receiptSave" action="{{url('retailer/save-receipt-address')}}" method="post">
                    @csrf
                    <input type="hidden" id="shipment_id" value="" name="shipment_id">
                    <input type="hidden" id="receipt_id" value="" name="receipt_id">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Name</label>
                            <input type="text" class="form-control form-control-sm" name="name" id="name" placeholder="Enter Name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Phone</label>
                            <input type="numeric" class="form-control form-control-sm" name="phone" id="phone" placeholder="Enter Phone" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea class="form-control form-control-sm" name="address" id="address" placeholder="Enter Address" required></textarea>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn-sm btn btn-success" id="saveReceipt">Generate Receipt</button>
                    </div>
                </form>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer">
            </div>
        </div>
    </div>
</div>
@endpush
@push('custom-script')
<script>
    $(document).ready(function() {

        $(document).on('click', '.receipt', function() {
            var _id = $(this).attr('_id');
            var url = '{{url("retailer/receipt-modal")}}/' + _id;
            $.ajax({
                url: url,
                data: {},
                dataType: 'JSON',
                type: 'GET',
                success: function(res) {
                    if (res.status) {
                        $('#shipment_id').val(_id);
                        $('#receipt_id').val(res.record?._id);
                        $('#name').val(res.record?.name);
                        $('#phone').val(res.record?.phone);
                        $('#address').val(res.record?.address);

                        $('#receiptModal').modal('show');
                    }
                }
            })
        })

        $('#receiptSave').submit(function(e) {
            e.preventDefault();
            formData = new FormData(this);
            var url = $(this).attr('action');
            var shipment_id = $('#receipt_id').val();
            $.ajax({
                data: formData,
                type: "POST",
                url: url,
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#saveReceipt').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Saving...`).attr('disabled', true);
                },
                success: function(res) {
                    $('#saveReceipt').html('Generate Receipt').removeAttr('disabled');
                    /*Start Status message*/
                    if (res.status) {
                        var url = "{{ url('retailer/generate-receipt') }}/" + res.shipment_id;
                        window.open(url, '_blank');
                    } else {
                        Swal.fire(
                            `${res.status?'Success':'Error'}!`,
                            res.msg,
                            `${res.status?'success':'error'}`,
                        )
                    }
                    /*End Status message*/
                }
            });
        });
    })

    $(document).ready(function() {
        $('body').on('change', '[name="cod"]', function() {
            console.log('okkkkkkkkkkkkkkkk');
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
        $('#pin_code').autocomplete({
            source: function(request, response) {
                $('#state').val('');
                $('#area').val('');
                $('#zone_id').val('');
                $('#distic').val('');
                $.ajax({
                    url: "{{url('retailer/b2bgetpincode')}}",
                    dataType: "json",
                    data: {
                        pincode: request.term
                    },
                    success: function(data) {
                        console.log('res', data);
                        response(data);
                    }
                });
            },
            minLength: 3,
            select: function(event, ui) {
                console.log('ui', ui);
                $('#area').val(ui.item.city);
                $('#state').val(ui.item.state);
                $('#pin_code').val(ui.item.value);
                $('#distic').val(ui.item.area_name);
                $('#zone_id').val(ui.item.zone_id);
            },
            change: function(event, ui) {
                // console.log('okkkkkkkkkkk');
            },
            open: function() {
                //$( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
            },
            close: function() {
                //$( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
            }
        });

        $(document).on('change', '#shipment_mode', function() {

            $('.box').trigger('keyup')
            console.log('change mode');
        });

        $(document).on('keyup change', '.calculate_crf_weight,.box', function(e) {
            console.log('calculate_crf_weight 1')
            let selector;
            console.log('this', this);
            if ($(this).hasClass('cm') || $(this).hasClass('inch')) {
                console.log('sssssssssssssssssss')
                selector = $(this).closest('#qtyDiv').find('.qty-card').first();
            } else {

                selector = $(this).parent().parent();
            }
            console.log('selector', selector);
            let l = selector.find(".length").val();
            let b = selector.find(".width").val();
            let h = selector.find(".height").val();
            let box = selector.find(".box").val();
            var cft = "<?php echo $cft->cft ?? ""; ?>"
            console.log('l', l);
            console.log('b', b);
            console.log('h', h);
            if ($('#typeinch').is(':checked')) {
                var type = 'inch';
            } else if ($('#typecm').is(':checked')) {
                var type = 'cm';
            }
            $('.inch_cm').text(type);

            len = l.replace(/\s/g, '');
            bre = b.replace(/\s/g, '');
            hei = h.replace(/\s/g, '');
            console.log('calculate_crf_weight 2 ')
            let mode = ''; //$('#shipment_mode').val();
            let qtyN = mode == 'surface' ? 4000 : 1728;

            if (type == 'inch') {
                let weight_ = len * bre * hei;
                var totalsum = weight_ / 1728;
            } else {
                let weight_ = (len) * (bre) * (hei);
                var totalsum = weight_ / 27000;
                console.log('weight1_', weight_);
                console.log('totalsum', totalsum);
                // var totalsum = sum / 27000;
            }

            // var totalsum = totalsum * cft;
            selector.find('.volumetric_weight_box').val(totalsum.toFixed(2));
            totalsum = totalsum * box;
            selector.find('.volumetric_weight').val(totalsum.toFixed(2));

            let vol_weight = 0;
            let weight = 0;
            $('.qty-card').each(function(e) {
                var vw = $(this).find('.volumetric_weight').val();

                vw = vw ? vw : 0;

                var box_weight = $(this).find('.box_weight').val();
                var box = $(this).find('.box').val();
                w = box_weight ? box_weight * box : 0;

                if (parseFloat(vw) <= parseFloat(w)) {
                    vw = w;
                }
                vol_weight = parseFloat(vol_weight) + parseFloat(vw);
            })
            console.log('type ', type);
            console.log('type ', type);
            console.log('total_weight ', total_weight);
            $('#total_weight').val(vol_weight);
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

        // $('.pincodeS').keyup(function() {
        //     let pincode = $(this).val();

        //     var sel = $(this).parent().parent();

        //     if (pincode.length != 6)
        //         return false;

        //     $.ajax({
        //         url: "{{url('retailer/get-pincode')}}/" + pincode,
        //         method: 'GET',
        //         dataType: 'JSON',
        //         success: function(res) {
        //             if (res.status) {
        //                 // console.log(res.data);
        //                 // var demo = sel.find('.country').val();
        //                 // alert(demo);
        //                 sel.find('.city').val(res.data.city);
        //                 sel.find('.state').val(res.data.state);
        //                 sel.find('.country').val(res.data.country);
        //             }
        //             // 
        //         }
        //     })
        // })

        $('#pin_code').on('keyup change show', function() {
            let pincode = $(this).val();
            $.ajax({
                url: "{{url('retailer/b2bgetpincode')}}",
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
                            <span class="requride_cls" id="booking_date_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            <input type="text" class="form-control form-control-sm" name="invoices[${i}][invoice_no]" placeholder="Invoice No.">
                            <span class="requride_cls" id="invoice_no_msg"></span>
                        </div>
                        <div class="form-group col-md-2">
                            <input type="text" class="form-control form-control-sm" name="invoices[${i}][invoice_amount]" placeholder="Invoice Amount">
                            <span class="requride_cls" id="invoice_amount_msg"></span>
                        </div>
                        <div class="form-group col-md-2">
                            <input type="date" class="form-control form-control-sm" name="invoices[${i}][invoice_date]" placeholder="Invoice Date">
                            <span class="requride_cls" id="invoice_date_msg"></span>
                        </div>

                        <div class="form-group col-md-2">
                            <input type="text" class="form-control form-control-sm" name="invoices[${i}][gst_no]" value="{{$order->delivery['gst_no']??''}}" placeholder="GST No">
                            <span class="requride_cls" id="gst_no_msg"></span>
                        </div>

                        <div class="form-group col-md-1">
                            <input type="file" class="form-control form-control-sm" name="invoices[${i}][invoice_attachment]">
                            <span class="requride_cls" id="invoice_attachment_msg"></span>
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
            let html = `<div class=" qty-card row remove-ele">
                            <div class="form-group col-md-1">
                                <input type="text" name="dimensions[${j}][box]" class="box calculate_crf_weight form-control form-control-sm" placeholder="Box">
                            </div>
                            <div class="form-group col-md-2">
                                <input type="text" name="dimensions[${j}][box_weight]" class="box_weight calculate_crf_weight form-control form-control-sm" placeholder="Box Weight">
                            </div>
                            <div class="form-group col-md-2">
                                <input type="number" name="dimensions[${j}][length]" class="length calculate_crf_weight form-control form-control-sm" placeholder="Length">
                            </div>

                            <div class="form-group col-md-2">
                                <input type="number" name="dimensions[${j}][height]" class="height calculate_crf_weight form-control form-control-sm" placeholder="Height">
                            </div>
                            <div class="form-group col-md-2">
                                <input type="number" name="dimensions[${j}][width]" class="width calculate_crf_weight form-control form-control-sm" placeholder="Width">
                            </div>
                            <input type="hidden" readonly name="dimensions[${j}][volumetric_weight_box]" class="volumetric_weight_box calculate_crf_weight form-control form-control-sm" placeholder="Vol Weight/Box">
                            <input type="hidden" readonly name="dimensions[${j}][volumetric_weight]" class="volumetric_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Vol Weight">

                            <div class="form-group col-md-1">
                            <button type="button" class="remove btn-sm btn btn-danger"><i class="fas fa-minus-circle"></i></button>
                            </div>
                        </div>`;

            // <div class="form-group col-md-2">
            //         <input type="number" readonly name="dimensions[${j}][volumetric_weight_box]" class="volumetric_weight_box calculate_crf_weight form-control form-control-sm" placeholder="Vol Weight/Box">
            //     </div>
            //     <div class="form-group col-md-2">
            //         <input type="number" readonly name="dimensions[${j}][volumetric_weight]" class="volumetric_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Vol Weight">
            //     </div>

            j++;
            $('#qtyDiv').append(html);
        });

        $(document).on('click', '.remove', function() {
            //alert('test2');
            $(this).closest('.remove-ele').remove();
            // let sel = $(this).parent().parent();
            // sel.fadeOut('slow');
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
                        $(`#${index}_msg`).html(`${msg}`);
                        $(`#${index}_msg`).addClass('text-danger')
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