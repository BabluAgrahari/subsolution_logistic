@extends('admin.layouts.app')
@section('content')
@section('title', 'Outlet Charges')

<div class="row">
    <div class="col-12 mt-2">
        <div class="card">
            <div class="card-header">
                <!-- <h3 class="card-title">Charges</h3>
                <div class="card-tools">
                    <a href="javascript:void(0);" outlet_id='{{ $id }}' class="btn btn-sm btn-success mr-1" id="add_bank_charges"><i class="fas fa-plus-circle"></i>&nbsp;Add</a>
                    <a href="{{ url('admin/outlets') }}" class="btn btn-sm btn-warning"><i class="fas fa-arrow-alt-circle-left"></i>&nbsp;Back</a>
                </div> -->

                <div class="row">
                    <div class="col-md-8">
                        <ul class="nav nav-pills">
                            <li class="nav-item">
                                <a class="nav-link status {{$type=='weight'?'active':''}}" href="{{url('admin/outlet-charges')}}/{{$id}}/weight">Weight Charges</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link  {{$type=='insurance'?'active':''}}" href="{{url('admin/outlet-charges')}}/{{$id}}/insurance">Insurance Charges</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link  {{$type=='agreement'?'active':''}}" href="{{url('admin/outlet-charges')}}/{{$id}}/agreement">Agreement Charges</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link  {{$type=='other-charges'?'active':''}}" href="{{url('admin/outlet-charges')}}/{{$id}}/other-charges">Other Charges</a>
                            </li>
                             @if (Auth::user()->isSupperAdmin())
                            <li class="nav-item">
                                <a class="nav-link  {{$type=='b2c_charge'?'active':''}}" href="{{url('admin/outlet-charges')}}/{{$id}}/b2c_charge">B2C Charges</a>
                            </li>
                            @endif
                            <!-- <li class="nav-item">
                                <a class="nav-link status" type="shipped" href="javascript:void(0);">Fual Charges</a>
                            </li> -->
                        </ul>
                    </div>
                    <div class="col-md-4 text-right">
                        <a href="{{ url('admin/outlets') }}" class="btn btn-sm btn-warning"><i class="fas fa-arrow-alt-circle-left"></i>&nbsp;Back</a>
                        <a href="javascript:void(0);" outlet_id='{{ $id }}' class="btn btn-sm btn-success" id="add-charges"><i class="fas fa-plus-circle"></i>&nbsp;Add</a>
                    </div>
                </div>
            </div>

            <!-- /.card-header -->
            <div class="card-body py-4">
                <div class="table-responsive">
                    <table id="table" class="table table-hover table-sm text-nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                @if($type=='weight' || $type=="b2c_charge")
                                <th>API Name</th>
                                <th>CFT</th>
                                @if($type=='b2c_charge')
                                <th>Distance</th>
                                @else
                                <th>From Zone</th>
                                <th>To Zone</th>
                                @endif
                                <th>Minimum Weight</th>
                                <th>Weight Charge</th>
                                <th>Addon Weight</th>
                                <th>Addon Charge</th>
                                @elseif($type=='insurance')
                                <th>Insurance Type</th>
                                <th>From Amount</th>
                                <th>To Amount</th>
                                <th>Charges</th>
                                @elseif($type == 'other-charges')
                                <th>Other Charges</th>
                                <th>Min KG</th>
                                <th>Max Kg</th>
                                <th>Charge</th>
                                <th>Charge type</th>
                                @elseif($type == 'agreement')
                                <th>API Name</th>
                                <th>Type</th>
                                <th>Charges</th>
                                <th>COD</th>
                                @endif
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lists as $key => $list)
                            <tr>
                                <td>{{ ++$key }}</td>
                                @if($type=='weight' || $type=="b2c_charge")
                                <td>{{ucwords(str_replace('_',' ',$list->api))}}</td>
                                <td>{{$list->cft}}</td>
                                @if($type=='b2c_charge')
                                <td>{{$list->from_km}} - {{$list->to_km}} KM</td>
                                @else
                                <td>{{ucwords($list->FronZone->name ?? '')}}</td>
                                <td>{{ucwords($list->ToZone->name ?? '')}}</td>
                                @endif
                                <td>{{$list->minimum_weight}}</td>
                                <td>{!! mSign($list->weight_charge) !!}</td>
                                <td>{{$list->addon_weight}}</td>
                                <td>{!! mSign($list->addon_charge) !!}</td>
                                @elseif($type=='insurance')
                                @php
                                $inc_type = (int)$list->inc_type == 1 ? 'Owner Risk' : 'Carrier Risk';
                                @endphp
                                <td>{{$inc_type}}</td>
                                <td>{!! mSign($list->from_amount) !!}</td>
                                <td>{!! mSign($list->to_amount) !!}</td>
                                <td>{{$list->charge}} ({{$list->charge_type=='flat'?'Flat':"%"}})</td>
                                @elseif($type=='other-charges')
                                <td>{{$list->other_type}}</td>
                                <td>{{$list->min_kg}}</td>
                                <td>{{$list->max_kg}}</td>
                                <td>{{$list->charge}}</td>
                                <td>{{$list->charge}} ({{$list->charge_type=='flat'?'Flat':"%"}})</td>
                                @elseif($type=='agreement')
                                <td>{{ucwords(str_replace('_',' ',$list->api))}}</td>
                                <td>{{strtoupper($list->agreement_type)}}</td>
                                <td>@if($list->charge)
                                    {{$list->charge}}({{$list->charge_type=='flat'?'Flat':"%"}})
                                    @endif
                                </td>
                                <td>{!! $list->min_cod_charge?'Flat - '.mSign($list->min_cod_charge):'' !!} <br> {{$list->cod_charge_per?'Per(%) - '.$list->cod_charge_per:''}}</td>
                                @endif
                                <td>
                                    @if (!empty($list->status) && $list->status == 1)
                                    <a href="javascript:void(0);">
                                        <span class="badge badge-success activeVer" id="active_{{ $list->id }}" _id="{{ $list->id }}" val="0">Active</span></a>
                                    @else
                                    <a href="javascript:void(0)"><span class="badge badge-danger activeVer" id="active_{{ $key }}" _id="{{ $list->id }}" val="1">Inactive</span></a>
                                    @endif
                                </td>
                                <td>
                                    <a href="javascript:void(0);" style="font-size: 15px;" class="text-info edit" _id="{{ $list->id }}" data-toggle="tooltip" data-placement="bottom" title="Edit"><i class="far fa-edit"></i></a>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /.card-body -->

        </div>
        <!-- /.card -->
    </div>
</div>
<!-- /.row -->

@push('modal')
<!-- Modal -->
@include('admin.outlet.model')

<script>
    /*start form submit functionality*/
    $("form#add_bank_charges").submit(function(e) {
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
                $('.cover-loader-modal').removeClass('d-none');
                $('#bank_charges').hide();
            },
            success: function(res) {
                //hide loader
                $('.cover-loader-modal').addClass('d-none');
                $('#bank_charges').show();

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
                    $('form#add_bank_charges')[0].reset();
                    setTimeout(function() {
                        location.reload();
                    }, 2000)

                }
            }
        });
    });

    /*end form submit functionality*/

    $(document).on('click', '.activeVer', function() {
        var id = $(this).attr('_id');
        var val = $(this).attr('val');
        var key = $(this).attr('key');

        $.ajax({
            'url': "{{ url('admin/outlet-charges-status') }}/" + id + "/" + key + "/" + val,
            data: {},
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.val == 1) {
                    $('#active_' + key).text('Active');
                    $('#active_' + key).attr('val', '0');
                    $('#active_' + key).removeClass('badge-danger');
                    $('#active_' + key).addClass('badge-success');
                } else {
                    $('#active_' + key).text('Inactive');
                    $('#active_' + key).attr('val', '1');
                    $('#active_' + key).removeClass('badge-success');
                    $('#active_' + key).addClass('badge-danger');
                }
                Swal.fire(
                    `${res.status}!`,
                    res.msg,
                    `${res.status}`,
                )
            }
        });


    });
</script>
@endpush


@endsection