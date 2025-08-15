@extends(layout())

@section('content')
@section('page_heading', 'Create Outlet')

<style>
    .wrapper1 {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        justify-items: space-between;
    }

    .wrapper1 input.field {
        width: 30px;
        line-height: 32px;
        font-size: 14px;
        border: none;
        background-color: rgb(241, 241, 241);
        border-radius: 5px;
        text-align: center;
        text-transform: uppercase;
        color: #222;
        /* margin-bottom: 25px; */
    }

    .wrapper1 input.field:focus {
        outline: none;
    }


    /* Loader Overlay */
    .loader-overlay {
        display: none;
        /* Hidden by default */
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        /* Semi-transparent white background */
        backdrop-filter: blur(5px);
        /* Blur effect */
        z-index: 1000;
        /* Ensure it's on top */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Loader Animation */
    .loader {
        border: 5px solid #f3f3f3;
        /* Light grey */
        border-top: 5px solid #3498db;
        /* Blue */
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Ensure the form container is relatively positioned */
    .formcontainer {
        position: relative;
    }
</style>

<div class="cover-loader d-none">
    <div class="loader"></div>
</div>

<div id="outlet">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5 class="m-0">Create Outlet</h5>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Create Outlet</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>


    <form id="add-outlet" action="{{ url('admin/outlets') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row formcontainer">

            <div id="formLoader" class="d-none loader-overlay">
                <div class="loader"></div>
            </div>

            <div class="row">
                <div class="col-md-12" id="msgDiv"></div>
            </div>
            <div class="col-md-3">
                <!-- Form Element sizes -->
                <div class="card card-secondary">
                    <div class="card-header card-custom-header">
                        <h3 class="card-title">Outlet Information</h3>
                    </div>

                    <div class="card-body">
                        <div class="form-group">
                            <input type="hidden" name="gst_verified" id="gst_verified">
                            <label>GST Certificate No</label>
                            <input type="text" name="gst_no" _val="gst" id="gst_no" class="actionField form-control form-control-sm" placeholder="GST Certificate No">
                            <span id="gstNoMsg" class=""></span>
                            <span id="gst_no_msg" class="custom-text-danger text-danger"></span>
                            <span id="gst_verified_msg" class="custom-text-danger text-danger"></span>
                        </div>

                        <div class="form-group">
                            <input type="hidden" name="outlet_pan_verified" id="outlet_pan_verified">
                            <label>Business Pancard</label>
                            <input type="text" name="outlet_pan" id="outlet_pan" _val="outlet_pan" class="actionField form-control form-control-sm" placeholder="Business Pancard">
                            <div id="pancardName" class="d-none"></div>
                            <span id="outlet_pan_msg" class="custom-text-danger text-danger"></span>
                            <span id="outletPanMsg" class=""></span>
                            <span id="outlet_pan_verified_msg" class="custom-text-danger text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Outlet Name <span class="text-danger">*</span></label>
                            <input type="text" name="outlet_name" id="outlet_name" class="form-control form-control-sm" placeholder="Outlet Name">
                            <span id="outlet_name_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="form-group">
                            <label>Outlet Address <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-sm" id="outlet_address" name="outlet_address" placeholder="Enter Address"></textarea>
                            <span id="outlet_address_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>City <span class="text-danger">*</span></label>
                            <input type="text" name="outlet_city" id="outlet_city" class="form-control form-control-sm" placeholder="City">
                            <span id="outlet_city_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>State <span class="text-danger">*</span></label>
                            <input type="text" name="outlet_state" id="outlet_state" class="form-control form-control-sm" placeholder="State">
                            <span id="outlet_state_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Pincode <span class="text-danger">*</span></label>
                            <input type="number" name="outlet_pincode" id="outlet_pincode" class="form-control form-control-sm" placeholder="Pincode">
                            <span id="outlet_pincode_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Account Status <span class="text-danger">*</span></label>
                            <select class="form-control form-control-sm" name="account_status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <span id="account_status_msg" class="custom-text-danger"></span>
                        </div>

                    </div>
                    <!-- /.card-body -->
                </div>
            </div>


            <div class="col-md-3">
                <!-- Form Element sizes -->
                <div class="card card-secondary">
                    <div class="card-header card-custom-header">
                        <h3 class="card-title">Personal Information</h3>
                    </div>

                    <div class="card-body">

                        <div class="text-center">
                            <img class="profile-user-img img-fluid img-circle" id="avatar"
                                src="{{ asset('assets') }}/dist/img/user4-128x128.jpg" alt="User profile picture">
                        </div>

                        <div class="form-group">
                            <label>Profile Image</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="profile_image"
                                        class="custom-file-input custom-file-input-sm" id="imgInp"
                                        accept="image/png, image/gif, image/jpeg">
                                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                            </div>
                            <span id="office_address_proff_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <input type="hidden" name="aadhar_verified" id="aadhar_verified">
                            <label>Aadhar No <span class="text-danger">*</span></label>
                            <input type="number" name="aadhar_no" _val="aadhar" class="send_aadhar_otp form-control form-control-sm" placeholder="Aadhar No">
                            <span id="aadhar_no_msg" class="custom-text-danger"></span>
                            <span id="aadhar_verified_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <div class="d-none" id="otpDiv">
                                <input type="hidden" id="ref_id" name="ref_id">
                                <label for="otp">OTP <span>*</span></label>
                                <div class="wrapper1">
                                    <input type="text" class="otpVerify field 1" maxlength="1">
                                    <input type="text" class="otpVerify field 2" maxlength="1">
                                    <input type="text" class="otpVerify field 3" maxlength="1">
                                    <input type="text" class="otpVerify field 4" maxlength="1">
                                    <input type="text" class="otpVerify field 5" maxlength="1">
                                    <input type="text" class="otpVerify field 6" maxlength="1">
                                </div>
                            </div>
                            <span id="aadharVerified"></span>
                            <span id="otp_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <input type="hidden" name="pancard_verified" id="pancard_verified">
                            <label>Pancard No <span class="text-danger">*</span></label>
                            <input type="text" name="pancard" _val="pancard" class="actionField form-control form-control-sm" placeholder=" Pancard No">
                            <div id="pancardNamePerson" class="d-none"></div>
                            <span id="pancard_msg" class="custom-text-danger text-danger"></span>
                            <span id="pancard_verifiedMsg" class="custom-text-danger text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Retailer Name <span class="text-danger">*</span></label>
                            <input type="text" name="retailer_name" id="retailer_name" class="form-control form-control-sm" placeholder="Retailer Name">
                            <span id="retailer_name_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Mobile Number <span class="text-danger">*</span></label>
                            <input type="text" name="mobile_no" id="mobile_no" class="form-control form-control-sm" placeholder="Mobile No">
                            <span id="mobile_no_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Alternate Number</label>
                            <input type="text" name="alternate_number" id="alternate_number" class="form-control form-control-sm" placeholder="Alternate No">
                            <span id="alternate_number_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Email Id <span class="text-danger">*</span></label>
                            <input type="text" name="email" id="email_id" class="form-control form-control-sm" placeholder="Enter Email">
                            <span id="email_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control form-control-sm" placeholder="Enter Password">
                            <span id="password_msg" class="custom-text-danger"></span>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>

            <div class="col-md-3">
                <!-- Form Element sizes -->
                <div class="card card-secondary">
                    <div class="card-header card-custom-header">
                        <h3 class="card-title">Identity Information</h3>
                    </div>

                    <div class="card-body">
                        <div class="form-group">
                            <label>Gender <span class="text-danger">*</span></label>
                            <select class="form-control form-control-sm" name="gender" id="gender">
                                <option value="">Select</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            <span id="gender_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" id="date_of_birth" class="form-control form-control-sm" placeholder="Date Of Birth">
                            <span id="date_of_birth_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>City <span class="text-danger">*</span></label>
                            <input type="text" name="city" id="city" value="" class="form-control form-control-sm" placeholder="Enter City">
                            <span id="city_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="form-group">
                            <label>State <span class="text-danger">*</span></label>
                            <input type="text" name="state" id="state" value="" class="form-control form-control-sm" placeholder="Enter State">
                            <span id="state_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="form-group">
                            <label>Pincode <span class="text-danger">*</span></label>
                            <input type="text" name="pincode" id="pincode" value="" class="form-control form-control-sm" placeholder="Enter pincode">
                            <span id="pincode_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>Address <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-sm" id="permanent_address" name="permanent_address" placeholder="Enter Address"></textarea>
                            <span id="permanent_address_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>POC-1</label>
                            <input type="text" name="poc_1" value="" class="form-control form-control-sm" placeholder="Enter POC 1">
                            <span id="poc_1_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label>POC-2</label>
                            <input type="text" name="poc_2" value="" class="form-control form-control-sm"
                                placeholder="Enter POC 2">
                            <span id="poc_2_msg" class="custom-text-danger"></span>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>

            <div class="col-md-3">
                <!-- Form Element sizes -->
                <div class="card card-secondary">
                    <div class="card-header card-custom-header">
                        <h3 class="card-title">Charges</h3>
                    </div>

                    <div class="card-body">

                        <!-- <div class="form-group">
                            <label>FSC Charge(%)</label>
                            <input type="text" name="fsc_charge" class="form-control form-control-sm" placeholder="FSC Charge(%)">
                        </div>

                        <div class="form-group">
                            <label>Docket Charge(flat)</label>
                            <input type="text" name="docket_charge" class="form-control form-control-sm" placeholder="Docket Charge">
                        </div> -->

                        <div class="row">
                            <!-- <div class="form-group col-md-6">
                                <label>Min Fov Charge</label>
                                <input type="number" name="min_fov_charge" class="form-control form-control-sm" placeholder="Fov Charge">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Fov Charge(%)</label>
                                <input type="number" name="fov_charge_per" class="form-control form-control-sm" placeholder="Fov Charge(%)">
                            </div> -->
                            <!-- <div class="form-group col-md-6">
                                <label>Charge Type</label>
                                <select name="fov_type" class="form-control form-control-sm">
                                    <option value="flat">Flat</option>
                                    <option value="persantage">Persantage</option>
                                </select>
                            </div> -->
                            @if (Auth::user()->isAdmin())
                            <div class="form-group">
                                <label>Refer & Earn</label>
                                <select name="refer_earn" class="form-control form-control-sm">
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                            @endif

                        </div>


                        <!-- <div class="row">
                            <div class="form-group col-md-6">
                                <label>Min COD Charge</label>
                                <input type="number" name="min_cod_charge" class="form-control form-control-sm" placeholder="COD Charge">
                            </div>
                            <div class="form-group col-md-6">
                                <label>COD Charge(%)</label>
                                <input type="number" name="cod_charge_per" class="form-control form-control-sm" placeholder="COD Charge(%)">
                            </div>
                        </div> -->

                        <hr>
                        <div class="row">
                            @if (Auth::user()->isAdmin() || Auth::user()->isSupperAdmin())
                            <div class="form-group col-md-6">
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="customRadio1"
                                        value="prepaid" name="account_type">
                                    <label for="customRadio1" class="custom-control-label">Prepaid</label>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="customRadio2"
                                        value="postpaid" name="account_type">
                                    <label for="customRadio2" class="custom-control-label">Postpaid</label>
                                </div>
                            </div>
                            @endif

                            <div class="form-group col-md-6">
                                <label>GST(%)</label>
                                <input type="number" name="gst" value="18" {{ Auth::user()->isFranchisee()?'readonly':'' }} class="form-control form-control-sm"
                                    placeholder="GST(%)">
                            </div>

                            @if (Auth::user()->isAdmin() || Auth::user()->isSupperAdmin())
                            <div class="form-group col-md-6">
                                <label>Limit Amount</label>
                                <input type="number" name="limit_amount" class="form-control form-control-sm"
                                    placeholder="Limit Amount">
                            </div>
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Shipment Otions</label><br>
                            {{-- <input type="checkbox" name="shipment_option[b2c_shipment]" value="1">&nbsp;&nbsp;BShipment<br> --}}
                            {{-- <input type="checkbox" name="shipment_option[b2b_shipment]" value="1">&nbsp;&nbsp;B2B Shipment<br> --}}
                            {{-- <input type="checkbox" name="shipment_option[track_shipment]" value="1">&nbsp;&nbsp;Track Shipment<br> --}}
                            <input type="checkbox" name="shipment_option[bill_history]"
                                value="1">&nbsp;&nbsp;Bill History<br>
                            <span id="shipment_option_msg" class="custom-text-danger"></span>
                        </div>

                        <!-- <div class="row">
                            <div class="form-group col-md-6">
                                <label>CFT</label>
                                <select name="cft" class="form-control form-control-sm">
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                </select>
                            </div>
                        </div>
                        -->

                        <div class="">
                            <input type="submit" value="Submit" class="btn btn-sm btn-success">
                            <a href="{{ url('admin/outlets') }}" class="btn btn-sm btn-warning">Back</a>
                        </div>
                    </div>
                    <!-- /.card-body -->

                </div>
            </div>

        </div>
    </form>
</div>

@push('custom-script')
<script>
    $(document).on('change', '.actionField', function() {
        var gstin = $(this).val();
        var outlet_name = $('#outlet_name').val();
        let type = $(this).attr('_val');
        var name = $('#retailer_name').val();

        var url = '{{ url("/api/verify-gstin") }}';
        var data = {
            'gstin': gstin,
            'business_name': outlet_name
        };
        if (type == 'outlet_pan' || type == 'pancard') {
            url = '{{"/api/verify-pan"}}';
            data = {
                'pan': gstin,
                'business_name': type == 'pancard' ? name : outlet_name
            };
        }
        $.ajax({
            url: url,
            data: data,
            dataType: "JSON",
            type: "POST",
            beforeSend: function() {
                $('#formLoader').css('display', 'flex').removeClass('d-none');
            },
            success: function(res) {
                $('#formLoader').addClass('d-none');

                if (type == 'gst')
                    $('#gst_verified').val('')

                if (type == 'outlet_pan') {
                    $('#outlet_pan_verified').val(``);
                    $('#pancardName').addClass('d-none').html(``);
                }

                if (type == 'pancard') {
                    $('#pancard_verified').val(``);
                    $('#pancardNamePerson').html(``);
                }

                $('#nextButton').attr('disabled', true);
                $('#msgDiv').html(``);

                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                if (res.validation) {
                    $('#gstNoMsg, #outletPanMsg').html('');
                    $.each(res.validation, (ind, vali) => {
                        $.each(vali, (index, msg) => {
                            if (type == 'outlet_pan') {
                                $(`#outlet_pan_msg`).html(`${msg}`);
                            } else if (type == 'pancard') {
                                $(`#pancard_msg`).html(`${msg}`);
                            } else {
                                $(`#${index}_msg`).html(`${msg}`);
                            }
                        })
                    })
                    return false;
                }
                /*Start Validation Error Message*/

                var val = res?.record?.data;
                if (res.status) {
                    $('#nextButton').removeAttr('disabled');
                    $('.outletClass').val('');
                    if (type == 'gst') {
                        $('#outlet_name').val(val?.trade_name_of_business || '');
                        $('#outlet_city').val(val?.principal_place_split_address?.city || val?.principal_place_split_address?.location);
                        $('#outlet_state').val(val?.principal_place_split_address?.state || '');
                        $('#outlet_pincode').val(val?.principal_place_split_address?.pincode || '');
                        $('#outlet_address').val(val?.principal_place_address || '');
                        $('#gst_verified').val(1);
                        $('#gstNoMsg').html(`<label class='text-success'><i class="fa-solid fa-circle-check"></i> GST Certificate no Verifed successfully.</label>`);
                    } else if (type == 'outlet_pan') {

                        let gst_verified = $('#gst_verified').val();
                        $('#pancardName').removeClass('d-none').html(`<small>Name: <b class="text-primary"><small>${val?.registered_name || ''}</small></b></small>`);
                        if (gst_verified == null || gst_verified == '') {
                            $('#outlet_name').val(val?.registered_name || '');
                            $('#outlet_city').val(val?.address?.city || '');
                            $('#outlet_state').val(val?.address?.state || '');
                            $('#outlet_pincode').val(val?.address?.pincode || '');
                            $('#outlet_address').val(val?.address?.full_address || '');
                        }
                        $('#outlet_pan_verified').val(1);
                        $('#outletPanMsg').html(`<label class='text-success'><i class="fa-solid fa-circle-check"></i> Pancard Verified Successfully.</label>`);
                    } else if (type == 'pancard') {
                        $('#pancardNamePerson').removeClass('d-none').html(`<small>Name: <b class="text-primary"><small>${val?.registered_name || ''}</small></b></small>`);
                        $('#pancard_verified').val(1);
                        $('#pancard_msg').html(`<label class='text-success'><i class="fa-solid fa-circle-check"></i> Pancard Verified Successfully.</label>`);
                    }
                } else {
                    if (type == 'gst') {
                        $('#gstNoMsg').html(`<label class="text-danger">${res.msg||'GST Certificate No Not Verified, Please try again.'}</label>`);
                    } else if (type == 'outlet_pan') {
                        $('#outletPanMsg').html(`<label class="text-danger">${res.msg||'Pancard Not Verified, Please try again.'}</label>`);
                    } else if (type == 'pancard') {
                        $('#pancard_msg').html(`<label class="text-danger">${res.msg||'Pancard Not Verified, Please try again.'}</label>`);
                    }
                }
            }
        })
    })


    $(document).on('change', '.send_aadhar_otp', function() {
        var aadhar_no = $(this).val();
        var url = '{{ url("/api/send-aadhar-otp") }}';
        $('#submit').attr('disabled', true);
        $.ajax({
            url: url,
            data: {
                "aadhar_no": aadhar_no
            },
            dataType: "JSON",
            type: "POST",
            beforeSend: function() {
                $('#formLoader').css('display', 'flex').removeClass('d-none');
            },
            success: function(res) {

                $('#formLoader').addClass('d-none');
                $('#otpDiv').addClass('d-none');
                $('#ref_id').val(``);
                $('#aadharVerified').html(``);
                var val = res?.record;

                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                if (res.validation) {
                    $.each(res.validation, (ind, vali) => {
                        $.each(vali, (index, msg) => {
                            $(`#${index}_msg`).html(`${msg}`);
                        })
                    })
                    return false;
                }
                /*Start Validation Error Message*/
                if (res?.record?.type == 'db_verified') {
                    $('#submit').removeAttr('disabled');
                    var val = res?.record?.data;
                    aadharVerifiedField(val, res);
                    return true;
                }

                if (res.status) {
                    $('#submit').removeAttr('disabled');
                    $('#ref_id').val(val.ref_id);
                    $('#otpDiv').removeClass('d-none');
                    $('#aadhar_no_msg').html(`<label class="text-success">${res.msg||'OTP Send Successfully!'}</label>`)
                } else {
                    $('#aadhar_no_msg').html(`<label class="text-danger">${res.msg||'Something went wrong OTP not send, Please try again!'}</label>`)
                }

            }
        })
    })


    $('.otpVerify').on('keyup', function() {
        let otp = '';
        let isValid = true;

        $('.otpVerify').each(function() {
            let value = $(this).val();
            if (value.length !== 1) {
                isValid = false;
                return false;
            }
            otp += value;
        });

        if (isValid && otp.length === 6) {
            $('#errorMessage').text(''); // Clear error message
            // console.log('OTP is valid:', otp);
            verifyOTP(otp);
        } else {
            $('#errorMessage').text('Please enter a valid 6-digit OTP.');
        }
    });


    function verifyOTP(otp) {
        var ref_id = $('#ref_id').val();
        var url = '{{ url("https://ship.subsolution.in") }}/api/verify-aadhar-otp';
        $.ajax({
            url: url,
            data: {
                "ref_no": ref_id,
                "otp": otp,
                'aadhar_no': $('#aadhar_no').val()
            },
            dataType: "JSON",
            type: "POST",
            beforeSend: function() {
                $('#formLoader').css('display', 'flex').removeClass('d-none');
            },
            success: function(res) {
                $('#formLoader').addClass('d-none');

                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                if (res.validation) {
                    $.each(res.validation, (ind, vali) => {
                        $.each(vali, (index, msg) => {
                            $(`#otp_msg`).html(`${msg}`);
                        })
                    })
                    return false;
                }
                /*Start Validation Error Message*/
                var val = res?.record?.data;
                $('#otpDiv').removeClass('d-none');
                aadharVerifiedField(val, res);
            }
        })
    }


    function aadharVerifiedField(val, res) {
        // console.log('res', res);
        // $('#userField').val('');
        $('#aadhar_verified').val('');

        if (res.status) {
            $('#otpDiv').addClass('d-none');
            $('#retailer_name').val(val?.name || '');

            if (val.dob) {
                var parts = val.dob.split("-");
                var formattedDate = parts[2] + "-" + parts[1] + "-" + parts[0];
                $('#date_of_birth').val(formattedDate);
            }
            $('#gender').val(val.gender == 'M' ? 'male' : (val.gender == 'F' ? 'female' : 'other'));
            $('#city').val(val.split_address.subdist || '');
            $('#state').val(val.split_address.state || '');
            $('#pincode').val(val.split_address.pincode || '');
            $('#permanent_address').val(val.address);
            $('#aadhar_verified').val(1);
            $('#aadharVerified').html(`<label class="text-success">${'<i class="fa-solid fa-circle-check"></i> Aadhar Card Verified Successfully!'}</label><br>
        <span><small>Name: <small class="text-primary">${val?.name??''}</small></small></span>`)
        } else {
            $('#otp_msg').html(`<label class="text-danger">${res.msg||'Something Went wrong, OTP Not Verifed!'}</label>`)
        }
    }

    /*start form submit functionality*/
    $("form#add-outlet").submit(function(e) {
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
                $('#formLoader').css('display', 'flex').removeClass('d-none');
            },
            success: function(res) {
                //hide loader
                $('#formLoader').addClass('d-none');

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
                    ).then(function() {
                        location.reload();
                    })
                }
                /*End Status message*/

                //for reset all field
                if (res.status == 'success') {
                    $('form#add-outlet')[0].reset();
                    $('#custom-file-label').html('');
                }
            }
        });
    });
    /*end form submit functionality*/
</script>
@endpush

@endsection