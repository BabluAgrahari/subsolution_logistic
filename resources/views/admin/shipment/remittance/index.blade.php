@extends(layout())
@section('content')

<section class="content py-2">

    <div class="card">
        @if ($message = Session::get('error'))
        <div class="alert alert-danger"> {!! $message !!}</div>
        @endif
        <div class="card-header">
            <div class="row">
                <div class="col-md-8">
                    Pending COD Settlement
                </div>
                <div class="col-md-4 float-right">
                    <a href="javascript:void(0);" class="btn btn-sm btn-success generateBill disabled"><i class="fas fa-file-pdf"></i>&nbsp;UP-Comming Rem</a>
                    <a href="{{url('admin/remittance-history')}}" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-hand-holding-usd"></i>&nbsp;Remittance History</a>
                </div>
                <!-- <div class="col-md-2 float-right">
                    @if(!empty($filter))
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                    @endif
                </div> -->
            </div>
        </div>
        <div class="row pl-2 pr-2" id="filter">
            <div class="col-md-12 ml-auto">
                <form action="{{ url('admin/remittance') }}">
                    <input type="hidden" name="type" value="{{$type}}">
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Retailer</label>
                            <select class="form-control form-control-sm" id="outletId" name="outlet_id">
                                @foreach($outlets as $outlet)
                                <option value="{{$outlet->_id}}" {{$outlet->_id == $filter['outlet_id']?'selected':''}}>{{$outlet->outlet_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                           
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body">

            <div class="row">
                <div class="col-md-12 card">
                    <div id="msg1"></div>
                    <div class="table-responsive">
                        <table class="data-table table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" class="" id="checkAll" name="all"></th>
                                    <th>#</th>
                                    <th>Outlet</th>
                                    <th>Ref No</th>
                                    <th>Receiver</th>
                                    <th>Courier</th>
                                    <th>Weight</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $settlement_amount = 0; ?>
                                @if($records->isNotEmpty())
                                @foreach($records as $key=>$record)
                                <tr>
                                    <td><input type="checkbox" class="checkbox" value="{{$record->_id}}"></td>
                                    <td>{{++$key}}</td>
                                    <td>{{$record->outlet->outlet_name??''}}</td>
                                    <td>{{$record->ref_no??''}}<br>
                                        <small><b>AWB: {{$record->awb}}</b></small>
                                    </td>
                                    <td>{{$record->delivery['name'] ?? ''  }}</td>
                                    <td>{{ucwords(str_replace('_',' ',$record->courier))}}</td>
                                    <td>{{$record->final_weight > $record->minimum_weight?$record->final_weight:$record->minimum_weight}}KG</td>
                                    <td>{!! mSign($record->cod_amount??0)!!}</td>
                                </tr>
                                <?php $settlement_amount += $record->cod_amount ?? 0; ?>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="6" class="text-center">Not Found.</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>

@push('modal')
<div class="modal fade" id="billModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Shipment List</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>AWB</th>
                                <th>Booking Date</th>
                                <th>Box Remarks</th>
                                <th>Total Weight</th>
                                <th>Total Charges</th>
                                <th>Courier</th>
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

<!-- <form id="billGenerateForm" action="{{url('admin/b2c-remittance')}}" method="post">
    @csrf
    <input type="hidden" id="shipment_ids" name="shipment_ids" value="">
    <input type="hidden" id="outletId_" name="outlet_id" value="">
</form> -->
@endpush

@push('custom-script')
<script>
    $(document).ready(function() {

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
            var outlet_id = $('#outletId').val();
            // $('#outletId_').val($('#outletId').val());
            // $('#shipment_ids').val(ids);

            var url = "{{url('admin/remittance')}}";
            $.ajax({
                type: "POST",
                data: {
                    '_token': "{{csrf_token()}}",
                    'outlet_id': outlet_id,
                    'shipment_ids': ids
                },
                url: url,
                dataType: 'json',
                beforeSend: function() {
                    $('.generateBill').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
                },
                success: function(res) {
                    //hide loader
                    $('.generateBill').html('UP-Comming Rem').removeAttr('disabled');

                    /*Start Status message*/
                    var status = res.status ? 'success' : 'error';
                    Swal.fire(
                        `${status}!`,
                        res.msg,
                        `${status}`,
                    ).then(function() {
                        window.location.href = "{{url('admin/remittance-history')}}";
                    });
                    /*End Status message*/
                }
            });

            // $('form#billGenerateForm').submit();
        })

        // $(document).on('click', '.view', function() {

        //     let id = $(this).attr('_id');
        //     let url = '{{url("retailer/b2b-bill-shipment")}}/' + id;
        //     $('#billHistoryId').val(id);
        //     var name = $(this).attr('name');
        //     let selector = $(this);
        //     $.ajax({
        //         url: url,
        //         type: "GET",
        //         dataType: 'JSON',
        //         beforeSend: function() {
        //             selector.html(
        //                 `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
        //             ).attr('disabled', true);
        //         },
        //         success: function(res) {

        //             selector.html('<i class="fas fa-eye"></i>').removeAttr('disabled');

        //             $('#billBody').html(res.html);
        //             $('#shipmentId').html(res.option);
        //             $('#billModal').modal('show');
        //         }
        //     })
        // });

        /*start form submit functionality*/
        $(document).on('click', "#collectAmount", function(e) {
            e.preventDefault();
            var url = "{{url('retailer/collect-amount')}}";
            $.ajax({
                type: "POST",
                data: {
                    '_token': "{{csrf_token()}}"
                },
                url: url,
                dataType: 'json',
                beforeSend: function() {
                    $('#collectAmount').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
                },
                success: function(res) {
                    //hide loader
                    $('#collectAmount').html('Collect Amount').removeAttr('disabled');

                    /*Start Status message*/
                    var status = res.status ? 'success' : 'error';
                    Swal.fire(
                        `${status}!`,
                        res.msg,
                        `${status}`,
                    ).then(function() {
                        window.location.href = "{{url('retailer/remittance-list')}}";
                    });
                    /*End Status message*/
                }
            });
        });
        /*end form submit functionality*/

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

    })
</script>

@endpush

@endsection