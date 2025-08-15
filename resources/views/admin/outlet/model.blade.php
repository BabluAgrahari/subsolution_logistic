<div class="modal fade" id="bankModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">{{ucwords(str_replace('_',' ',$type))}} Charges</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body" id="bank_charges">
                <form id="addCharges" action="{{ url('admin/outlet-add-charges') }}" method="post">
                    @csrf
                    <div id="put"></div>
                    <input type="hidden" value="{{ $id }}" name="outlet_id">
                    <input type="hidden" value="{{ $type }}" name="type">
                    <div class="row">
                        <div class="col-md-12">

                            @if($type=='weight' || $type=='b2c_charge')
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
                                        <option value="10">10</option>
                                    </select>
                                </div>

                            </div>
                            @if($type=='b2c_charge')
                            <div class="form-row">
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
                            </div>
                            @else
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>From Zone</label>
                                    <select class="form-control form-control-sm" id="from_state" name="from_zone_id" required>
                                        <option value="">Select</option>
                                       {{-- @foreach ($zones as $key => $zone)
                                        <option value="{{$zone->_id}}">{{ ucwords($zone->name) }}</option>
                                        @endforeach--}}
                                    </select>
                                    <span id="from_state_msg" class="custom-text-danger"></span>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>To Zone</label>
                                    @php

                                    @endphp
                                    <div class="select2-purple">
                                        <select class="select2 form-control-sm" id="to_state" name="to_zone_id[]" required multiple="multiple" data-placeholder="Select a Zone" data-dropdown-css-class="select2-purple" style="width: 100%;">
                                           {{-- @foreach ($zones as $key => $zone)
                                            <option value="{{$zone->_id}}">{{ ucwords($zone->name) }}</option>
                                            @endforeach--}}
                                        </select>
                                    </div>
                                    <span id="to_state_msg" class="custom-text-danger"></span>
                                </div>
                            </div>
                            @endif

                            <div class="form-row">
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
                                <!-- <div class="form-group col-md-2 mt-4">
                                                <button type="button" id="add-more" class="btn btn-sm btn-success">Add</button>
                                            </div> -->
                            </div>

                            <!-- </div> -->
                            @endif
                            @if($type=='insurance')
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label>Insurance Type</label>
                                    <select name="inc_type" class="form-control">
                                        <option value="1">Owner Risk</option>
                                        <option value="0">Carrier Risk</option>
                                    </select>

                                </div>
                                <div class="form-group col-md-6">
                                    <label>From Amount</label>
                                    <input type="text" name="from_amount" id="from_amount" class="form-control form-control-sm" placeholder="From Amount" required value="{{ (!empty($list->to_amount))?$list->to_amount + 1:'0' }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>To Amount</label>
                                    <input type="text" name="to_amount" id="to_amount" class="form-control form-control-sm" placeholder="To Amount" required min="{{ (!empty($list->to_amount))?$list->to_amount + 1:'0' }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Charges</label>
                                    <input type="text" name="charge" id="charge" class="form-control form-control-sm" placeholder="Charge" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Type</label>
                                    <select name="charge_type" id="charge_type" itemid="charge_type" class="form-control form-control-sm" required>
                                        <option value="flat">Flat</option>
                                        <option value="persantage">Persantage</option>
                                    </select>
                                </div>
                            </div>
                            @endif
                            @if($type == 'other-charges')
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <select name="other_type" class="form-control form-control-sm">
                                        <option value="First Mile Charges">First Mile Charges</option>
                                        <option value="Appointment Delivery">Appointment Delivery</option>
                                        <option value="Dimmage Charges">Dimmage Charges</option>
                                        <option value="Handling Charges">Handling Charges</option>
                                        <option value="Reverse Pick Charges">Reverse Pick Charges</option>
                                        <option value="Reattempt">Reattempt</option>
                                        <option value="oda">O.D.A Charges</option>
                                        <option value="Other Charge">Other Charges</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label> Min KG</label>
                                    <input type="text" name="min_kg" id="min_kg" class="form-control form-control-sm" placeholder="From Amount" required value="{{ (!empty($list->to_kg))?$list->to_kg + 1:'0' }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Max KG</label>
                                    <input type="text" name="max_kg" id="max_kg" class="form-control form-control-sm" placeholder="To Amount" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Charges</label>
                                    <input type="text" name="charge" id="charge" class="form-control form-control-sm" placeholder="Charge" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Type</label>
                                    <select name="charge_type" id="charge_type" itemid="charge_type" class="form-control form-control-sm" required>
                                        <option value="flat">Flat</option>
                                        <option value="persantage">Persantage</option>
                                    </select>
                                </div>
                            </div>
                            @endif

                            @if($type == 'agreement')
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Apis</label>
                                    <select name="api" id="api" class="form-control form-control-sm select2" style="width:100% !important;"  required>
                                        <option value="">Select API</option>
                                        @foreach ($apis as $api)
                                        <option value="{{ strtolower($api->name) }}">{{ ucwords(str_replace('_',' ',$api->name)) }}</option>
                                        @endforeach
                                    </select>
                                    <span id="api_id_msg" class="custom-text-danger"></span>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Charges</label>
                                    <select name="agreement_type" id="agreementType" class="form-control form-control-sm" required>
                                        <option value="fsc">FSC Charges</option>
                                        <option value="docket">Docket Charges</option>
                                        <option value="cod">COD Charges</option>
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" name="charge_type" id="chargeTypeVal" value="persantage" class="form-control form-control-sm">
                            <div class="form-row" id="agreementField">
                                <div class="form-group col-md-6">
                                    <label id="labelCharges">FSC Charges(%)</label>
                                    <input type="text" name="charge" id="charge" class="form-control form-control-sm" placeholder="Charge" required>
                                </div>
                            </div>
                            @endif

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Status</label>
                                    <select name="status" id="status" class="form-control form-control-sm">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-12 form-group text-center">
                                    <button type="submit" class="btn btn-success btn-sm" id="save">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('#add-charges').click(function(e) {
        e.preventDefault();
        $('form#addCharges')[0].reset();
        let url = "{{ url('admin/outlet-add-charges') }}";
        $('#put').html('');
        $('form#addCharges').attr('action', url);
        $('#to_state').select2();
        $('#api').select2();
        $('#submit_charges').val('Submit');
        $('#bankModal').modal('show');
    })

    $(document).on('change', '#agreementType', function() {

        let optionText = $('#agreementType option:selected').text();
        let value = $(this).val();
        var addonLable = '';
        if (value == 'fsc') {
            addonLable = '(%)';
            $('#chargeTypeVal').val('persantage');
        }

        if (value == 'docket') {
            addonLable = '(flat)';
            $('#chargeTypeVal').val('flat');
        }

        if (value == 'cod') {
            $('#agreementField').html(`<div class="form-group col-md-6">
                                <label id="labelCharges">Min COD Charge(flat)</label>
                                <input type="text" name="min_cod_charge" id="minCodCharge" class="form-control form-control-sm" placeholder="Min COD Charge" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label id="labelCharges">COD Charge(%)</label>
                                <input type="text" name="cod_charge_per" id="minCodCharge" class="form-control form-control-sm" placeholder="COD Charge(%)" required>
                            </div>`);
        } else {
            $('#agreementField').html(` <div class="form-group col-md-6">
                                    <label id="labelCharges">${value} Charges${addonLable}</label>
                                    <input type="text" name="charge" id="charge" class="form-control form-control-sm" placeholder="Charge" required>
                                </div>`);
        }

        $('#labelCharges').html(optionText + addonLable);
    })



    $(document).on('change', '#api', function() {
        var api_id = $(this).val();
        getPackageZone(api_id, '', '');
    });

    function getPackageZone(api_id, from_zone_id, to_zone_id) {

        var url = '{{url("admin/get-zone-by-api")}}/' + api_id;
        $.ajax({
            url: url,
            data: {
                'from_zone_id': from_zone_id,
                'to_zone_id': to_zone_id
            },
            dataType: 'JSON',
            success: function(res) {
                if (res.status) {
                    $('#from_state').html(res.form_zone);
                    $('#to_state').html(res.to_zone).select2();
                }
            }
        })
    }

    var i = 1;
    $(document).on('click', '.edit', function(e) {
        e.preventDefault();
        var id = $(this).attr('_id');
        var url = "{{ url('admin/outlet-edit-charges') }}/" + id;
        $.ajax({
            url: url,
            method: 'GET',
            dataType: "JSON",
            success: function(res) {

                <?php if ($type == 'insurance') { ?>
                    $('#from_amount').val(res.data.from_amount);
                    $('#to_amount').val(res.data.to_amount);
                    $('#charge').val(res.data.charge);
                    $('#charge_type').val(res.data.charge_type);
                    $('[name="inc_type"]').val(res.data.inc_type);
                <?php } ?>
                <?php if ($type == 'other-charges') { ?>
                    $('#min_kg').val(res.data.min_kg);
                    $('#max_kg').val(res.data.max_kg);
                    $('#charge').val(res.data.charge);
                    $('#charge_type').val(res.data.charge_type);
                    $('[name="other_type"]').val(res.data.other_type);
                    $('[name="status"]').val(res.data.other_type);
                <?php } ?>

                <?php if ($type == 'agreement') { ?>
                    $('#api').val(res.data.api).select2();
                    $('#agreementType').val(res.data.agreement_type);

                    var addonLable = '';
                    if (res.data.agreement_type == 'fsc')
                        addonLable = '(%)';

                    if (res.data.agreement_type == 'docket')
                        addonLable = '(flat)';

                    if (res.data.agreement_type == 'cod') {
                        $('#agreementField').html(`<div class="form-group col-md-6">
                                <label id="labelCharges">Min COD Charge(flat)</label>
                                <input type="text" name="min_cod_charge" value="${res.data.min_cod_charge}" id="minCodCharge" class="form-control form-control-sm" placeholder="Min COD Charge" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label id="labelCharges">COD Charge(%)</label>
                                <input type="text" name="cod_charge_per" value="${res.data.cod_charge_per}" id="minCodPer" class="form-control form-control-sm" placeholder="COD Charge(%)" required>
                            </div>`);
                    } else {
                        $('#agreementField').html(` <div class="form-group col-md-6">
                                    <label id="labelCharges">${res.data.agreement_type} Charges${addonLable}</label>
                                    <input type="text" name="charge" value="${res.data.charge}" id="charge" class="form-control form-control-sm" placeholder="Charge" required>
                                </div>`);
                    }

                    $('#chargeTypeVal').val(res.data.charge_type);
                    $('[name="status"]').val(res.data.other_type);
                <?php } ?>
                $('#status').val(res.data.status);
                <?php if ($type == 'weight' || $type == "b2c_charge") { ?>
                    i++;
                    // $('#from_state').val(res.data.from_zone_id);
                    // $('#to_state').select2();
                    // $('#to_state').val(res.data.to_zone_id).trigger('change');
                    // $('#to_state').val(res.data.to_zone_id);
                    getPackageZone(res.data.api,res.data.from_zone_id,res.data.to_zone_id);

                    $('#from_km').val(res.data.from_km);
                    $('#to_km').val(res.data.to_km);

                    $('#api').val(res.data.api).select2();
                    $('#minimum_weight').val(res.data.minimum_weight);
                    $('#weight_charge').val(res.data.weight_charge);
                    $('#addon_weight').val(res.data.addon_weight);
                    $('#addon_charge').val(res.data.addon_charge);
                    $('#cft').val(res.data.cft);
                    var html = '';
                    if (res.data.charges) {
                        res.data.charges.forEach(function(e, key) {
                            button = ` <button type="button" class="remove btn btn-sm btn-danger">remove</button>`;
                            if (key == 0)
                                button = `<button type="button" id="add-more" class="btn btn-sm btn-success">Add</button>`;

                            html += `<div class="card p-2">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Minimum Weight</label>
                                            <input type="text" name="charges[${key}][weight]" value="${e.weight}" class="form-control form-control-sm" placeholder="Minimum Weight" required>
                                            <span id="min_weight_msg" class="custom-text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Addon Weight</label>
                                            <input type="text" name="charges[${key}][addon_weight]" value="${e.addon_weight}" class="form-control form-control-sm" placeholder="Addon Weight" required>
                                            <span id="max_weight_msg" class="custom-text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-5">
                                            <label>Weight Charges</label>
                                            <input type="text"  name="charges[${key}][charge]" value="${e.charge}" class="form-control form-control-sm" placeholder="Weight Charges" required>
                                            <span id="charges_msg" class="custom-text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-5">
                                            <label>Addon Charges</label>
                                            <input type="text" name="charges[${key}][addon_charge]" value="${e.addon_charge}" class="form-control form-control-sm" placeholder="Addon Charges" required>
                                            <span id="charges_msg" class="custom-text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-2 mt-4">
                                           ${button}
                                        </div>
                                    </div>
                                </div>`;
                            // }
                        });
                        $('.addMore').html(html);
                    }
                <?php } ?>

                let urlU = "{{ url('admin/outlet-update-charges') }}/" + res.data._id;
                $('form#addCharges').attr('action', urlU);
                $('#submit_bank_charges').val('Update');
                $('#bankModal').modal('show');
            },

            error: function(error) {
                console.log(error)
            }
        });
    });


    $(document).on('click', '#add-more', function(e) {
        e.preventDefault();
        $('.addMore').append(`<div class="card p-2">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Minimum Weight</label>
                                            <input type="text" name="charges[${i}][weight]" id="" value="" class="form-control form-control-sm" placeholder="Minimum Weight" required>
                                            <span id="min_weight_msg" class="custom-text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Addon Weight</label>
                                            <input type="text" name="charges[${i}][addon_weight]" id="" value="" class="form-control form-control-sm" placeholder="Addon Weight" required>
                                            <span id="max_weight_msg" class="custom-text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-5">
                                            <label>Weight Charges</label>
                                            <input type="text"  name="charges[${i}][charge]" id="charges" class="form-control form-control-sm" placeholder="Weight Charges" required>
                                            <span id="charges_msg" class="custom-text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-5">
                                            <label>Addon Charges</label>
                                            <input type="text" name="charges[${i}][addon_charge]" id="charges" class="form-control form-control-sm" placeholder="Addon Charges" required>
                                            <span id="charges_msg" class="custom-text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-2 mt-4">
                                            <button type="button" class="remove btn btn-sm btn-danger">remove</button>
                                        </div>
                                    </div>
                                </div>`);
        i++;
    })

    $(document).on('click', '.remove', function() {
        let sel = $(this).parent().parent().parent();
        sel.fadeOut('slow');
    });

    /*start form submit functionality*/
    $("form#addCharges").submit(function(e) {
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
                $('#save').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Saving...`).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#save').html('Save').removeAttr('disabled');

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
                    $('form#addCharges')[0].reset();
                    setTimeout(function() {
                        location.reload();
                    }, 1000)

                }
            }
        });
    });

    /*end form submit functionality*/
</script>