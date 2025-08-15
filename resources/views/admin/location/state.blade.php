@extends('admin.layouts.app')
@section('content')

<section class="content py-2">
    <div class="container-fluid">

        <div class="card card-default color-palette-box">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3">
                        <h6><i class="fa fa-square"></i>&nbsp;State List </h6>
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
                                <th>State</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lists as $key=>$list)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$list->state}}</td>
                                <td><a href="javascript:void(0)" _id="{{$list->_id}}" class=" editstate btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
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

<div class="modal fade" id="importstate" dta-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Add State</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message"></div>
                <form id="state" action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div id="put"></div>

                    <div id="state_row" class="mb-2">
                        <div class="row">

                            <div class="form-group col-md-9">
                                <label>State<span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="state" id="stateid" placeholder="Enter state">
                                <span id="state_msg" class="text-danger"></span>
                            </div>

                            <div class="col-md-3 mt-3">
                                <button type="submit" id="savestate" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i>&nbsp;Save</button>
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
    $('#addstate').click(function() {
        $('#staticBackdropLabel').html('Add State');
        $('#savestate').html('Submit');
        $('form#state').attr('action', '{{url("admin/store-state")}}');
        $('form#state')[0].reset();
        $('#put').html('');
        $('#importstate').modal('show');
    });




    $('form#state').submit(function(e) {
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
                $('#savestate').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`).attr('disabled', true);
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
                    $('form#state').trigger('reset');
                if (res.status == true)
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
            }
        });
    });


    //for edit

    $('.editstate').click(function(e) {
        e.preventDefault();
        let id = $(this).attr('_id');
        var sel = $(this);
        let url = "{{url('admin/edit-state')}}/" + id;
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'JSON',
            beforeSend: function() {
                sel.html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
            },
            success: function(res) {

                if (res.status) {
                    $('#stateid').val(res.record.state_id);
                    $('#stateid').val(res.record.state);
                    $('#savestate').html('Update');
                    $('#staticBackdropLabel').html('Edit State');
                    $('form#state').attr('action', '{{url("admin/update-state")}}/' + id);
                    // $('#put').html('<input type="hidden" name="_method" value="PUT">');
                    
                    $('#importstate').modal('show');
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
        let url = "{{url('admin/delete-state')}}/" + id;
        let tr = $(this).parent().parent();
        removeRecord(tr, url);

        setTimeout(() => {
            location.reload();
        }, 1000);
    })
</script>

@endpush
@endsection