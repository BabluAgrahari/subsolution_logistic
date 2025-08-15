<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">

    <!--<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Caprasimo&display=swap" rel="stylesheet">-->
    <style>
        * {
            margin: 0px;
            padding: 0px;
        }

        body {
            font-family: 'Roboto', sans-serif;
            /* font-family: 'Caprasimo', cursive;*/
            font-size: 12px;
        }

        .bgColor {
            background-color: rgba(0, 0, 0, 0.4);
        }

        table {
            width: 90%;
            margin: auto;
        }

        td,
        th {
            width: 4rem;
            height: 1.2rem;
        }

        .tdC {
            width: 5rem !important;
        }

        .body td,
        .body th {
            text-align: center;
            height: 1.5rem;
        }

        .font-weight-1 {
            font-weight: 400;
        }

        .font-weight-2 {
            font-weight: 500;
        }

        .headerText {
            font-size: 1.3rem;
        }

        .fontSize {
            font-size: 0.75rem;
        }

        .smallFontSize {
            font-size: 0.6rem;
        }

        .dash::after {
            content: '';
            position: absolute;
            top: 30px;
            right: 0px;
            width: 30px;
            height: 15px;
            background-color: #2fc296;
        }

        .body-end::before {
            content: '';
            position: absolute;
            top: 1.2rem;
            transform: translateX(-150%);
            width: 30px;
            height: 140px;
            background-color: #2fc296;
        }

        .footer td,
        .footer th {
            height: 1.5rem;
        }
    </style>
</head>

<body>
    <table class="header">
        <thead>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </thead>
        <tbody>
            <tr>
                <td colspan="9" align="right" class="headerText dash">ORIGINAL INVOICE</td>
            </tr>
            <tr>
                <th colspan="9"></th>
            </tr>
            <tr>
                <th colspan="9"></th>
            </tr>
            <tr>
                <th colspan="2" rowspan="4">
                    <!-- <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTHZAq08u4YaR0Jsu2CgeptdxC74y-9QEeFYEAb6YHP&s"> -->
                    <!--<img src="assets/dist/img/bookmycargo.jpeg" />-->
                    <!--<img src="{{ public_path('assets/dist/img/bookmycargo.jpeg') }}" />-->
                </th>
                <td colspan="7" align="right" class="headerText">{{$franchisee->franchisee_name??'START UP BUSINESS SOLUTIONS PRIVATE LIMITED'}}</td>
            </tr>
            <tr>
                <td colspan="7" align="right" class="fontSize">{{$franchisee->address??'GROUND FLOOR, H NO 2105/4-E, PREM NAGAR,
                    PATEL NAGAR, New Delhi, Delhi, 110008'}} {{!empty($franchisee->city)?','.$franchisee->city:''}} {{!empty($franchisee->state)?','.$franchisee->state:''}} {{!empty($franchisee->pincode)?','.$franchisee->pincode:''}}</td>
            </tr>
            <tr>
                <td colspan="7" align="right" class="fontSize">Email :- {{$franchisee->franchisee_email??'account@subsolution.in'}}</td>
            </tr>
            <!-- <tr>
                <td colspan="7" align="right" class="fontSize">CIN No-U60210HR2020FTC087071</td>
            </tr> -->
            <tr>
                <td colspan="7" align="right" class="fontSize">PAN No. {{$franchisee->pan_no??'AAVCS7706F'}}, GST Registration No. {{$franchisee->gst_no??'07AAVCS7706F1ZW'}}</td>
            </tr>
            <tr>
                <th colspan="9"></th>
            </tr>
            <tr>
                <td class="smallFontSize">Customer :</td>
                <td colspan="4">{{$outlet->outlet_name??''}}</td>
                <td colspan="2" style="padding-left: 2.5rem" class="smallFontSize">Invoice Number :</td>
                <td colspan="2" align="right" class="font-weight-2">{{$bill_no??''}}</td>
            </tr>
            <tr>
                <td class="smallFontSize">Address :</td>
                <td colspan="4" rowspan="1">{{$outlet->outlet_address??''}}</td>
                <td colspan="2" style="padding-left: 2.5rem" class="smallFontSize">Invoice Date :</td>
                <td colspan="2" align="right" class="font-weight-2">{{$created_date??''}}</td>
            </tr>
            <!-- <tr> -->
            <!-- <td></td> -->
            <!-- Service Code(SAC) : -->
            <!-- <td colspan="2" style="padding-left: 2.5rem" class="smallFontSize"></td> -->
            <!-- <td colspan="2" align="right" class="font-weight-2"></td> -->
            <!-- 996719 -->
            <!-- </tr> -->
            <tr>
                <td class="smallFontSize">GST No :</td>
                <td colspan="4">{{$outlet->outlet_gst_number}}</td>
                <td colspan="2" style="padding-left: 2.5rem" class="smallFontSize">Customer PAN No. :</td>
                <td colspan="2" align="right" class="font-weight-2">{{$outlet->pancard??''}}</td>
            </tr>
        </tbody>
    </table>

    <table class="body" border="1" cellspacing="0" style="margin-top: 1.5rem">
        <thead>
            <tr>
                <td class="lightGrey">SL NO.</td>
                <td class="lightGrey">D. DATE</td>
                <td class="lightGrey">LRN/AWB NO.</td>
                <td class="lightGrey">DESTINATION</td>
                <td class="lightGrey">BOX</td>
                <td class="lightGrey">WEIGHT</td>
                <td class="lightGrey bgColor">FREIGHT</td>
            </tr>
        </thead>
        <tbody>

            @foreach($shipments as $key=>$list)
            <tr>
                <td>{{++$key}}</td>
                <td>{{$list['date']??''}}</td>
                <td>{{$list['awb']??''}}</td>
                <td>{{$list['origin']??''}} - {{$list['destination']??''}}</td>
                <td>{{$list['box']??''}}</td>
                <td>{{$list['weight']??''}}</td>
                <td class="bgColor">{{$list['freight']??''}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="body-end" style="font-size: 0.7rem;position: relative" cellspacing="0">
        <thead>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </thead>

        <tbody>
            <tr>
                <td colspan="7" class="headerText">Bank Account Details</td>
                <td class="tdC" align="center" style="color:rgba(0,0,0,0.5);"><b>Sub Total</b></td>
                <td class="tdC" align="center">Rs. {{$sub_total}}</td>
            </tr>
            <tr>
                <td colspan="7">Account Name : {{$franchisee->holder_name??'START UP BUSINESS SOLUTIONS PRIVATE LIMITED.'}}</td>

                <!-- <td class="tdC" align="center" style="color:rgba(0,0,0,0.5)">Docket CHG.@39</td>
                <td class="tdC" align="center">Rs.</td> -->

                <td class="tdC" align="center" style="color:rgba(0,0,0,0.5)">GST</td>
                <td class="tdC" align="center">Rs.{{$total_gst}}</td>

            </tr>
            <tr>
                <td colspan="7">Bank : {{$franchisee->bank_name??'HDFC Bank'}}</td>

                <!-- <td class="tdC" align="center" style="color:rgba(0,0,0,0.5)">Fuel CHG.@39%</td>
                <td class="tdC" align="center">Rs. </td> -->
                <td class="tdC" align="center" colspan="2">
                    <h3 style="width:60px;margin:auto;height:5px;background:#2fc296 ;"></h3>
                </td>

            </tr>
            <tr>
                <td colspan="7">Account No. : {{$franchisee->account_no??'50200082491247'}}</td>

                <td class="tdC" align="center">Net Amount</td>
                <td class="tdC" align="center">Rs.{{$grand_total}}</td>

                <!-- <td class="tdC" align="center" style="color:rgba(0,0,0,0.5)">Fov Cost@%</td>
                <td class="tdC" align="center">Rs.</td> -->

            </tr>
            <tr>
                <td colspan="7">IFS Code : {{$franchisee->ifsc_code??'HDFC0000558'}}</td>

            </tr>
            <tr>
                <td colspan="6"></td>
                <th colspan="2" class="tdC" align="center" style="color:white; background-color:red;"><b>Payment Due Date</b></th>
                <th class="tdC" align="center" style="color:white; background-color:red;">{{$due_date??''}}</th>
            </tr>
            <!-- <tr>
                <td colspan="7">Branch : SHRADHANAND MARG, AJMERI GATE NEW DELHI</td>
               
                <td class="tdC" align="center" style="color:rgba(0,0,0,0.5)">SGST@9%</td>
                <td class="tdC" align="center">Rs. 10</td>
              
            </tr>

           
            <tr>
                <td colspan="7"></td>
                <td class="tdC" align="center" style="color:rgba(0,0,0,0.5)">CGST@9%</td>
                <td class="tdC" align="center">Rs. 39</td>
            </tr> -->

            <!-- <tr>
                <td colspan="7"></td>
                <td class="tdC" align="center" style="color:rgba(0,0,0,0.5)">GST</td>
                <td class="tdC" align="center">Rs.{{$total_gst}}</td>
            </tr> -->


            <!-- <tr>
                <td colspan="7"></td>
                <td class="tdC" align="center" colspan="2">
                    <h3 style="width:60px;margin:auto;height:5px;background:#2fc296 ;"></h3>
                </td>
            </tr> -->
            <!-- <tr>
                <td colspan="7"></td>
                <td class="tdC" align="center">Net Amount</td>
                <td class="tdC" align="center">Rs.{{$grand_total}}</td>
            </tr> -->
        </tbody>
    </table>


    <table class="footer" style="font-size: 0.8rem">
        <thead>
            <tr>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <!-- <tr>
                <td colspan="9"><span class="font-weight-2">Total Amount In Words</span> : (399)</td>
            </tr> -->
            <tr>
                <td colspan="9"><span class="font-weight-2">Note</span> : This is an electronically generated invoice and no signature is required.</td>
            </tr>
            <tr>
                <td colspan="9"><span class="font-weight-2">Note</span> : In case of any discrepancy of whatsoever nature in this bill, Please inform within 7
                    days from the date of bill.</td>
            </tr>
            <tr>
                <td colspan="9"><span class="font-weight-2">Note</span> : GST {{$outlet->gst??'18'}}% P.A on delayed payments.</td>
            </tr>
        </tbody>
    </table>

    @if($creditHistories->isNotEmpty())
    <table class="body" border="1" cellspacing="0" style="margin-top: 1.5rem">
        <thead>
            <tr>
                <td colspan="5" class="headerText"><small>Credit Amount History Between [{{date('d M Y',$start_date)}} - {{date('d M Y',$end_date)}}]</small></td>
            </tr>
            <tr>
                <td class="lightGrey">Payment Date</td>
                <td class="lightGrey">Mode</td>
                <td class="lightGrey">Type</td>
                <td class="lightGrey">Remark</td>
                <td class="lightGrey">Amount</td>
            </tr>
        </thead>
        <tbody>
            @php
            $totalCreditAmt = 0;
            @endphp
            @foreach($creditHistories as $creditHist)

            <tr>
                <td class="tdc">{{$creditHist->dFormat($creditHist->payment_date)}}</td>
                <td class="tdc">{{ucwords(str_replace('_',' ',$creditHist->payment_mode))}}</td>
                <td class="tdc">{{strtoupper($creditHist->type)}}</td>
                <td class="tdc">{{$creditHist->remark??''}}</td>
                <td class="tdc">{{$creditHist->amount}}</td>
            </tr>
            @php
            $totalCreditAmt += $creditHist->amount??0;
            @endphp
            @endforeach
            <tr>
                <th colspan="4" style="text-align: right;">Total Amount&nbsp;&nbsp;</td>
                <td>Rs.{{number_format($totalCreditAmt,2)}}</td>
            </tr>
        </tbody>
    </table>
    @endif


    <table style="margin-top:2rem" cellspacing="0">
        <thead>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </thead>
        <tbody>
            <tr>
                <td colspan="3" style="width:200px; border-right: 1px solid rgba(0,0,0,0.3); padding-left: 1rem;"><span class="font-weight-2">Signature :</span></td>
                <!-- <td colspan="3" style="border-right: 1px solid rgba(0,0,0,0.3); padding-left: 1rem;"><span class="font-weight-2"></span></td> -->
                <td colspan="3" style="padding-left: 1rem;"><span class="font-weight-2"></span></td>
            </tr>
            <tr>
                <td colspan="3" style="width:200px; border-right: 1px solid rgba(0,0,0,0.3);padding-left: 1rem;"></td>
                <!-- <td colspan="3" style="border-right: 1px solid rgba(0,0,0,0.3);padding-left: 1rem;"></td> -->
                <td colspan="3" rowspan="2" style="line-height:1.2rem;padding-left: 1rem;">
                    <span class="font-weight-2">Contact</span> &nbsp;&nbsp;&nbsp; START UP BUSINESS SOLUTIONSPRIVATE LIMITED
                </td>
            </tr>
            <tr>
                <!-- <td colspan="3" style="border-right: 1px solid rgba(0,0,0,0.3);padding-left: 1rem;"></td> -->
                <td colspan="3" style="width:200px; border-right: 1px solid rgba(0,0,0,0.3);padding-left: 1rem;"></td>
            </tr>
            <tr>
                <td colspan="3" style="width:200px; border-right: 1px solid rgba(0,0,0,0.3);padding-left: 1rem;"></td>
                <!-- <td colspan="3" style="border-right: 1px solid rgba(0,0,0,0.3);padding-left: 1rem;"></td> -->
                <td colspan="3" style="padding-left: 1rem;"><span class="font-weight-2">Tel</span>&nbsp;&nbsp;&nbsp; 07836023627</td>
            </tr>
        </tbody>
    </table>
</body>

</html>