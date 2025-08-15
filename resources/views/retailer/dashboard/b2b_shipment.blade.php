<section class="content py-2">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">B2B Shipment</h3>
            <div class="card-tools">
                <a href="{{ url('retailer/b2b-shipment/create') }}"><button class="btn btn-success btn-sm"><i class="fa fa-plus"></i>&nbsp;Shipment</button></a>
            </div>
        </div>

        <div class="card-body table-responsive">
            <div id="msg1"></div>
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ref No</th>
                        <th>Receiver Name</th>
                        <th>Booking Date</th>
                        <th>Total Weight</th>
                        <th>Courier</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($lists as $keys => $orderlist)
                    <tr order-id="{{$orderlist->_id}}">
                        <td>{{++$keys}}</td>
                        <td><a href="{{url('retailer/b2b-shipment-view/'.$orderlist->_id)}}" target="_blank" data-toggle="tooltip" title="{{$orderlist->box_remarks}}">{{$orderlist->ref_no}}</a></td>
                        <td>{{$orderlist->delivery['name'] ?? ''  }}</td>
                        <td>
                            <span>{{date('d-m-Y',$orderlist->created)}}</span></br>
                            <span class="text-primary">{{$orderlist->cod}}</span>
                            @if(!empty($orderlist->cod == "cod"))
                            <span class="text-primary">:{!!mSign($orderlist->cod_amount) !!}</span>
                            @endif
                        </td>
                        <td>{{$orderlist->parcel_weight}}</td>

                        <td>
                            <?php $msg = $orderlist->message; ?>
                            @if (!empty($orderlist->courier))
                            <small class="text-primary"><b>{{$orderlist->courier}}</b></small></br>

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
                        </td>
                        <td>
                            @if (empty($orderlist->awb) && (empty($orderlist->courier_status) || in_array($orderlist->courier_status, ['failed', 'cancelled'])))
                            <a href="javascript:void(0);" _id="{{$orderlist->_id}}" class="ml-1 shiporder ship btn btn-sm btn-primary" data-toggle="tooltip" data-placement="right" title="Ship Order"><i class="fas fa-shipping-fast"></i></a>
                            @endif
                            @if(empty($orderlist->awb) )
                            <a href="{{url('retailer/b2b-shipment/'.$orderlist->_id)}}/edit" class="btn btn-info btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Edit"><i class="far fa-edit"></i></a>
                            @endif
                            @php $url = !empty($orderlist->invoices[0]['invoice_attachment'])?$orderlist->invoices[0]['invoice_attachment']:url('retailer/b2c-challen/'.$orderlist->_id)@endphp
                            <a href="{{$url}}" class="btn btn-primary btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Delivery Challan"><i class="fas fa-download"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>

@push('custom-script')

@endpush
@include('retailer.shipment.ship')