@extends(layout())
@section('content')

<section class="content py-2">

    <div class="card">
        <div class="card-header">

            <div class="row">
                <div class="col-md-11">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link status {{empty($type)?'active':''}}" type="" href="{{url('admin/remittance-history')}}">UP-Comming</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link status {{!empty($type) && $type=='completed'?'active':''}}" type="pending" href="{{url('admin/remittance-history?type=completed')}}">Completed Remittance</a>
                        </li>
                    </ul>
                </div>
                <div class="card-tools col-md-1">
                    <!-- <a href="{{url('retailer/b2c-remittance')}}" class="btn btn-sm btn-warning"><i class="fas fa-hand-point-left"></i>&nbsp;Back</a> -->
                </div>
            </div>
            <!-- <h3 class="card-title">B2C Remittance History</h3> -->

            <!-- <div class="col-md-2 float-right">
                    @if(!empty($filter))
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                    @endif

                </div> -->
        </div>
        <div class="row pl-2 pr-2" id="filter">
            <div class="col-md-12 ml-auto">
                <form action="{{ url('admin/remittance-history') }}">
                    <div class="form-row">
                        <input type="hidden" value="{{$type}}" name="type">
                        <div class="form-group col-md-3">
                            <label>Retailer</label>
                            <select class="form-control form-control-sm select2" id="outletId" name="outlet_id">
                                @foreach($outlets as $outlet)
                                <option value="{{$outlet->_id}}" {{$outlet->_id == $filter['outlet_id']?'selected':''}}>{{$outlet->outlet_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                            <!-- <a href="{{ url('admin/remittance-history') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a> -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body">
            <?php //echo "<pre>";
            // print_r($outletData->toArray()); 
            ?>
            <div id="msg1"></div>
            <div class="table-responsive">
                <table class="data-table table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Remittance Id</th>
                            <th>Amount</th>
                            <th>Shipment</th>
                            <!-- <th>TXN ID</th> -->
                            <!-- <th>Remark</th> -->
                            <th>Generated Date</th>
                            <th>Modified Date</th>
                            @if($type=='completed')
                            <th>Bank Name</th>
                            <th>Transaction ID</th>
                            <th>Remarks</th>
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
                            <td>{{$record->dFormat($record->created)}}</td>
                            <td>{{$record->dFormat($record->updated)}}</td>
                            @if($type=='completed')
                            <td>{{ucwords($record->bank_name)}}
                                @if(!empty($record->account_no))
                                <br><small><b>Acc No. :</b>{{$record->account_no}}</small>
                                @endif
                            </td>
                            <td>{{$record->transaction_id}}</td>
                            <td>{{$record->remark}}</td>
                            <th>{{!empty($record->payment_date)?date('d-m-Y',$record->payment_date):''}}</th>
                            @else
                            <td><input type="date" name="date" {{Auth::user()->isStaff()?'disabled':''}} id="payment_date" value="{{!empty($record->payment_date)?date('Y-m-d',$record->payment_date):''}}" _id="{{$record->_id}}" class="payment_date form-control-sm form-control"></td>
                            @endif

                            <td>@if($record->status=='pending')
                                <span class="badge bg-danger">{{strtoupper('Pending')}}</span>
                                @elseif($record->status=='completed')
                                <span class="badge bg-success">{{strtoupper('Completed')}}</span>
                                @endif
                            </td>
                            <td>
                                <!-- <a href="{{url('admin/generate-b2c-ship')}}/{{$record->_id}}" class="btn btn-sm btn-secondary" data-toggle="tooltip" data-placement="bottom" title="Generate"><i class="fas fa-file-pdf"></i></a> -->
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
                <!-- <div class="text-right"><a href="javascript:void(0);" class="addNewShipment btn btn-sm btn-success mb-2" type="add"><i class="fas fa-plus-circle"></i>&nbsp;Add</a></div> -->
                @if($type !='completed' && Auth::user()->isAdmin())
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

                <div class="row">
                    <div class="col-md-12">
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
                                        <?php if ($type != 'completed' && auth()->user()->isAdmin()) { ?>
                                            <th>Action</th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody id="billBody">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <hr class="mt-0">
                <div class="row d-none" id="payForm">
                    <div class="col-md-9 card ml-auto mr-auto p-2">
                        <form id="actionForm" method="post" action="{{url('admin/pay-remittance')}}">
                            @csrf
                            <input type="hidden" name="rem_id" id="_id">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Bank Name</label>
                                    <input type="text" class="form-control form-control-sm" name="bank_name" value="{{$outletData->bank_details['bank_name']??""}}" placeholder="Bank Name" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Account No</label>
                                    <input type="number" class="form-control form-control-sm" name="account_no" value="{{$outletData->bank_details['account_no']??""}}" placeholder="Account NO" required>
                                </div>

                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Ifsc</label>
                                    <input type="text" class="form-control form-control-sm" name="ifsc_code" value="{{$outletData->bank_details['ifsc']??""}}" placeholder="Ifsc Code">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Transaction ID</label>
                                    <input type="text" class="form-control form-control-sm" name="trans_id" placeholder="Transction ID" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Remark</label>
                                    <textarea name="remark" id="remark" class="form-control form-control-sm" rows="3" placeholder="Enter Remark"></textarea>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-12 text-center">
                                    <button type="submit" class="btn btn-success btn-sm" id="save1">Update</button>
                                    <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="close">Close</a>
                                </div>
                            </div>
                        </form>
                    </div>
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
    $('.select2').select2();
    $(document).on('change', '.payment_date', function() {

        var _id = $(this).attr('_id');
        var url = "{{url('admin/rem-payment-date')}}/" + _id;
        var date = $(this).val();
        $.ajax({
            url: url,
            type: 'GET',
            data: {
                'date': date
            },
            dataType: 'JSON',
            success: function(res) {

                $.toast({
                    text: res.msg,
                    heading: res.status ? 'Success' : 'Error',
                    icon: res.status ? 'success' : 'error',
                    position: 'top-right',
                });
            }
        })
    })

    $(document).ready(function() {
        $(document).on('click', '.addNewShipment', function() {

            var ids = $('.selectMultple').val();
            var id = $('#billHistoryId').val();
            let url = '{{url("admin/rem-add-shipment")}}/' + id;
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
                            url: '{{url("admin/rem-shipment")}}/' + id,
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
            $('#billHistoryId').val(id);
            let url = '{{url("admin/rem-shipment")}}/' + id;
            $('#_id').val(id);
            var name = $(this).attr('name');
            var type = "{{$type??''}}";
            let selector = $(this);
            $.ajax({
                url: url,
                data: {
                    'type': type
                },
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
            let url = '{{url("admin/remove-rem-shipment")}}/' + id;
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

                    if (res.status) {
                        $.ajax({
                            url: '{{url("admin/rem-shipment")}}/' + id,
                            type: "GET",
                            dataType: 'JSON',
                            success: function(res) {
                                $('.selectMultple').val('');
                                $('#shipmentId').html(res.option);
                                $('#shipmentId').select2();
                                $('#billBody').html(res.html);
                            }
                        })
                    }
                }
            })
        })

        $(document).on('click', '#pay', function() {
            $('#payForm').removeClass('d-none');
            $('#pay').addClass('d-none');
        })

        $(document).on('click', '#close', function() {
            $('#payForm').addClass('d-none');
            $('#pay').removeClass('d-none');
        })


        /*start form submit functionality*/
        $("#actionForm").submit(function(e) {
            e.preventDefault();
            formData = new FormData(this);
            var url = $(this).attr('action');
            $.ajax({
                data: formData,
                type: "POST",
                url: url,
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#save1').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
                },
                success: function(res) {
                    //hide loader
                    $('#save1').html('Update').removeAttr('disabled');

                    /*Start Status message*/
                    var status = res.status ? 'success' : 'error';
                    Swal.fire(
                        `${status}!`,
                        res.msg,
                        `${status}`,
                    ).then(function() {
                        $('#actionForm').trigger('reset')
                    });
                    /*End Status message*/
                }
            });
        });
        /*end form submit functionality*/

    })
</script>

@endpush

@endsection