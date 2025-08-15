<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$outlet->outlet_name ??''}} Certificate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <style>
        *,
        ::after,
        ::before {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Playfair Display", serif;
            font-size: 16px;
            font-weight: 400;
            color: #000;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 1.5% 3%;
            border: 1px solid lightgray;
        }

        p {
            font-size: 16px;
            font-family: "Roboto", sans-serif;
            margin-bottom: 5px;
            text-align: justify;
        }

        .invoice-header {
            border-bottom: 1px dashed #333;
            margin-bottom: 20px;
        }

        .invoice-header .main-heading {
            margin-bottom: 10px;
            font-size: 25px;
            text-align: center;
            font-weight: 600;
        }

        .invoice-header p.address {
            text-align: center;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .invoice-header p.cin-no {
            text-align: right;
            font-weight: 500;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .invoice-date p {
            text-align: right;
            font-size: 15px;
            color: rgb(71, 71, 71);
        }

        .invoice-company-info {
            margin-left: 50px;
            margin-bottom: 20px;
        }

        .invoice-des p {
            text-indent: 50px;
            font-family: "Roboto", sans-serif;
            text-align: justify;
            line-height: 20px;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .invoice-table table {
            margin: 20px 0;
        }

        .invoice-table table,
        .invoice-table table tr,
        .invoice-table table td,
        .invoice-table table th {
            border: 1px solid #222;
            font-family: "Roboto", sans-serif;
            border-collapse: collapse;
            padding: 5px;
        }

        .invoice-table thead {
            background-color: #ffc000;
        }

        .invoice-table thead td {
            text-align: center;
            font-size: 15px;
        }

        .invoice-table thead td:nth-child(1),
        .invoice-table thead td:nth-child(2) {
            font-size: 16px;
            font-weight: 500;
        }

        .invoice-table td:nth-child(3),
        .invoice-table td:nth-child(4),
        .invoice-table td:nth-child(5),
        .invoice-table td:nth-child(6) {
            text-align: center;
        }

        .inv-table tr td:first-child {
            background-color: #ffff00;
            font-weight: 500;
            text-align: center;
        }
       
        .invoice-pointer ol {
            margin: 20px 0;
            margin-left: 40px;
        }

        .invoice-pointer ol li {
            margin-bottom: 5px;
            font-family: "Roboto", sans-serif;

        }

        .signatory-section {
            margin-top: 80px;
        }

        .signatory-section {
            display: flex;
            justify-content: space-between;
        }

        /* .custom-table-css{
            width: 100%;
            border: 1px solid black;
        } */
        .width-set-table {
            /* border: 1px solid black; */
            width: 95%;
            text-align: center;
        }

        .color-trans {
            background-color: white;
        }
    </style>

</head>

<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <h1 class="main-heading">START UP BUSINESS SOLUTIONS PRIVATE LIMITED</h1>
            <p class="address">301, Bhogal Complex, Shakarpur, Near Nirman Vihar Metro, Delhi 110092</p>
            <p class="cin-no">CIN: U74140DL2015PTC279937</p>
        </div>

        <div class="invoice-content">
            <div class="invoice-date">
                <p>{{date('d-m-Y')}}</p>
            </div>
            <p>To,</p>
            <div class="invoice-company-info">
                <p>{{$outlet->retailer_name}}</p>
                <p><strong>{{$outlet->outlet_name ?? ''}}</strong></p>
                <p>{{$outlet->outlet_address}}</p>
                <!-- <p>Rajouri Garden Delhi 110027</p> -->
            </div>
            <div class="invoice-des">
                <p>This pertains to our meeting and discussion. Please find our rates for air and surface
                    transportation based on the matrices provided below. These rates are aligned with the insights
                    gained
                    from our interaction and our comprehensive understanding of your project scope. We are delighted to
                    present you with a value proposition in the form of a proposal/quote.</p>
            </div>
            <p>PAN India –Surface Rates: -</p>
            <div class="invoice-table inv-table">
                @foreach($records as $key=>$record)
                <div>
                    <h2>{{ucwords($key)??''}}</h2>
                </div>
                <table style="width:100%; text-align:center;">
                    <thead>
                        <tr>
                            <th colspan="{{count(array_unique($toZones[$key])??array())+1}}" style="text-align:center;">
                                <b>Weight Charges</b>
                            </th>
                        </tr>
                    </thead>
                    <?php 
                    $toZonesVal = [];
                    if(!empty($toZones[$key])){rsort($toZones[$key]);
                    $toZonesVal = array_unique($toZones[$key]);
                    }?>
                    @foreach($record as $fromZone=>$charge)

                    @if($loop->first)
                    <thead>
                        <tr>
                            <td></td>
                            @foreach($toZonesVal as $toZone)
                            <td>{{$toZone}}</td>
                            @endforeach
                        </tr>
                    </thead>
                    @endif
                    <tbody>
                        <tr>
                            <td>{{$fromZone??''}}</td>
                            @foreach($toZonesVal as $toZone)
                            <td><small>{{$charge[$toZone]??''}}</small></td>
                            @endforeach
                        </tr>
                    </tbody>
                    @endforeach
                </table>

                <!-- for agreement charges -->
                @if(!empty($agreement[$key]))
                <table style="width:100%; text-align:center;">
                    <thead>
                        <tr>
                            <th colspan="3" style="text-align:center;">
                                <b>Agreement Charges</b>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>DOCKET</td>
                            <td colspan="2"><small>{{$agreement[$key]['docket']??0}}</small></td>
                        </tr>
                        <tr>
                            <td>FSC</td>
                            <td colspan="2"><small>{{$agreement[$key]['fsc']??0}}</small></td>
                        </tr>
                        <tr>
                            <td>COD</td>
                            <td><small>MIN COD: {{$agreement[$key]['cod']['min_cod_charge']??0}}</small></td>
                            <td><small>COD %: {{$agreement[$key]['cod']['min_cod_per']??0}}</small></td>
                        </tr>
                    </tbody>
                </table>
                @endif
                @endforeach
            </div>

            @if(!empty($insurance))
            <div class="my-2 invoice-table">
                <table class="width-set-table" style="text-align:center; width:100%;">
                    <thead>
                        <tr>
                            <th colspan="4">Insurance Charges</th>
                        </tr>
                    </thead>
                    <thead>
                        <tr>
                            <td>Type</td>
                            <td>From Amount</td>
                            <td>To Amount</td>
                            <td>Charges</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($insurance as $ins)
                        @php
                        $inc_type = (int)$ins->inc_type == 1 ? 'Owner Risk' : 'Carrier Risk';
                        @endphp
                        <tr>
                            <td><small>{{$inc_type}}</small></td>
                            <td><small>{{$ins->from_amount??0}}</small></td>
                            <td><small>{{$ins->to_amount??0}}</small></td>
                            <td><small>{{$ins->charge}} ({{$ins->charge_type=='flat'?'Flat':"%"}})</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif


            @if(!empty($otherCharges))
            <div class="my-2 invoice-table">
                <table class="width-set-table" style="text-align:center; width:100%;">
                    <thead>
                        <tr>
                            <th colspan="4">Other Charges</th>
                        </tr>
                    </thead>
                    <thead>
                        <tr>
                            <td>Type</td>
                            <td>Min KG</td>
                            <td>Max KG</td>
                            <td>Charges</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($otherCharges as $charge)
                        @php
                        $inc_type = (int)$ins->inc_type == 1 ? 'Owner Risk' : 'Carrier Risk';
                        @endphp
                        <tr>
                            <td><small>{{ucwords($charge->other_type)}}</small></td>
                            <td><small>{{$charge->min_kg??0}}</small></td>
                            <td><small>{{$charge->max_kg??0}}</small></td>
                            <td><small>{{$charge->charge}} ({{$charge->charge_type=='flat'?'Flat':"%"}})</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <p><strong>Other Charges Applicable with Terms and Conditions:</strong></p>

            <div class="invoice-pointer">
                <ol>
                    <li>This rate applicable minimum weight 20kg.</li>
                    <li>Nill charged G.R and Toll tax charges per consignments.
                    </li>
                    <li>FOV 0.2% or Minimum Rs.50 which is higher. (Maximum Liability Rs.5000)</li>
                    <li>Volumetric weight will be charged with a CFT of 8 (width * hight * length in inches divide by
                        1728 and multiply by 8)</li>
                    <li>GST charges: Applicable as per the central/state law.</li>
                    <li>Out of Delivery Area (ODA) minimum delivery charges: Rs. 170/- per docket.</li>
                </ol>

            </div>
            <p>The terms and conditions printed on overleaf on the GCN note / AWB Bite are also binding on the
                customer.</p>
            <p>This Agreement will continue till it terminated by either parties by giving notice to the other (Notice
                period of 20 days)</p>
            <p>During the contract period, the rates are subject to revision with the manual consensus of both perties.
            </p>

            <div class="signatory-section">
                <div class="left-signatory">
                    <p>For Start Up Business Solutions Private Limited</p>
                    <p>Authorized Signatory</p>
                    <p>Avinish Kumar</p>
                </div>
                <div class="left-signatory">
                    <p>For Unimarck Healthcare Ltd.</p>
                    <p>Authorized Signatory</p>
                </div>
            </div>
        </div>

    </div>

</body>


</html>