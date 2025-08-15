@extends('staff.layouts.app')
@section('content')


<div class="row">
    <div class="col-12 mt-2">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pickup Request</h3>
                <div class="card-tools">
                    @if(!empty($filter))
                    <a href="javascript:void(0);" class="btn btn-sm btn-success mr-2" id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-sm btn-success mr-2" id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                    @endif
                </div>
            </div>


            <div class="row pl-2 pr-2" id="filter" <?= (!array_filter($filter)) ? "style='display:none'" : "" ?>>
                <div class="col-md-12 ml-auto">
                    <form action="{{ url('staff/pickup-request') }}">
                        <div class="form-row">
                            <div class="col-md-2">
                                <label>Date Range</label>
                                <input type="text" class="form-control form-control-sm" value="<?= !empty($filter['date_range']) ? $filter['date_range'] : '' ?>" name="date_range" id="daterange-btn" />
                            </div>
                            <div class="form-group col-2">
                                <label>Select Retailer</label>
                                <select name="outlet_id" class="form-control">
                                    <option value="">All</option>
                                   
                                    @foreach($outlets as $outlet)
                                    <option value="{{ $outlet->_id}}" <?= (!empty($filter['outlet_id']) && $filter['outlet_id'] == $outlet->_id) ? 'selected' : '' ?>>{{ ucwords($outlet->outlet_name) }}</option>
                                    @endforeach
                                  
                                </select>
                            </div>
                            <div class="form-group col-6 mt-4">
                                <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                                <a href="{{ url('staff/pickup-request') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                            </div>


                        </div>

                    </form>
                </div>
            </div>

            <div class="row">

                <div class="col-md-4">
                    <div id="employee">
                        <form id="add-employee" action="{{ url('staff/pickup-request') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="card card-secondary">
                                <div class="card-header card-custom-header">
                                    <h3 class="card-title">Create New Request</h3>
                                </div>

                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Select Reatiler</label>
                                        <select class="form-control form-control-sm" name="outlet_id" id="re_outlet_id" required="">
                                            <option value="">Select</option>
                                            @foreach($outlets as $outlet)
                                            <option value="{{$outlet->_id}}">
                                                {{$outlet->outlet_name}}
                                            </option>
                                            @endforeach
                                        </select>
                                        <span id="courier_msg" class="custom-text-danger"></span>
                                    </div>
                                    <div class="form-group">
                                        <label>Couier Name</label>
                                        <select class="form-control form-control-sm" name="courier" id="courier" required="">
                                            <option value="">Select</option>
                                            @foreach($api as $res)
                                            <option value="{{$res->name}}">
                                                {{$res->name}}
                                            </option>
                                            @endforeach
                                        </select>
                                        <span id="courier_msg" class="custom-text-danger"></span>
                                    </div>

                                    <div class="form-group">
                                        <label>Warehouse Name</label>
                                        <select class="form-control form-control-sm" name="pickup_location" id="pickup_location" required="">
                                            <option value="">Select</option>
                                            @foreach($pickuplocation as $res)
                                            <option value="{{$res->warehouse_location}}">{{$res->warehouse_location}}</option>
                                            @endforeach
                                        </select>
                                        <span id="pickup_location_msg" class="custom-text-danger"></span>
                                    </div>

                                    <div class="form-group">
                                        <label>Expected Packages</label>
                                        <input type="number" name="expected_packages" class="form-control form-control-sm" placeholder="Enter Expected Packages" required>
                                        <span id="expected_packages_msg" class="custom-text-danger"></span>
                                    </div>

                                    <div class="form-group">
                                        <label>Pickup Date</label>
                                        <input type="date" name="pickup_date" class="form-control form-control-sm" placeholder="select Date" required>
                                        <span id="dpickup_date_msg" class="custom-text-danger"></span>
                                    </div>

                                    <div class="form-group">
                                        <label>Pickup Time</label>

                                        <select class="form-control form-control-sm" name="pickup_time" id="pickup_time">
                                            <option class="row-1" value="13:01">01:00 PM - 03:00 PM</option><br>
                                            <option class="row-1" value="15:01">03:01 PM - 06:00 PM</option><br>
                                            <option class="row-1" value="18:01">06:01 PM - 09:00 PM</option><br>
                                            <option class="row-1" value="21:01">09:01 PM - 11:59 PM</option>
                                        </select>
                                        <span id="pickup_time_msg" class="custom-text-danger"></span>

                                    </div>


                                    <div class="">
                                        <button type="submit" id="submit" class="btn btn-sm btn-success">Submit</button>
                                        <a href="{{ url('retailer/pickup-request') }}" class="btn btn-sm btn-warning">Back</a>
                                    </div>
                                </div>

                            </div>

                        </form>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card-body table-responsive py-2 table-sm">

                        <table id="table" class="table table-hover text-nowrap table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Pickup Id</th>
                                    <th>Warehouse Name</th>
                                    <th>Pickup Date & Time</th>
                                    <th>Expected Packages</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lists as $keys=>$list)
                                <tr>
                                    <td>{{++$keys}}</td>
                                    <td>{{$list->pickup_id}}</td>
                                    <td>{{$list->pickup_location}}</td>
                                    <td>{{$list->pickup_date}}<br>{{$list->pickup_time}}</td>
                                    <td>{{$list->expected_packages}}</td>
                                    <td>
                                        {!!$list->status == 'success' || $list->statu=='success' ? '<span class="badge badge-success">Success</span>' : '<span class="badge badge-danger">Failed</span>'!!} <br>
                                        @if($list->status == 'success' || $list->statu=='success')
                                        <span class="badge bg-success" data-toggle="popover" data-trigger="hover" data-content="{{$list->message}}">{{$list->message}}</span>
                                        @else
                                        <span class="badge bg-danger" data-toggle="popover" data-trigger="hover" data-content="{{$list->message}}">message</span>
                                        @endif
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $lists->appends(request()->toArray())->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


@push('custom-script')
<script>
    $(function() {
        $('body').on('change', '#re_outlet_id', function() {
            console.log('re_outlet_id ', $(this).val());
            let outlet_id = $(this).val();
            $.ajax({
                type: 'get',
                url: "{{url('satff/get_pickuplocation')}}",
                data: {
                    outlet_id: outlet_id
                },
                success: function(res) {
                    let select_html = '<option>Select</option>';
                    if (res.data.length) {
                        res.data.forEach((item) => {
                            select_html += `<option value="${item.warehouse_location}">${item.warehouse_location}</option>`;
                            //console.log('item ',item);
                        });
                    }
                    $('#pickup_location').html(select_html);
                },
                complete: function() {

                }
            });
        });
    });
    $('#outlet_id').change(function() {

        var oultlet_id = $(this).val();
        $.ajax({
            url: '{{ url("staff/debit-show") }}/' + oultlet_id,
            type: "GET",
            dataType: "json",
            success: function(res) {
                $('#outlet-blance').html('<div class="form-group"><label>Available Balance</label><div>' + res.amount + '</div></div>');
            }
        });
    })

    /*start form submit functionality*/
    $("form#add-employee").submit(function(e) {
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
                $('#submit').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Submitting...`).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#submit').html(`Submit`).removeAttr('disabled');

                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                $.each(res.validation, (index, msg) => {
                    $(`#${index}_msg`).html(`${msg}`);
                })
                /*Start Validation Error Message*/

                /*Start Status message*/
                if (res.status == 'success' || res.status == 'error') {
                    Swal.fire(
                        `${res.status}!`,
                        res.msg,
                        `${res.status}`,
                    )
                }
                /*End Status message*/

                //for reset all field
                if (res.status == 'success') {
                    $('form#add-employee')[0].reset();
                    $('#custom-file-label').html('');
                    setTimeout(function() {
                        location.reload();
                    }, 1000)
                }
            }
        });
    });

    /*end form submit functionality*/
</script>
@endpush

@endsection