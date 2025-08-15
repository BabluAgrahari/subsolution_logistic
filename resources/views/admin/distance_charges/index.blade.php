@extends('admin.layouts.app')
@section('content')

<section class="content py-2">
    <div class="container-fluid">

        <div class="card card-default color-palette-box">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3">
                        <h6><i class="fa fa-square"></i>&nbsp;Distance Charges </h6>
                    </div>
                    <div class="col-md-9">
                        <div class=" product-btn-group d-flex justify-content-end">
                            <button type="button" class="btn btn-success  btn-sm mr-2" data-toggle="modal" id="addstate" data-target="#importstate"><i class="fas fa-plus-circle"></i>&nbsp;Add</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body pt-1">
                <div class="table-responsive p-0">
                    <table class="table table-head-fixed text-nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>API Name</th>
                                <th>CFT</th>
                                <th>Distance</th>
                                <th>Minimum Weight</th>
                                <th>Weight Charge</th>
                                <th>Addon Weight</th>
                                <th>Addon Charge</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($records as $key=>$list)
                            <tr>
                                <td>{{++$key}}</td>

                                <td>{{ucwords(str_replace('_',' ',$list->api))}}</td>
                                <td>{{$list->cft ?? ''}}</td>
                                <td>{{$list->from_km}} - {{$list->to_km}} KM</td>
                                <td>{{$list->minimum_weight}}</td>
                                <td>{!! mSign($list->weight_charge) !!}</td>
                                <td>{{$list->addon_weight}}</td>
                                <td>{!! mSign($list->addon_charge) !!}</td>
                                <td>
                                    @if (!empty($list->status) && $list->status == 1)
                                    <a href="javascript:void(0);">
                                        <span class="badge badge-success activeVer" id="active_{{ $list->id }}" _id="{{ $list->id }}" val="0">Active</span></a>
                                    @else
                                    <a href="javascript:void(0)"><span class="badge badge-danger activeVer" id="active_{{ $key }}" _id="{{ $list->id }}" val="1">Inactive</span></a>
                                    @endif
                                </td>
                                <td><a href="javascript:void(0)" _id="{{$list->_id}}" class="editWeightDiscount btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                                    <a href="javascript:void(0)" _id="{{$list->_id}}" class="btn btn-danger btn-sm remove"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                {{ $records->appends($_GET)->links()}}
            </div>

        </div>

    </div>
</section>

@push('modal')

<div class="modal fade" id="weightDiscountModal" dta-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Add Distance Charge</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message"></div>
                <form id="weightDiscount" action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div id="put"></div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Apis</label>
                            <select name="api" id="api" class="form-control form-control-sm select2" style="width:100% !important;" required>
                                <option value="">Select API</option>
                                @foreach ($apis as $api)
                                <option value="{{ $api->name }}">{{ ucwords(str_replace('_',' ',$api->name)) }}</option>
                                @endforeach
                            </select>
                            <span id="api_id_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>CFT</label>
                            <select name="cft" id="cft" class="form-control form-control-sm" required>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                            </select>
                        </div>

                        <div class="form-group col-md-6">
                            <label>From KM</label>
                            <input type="number" name="from_km" id="from_km" class="form-control-sm form-control" placeholder="From KM" required>
                            <span id="from_km_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>To KM</label>
                            <input type="number" name="to_km" id="to_km" class="form-control-sm form-control" placeholder="To KM" required>
                            <span id="to_km_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Minimum Weight(kg)</label>
                            <input type="text" name="minimum_weight" id="minimum_weight" class="form-control form-control-sm" placeholder="Minimum Weight" required>
                            <span id="min_weight_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Addon Weight(kg)</label>
                            <input type="text" name="addon_weight" id="addon_weight" class="form-control form-control-sm" placeholder="Addon Weight" required>
                            <span id="max_weight_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Weight Charges</label>
                            <input type="text" name="weight_charge" id="weight_charge" class="form-control form-control-sm" placeholder="Weight Charges" required>
                            <span id="charges_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Addon Charges</label>
                            <input type="text" name="addon_charge" id="addon_charge" class="form-control form-control-sm" placeholder="Addon Charges" required>
                            <span id="charges_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Status</label>
                            <select name="status" id="status" class="form-control form-control-sm">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-12 text-center">
                            <button type="submit" id="savestate" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i>&nbsp;Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endpush


@push('custom-script')
<script>
    $('#addstate').click(function() {
        $('#staticBackdropLabel').html('Add Distance Charge');
        $('#savestate').html('Save');
        $('form#weightDiscount').attr('action', '{{url("admin/distance-charge")}}');
        $('form#weightDiscount')[0].reset();
        $('#put').html('');
        $('#weightDiscountModal').modal('show');
    });


    $('form#weightDiscount').submit(function(e) {
        e.preventDefault();
        formData = new FormData(this);
        let url = $(this).attr('action');
        // $('.cover-loader').removeClass('d-none');
        // $('.h-body').addClass('d-none');

        $.ajax({
            type: "POST",
            url: url,
            data: formData,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $('#savestate').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving...`).attr('disabled', true);
            },
            success: function(res) {
                console.log(res);
                //hide loader
                $('#savestate').html('Save').removeAttr('disabled');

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

                if (res.status)
                    $('form#weightDiscount').trigger('reset');
                if (res.status == true)
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
            }
        });
    });


    //for edit

    $('.editWeightDiscount').click(function(e) {
        e.preventDefault();
        let id = $(this).attr('_id');
        var sel = $(this);
        let url = "{{url('admin/distance-charge')}}/" + id + '/edit';
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'JSON',
            beforeSend: function() {
                sel.html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
            },
            success: function(res) {

                if (res.status) {

                    $('#from_km').val(res.data.from_km);
                    $('#to_km').val(res.data.to_km);
                    $('#api').val(res.data.api).select2();
                    $('#minimum_weight').val(res.data.minimum_weight);
                    $('#weight_charge').val(res.data.weight_charge);
                    $('#addon_weight').val(res.data.addon_weight);
                    $('#addon_charge').val(res.data.addon_charge);
                    $('#cft').val(res.data.cft);
                    $('[name="status"]').val(res.data.status);

                    $('form#weightDiscount').attr('action', '{{url("admin/distance-charge")}}/' + id);

                    $('#put').html('<input type="hidden" name="_method" value="PUT">');

                    $('#staticBackdropLabel').html('Edit Distance Charge');
                    $('#savestate').html('Update');

                    $('#weightDiscountModal').modal('show');
                }
                sel.html('<i class="fas fa-edit"></i>').removeAttr('disabled');
            }
        });
    });
</script>

<script>
    $(document).on('click', '.remove', function(e) {
        e.preventDefault(0);
        let id = $(this).attr('_id');
        let url = "{{url('admin/distance-charge')}}/" + id;
        let tr = $(this).parent().parent();
        removeRecord(tr, url);

        setTimeout(() => {
            // location.reload();
        }, 1000);
    })
</script>

@endpush
@endsection