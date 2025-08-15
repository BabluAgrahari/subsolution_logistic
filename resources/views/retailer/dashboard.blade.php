@extends('retailer.layouts.app')
@section('content')

@if(!empty(ShipmentOption()->b2c_shipment) && ShipmentOption()->b2c_shipment)
@include('retailer.dashboard.shipment')
@endif
<style>
    @keyframes slideRightToLeft {
        0% {
            transform: translateX(100%);
        }

        100% {
            transform: translateX(-100%);
        }
    }

    .sliding-text {
        color: red;
        white-space: nowrap;
        overflow: hidden;
        display: inline-block;
        font-weight: 700;
        animation: slideRightToLeft 10s linear infinite;
    }

    .slide {
        position: relative;
        overflow: hidden;
        /* Ensures the text is contained within the div */
    }

    .card-body {
        padding: .50rem !important;
    }

    .horizontal-line {
        position: relative;
        height: 1px;
        /* Adjust the height of the line */
        background-color: black;
        /* Adjust the color of the line */
    }

    .horizontal-line::after {
        content: '';
        position: absolute;
        top: 50%;
        /* Adjust the position of the line vertically */
        left: 0;
        width: 100%;
        border-top: 1px solid black;
        /* Adjust the style of the line */
    }
</style>
<div class="content-header pb-0">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h3 class="m-0">Dashboard</h3>
            </div>
            <div class="col-sm-3">
                {!! daterange($filter) !!}
            </div>
        </div>
    </div>
</div>

@if($disputeShipments->isNotEmpty())
<div class="row">
    <div class="col-md-12">
        <div class="card card-white">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3">
                        <h3 class="card-title">Dispute Shipment <sup class="dispute">{{disputeCount()}}</sup></h3>
                    </div>
                    <div class="col-md-9 slide">
                        <p class="mb-0 sliding-text">**Please Accept Dispute Shipment...</p>
                    </div>
                </div>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-x: auto;">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th style="width: 150px;">Ref No</th>
                            <th>AWB</th>
                            <th>Receiver Name</th>
                            <th>Delivery Date</th>
                            <th>Charges</th>
                            <th>Courier Weight</th>
                            <th>Courier</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($disputeShipments as $keys => $orderlist)
                        <tr order-id="{{ $orderlist->_id }}">
                            <td>{{ ++$keys }}</td>
                            @if(Auth::user()->isAdmin()|| Auth::user()->isStaff())
                            <td>{{$orderlist->outlet->outlet_name??''}}</td>
                            @endif
                            <td><a href="{{ url('retailer/shipment-view/' . $orderlist->_id) }}" target="_blank" data-toggle="tooltip" title="{{ $orderlist->box_remarks }}">{{ $orderlist->ref_no }}</a>
                                <br>
                                <span><small>{{ $orderlist->product_description ?? '' }}</small></span>
                            </td>
                            <td>
                                <a href="javascript:void(0);" _id="{{$orderlist->_id}}" awb="{{$orderlist->awb}}" class="track-history text-primary" data-toggle="tooltip" data-placement="right" title="Tracking History">{{ $orderlist->awb }}</a>
                                <br>
                                <small><span>{{ $orderlist->dFormat($orderlist->created) }}</span></small>
                                </br>
                                @if(!empty($orderlist->lrn))
                                <small>
                                    <b>LRN- {{$orderlist->lrn}}</b>
                                </small>@endif

                            </td>
                            <td>{{ $orderlist->delivery['name'] ?? '' }}<br>
                                <span class="text-primary"><i class="fas fa-phone-alt"></i>&nbsp;{{ $orderlist->delivery['phone'] ?? '' }}</span>
                            </td>
                            <td style="width: 130px;">

                                @if (in_array($orderlist->status, ['pending', 'shipped', 'in_transit', 'ofd', 'delivered']))
                                <?php
                                $exp_del = 'Exp D.';
                                if ($orderlist->status == 'delivered') {
                                    $exp_del = 'D. Date';
                                } ?>
                                {!! !empty($orderlist->exp_del_date)
                                ? '<span>' . $exp_del . ': ' . date('d M, Y', strtotime($orderlist->exp_del_date)) . '</span>'
                                : '' !!}
                                @endif
                                <br>
                                <span class="text-primary">{{strtoupper($orderlist->payment_mode??$orderlist->cod) }}
                                    {!! $orderlist->cod_amount ? ':' . mSign($orderlist->cod_amount) : '' !!}</span><br />

                                @if($orderlist->cod_settlement==1)
                                <small><b>Settlement-<span class="text-danger">UP-Comming</span></b></small>
                                @elseif($orderlist->cod_settlement==2)
                                <small><b>Settlement-<span class="text-success">Completed</span></b></small>
                                @endif

                            </td>
                            <td>
                                <a>{{ $orderlist->final_weight > $orderlist->minimum_weight ? $orderlist->final_weight : $orderlist->minimum_weight }}KG</a>
                                @if (!empty($orderlist->all_charges) && (!empty($orderlist->lrn) || !empty($orderlist->awb)))
                                <br>
                                <b>{!! mSign($orderlist->all_charges['total_charges']) !!}</b>
                                @endif
                            </td>
                            <td>
                                <?php $deliveryWeight = $orderlist->courier_applied_weight ?? 0;
                                echo $deliveryWeight . 'KG'
                                ?>
                                <br>
                                Rem-Wt: <b>{{$orderlist->courier_applied_weight - $orderlist->final_weight}}KG</b>
                            </td>

                            <td>
                                <?php $msg = $orderlist->message; ?>
                                @if (!empty($orderlist->courier))
                                <small class="text-primary"><b>{{ ucwords(str_replace('_', ' ', $orderlist->courier)) }}</b></small></br>
                                @if ($orderlist->courier_status == 'new')
                                <span class="badge bg-primary" data-toggle="tooltip" data-placement="right" title="{{ $msg }}">{{ ucwords($orderlist->courier_status) }}</span>
                                @elseif ($orderlist->courier_status == 'fail' || $orderlist->courier_status == 'cancelled')
                                <span class="badge bg-danger" data-toggle="tooltip" data-placement="right" title="{{ $msg }}">{{ ucwords($orderlist->courier_status) }}</span>
                                @elseif (strtolower($orderlist->courier_status) == 'delivered' || $orderlist->courier_status == 'success')
                                <span class="badge bg-success">{{ ucwords($orderlist->courier_status) }}</span>
                                @elseif (!empty($orderlist->courier_status))
                                <span class="badge bg-success" data-toggle="tooltip" data-placement="right" title="{{ $msg }}">{{ ucwords($orderlist->courier_status) }}</span>
                                @endif
                                @endif
                            </td>

                            <td>
                                <a href="javascript:void(0);" _id="{{$orderlist->_id}}" weight="{{$orderlist->courier_applied_weight}}" existCharges="{{$orderlist->all_charges['total_charges']??0}}" remWeight="{{$orderlist->courier_applied_weight - $orderlist->final_weight}}" class="ml-1 checkWeightCharges btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Accept"><i class="far fa-check-circle"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row">
    <div class="col-md-8">
        <!-- <div class="card p-2"> -->
        <div class="row">

            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-lightblue elevation-1"><i class="fas fa-box"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text"><b>All Shipment</b></span>
                        <span class="info-box-number">{{$allShipment??0}}</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-purple elevation-1"><i class="fas fa-box"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text"><b>Pending</b></span>
                        <span class="info-box-number">{{$allPending??0}}</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-pink elevation-1"><i class="fas fa-box"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text"><b>In Transit</b></span>
                        <span class="info-box-number">{{$allInTransit??0}}</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-teal elevation-1"><i class="fas fa-box"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text"><b>Delivered</b></span>
                        <span class="info-box-number">{{$allDelivered??0}}</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-orange elevation-1"><i class="text-white fas fa-box"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text"><b>RTO</b></span>
                        <span class="info-box-number">{{$allRto??0}}</span>
                    </div>
                </div>
            </div>


            <div class="col-12 col-sm-6 col-md-4">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-box"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text"><b>NDR</b></span>
                        <span class="info-box-number">{{$allNdr??0}}</span>
                    </div>
                </div>
            </div>

        </div>
        <!-- </div> -->
    </div>

    <div class="col-md-4">
        <!-- <div class="card p-2"> -->
        <div class="row">

            <div class="col-12 col-sm-12 col-md-12">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-orange elevation-1 text-white"><i class="fa-solid fa-money-bill-transfer"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text"><b>UP-Comming Remi-Amount</b></span>
                        <span class="info-box-number">{!!mSign($upCommingRemi??0)!!}</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-12 col-md-12">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-teal elevation-1"><i class="fa-solid fa-wallet"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text"><b>Received Remi-Amount</b></span>
                        <span class="info-box-number">{!!mSign($completedRemi??0)!!}</span>
                    </div>
                </div>
            </div>

        </div>
        <!-- </div> -->
    </div>
</div>

<div class="row">

    <div class="col-md-6">
        <div class="card card-white">
            <div class="card-header">
                <h4 class="card-title">Courier Wise Load</h4>
            </div>
            <div class="card-body">
                <canvas id="barChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="card card-white">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Courier Wise State Shipment</h4>
                    </div>
                    <div class="col-md-6">
                        <select class="form-control form-control-sm" name="courier" id="courierList">
                            @foreach($couriers as $courier)
                            <option value="{{$courier->name}}" {{!empty($filter['courier']) && $filter['courier']==$courier->name?'selected':''}}>{{ucwords(str_replace('_',' ',$courier->name))}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-body" id="courierState">
                <canvas id="stateBarChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card card-white">
            <div class="card-header">
                <h4 class="card-title">State Wise Shipment</h4>
            </div>
            <div class="card-body">
                <canvas id="zonebarChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>

</div>


<div class="row">
    <div class="col-md-12">
        <div class="card card-white">
            <div class="card-header">
                <h4 class="card-title">Courier Wise Status</h4>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Courier</th>
                            <th>Total</th>
                            @foreach(config('global.status') as $status)
                            <th>{{strtoupper(str_replace('_',' ',$status))}}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courierStatus as $statusdata)
                        <tr>
                            <td>{{$statusdata['courier']??''}}</td>
                            <td>{{$statusdata['total']??''}}</td>
                            @foreach(config('global.status') as $status)
                            <td>{{!empty($statusdata['statusArr'][$status])?$statusdata['statusArr'][$status]:'-'}}</td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</div>

@push('custom-script')
<script>
    $(document).on('change', '#daterange-btn', function() {
        var date_range = $(this).val();
        window.location = "{{url('retailer/dashboard')}}?date_range=" + date_range;
    });


    $(document).on('change', '#courierList', function() {
        courierWiseState();
        // var date_range = $('#daterange-btn').val();
        // var courier = $('#courierList').val();
        // window.location = "{{url('retailer/dashboard')}}?date_range=" + date_range + '&courier=' + courier;
    });

    courierWiseState();

    function courierWiseState() {
        $('#courierState').html(' <canvas id="stateBarChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>');
        var date_range = $('#daterange-btn').val();
        var courier = $('#courierList').val();
        var url = "{{url('retailer/courier-wise-state')}}";
        $.ajax({
            url: url,
            data: {
                'date_range': date_range,
                'courier': courier
            },
            dataType: 'JSON',
            type: 'GET',
            success: function(res) {

                var stateChartData = {
                    labels: res.state,
                    datasets: [{
                        display: false,
                        label: 'Shipments',
                        backgroundColor: 'rgba(85,218,178,1)',
                        borderColor: 'rgba(85,218,178,1)',
                        pointRadius: true,
                        pointColor: '#3b8bba',
                        pointStrokeColor: 'rgba(85,218,178,1)',
                        pointHighlightFill: '#fff',
                        pointHighlightStroke: 'rgba(85,218,178,1)',
                        data: res.shipment
                    }, {
                        display: false,
                        label: 'Weight(KG)',
                        backgroundColor: 'rgba(253,126,20,1)',
                        borderColor: 'rgba(253,126,20,1)',
                        pointRadius: true,
                        pointColor: '#3b8bba',
                        pointStrokeColor: 'rgba(253,126,20,1)',
                        pointHighlightFill: '#fff',
                        pointHighlightStroke: 'rgba(253,126,20,1)',
                        data: res.weight
                    }],
                }

                var stateBarChartCanvas = $('#stateBarChart').get(0).getContext('2d')
                var stateBarChartData = $.extend(true, {}, stateChartData)
                var temp0 = stateChartData.datasets[0]
                var temp1 = stateChartData.datasets[1]
                stateBarChartData.datasets[0] = temp1
                stateBarChartData.datasets[1] = temp0

                var barChartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    datasetFill: false,
                    legend: {
                        //  display: false
                    }
                }
                myChart = new Chart(stateBarChartCanvas, {
                    type: 'bar',
                    data: stateBarChartData,
                    options: barChartOptions
                })
            }
        })
    }

    var areaChartData = {
        labels: [<?php foreach ($courierLoad as $courier) {
                        $label = $courier['courier'] ?? '';
                        echo !empty($courier['courier']) ? '"' . $label . '"' . ',' : '';
                    } ?>],
        datasets: [{
            // display: false,
            label: 'Shipments',
            backgroundColor: 'rgba(85,218,178,1)',
            borderColor: 'rgba(85,218,178,1)',
            pointRadius: true,
            pointColor: '#3b8bba',
            pointStrokeColor: 'rgba(85,218,178,1)',
            pointHighlightFill: '#fff',
            pointHighlightStroke: 'rgba(85,218,178,1)',
            data: [<?php foreach ($courierLoad as $courier) {
                        echo !empty($courier['shipment']) ?  $courier['shipment'] . ',' : '0,';
                    } ?>]
        }, {
            // display: false,
            label: 'Weight(KG)',
            backgroundColor: 'rgba(253,126,20,1)',
            borderColor: 'rgba(253,126,20,1)',
            pointRadius: true,
            pointColor: '#3b8bba',
            pointStrokeColor: 'rgba(253,126,20,1)',
            pointHighlightFill: '#fff',
            pointHighlightStroke: 'rgba(253,126,20,1)',
            data: [<?php foreach ($courierLoad as $courier) {
                        echo !empty($courier['weight']) ?  $courier['weight'] . ',' : '0,';
                    } ?>]
        }],
    }

    var barChartCanvas = $('#barChart').get(0).getContext('2d')
    var barChartData = $.extend(true, {}, areaChartData)
    var temp0 = areaChartData.datasets[0]
    var temp1 = areaChartData.datasets[1]
    barChartData.datasets[0] = temp1
    barChartData.datasets[1] = temp0

    var barChartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        datasetFill: false,
        legend: {
            // display: false
        }
    }
    new Chart(barChartCanvas, {
        type: 'bar',
        data: barChartData,
        options: barChartOptions
    })





    var zoneareaChartData = {
        labels: [<?php foreach ($stateShipment as $courier) {
                        $label = $courier['state'] ?? '';
                        echo !empty($courier['state']) ? '"' . $label . '"' . ',' : '';
                    } ?>],
        datasets: [{
            display: false,
            // label: false,
            backgroundColor: 'rgba(85,218,178,1)',
            borderColor: 'rgba(85,218,178,1)',
            pointRadius: true,
            pointColor: '#3b8bba',
            pointStrokeColor: 'rgba(85,218,178,1)',
            pointHighlightFill: '#fff',
            pointHighlightStroke: 'rgba(85,218,178,1)',
            data: [<?php foreach ($stateShipment as $courier) {
                        echo !empty($courier['shipment']) ?  $courier['shipment'] . ',' : '0,';
                    } ?>]
        }, ]
    }

    var barChartCanvas1 = $('#zonebarChart').get(0).getContext('2d')
    var barChartData = $.extend(true, {}, zoneareaChartData)
    var temp0 = zoneareaChartData.datasets[0]
    barChartData.datasets[0] = temp0

    var barChartOptions1 = {
        responsive: true,
        maintainAspectRatio: false,
        datasetFill: false,
        legend: {
            display: false
        }
    }

    new Chart(barChartCanvas1, {
        type: 'bar',
        data: barChartData,
        options: barChartOptions1
    })



    // var donutData = {
    //     labels: <?= json_encode($couriers ?? array()) ?>,
    //     datasets: [{
    //         data: [700, 500, 400, 600, 300, 100],
    //         backgroundColor: ['#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de'],
    //     }]
    // }
    // var pieChartCanvas = $('#pieChart').get(0).getContext('2d')
    // var pieData = donutData;
    // var pieOptions = {
    //     maintainAspectRatio: false,
    //     responsive: true,
    // }
    // //Create pie or douhnut chart
    // // You can switch between pie and douhnut using the method below.
    // new Chart(pieChartCanvas, {
    //     type: 'pie',
    //     data: pieData,
    //     options: pieOptions
    // })

    $(document).on('click', '.checkWeightCharges', function() {
        var weight = $(this).attr('weight');
        var rem_weight = $(this).attr('remWeight');
        var existCharges = $(this).attr('existCharges');
        var id = $(this).attr('_id');
        let url = '{{url("admin/weight-charges")}}/' + id;
        let selector = $(this);
        $.ajax({
            url: url,
            type: "POST",
            data: {
                'weight': weight,
                '_token': "{{csrf_token()}}"
            },
            dataType: 'JSON',
            beforeSend: function() {
                selector.html(
                    `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                ).attr('disabled', true);
            },
            success: function(res) {

                var charges = res.totalCharges;

                var applicableCharge = parseFloat(charges) - parseFloat(existCharges);

                Swal.fire({
                    html: `<p><small>
                        <b>Weight: ${rem_weight}KG</b><br><br>
                        <b>Charges: ${applicableCharge.toFixed(2)}</b></small><br><br>Are you sure you want to update weight!</p>`,
                    showDenyButton: false,
                    showCancelButton: true,
                    confirmButtonText: "Update",
                }).then((result) => {
                    if (result.isConfirmed) {
                        let url = '{{url("admin/weight-update")}}/' + id;
                        let selector = $(this);
                        $.ajax({
                            url: url,
                            type: "GET",
                            data: {
                                'weight': weight
                            },
                            dataType: 'JSON',
                            beforeSend: function() {
                                selector.html(
                                    `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                                ).attr('disabled', true);
                            },
                            success: function(res) {

                                selector.html('<i class="fas fa-check"></i>').removeAttr('disabled');
                                /*Start Status message*/
                                if (res.status || !res.status) {
                                    $.toast({
                                        text: res.msg,
                                        heading: res.status ? 'Success' : 'Error',
                                        icon: res.status ? 'success' : 'error',
                                        position: 'top-right',
                                    }).then(function() {
                                        selector.parent().parent().fadeOut('slow');
                                    });

                                    // alertMsg(res.status, res.msg, 2000, '', 'msg1');
                                }
                                /*End Status message*/
                            }
                        })
                    }
                });
                selector.html(`<i class="far fa-check-circle"></i>`).removeAttr('disabled');
            }

            /*End Status message*/

        })
    })
</script>
@endpush
@endsection