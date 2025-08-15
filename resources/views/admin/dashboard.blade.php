@extends('admin.layouts.app')

@section('content')
@section('page_heading', 'Dashboard')


<style>
  .card-body {
    padding: .50rem !important;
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

<div class="content-body">
  <div class="row">

    <div class="col-md-8">
      <!-- <div class="card p-2"> -->
      <div class="row">

        <div class="col-12 col-sm-6 col-md-4">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-lightblue elevation-1"><i class="fas fa-box"></i></span>

            <div class="info-box-content">
              <span class="info-box-text"><b>All Shipments</b></span>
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
            <span class="info-box-icon bg-orange elevation-1 text-white"><i class="fas fa-store"></i></span>
            <div class="info-box-content">
              <span class="info-box-text"><b>Total Outlet</b></span>
              <span class="info-box-number">{{$total_outlet}}</span>
            </div>
          </div>
        </div>

        @if(Auth::user()->role !='franchisee')
        <div class="col-12 col-sm-12 col-md-12">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-teal elevation-1 text-white"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
              <span class="info-box-text"><b>Total Staff</b></span>
              <span class="info-box-number">{{$total_staff}}</span>
            </div>
          </div>
        </div>
        @endif
        <!-- <div class="col-12 col-sm-12 col-md-12">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-orange elevation-1 text-white"><i class="fa-solid fa-money-bill-transfer"></i></span>
          <div class="info-box-content">
            <span class="info-box-text"><b>UP-Comming Remittance Amount</b></span>
            <span class="info-box-number">{!!mSign($upCommingRemi??0)!!}</span>
          </div>
        </div>
      </div> -->

        <!-- <div class="col-12 col-sm-12 col-md-12">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-teal elevation-1"><i class="fa-solid fa-wallet"></i></span>
          <div class="info-box-content">
            <span class="info-box-text"><b>Received Remittance Amount</b></span>
            <span class="info-box-number">{!!mSign($completedRemi??0)!!}</span>
          </div>
        </div>
      </div> -->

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
    <!-- </div>

<div class="row"> -->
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
          <h4 class="card-title">State wise Shipment</h4>
        </div>
        <div class="card-body">
          <canvas id="zonebarChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
        </div>
      </div>
    </div>

  </div>
  <?php //pr($stateShipment);
  ?>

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
</div>
@push('custom-script')
<script>
  $(document).on('change', '#daterange-btn', function() {
    var date_range = $(this).val();
    window.location = "{{url('admin/dashboard')}}?date_range=" + date_range;
  });


  $(document).on('change', '#courierList', function() {
    courierWiseState();
    // var date_range = $('#daterange-btn').val();
    // var courier = $('#courierList').val();
    // window.location = "{{url('admin/dashboard')}}?date_range=" + date_range + '&courier=' + courier;
  });

  courierWiseState();

  function courierWiseState() {
    $('#courierState').html(' <canvas id="stateBarChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>');
    var date_range = $('#daterange-btn').val();
    var courier = $('#courierList').val();
    var url = "{{url('admin/courier-wise-state')}}";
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
      display: false,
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
      display: false,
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
      //  display: false
    }
  }

  new Chart(barChartCanvas, {
    type: 'bar',
    data: barChartData,
    options: barChartOptions
  })




  var stateAreaChartData = {
    labels: [<?php foreach ($stateShipment as $state) {
                $label = $state['state'] ?? '';
                echo !empty($state['state']) ? '"' . $label . '"' . ',' : '';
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
      data: [<?php foreach ($stateShipment as $state) {
                echo !empty($state['shipment']) ?  $state['shipment'] . ',' : '0,';
              } ?>]
    }, ]
  }
  var barChartCanvas1 = $('#zonebarChart').get(0).getContext('2d')
  var barChartData = $.extend(true, {}, stateAreaChartData)
  var temp0 = stateAreaChartData.datasets[0]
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
</script>
@endpush


@endsection