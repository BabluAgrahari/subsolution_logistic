@extends('admin.layouts.app')
@section('content')

<section class="content py-2">
    <div class="container-fluid">

        <div class="card card-default color-palette-box">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3">
                        <h6><i class="fa fa-square"></i>&nbsp;Courier List </h6>
                    </div>
                    <div class="col-md-9">
                        <div class=" product-btn-group d-flex justify-content-end">
                            <button type="button" class="btn btn-success  btn-sm mr-2" data-toggle="modal" id="add" data-target="#addBtn"><i class="fas fa-plus-circle"></i>&nbsp;Add</button>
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
                                <th>Courier</th>
                                <th>Type</th>
                                <th>Credentails</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($records as $key=>$list)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{!empty($list->lable)?$list->lable:ucwords(str_replace('_',' ',$list->name))}}
                                    <br>
                                    <small>{{ucwords(str_replace('_',' ',$list->parent_courier))}}</small>
                                </td>
                                <td>{{strtoupper($list->type)}}<br>
                                    {{strtoupper($list->credentails['shipment_mode']??'-')}}
                                </td>
                                <td>
                                    @if(!empty($list->credentails))
                                    <span class="text-success"><i class="fa-solid fa-check-double"></i></span>
                                    @else

                                    @endif
                                </td>
                                <td>@if($list->status)
                                    <span class="badge bg-success">Enable</span>
                                    @else
                                    <span class="badge bg-danger">Disabled</span>
                                    @endif
                                </td>
                                <td><a href="javascript:void(0)" _id="{{$list->_id}}" class="editCourier btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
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

<div class="modal fade" id="courierModal" dta-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Add Courier</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="message"></div>
                <form id="saveForm" action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div id="put"></div>
                    <input type="hidden" value="<?= $id ?? '' ?>" name="franchisee_id">
                    <div id="city_row" class="mb-2">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Courier <span class="text-danger">*</span></label>
                                <select name="courier" class="form-control form-control-sm" id="courier" required>
                                    <option value="">Select</option>
                                    @foreach(config('global.parentCourier') as $courier)
                                    <option value="{{strtolower($courier)}}">{{ucwords(str_replace('_',' ',$courier))}}</option>
                                    @endforeach
                                </select>
                                <span id="courier_msg" class="text-danger"></span>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Label <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="label" id="label" placeholder="Enter Label" required>
                                <span id="label_msg" class="text-danger"></span>
                            </div>

                            <div class="col-md-12" id="field">

                            </div>

                            <div class="form-group col-md-6">
                                <label>Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control form-control-sm" required>
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                                <span id="status_msg" class="text-danger"></span>
                            </div>

                            <div class="col-md-3" style="margin-top: 3px; margin-left: 175px;">
                                <button type="submit" id="saveBtn" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i>&nbsp;Save</button>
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
    $('.select2').select2();

    $(document).on('change', '#courier', function() {
        var courier = $(this).val();
        optionChange(courier, []);
    });

    function optionChange(courier, res) {

        $('#field').html('');
        if (courier == 'delhivery') {
            $('#field').html(`<div class="row">
        <div class="form-group col-md-6">
        <lable>Username <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.username??''}" name="username" id="username" placeholder="Enter Username" required>
        <span id="username_msg" class="text-danger"></span>
        </div>
        <div class="form-group col-md-6">
        <lable>Password <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.password??''}" name="password" id="password" placeholder="Enter Password" required>
        <span id="password_msg" class="text-danger"></span>
        </div>
        </div>`);
        } else if (courier == 'delhivery_small') {
            $('#field').html(`<div class="row">
        <div class="form-group col-md-6">
        <lable>Token <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.token??''}" name="token" id="token" placeholder="Token" required>
        <span id="token_msg" class="text-danger"></span>
        </div>
        <div class="form-group col-md-6">
        <lable>Shipment Mode <span class="text-danger">*</span></label>
        <select class="form-control form-control-sm" name="shipment_mode" id="shipment_mode" required>
        <option value="">Select</option>
        <option value="express" ${res?.credentails?.shipment_mode=='express'?'selected':''}>Express</option>
        <option value="surface" ${res?.credentails?.shipment_mode=='surface'?'selected':''}>Surface</option>
        </select>
        <span id="shipment_mode_msg" class="text-danger"></span>
        </div>
        </div>`);
        } else if (courier == 'bluedart') {
            $('#field').html(`<div class="row">
            <div class="form-group col-md-6">
        <lable>Type <span class="text-danger">*</span></label>
       <select class="form-control form-control-sm" name="type" id="type" required>
        <option value="">Select</option>
        <option value="b2c" ${res?.credentails?.type=='b2c'?'selected':''}>B2C</option>
        <option value="b2b" ${res?.credentails?.type=='b2b'?'selected':''}>B2B</option>
        </select>
        <span id="type_msg" class="text-danger"></span>
        </div>
        <div class="form-group col-md-6">
        <lable>Client Id <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.client_id??''}" name="client_id" id="client_id" placeholder="Client Id" required>
        <span id="client_id_msg" class="text-danger"></span>
        </div>
        <div class="form-group col-md-6">
        <lable>Client Secret <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-sm"  value="${res?.credentails?.client_secret??''}" name="client_secret" id="client_secret" placeholder="Client Secret" required>
        <span id="client_secret_msg" class="text-danger"></span>
        </div>
        
        <div class="form-group col-md-6">
        <lable>Customer Code <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.customer_code??''}" name="customer_code" id="customer_code" placeholder="Customer Code" required>
        <span id="customer_code_msg" class="text-danger"></span>
        </div>
        <div class="form-group col-md-6">
        <lable>Login Id <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.login_id??''}" name="login_id" id="login_id" placeholder="Login Id" required>
        <span id="login_id_msg" class="text-danger"></span>
        </div>

        <div class="form-group col-md-6">
        <lable>Licence Key <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.licence_key??''}" name="licence_key" id="licence_key" placeholder="Licence Key" required>
        <span id="licence_key_msg" class="text-danger"></span>
        </div>

        <div class="form-group col-md-6">
        <lable>Api Type <span class="text-danger">*</span></label>
        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.api_type??''}" name="api_type" id="api_type" placeholder="Api Type" required>
        <span id="api_type_msg" class="text-danger"></span>
        </div>

        <div class="form-group col-md-6">
            <lable>Origin Area <span class="text-danger">*</span></label>
            <input type="text" class="form-control form-control-sm" value="${res?.credentails?.origin_area??''}" name="origin_area" id="origin_area" placeholder="Origin Area" required>
            <span id="origin_area_msg" class="text-danger"></span>
            </div>

        <div class="form-group col-md-6">
            <lable>Tracking Licence Key </label>
            <input type="text" class="form-control form-control-sm" value="${res?.credentails?.tracking_licence_key??''}" name="tracking_licence_key" id="tracking_licence_key" placeholder="Tracking Licence Key" >
            <span id="tracking_licence_key_msg" class="text-danger"></span>
            </div>

             <div class="form-group col-md-6">
                <lable>Product Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control form-control-sm" value="${res?.credentails?.product_code??''}" name="product_code" id="product_code" placeholder="Product Code" required>
            <span id="product_code_msg" class="text-danger"></span>
            </div>

             <div class="form-group col-md-6">
            <lable>Pack Type </label>
            <input type="text" class="form-control form-control-sm" value="${res?.credentails?.pack_type??''}" name="pack_type" id="pack_type" placeholder="Pack Type" >
            <span id="pack_type_msg" class="text-danger"></span>
            </div>

        <div class="form-group col-md-6">
        <lable>Shipment Mode <span class="text-danger">*</span></label>
        <select class="form-control form-control-sm" name="shipment_mode" id="bluedart_shipment_mode" required>
        <option value="">Select</option>
        <option value="apex" ${res?.credentails?.shipment_mode=='apex'?'selected':''}>Apex</option>
        <option value="docx" ${res?.credentails?.shipment_mode=='docx'?'selected':''}>Docx</option>
        <option value="surface" ${res?.credentails?.shipment_mode=='surface'?'selected':''}>Surface</option>
        </select>
        <span id="shipment_mode_msg" class="text-danger"></span>
        </div>

        <div class="form-group col-md-6" id="bluedartHtml">
        </div>

        </div>`);
            bluedartCheckbox(res?.credentails?.shipment_mode, res?.sub_api);
        }
    }

    $(document).on('change', '#bluedart_shipment_mode', function() {
        var mode = $(this).val();
        bluedartCheckbox(mode, [])
    });

    function bluedartCheckbox(mode, sub_api) {
        console.log('sub_api', sub_api);
        if (mode == 'apex') {
            $('#bluedartHtml').html(`<lable><b>Sub Label</b></label>
        <br>
        <lable>
        <input type="checkbox" value="normal" name="sub_api1" id="sub_api1" ${sub_api?.normal?.name=='normal'?'checked':''}> Normal
        </label>
         <lable>
        <input type="checkbox" value="tdd" name="sub_api2" id="sub_api2" ${sub_api?.tdd?.name=='tdd'?'checked':''}> TDD
        </label>`);
        } else if (mode == 'docx') {
            $('#bluedartHtml').html(`<lable><b>Sub Label</b></label>
        <br>
        <lable>
        <input type="checkbox" value="normal" name="sub_api1" id="sub_api1" ${sub_api?.normal?.name=='normal'?'checked':''}> Normal
        </label>
         <lable>
        <input type="checkbox" value="tdd" name="sub_api2" id="sub_api2" ${sub_api?.tdd?.name=='tdd'?'checked':''}> TDD
        </label>
         <lable>
        <input type="checkbox" value="critical" name="sub_api3" id="sub_api3" ${sub_api?.critical?.name=='critical'?'checked':''}> Critical
        </label>`);
        } else {
            $('#bluedartHtml').html(``);
        }
    }

    $('#add').click(function() {
        $('#staticBackdropLabel').html('Add Courier');
        $('#saveBtn').html('Submit');
        $('form#saveForm').attr('action', '{{url("admin/franchisee-courier")}}');
        $('form#saveForm')[0].reset();
        $('#put').html('');
        $('#courierModal').modal('show');
    });


    $('form#saveForm').submit(function(e) {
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
                $('#saveBtn').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Saving`).attr('disabled', true);
            },
            success: function(res) {
                console.log(res);
                //hide loader
                $('#saveBtn').html('Save').removeAttr('disabled');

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
                alertMsg(res.status, res.msg, 2000);
                /*End Status message*/

                if (res.status == true) {
                    $('form#saveForm').trigger('reset');
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                }
            }
        });
    });

    //for edit
    $('.editCourier').click(function(e) {
        e.preventDefault();
        let id = $(this).attr('_id');
        var sel = $(this);
        let url = "{{url('admin/franchisee-courier-show')}}/" + id;
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'JSON',
            beforeSend: function() {
                sel.html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
            },
            success: function(res) {

                if (res.status) {
                    $('#courier').val(res.record.parent_courier);
                    $('#label').val(res.record.lable);
                    $('#status').val(res.record.status);

                    optionChange(res.record.parent_courier, res.record);
                    $('#saveBtn').html('Update');
                    $('#staticBackdropLabel').html('Edit Courier');
                    $('form#saveForm').attr('action', '{{url("admin/franchisee-courier")}}/' + id);
                    $('#put').html('<input type="hidden" name="_method" value="PUT">');
                    $('#courierModal').modal('show');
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