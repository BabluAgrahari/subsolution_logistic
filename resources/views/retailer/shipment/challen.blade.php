<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>{{$shipment->outlet->outlet_name??''}} '_'{{$shipment->invoices[0]['invoice_no']??''}}</title>

    <style>
        .page-break {
            page-break-after: always;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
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
            text-align: right;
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
    </style>
</head>

<body>
    <?php //echo "<pre>"; print_r($shipment);die;
    ?>
    @if(!empty($shipment->invoices))
    @foreach($shipment->invoices as $key=>$invoice)
    <?php $invoice = (object)$invoice; ?>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th colspan="2" style="text-align: center;">
                    <h2>Delivery Challan</h2>
                </th>
            </tr>
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                <!-- <img src="https://sparksuite.github.io/simple-html-invoice-template/images/logo.png" style="width: 100%; max-width: 300px" /> -->
                            </td>

                            <td>
                                #:{{$invoice->invoice_no??''}}<br />
                                Created: {{$shipment->dFormat(strtotime($invoice->invoice_date))}}<br />
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <b>Ship From</b><br />
                                {{$shipment->Pickup->name??''}}<br />
                                {{$shipment->Pickup->email??''}}<br />
                                {{$shipment->Pickup->city??''}}, {{$shipment->Pickup->state??''}}, {{$shipment->Pickup->pincode??''}}<br />
                                {{$shipment->Pickup->address_1??''}}
                                @if(!empty($shipment->shipment->gst_no))<br>GST: {{$shipment->shipment->gst_no??''}}@endif
                            </td>

                            <td>
                                <b>Ship To</b><br />
                                {{$shipment->delivery['name']??''}}<br />
                                {{$shipment->delivery['phone']??''}}<br />
                                {{$shipment->delivery['city']??''}}, {{$shipment->delivery['state']??''}}, {{$shipment->delivery['pincode']??''}}<br>
                                {{$shipment->delivery['address']??''}}
                                @if(!empty($invoice->gst_no))<br>GST: {{$invoice->gst_no??''}}@endif
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="item">
                <td>Item Name</td>
                <td>{{!empty($shipment->box_remarks)?$shipment->box_remarks:$shipment->product_description}}</td>
            </tr>

            <?php $dimCount = 0; ?>
            @if(!empty($shipment->dimensions))
            @foreach($shipment->dimensions as $dim)
            <?php $dimCount += $dim['box'] ?? 0; ?>
            @endforeach
            @endif
            <tr class="item">
                <td>Item Qty</td>
                <td>{{$dimCount??''}}</td>
            </tr>

            <tr class="item">
                <th>Total Amount - </th>

                <th>Rs.{!!number_format($invoice->invoice_amount,2)!!}</th>
            </tr>

            <!-- <tr class="item last">
                <td>Domain name (1 year)</td>

                <td>$10.00</td>
            </tr>

            <tr class="total">
                <td></td>
                <td>Total: $385.00</td>
            </tr> -->
        </table>
    </div>
    @if(!empty($shipment->invoices[$key+1]))
    <div class="page-break"></div>
    @endif
    @endforeach
    @endif
</body>

</html>