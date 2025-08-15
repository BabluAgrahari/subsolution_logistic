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
                    <h3 class="card-title">Bill History</h3>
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

            <div id="msg1"></div>
            <div class="table-responsive">
                <table class="data-table table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Retailer</th>
                            <th>Bill No.</th>
                            <th>Generate Date</th>
                            <th>No of Shipment</th>
                            <th>Bill Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($lists as $key=>$list)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$list->Outlet->outlet_name??''}}</td>
                            <td>{{$list->bill_no??''}}</td>
                            <td>{{$list->dFormat($list->created)}}</td>
                            <td>{{count($list->shipment_ids??array())}}</td>
                            <td>{!! mSign($list->bill_amount)!!}</td>
                            <td>
                                @if(empty($list->modified))
                                <a href="{{$list->attachment}}" target="_blank" class="btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Download Bill"> <i class="fas fa-download"></i></a>
                                @endif
                                @if(!empty($list->excel_attachment) && empty($list->modified))
                                <a href="{{$list->excel_attachment}}" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="right" title="Freight Statement"><i class="fas fa-file-csv"></i></a>
                                @endif
                                <a href="javascript:void(0);" _id="{{$list->_id}}" name="{{$list->Outlet->outlet_name??''}}" class="btn btn-sm btn-success view" data-toggle="tooltip" data-placement="right" title="View Shipment"><i class="fas fa-eye"></i></a>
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
                                <th>LRN/AWB No</th>
                                <th>Booking Date</th>
                                <th>Delivery Date</th>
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

        $(document).on('click', '.view', function() {

            let id = $(this).attr('_id');
            let url = '{{url("retailer/bill-shipment")}}/' + id;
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
                    $('#billModal').modal('show');
                }
            })
        });

    })
</script>

@endpush

@endsection