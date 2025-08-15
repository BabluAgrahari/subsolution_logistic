@extends('staff.layouts.app')
@section('content')

<section class="content py-2">

    <div class="card">

        <div class="card-header">
            <div class="row">
                <div classs="col-md-7">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link status {{empty($status)?'active':''}}" type="" href="{{url('staff/b2border')}}">All</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($status) && $status=='pending'?'active':''}}" type="pending" href="{{url('staff/b2border?status=pending')}}">Pending</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($status) && $status=='shipped'?'active':''}}" type="shipped" href="{{url('staff/b2border?status=shipped')}}">Shipped</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($status) && $status=='in transit'?'active':''}}" type="in transit" href="{{url('staff/b2border?status=in transit')}}">Intransit</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($status) && $status=='delivered'?'active':''}}" type="delivered" href="{{url('staff/b2border?status=delivered')}}">Delivered</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($status) && $status=='rto'?'active':''}}" type="rto" href="{{url('staff/b2border?status=rto')}}">RTO</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($status) && $status=='rto_de'?'active':''}}" type="rto_de" href="{{url('staff/b2border?status=rto_de')}}">RTO Delivered</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($status) && $status=='draft'?'active':''}}" type="rto_de" href="{{url('staff/b2border?status=draft')}}">Cancelled</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-5">
                    <!-- <div id="bluckAssignBlock" class="mr-1" style="pointer-events:none !important;">
                        <button class="btn btn-sm btn-success" aria-haspopup="true" id="bluckAssignBtn" disabled>
                            <i class="fas fa-radiation-alt"></i>&nbsp;Bulk Label
                        </button>
                    </div> -->
                    <a href="{{ url('staff/b2border/create') }}"><button class="btn btn-success btn-sm"><i class="fa fa-plus"></i>&nbsp;Shipment</button></a>
                    <!-- <a href="javascript:void(0);" id="import"><button class="btn btn-success btn-sm ml-2 "><i class="fas fa-file-import"></i>&nbsp;Import</button></a> -->
                    <!-- <a href="{{ url('staff/b2b-shipment-export') }}{{ !empty($_SERVER['QUERY_STRING'])?'?'.$_SERVER['QUERY_STRING']:''}}" id="export"><button class="btn btn-success btn-sm ml-2 "><i class="fas fa-cloud-download-alt"></i>&nbsp;Export</button></a> -->
                    <!-- <a href="javascript:void(0);" class="btn btn-success btn-sm ml-2 mr-2 bulk-label-btn disabled"><i class="fas fa-tags"></i>&nbsp;Bulk Label</a> -->
                    @if(array_filter($filter))
                    <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                    @endif

                </div>
            </div>

        </div>


        <div class="row pl-2 pr-2 ml-2" id="filter" <?= (!array_filter($filter)) ? "style='display:none'" : "" ?>>
            <div class="col-md-12 ml-auto">
                <form action="{{ url('staff/b2border') }}">
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Daterange</label>
                            {!! daterange($filter) !!}
                        </div>
                        <div class="form-group col-md-2">
                            <label>LRN No</label>
                            <input type="text" class="form-control form-control-sm" value="<?= !empty($filter['lrn']) ? $filter['lrn'] : ''; ?>" name="lrn" />
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                            <a href="{{ url('staff/b2border') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body table-responsive">
            <div id="msg1"></div>
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <!-- <input type="checkbox" class="" id="checkAll" name="all"> -->
                        <th><input type="checkbox" name="all_check" id="all-lable-check" /></th>
                        <th>#</th>
                        <th>Ref No</th>
                        <th>AWB</th>
                        <th>Receiver Name</th>
                        <th>Booking Date</th>
                        <th>Total Weight</th>
                        <th>Charges</th>
                        <th>Courier</th>
                        <!-- <th>Status</th> -->
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($orderlists as $keys => $orderlist)
                    <tr order-id="{{$orderlist->_id}}">
                        <td><input type="checkbox" name="orderlist_id[]" class="list-check-box" value="{{$orderlist->_id}}" /></td>
                        <td>{{++$keys}}</td>
                        <td><a href="{{url('staff/b2border-view/'.$orderlist->_id)}}" data-toggle="tooltip" title="{{$orderlist->box_remarks}}">{{$orderlist->ref_no}}</a></td>
                        <td>
                            {{$orderlist->awb}}
                            <br>
                            @if(!empty($orderlist->lrn)) <small><a href="javascript:void(0);" _id="{{$orderlist->_id}}" awb="{{$orderlist->awb}}" class=" track-b2b-history "><b>LRN- {{$orderlist->lrn}}</b></a></small>@endif

                        </td>
                        <td>{{$orderlist->delivery['name'] ?? ''  }}</td>
                        <td>
                            <span>{{date('d-m-Y',$orderlist->created)}}</span></br>
                            <span class="text-primary">{{$orderlist->cod}}</span>
                            @if(!empty($orderlist->cod == "cod"))
                            <span class="text-primary">: Rs.{{$orderlist->cod_amount}}</span>
                            @endif
                        </td>
                        <td>{{$orderlist->final_weight > $orderlist->minimum_weight?$orderlist->final_weight:$orderlist->minimum_weight}}</td>
                        <td>
                            @if(!empty($orderlist->all_charges) && (!empty($orderlist->lrn) || !empty($orderlist->awb)))
                            <a href="javascript:void(0);" class="text-dark charge">
                                <b>{!! mSign($orderlist->all_charges['total_charges'])!!}</b>
                            </a>
                            @endif
                        </td>
                        <td>
                            <?php $msg = $orderlist->message; ?>
                            @if (!empty($orderlist->courier))
                            <small class="text-primary"><b>{{$orderlist->courier}}</b></small></br>
                            @if ($orderlist->courier_status == 'new')
                            <span class="badge bg-primary" data-toggle="tooltip" data-placement="right" title="{{$msg}}">{{ucwords($orderlist->courier_status)}}</span>
                            @elseif ($orderlist->courier_status == 'fail' || $orderlist->courier_status == 'cancelled')
                            <span class="badge bg-danger" data-toggle="tooltip" data-placement="right" title="{{$msg}}">{{ucwords($orderlist->courier_status)}}</span>
                            @elseif (strtolower($orderlist->courier_status) == 'delivered' || $orderlist->courier_status == 'success')
                            <span class="badge bg-success">{{ucwords($orderlist->courier_status)}}</span>
                            @elseif (!empty($orderlist->courier_status))
                            <span class="badge bg-danger" data-toggle="tooltip" data-placement="right" title="{{$msg}}">{{ucwords($orderlist->courier_status)}}</span>
                            @endif

                            @endif
                        </td>

                        <!-- <td class="del-status">
                            <span class="badge bg-success">{{ucwords($orderlist->status)}}</span>
                        </td> -->

                        <td>
                            <?php
                            if (empty($orderlist->awb) && (empty($orderlist->courier_status) || $orderlist->courier_status == 'failed')) { ?>
                                <a href="javascript:void(0);" _id="{{$orderlist->_id}}" class="ml-1 shiporder ship btn btn-sm btn-primary" data-toggle="tooltip" data-placement="right" title="Ship Order"><i class="fas fa-shipping-fast"></i></a>
                            <?php } ?>

                            @if($orderlist->courier_status=='processing' && !empty($orderlist->job_id))
                            <a href="javascript:void(0);" _id="{{$orderlist->_id}}" job_id="{{$orderlist->job_id}}" class="ml-1 getStatus btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Get Status"><i class="far fa-check-circle"></i></a>
                            @endif

                            @if ($orderlist->courier == 'trackon-parcel' && !empty($orderlist->awb))
                            <a href="javascript:void(0);" awb="{{$orderlist->awb}}" _id="{{$orderlist->_id}}" class="ml-1 track btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Track Order"><i class="fas fa-map-marker-alt"></i></a>
                            @elseif ($orderlist->courier == 'trackon-prime' && !empty($orderlist->awb) && $orderlist->courier_status != 'cancelled')
                            <a href="javascript:void(0);" awb="{{$orderlist->awb}}" _id="{{$orderlist->_id}}" class="ml-1 track btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Track Order"><i class="fas fa-map-marker-alt"></i></a>
                            @elseif ($orderlist->courier == 'trackon-standard' && !empty($orderlist->awb) && $orderlist->courier_status != 'cancelled')
                            <a href="javascript:void(0);" awb="{{$orderlist->awb}}" _id="{{$orderlist->_id}}" class="ml-1 track btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Track Order"><i class="fas fa-map-marker-alt"></i></a>
                            @elseif($orderlist->courier == 'delhivery' && !empty($orderlist->awb) && $orderlist->courier_status != 'cancelled')
                            <a href="javascript:void(0);" _id="{{$orderlist->_id}}" awb="{{$orderlist->awb}}" class=" delhiveryTrack btn btn-info btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Tracking History"><i class="fas fa-truck-pickup"></i></a>

                            @endif
                            @if(!empty($orderlist->awb) && $orderlist->courier_status != 'cancelled' )
                            @if($orderlist->courier == 'bluedart')
                            <a href="{{url('staff/b2border-labelblue/'.$orderlist->_id)}}" class="btn btn-primary btn-sm ml-1" target="_blank" data-toggle="tooltip" data-placement="right" title="Genrate Label"><i class="fas fa-file-invoice"></i></a>
                            @else
                            <a href="{{url('staff/b2border-label/'.$orderlist->_id)}}" class="btn btn-primary btn-sm ml-1" target="_blank" data-toggle="tooltip" data-placement="right" title="Genrate Label"><i class="fas fa-file-invoice"></i></a>
                            @endif
                            @if($orderlist->courier_status == "processing" || $orderlist->status == 'accepted' || $orderlist->status == 'MANIFESTED')

                            {{--<a href="javascript:void(0);" _id="{{$orderlist->_id}}" awb="{{$orderlist->awb}}" class=" cancel badge bg-danger btn-sm ml-1">Cancel</a>--}}
                            @endif
                            @endif
                            @if(empty($orderlist->awb) )
                            @if($orderlist->courier_status != 'success' && $orderlist->courier_status != "processing" )
                            <a href="{{url('staff/b2border/'.$orderlist->_id)}}/edit" class="btn btn-info btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Edit"><i class="far fa-edit"></i></a>
                            @endif
                            @endif
                            <!-- <a href="{{url('staff/b2border-view/'.$orderlist->_id)}}" class="btn btn-info btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="View"><i class="far fa-eye"></i></a> -->
                            @php $url = !empty($orderlist->invoices[0]['invoice_attachment'])?$orderlist->invoices[0]['invoice_attachment']:url('staff/b2b-challen/'.$orderlist->_id)@endphp
                            <a href="{{$url}}" class="btn btn-primary btn-sm ml-1" target="_blank" data-toggle="tooltip" data-placement="right" title="Delivery Challan"><i class="fas fa-download"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $orderlists->appends($_GET)->links()}}
        </div>
    </div>

    <form class="bulk-form" id="bulk-form" method="POST" action="{{URL::to('/staff/b2border-bulk-label')}}">
        <input type="hidden" name="label_id" id="input_label_id">
        <input name="_token" type="hidden" value="{{ csrf_token() }}" />
    </form>
</section>


@push('modal')
<!-- The Modal -->
<div class="modal " id="trackhistory-b2bmodal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Tracking History</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                Modal body..
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
@endpush

@push('custom-script')
<script>
    $(function() {
        $('body').on('click', '.track-b2b-history', function() {
            var _id = $(this).closest('tr').attr('order-id');
            console.log('_id ', _id);
            if (_id != '') {
                $.ajax({
                    type: 'GET',
                    url: "{{url('trackb2bhistory')}}",
                    data: {
                        id: _id
                    },
                    dataType: 'json',
                    success: function(res) {
                        console.log(res);
                        if (res.status) {
                            $('#trackhistory-b2bmodal').find('.modal-body').html(res.data);
                        } else {
                            $('#trackhistory-b2bmodal').find('.modal-body').html(res.msg);
                        }
                        $('#trackhistory-b2bmodal').modal('show');
                    }
                });
            }
        });
    });


    $(document).on('click', '.track', function() {

        let _id = $(this).attr('_id');
        let url = "{{url('staff/track-b2b-shipment/')}}/" + _id;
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
                console.log(res);
                selector.html('<i class="fas fa-map-marker-alt"></i>').removeAttr('disabled');
                /*Start Status message*/
                if (res.status || !res.status) {
                    alertMsg(res.status, res.msg, 2000, '', 'msg1');
                }
                /*End Status message*/
            }
        })
    });


    $(document).on('click', '.delhiveryTrack', function() {
        let _id = $(this).attr('_id');
        var awb = $(this).attr('awb');
        var _this = $(this);
        // console.log(awb);
        $.ajax({
            url: "{{url('staff/b2b-shipment-track')}}/" + _id,
            method: 'GET',
            data: {
                'awb': awb // Use the variable 'awb' instead of "awb"
            },
            dataType: 'JSON',
            success: function(res) {
                console.log(res);
                if (res.status == 'success' || res.status == 'error') {
                    if (res.status == 'success') {
                        _this.closest('tr').find('.del-status').html(`<span class="badge bg-success">${res.data}</span>`)
                    }
                    Swal.fire(
                        `${res.status}!`,
                        res.msg,
                        `${res.status}`,
                    )
                }
            }
        });
    });
</script>

@endpush
@endsection