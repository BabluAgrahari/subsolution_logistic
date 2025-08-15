@extends(layout())
@section('content')

<style>
    .card-tools-flex-use {
        display: flex;
        margin-left: 200px;
    }

    @media only screen and (max-width: 600px) {
        .card-tools-flex-use {
            display: grid;
            gap: 3px;
            margin-left: 0px;
        }
    }
</style>

<section class="content py-2">

    <div class="card">
        <div class="card-header row">
            <div class="col-md-5">
                <h3 class="card-title">Dispute Shipment</h3>
            </div>
            <div class="col-md-7 text-right">
                <!-- <a href="javascript:void(0);" id="NDR">.</a> -->
                <!-- <a href="javascript:void(0);" class="btn btn-success btn-sm bulk-label-btn disabled"><i class="fas fa-tags"></i>&nbsp;Bulk Label</a>
                <a href="javascript:void(0);" class="manifestGen btn btn-sm btn-success disabled" id="" data-toggle="tooltip" data-placement="right" title="Manifest Generate"><i class="far fa-file-alt"></i>&nbsp;Manifest</a>

                @if(Auth::user()->role=='retailer')
                <a href="{{ url('retailer/shipment/create') }}"><button class="btn btn-success btn-sm"><i class="fa fa-plus"></i>&nbsp;Shipment</button></a>
                @endif -->
                @if(Auth::user()->role !='retailer')
                <a href="javascript:void(0);" id="importDisputeShipment"><button class="btn btn-success btn-sm ml-2 "><i class="fas fa-file-import"></i>&nbsp;Import</button></a>
                @endif
                <!-- <a href="{{ url('retailer/shipment-export') }}{{ !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '' }}" id="export"><button class="btn btn-success btn-sm ml-2 "><i class="fas fa-cloud-download-alt"></i>&nbsp;Export</button></a> -->
                @if (array_filter($filter))
                <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                @else
                <a href="javascript:void(0);" class="btn btn-sm btn-success" id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                @endif
            </div>
        </div>

        <div class="row pl-2 pr-2 ml-2" id="filter" <?= !array_filter($filter) ? "style='display:none'" : '' ?>>
            <div class="col-md-12 ml-auto">
                <form action="{{ url('retailer/dispute-shipment') }}">
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Daterange</label>
                            {!! daterange($filter) !!}
                        </div>

                        @if(Auth::user()->isAdmin() || Auth::user()->isStaff() || Auth::user()->isSupperadmin())
                        <div class="form-group col-md-2">
                            <label>Retailer</label>
                            <select class="form-control form-control-sm" name="outlet_id">
                                <option value="">All</option>
                                @foreach($outlets as $outlet)
                                <option value="{{$outlet->_id}}" {{!empty($filter['outlet_id']) && $outlet->_id == $filter['outlet_id']?'selected':''}}>{{$outlet->outlet_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="form-group col-md-2">
                            <label>Courier</label>
                            <select class="form-control form-control-sm" name="courier">
                                <option value="">All</option>
                                @foreach($apiLists as $api)
                                <option value="{{$api->name}}" {{!empty($filter['courier']) && $api->name == $filter['courier']?'selected':''}}>{{ucwords(str_replace('_',' ',$api->name))}}</option>
                                @endforeach
                                @foreach(config('global.parcelx_courire') as $courier)
                                <option value="{{$courier}}" {{!empty($filter['courier']) && $courier == $filter['courier']?'selected':''}}>{{ucwords(str_replace('_',' ',$courier))}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                            <a href="{{ url('retailer/dispute-shipment') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body table-responsive">
            <div id="msg1"></div>
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <!-- <th> <input type="checkbox" class="" id="checkAll" name="all"></th> -->
                        <th>#</th>
                        @if(Auth::user()->isAdmin()|| Auth::user()->isStaff()||Auth::user()->isSupperadmin())
                        <th>Outlet</th>
                        @endif
                        <th style="width: 90px;">Ref No</th>
                        <th>AWB</th>
                        <th>Receiver Name</th>
                        <th>Delivery Date</th>
                        <!-- <th>Total Weight</th> -->
                        <th>Charges</th>
                        <th>Courier Weight</th>
                        <th>Courier</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($orderlists as $keys => $orderlist)
                    <tr order-id="{{ $orderlist->_id }}">
                        <td>{{ ++$keys }}</td>
                        @if(Auth::user()->isAdmin()|| Auth::user()->isStaff()||Auth::user()->isSupperadmin())
                        <td>{{$orderlist->outlet->outlet_name??''}}</td>
                        @endif
                        <td><a href="{{ url('retailer/shipment-view/' . $orderlist->_id) }}" data-toggle="tooltip" title="{{ $orderlist->box_remarks }}">{{ $orderlist->ref_no }}</a>
                            <br>
                            <span><small>{{ $orderlist->product_description ?? '' }}</small></span>
                        </td>
                        <td>
                            <a href="javascript:void(0);" _id="{{$orderlist->_id}}" awb="{{$orderlist->awb}}" class="track-history text-primary" data-toggle="tooltip" data-placement="right" title="Tracking History">{{ $orderlist->awb }}</a>
                            <br>
                            <small><span>{{ $orderlist->dFormat($orderlist->created) }}</span></small>
                            </br>
                            @if(!empty($orderlist->lrn))
                            <small><a href="javascript:void(0);" _id="{{$orderlist->_id}}" awb="{{$orderlist->awb}}" class="track-history" data-toggle="tooltip" data-placement="right" title="Tracking History"><b>LRN- {{$orderlist->lrn}}</b></a>
                            </small>@endif

                        </td>
                        <td>{{ $orderlist->delivery['name'] ?? '' }}<br>
                            <span class="text-primary"><i class="fas fa-phone-alt"></i>&nbsp;{{ $orderlist->delivery['phone'] ?? '' }}</span>
                        </td>
                        <td style="width: 130px;">

                            @if (in_array($orderlist->status, ['pending', 'shipped', 'in_transit', 'ofd', 'delivered']))
                            <?php
                            $exp_del = 'Exp D.';
                            if ($orderlist->status == 'delivered') {
                                $exp_del = 'D. Date';
                            } ?>
                            {!! !empty($orderlist->exp_del_date)
                            ? '<span>' . $exp_del . ': ' . date('d M, Y', strtotime($orderlist->exp_del_date)) . '</span>'
                            : '' !!}
                            @endif
                            <br>
                            <span class="text-primary">{{strtoupper($orderlist->payment_mode??$orderlist->cod) }}
                                {!! $orderlist->cod_amount ? ':' . mSign($orderlist->cod_amount) : '' !!}</span><br />

                            @if($orderlist->cod_settlement==1)
                            <small><b>Settlement-<span class="text-danger">UP-Comming</span></b></small>
                            @elseif($orderlist->cod_settlement==2)
                            <small><b>Settlement-<span class="text-success">Completed</span></b></small>
                            @endif

                        </td>
                        <td>
                            <a>{{ $orderlist->final_weight > $orderlist->minimum_weight ? $orderlist->final_weight : $orderlist->minimum_weight }}KG</a>
                            @if (!empty($orderlist->all_charges) && (!empty($orderlist->lrn) || !empty($orderlist->awb)))
                            <a href="javascript:void(0);" _id="{{ $orderlist->_id }}" class="text-dark charge">
                                <b>{!! mSign($orderlist->all_charges['total_charges']) !!}</b>
                            </a><br />
                            @endif
                        </td>
                        <td>
                            <?php $deliveryWeight = $orderlist->courier_applied_weight ?? 0;
                            echo $deliveryWeight . 'KG'
                            ?>
                            <br>
                            Rem-Wt: <b>{{$orderlist->courier_applied_weight - $orderlist->final_weight}}KG</b>
                        </td>

                        <td>
                            <?php $msg = $orderlist->message; ?>
                            @if (!empty($orderlist->courier))
                            <small class="text-primary"><b>{{ ucwords(str_replace('_', ' ', $orderlist->courier)) }}</b></small></br>
                            @if ($orderlist->courier_status == 'new')
                            <span class="badge bg-primary" data-toggle="tooltip" data-placement="right" title="{{ $msg }}">{{ ucwords($orderlist->courier_status) }}</span>
                            @elseif ($orderlist->courier_status == 'fail' || $orderlist->courier_status == 'cancelled')
                            <span class="badge bg-danger" data-toggle="tooltip" data-placement="right" title="{{ $msg }}">{{ ucwords($orderlist->courier_status) }}</span>
                            @elseif (strtolower($orderlist->courier_status) == 'delivered' || $orderlist->courier_status == 'success')
                            <span class="badge bg-success">{{ ucwords($orderlist->courier_status) }}</span>
                            @elseif (!empty($orderlist->courier_status))
                            <span class="badge bg-success" data-toggle="tooltip" data-placement="right" title="{{ $msg }}">{{ ucwords($orderlist->courier_status) }}</span>
                            @endif
                            @endif
                        </td>

                        <td>
                            <a href="javascript:void(0);" _id="{{$orderlist->_id}}" weight="{{$orderlist->courier_applied_weight}}" existCharges="{{$orderlist->all_charges['total_charges']??0}}" remWeight="{{$orderlist->courier_applied_weight - $orderlist->final_weight}}" class="ml-1 checkWeightCharges btn btn-sm btn-info" data-toggle="tooltip" data-placement="right" title="Accept"><i class="far fa-check-circle"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $orderlists->appends($_GET)->links() }}
        </div>
    </div>

    <form class="bulk-form" id="bulk-form" method="POST" action="{{ URL::to('/retailer/shipment-label') }}" target="_blank">
        <input type="hidden" name="shipment_id" id="input_label_id">
        <input name="_token" type="hidden" value="{{ csrf_token() }}" />
    </form>

    <form class="bulk-form" id="bulkManifest" method="POST" action="{{ url('/retailer/manifest') }}" target="_blank">
        <input type="hidden" name="shipment_ids" id="manifest_id_input">
        <input name="_token" type="hidden" value="{{ csrf_token() }}" />
    </form>

</section>
@push('modal')
<div class="modal fade" id="importDispute" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Import Dispute Shipment</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message22"></div>
                <p>Download sample CSV file : <a href="{{ asset('dispute_shipment.csv') }}" class="text-green">Download</a></p>
                <form id="importDisputeShipmetn" action="{{ url('retailer/import-dispute-shipment') }}" method="post">
                    @csrf
                    <div class="form-group mt-1 col-md-10">
                        <label>Uploade CSV File&nbsp;<span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" name="file" class="custom-file-input custom-file-input-sm" required id="imgInp" accept=".csv,.xlsx">
                                <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                            </div>
                        </div>
                        <span id="file_msg" class="custom-text-danger"></span>
                    </div>

                    <div class="col-md-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-sm" id="saveImpBtn">Import</button>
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

        $('#importDisputeShipment').click(function() {
            $('#importDispute').modal('show');
        })

        $("form#importDisputeShipmetn").submit(function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const url = $(this).attr('action');

            $('#saveImpBtn').html(
                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Uploading...`
            ).attr('disabled', true);
            $.ajax({
                    data: formData,
                    type: "POST",
                    url: url,
                    dataType: 'json',
                    cache: false,
                    contentType: false,
                    processData: false
                })
                .done(function(res) {
                    // Hide loader
                    $('#saveImpBtn').html('Upload').removeAttr('disabled');
                    $('span.text-danger').html('');

                    // Handle validation errors
                    if (res.validation) {
                        $.each(res.validation, (index, msg) => {
                            $(`#${index}_msg`).html(`${msg}`);
                        });
                        return false;
                    }

                    // Show status message
                    alertMsg(res.status, res.msg, 20000, '', 'message22');
                    // Reset form and reload page if necessary
                    if (res.status) {
                        setTimeout(() => {
                            location.reload();
                        }, 4000);
                    }
                })
                .fail(function(xhr, status, error) {
                    // Handle AJAX errors here
                    alertMsg(true, xhr.responseText, 10000);
                    $('#saveImpBtn').removeAttr('disabled');
                });
        });


        $(document).on('click', '.checkWeightCharges', function() {
            var weight = $(this).attr('weight');
            var rem_weight = $(this).attr('remWeight');
            var existCharges = $(this).attr('existCharges');
            var id = $(this).attr('_id');
            let url = '{{url("admin/weight-charges")}}/' + id;
            let selector = $(this);
            $.ajax({
                url: url,
                type: "POST",
                data: {
                    'weight': weight,
                    '_token': "{{csrf_token()}}"
                },
                dataType: 'JSON',
                beforeSend: function() {
                    selector.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                },
                success: function(res) {

                    var charges = res.totalCharges;

                    var applicableCharge = parseFloat(charges) - parseFloat(existCharges);

                    Swal.fire({
                        html: `<p><small>
                        <b>Weight: ${rem_weight}KG</b><br><br>
                        <b>Charges: ${applicableCharge.toFixed(2)}</b></small><br><br>Are you sure you want to update weight!</p>`,
                        showDenyButton: true,
                        showCancelButton: true,
                        confirmButtonText: "Update",
                        denyButtonText: `Dismiss`
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let url = '{{url("admin/weight-update")}}/' + id;
                            let selector = $(this);
                            $.ajax({
                                url: url,
                                type: "GET",
                                data: {
                                    'weight': weight
                                },
                                dataType: 'JSON',
                                beforeSend: function() {
                                    selector.html(
                                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                                    ).attr('disabled', true);
                                },
                                success: function(res) {

                                    selector.html('<i class="fas fa-check"></i>').removeAttr('disabled');
                                    /*Start Status message*/
                                    if (res.status || !res.status) {
                                        $.toast({
                                            text: res.msg,
                                            heading: res.status ? 'Success' : 'Error',
                                            icon: res.status ? 'success' : 'error',
                                            position: 'top-right',
                                        });
                                        if (res.status) {
                                            setTimeout(function() {
                                                location.reload();
                                            }, 2000)
                                        }
                                    }
                                    /*End Status message*/
                                }
                            })
                        } else if (result.isDenied) {
                            Swal.fire({
                                title: "Are you sure?",
                                text: "You won't be able to revert this!",
                                icon: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#3085d6",
                                cancelButtonColor: "#d33",
                                confirmButtonText: "Yes, Dismiss it!"
                            }).then((result) => {
                                if (result.isConfirmed) {

                                    var dismissUrl = "{{url('retailer/dismiss-shipment')}}";
                                    $.ajax({
                                        url: dismissUrl,
                                        data: {
                                            'shipment_id': id
                                        },
                                        type: "GET",
                                        dataType: 'JSON',
                                        success: function(res) {
                                            if (res.status) {
                                                Swal.fire({
                                                    title: "Dismissed!",
                                                    text: "Shipment has been Dismissed.",
                                                    icon: "success"
                                                });
                                                if (setTimeout(() => {
                                                        location.reload();
                                                    }, 1000));
                                            } else {
                                                Swal.fire(res.msg);
                                            }
                                        }
                                    })

                                }
                            });
                        }
                    });
                    selector.html(`<i class="far fa-check-circle"></i>`).removeAttr('disabled');
                }

                /*End Status message*/

            })
        })

        // $(document).on('click', '.manifestGen', function() {
        //     var ids = [];
        //     $(".table input[type=checkbox]:checked").each(function(i) {
        //         if ($(this).val() != 'on')
        //             ids.push($(this).val());
        //     });
        //     $('#manifest_id_input').val(ids);
        //     $('#bulkManifest').trigger('submit');
        // })

        // $(document).on('click', '.bulk-label-btn', function() {
        //     var ids = [];
        //     $(".table input[type=checkbox]:checked").each(function(i) {
        //         if ($(this).val() != 'on')
        //             ids.push($(this).val());
        //     });
        //     $('#input_label_id').val(ids);
        //     $('#bulk-form').trigger('submit');
        // })

        // /*start bulk Approve transaction*/
        // $(document).on('click', '#checkAll', function() {
        //     $('.table input:checkbox').prop('checked', this.checked);
        //     if ($(".table input[type=checkbox]:checked").length > 1) {
        //         $('#bluckAssignBtn').prop('disabled', false);
        //         $('#bluckAssignBlock').removeAttr('style');
        //         $('.manifestGen,.bulk-label-btn').removeClass('disabled');
        //     } else {
        //         $('#bluckAssignBtn').prop('disabled', true);
        //         $('#bluckAssignBlock').css({
        //             'pointer-events': 'none !important;'
        //         });
        //         $('.manifestGen,.bulk-label-btn').addClass('disabled');
        //     }
        // });

        // $(document).on('click', '.checkbox', function() {
        //     if ($(".table input[type=checkbox]:checked").length > 0) {
        //         $('#bluckAssignBtn').prop('disabled', false);
        //         $('#bluckAssignBlock').removeAttr('style');
        //         $('.manifestGen,.bulk-label-btn').removeClass('disabled');
        //     } else {
        //         $('#bluckAssignBtn').prop('disabled', true);
        //         $('#bluckAssignBlock').css({
        //             'pointer-events': 'none !important;'
        //         });
        //         $('.manifestGen,.bulk-label-btn').addClass('disabled');
        //     }
        // });

        // $(document).on('click', '#bluckAssignBtn', function() {

        //     var ids = [];
        //     $(".table input[type=checkbox]:checked").each(function(i) {
        //         if ($(this).val() != 'on')
        //             ids.push($(this).val());
        //     });
        //     window.open(
        //         "{{ url('retailer/shipment-label') }}/" + ids,
        //         '_blank' // <- This is what makes it open in a new window.
        //     );
        // })

        // $(document).on('click', '.getStatus', function() {
        //     let job_id = $(this).attr('job_id');
        //     let shipment_id = $(this).attr('_id');
        //     let url = "{{url('retailer/track-by-job')}}/" + job_id + '/' + shipment_id;
        //     var selector = $(this);
        //     $.ajax({
        //         url: url,
        //         type: 'GET',
        //         dataType: 'JSON',
        //         beforeSend: function() {
        //             selector.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).addClass('disabled');
        //         },
        //         success: function(res) {
        //             selector.html(`<i class="far fa-check-circle"></i>`).removeClass('disabled');
        //             Swal.fire(
        //                 `${res.status?'Success':'Error'}`,
        //                 res.msg,
        //                 `${res.status?'success':'error'}`,
        //             )
        //             if (res.status)
        //                 location.reload();
        //         }
        //     })
        // })



        // $(document).on('click', '.downloadPOD', function() {
        //     let lrn = $(this).attr('lrn');
        //     let url = "{{url('retailer/download-pod')}}/" + lrn;
        //     var selector = $(this);
        //     $.ajax({
        //         url: url,
        //         type: 'GET',
        //         dataType: 'JSON',
        //         beforeSend: function() {
        //             selector.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).addClass('disabled');
        //         },
        //         success: function(res) {
        //             selector.html(`<i class="fas fa-file-powerpoint"></i>`).removeClass('disabled');
        //             if (!res.status) {
        //                 Swal.fire(
        //                     `${res.status?'Success':'Error'}`,
        //                     res.msg,
        //                     `${res.status?'success':'error'}`,
        //                 )
        //             }
        //         }
        //     })
        // })

        // $(document).on('click', '.track', function() {

        //     let _id = $(this).attr('_id');
        //     let url = "{{ url('retailer/track-shipment/') }}/" + _id;
        //     let selector = $(this);
        //     $.ajax({
        //         url: url,
        //         type: "GET",
        //         dataType: 'JSON',
        //         beforeSend: function() {
        //             selector.html(
        //                 `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
        //             ).addClass('disabled');
        //         },
        //         success: function(res) {
        //             selector.html('<i class="fas fa-map-marker-alt"></i>').removeClass(
        //                 'disabled');
        //             /*Start Status message*/
        //             if (res.status || !res.status) {
        //                 alertMsg(res.status, res.msg, 2000, '', 'msg1');
        //             }
        //             /*End Status message*/
        //         }
        //     })
        // });


    });
    // var all_checked_arr = [];

    // $(document).on('click', '.delhiveryTrack', function() {
    //     let _id = $(this).attr('_id');
    //     var awb = $(this).attr('awb');
    //     var _this = $(this);
    //     $.ajax({
    //         url: "{{ url('retailer/shipment-track') }}/" + _id,
    //         method: 'GET',
    //         data: {
    //             'awb': awb // Use the variable 'awb' instead of "awb"
    //         },
    //         dataType: 'JSON',
    //         beforeSend: function() {
    //             _this.html(
    //                 ` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
    //             ).addClass('disabled');
    //         },
    //         success: function(res) {
    //             _this.html(`<i class="fas fa-truck-pickup"></i>`).removeClass('disabled');
    //             Swal.fire(
    //                 `${res.status?'Success':'Error'}!`,
    //                 res.msg,
    //                 `${res.status?'success':'error'}`,
    //             )
    //             if (res.status) {
    //                 setTimeout(() => {
    //                     location.reload();
    //                 }, 1000);
    //             }
    //         }
    //     });
    // });

    // $(document).on('click', '.cancel', function() {
    //     let _id = $(this).attr('_id');
    //     var _this = $(this);
    //     if (confirm('Are you sure you want to cancel Shipment')) {
    //         $.ajax({
    //             url: "{{url('retailer/shipment-cancel')}}/" + _id,
    //             method: 'GET',
    //             dataType: 'JSON',
    //             beforeSend: function() {
    //                 _this.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).addClass('disabled');
    //             },
    //             success: function(res) {
    //                 _this.html(`<i class="fas fa-truck-pickup"></i>`).removeClass('disabled');
    //                 Swal.fire(
    //                     `${res.status}!`,
    //                     res.msg,
    //                     `${res.status}`,
    //                 ).then(function() {
    //                     location.reload();
    //                 })
    //             }
    //         });
    //     }
    // })

    // //track b2c hstory
    // $(function() {
    //     $('body').on('click', '.track-history', function() {
    //         var _id = $(this).closest('tr').attr('order-id');
    //         console.log('_id ', _id);
    //         if (_id != '') {
    //             $.ajax({
    //                 type: 'GET',
    //                 url: "{{url('retailer/track-history')}}",
    //                 data: {
    //                     id: _id
    //                 },
    //                 dataType: 'json',
    //                 success: function(res) {
    //                     //trackhistory-b2bmodal
    //                     if (res.status) {
    //                         $('#trackhistory-modal').find('.modal-body').html(res.data);
    //                     } else {
    //                         $('#trackhistory-modal').find('.modal-body').html(res.msg);
    //                     }
    //                     $('#trackhistory-modal').modal('show');
    //                 }
    //             });
    //         }
    //     });
    // });
</script>
@endpush
@include('retailer.shipment.ship')
@include('retailer.shipment.import')
@include('retailer.shipment.charge')
@include('retailer.shipment.NDRModal')
@endsection