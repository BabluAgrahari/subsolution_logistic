@extends('admin.layouts.app')
@section('content')

<section class="content py-2">
    <div class="container-fluid">

        <div class="card card-default color-palette-box">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3">
                        <h6><i class="fa fa-square"></i>&nbsp;Weight Discount List </h6>
                    </div>
                    <div class="col-md-9">
                        <div class=" product-btn-group d-flex justify-content-end">
                            <button type="button" class="btn btn-success  btn-sm mr-2" data-toggle="modal" id="addWeightDiscount" data-target="#importstate"><i class="fas fa-plus-circle"></i>&nbsp;Add</button>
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
                                <th>Courier</th>
                                <th>From Weight</th>
                                <th>To Weight</th>
                                <th>Discount Amount</th>
                                <th>Discount Type</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lists as $key=>$list)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{ucwords(str_replace('_',' ',$list->Api->name??''))}}</td>
                                <td>{{$list->from_weight}} kg</td>
                                <td>{{$list->to_weight}} Kg</td>
                                <td>{{$list->discount}}</td>
                                <td>{{$list->discount_type}}</td>
                                <td>
                                    @if (!empty($list->status) && $list->status == 1)
                                    <a href="javascript:void(0);">
                                        <span class="badge badge-success activeVer" id="active_{{ $list->id }}" _id="{{ $list->id }}" val="0">Active</span></a>
                                    @else
                                    <a href="javascript:void(0)"><span class="badge badge-danger activeVer" id="active_{{ $key }}" _id="{{ $list->id }}" val="1">Inactive</span></a>
                                    @endif
                                </td>
                                <td><a href="javascript:void(0)" _id="{{$list->_id}}" class=" editPackage btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                                    <a href="javascript:void(0)" _id="{{$list->_id}}" class="btn btn-danger btn-sm remove"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                {{ $lists->appends($_GET)->links()}}
            </div>

        </div>

    </div>
</section>

@push('modal')

<div class="modal fade" id="packageModal" dta-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Add Package</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message"></div>
                <form id="package" action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div id="put"></div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Courier(Apis)</label>
                                <select name="api_id" id="api_id" class="form-control form-control-sm select2" style="width:100%">
                                    @foreach ($apis as $api)
                                    <option value="{{ $api->_id }}">{{ ucwords(str_replace('_',' ',$api->name)) }}</option>
                                    @endforeach
                                </select>
                                <span id="api_id_msg" class="custom-text-danger"></span>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>From Weight(kg)</label>
                                    <input type="text" name="from_weight" id="from_weight" class="form-control form-control-sm" placeholder="From Weight" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>To Weight(kg)</label>
                                    <input type="text" name="to_weight" id="to_weight" class="form-control form-control-sm" placeholder="To Weight" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Discount</label>
                                    <input type="text" name="discount" id="discount" class="form-control form-control-sm" placeholder="Discount Amount" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Discount Type</label>
                                    <select class="form-control form-control-sm" id="discount_type" name="discount_type">
                                        <option value="flat">Flat</option>
                                        <option value="persantage">Persantage</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Status</label>
                                    <select class="form-control form-control-sm" id="status" name="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 text-center">
                            <button type="submit" id="save" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i>&nbsp;Save</button>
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
    $('#select2').select2();
    $('#addWeightDiscount').click(function() {
        $('#staticBackdropLabel').html('Weight Discount');
        $('#save').html('Submit');
        $('form#package').attr('action', '{{url("admin/weight-discount")}}');
        $('form#package')[0].reset();
        $('#put').html('');
        $('#api_id').select2();
        $('#packageModal').modal('show');
    });




    $('form#package').submit(function(e) {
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
                $('#save').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`).attr('disabled', true);
            },
            success: function(res) {
                console.log(res);
                //hide loader
                $('#save').html('Save').removeAttr('disabled');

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
                    $('form#package').trigger('reset');
                if (res.status == true)
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
            }
        });
    });


    //for edit

    $('.editPackage').click(function(e) {
        e.preventDefault();
        let id = $(this).attr('_id');
        var sel = $(this);
        let url = "{{url('admin/weight-discount')}}/" + id + '/edit';
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'JSON',
            beforeSend: function() {
                sel.html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
            },
            success: function(res) {

                if (res.status) {
                    $('#api_id').val(res.record.api_id).select2();
                    $('#from_weight').val(res.record.from_weight);
                    $('#to_weight').val(res.record.to_weight);
                    $('#discount').val(res.record.discount);
                    $('#discount_type').val(res.record.discount_type);
                    $('#status').val(res.record.status);
                    $('#save').html('Update');
                    $('#staticBackdropLabel').html('Edit Package');
                    $('form#package').attr('action', '{{url("admin/weight-discount")}}/' + id);
                    $('#put').html('<input type="hidden" name="_method" value="PUT">');

                    $('#packageModal').modal('show');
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
        let url = "{{url('admin/package')}}/" + id;
        let tr = $(this).parent().parent();
        removeRecord(tr, url);

        // setTimeout(() => {
        //     location.reload();
        // }, 1000);
    })
</script>

@endpush
@endsection