@extends('admin.layouts.app')
@section('content')


<div class="cover-loader d-none">
    <div class="loader"></div>
</div>

<div class="row">
   <div class="col-md-4">
        <div id="employee">
            <form id="add-employee" action="{{ url('admin/pickup-request-create') }}" method="post" enctype="multipart/form-data">
                @csrf
                <!-- Form Element sizes -->
                <div class="card card-secondary">
                    <div class="card-header card-custom-header">
                        <h3 class="card-title">Create New Request</h3>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label>Warehouse Name</label>
                            <select class="form-control form-control-sm" name="pickup_location" id="pickup_location">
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
                            <!-- <input type="time" name="pickup_time" class="form-control form-control-sm" placeholder="select time" required>
                         -->
                         <select class="form-control form-control-sm" name="pickup_time" id="pickup_time">
                                <option class="row-1" value="01:00">01:00 PM - 03:00 PM</option><br>
                                <option class="row-1" value="03:01">03:01 PM - 06:00 PM</option><br>
                                <option class="row-1"value="06:01">06:01 PM - 09:00 PM</option><br>
                                <option class="row-1" value="09:01">09:01 PM - 11:59 PM</option>
                            </select>
                            <span id="pickup_time_msg" class="custom-text-danger"></span>
                           
                        </div>
                        

                        <div class="">
                            <button type="submit" id="submit" class="btn btn-sm btn-success">Submit</button>
                            <a href="{{ url('retailer/pickup-request') }}" class="btn btn-sm btn-warning">Back</a>
                        </div>
                    </div>

                </div>
                <!-- /.card-body -->
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card-body table-responsive py-2 table-sm">
            
            <table id="table" class="table table-hover text-nowrap table-sm">
                <thead>
                    <tr>
                        <th>#</th>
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
                    <td>{{$list->pickup_location}}</td>
                    <td>{{$list->pickup_date}}<br>{{$list->pickup_time}}</td>
                    <td>{{$list->expected_packages}}</td>
                    <td>
                    {!!$list->status == 'success' ? '<span class="badge badge-success">Success</span>' : '<span class="badge badge-danger">Failed</span>'!!} <br><br>
                    @if($list->status == 'success')
                    <span class="badge bg-success" data-toggle="popover" data-trigger="hover" data-content="{{$list->message}}">message</span>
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


@push('custom-script')
<script>
    $('#outlet_id').change(function() {

        var oultlet_id = $(this).val();
        $.ajax({
            url: '{{ url("admin/debit-show") }}/' + oultlet_id,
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