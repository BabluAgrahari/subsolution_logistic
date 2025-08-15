@extends('retailer.layouts.app')
@section('content')

<section class="content py-2">

    <div class="card">
        <div class="card-header">

            <h3 class="card-title">Remittance History</h3>
            <div class="card-tools">
                <a href="{{url('retailer/remittance')}}" class="btn btn-sm btn-warning"><i class="fas fa-hand-point-left"></i>&nbsp;Back</a>
            </div>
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
                            <th>Remittance Id</th>
                            <th>Amount</th>
                            <th>Shipment</th>
                            <th>TXN ID</th>
                            <th>Status</th>
                            <th>Remark</th>
                            <!-- <th>Amount</th> -->
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($records as $key=>$record)
                        <tr>
                            <td>{{++$key}}</td>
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
                            <!-- <td>
                                <a href="javascript:void(0);" _id="{{$record->_id}}" name="{{$record->Outlet->outlet_name??''}}" class="btn btn-sm btn-success view" data-toggle="tooltip" data-placement="right" title="View Shipment"><i class="fas fa-eye"></i></a>
                            </td> -->
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

@push('custom-script')
<script>
    $(document).ready(function() {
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

    })
</script>

@endpush

@endsection