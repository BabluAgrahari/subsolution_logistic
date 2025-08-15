@extends('admin.layouts.app')
@section('content')

<section class="content py-2">

    <div class="card">

        <div class="card-header">
            <div class="row">
                <div class="col-md-10">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link status {{empty($status)?'active':''}}" type="" href="{{url('admin/sub-express')}}">All</a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link status {{!empty($status) && $status=='pending'?'active':''}}" type="pending" href="{{url('admin/sub-express?status=pending')}}">Pending</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($status) && $status=='shipped'?'active':''}}" type="shipped" href="{{url('admin/sub-express?status=shipped')}}">Shipped</a>
                        </li> -->
                    </ul>
                </div>
                <div class="col-md-2 text-right">
                    @if(!empty($filter))
                    <a href="javascript:void(0);" class="btn btn-success btn-sm" id="filter-btn"><span class="mdi mdi-filter-outline-remove"></span>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-success btn-sm" id="filter-btn"><span class="mdi mdi-filter-outline"></span>&nbsp;Filter</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="row mt-2 pl-2 pr-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
            <div class="col-md-12 ml-auto">
                <form action="{{ url('admin/sub-express') }}">
                    <div class="form-row">

                        <div class="col-md-2">
                            <label>Date Range</label>
                            <input type="text" class="form-control form-control-sm" value="<?= !empty($filter['date_range']) ? $filter['date_range'] : '' ?>" name="date_range" id="daterange-btn" />
                        </div>

                        <div class="form-group col-md-3">
                            <label> <b>Ref ID</b> </label>
                            <input type="text" class="form-control form-control-sm" name="ref_id" value="{{ !empty($filter['ref_id']) ? $filter['ref_id'] : ''}}" placeholder="Enter Ref ID">
                        </div>

                        <div class="form-group col-md-3">
                            <label> <b>name</b> </label>
                            <input type="text" class="form-control form-control-sm" name="name" value="{{ !empty($filter['mane']) ? $filter['name'] : ''}}" placeholder="Enter Name">
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-search"></i>&nbsp;Search</button>
                            <a href="{{ url('admin/sub-express') }}" class="btn btn-warning btn-sm"><i class="mdi mdi-eraser-variant"></i>&nbsp;Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <!-- <input type="checkbox" class="" id="checkAll" name="all"> -->
                            <th>#</th>
                            <th>Outlet</th>
                            <th>Ref No</th>
                            <th>Receiver Name</th>
                            <th>Awb</th>
                            <th>Req-Date</th>
                            <th>Weight</th>
                            <th style="width:100px;">Status</th>
                            <th>Action</th>

                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orderlists as $keys => $orderlist)

                        <tr order-id="{{ $orderlist->shipment_id??0 }}">
                            <td>{{++$keys}}</td>
                            <td>{{$orderlist->subexpress->full_name}}</td>
                            <td><a href="#">{{$orderlist->ref_no}}</a><br><small>{{$orderlist->box_remarks}}</small></td>
                            <td>{{$orderlist->delivery['name']??''}}</td>

                            <td>
                                <a href="javascript:void(0);" _id="{{$orderlist->shipment_id}}" awb="{{$orderlist->awb}}" class="track-history text-primary" data-toggle="tooltip" data-placement="right" title="Tracking History">{{ $orderlist->awb }}</a>
                                <br>
                                <small><span>{{ $orderlist->dFormat($orderlist->created) }}</span></small>
                                </br>
                                @if(!empty($orderlist->lrn))
                                <small><a href="javascript:void(0);" _id="{{$orderlist->shipment_id}}" awb="{{$orderlist->awb}}" class="track-history" data-toggle="tooltip" data-placement="right" title="Tracking History"><b>LRN- {{$orderlist->lrn}}</b></a>
                                </small>@endif

                            </td>
                            <!-- <td>{!! mSign($orderlist->parcel_value)!!}</td> -->
                            <td>{{$orderlist->dFormat($orderlist->created)}}</td>
                            <td>{{$orderlist->parcel_weight??0}}KG</td>
                            <td>
                                <?php $msg = $orderlist->message; ?>
                                @if (!empty($orderlist->courier))
                                <small class="text-primary"><b>{{$orderlist->courier}}</b></small></br>

                                @if($orderlist->courier=='manual')
                                <select class="form-control form-control-sm" id="statusUpdate" _id="{{$orderlist->_id}}">
                                    <option class="row-1" value="pending" {{$orderlist->status=='pending'?'selected':''}}>Pending</option>
                                    <option class="row-1" value="shipped" {{$orderlist->status=='shipped'?'selected':''}}>Shipped</option>
                                    <option class="row-1" value="in_transit" {{$orderlist->status=='in_transit'?'selected':''}}>In-Transit</option>
                                    <option class="row-1" value="ofd" {{$orderlist->status=='ofd'?'selected':''}}>OFD</option>
                                    <option class="row-1" value="delivered" {{$orderlist->status=='delivered'?'selected':''}}>Delivered</option>
                                    <option class="row-1" value="cancelled" {{$orderlist->status=='cancelled'?'selected':''}}>cancelled</option>
                                    <option class="row-1" value="rto" {{$orderlist->status=='rto'?'selected':''}}>RTO</option>
                                    <option class="row-1" value="rto_delivered" {{$orderlist->status=='rto_delivered'?'selected':''}}>RTO Delivered</option>
                                </select>
                                @else

                                @if ($orderlist->courier_status == 'new')
                                <span class="badge bg-primary" data-toggle="tooltip" data-placement="right" title="{{$msg}}">{{ucwords($orderlist->courier_status)}}</span>
                                @elseif ($orderlist->courier_status == 'fail' || $orderlist->courier_status == 'cancelled')
                                <span class="badge bg-danger" data-toggle="tooltip" data-placement="right" title="{{$msg}}">{{ucwords($orderlist->courier_status)}}</span>
                                @elseif ($orderlist->courier_status == 'delivered' || $orderlist->courier_status == 'success')
                                <span class="badge bg-success">{{ucwords($orderlist->courier_status)}}</span>
                                @elseif (!empty($orderlist->courier_status))
                                <span class="badge bg-danger" data-toggle="tooltip" data-placement="right" title="{{$msg}}">{{ucwords($orderlist->courier_status)}}</span>
                                @endif

                                @endif

                                @endif
                            </td>
                            <td class="d-flex">
                                @if($orderlist->courier_status=='processing' && !empty($orderlist->job_id))
                                <a href="javascript:void(0);" _id="{{$orderlist->shipment_id}}" job_id="{{$orderlist->job_id}}" class="ml-1 getStatus btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Get Status"><i class="far fa-check-circle"></i></a>
                                @endif
                                @if(strtolower($orderlist->courier)=='delhivery')
                                <a href="javascript:void(0);" _id="{{$orderlist->shipment_id}}" awb="{{$orderlist->awb}}" class=" delhiveryTrack btn btn-warning btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Tracking Shipment"><i class="fas fa-truck-pickup"></i></a>
                                @endif
                                @if(empty($orderlist->awb))
                                <div class="dropdown">
                                    <button class="btn btn-success btn-sm btn-outline dropdown-toggle" type="button" id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-shipping-fast"></i>&nbsp;Ship
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenu2" style="font-size: 13px;">
                                        <button class="dropdown-item shiporder ship sub-express" _id="{{$orderlist->shipment_id}}" type="button">BY API</button>
                                        <button class="dropdown-item manual" _id="{{$orderlist->_id}}" type="button">Manual</button>
                                    </div>
                                </div>
                                <!-- <a href="javascript:void(0);" _id="{{$orderlist->b2b_shipment_id}}" class="ml-1 shiporder ship btn btn-sm btn-primary sub-express" data-toggle="tooltip" data-placement="right" title="Ship Order"><i class="fas fa-shipping-fast"></i></a> -->
                                @endif
                                <!-- <a href="javascript:void(0);" _id="{{$orderlist->b2b_shipment_id}}" class="ml-1 pickup btn btn-sm btn-primary" data-toggle="tooltip" data-placement="right" title="B2b Pickup Request"><i class="fas fa-plus-square"></i></a> -->
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</section>
@push('custom-script')
<div class="modal " id="trackhistory-modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Tracking History</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

        $(document).on('click', '.track', function() {

            let awb = $(this).attr('awb');
            let url = '{{url("admin/track-b2b-order")}}/' + awb;
            let selector = $(this);
            $.ajax({
                url: url,
                type: "GET",
                dataType: 'JSON',
                beforeSend: function() {
                    selector.html(
                        `<span class="spinner-border $('.status').click(function() {
                        $('#status').val($(this).attr('type'));
                        $('.status').removeClass('active');
                        $(this).addClass('active');
                        table.draw();
                        });
                        $('.filter').on('keyup change', function() {
                            table.draw();
                        });
                        $('#resetFilter').click(function() {
                            $('form#filterForm').trigger('reset');
                            table.draw();
                        })spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                },
                success: function(res) {

                    selector.html('<i class="fas fa-map-marker-alt"></i>').removeAttr('disabled');
                    /*Start Status message*/
                    if (res.status || !res.status) {
                        alertMsg(res.status, res.msg, 2000, '', 'msg1');
                    }
                    /*End Status message*/
                }
            })
        });

        $('.status').click(function() {
            $('#status').val($(this).attr('type'));
            $('.status').removeClass('active');
            $(this).addClass('active');
            table.draw();
        });
        $('.filter').on('keyup change', function() {
            table.draw();
        });
        $('#resetFilter').click(function() {
            $('form#filterForm').trigger('reset');
            table.draw();
        })

        /*start bulk Approve transaction*/
        $(document).on('click', '#checkAll', function() {
            $('.table input:checkbox').prop('checked', this.checked);
            if ($(".table input[type=checkbox]:checked").length > 1) {

                $('#bluckAssignBtn').prop('disabled', false);
                $('#bluckAssignBlock').removeAttr('style');
            } else {
                $('#bluckAssignBtn').prop('disabled', true);
                $('#bluckAssignBlock').css({
                    'pointer-events': 'none !important;'
                });
            }
        });

        $(document).on('click', '.checkbox', function() {
            if ($(".table input[type=checkbox]:checked").length > 0) {
                $('#bluckAssignBtn').prop('disabled', false);
                $('#bluckAssignBlock').removeAttr('style');
            } else {
                $('#bluckAssignBtn').prop('disabled', true);
                $('#bluckAssignBlock').css({
                    'pointer-events': 'none !important;'
                });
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



        $(document).on('click', '.delhiveryTrack', function() {
            let _id = $(this).attr('_id');
            var awb = $(this).attr('awb');
            var _this = $(this);
            $.ajax({
                url: "{{ url('retailer/shipment-track') }}/" + _id,
                method: 'GET',
                data: {
                    'awb': awb // Use the variable 'awb' instead of "awb"
                },
                dataType: 'JSON',
                beforeSend: function() {
                    _this.html(
                        ` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).addClass('disabled');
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


        $(document).on('click', '.getStatus', function() {
            let job_id = $(this).attr('job_id');
            let shipment_id = $(this).attr('_id');
            let url = "{{url('retailer/track-by-job')}}/" + job_id + '/' + shipment_id;
            var selector = $(this);
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'JSON',
                beforeSend: function() {
                    selector.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).addClass('disabled');
                },
                success: function(res) {
                    selector.html(`<i class="far fa-check-circle"></i>`).removeClass('disabled');
                    Swal.fire(
                        `${res.status?'Success':'Error'}`,
                        res.msg,
                        `${res.status?'success':'error'}`,
                    )
                    if (res.status)
                        location.reload();
                }
            })
        })


        $(document).on('change', '#statusUpdate', function() {
            let shipment_id = $(this).attr('_id');
            var status = $(this).val();
            let url = "{{url('admin/sub-express-status')}}/" + shipment_id;
            var selector = $(this);
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    'status': status
                },
                dataType: 'JSON',
                beforeSend: function() {
                    // selector.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).addClass('disabled');
                },
                success: function(res) {
                    // selector.html(`<i class="far fa-check-circle"></i>`).removeClass('disabled');
                    Swal.fire(
                        `${res.status?'Success':'Error'}`,
                        res.msg,
                        `${res.status?'success':'error'}`,
                    )
                    // if (res.status)
                    //     location.reload();
                }
            })
        })



    });

    //track b2c hstory
    $(function() {
        $('body').on('click', '.track-history', function() {
            var _id = $(this).closest('tr').attr('order-id');
            console.log('_id ', _id);
            if (_id != '') {
                $.ajax({
                    type: 'GET',
                    url: "{{url('retailer/track-history')}}",
                    data: {
                        id: _id
                    },
                    dataType: 'json',
                    success: function(res) {
                        //trackhistory-b2bmodal
                        if (res.status) {
                            $('#trackhistory-modal').find('.modal-body').html(res.data);
                        } else {
                            $('#trackhistory-modal').find('.modal-body').html(res.msg);
                        }
                        $('#trackhistory-modal').modal('show');
                    }
                });
            }
        });
    });
</script>
@endpush
@include('admin.subexpress.ship')
@include('admin.subexpress.modal')
@endsection