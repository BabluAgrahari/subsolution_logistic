@extends(layout())
@section('content')

<section class="content py-2">

    <div class="card">
        @if ($message = Session::get('error'))
        <div class="alert alert-danger"> {!! $message !!}</div>
        @endif
        <div class="card-header">
            <div class="row">
                <!-- <div class="col-md-10">
                    <h3 class="card-title">Bill History</h3>
                </div> -->
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link status active" href="{{url('admin/bill-history')}}">Bill History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link status" href="{{url('admin/payment-history')}}">Payment History</a>
                    </li>
                </ul>
                <div class="col-md-9 text-right">
                    @if(!empty($filter))
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                    @endif

                </div>
            </div>
        </div>
        <div class="row pl-2 pr-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
            <div class="col-md-12 ml-auto">
                <form action="{{ url('admin/bill-history') }}">
                    <div class="form-row">
                        <div class="form-group col-md-2">
                            <label>Outlet Name</label>
                            <select class="form-control-sm form-control" name="outlet_id">
                                <option value="">All</option>
                                @foreach($outlets as $outlet)
                                <option value="{{$outlet->_id}}" {{ (!empty($filter['outlet_id']) && $filter['outlet_id'] == $outlet->_id)?"selected":""}}>{{ ucwords($outlet->outlet_name)}}</option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                            <a href="{{ url('admin/bill-history') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body">


            <div id="msg1"></div>
            <div class="table-responsive">
                <table class="data-table table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Bill No.</th>
                            <th>Bill Date</th>
                            <th>Generate Date</th>
                            <th>Modified Date</th>
                            <th>Shipments</th>
                            <th>Bill Amount</th>
                            <th>Payment Status</th>
                            <!-- <th>Recv-Amt</th> -->
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($lists as $key=>$list)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>
                                <a href="javascript:void(0);" class="updateBillData" type="billNo" _id="{{ $list->_id }}">{{$list->bill_no??''}}</a>
                                <div class="input-group inputH d-none" id="billNo-{{ $list->_id}}">
                                    <input type="number" class="form-control form-control-sm" value="{{ $list->bill_no }}">
                                    <div class="input-group-append">
                                        <a href="javascript:void(0);" _id="{{ $list->_id }}" _val="billNo" class="actionField input-group-text" title="Update Bill No."><i class="fas fa-check"></i></a>
                                    </div>
                                </div>

                                <br /><small>{{$list->Outlet->outlet_name??''}}</small>
                            </td>
                            <td>
                                <?php $date = !empty($list->bill_date)?$list->bill_date:$list->created;?>
                                <a href="javascript:void(0);" class="updateBillData text-dark" type="billDate" _id="{{ $list->_id }}"> {{$list->dFormat($date)}}</a>

                                <div class="input-group inputH d-none" id="billDate-{{ $list->_id}}">
                                    <input type="date" class="form-control form-control-sm" value="{{ date('Y-m-d',$date) }}">
                                    <div class="input-group-append">
                                        <a href="javascript:void(0);" _id="{{ $list->_id }}" _val="billDate" class="actionField input-group-text" title="Update Bill No."><i class="fas fa-check"></i></a>
                                    </div>
                                </div>

                            </td>
                            <td>{{$list->dFormat($list->created)}}</td>
                            <td>@if($list->created !=$list->updated)
                                {{$list->dFormat($list->updated)}}
                                @endif
                            </td>
                            <td>{{count($list->shipment_ids??array())}}</td>
                            <td>{!! mSign($list->bill_amount)!!}</td>
                            <td>
                                @if($list->payment_status=='partially_completed')
                                <span class="badge bg-success" data-toggle="tooltip" data-placement="right" title="{{$list->payment_comment}}">{{ucwords(str_replace('_',' ',$list->payment_status))}}</span>
                                @elseif($list->payment_status=='completed')
                                <span class="badge bg-success" data-toggle="tooltip" data-placement="right" title="{{$list->payment_comment}}">{{ucwords(str_replace('_',' ',$list->payment_status))}}</span>
                                @else
                                <span class="badge bg-danger">Pending</span>
                                @endif
                                <br>
                                <small>{{$list->dFormat($list->payment_date)}}</small>
                            </td>
                            <!-- <td>{{$list->received_amount??'-'}}</td> -->
                            <td>
                                @if(empty($list->modified))
                                @if(Auth::user()->isAdmin())
                                <a href="javascript:void(0);" _id="{{$list->_id}}" class="btn btn-sm btn-success sendEmail" data-toggle="tooltip" data-placement="right" title="Send Bill"><i class="fas fa-paper-plane"></i></a>
                                @endif
                                <a href="{{$list->attachment}}" target="_blank" class="btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Download Bill"> <i class="fas fa-download"></i></a>
                                @endif
                                @if(!empty($list->excel_attachment) && empty($list->modified))
                                <!-- <a href="{{$list->excel_attachment}}" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="bottom" title="Freight Statement"><i class="fas fa-file-csv"></i></a> -->
                                @else
                                <!-- <a href="{{url('admin/freight-export')}}/{{$list->_id}}" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="bottom" title="Freight Statement"><i class="fas fa-file-csv"></i></a> -->
                                @endif
                                <a href="{{url('admin/charge-csv-export')}}/{{$list->_id}}" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="bottom" title="Freight Statement"><i class="fas fa-file-csv"></i></a>
                                <!-- <a href="{{url('admin/freight-export')}}/{{$list->_id}}" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="bottom" title="Freight Statement"><i class="fas fa-file-csv"></i></a> -->
                                <a href="javascript:void(0);" _id="{{$list->_id}}" name="{{$list->Outlet->outlet_name??''}}" class="btn btn-sm btn-success view" data-toggle="tooltip" data-placement="bottom" title="view Shipment"><i class="fas fa-eye"></i></a>
                                @if(!empty($list->modified) && Auth::user()->isAdmin())
                                <a href="{{url('admin/re-generate-bill')}}/{{$list->_id}}" class="btn btn-sm btn-secondary" data-toggle="tooltip" data-placement="bottom" title="Re-Generate Bill"><i class="fas fa-file-pdf"></i></a>
                                @endif
                                 <a href="{{url('admin/re-generate-bill')}}/{{$list->_id}}" class="btn btn-sm btn-secondary" data-toggle="tooltip" data-placement="bottom" title="Re-Generate Bill"><i class="fas fa-file-pdf"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $lists->appends($_GET)->links() }}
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
                <!-- <div class="text-right"><a href="javascript:void(0);" class="addNewShipment btn btn-sm btn-success mb-2" type="add"><i class="fas fa-plus-circle"></i>&nbsp;Add</a></div> -->
                @if(Auth::user()->isAdmin() || Auth::user()->isSupperAdmin())
                <div class="row">
                    <div class="col-md-8 select2-purple">
                        <input type="hidden" id="billHistoryId" value="">
                        <label>Select AWB</label>
                        <select name="shipment_id" id="shipmentId" multiple class=" selectMultple form-control-sm" data-dropdown-css-class="select2-purple" style="width: 100%;">
                        </select>
                    </div>
                    <div class="col-md-4 mt-3">
                        <a href="javascript:void(0)" class="addNewShipment btn btn-success btn-sm"><i class="fas fa-plus-circle"></i>&nbsp;Add</a>
                    </div>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>LRN/AWB No</th>
                                <th>Booking Date</th>
                                <th>Delivery Date</th>
                                <th>Box Remarks</th>
                                <th>Total Weight</th>
                                <th>Total Charges</th>
                                <th>Courier</th>
                                @if(Auth::user()->isAdmin() || Auth::user()->isSupperAdmin())
                                <th>Action</th>
                                @endif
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

            $(document).on('dblclick','.updateBillData',function(){
                var _id = $(this).attr('_id');
                let type = $(this).attr('type');

                $('.updateBillData').removeClass('d-none');
                $('.inputH').addClass('d-none');
                if(type=='billNo'){
                    $('#billNo-'+_id).removeClass('d-none');
                    $(this).addClass('d-none');
                }else if(type=='billDate'){
                    $('#billDate-'+_id).removeClass('d-none');
                    $(this).addClass('d-none');
                }
            });

            $(document).on('click','.actionField',function(){
                var _id = $(this).attr('_id');
                var bill_no = $('#billNo-'+_id).find('input').val();
                var bill_date = $('#billDate-'+_id).find('input').val();
                var url = "{{url('admin/update-bill-data')}}/" + _id;
                var type = $(this).attr('_val');
                var selector = $(this);
                var html = selector.html();

                $.ajax({
                    url:url,
                    data:{'bill_no':bill_no,
                    'type':type,
                    'bill_date':bill_date,
                    '_token':'{{ csrf_token() }}'},
                    dataType:"json",
                    type:"POST",
                    beforeSend:function(){
                        selector.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                    },
                    success:function(res){
                        selector.html(html).removeAttr('disabled');
                        $.toast({
                        text: res.msg,
                        heading: res.status ? 'Success' : 'Error',
                        icon: res.status ? 'success' : 'error',
                        position: 'top-right',
                    })
                        if(res.status){
                            location.reload();
                        }
                    }
                })
            });

        $(document).on('click', '.sendEmail', function() {

            let id = $(this).attr('_id');
            let url = '{{url("admin/send-bill")}}/' + id;
            $('#billHistoryId').val(id);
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
                    selector.html('<i class="fas fa-paper-plane"></i>').removeAttr('disabled');
                    $.toast({
                        text: res.msg,
                        heading: res.status ? 'Success' : 'Error',
                        icon: res.status ? 'success' : 'error',
                        position: 'top-right',
                    });
                }
            })
        });

        $(document).on('click', '.addNewShipment', function() {

            var ids = $('.selectMultple').val();
            var id = $('#billHistoryId').val();
            let url = '{{url("admin/bill-add-shipment")}}/' + id;
            let selector = $(this);
            $.ajax({
                url: url,
                data: {
                    '_token': "{{csrf_token()}}",
                    'ids': ids
                },
                type: "POST",
                dataType: 'JSON',
                beforeSend: function() {
                    selector.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                },
                success: function(res) {

                    if (res.status) {
                        $.ajax({
                            url: '{{url("admin/bill-shipment")}}/' + id,
                            type: "GET",
                            dataType: 'JSON',
                            success: function(res) {
                                $('.selectMultple').val('');
                                $('#shipmentId').html(res.option);
                                $('#shipmentId').select2();
                                selector.html(`<i class="fas fa-plus-circle"></i>&nbsp;Add`).removeAttr('disabled');
                                $('#billBody').html(res.html);
                            }
                        })

                        $.toast({
                            text: res.msg,
                            heading: res.status ? 'Success' : 'Error',
                            icon: res.status ? 'success' : 'error',
                            position: 'top-right',
                        });
                    } else {
                        selector.html(`<i class="fas fa-plus-circle"></i>&nbsp;Add`).removeAttr('disabled');
                    }
                }
            })
        });


        $(document).on('click', '.view', function() {

            let id = $(this).attr('_id');
            let url = '{{url("admin/bill-shipment")}}/' + id;
            $('#billHistoryId').val(id);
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
                    $('#shipmentId').html(res.option);
                    $('#shipmentId').select2();
                    $('#retailerName').html(`&nbsp;[${name}]`);
                    $('#billModal').modal('show');
                }
            })
        });


        $(document).on('click', '.remove', function() {
            let id = $(this).attr('_id');
            let shipment_id = $(this).attr('shipment_id');
            let url = '{{url("admin/remove-bill-shipment")}}/' + id;
            let selector = $(this);
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    'shipment_id': shipment_id
                },
                dataType: 'JSON',
                beforeSend: function() {
                    selector.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                },
                success: function(res) {
                    selector.html('<i class="fas fa-trash-alt"></i>').removeAttr('disabled');

                    if (res.status) {
                        selector.parent().parent().fadeOut('slow');
                    }
                    $.toast({
                        text: res.msg,
                        heading: res.status ? 'Success' : 'Error',
                        icon: res.status ? 'success' : 'error',
                        position: 'top-right',
                    });
                }
            })
        })

        $(document).on('click', '.edit', function() {
            let _id = $(this).attr('_id');
            let url = "{{url('admin/bill-shipment-edit')}}/" + _id;
            var sel = $(this);
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'JSON',
                beforeSend: function() {
                    sel.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                },
                success: function(res) {
                    sel.html('<i class="fas fa-pencil-alt"></i>').removeAttr('disabled');
                    if (res.status) {
                        sel.closest('tr').html(res.tr);
                    }
                }
            })
        })


        $(document).on('click', '.update', function() {
            let _id = $(this).attr('_id');
            let url = "{{url('admin/bill-shipment-update')}}/" + _id;
            var sel = $(this);
            var weight = sel.closest('tr').find('#weight').val();
            var oda = sel.closest('tr').find('#oda').val();
            var source_state = sel.closest('tr').find('#source_state').val();
            var destination_state = sel.closest('tr').find('#destination_state').val();
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    '_token': "{{csrf_token()}}",
                    'weight': weight,
                    'oda': oda,
                    'source_state': source_state,
                    'destination_state': destination_state
                },
                dataType: 'JSON',
                beforeSend: function() {
                    sel.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                },
                success: function(res) {
                    sel.html('update').removeAttr('disabled');
                    if (res.status) {
                        sel.closest('tr').html(res.tr);
                        return true;
                    } else {
                        $.toast({
                            text: res.msg,
                            heading: res.status ? 'Success' : 'Error',
                            icon: res.status ? 'success' : 'error',
                            position: 'top-right',
                        });
                    }
                }
            })
        })

    })
</script>

@endpush

@endsection