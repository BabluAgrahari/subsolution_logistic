@extends('admin.layouts.app')
@section('content')

<section class="content py-2">
    <div class="container-fluid">

        <div class="card card-default color-palette-box">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3">
                        <h6><i class="fa fa-square"></i>&nbsp;Package List </h6>
                    </div>
                    <div class="col-md-9">
                        <div class=" product-btn-group d-flex justify-content-end">
                            <button type="button" class="btn btn-success  btn-sm mr-2" data-toggle="modal" id="addPackage" data-target="#importstate"><i class="fas fa-plus-circle"></i>&nbsp;Add</button>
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
                                <th>Package</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lists as $key=>$list)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{ucwords(str_replace('_',' ',$list->Api->name??''))}}</td>
                                <td>{{$list->name}}</td>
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

                    <div id="state_row" class="mb-2">
                        <div class="row">

                            <div class="form-group col-md-8">
                                <label>Courier(Apis)</label>
                                <select name="api_id" id="api_id" class="form-control form-control-sm">
                                    @foreach ($apis as $api)
                                    <option value="{{ $api->_id }}">{{ ucwords(str_replace('_',' ',$api->name)) }}</option>
                                    @endforeach
                                </select>
                                <span id="api_id_msg" class="custom-text-danger"></span>
                            </div>
                            <div class="form-group col-md-8">
                                <label>Package<span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="name" id="name" placeholder="Enter Package Name">
                                <span id="state_msg" class="text-danger"></span>
                            </div>

                            <div class="col-md-3 mt-3">
                                <button type="submit" id="save" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i>&nbsp;Save</button>
                            </div>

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
    $('#addPackage').click(function() {
        $('#staticBackdropLabel').html('Add Package');
        $('#save').html('Submit');
        $('form#package').attr('action', '{{url("admin/package")}}');
        $('form#package')[0].reset();
        $('#put').html('');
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
        let url = "{{url('admin/package')}}/" + id + '/edit';
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'JSON',
            beforeSend: function() {
                sel.html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
            },
            success: function(res) {

                if (res.status) {
                    $('#name').val(res.record.name);
                    $('#api_id').val(res.record.api_id);
                    $('#save').html('Update');
                    $('#staticBackdropLabel').html('Edit Package');
                    $('form#package').attr('action', '{{url("admin/package")}}/' + id);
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