<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Delivery Challan</title>
    <style>
        @page {
            size: A4;
            margin: 20mm 15mm 20mm 15mm;
        }

        @media print {
            body {
                margin: 0;
                background: none;
                -webkit-print-color-adjust: exact;
            }

            .challan-container {
                box-shadow: none !important;
                border: none !important;
                padding: 0px !important;
                margin: 0 !important;
                width: 100% !important;
                page-break-inside: avoid !important;
            }

            .signature {
                display: flex !important;
                justify-content: space-between !important;
                margin-top: 30px !important;
            }

            .signature-line {
                border-top: 1px solid #000 !important;
                margin-top: 30px !important;
                margin-bottom: 0px !important;
            }

        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
            padding: 5px;
        }

        .challan-container {
            background: #fff;
            padding: 25px 30px;
            max-width: 210mm;
            min-height: 297mm;
            margin: auto;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 22pt;
            color: #2c3e50;
        }

        .challan-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12pt;
            margin-bottom: 20px;
        }

        .two-columns {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            margin-bottom: 25px;
        }

        .section {
            width: 48%;
            font-size: 11pt;
        }

        .section h2 {
            font-size: 13pt;
            color: #2c3e50;
            margin-bottom: 6px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 4px;
        }

        .section p {
            margin: 4px 0;
            color: #333;
        }

        .item-details {
            font-size: 12pt;
            color: #2c3e50;
            margin-top: 10px;
            background-color: #f9f9f9;
            padding: 10px 15px;
            border-left: 4px solid #0074D9;
            border-radius: 4px;
        }

        .notes {
            margin-top: 25px;
            font-size: 10.5pt;
            line-height: 1.6;
            color: #555;
            padding: 12px;
            border: 1px dashed #aaa;
            border-radius: 4px;
        }

        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
        }

        .signature div {
            width: 45%;
            text-align: center;
            font-size: 11pt;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin-top: 60px;
            margin-bottom: 5px;
        }
    </style>
</head>

<body>


    @if(!empty($shipment->invoices))
    @foreach($shipment->invoices as $key=>$invoice)
    <?php $invoice = (object)$invoice; ?>
    <div class="challan-container">
        <h1>Delivery Challan</h1>

        <div class="challan-meta">
            <div><strong>Challan No:</strong> DC-{{$invoice->invoice_no??''}}</div>
            <div><strong>Date:</strong> {{$shipment->dFormat(strtotime($invoice->invoice_date))}}</div>
        </div>

        <div class="two-columns">
            <div class="section">
                <h2>Shipment From</h2>
                <p><strong>Sender:</strong> {{$shipment->Pickup->name??''}}</p>
                <p>{{$shipment->Pickup->address_1??''}}</p>
                <p>{{$shipment->Pickup->city??''}}, {{$shipment->Pickup->state??''}}, {{$shipment->Pickup->pincode??''}}</p>
                <p><strong>Phone:</strong> {{$shipment->Pickup->phone??''}}</p>
                <p><strong>Email:</strong> {{$shipment->Pickup->email??''}}</p>
            </div>

            <div class="section">
                <h2>Deliver To</h2>
                <p><strong>Recipient:</strong> {{$shipment->delivery['name']??''}}</p>
                <p>{{$shipment->delivery['address']??''}}</p>
                <p>{{$shipment->delivery['city']??''}}, {{$shipment->delivery['state']??''}}, {{$shipment->delivery['pincode']??''}}</p>
                <p><strong>Phone:</strong> {{$shipment->delivery['phone']??''}}</p>
                @if(!empty($shipment->delivery['email'])) <p><strong>Email:</strong> {{$shipment->delivery['email']??''}}</p>@endif
            </div>
        </div>

        <?php $dimCount = 0; ?>
        @if(!empty($shipment->dimensions))
        @foreach($shipment->dimensions as $dim)
        <?php $dimCount += $dim['box'] ?? 0; ?>
        @endforeach
        @endif

        <div class="item-details">
            <p><strong>Product Description:</strong> This delivery contains <strong>{{!empty($shipment->box_remarks)?$shipment->box_remarks:$shipment->product_description}}</strong> with a quantity of <strong>{{$dimCount??''}} Box</strong>, having a declared value of <strong>₹.{!!number_format($invoice->invoice_amount,2)!!}</strong>. The goods are dispatched solely for delivery and verification purposes. This is not a tax invoice, and the items are not intended for sale or resale without a proper commercial invoice.</p>
        </div>

        <div class="notes">
            <p><strong>Purpose of Delivery:</strong> Goods Delivery – Non-Tax Invoice</p>
            <p><strong>Note:</strong> This challan is issued for the movement of goods only and does not serve as a tax invoice. Goods are sent as per order reference. Receiver is requested to inspect the package before acknowledgment. Transporter is not responsible for damage after delivery.</p>
        </div>

        <div class="signature">
            <div>
                <div class="signature-line"></div>
                <p>Authorized Signatory (Sender)</p>
            </div>
            <div>
                <div class="signature-line"></div>
                <p>Receiver's Acknowledgment</p>
            </div>
        </div>
    </div>

    @endforeach
    @endif
</body>

</html>