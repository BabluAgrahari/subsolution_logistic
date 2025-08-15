@extends(layout())

@section('content')





<div class="cover-loader d-none">

    <div class="loader"></div>

</div>

<div class="row">

    <div class="col-12">

        <div class="card-header d-flex">



            <div class="card-tools card-tools-flex-use">

                @if(array_filter($filter))

                <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>

                @else

                <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>

                @endif



            </div>



        </div>





        <div class="row pl-2 pr-2" id="filter" <?= (!array_filter($filter)) ? "style='display:none'" : "" ?>>

            <div class="col-md-12 ml-auto">

                <form action="{{ url('admin/pickup-request') }}">

                    <div class="form-row">

                        <div class="col-md-2">

                            <label>Date Range</label>

                            {!! daterange($filter) !!}

                        </div>

                        <div class="form-group col-2">

                            <label>Select Retailer</label>

                            <select name="outlet_id" class="form-control form-control-sm select2" style="width:100%">

                                <option value="">All</option>

                                @foreach($outlets as $outlet)

                                @php

                                $selected ='';

                                if(!empty($filter['outlet_id']) && $filter['outlet_id']==$outlet->_id){

                                $selected ='selected';

                                }

                                @endphp

                                <option value="{{$outlet->_id}}" {{$selected}}>{{$outlet->outlet_name}}</option>

                                @endforeach

                            </select>

                        </div>



                        <div class="form-group col-2">

                            <label>Couier</label>

                            <select class="form-control form-control-sm select2" style="width:100% !important;" name="courier">

                                <option value="">Select</option>

                                @foreach($api as $res)

                                <option value="{{$res->name}}" {{!empty($filter['courier']) && $filter['courier']==$res->name?'selected':''}}>{{ucwords(str_replace('_',' ',$res->name))}}</option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-group col-6 mt-4">

                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>

                            <a href="{{ url('admin/pickup-request') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>

                        </div>





                    </div>



                </form>

            </div>

        </div>

    </div>

</div>

<div class="row">



    <div class="col-md-4">

        <div id="employee">

            <form id="add-employee" action="{{ url('admin/pickup-request') }}" method="post" enctype="multipart/form-data">

                @csrf

                <!-- Form Element sizes -->

                <div class="card card-secondary">

                    <div class="card-header card-custom-header">

                        <h3 class="card-title">Create New Request</h3>

                    </div>



                    <div class="card-body">

                        <div class="form-group">

                            <label>Select Reatiler</label>

                            <select class="form-control form-control-sm select2" style="width:100%" name="outlet_id" id="re_outlet_id" required="">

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

                            <select class="form-control form-control-sm select2" style="width:100%" name="courier" id="courier" required="">

                                <option value="">Select</option>

                                @foreach($api as $res)

                                <option value="{{$res->_id}}">{{ucwords(str_replace('_',' ',$res->name))}}</option>

                                @endforeach

                            </select>

                            <span id="courier_msg" class="custom-text-danger"></span>



                        </div>



                        <div class="form-group">

                            <label>Warehouse Name</label>

                            <select class="form-control form-control-sm select2" name="pickup_location" id="pickup_location" required="">

                                <option value="">Select</option>



                            </select>

                            <span id="pickup_location_msg" class="custom-text-danger"></span>

                            <div class="pickup-address">



                            </div>

                        </div>



                        <div class="form-group">

                            <label>Weight(KG)</label>

                            <input type="number" name="weight" class="form-control form-control-sm" placeholder="Enter weight" required>

                            <span id="weight_msg" class="custom-text-danger"></span>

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

                            <select class="form-control form-control-sm" name="pickup_time" id="pickup_time" required>

                                <option class="row-1" value="14:30">02:00 PM - 06:00 PM</option><br>

                                <option class="row-1" value="18:30">06:00 PM - 09:00 PM</option><br>

                                <option class="row-1" value="06:30">06:00 AM - 10:00 AM</option><br>

                                <option class="row-1" value="10:30">10:00 AM - 14:00 AM</option>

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

                        <th>Pickup Id</th>

                        <th>Warehouse</th>

                        <th>Center Name</th>

                        <th>Pickup Time</th>

                        <th>Packages</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>
<?php
//  echo "<pre>";
// print_r($lists->toArray());
// echo '</pre>';
?>
                    @foreach($lists as $keys=>$list)

                    <tr>

                        <td>{{++$keys}}</td>

                        <td>{{$list->pickup_id}}<br>

                            <small class="text-primary">{{ucwords(str_replace('_',' ',$list->courier))}}</small>

                        </td>

                        <td>{{$list->pickup_location}}<br>
                        <small>{{$list->Warehouse->address_1??''}} {{ !empty($list->Warehouse->pincode)?','.$list->warehouse->pincode:''}}</small></td>

                        <td>{{$list->incoming_center_name??''}}</td>

                        <td>{{$list->pickup_date}}<br>{{$list->pickup_time}}</td>

                        <td>{{$list->expected_packages}}<br>

                            <small><b>{{$list->weight?$list->weight.'KG':''}}</b></small>

                        </td>

                        <td>

                            <?php if ($list->statu == 'success' || $list->status == 'success') { ?>

                                <span class="badge bg-success" data-toggle="popover" data-trigger="hover" data-content="{{$list->message}}">Success</span>

                            <?php } else { ?>

                                <span class="badge bg-danger" data-toggle="popover" data-trigger="hover" data-content="{{$list->message}}">Failed</span>

                            <?php } ?>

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

    $('.select2').select2();

    $(document).on('change', '#pickup_location', function() {



        var id = $(this).val();

        $.ajax({

            url: "{{ url('retailer/get-pickup-detail') }}/" + id,

            type: 'GET',

            dataType: 'JSON',

            beforeSend: function() {

                $('.pickup-address').html(

                    `<div class="text-center"><span class="text-center spinner-border spinner-border-sm" role="status" aria-hidden="true"></span></div>`

                );

            },

            success: function(res) {

                if (res.status) {

                    $('.pickup-address').html(`<div class="card p-2">

                <div><span><b>Warehouse: </b></span><span>${res.record.warehouse_location}</span></div>

                <div>${res.record.city}, ${res.record.state}, ${res.record.pincode}</div>

                <div>${res.record.address_1}</div></div>

            `);

                } else {

                    $('.pickup-address').html(`${res.msg}`);

                }

            }

        })

    })



    $(function() {

        $('body').on('change', '#re_outlet_id', function() {

            console.log('re_outlet_id ', $(this).val());

            let outlet_id = $(this).val();

            $.ajax({

                type: 'get',

                url: "{{url('admin/get_pickuplocation')}}",

                data: {

                    outlet_id: outlet_id

                },

                success: function(res) {

                    let select_html = '<option>Select</option>';

                    if (res.data.length) {

                        res.data.forEach((item) => {

                            select_html += `<option value="${item._id}">${item.warehouse_location}, ${item.pincode}</option>`;

                            //console.log('item ',item);

                        });

                    }

                    $('#pickup_location').html(select_html).select2();

                },

                complete: function() {



                }

            });

        });

    });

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