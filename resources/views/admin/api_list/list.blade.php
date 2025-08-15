@extends('admin.layouts.app')

@section('content')
<style>
    .btn-default {
        color: #444 !important;
    }


    .tags-input-wrapper {
        background: transparent;
        padding: 3px;
        border-radius: 3px;
        border: 1px solid #ccc;
    }

    .tags-input-wrapper input {
        border: none;
        background: transparent;
        outline: none;
        width: 140px;
        margin-left: 8px;
    }

    .tags-input-wrapper .tag {
        display: inline-block;
        background-color: #e4e7ea;
        color: black;
        border-radius: 40px;
        padding: 0px 3px 0px 7px;
        margin-right: 5px;
        margin-bottom: 5px;
        /* box-shadow: 0 5px 15px -2px rgba(250, 14, 126, .7) */
    }

    .tags-input-wrapper .tag a {
        margin: 0 7px 3px;
        display: inline-block;
        cursor: pointer;
    }

    INPUT[type=checkbox]:focus {
        outline: 1px solid rgba(0, 0, 0, 0.2);
    }

    INPUT[type=checkbox] {
        background-color: #DDD;
        border-radius: 2px;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        width: 17px;
        height: 17px;
        cursor: pointer;
        position: relative;
        top: 5px;
    }

    INPUT[type=checkbox]:checked {
        background-color: #2fc296;
        background: #2fc296 url("data:image/gif;base64,R0lGODlhCwAKAIABAP////3cnSH5BAEKAAEALAAAAAALAAoAAAIUjH+AC73WHIsw0UCjglraO20PNhYAOw==") 3px 3px no-repeat;
    }
</style>
<div class="row">
    <div class="col-md-12"></div>
    <div class="col-12 mt-2 ml-auto mr-auto">
        <h5>Apis List</h5>

        @foreach ($apis as $key => $api)
        <div class="card p-3">
            <form id="update-api" method="post">
                <div class="row">
                    <input type="hidden" name="id" value="{{ $api->_id }}">
                    <div class="col-md-4">
                        <div>
                            <strong>Api
                                Name:&nbsp;&nbsp;&nbsp;</strong><span>{{ !empty($api->lable) ? ucwords($api->lable) : $api->name }}</span>
                        </div>
                        <div>
                            <strong>Api URL:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong><span>{{ $api->api }}</span>
                        </div>
                        <br>
                        <div>
                            @if (!empty($api->credentails['shipment_mode']))
                            <b>Shipment Mode :</b> {{ strtoupper($api->credentails['shipment_mode']??'') }}
                            @endif
                        </div>
                        <div>
                            @if (!empty($api->credentails))
                            <b>Credentails :</b> <i class="text-success fa-solid fa-check-double"></i>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label>Email<small>(, seprated)</small></label>
                        <div class="input-group mb-2">
                            <input type="text" name="email" class="form-control form-control-sm" value="" id="email-{{$api->_id}}" placeholder="Enter Email">&nbsp;

                            <button type="submit" class="btn btn-sm btn-success " title="Update">
                                Update
                            </button>
                        </div>

                    </div>


                    <!-- <div class="col-md-1"> -->
                    {{-- @foreach ($retailers as $retailer)
                                            <input class="" type="checkbox" name="retailer_ids[]" value="{{ $retailer->_id }}" class="red-input" {{ (!empty($api->retailer_ids) && in_array($retailer->_id,$api->retailer_ids))?'checked':''}}>
                    <span for="" class="">{{ ucwords($retailer->full_name) }}</span>
                    @endforeach --}}

                    <!-- </div> -->
                    <!-- <div class="col-md-1"></div> -->

                    <div class="col-md-1">
                        @if (!empty($api->type))
                        <b>Type :</b> {{ strtoupper($api->type) }}<br>
                        @endif
                        @if (!empty($api->parent_courier))
                        <b>P Courier :</b> {{ strtoupper($api->parent_courier) }}
                        @endif

                    </div>

                    <div class="col-md-3">
                        <div class="float-right">

                            @if(Auth::user()->isSupperAdmin())
                            <input type="checkbox" class="btn-xs" name="status" id="status"
                                data-toggle="switchbutton" data-onlabel="Enable" data-offlabel="Disabled"
                                data-onstyle="success" data-offstyle="danger" {{ $api->status ? 'checked' : '' }}>
                                @endif
                            <button type="submit" class="btn btn-sm btn-danger allocate-retailer"
                                _id="{{ $api->_id }}"><i class="far fa-check-square"></i>&nbsp;Assign</button>
                           
                                @if(Auth::user()->isSupperAdmin())
                                <a href="javascript:void(0);" name="{{ !empty($api->lable) ? ucwords($api->lable) : $api->name }}" class="btn btn-sm btn-info edit"
                                api_id="{{ $api->_id }}">Edit</a>
                                @endif
                        </div>
                    </div>

                </div>
                <!-- <div class="row">
                               <div class="col-md-4"><button type="button" id="blance{{ $key }}" class="btn btn-secondary btn-xs check-blance">Check Blance</button></div>
                            <div class="col-md-8" id="show-blance{{ $key }}"></div>
                         </div> -->
            </form>
            @if (!empty($api->sub_api))
            <div class="card-footer d-flex">
                @foreach ($api->sub_api as $key => $sapi)
                <div class="mr-2">
                    <p><b>{{ strtoupper($key) }}:</b><br>
                        <small><span><b>Weight(kg):</b>{{ $sapi['weight'] ?? '' }}</span>
                            <span><b>Charge:</b>{{ $sapi['charge'] ?? '' }}</span></small>
                    </p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endforeach
    </div>
</div>
<!-- /.row -->

@push('modal')
<!-- Modal -->
<div class="modal fade" id="allocate_retailer_modal" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="heading_bank">Outlet List</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="cover-loader-modal d-none">
                <div class="loader-modal"></div>
            </div>

            <div class="modal-body" id="allocate_retailer">
                <form id="allocate_retailer_account" action="{{ url('admin/a-save-allocate-retailer') }}"
                    method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-12" id="">
                            <input type="hidden" id="r_id" name="id">
                            <div id="retailer1"></div>
                            <div class="form-group mt-3 text-center">
                                <input type="submit" class="btn btn-success btn-sm" id="submit_bank_account"
                                    value="Submit">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="heading_bank">Edit Api</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="courierName"></div>
                <form id="saveForm" action="{{ url('admin/update-api') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-12" id="">
                            <input type="hidden" id="api_id" name="id">

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Courier Type</label>
                                    <select class="form-control form-control-sm" name="type" id="type">
                                        <option value="">Select</option>
                                        <option value="b2b">B2B</option>
                                        <option value="b2c">B2C</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Parent Courier</label>
                                    <select class="form-control form-control-sm" name="parent_courier" id="parent_courier" required>
                                        <option value="">Select</option>
                                        <option value="delhivery">Delhivery</option>
                                        <option value="delhivery_small">Delhivery Small</option>
                                        <option value="bluedart">Bluedart</option>
                                        <option value="eshipz">EshipZ</option>
                                        <option value="intargos">Intargos</option>
                                        <option value="parcelx">Parcelx</option>
                                    </select>
                                </div>
                                <div class="col-md-12" id="field">
                                </div>
                            </div>

                            <div class="form-group mt-3 text-center">
                                <button type="submit" class="btn btn-success btn-sm" id="saveBtn">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.edit', function() {
        var id = $(this).attr('api_id');
        $('#api_id').val(id);
        var selected = $(this);
        var name = $(this).attr('name');
        var url = "{{ url('admin/edit-api') }}/" + id;
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'JSON',
            beforeSend: function() {
                selected.html(
                    `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                ).attr('disabled', true);
            },
            success: function(res) {
                selected.html('Edit').removeAttr('disabled');
                if (res.status) {
                    optionChange(res.record.parent_courier, res.record);
                    $('#type').val(res.record.type);
                    $('#parent_courier').val(res.record.parent_courier);
                    $('#courierName').html(`<h5>${name}</h5>`);
                    $('#editModal').modal('show');
                } else {
                    Swal.fire(
                        `${res.status}!`,
                        res.msg,
                        `${res.status}`,
                    )
                }
            }
        })
    });

    /*start form submit functionality*/
    $("form#saveForm").submit(function(e) {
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
                $('#saveBtn').html(
                    `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                ).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#saveBtn').html('Save').removeAttr('disabled');

                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                if (res.validation) {
                    $.each(res.validation, (index, msg) => {
                        $(`#${index}_msg`).html(`${msg}`);
                    })
                    return false;
                }
                /*Start Validation Error Message*/

                /*Start Status message*/
                Swal.fire(
                    `${res.status?'Success':'Error'}!`,
                    res.msg,
                    `${res.status?'success':'error'}`,
                )
                /*End Status message*/

                //for reset all field
                if (res.status) {
                    $('form#saveForm')[0].reset();
                    setTimeout(function() {
                        location.reload();
                    }, 1000)
                }
            }
        });
    });
    /*end form submit functionality*/


    $(document).on('change', '#parent_courier', function() {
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
        } else if (courier == 'parcelx') {
            $('#field').html(`<div class="row">
                <div class="form-group col-md-6">
                <lable>Commission % <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm" value="${res?.commission??''}" name="commission" id="commission" placeholder="Enter Commission" required>
                <span id="commission_msg" class="text-danger"></span>
                </div>
                </div>`);
        } else if (courier == 'eshipz') {
            $('#field').html(`<div class="row">
                
                <div class="form-group col-md-6">
                <lable>Token <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm" value="${res?.credentails?.token??''}" name="token" id="token" placeholder="Token" required>
                <span id="token_msg" class="text-danger"></span>
                </div>
                <div class="form-group col-md-6">
                <lable>Vendor Id <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm" value="${res?.credentails?.vendor_id??''}" name="vendor_id" id="vendor_id" placeholder="Vendor Id" required>
                <span id="login_id_msg" class="text-danger"></span>
                </div>

                <div class="form-group col-md-6">
                <lable>Shipment Mode <span class="text-danger">*</span></label>
                <select class="form-control form-control-sm" name="shipment_mode" id="shipment_mode" required>
                <option value="">Select</option>
                <option value="air" ${res?.credentails?.shipment_mode=='air'?'selected':''}>Air</option>
                <option value="surface" ${res?.credentails?.shipment_mode=='surface'?'selected':''}>Surface</option>
                </select>
                <span id="shipment_mode_msg" class="text-danger"></span>
                </div>
                </div>`);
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


    $(document).on('click', '#blance0', function(e) {
        var url = "{{ url('get-blance0') }}";
        $.ajax({
            url: url,
            method: 'get',
            dataType: "json",
            crossDomain: true,
            success: function(res) {
                $('#show-blance0').html('<b>Avaliable Blance-&nbsp;&nbsp;</b>' + res.blance);
            },
            error: function(error) {
                console.log(error)
            }
        });
    });

    $(document).on('click', '#blance1', function(e) {
        var url = "{{ url('get-blance1') }}";
        $.ajax({
            url: url,
            method: 'get',
            dataType: "json",
            crossDomain: true,
            success: function(res) {
                $('#show-blance1').html('<b>Avaliable Blance-&nbsp;&nbsp;</b>' + res.blance);
            },
            error: function(error) {
                console.log(error)
            }
        });
    });

    $(document).on('click', '#blance2', function(e) {
        var url = "{{ url('get-blance2') }}";
        alert('Balance Check service not Avaliable.');
        return false;
        $.ajax({
            url: url,
            method: 'get',
            dataType: "json",
            crossDomain: true,
            success: function(res) {
                $('#show-blance2').html('<b>Avaliable Blance-&nbsp;&nbsp;</b>' + res.blance);
            },
            error: function(error) {
                console.log(error)
            }
        });
    });


    $(document).on('click', '#blance3', function(e) {
        var url = "{{ url('get-blance2') }}";
        alert('Balance Check service not Avaliable.');
        return false;
        $.ajax({
            url: url,
            method: 'get',
            dataType: "json",
            crossDomain: true,
            success: function(res) {
                $('#show-blance2').html('<b>Avaliable Blance-&nbsp;&nbsp;</b>' + res.blance);
            },
            error: function(error) {
                console.log(error)
            }
        });
    });


    /*start form submit functionality*/
    $("form#allocate_retailer_account").submit(function(e) {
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
                $('#allocate_retailer').hide();
            },
            success: function(res) {
                //hide loader
                $('.cover-loader-modal').addClass('d-none');
                $('#allocate_retailer').show();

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
                    $('form#allocate_retailer_account')[0].reset();
                    setTimeout(function() {
                        location.reload();
                    }, 1000)
                }
            }
        });
    });

    /*end form submit functionality*/

    $(document).on('click', '.allocate-retailer', function(e) {
        e.preventDefault();
        var id = $(this).attr('_id');
        var url = "{{ url('admin/a-allocate-retailer') }}";
        $.ajax({
            url: url,
            method: 'GET',
            dataType: "JSON",
            data: {
                'id': id
            },
            success: function(res) {
                console.log(res);
                $('#retailer1').html(res);
                $('#r_id').val(id);
                $('#allocate_retailer_modal').modal('show');
            },

            error: function(error) {
                console.log(error)
            }
        });
    });

    /*start form submit functionality*/
    $("form#update-api").submit(function(e) {
        e.preventDefault();
        formData = new FormData(this);
        var url = "{{ url('admin/api-list-editApi') }}";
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
                $('#upi-id').hide();
            },
            success: function(res) {
                //hide loader
                $('.cover-loader-modal').addClass('d-none');
                $('#upi-id').show();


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
                    $('form#add_payment_channel')[0].reset();
                    setTimeout(function() {
                        location.reload();
                    }, 1000)
                }
            }
        });
    });

    /*end form submit functionality*/
</script>


<script>
    (function() {

        function validateAwb(awbs) {
            var url = "{{url('ticket/validate-awb')}}";
            $.ajax({
                url: url,
                data: {
                    'awbs': awbs
                },
                dataType: 'JSON',
                type: 'GET',
                success: function(res) {
                    $('#awb_msg').html('');
                    $('#saveBtn').removeAttr('disabled');
                    if (res.status) {
                        $('#awb_msg').html(res.msg);
                        $('#saveBtn').attr('disabled', true);
                    }
                }
            })
        }
        "use strict"
        // Plugin Constructor
        var TagsInput = function(opts) {
            this.options = Object.assign(TagsInput.defaults, opts);
            this.init();
        }

        // Initialize the plugin
        TagsInput.prototype.init = function(opts) {
            this.options = opts ? Object.assign(this.options, opts) : this.options;

            if (this.initialized)
                this.destroy();
            if (!(this.orignal_input = document.getElementById(this.options.selector))) {
                return this;
            }

            this.arr = [];
            this.wrapper = document.createElement('div');
            this.input = document.createElement('input');
            init(this);
            initEvents(this, this.options.selector, this.arr); // Pass selector name to initEvents

            this.initialized = true;
            return this;
        }

        // Add Tags
        TagsInput.prototype.addTag = function(string) {

            if (this.anyErrors(string))
                return;

            this.arr.push(string);
            var tagInput = this;

            var tag = document.createElement('span');
            tag.className = this.options.tagClass;
            tag.innerText = string;

            var closeIcon = document.createElement('a');
            closeIcon.innerHTML = '&times;';

            // delete the tag when icon is clicked
            closeIcon.addEventListener('click', function(e) {
                e.preventDefault();
                var tag = this.parentNode;

                for (var i = 0; i < tagInput.wrapper.childNodes.length; i++) {
                    if (tagInput.wrapper.childNodes[i] == tag)
                        tagInput.deleteTag(tag, i);
                }
                // validateAwb(this.arr);
            })


            tag.appendChild(closeIcon);
            this.wrapper.insertBefore(tag, this.input);
            this.orignal_input.value = this.arr.join(',');

            awbs = this.arr;
            // validateAwb(awbs);

            return this;
        }

        // Delete Tags
        TagsInput.prototype.deleteTag = function(tag, i) {
            tag.remove();
            this.arr.splice(i, 1);
            this.orignal_input.value = this.arr.join(',');
            return this;
        }

        // Make sure input string have no error with the plugin
        TagsInput.prototype.anyErrors = function(string) {
            if (this.options.max != null && this.arr.length >= this.options.max) {
                alert('max tags limit reached');
                return true;
            }

            if (!this.options.duplicate && this.arr.indexOf(string) != -1) {
                alert('duplicate found " ' + string + ' " ')
                return true;
            }

            return false;
        }

        // Add tags programmatically 
        TagsInput.prototype.addData = function(array) {
            var plugin = this;

            array.forEach(function(string) {
                plugin.addTag(string);
            })
            return this;
        }

        // Get the Input String
        TagsInput.prototype.getInputString = function() {
            return this.arr.join(',');
        }


        // destroy the plugin
        TagsInput.prototype.destroy = function() {
            this.orignal_input.removeAttribute('hidden');

            delete this.orignal_input;
            var self = this;

            Object.keys(this).forEach(function(key) {
                if (self[key] instanceof HTMLElement)
                    self[key].remove();

                if (key != 'options')
                    delete self[key];
            });

            this.initialized = false;
        }

        // Private function to initialize the tag input plugin
        function init(tags) {
            tags.wrapper.append(tags.input);
            tags.wrapper.classList.add(tags.options.wrapperClass);
            tags.orignal_input.setAttribute('hidden', 'true');
            tags.orignal_input.parentNode.insertBefore(tags.wrapper, tags.orignal_input);
        }

        // initialize the Events
        function initEvents(tags, selectorName, awbs) {
            tags.wrapper.addEventListener('click', function() {
                tags.input.focus();

                if (selectorName == 'awb') {
                    validateAwb(this.arr);
                }
            });

            tags.input.addEventListener('keydown', function(e) {
                var str = tags.input.value.trim();

                if (!!(~[9, 13, 188].indexOf(e.keyCode))) {
                    e.preventDefault();
                    tags.input.value = "";
                    if (str != "")
                        tags.addTag(str);

                    if (selectorName == 'awb') {
                        validateAwb(this.arr);
                    }
                }

            });

            tags.input.addEventListener('blur', function() {
                var str = tags.input.value.trim();
                tags.input.value = "";
                if (str !== "")
                    tags.addTag(str);
                console.log('awbs', awbs);
                if (selectorName == 'awb') {
                    validateAwb(awbs);
                }
            });
        }


        // Set All the Default Values
        TagsInput.defaults = {
            selector: '',
            wrapperClass: 'tags-input-wrapper',
            tagClass: 'tag',
            max: null,
            duplicate: false
        }

        window.TagsInput = TagsInput;

    })();

    <?php foreach ($apis as $key => $api) { ?>
        var awb<?= $api->_id ?> = new TagsInput({
            selector: 'email-<?= $api->_id ?>',
            duplicate: false,
            max: 50
        });

        <?php
        $emails = '';
        foreach ((array)$api->email as $key => $email) {
            $emails .= "'" . $email . "'";
            if (count((array)$api->email) - 1 != $key) {
                $emails .= ',';
            }
        } ?>
        awb<?= $api->_id ?>.addData([<?= $emails ?>])
    <?php } ?>
</script>


@endpush
@endsection