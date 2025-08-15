<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Label</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous"> -->
    <script src="//code.jquery.com/jquery-latest.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.8.0/dist/JsBarcode.all.min.js"></script>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous"> -->
    <style>
        @media print {
            .container {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }

        .container {
            display: flex;
        }

        .mainbox {
            flex: 1;
            padding: 6px;
            border: 1px solid black;
            box-sizing: border-box;
        }

        .extra-padding {
            padding: 20px;
        }

        .text-center {
            text-align: center;
        }

        .wid-set-60-per {
            width: 80%;
        }

        .img-set-width-heght {
            width: 100%;
            height: 200px;
        }

        table {
            font-family: Arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid black;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: white;
        }

        th {
            background-color: white;
            color: white;
        }

        .line-height-set {
            line-height: 6px;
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



        .row {
            display: flex;
            flex-wrap: wrap;
        }

        /* Column styling */
        .col {
            padding-left: 15px;
            padding-right: 15px;
            flex: 1;
            min-width: 0;
            padding: 10px;
        }

        /* Default column widths */
        .col-12 {
            flex: 0 0 100%;
            max-width: 100%;
            padding: 10px;
        }

        /* Responsive column widths */
        @media (min-width: 576px) {

            /* sm */
            .col-sm-6 {
                flex: 0 0 50%;
                max-width: 50%;
                padding: 10px;
            }
        }

        @media (min-width: 768px) {

            /* md */
            .col-md-6 {
                flex: 0 0 50%;
                max-width: 50%;
                padding: 10px;
            }

            .col-md-4 {
                flex: 0 0 33.3333%;
                max-width: 33.3333%;
                padding: 10px;
            }
        }

        @media (min-width: 992px) {

            /* lg */
            .col-lg-4 {
                flex: 0 0 33.3333%;
                max-width: 33.3333%;
                padding: 10px;
            }

            .col-lg-6 {
                flex: 0 0 50%;
                max-width: 50%;
                padding: 10px;
            }
        }




        .order-invoice-container {
            max-width: 874px;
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
            /* display: grid; */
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

            .print {
                margin-top: 10px;
            }
        }
    </style>
</head>

<body>


    @foreach($shipments as $order)
    <?php
    $dimensions_count = 0;
    if (count($order->dimensions)) {
        foreach ($order->dimensions as $dimension) {
            $dimensions_count = $dimensions_count + $dimension['box'];
        }
    }
    $total_dimensions = ($dimensions_count != 0) ? $dimensions_count : 1;
    ?>

    <div class="container" style="margin:auto">
        <div class="row">
            @php
            $j = 1;
            @endphp
            @for ($i = 0; $i <= $total_dimensions; $i++) @php
                $break_class=$i % 2 !=0 ? 'break-class' : '' ;
                $j=$j==4 ? 1 : $j;
                $j++;
                @endphp
                <div
                class="col-6 col-md-6 print {{ $break_class }}">
                <div class="mainbox extra-padding">
                    <div class="container">
                        <div class="mainbox">
                            <h2 class="text-center">Startup Business Solutions Pvt. Ltd.</h2>
                        </div>
                        <div class="mainbox">
                            <p><b>Date :</b> {{ date('d-m-Y') }}</p>
                            <p><b>ORDER NO :</b> {{ $order->ref_no }}</p>
                            <p><b>GST NO:</b> 07AAVCS7706F1ZW</p>
                            <!-- <p style="float:right;"><span>
                                    @if ($i < $total_dimensions)
                                    {{ strtoupper($order->cod) }}({{ $i + 1 }}/{{ $total_dimensions }})
                                    @else
                                    {{ strtoupper($order->cod) }}({{ $total_dimensions }}/DOC)
                                    @endif </span>
                            </p> -->
                        </div>
                    </div>
                    <h3 class="text-center"><strong>DELIVER TO</strong></h3>
                    <div class="mainbox">
                        <p class="wid-set-60-per" style="margin-bottom: 5px; width:100%!important;">
                            <strong>{{ $order->delivery['name'] ?? '' }}</strong> <strong
                                style="float:right"><span>{{ $order->response['GenerateWayBillResult']['DestinationArea'] ?? '' }}/{{ $order->response['GenerateWayBillResult']['DestinationLocation'] ?? '' }}</span></strong><br>
                            {{ $order->delivery['address'] ?? '' }}, <br>
                            {{ $order->delivery['city'] ?? '' }} <b
                                style="float:right">{{ strtoupper($order->sub_courier ?? '') }}</b><br>,
                            {{ $order->delivery['state'] ?? '' }},
                            {{ $order->delivery['pincode'] ?? '' }}
                        </p>
                        <p class="" style="margin-top: 5px;"><span><b>Mobile:</b>
                                {{ $order->delivery['phone'] ?? '' }}
                                {{ !empty($order->delivery['alternate_phone']) ? ', ' . $order->delivery['alternate_phone'] : '' }}</span>
                        </p>
                    </div>
                    <!-- <h3 class="text-center"><strong>{{ strtoupper(str_replace('_', ' ', $order->courier ?? '')) }}</strong></h3> -->
                    <h3 class="text-center"><strong>BLUEDART</strong></h3>
                    <div class="two-part border-top mainbox">

                        <!-- <div class="left-part">
                                <span class="order-invoice-no" style="padding-left: 10px">
                                    <strong>ORDER #: {{ $order->ref_no }}</strong></span>
                                <div class="bar-code2" order-no="{{ $order->ref_no }}"
                                    barcode2-id="barcode2-{{ $i }}">
                                    <img id="barcode2-{{ $i }}" alt="" />
                                </div>
                            </div> -->
                        <div class="right-part">
                            <div class="order-barcode">
                                <span class="order-invoice-no" style="padding-left: 10px"><strong>AWB#:
                                        {{ $order->awb ?? '' }}
                                    </strong></span>
                                <div class="bar-code" awb="{{ $order->awb ?? '' }}"
                                    barcode-id="barcode-{{ $i }}">
                                    <img id="barcode-{{ $i }}" alt="" />
                                </div>

                            </div>
                            <small>Ref No:- {{ $order->ref_no??'' }}</small>
                        </div>
                    </div>
                    <!-- <h3 class="text-center"><strong>CASH ON DELIVERY AMOUNT TO BE COLLECTED : {!! mSign($order->total_charges ?? 0) !!}</strong></h3> -->
                    <table>
                        <tr>
                            <td><b>SN.<b></td>
                            <td><b>Product Description</b></td>
                            <td><b>Dimension(cm)(L*B*H)<b></td>
                            <td><b>Wt.(Kg)</b></td>
                            <td><b>Boxes.</b></td>
                            <td><b>Amount (Rs.)</b></td>
                        </tr>
                        <?php
                        $amount = 0;
                        foreach ($order->invoices as $invoice) {
                            $amount += $invoice['invoice_amount'] ?? 0;
                        }
                        if (in_array(strtolower($order->product_description), ['documents', 'passport'])) {
                            $amount = 0;
                        }
                        ?>
                        @foreach ($order->dimensions as $key => $dim)
                        <tr>
                            <td>{{ ++$key }}</td>
                            <td>{{ $order->product_description ?? '' }}</td>
                            <td>{{ $dim['length'] ?? '' }} X {{ $dim['height'] ?? '' }} X
                                {{ $dim['width'] ?? '' }}
                            </td>
                            <td><b>{{ $order->final_weight ?? 0 }}</b></td>
                            <td>{{ $dim['box'] ?? 1 }}</td>
                            <td><b>{{ $amount ?? 0 }}</b></td>
                        </tr>
                        @endforeach
                    </table>
                    <div class=" ">
                        <!-- <p class="text-center"><Strong>If undelivered please RTO to the below address:</Strong></p> -->
                        <!-- <p class="text-center">MYOHO PURE BY PRIYANKA,</p> -->
                        <!-- <p class="text-center">B-71, 1ST FLOOR, ANAND VIHAR</p> -->

                        <!-- <p class="text-center mt-2" style="margin-top: 10px !important;"><b>RTO Address: </b>{{ $order->Pickup->address_1 ?? '' }}, {{ $order->Pickup->city ?? '' }}, {{ $order->Pickup->state ?? '' }}, {{ $order->Pickup->pincode ?? '' }}</p> -->

                        <p class="" style="margin-top: 15px !important; width:100%;"><b>RTO Address:
                            </b>{{ !empty($order->Rto->address_1) ? $order->Rto->address_1 : $order->Pickup->address_1 ?? '' }},
                        <p class="text mt-2" style="margin-top:2px !important;">
                            {{ !empty($order->Rto->city) ? $order->Rto->city : $order->Pickup->city ?? '' }},
                            {{ !empty($order->Rto->state) ? $order->Rto->state : $order->Pickup->state ?? '' }} -
                            {{ !empty($order->Rto->pincode) ? $order->Rto->pincode : $order->Pickup->pincode ?? '' }},
                            INDIA.
                        </p>
                        </p>
                        <p class="" style="margin-top: 2px !important;"><b>Phone No:
                            </b>{{ !empty($order->Rto->phone) ? $order->Rto->phone : $order->Pickup->phone ?? '' }}
                        </p>

                        @if (!empty($order->rto_address_id) && $order->pickup_address_id != $order->rto_address_id)
                        <p class="" style="margin-top: 15px !important; width:100%;">
                            <b>Pickup Address: </b> {{ $order->Pickup->address_1 ?? '' }},
                        <p class="text mt-2" style="margin-top:2px !important;">
                            {{ $order->Pickup->city ?? '' }},
                            {{ $order->Pickup->state ?? '' }} - {{ $order->Pickup->pincode ?? '' }}, INDIA.
                        </p>
                        </p>
                        <p class="" style="margin-top: 2px !important;"><b>Phone No:
                            </b>{{ $order->Pickup->phone ?? '' }}</p>
                        @endif
                    </div>
                </div>
        </div>
        @endfor
    </div>
    </div>

    @endforeach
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
        });
    </script>
</body>

</html>