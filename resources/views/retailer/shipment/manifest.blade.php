<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Delhivery Manifast</title>

    <style>
        .page-break {
            page-break-after: always;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            /* padding: 30px; */
            border: 1px solid #eee;
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); */
            font-size: 16px;
            line-height: 24px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }

        .invoice-box table tr td:nth-child(2) {
            text-align: left;
        }

        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.top table td.title {
            font-size: 45px;
            line-height: 45px;
            color: #333;
        }

        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }

        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }

        .invoice-box table tr.item.last td {
            border-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }

        @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td {
                width: 100%;
                display: block;
                text-align: center;
            }

            .invoice-box table tr.information table td {
                width: 100%;
                display: block;
                text-align: center;
            }
        }

        /** RTL **/
        .invoice-box.rtl {
            direction: rtl;
            font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        }

        .invoice-box.rtl table {
            text-align: right;
        }

        .invoice-box.rtl table tr td:nth-child(2) {
            text-align: left;
        }

        .main_div {
            justify-content: space-between;
            display: flex;
        }

        .div_set_para {
            line-height: .1rem;
        }

        .secons_section {
            justify-content: space-between;
            display: flex;
        }

        .first_box {
            line-height: .1rem;
        }

        /* p {
            margin-bottom: 2px;
        } */
        .divider {
            width: 100%;
            background-color: #eee;
            height: .08px;
        }

        .divider1 {
            border-top: 3px dotted black;
            border-bottom: 3px dotted black;
            margin-top: 1rem;
            margin-bottom: 1rem;
            line-height: 0rem;
        }

        .last_content {
            display: flex;
            justify-content: space-around;
        }

        .bottom_divider {
            width: 100%;
            border-bottom: 1px solid black;
            height: 10%;
        }

        .main_last_section {
            line-height: 0px;
        }

        .last_div_section {
            line-height: 6px;
            text-align: center;
            margin-top: -1rem;
        }

        .border_div {
            padding: 1rem;
            border: 3px solid #eee;
        }

        .bottom_dividerwww {
            width: 19%;
            border-bottom: 1px solid white;
        }

        .last_section_main {
            display: flex;
            justify-content: space-around;
        }

        .box1 {
            height: 200px;
            width: 100%;
            margin: 5px;
        }
    </style>
    <script src="//code.jquery.com/jquery-latest.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.8.0/dist/JsBarcode.all.min.js"></script>
</head>

<body>
    <div class="invoice-box">
        <div class="border_div">
            <div class="main_div" style="text-align: center;">
                <h3></h3>
                <div class="div_set_para">
                    <h3>ShipSubsolution</h3>
                    <small>Generated on {{date('M d,Y H:i:A')}}</small>
                </div>
                <p class="text-white">.</p>
            </div>

            <?php $couriers = []; ?>
            @foreach($shipments as $ship)
            <?php $couriers[] = strtoupper(str_replace('_', ' ', $ship->courier)); ?>
            @endforeach
            <?php $courier = array_unique($couriers); ?>
            <div class="secons_section">
                <div class="first_box">
                    <p><b>Seller:</b> {{$shipments[0]->Pickup->name??''}}</p>
                    <p><b>Courier:</b> {{implode(',',$courier)}}</p>
                </div>
                <div class="first_box">
                    <!-- <div class="first_box"> -->
                    <b>Manifast Id #: {{rand('11111111','99999999')}}</b>
                    <p>Total Shipment to Dispatch: {{count($shipments)}}</p>
                    <!-- </div> -->
                </div>
            </div>
            <div class="divider"></div>
            <table style="width: 100%; text-align:center;">

                <tr class="item">
                    <td width="5%"><b>S.No.</b></td>
                    <td width="20%"><b>Order No</b></td>
                    <td width="20%"><b>Awb No</b></td>
                    <td width="20%"><b>Weight</b></td>
                    <td width="20%"><b>Boxes</b></td>
                    <td width="35%"><b>Contents</b></td>
                    <td width="20%"><b>Barcode</b></td>
                </tr>
                @foreach($shipments as $key=>$ship)
                <tr class="item">
                    <td width="5%">{{++$key}}</td>
                    <td width="20%">{{$ship->ref_no??''}}</td>
                    <td width="20%">{{$ship->awb??''}}</td>
                    <td width="20%">{{$ship->final_weight??0}}</td>
                    <td>
                        <?php $box = 0; ?>
                        @foreach($ship->dimensions as $dim)
                        <?php $box += $dim['box'] ?? 0; ?>
                        @endforeach
                        {{$box}}
                    </td>
                    <td width="35%">{{$ship->product_description??''}}</td>
                    <td width="20%">
                        <div class="bar-code" awb="{{$ship->awb}}" barcode-id="barcode-{{$key}}">
                            <img id="barcode-{{$key}}" alt="" />
                        </div>
                    </td>
                </tr>
                @endforeach
            </table>
            <div class="divider1">
                <p style="text-align: center;">
                    To Be Filled By Logistic Excutive
                </p>
            </div>

            <div class="last_section_main">
                <div class="box1">
                    <p><b>Pickup Time:</b></p>
                    <p><b>FE Name:</b></p>
                    <p><b>FE Signature:</b></p>
                    <p><b>FE Phone:</b></p>
                </div>
                <div class="box1">
                    <div class="bottom_divider">
                        <p> </p>
                    </div>
                    <div class="bottom_divider">
                        <p> </p>
                    </div>
                    <div class="bottom_divider">
                        <p> </p>
                    </div>
                    <div class="bottom_divider">
                        <p> </p>
                    </div>
                </div>
                <div class="spacer" style="width: 30%;">
                </div>
                <div class="box1">
                    <p><b>Total item picked: </b></p>
                    <p><b>Seller Name:</b></p>
                    <p><b>Seller Signature:</b></p>
                </div>
                <div class="box1">
                    <div class="bottom_divider">
                        <p></p>
                    </div>
                    <div class="bottom_divider">
                        <p>{{$shipments[0]->Pickup->name??''}}</p>
                    </div>
                    <div class="bottom_divider">
                        <p></p>
                    </div>
                </div>
            </div>

            <div class="last_div_section">
                <p>{{$shipments[0]->Pickup->city??''}},{{$shipments[0]->Pickup->state??''}} {{$shipments[0]->Pickup->pincode??''}}</p>
                <p>{{$shipments[0]->Pickup->address_1??''}}</p>
                <p>Contact: {{$shipments[0]->Pickup->phone??''}}</p>

                <p style="margin-top:2px;"><small>This is a system generated document</small></p>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {
            //"#03aa96"
            $(".bar-code").each(function() {
                //console.log(awb);
                var awb = $(this).attr('awb');
                var barcode_id = $(this).attr('barcode-id');
                console.log('barcode', barcode_id);
                console.log('awb', awb);
                if (awb != '') {
                    JsBarcode(`#${barcode_id}`, `${awb}`, {
                        lineColor: "#000",
                        width: 1.5,
                        height: 40,
                        displayValue: false
                    });
                }

            });

        });
    </script>
</body>

</html>