<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Invoice</title>
    <script src="//code.jquery.com/jquery-latest.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.8.0/dist/JsBarcode.all.min.js"></script>

    <style>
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

    
    @php
        $j=1;
      @endphp  
     @for($i = 0 ; $i <= $total_dimensions ; $i++)
        @php
          
            $break_class = $j == 8 ? 'break-class' : '';
            $j = $j == 8 ? 1: $j;
            $j++;
            


        @endphp
        <div class="container">
        <div class="mainbox extra-padding">
            <div class="container">
                <div class="mainbox">
                    <h2 class="text-center">MYOHO PURE BY
                        PRIYANKA</h2>
                </div>
                <div class="mainbox">
                    <p>C/CODE : DEL/301604</p>
                    <p>ORDER NO : PBPS2326
                        07GFAPS8329B1ZD</p>
                </div>
            </div>
            <h3 class="text-center"><strong>DELIVER TO</strong></h3>
            <div class="mainbox">
                <p class="wid-set-60-per"><strong>Anjali Chattopadhya</strong> <br>
                    174/175/1,Dharmatala Road,Shree Krishna
                    Apartment,3rd Floor,Opp Friends Club,Salkia Howrah
                    West Bangal
                    PINCODE :-711106
                    MOB:-9163074809</p>
            </div>
            <h3 class="text-center"><strong>BLUE DART</strong></h3>
            <div class="two-part border-top mainbox">
                <div class="left-part">
                      <span class="order-invoice-no" style="padding-left: 10px">
                        @if(isset($order->lrn))
                        <strong>LRN #: {{$order->lrn}}</strong></span>
                        @else
                        <strong><!--ORDER #:--> {{$order->ref_no}}</strong></span>
                        @endif
                     <div class="bar-code2" order-no="{{$order->ref_no}}" barcode2-id="barcode2-{{$i}}">
                    <img id="barcode2-{{$i}}" alt="" />
                  
                </div>
                    <!-- <p></p> -->
                </div>
                <div class="right-part">
                    <div class="order-barcode">
                        @if(isset($order->awbm[$i]['ident']))
                        <span class="order-invoice-no" style="padding-left: 10px"><strong>AWB#: {{$order->awbm[$i]['ident']}}</strong></span>
                        <div class="bar-code" awb="{{$order->awbm[$i]['ident']}}" barcode-id="barcode-{{$i}}">
                            <img   id ="barcode-{{$i}}"alt="" />
                        </div>
                        @else
                         <span class="order-invoice-no" style="padding-left: 10px"><strong>AWB#: @if($order->courier == 'bluedart'){{$order->awb}} @else {{$order->response['status']['value']['doc_waybill']}} @endif
                    </strong></span>
                        <div class="bar-code" <?php if($order->courier == 'bluedart'){ ?> awb="{{$order->awb}}" <?php } else {?> awb="{{$order->response['status']['value']['doc_waybill']}}" <?php } ?>  barcode-id="barcode-{{$i}}">
                            <img   id ="barcode-{{$i}}"alt="" />
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <h3 class="text-center"><strong>CASH ON DELIVERY AMOUNT TO BE COLLECTED :
                    Rs.1340</strong></h3>
            <table>
                <tr>
                    <td>SN.</td>
                    <td>Product Description</td>
                    <td>Dimension(cm)(L*B*H)</td>
                    <td>Wt.(Kg)</td>
                    <td>Qty.</td>
                    <td>Amount (Rs.)</td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>LEL, AV&CFW</td>
                    <td>6 X 6 X3</td>
                    <td>0.4</td>
                    <td>1</td>
                    <td>1340</td>
                </tr>
            </table>
            <div class="line-height-set">
                <p class="text-center"><Strong>If undelivered please RTO to the below address:</Strong></p>
                <p class="text-center">MYOHO PURE BY PRIYANKA,</p>
                <p class="text-center">B-71, 1ST FLOOR, ANAND VIHAR</p>
                <p class="text-center">DELHI, 110092, Ph:- 9810732161, E-mail :- Purebypriyanka@gmail.com</p>
            </div>
        </div>
        <div class="mainbox extra-padding">
            <div class="container">
                <div class="mainbox">
                    <h2 class="text-center">MYOHO PURE BY
                        PRIYANKA</h2>
                </div>
                <div class="mainbox">
                    <p>C/CODE : DEL/301604</p>
                    <p>ORDER NO : PBPS2326
                        07GFAPS8329B1ZD</p>
                </div>
            </div>
            <h3 class="text-center"><strong>DELIVER TO</strong></h3>
            <div class="mainbox">
                <p class="wid-set-60-per"><strong>Dhruti Sandha</strong> <br>
                    66 /70 Broa bazar street Ballard Estate
                    Fort room no.35 Maharaja building near sudama niwas Mumbai
                    Maharashtra
                    PINCODE :-400001
                    MOB:-9930992646</p>
            </div>
            <h3 class="text-center"><strong>BLUE DART</strong></h3>
            <div class="two-part border-top mainbox">
                <div class="left-part">
                      <span class="order-invoice-no" style="padding-left: 10px">
                        @if(isset($order->lrn))
                        <strong>LRN #: {{$order->lrn}}</strong></span>
                        @else
                        <strong><!--ORDER #:--> {{$order->ref_no}}</strong></span>
                        @endif
                     <div class="bar-code2" order-no="{{$order->ref_no}}" barcode2-id="barcode2-{{$i}}">
                    <img id="barcode2-{{$i}}" alt="" />
                  
                </div>
                    <!-- <p></p> -->
                </div>
                <div class="right-part">
                    <div class="order-barcode">
                        @if(isset($order->awbm[$i]['ident']))
                        <span class="order-invoice-no" style="padding-left: 10px"><strong>AWB#: {{$order->awbm[$i]['ident']}}</strong></span>
                        <div class="bar-code" awb="{{$order->awbm[$i]['ident']}}" barcode-id="barcode-{{$i}}">
                            <img   id ="barcode-{{$i}}"alt="" />
                        </div>
                        @else
                         <span class="order-invoice-no" style="padding-left: 10px"><strong>AWB#: @if($order->courier == 'bluedart'){{$order->awb}} @else {{$order->response['status']['value']['doc_waybill']}} @endif
                    </strong></span>
                        <div class="bar-code" <?php if($order->courier == 'bluedart'){ ?> awb="{{$order->awb}}" <?php } else {?> awb="{{$order->response['status']['value']['doc_waybill']}}" <?php } ?>  barcode-id="barcode-{{$i}}">
                            <img   id ="barcode-{{$i}}"alt="" />
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <h3 class="text-center"><strong>CASH ON DELIVERY AMOUNT TO BE COLLECTED :
                    Rs.1110</strong></h3>
            <table>
                <tr>
                    <td>SN.</td>
                    <td>Product Description</td>
                    <td>Dimension(cm)(L*B*H)</td>
                    <td>Wt.(Kg)</td>
                    <td>Qty.</td>
                    <td>Amount (Rs.)</td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>OHO</td>
                    <td>6 X 6 X3</td>
                    <td>0.4</td>
                    <td>1</td>
                    <td>1340</td>
                </tr>
            </table>
            <div class="line-height-set">
                <p class="text-center"><Strong>If undelivered please RTO to the below address:</Strong></p>
                <p class="text-center">MYOHO PURE BY PRIYANKA,</p>
                <p class="text-center">B-71, 1ST FLOOR, ANAND VIHAR</p>
                <p class="text-center">DELHI, 110092, Ph:- 9810732161, E-mail :- Purebypriyanka@gmail.com</p>
            </div>
        </div>
       
    </div>
    @endfor
    <script type="text/javascript">
        $(function(){
            //"#03aa96"
            $(".bar-code").each(function(){
                //console.log(awb);
                var awb = $(this).attr('awb');
                console.log('awb ',awb);

                var barcode_id = $(this).attr('barcode-id');
                if(awb != '' ){
                    JsBarcode(`#${barcode_id}`, `${awb}`, {  
                        lineColor: "#000",
                        width: 1.5,
                        height: 40,
                        displayValue: false
                    });
                }
              
            });

             $(".bar-code2").each(function(){
                //console.log(awb);
                var order_no = $(this).attr('order-no');
                //console.log('awb ',awb);

                var barcode2_id = $(this).attr('barcode2-id');
                if(order_no != '' ){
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