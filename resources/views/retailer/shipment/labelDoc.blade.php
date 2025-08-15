<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Invoice</title>

    <script src="//code.jquery.com/jquery-latest.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.8.0/dist/JsBarcode.all.min.js"></script>

    <style>

        @media print {

            .container {

                page-break-inside: avoid;

                break-inside: avoid;

            }

        }



        *,

        ::after,

        ::before {

            box-sizing: border-box;

            margin: 0;

            padding: 0;

        }



        body {

            font-size: 10px;

            font-family: Verdana, Geneva, Tahoma, sans-serif;

            color: #222;

        }



        .order-invoice-container {

            max-width: 100%;

            width: 100%;

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            border: 1px solid lightgray;

            margin: 0 auto;

            padding: 10px;

        }



        .two-part {

            width: 100%;

            display: grid;

            grid-template-columns: repeat(2, 1fr);

        }



        .order-invoice {

            border: 1px solid #985d5d;

            margin: 10px;

        }



        .invoice-table {

            width: 100%;

        }



        .invoice-table tr td {

            /* width: 50%;*/

            display: inline-block;

        }



        .pl-10 {

            padding-left: 10px;

        }



        .border-top {

            border-top: 1px solid #222;

        }



        .border-bottom {

            border-bottom: 1px solid #222;

        }



        .order-barcode {

            padding: 5px;

            padding-left: 20px;

            margin-top: 3px;

        }



        .left-part {

            display: grid;

            align-content: center;

            padding-left: 10px;

        }



        .left-part p {

            font-size: 12px;

            font-weight: bold;

        }



        .right-part .order-barcode {

            padding-left: 10px;

        }



        .order-info-table {

            width: 100%;

            border-collapse: collapse;

            border-left: 0;

            border-right: 0;

        }



        .order-info-table th {

            background-color: #e6cfd0;

            padding: 3px;

            border: 1px solid #985d5d;

        }



        .order-info-table th:nth-child(2) {

            width: 70%;

        }



        .order-info-table th:nth-child(4) {

            width: 100px;

        }



        .order-info-table td {

            border: 1px solid #985d5d;

            padding: 2px;

        }



        .empty {

            height: 150px;

        }



        .note-section {

            text-align: left;

        }



        @media print {

            .break-class {

                clear: both;

                page-break-after: always;

            }

        }

    </style>

</head>



<body>



    <div class="order-invoice-container">

        @php

        $j = 1;

        @endphp

        @for ($i = 0; $i <= $total_dimensions; $i++) @php

            $break_class=$j==8 ? 'break-class' : '' ;

            $j=$j==8 ? 1 : $j;

            $j++;

            @endphp <div

            class="order-invoice {{ $break_class }}">

            <table class="invoice-table">



                <tr>

                    <td><img src="{{ asset('delhiveryLogo.png') }}" style="width: 140px; margin-bottom:-20px"></td>

                    <td style="float:right;"><span>

                            @if ($i < $total_dimensions)

                                {{ strtoupper($order->cod) }}({{ $i + 1 }}/{{ $total_dimensions }})

                                </span>

                    </td>

                    @else

                    {{ strtoupper($order->cod) }}({{ $total_dimensions }}/DOC)</span></td>

                    @endif

                </tr>



                <tr>

                    <td><span>Deliver To</span> </td>

                </tr>

                <tr>

                    <td class="pl-10" colspan="2">

                        <span><strong>{{ $order->delivery['name'] }}</strong></span><br><br>

                        <span>

                            <strong>{{ $order->delivery['address'] ?? '' }},

                                {{ $order->delivery['city'] ?? '' }},

                                {{ $order->delivery['state'] ?? '' }},

                                {{ $order->delivery['pincode'] ?? '' }}

                            </strong>

                        </span><br>

                        <span>

                            <strong>Mobile : {{ $order->delivery['phone'] ?? '' }}</strong>

                        </span><br>

                    </td>



                </tr>



            </table>



            <table class="invoice-table">



            </table>



            <div class="two-part border-top">

                <!-- <div class="left-part">

                <span class="order-invoice-no" style="padding-left: 10px">

                    @if (isset($order->lrn))

                        <strong>LRN #: {{ $order->lrn }}</strong>

                </span>

                @else

                <strong>{{ $order->ref_no }}</strong></span>

                @endif

                <div class="bar-code2" order-no="{{ $order->ref_no }}" barcode2-id="barcode2-{{ $i }}">

                    <img id="barcode2-{{ $i }}" alt="" />



                </div>

            </div> -->

                <div class="right-part">

                    <div class="order-barcode">

                        @if (isset($order->awbm[$i]['ident']))

                        <span class="order-invoice-no" style="padding-left: 10px"><strong>AWB#:

                                {{ $order->awbm[$i]['ident'] }}</strong></span>

                        <div class="bar-code" awb="{{ $order->awbm[$i]['ident'] }}"

                            barcode-id="barcode-{{ $i }}">

                            <img id="barcode-{{ $i }}" alt="" />

                        </div>

                        @else

                        <span class="order-invoice-no" style="padding-left: 10px"><strong>AWB#: @if ($order->courier == 'bluedart')

                                {{ $order->awb }}

                                @else

                                {{ $order->awb }}

                                @endif

                            </strong></span>

                        <div class="bar-code" <?php if ($order->courier == 'bluedart') { ?> awb="{{ $order->awb }}" <?php } else { ?>

                            awb="{{ $order->awb }}" <?php } ?> barcode-id="barcode-{{ $i }}">

                            <img id="barcode-{{ $i }}" alt="" />

                        </div>

                        @endif

                        <small>Ref No:-{{ $order->ref_no }}</small>

                    </div>

                </div>

                @if(!empty($order->lrn))
                <div class="right-part">
                      <div class="order-barcode">
                    <span class="order-invoice-no" style="padding-left: 10px"><strong>LRN NO#: {{$order->lrn}}</strong></span>
                    </div>
                </div>
                @endif

            </div>



            <table class="order-info-table border-top border-bottom">

                <thead>

                    <tr>

                        <!-- <td><b>SN.<b></td> -->

                        <td style="text-align: center"><b>Product Description</b></td>

                        <!-- <td style="text-align: center"><b>Wt.(Kg)</b></td> -->

                        <td style="text-align: center"><b>Boxes</b></td>

                    </tr>

                </thead>

                <tbody>



                    <tr>

                        <td style="text-align: center">{{ $order->box_remarks ?? $order->product_description }}</td>

                        <!-- <td style="text-align: center">{{ $order->final_weight ?? 0 }}</td> -->

                        <td style="text-align: center">

                            <?php $box = 0; ?>

                            @foreach ($order->dimensions as $key => $dim)

                            <?php $box += $dim['box'] ?? 0; ?>

                            @endforeach

                            {{ $box ?? 0 }}

                        </td>

                    </tr>



                    <!-- <tr>

                        <td colspan="5"></td>

                        <td>TOTAL</td>

                        <td>{{ $order->parcel_value }}</td>

                        <td>{{ $order->total_charges }}</td>

                    </tr>

                    <tr>

                        <td colspan="7" class="empty"></td>

                    </tr> -->

                </tbody>

                <tfoot>

                    <tr>

                        <td colspan="7">

                            <div class="note-section">

                                <p>Shipped By (If undelivered, return to)</p>



                                <b>RTO Address</b><br>

                                <span>

                                    {{ !empty($order->Rto->name) ? $order->Rto->name : $pickup_address->name ?? '' }}

                                </span><br>



                                <span>

                                    {{ !empty($order->Rto->warehouse_location) ? $order->Rto->warehouse_location : $pickup_address->warehouse_location ?? '' }},

                                    {{ !empty($order->Rto->address_1) ? $order->Rto->address_1 : $pickup_address->address_1 ?? '' }},

                                    {{ !empty($order->Rto->address_2) ? $order->Rto->address_2 : $pickup_address->address_2 ?? '' }},

                                    {{ !empty($order->Rto->state) ? $order->Rto->state : $pickup_address->state ?? '' }},

                                    {{ !empty($order->Rto->city) ? $order->Rto->city : $pickup_address->city ?? '' }},

                                    {{ !empty($order->Rto->pincode) ? $order->Rto->pincode : $pickup_address->pincode ?? '' }}

                                </span><br>



                                @if (!empty($order->rto_address_id) && $order->pickup_address_id != $order->rto_address_id)

                                <b>Pickup Address</b><br>

                                <span>

                                    {{ $order->pickup->name ?? '' }}

                                </span><br>

                                <span>

                                    {{ $order->pickup->warehouse_location ?? '' }},

                                    {{ $order->pickup->address_1 ?? '' }},

                                    {{ $order->pickup->address_2 ?? '' }},

                                    {{ $order->pickup->state ?? '' }},

                                    {{ $order->pickup->city ?? '' }},

                                    {{ $order->pickup->pincode ?? '' }}

                                </span><br>

                                @endif



                            </div>

                        </td>

                    </tr>

                    <!--  <tr>

                        <td colspan="7">

                            <p>

                                <strong>Lorem ipsum dolor, sit amet ipisicing elit. Assumenda,

                                    atque?</strong>

                            </p>

                        </td>

                    </tr> -->

                    <!-- <tr>

                        <td colspan="7">

                            <p>

                                Lorem ipsum dolor, sit amet consectetur adipisicing elit.

                                Assumenda, atque?

                            </p>

                        </td>

                    </tr> -->

                </tfoot>

            </table>

    </div>



    @endfor



    </div>

    <script type="text/javascript">

        $(function() {

            //"#03aa96"

            $(".bar-code").each(function() {

                //console.log(awb);

                var awb = $(this).attr('awb');

                console.log('awb ', awb);



                var barcode_id = $(this).attr('barcode-id');

                if (awb != '') {

                    JsBarcode(`#${barcode_id}`, `${awb}`, {

                        lineColor: "#000",

                        width: 2.5,

                        height: 40,

                        displayValue: false

                    });

                }



            });



            $(".bar-code2").each(function() {

                //console.log(awb);

                var order_no = $(this).attr('order-no');

                //console.log('awb ',awb);



                var barcode2_id = $(this).attr('barcode2-id');

                if (order_no != '') {

                    JsBarcode(`#${barcode2_id}`, `${order_no}`, {

                        lineColor: "#000",

                        width: 1.2,

                        height: 40,

                        displayValue: false

                    });

                }



            });

            //console.log('okkkkkkkkkkk');



        });

    </script>

</body>



</html>