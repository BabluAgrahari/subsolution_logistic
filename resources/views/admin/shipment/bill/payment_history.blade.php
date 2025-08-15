@extends(layout())
@section('content')


<section class="content py-2">

    <div class="card">
        <div class="card-header">
            <div class="row">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link status" href="{{url('admin/bill-history')}}">Bill History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link status active" href="{{url('admin/payment-history')}}">Payment History</a>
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
                <form action="{{ url('admin/payment-history') }}">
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
                            <a href="{{ url('admin/payment-history') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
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
                            <th>Generate Date</th>
                            <th>Bill Amount</th>
                            <th>Due Amount</th>
                            <th>Received Amount</th>
                            <th>TDS Amount</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($lists as $key=>$list)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$list->Bill->bill_no??''}}<br /><small>{{$list->Outlet->outlet_name??''}}</small></td>
                            <td>{{$list->dFormat($list->created)}}</td>
                            <td>{!! mSign($list->amount)!!}</td>

                            <th>{!! mSign($list->due_amount)!!}</th>
                            <td>{!! $list->received_amount?mSign($list->received_amount):''!!}</td>
                            <td>
                                @if(!empty($list->tds))
                                {!! mSign($list->tds_amount)!!}<br>
                                <strong><small>TDS(%): {{$list->tds}}</small></strong>
                                @endif
                            </td>
                            <td>
                                @if($list->status)
                                <span class="badge bg-success" data-toggle="tooltip" data-placement="right" title="{{$list->payment_comment}}">Completed</span>
                                @else
                                <span class="badge bg-danger">Due</span>
                                @endif
                                <br>
                                <small>{{$list->dFormat($list->payment_date)}}</small>
                            </td>
                            <td>
                                @if(empty($list->status) && Auth::user()->isAdmin())
                                <a href="javascript:void(0);" bill_no="{{$list->Bill->bill_no}}" amount="{{($list->due_amount)}}" _id="{{$list->_id}}" class="paymentReceived btn btn-sm btn-danger" data-toggle="tooltip" data-placement="bottom" title="Received Payment"><i class="fa-solid fa-money-bill-1-wave"></i></a>
                                @else
                                -
                                @endif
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

<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Receive Payment [<b id="billNo"></b>]</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message"></div>
                <form id="paymentReceived" action="{{url('admin/payment-received')}}" method="post">
                    @csrf
                    <input type="hidden" id="_id" name="id">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Amount</label>
                            <input type="text" name="amount" id="amount" required placeholder="Enter Amount" class="form-control form-control-sm">
                        </div>
                        <div class="form-group col-md-3">
                            <label>TDS(%)</label>
                            <input type="numeric" name="tds" required id="tds" class="form-control form-control-sm">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Date</label>
                            <input type="date" name="payment_date" required id="payment_date" class="form-control form-control-sm">
                        </div>
                        <div class="form-group col-md-12">
                            <label>Comment</label>
                            <textarea name="comment" id="comment" rows="2" placeholder="Enter Comment" class="form-control form-control-sm"></textarea>
                        </div>
                        <div class="form-group col-md-12 text-center">
                            <button type="submit" class="btn btn-sm btn-success" id="saveBtn">Save</button>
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

        $(document).on('click', '.paymentReceived', function() {

            $('#_id').val($(this).attr('_id'));
            $('#amount').val($(this).attr('amount'));
            $('#billNo').html($(this).attr('bill_no'));
            $('#paymentModal').modal('show');
        });


        $('form#paymentReceived').submit(function(e) {
            e.preventDefault();
            formData = new FormData(this);
            let url = $(this).attr('action');
            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#saveBtn').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`).attr('disabled', true);
                },
                success: function(res) {
                    console.log(res);
                    //hide loader
                    $('#saveBtn').html('Save').removeAttr('disabled');

                    /*Start Validation Error Message*/
                    $('span.text-danger').html('');
                    if (res.validation) {
                        $.each(res.validation, (index, msg) => {
                            $(`#${index}_msg`).html(`${msg}`);
                        })
                        return false;
                    }
                    /*End Validation Error Message*/

                    /*Start Status message*/
                    if (res.status || !res.status) {
                        alertMsg(res.status, res.msg, 2000);
                    }
                    /*End Status message*/
                    if (res.status == true) {
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    }
                }
            });
        });
    })
</script>

@endpush

@endsection