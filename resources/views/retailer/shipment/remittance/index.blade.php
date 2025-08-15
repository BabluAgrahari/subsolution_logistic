@extends('retailer.layouts.app')
@section('content')

<section class="content py-2">

    <div class="card">
        <div class="card-header">

            <div class="row">
                <div class="col-md-11">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link status {{empty($type)?'active':''}}" type="" href="{{url('retailer/remittance')}}">UP-Comming</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($type) && $type=='completed'?'active':''}}" type="pending" href="{{url('retailer/remittance?type=completed')}}">Completed Remittance</a>
                        </li>
                    </ul>
                </div>
                <div class="card-tools col-md-1">
                    <!-- <a href="{{url('retailer/b2c-remittance')}}" class="btn btn-sm btn-warning"><i class="fas fa-hand-point-left"></i>&nbsp;Back</a> -->
                </div>
            </div>
        </div>

        <div class="card-body">

            <div id="msg1"></div>
            <div class="table-responsive">
                <table class="data-table table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Remittance Id</th>
                            <th>Amount</th>
                            <th>Shipment</th>
                            <!-- <th>Generated Date</th> -->
                            @if($type=='completed')
                            <!-- <th>Completed Date</th> -->
                            <th>Bank Name</th>
                            <th>Transaction ID</th>
                            <!-- <th>Remarks</th> -->
                            @endif
                            <th>Payment Date</th>
                            <th>Status</th>
                            <!-- <th>Total Amount</th> -->
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($records as $key=>$record)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$record->remittance_id??''}}</td>
                            <td>{!!mSign($record->amount)!!}</td>
                            <td>{{count($record->shipment_ids??array())}}</td>
                            <!-- <td>{{$record->trans_id}}</td> -->

                            <!-- <td>{{$record->remark}}</td> -->
                            <!-- <td>{{$record->dFormat($record->created)}}</td> -->
                            @if($type=='completed')
                            <!-- <td>
                                {{$record->dFormat($record->updated)}}
                            </td> -->
                            <td>{{ucwords($record->bank_name)}}
                                @if(!empty($record->account_no))
                                <br><small><b>Acc No. :</b>{{$record->account_no}}</small>
                                @endif
                            </td>
                            <td><a href="#" title="{{$record->remark}}" data-toggle="tooltip" data-placement="bottom">{{$record->transaction_id}}</a></td>
                           
                            @endif
                            <th>{{!empty($record->payment_date)?date('d-m-Y',$record->payment_date):''}}</th>
                            <td>@if($record->status=='pending')
                                <span class="badge bg-danger">{{strtoupper('UP-Comming')}}</span>
                                @elseif($record->status=='completed')
                                <span class="badge bg-success">{{strtoupper('Completed')}}</span>
                                @endif
                            </td>
                            <td>
                                <a href="javascript:void(0);" _id="{{$record->_id}}" name="{{$record->Outlet->outlet_name??''}}" class="btn btn-sm btn-success view" data-toggle="tooltip" data-placement="bottom" title="view Shipment"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>
@push('modal')
<div class="modal fade" id="billModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Shipment List <b id="retailerName"></b></h6>
                <button type="button" class="close" onclick="javascript:window.location.reload()" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>AWB</th>
                                <th>Delivery Date</th>
                                <th>Total Weight</th>
                                <th>COD Amount</th>
                                <th>Courier</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="billBody">

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
            </div>
        </div>
    </div>
</div>
@endpush

@push('custom-script')
<script>
    $(document).ready(function() {

        $(document).on('click', '.view', function() {

            let id = $(this).attr('_id');
            let url = '{{url("retailer/remittance-shipment")}}/' + id;
            var name = $(this).attr('name');
            let selector = $(this);
            $.ajax({
                url: url,
                type: "GET",
                dataType: 'JSON',
                beforeSend: function() {
                    selector.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                },
                success: function(res) {

                    selector.html('<i class="fas fa-eye"></i>').removeAttr('disabled');

                    $('#billBody').html(res.html);
                    $('#retailerName').html(`&nbsp;[${name}]`);
                    $('#billModal').modal('show');
                }
            })
        });


    })
</script>

@endpush

@endsection