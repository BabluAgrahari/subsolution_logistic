@extends('admin.layouts.app')
@section('content')

<section class="content py-2">
    <div class="container-fluid">

        <div class="card card-default color-palette-box">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3">
                        <h6><i class="fa fa-square"></i>&nbsp;City List </h6>
                    </div>
                    <div class="col-md-9">
                        <div class=" product-btn-group d-flex justify-content-end">
                            <button type="button" class="btn btn-success  btn-sm mr-2" data-toggle="modal" id="addcity" data-target="#importcity"><i class="fas fa-plus-circle"></i>&nbsp;Add</button>
                            <button type="button" class="btn btn-primary  btn-sm mr-2" data-toggle="modal" data-target="#import"><i class="fas fa-file-import"></i>&nbsp;Import</button>
                            @if(!empty($filter))
                            <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                            @else
                            <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body pt-1">
                <div class="row mb-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
                    <div class="col-md-12 ml-auto">
                        <form action="{{url('admin/city')}}" method="GET">
                            <div class="row" style="margin-top: 10px;">

                                <div class="col-md-3">
                                    <select class="form-control form-control-sm state_id select2" name="state_id" style="width: 100%;">
                                        <option value="">Select State</option>
                                        @foreach($states as $state)
                                        <option value="{{$state->_id}}" {{ !empty($filter['state_id']) && $filter['state_id']== $state->_id?'selected':''}}>{{$state->state}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-sm" placeholder="City" value="<?= !empty($filter['city']) ? $filter['city'] : '' ?>" name="city" />
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-success btn-sm "><i class="fas fa-search"></i>&nbsp;Search</button>
                                    <a href="{{ url('admin/city') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
                <div class="table-responsive p-0">
                    <table class="table table-head-fixed text-nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>State</th>
                                <th>City</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lists as $key=>$list)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$list->state['state'] ?? ''}}</td>
                                <td>{{$list->city}}</td>
                                <td><a href="javascript:void(0)" _id="{{$list->_id}}" class=" editcity btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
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

<div class="modal fade" id="importcity" dta-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Add City</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message"></div>
                <form id="city" action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div id="put"></div>

                    <div id="city_row" class="mb-2">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>State<span class="text-danger">*</span></label>
                                <select name="state_id" id="stateid" class="form-control form-control-sm">
                                    <option value="">Select state</option>
                                    @foreach($states as $state)
                                    <option value="{{$state->_id}}">{{$state->state}}</option>
                                    @endforeach
                                </select>
                                <span id="state_id_msg" class="text-danger"></span>
                            </div>

                            <div class="form-group col-md-6">
                                <label>City<span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="city" id="cityid" placeholder="Enter city">
                                <span id="city_msg" class="text-danger"></span>
                            </div>

                            <div class="col-md-3" style="margin-top: 3px; margin-left: 175px;">
                                <button type="submit" id="savecity" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i>&nbsp;Save</button>
                            </div>

                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endpush

@push('modal')

<div class="modal fade" id="import" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Import City</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message"></div>
                <form id="importSave" action="{{url('admin/import-file')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12"><a href="{{asset('city.csv')}}" class="text-primary">Click Here</a> to Download Import sample File.</div>
                        <div class="form-group col-md-6">
                            <label for="">Select State <span class="text-danger">*</span></label>
                            <select name="state" id="stateid" class="form-control form-control-sm">
                                <option value="">Select state</option>
                                @foreach($states as $state)
                                <option class="stateid" value="{{$state->_id}}">{{$state->state}}</option>
                                @endforeach
                            </select>
                            <span id="state_msg" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="">Upload File (CSV Only)<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="file" class="form-control form-control-sm custom-file-input" id="exampleInputFile" accept="csv">
                                    <label class="custom-file-label" style="height: 34px;" for="exampleInputFile">Choose file</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" style="margin-top: 3px; margin-left: 175px;">
                            <button type="submit" class="btn btn-sm btn-success" id="importBtn"><i class="fas fa-file-import"></i>&nbsp;Import</button>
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
    $('.select2').select2();
    $('form#importSave').submit(function(e) {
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
                $('#importBtn').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Importing...`).attr('disabled', true);
            },
            success: function(res) {

                console.log(res);
                $('#importBtn').html('<i class="fas fa-file-import"></i>&nbsp;Import').removeAttr('disabled');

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
                if (res.status == 'success' || res.status == 'error') {
                    Swal.fire(
                        `${res.status}!`,
                        res.msg,
                        `${res.status}`,
                    )
                }
                /*End Status message*/

                if (res.status) {
                    $('form#importSave').trigger('reset');
                    location.reload();
                }
            }
        });
    });


    $('#addcity').click(function() {
        $('#staticBackdropLabel').html('Add City');
        $('#savecity').html('Submit');
        $('form#city').attr('action', '{{url("admin/store-city")}}');
        $('form#city')[0].reset();
        $('#put').html('');
        $('#importcity').modal('show');
    });




    $('form#city').submit(function(e) {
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
                $('#savecity').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`).attr('disabled', true);
            },
            success: function(res) {
                console.log(res);
                //hide loader
                $('#savecity').html('Save').removeAttr('disabled');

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
                    $('form#city').trigger('reset');
                if (res.status == true)
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
            }
        });
    });


    //for edit

    $('.editcity').click(function(e) {
        e.preventDefault();
        let id = $(this).attr('_id');
        var sel = $(this);
        let url = "{{url('admin/edit-city')}}/" + id;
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
                    $('#cityid').val(res.record.city);
                    $('#savecity').html('Update');
                    $('#staticBackdropLabel').html('Edit state');
                    $('form#city').attr('action', '{{url("admin/update-city")}}/' + id);
                    // $('#put').html('<input type="hidden" name="_method" value="PUT">');

                    $('#importcity').modal('show');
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
        let url = "{{url('admin/delete-city')}}/" + id;
        let tr = $(this).parent().parent();
        removeRecord(tr, url);

        setTimeout(() => {
            location.reload();
        }, 1000);
    })
</script>

@endpush
@endsection