@extends('retailer.layouts.app')
@section('content')

<section class="content py-2">

    <div class="card">
        @if ($message = Session::get('error'))
        <div class="alert alert-danger"> {!! $message !!}</div>
        @endif
        <div class="card-header">
            <div class="row">
                <div class="col-md-10">
                    <h3 class="card-title">B2C Remittance</h3>
                </div>
                <div class="col-md-2 float-right">
                    <a href="{{url('retailer/b2c-remittance-list')}}" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-hand-holding-usd"></i>&nbsp;Remittance History</a>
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
        <!-- <div class="row pl-2 pr-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
            <div class="col-md-12 ml-auto">
                <form action="{{ url('admin/b2b-bill-history') }}">
                    <div class="form-row">
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                            <a href="{{ url('admin/b2b-bill-history') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div> -->
        <div class="card-body">

            <div class="row">
                <div class="col-md-8 card" style="height: 300px;">
                    <div id="msg1"></div>
                    <div class="table-responsive">
                        <table class="data-table table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Ref No</th>
                                    <th>Receiver</th>
                                    <th>Courier</th>
                                    <th>Weight</th>
                                    <th>Amount</th>
                                    <!-- <th>Action</th> -->
                                </tr>
                            </thead>

                            <tbody>
                                <?php $settlement_amount = 0; ?>
                                @if($records->isNotEmpty())
                                @foreach($records as $key=>$record)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$record->ref_no??''}}<br>
                                        <small><b>AWB: {{$record->awb}}</b></small>
                                    </td>
                                    <td>{{$record->delivery['name'] ?? ''  }}</td>
                                    <td>{{ucwords(str_replace('_',' ',$record->courier))}}</td>
                                    <td>{{$record->final_weight > $record->minimum_weight?$record->final_weight:$record->minimum_weight}}KG</td>
                                    <td>{!! mSign($record->cod_amount??0)!!}</td>
                                    <!-- <td>
                                <a href="javascript:void(0);" _id="{{$record->_id}}" name="{{$record->Outlet->outlet_name??''}}" class="btn btn-sm btn-success view" data-toggle="tooltip" data-placement="right" title="View Shipment"><i class="fas fa-eye"></i></a>
                            </td> -->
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
                @if(!empty($settlement_amount))
                <div class="col-md-4 card">
                    <div class="m-auto">
                        <div><b>REMITTANCE AMOUNT:</b> {!! mSign($settlement_amount) !!}</div>
                        <div class="text-center mt-2"><button type="buttom" id="collectAmount" class="btn btn-sm btn-success">Collect Amount</button></div>
                    </div>
                </div>
                @endif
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
@endpush

@push('custom-script')
<script>
    $(document).ready(function() {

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
            var url = "{{url('retailer/b2c-collect-amount')}}";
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
                        window.location.href = "{{url('retailer/b2c-remittance-list')}}";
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