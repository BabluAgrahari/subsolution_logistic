@extends(layout())
@section('content')

<section class="content py-2">

    <div class="card">

        <div class="card-header d-flex">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <a class="nav-link status {{$type=='pending'?'active':''}}" href="{{url('admin/shipment-bill/pending')}}">Bill Pending</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link status {{!empty($type) && $type=='generated'?'active':''}}" href="{{url('admin/shipment-bill/generated')}}">Bill Generated</a>
                </li>
            </ul>
            <div class="text-right col-md-9">
                <div class="card-tools">
                    <a href="{{ url('admin/bill-shipment-export') }}/{{$type}}{{ !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '' }}" id="export"><button class="btn btn-success btn-sm ml-2 "><i class="fas fa-cloud-download-alt"></i>&nbsp;Export</button></a>
                    @if($orderlists->isNotEmpty() && $type =='pending')
                    <a href="javascript:void(0);" class="btn btn-sm btn-success updateWeight disabled" data-toggle="tooltip" data-placement="bottom" title="Max 50 Shipment at a Time."><i class="fas fa-balance-scale-right"></i>&nbsp;Update Weight</a>
                    <a href="javascript:void(0);" class="btn btn-sm btn-success sendEmail disabled"><i class="fas fa-paper-plane"></i>&nbsp;Send Email</a>
                    <a href="javascript:void(0);" class="btn btn-sm btn-success generateBill disabled"><i class="fas fa-file-pdf"></i>&nbsp;Generate Bill</a>
                    @endif
                    @if(array_filter($filter))
                    <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                    @endif
                </div>
            </div>

        </div>

        <div id="msg1"></div>
        <div class="row pl-2 pr-2" id="filter" <?= (!array_filter($filter)) ? "style='display:none'" : "" ?>>
            <div class="col-md-12 ml-auto">
                <form action="{{ url('admin/shipment-bill') }}/{{$type}}">
                    <div class="form-row">
                        <div class="col-md-2">
                            <label>Date Range</label>
                            {!! daterange($filter) !!}
                            <!-- <input type="text" class="form-control form-control-sm" value="<?= !empty($filter['date_range']) ? $filter['date_range'] : '' ?>" name="date_range" id="daterange-btn" /> -->
                        </div>
                        <div class="form-group col-md-3">
                            <label>Retailer</label>
                            <select class="form-control form-control-sm select2" id="outletId" name="outlet_id" style="width:100% !important;">
                                @foreach($outlets as $outlet)
                                <option value="{{$outlet->_id}}" {{$outlet->_id == $filter['outlet_id']?'selected':''}}>{{$outlet->outlet_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-2">
                            <label>Courier</label>
                            <select class="form-control form-control-sm select2" name="courier" style="width:100%">
                                <option value="" selected>All</option>
                                @foreach($apiLists as $api)
                                <option value="{{$api->name}}" {{!empty($filter['courier']) && $api->name == $filter['courier']?'selected':''}}>{{ucwords(str_replace('_',' ',$api->name))}}</option>
                                @endforeach
                                @foreach(config('global.parcelx_courire') as $courier)
                                <option value="{{$courier}}" {{!empty($filter['courier']) && $courier == $filter['courier']?'selected':''}}>{{ucwords(str_replace('_',' ',$courier))}}</option>
                                @endforeach
                            </select>
                        </div>
<?php //print_r($pickup_location->toArray());?>
                        <div class="form-group col-md-3">
                            <label>Pickup Address</label>
                            <select class="from-control form-control-sm select2" name="warehouse_id" style="width:100%">
                                <option value="">All</option>
                                @if(!empty($pickup_location))
                                @foreach($pickup_location as $pickup)
                                <option value="{{$pickup->_id??''}}" {{!empty($filter['warehouse_id']) && $filter['warehouse_id']==$pickup->_id?'selected':''}}>{{$pickup->warehouse_location??''}}, {{$pickup->pincode??''}}, {{$pickup->address_1??''}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="form-group col-md-2">
                            <label>Status</label>
                            <select class="form-control form-control-sm" name="status" id="status_">
                                <option value="">All</option>
                                <option value="accepted" {{!empty($filter['status']) && $filter['status']=='accepted'?'selected':''}}>Pending</option>
                                <option value="shipped" {{!empty($filter['status']) && $filter['status']=='shipped'?'selected':''}}>Shipped</option>
                                <option value="intransit" {{!empty($filter['status']) && $filter['status']=='intransit'?'selected':''}}>Intransit</option>
                                <option value="manifested" {{!empty($filter['status']) && $filter['status']=='manifested'?'selected':''}}>Manifested</option>
                                <option value="picked_up" {{!empty($filter['status']) && $filter['status']=='picked_up'?'selected':''}}>Picked Up</option>
                                <option value="delivered" {{!empty($filter['status']) && $filter['status']=='delivered'?'selected':''}}>Delivered</option>
                                <option value="rto" {{!empty($filter['status']) && $filter['status']=='rto'?'selected':''}}>RTO</option>
                                <option value="rto_delivered" {{!empty($filter['status']) && $filter['status']=='rto_delivered'?'selected':''}}>RTO Delivered</option>
                            </select>
                        </div>
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                            <a href="{{ url('admin/shipment-bill') }}/{{$type}}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <div class="card-body table-responsive">

            <table class="data-table table table-sm table-hover">
                <thead>
                    <tr>
                        <th><input type="checkbox" class="" id="checkAll" name="all"></th>
                        <th>#</th>
                        <th>Ref ID</th>
                        <th>LRN/AWB No</th>
                        <th>Booking Date</th>
                        <th>Delivery Date</th>
                        <th>Total Weight</th>
                        <th>Client Charges</th>
                        <th>Courier Charges</th>
                        <th>Status</th>
                        @if($type=='pending')
                        <th>Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @foreach($orderlists as $keys => $orderlist)

                    <tr order-id="{{$orderlist->_id}}">
                        <td><input type="checkbox" class="checkbox" value="{{$orderlist->_id}}"></td>
                        <td>{{++$keys}}</td>
                        <td><a href="#" data-toggle="tooltip" title="{{$orderlist->box_remarks}}">{{$orderlist->ref_no}}</a>
                            <br>
                            <small><b> {{ $orderlist->outlet->outlet_name ?? '' }}</b></small>
                        </td>
                        <td>{{!empty($orderlist->lrn)?$orderlist->lrn:$orderlist->awb}}
                        </td>
                        <td>{{date('d-m-Y',$orderlist->created)}}</td>
                        <td>{{!empty($orderlist->exp_del_date)?date('d-m-Y',strtotime($orderlist->exp_del_date)):'-'}}</td>

                        <td>
                            <?php $weight = $orderlist->parcel_weight > $orderlist->final_weight ? $orderlist->parcel_weight : $orderlist->final_weight ?>
                            <div class="input-group" style="width: 120px !important;">
                                <input type="text" id="weight" placeholder="Weight" _id="{{$orderlist->_id}}" value="{{$weight??''}}" class="checkWeightCharges form-control form-control-sm">
                                <div class="input-group-append">
                                    <a href="javascript:void(0);" _id="{{$orderlist->_id}}" type="weight" class="weight input-group-text"><i class="fas fa-check"></i></a>
                                </div>
                            </div>

                            <?php $deliveryWeight = $orderlist->track_response['data']['wbns'][0]['charged_weight'] ?? 0;
                            ?>
                            @if(!empty($deliveryWeight))
                            <small><b>Courier Wt.- {{$deliveryWeight??'' }} KG</b></small>
                            @endif
                        </td>
                        <td>
                            <!-- && (!empty($orderlist->lrn) || !empty($orderlist->awb)) -->
                            <span class="charge" id="charges{{$orderlist->_id}}">
                                {!! mSign($orderlist->total_charges)!!}
                            </span>
                        </td>
                        <td>
                            @if(!empty($orderlist->track_response))
                            @php
                            $deliveryCharges = $orderlist->track_response['data']['wbns'][0]['freight_charges']??0;
                            $chargePer = getPerValue(10,$deliveryCharges);
                            $totalDelPer = number_format($deliveryCharges + $chargePer,2,'.', '');
                            @endphp
                            <span class="{{$totalDelPer>$orderlist->total_charges?'badge bg-danger':''}}"> {!! mSign($totalDelPer ?? '' )!!}</span>
                            @endif

                        </td>

                        <td>
                            <?php $msg = $orderlist->message; ?>
                            @if (!empty($orderlist->courier))
                            <small class="text-primary"><b>{{ucwords(str_replace('_',' ',$orderlist->courier))}}</b></small></br>
                            <span class="badge bg-success">{{ucwords($orderlist->courier_status)}}</span>
                            @endif
                        </td>
                        @if($type=='pending')
                        <td>
                            <!-- <a href="{{url('admin/b2b-shipment-bill-genrate')}}" class="btn btn-primary btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Genrate Label"><i class="fas fa-file-invoice"></i></a> -->
                            @if(!empty($orderlist->awb) && $orderlist->status != 'cancelled')
                            <a href="javascript:void(0);" _id="{{$orderlist->_id}}" awb="{{$orderlist->awb}}" class="delhiveryTrack btn btn-warning btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Track Shipment"><i class="fas fa-truck-pickup"></i></a>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $orderlists->appends($_GET)->links()}}
        </div>
    </div>

    <form id="billGenerateForm" action="{{url('admin/shipment-bill-genrate')}}" method="post">
        @csrf
        <input type="hidden" id="shipment_ids" name="shipment_ids" value="">
        <input type="hidden" id="outletId_" name="outlet_id" value="">
    </form>

</section>
<style>
    /* .bg-danger1{
        border: 2pt solid #e26005;
    } */
</style>
@push('custom-script')
<script>
    $(document).ready(function() {
        $('.select2').select2();
        // $('.parentColor').parent().parent().addClass('bg-danger1');
        $(document).on('click', '.generateBill', function() {
            var ids = [];
            $(".table input[type=checkbox]:checked").each(function(i) {
                if ($(this).val() != 'on') {
                    ids.push($(this).val());
                }
            });
            if (ids.length < 1) {
                alert('Please checked any shipment.')
                return false;
            }
            $('#outletId_').val($('#outletId').val());
            $('#shipment_ids').val(ids);
            $('form#billGenerateForm').submit();
            // window.location.href = "{{url('admin/b2c-shipment-bill-genrate')}}?start_date=" + startDate + "&end_date=" + endDate + "&outlet_id=" + outletId + "&status=" + status;

        })

        $(document).on('click', '.sendEmail', function() {
            var ids = [];
            $(".table input[type=checkbox]:checked").each(function(i) {
                if ($(this).val() != 'on')
                    ids.push($(this).val());
            });
            if (ids.length < 1) {
                alert('Please checked any shipment.')
                return false;
            }
            $('#shipmentIds').val(ids);
            var outlet_id = $('#outletId').val();
            // $('#outletId_').val();
            let url = "{{url('admin/shipment-send-mail')}}";
            let selector = $(this);
            $.ajax({
                url: url,
                type: "POST",
                data: {
                    'outlet_id': outlet_id,
                    'shipment_ids': ids,
                    '_token': "{{csrf_token()}}"
                },
                dataType: 'JSON',
                beforeSend: function() {
                    selector.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                },
                success: function(res) {

                    selector.html('<i class="fas fa-paper-plane"></i>&nbsp;Send Email').removeAttr('disabled');
                    /*Start Status message*/
                    if (res.status || !res.status) {
                        $.toast({
                            text: res.msg,
                            heading: res.status ? 'Success' : 'Error',
                            icon: res.status ? 'success' : 'error',
                            position: 'top-right',
                        });
                    }
                    /*End Status message*/
                }
            })
        })

        //single shipment weight update
        $(document).on('click', '.weight', function() {

            Swal.fire({
                title: "Are you sure you want to update weight!",
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: "Update",
            }).then((result) => {
                if (result.isConfirmed) {
                    let weight = $(this).closest('td').find('#weight').val();
                    let id = $(this).attr('_id');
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
                                });
                                setTimeout(function() {
                                    location.reload();
                                }, 2000)
                                // alertMsg(res.status, res.msg, 2000, '', 'msg1');
                            }
                            /*End Status message*/
                        }
                    })
                }
            });

        });

        //multiple shipment weight update
        $(document).on('click', '.updateWeight', function() {

            Swal.fire({
                title: "Are you sure you want to update weight & charges!",
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: "Update",
            }).then((result) => {

                var dataVal = [];
                $(".table input[type=checkbox]:checked").each(function(i) {
                    if ($(this).val() != 'on') {
                        var weight = $(this).closest("tr").find('td:eq(5)').find('#weight').val();
                        dataVal.push({
                            '_id': $(this).val(),
                            'weight': weight
                        });
                    }
                });
                if (dataVal.length < 1) {
                    alert('Please checked any shipment.')
                    return false;
                }
                if (dataVal.length > 50) {
                    alert('Max 50 shipment allowed at a Time')
                    return false;
                }

                if (result.isConfirmed) {
                    // let weight = $(this).closest('td').find('#weight').val();
                    // let id = $(this).attr('_id');
                    let url = '{{url("admin/multi-weight-update")}}';
                    let selector = $(this);
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: {
                            'data': dataVal,
                            '_token': "{{csrf_token()}}"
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
                                alertMsg(res.status, res.msg, 60000, '', 'msg1');
                            }
                            setTimeout(function() {
                                location.reload();
                            }, 2000)
                            /*End Status message*/
                        }
                    })
                }
            });

        });

        $(document).on('change', '.checkWeightCharges', function() {
            let weight = $(this).val();
            let id = $(this).attr('_id');
            let url = '{{url("admin/weight-charges")}}/' + id;
            let selector = $('#charges' + id);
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
                    );
                },
                success: function(res) {

                    selector.html(res.total_charges);
                }
                /*End Status message*/

            })
        })


        $(document).on('click', '.delhiveryTrack', function() {
            let _id = $(this).attr('_id');
            var awb = $(this).attr('awb');
            var _this = $(this);
            $.ajax({
                url: "{{url('retailer/shipment-track')}}/" + _id,
                method: 'GET',
                data: {
                    'awb': awb // Use the variable 'awb' instead of "awb"
                },
                dataType: 'JSON',
                beforeSend: function() {
                    _this.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).addClass('disabled');
                },
                success: function(res) {
                    _this.html(`<i class="fas fa-truck-pickup"></i>`).removeClass('disabled');
                    Swal.fire(
                        `${res.status?'Success':'Error'}!`,
                        res.msg,
                        `${res.status?'success':'error'}`,
                    )
                    if (res.status) {
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    }
                }
            });
        });

        $('.status').click(function() {
            $('#status').val($(this).attr('type'));
            $('.status').removeClass('active');
            $(this).addClass('active');
        });

        /*start bulk Approve transaction*/
        $(document).on('click', '#checkAll', function() {
            $('.table input:checkbox').prop('checked', this.checked);
            if ($(".table input[type=checkbox]:checked").length > 1) {
                $('.generateBill,.sendEmail,.updateWeight').removeClass('disabled');
            } else {
                $('.generateBill,.sendEmail,.updateWeight').addClass('disabled');
            }
        });

        $(document).on('click', '.checkbox', function() {
            if ($(".table input[type=checkbox]:checked").length > 0) {
                $('.generateBill,.sendEmail,.updateWeight').removeClass('disabled');
            } else {
                $('.generateBill,.sendEmail,.updateWeight').addClass('disabled');
            }
        });

        $(document).on('click', '#bluckAssignBtn', function() {

            var ids = [];
            $(".table input[type=checkbox]:checked").each(function(i) {
                if ($(this).val() != 'on')
                    ids.push($(this).val());
            });
            window.open(
                "{{url('admin/order-label')}}/" + ids,
                '_blank' // <- This is what makes it open in a new window.
            );
        })

    });
</script>

@endpush
@endsection