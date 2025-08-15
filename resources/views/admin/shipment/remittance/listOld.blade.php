@extends('admin.layouts.app')
@section('content')

<section class="content py-2">

    <div class="card">
        <div class="card-header">

            <h3 class="card-title">B2C Remittance Request</h3>

            <!-- <div class="col-md-2 float-right">
                    @if(!empty($filter))
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                    @endif

                </div> -->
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
                            <th>Outlet</th>
                            <th>Remittance Id</th>
                            <th>Amount</th>
                            <th>Shipment</th>
                            <th>TXN ID</th>
                            <th>Status</th>
                            <th>Remark</th>
                            <!-- <th>Amount</th> -->
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($records as $key=>$record)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$record->Outlet->outlet_name??''}}</td>
                            <td>{{$record->remittance_id??''}}</td>
                            <td>{!!mSign($record->amount)!!}</td>
                            <td>{{count($record->shipment_ids??array())}}</td>
                            <td>{{$record->trans_id}}</td>
                            <td>@if($record->status=='approve')
                                <span class="badge bg-success">{{strtoupper($record->status)}}</span>
                                @elseif($record->status=='reject')
                                <span class="badge bg-danger">{{strtoupper($record->status)}}</span>
                                @else
                                <span class="badge bg-warning">{{strtoupper($record->status)}}</span>
                                @endif
                            </td>
                            <td>{{$record->remark}}</td>
                            <td>
                                @if($record->status=='pending')
                                <a href="javascript:void(0);" _id="{{$record->_id}}" rem_id="{{$record->remittance_id}}" name="{{$record->Outlet->outlet_name??''}}" class="btn btn-sm btn-success action" data-toggle="tooltip" data-placement="right" title="Approve Request"><i class="fas fa-check"></i></a>
                                @endif
                                <!-- <a href="javascript:void(0);" _id="{{$record->_id}}" name="{{$record->Outlet->outlet_name??''}}" class="btn btn-sm btn-success view" data-toggle="tooltip" data-placement="right" title="View Shipment"><i class="fas fa-eye"></i></a> -->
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

@push('modal')
<div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Approve/Reject Request</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6"><b>REMITTANCE ID :</b> <span id="remittanceId"></span></div>
                    <div class="col-md-6"><b>OUTLET :</b> <span id="outletName"></span></div>
                </div>
                <form id="actionForm" method="post" action="{{url('admin/b2c-remittance')}}">
                    @csrf
                    <input type="hidden" name="_id" id="_id">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Action</label>
                            <select class="form-control form-control-sm" id="action" name="action">
                                <option value="approve">Approve</option>
                                <option value="reject">Reject</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6" id="transID">
                            <label>Transaction ID</label>
                            <input type="text" class="form-control form-control-sm" name="trans_id" placeholder="Transction ID">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label>Remark</label>
                            <textarea name="remark" id="remark" class="form-control form-control-sm" rows="3" placeholder="Enter Remark"></textarea>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn btn-success btn-sm" id="save">Save</button>
                        </div>
                    </div>
                </form>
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


        $(document).on('change', '#action', function() {
            var action = $(this).val();

            $('#transID').addClass('d-none');
            if (action == 'approve') {
                $('#transID').removeClass('d-none');
            }
        })

        $(document).on('click', '.action', function() {

            $('#_id').val($(this).attr('_id'));
            $('#outletName').html($(this).attr('name'));
            $('#remittanceId').html($(this).attr('rem_id'));
            $('#actionModal').modal('show');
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
                    $('#save').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
                },
                success: function(res) {
                    //hide loader
                    $('#save').html('Save').removeAttr('disabled');

                    /*Start Status message*/
                    var status = res.status ? 'success' : 'error';
                    Swal.fire(
                        `${status}!`,
                        res.msg,
                        `${status}`,
                    ).then(function() {
                        location.reload();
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