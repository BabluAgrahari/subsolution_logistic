@extends(layout())

@section('content')



<style>

    .card-tools-flex-use {

        display: flex;

        margin-left: 200px;

    }



    @media only screen and (max-width: 600px) {

        .card-tools-flex-use {

            display: grid;

            gap: 3px;

            margin-left: 0px;

        }

    }

</style>



<section class="content py-2">



    <div class="card">

        <div class="card-header row">

            <div class="col-md-5">

                <h3 class="card-title">Shipment Lists</h3>

            </div>

            <div class="col-md-7 text-right">

                <!-- <a href="javascript:void(0);" id="NDR">.</a> -->

                @if(Auth::user()->role=='retailer')

                <a href="javascript:void(0);" class="btn btn-success btn-sm bulk-import-btn"><i class="fa-solid fa-cloud-arrow-up"></i>&nbsp;Bulk Import</a>

                @endif



                @if(!empty($filter['courier']) && !in_array($filter['courier'],config('global.skipCourier')))

                <a href="javascript:void(0);" class="btn btn-success btn-sm bulk-label-btn disabled"><i class="fas fa-tags"></i>&nbsp;Bulk Label</a>

                @endif



                <a href="javascript:void(0);" class="manifestGen btn btn-sm btn-success disabled" id="" data-toggle="tooltip" data-placement="right" title="Manifest Generate"><i class="far fa-file-alt"></i>&nbsp;Manifest</a>

                @if(Auth::user()->role=='retailer')

                <a href="{{ url('retailer/shipment/create') }}"><button class="btn btn-success btn-sm"><i class="fa fa-plus"></i>&nbsp;Shipment</button></a>

                @endif

                <!-- <a href="javascript:void(0);" id="import"><button class="btn btn-success btn-sm ml-2 "><i class="fas fa-file-import"></i>&nbsp;Import</button></a> -->

                <a href="{{ url('retailer/shipment-export') }}{{ !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '' }}" id="export"><button class="btn btn-success btn-sm ml-1 "><i class="fas fa-cloud-download-alt"></i>&nbsp;Export</button></a>

                @if (array_filter($filter))

                <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>

                @else

                <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>

                @endif

            </div>

        </div>

        <div class="card-header">

            <div class="row">

                <div class="col-md-9">

                    <ul class="nav nav-pills">

                        <li class="nav-item">

                            <a class="nav-link status {{ empty($status) ? 'active' : '' }}" type="" href="{{ url('retailer/shipment') }}">All</a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link status {{ !empty($status) && $status == 'pending' ? 'active' : '' }}" type="pending" href="{{ url('retailer/shipment?status=pending') }}">Pending</a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link status {{ !empty($status) && $status == 'shipped' ? 'active' : '' }}" type="shipped" href="{{ url('retailer/shipment?status=shipped') }}">Shipped</a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link status {{ !empty($status) && $status == 'in_transit' ? 'active' : '' }}" type="in transit" href="{{ url('retailer/shipment?status=in_transit') }}">In Transit</a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link status {{ !empty($status) && $status == 'ofd' ? 'active' : '' }}" type="delivered" href="{{ url('retailer/shipment?status=ofd') }}">OFD</a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link status {{ !empty($status) && $status == 'delivered' ? 'active' : '' }}" type="delivered" href="{{ url('retailer/shipment?status=delivered') }}">Delivered</a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link status {{ !empty($status) && $status == 'rto' ? 'active' : '' }}" type="rto" href="{{ url('retailer/shipment?status=rto') }}">RTO</a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link status {{ !empty($status) && $status == 'rto_delivered' ? 'active' : '' }}" type="rto_delivered" href="{{ url('retailer/shipment?status=rto_delivered') }}">RTO

                                Delivered</a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link status {{ !empty($status) && $status == 'draft' ? 'active' : '' }}" type="rto_de" href="{{ url('retailer/shipment?status=draft') }}">Cancelled</a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link status {{ !empty($status) && $status == 'ndr' ? 'active' : '' }}" type="rto_de" href="{{ url('retailer/shipment?status=ndr') }}">NDR</a>

                        </li>

                    </ul>

                </div>

                <div class="col-md-3 text-right">

                    <!-- <div id="bluckAssignBlock" class="mr-1" style="pointer-events:none !important;">

                               <button class="btn btn-sm btn-success" aria-haspopup="true" id="bluckAssignBtn" disabled>

                              <i class="fas fa-radiation-alt"></i>&nbsp;Bulk Label

                              </button>

                           </div> -->

                </div>

            </div>

        </div>

        <?php //pr($addresses->toArray()); 

        ?>

        <div class="row pl-2 pr-2 ml-2" id="filter" <?= !array_filter($filter) ? "style='display:none'" : '' ?>>

            <div class="col-md-12 ml-auto">

                <form action="{{ url('retailer/shipment') }}">

                    <div class="form-row">

                        <div class="form-group col-md-2">

                            <label>Daterange</label>

                            {!! daterange($filter) !!}

                        </div>

                        <div class="form-group col-md-2">

                            <label>Delivery Date</label>

                            <input type="date" class="form-control form-control-sm" placeholder="" value="<?= !empty($filter['d_date']) ? $filter['d_date'] : '' ?>" name="d_date" />

                        </div>



                        @if(!Auth::user()->isFranchisee() && !Auth::user()->isRetailer() && !Auth::user()->isStaff())

                        <div class="form-group col-md-2">

                            <label>Franchisee</label>

                            <select class="form-control form-control-sm select2" name="franchisee_id" style="width:100%">

                                <option value="" selected>All</option>

                                @foreach($franchisee as $franchie)

                                <option value="{{$franchie->_id}}" {{!empty($filter['franchisee_id']) && $franchie->_id == $filter['franchisee_id']?'selected':''}}>{{$franchie->franchisee_name}}</option>

                                @endforeach

                            </select>

                        </div>

                        @endif



                        @if(Auth::user()->isAdmin() || Auth::user()->isStaff() || Auth::user()->isSupperAdmin()||Auth::user()->isFranchisee())

                        <div class="form-group col-md-2">

                            <label>Retailer</label>

                            <select class="form-control form-control-sm select2" name="outlet_id" style="width:100%">

                                <option value="" selected>All</option>

                                @foreach($outlets as $outlet)

                                <option value="{{$outlet->_id}}" {{!empty($filter['outlet_id']) && $outlet->_id == $filter['outlet_id']?'selected':''}}>{{$outlet->outlet_name}}</option>

                                @endforeach

                            </select>

                        </div>

                        @endif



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



                        <div class="form-group col-md-2">

                            <label>Payment Mode</label>

                            <select class="form-control form-control-sm" name="payment_mode" style="width:100%">

                                <option value="" selected>All</option>

                                <option value="cod" {{!empty($filter['payment_mode']) && 'cod'== $filter['payment_mode']?'selected':''}}>COD</option>

                                <option value="prepaid" {{!empty($filter['payment_mode']) && 'prepaid'== $filter['payment_mode']?'selected':''}}>Prepaid</option>

                            </select>

                        </div>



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



                        <div class="form-group mt-4">

                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>

                            <a href="{{ url('retailer/shipment') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <div class="card-body ">

            <div id="msg1"></div>

            <div class="table-responsive">

                <table class="table table-sm table-hover">

                    <thead>

                        <tr>

                            <th> <input type="checkbox" class="" id="checkAll" name="all"></th>

                            <th>#</th>

                            @if(Auth::user()->isAdmin()|| Auth::user()->isStaff() || Auth::user()->isSupperAdmin()|| Auth::user()->isFranchisee())

                            <th>Outlet</th>

                            @endif

                            <th style="width: 130px;">Ref No</th>

                            <th>AWB 123</th>

                            <th>Receiver Name</th>

                            <th>Delivery Date</th>

                            <!-- <th>Total Weight</th> -->

                            <th>Charges</th>

                            @if ($status == 'ndr')

                            <th>NDR Reason</th>

                            <th>NDR Action</th>

                            @else

                            <th>Courier</th>

                            @endif

                            <!-- <th>Status</th> -->

                            <th>Action</th>

                        </tr>

                    </thead>



                    <tbody>

                        @foreach ($orderlists as $keys => $orderlist)

                        <tr order-id="{{ $orderlist->_id }}">

                            <td><input type="checkbox" name="orderlist_id[]" class="checkbox" value="{{ $orderlist->_id }}" /></td>

                            <td>{{ ++$keys }}</td>

                            @if(Auth::user()->isAdmin()|| Auth::user()->isStaff() || Auth::user()->isSupperAdmin()|| Auth::user()->isFranchisee())

                            <td>{{$orderlist->outlet->outlet_name??''}}

                                @if(Auth::user()->isAdmin()|| Auth::user()->isStaff() || Auth::user()->isSupperAdmin())

                                <br>

                                <small>{{$orderlist->Franchisee->franchisee_name??''}}</small>

                                @endif

                            </td>

                            @endif

                            <td><a href="{{ url('retailer/shipment-view/' . $orderlist->_id) }}" data-toggle="tooltip" title="{{ $orderlist->box_remarks }}">{{ $orderlist->ref_no }}</a>

                                <br>

                                <span><small>{{ $orderlist->product_description ?? '' }}</small></span>

                                @if(!empty($orderlist->external_shipment))

                                <br>

                                <small><span class="badge  badge-pill badge-outline badge-danger p-1">External Ship</span></small>

                                @endif

                                @if(!empty($orderlist->source) && $orderlist->source=='shopify')

                                <br>

                                <i class="text-info fa-brands fa-shopify"></i>&nbsp;#{{$orderlist->source_order_no}}

                                @endif

                            </td>

                            <td>

                                <a href="javascript:void(0);" _id="{{$orderlist->_id}}" awb="{{$orderlist->awb}}" class="track-history text-primary" data-toggle="tooltip" data-placement="right" title="Tracking History">{{ $orderlist->awb }}</a>

                                <br>

                                <small><span>{{ $orderlist->dFormat($orderlist->created) }}</span></small>

                                </br>

                                @if(!empty($orderlist->lrn))

                                <small><a href="javascript:void(0);" _id="{{$orderlist->_id}}" awb="{{$orderlist->awb}}" class="track-history" data-toggle="tooltip" data-placement="right" title="Tracking History"><b>LRN- {{$orderlist->lrn}}</b></a>

                                </small>@endif



                            </td>

                            <td>{{ $orderlist->delivery['name'] ?? '' }}<br>

                                <span class="text-primary"><i class="fas fa-phone-alt"></i>&nbsp;{{ $orderlist->delivery['phone'] ?? '' }}<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $orderlist->delivery['alternate_phone'] ?? '' }}</span>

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



                                @if(!empty($orderlist->cod_to_prepaid))

                                <small><b><span class="badge badge-warning">COD to PREPAID</span></b></small>

                                <br>

                                <small><b>Cod Amount-<span class="">{!! mSign($orderlist->cod_prepaid_amount) !!}</span></b></small>

                                @endif



                            </td>

                            <!-- <td></td> -->

                            <td>

                                @if (!empty($orderlist->all_charges) && (!empty($orderlist->lrn) || !empty($orderlist->awb)))

                                <a href="javascript:void(0);" _id="{{ $orderlist->_id }}" class="text-dark charge">

                                    <b>{!! mSign($orderlist->all_charges['total_charges']??0) !!}</b>

                                </a><br />

                                @endif

                                <a>{{ $orderlist->final_weight > $orderlist->minimum_weight ? $orderlist->final_weight : $orderlist->minimum_weight }}KG</a>

                            </td>

                            @if ($status == 'ndr')

                            <td>{{ $orderlist->message ?? '' }}</td>

                            @endif

                            <td>

                                <?php $msg = $orderlist->message; ?>

                                @if (!empty($orderlist->courier))



                                @if($orderlist->courier=='parcelx')

                                <div class="text-center">

                                    <span class="text-danger" data-toggle="tooltip" data-placement="right" title="{{ 'Air' }}">{!! $orderlist->express_type=='air'?'<i class="fa-solid fa-plane-departure"></i>':'' !!}</span>

                                    <span class="text-success" data-toggle="tooltip" data-placement="right" title="{{ 'Surface' }}">{!! $orderlist->express_type=='surface'?'<i class="fa-solid fa-truck-arrow-right"></i>':'' !!}</span>

                                </div>

                                <small class="text-primary">

                                    <b>{{ ucwords(str_replace('_', ' ', $orderlist->ship_courier)) }}</b>

                                </small>

                                @else

                                <small class="text-primary"><b>{{ ucwords(str_replace('_', ' ', str_replace('in_targos','int_',$orderlist->courier))) }}</b>

                                    @if(!empty($orderlist->sub_courier))

                                    <span class="badge badge-danger">{{ucwords($orderlist->sub_courier)}}</span>

                                    @endif

                                </small>

                                @endif

                                </br>



                                @if ((!empty($orderlist->upl_id) || $orderlist->status == 'ndr') && $orderlist->status == 'ndr')

                                <span class="badge bg-warning">{{ ucwords($orderlist->ndr_request['action'] ?? '') }}</span><br>

                                {!! !empty($orderlist->ndr_request['date']) ? ' <small><b>Date:</b>' . $orderlist->ndr_request['date'] . '</small><br>': '' !!}

                                {!! !empty($orderlist->ndr_request['name'])

                                ? ' <small><b>Name:</b>' . $orderlist->ndr_request['name'] . '</small><br>'

                                : '' !!}

                                {!! !empty($orderlist->ndr_request['phone'])

                                ? ' <small><b>Phone:</b>' . $orderlist->ndr_request['phone'] . '</small><br>'

                                : '' !!}

                                {!! !empty($orderlist->ndr_request['add'])

                                ? ' <small><b>Address:</b>' . $orderlist->ndr_request['add'] . '</small>'

                                : '' !!}

                                @else

                                @if ($orderlist->courier_status == 'new')

                                <span class="badge bg-primary" data-toggle="tooltip" data-placement="right" title="{{ $msg }}">{{ ucwords(str_replace('_',' ',$orderlist->courier_status)) }}</span>

                                @elseif ($orderlist->courier_status == 'fail' || $orderlist->courier_status == 'cancelled')

                                <span class="badge bg-danger" data-toggle="tooltip" data-placement="right" title="{{ $msg }}">{{ ucwords(str_replace('_',' ',$orderlist->courier_status)) }}</span>

                                @elseif (strtolower($orderlist->courier_status) == 'delivered' || $orderlist->courier_status == 'success')

                                <span class="badge bg-success" data-toggle="tooltip" data-placement="right" title="{{ $msg }}">{{ ucwords(str_replace('_',' ',$orderlist->courier_status)) }}</span>

                                @elseif (!empty($orderlist->courier_status))

                                <span class="badge bg-success" data-toggle="tooltip" data-placement="right" title="{!! $msg??'' !!}">{{ ucwords(str_replace('_',' ',$orderlist->courier_status??'')) }}</span>

                                @endif

                                @endif

                                @else
                                 <span class="badge bg-danger" data-toggle="tooltip" data-placement="right" title="{!! $msg??'' !!}">{{ ucwords(str_replace('_',' ',$orderlist->courier_status??'')) }}</span>
                                @endif

                                @if(!empty($orderlist->pickup_req_id))

                                <br>

                                <small>PKUP- <b>{{$orderlist->pickup_req_id}}</b></small>

                                @endif

                                @if(!empty($orderlist->response['GenerateWayBillResult']['CCRCRDREF']))

                                <br>

                                <small>Ref No- <b>{{$orderlist->response['GenerateWayBillResult']['CCRCRDREF']}}</b></small>

                                @endif

                            </td>



                            <td>

                                @if($orderlist->courier_status=='processing' && !empty($orderlist->job_id))

                                <a href="javascript:void(0);" _id="{{$orderlist->_id}}" job_id="{{$orderlist->job_id}}" class="ml-1 getStatus btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Get Status"><i class="far fa-check-circle"></i></a>

                                @endif



                                @if ($orderlist->status == 'ndr')

                                <a href="javascript:void(0);" awb="{{ $orderlist->awb }}" class="ml-1 ndr btn btn-sm btn-primary" data-toggle="tooltip" data-placement="right" title="Action"><small>NDR</small></a>

                                @endif



                                @if ((empty($orderlist->awb) || in_array($orderlist->status, ['failed', 'cancelled'])) && empty($orderlist->job_id))

                                <a href="javascript:void(0);" _id="{{ $orderlist->_id }}" class="ml-1 shipOrder ship btn btn-sm btn-primary" data-toggle="tooltip" data-placement="right" title="Ship"><i class="fas fa-shipping-fast"></i></a>

                                @if(Auth::user()->role=='admin' || Auth::user()->isSupperAdmin() || Auth::user()->isFranchisee())

                                <a href="javascript:void(0);" _id="{{$orderlist->_id}}" class="updateAwb btn btn-info btn-sm" data-toggle="tooltip" data-placement="right" title="Update AWB/LRN"><i class="fa-solid fa-pen-nib"></i></a>

                                @endif

                                @endif

                                {{-- @if(in_array($orderlist->status, ['failed', 'cancelled']))--}}

                                <a href="{{url('retailer/clone-shipment')}}/{{$orderlist->_id}}" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="right" title="Clone Shipment"><i class="fa-solid fa-clone"></i></a>

                                {{-- @endif--}}



                                @if (!empty($orderlist->awb) && $orderlist->status != 'cancelled')

                                <a href="javascript:void(0);" _id="{{ $orderlist->_id }}" awb="{{ $orderlist->awb }}" class="delhiveryTrack btn btn-warning btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Track Shipment"><i class="fas fa-truck-pickup"></i></a>

                                @endif



                                @if (!empty($orderlist->awb) && !in_array($orderlist->status, ['ndr', 'cancelled']))



                                <?php $label_url = url('retailer/shipment-label?shipment_id=' . $orderlist->_id . '&courier=' . $orderlist->courier); ?>

                                @if ((!empty($orderlist->sticker_url) || !empty($orderlist->label_url)) && in_array($orderlist->courier,config('global.eshipz')))

                                <?php $label_url = !empty($orderlist->sticker_url) ? $orderlist->sticker_url : $orderlist->label_url; ?>

                                @endif

                                <a href="{{$label_url}}" class="btn btn-primary btn-sm ml-1" target="_blank" data-toggle="tooltip" data-placement="right" title="Genrate Label"><i class="fas fa-file-invoice"></i></a>

                                @endif



                                @if($orderlist->status=='delivered' && !empty($orderlist->lrn))

                                <?php $url = !empty($orderlist->pod_url) ? $orderlist->pod_url : 'javascript:void(0);'; ?>

                                <a href="{{$url}}" class="btn btn-success btn-sm ml-1 {{empty($orderlist->pod_url)?'downloadPOD':''}}" lrn="{{$orderlist->lrn}}" data-toggle="tooltip" data-placement="right" title="Download POD"><i class="fas fa-file-powerpoint"></i></a>

                                @endif



                                @if (empty($orderlist->awb))

                                <a href="{{ url('retailer/shipment/' . $orderlist->_id) }}/edit" class="btn btn-primary btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Edit"><i class="far fa-edit"></i></a>

                                @endif



                                @php $url = !empty($orderlist->invoices[0]['invoice_attachment'])?$orderlist->invoices[0]['invoice_attachment']:url('retailer/challen/'.$orderlist->_id)@endphp

                                <a href="{{ $url }}" class="btn btn-primary btn-sm ml-1" target="_blank" data-toggle="tooltip" data-placement="right" title="Delivery Challan"><i class="fas fa-download"></i></a>



                                <?php  $courierStatus = strtolower(str_replace(' ','_',$orderlist->courier_status));?>
                                @if((in_array($orderlist->status,['accepted','shipped','pending','other']) || $courierStatus=='not_picked') && (Auth::user()->isSupperAdmin() || Auth::user()->isAdmin() || Auth::user()->isRetailer()))

                                <a href="javascript:void(0);" _id="{{$orderlist->_id}}" class="cancel btn btn-danger btn-sm" data-toggle="tooltip" data-placement="right" title="Cancel Shipment"><i class="fas fa-times"></i></a>

                                @endif





                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{ $orderlists->appends($_GET)->links() }}

        </div>

    </div>



    @if(!empty($filter['courier']) && !in_array($filter['courier'],config('global.skipCourier')))

    <form class="bulk-form" id="bulk-form" method="POST" action="{{ URL::to('/retailer/bulk-shipment-label') }}" target="_blank">

        <input type="hidden" name="shipment_id" id="input_label_id">

        <input name="_token" type="hidden" value="{{ csrf_token() }}" />

        <input type="hidden" name="courier" value="{{ $filter['courier']??'' }}" />

    </form>

    @endif



    <form class="bulk-form" id="bulkManifest" method="POST" action="{{ url('/retailer/manifest') }}" target="_blank">

        <input type="hidden" name="shipment_ids" id="manifest_id_input">

        <input name="_token" type="hidden" value="{{ csrf_token() }}" />

    </form>



</section>

@push('modal')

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





@endpush



@push('custom-script')

<script>

    $(document).ready(function() {

        $('.select2').select2();

        $(document).on('click', '.manifestGen', function() {

            var ids = [];

            $(".table input[type=checkbox]:checked").each(function(i) {

                if ($(this).val() != 'on')

                    ids.push($(this).val());

            });

            $('#manifest_id_input').val(ids);

            $('#bulkManifest').trigger('submit');

        })



        $(document).on('click', '.bulk-label-btn', function() {

            var ids = [];

            $(".table input[type=checkbox]:checked").each(function(i) {

                if ($(this).val() != 'on')

                    ids.push($(this).val());

            });

            $('#input_label_id').val(ids);

            $('#bulk-form').trigger('submit');

        })



        /*start bulk Approve transaction*/

        $(document).on('click', '#checkAll', function() {

            $('.table input:checkbox').prop('checked', this.checked);

            if ($(".table input[type=checkbox]:checked").length > 1) {

                $('#bluckAssignBtn').prop('disabled', false);

                $('#bluckAssignBlock').removeAttr('style');

                $('.manifestGen,.bulk-label-btn').removeClass('disabled');

            } else {

                $('#bluckAssignBtn').prop('disabled', true);

                $('#bluckAssignBlock').css({

                    'pointer-events': 'none !important;'

                });

                $('.manifestGen,.bulk-label-btn').addClass('disabled');

            }

        });



        $(document).on('click', '.checkbox', function() {

            if ($(".table input[type=checkbox]:checked").length > 0) {

                $('#bluckAssignBtn').prop('disabled', false);

                $('#bluckAssignBlock').removeAttr('style');

                $('.manifestGen,.bulk-label-btn').removeClass('disabled');

            } else {

                $('#bluckAssignBtn').prop('disabled', true);

                $('#bluckAssignBlock').css({

                    'pointer-events': 'none !important;'

                });

                $('.manifestGen,.bulk-label-btn').addClass('disabled');

            }

        });



        $(document).on('click', '#bluckAssignBtn', function() {



            var ids = [];

            $(".table input[type=checkbox]:checked").each(function(i) {

                if ($(this).val() != 'on')

                    ids.push($(this).val());

            });

            window.open(

                "{{ url('retailer/shipment-label') }}/" + ids,

                '_blank' // <- This is what makes it open in a new window.

            );

        })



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







        $(document).on('click', '.downloadPOD', function() {

            let lrn = $(this).attr('lrn');

            let url = "{{url('retailer/download-pod')}}/" + lrn;

            var selector = $(this);

            $.ajax({

                url: url,

                type: 'GET',

                dataType: 'JSON',

                beforeSend: function() {

                    selector.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).addClass('disabled');

                },

                success: function(res) {

                    selector.html(`<i class="fas fa-file-powerpoint"></i>`).removeClass('disabled');

                    if (res.status) {

                        const link = document.createElement('a');

                        link.href = res.url; // The file URL you want to download

                        link.download = ''; // Optionally specify a filename

                        document.body.appendChild(link);

                        link.click();

                        document.body.removeChild(link);

                    }

                    if (!res.status) {

                        Swal.fire(

                            `${res.status?'Success':'Error'}`,

                            res.msg,

                            `${res.status?'success':'error'}`,

                        )

                    }

                }

            })

        })



        $(document).on('click', '.track', function() {



            let _id = $(this).attr('_id');

            let url = "{{ url('retailer/track-shipment/') }}/" + _id;

            let selector = $(this);

            $.ajax({

                url: url,

                type: "GET",

                dataType: 'JSON',

                beforeSend: function() {

                    selector.html(

                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`

                    ).addClass('disabled');

                },

                success: function(res) {

                    selector.html('<i class="fas fa-map-marker-alt"></i>').removeClass(

                        'disabled');

                    /*Start Status message*/

                    if (res.status || !res.status) {

                        alertMsg(res.status, res.msg, 2000, '', 'msg1');

                    }

                    /*End Status message*/

                }

            })

        });





    });

    var all_checked_arr = [];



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

                    }, 2000);

                }

            }

        });

    });



    $(document).on('click', '.cancel', function() {

        let _id = $(this).attr('_id');

        var _this = $(this);

        if (confirm('Are you sure you want to cancel Shipment')) {

            $.ajax({

                url: "{{url('retailer/shipment-cancel')}}/" + _id,

                method: 'GET',

                dataType: 'JSON',

                beforeSend: function() {

                    _this.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).addClass('disabled');

                },

                success: function(res) {

                    _this.html(`<i class="fas fa-truck-pickup"></i>`).removeClass('disabled');

                    Swal.fire(

                        `${res.status}!`,

                        res.msg,

                        `${res.status}`,

                    ).then(function() {

                        location.reload();

                    })

                }

            });

        }

    })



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

@include('retailer.shipment.ship')

@include('retailer.shipment.import')

@include('retailer.shipment.charge')

@include('retailer.shipment.NDRModal')

@include('retailer.shipment.manualAwbUpdate')

@include('retailer.shipment.bulk_import')

@endsection