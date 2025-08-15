@extends('admin.layouts.app')

@section('content')
@section('page_heading', 'Edit Franchisee')
<div class="row mt-2">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Franchisee</h3>
            </div>

            <div class="card-body">
                <form id="add-franchisee" action="{{ url('admin/franchisee') }}/{{ $record->_id }}" method="post"
                    enctype="multipart/form-data">
                    @method('PUT')
                    @csrf
                    <h6>User Details</h6>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm" placeholder="Name"
                                value="{{ $record->name }}">
                            <span id="name_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Email Id <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control form-control-sm"
                                placeholder="Enter Email" value="{{ $record->email }}">
                            <span id="email_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mobile No <span class="text-danger">*</span></label>
                            <input type="number" name="mobile_no" class="form-control form-control-sm"
                                placeholder="Mobile No" value="{{ $record->mobile_no }}">
                            <span id="mobile_no_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Gender <span class="text-danger">*</span></label>
                            <select class="form-control form-control-sm" name="gender">
                                <option value="">Select</option>
                                <option value="male" @selected($record->gender == 'male')>Male</option>
                                <option value="female" @selected($record->gender == 'female')>Female</option>
                                <option value="other" @selected($record->gender == 'other')>Other</option>
                            </select>
                            <span id="gender_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Pan No <span class="text-danger">*</span></label>
                            <input type="text" name="pan_no" class="form-control form-control-sm"
                                placeholder="Enter Pan No" value="{{$record->pan_no}}">
                            <span id="pan_no_msg" class="custom-text-danger"></span>
                        </div>

                        {{--
                        <div class="col-md-4 form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control form-control-sm"
                                placeholder="Enter Password">
                            <span id="password_msg" class="custom-text-danger"></span>
                        </div> --}}
                    </div>

                    <h6>Franchisee Details</h6>
                    <div class="row">

                        <div class="col-md-4 form-group">
                            <label>Franchisee Name <span class="text-danger">*</span></label>
                            <input type="text" name="franchisee_name" class="form-control form-control-sm"
                                placeholder="Franchisee Name" value="{{ $record->franchisee_name }}">
                            <span id="franchisee_name_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Franchisee Email <span class="text-danger">*</span></label>
                            <input type="email" name="franchisee_email" class="form-control form-control-sm"
                                placeholder="Franchisee Name" value="{{ $record->franchisee_email }}">
                            <span id="franchisee_email_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>City <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control form-control-sm" placeholder="City"
                                value="{{ $record->city }}">
                            <span id="city_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>State <span class="text-danger">*</span></label>
                            <input type="text" name="state" class="form-control form-control-sm"
                                placeholder="State" value="{{ $record->state }}">
                            <span id="state_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Pincode <span class="text-danger">*</span></label>
                            <input type="number" name="pincode" class="form-control form-control-sm"
                                placeholder="Pincode" value="{{ $record->pincode }}">
                            <span id="pincode_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Address</label>
                            <textarea class="form-control" rows="1" id="address" name="address" placeholder="Enter Address">{{ $record->address }}</textarea>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>GST No <span class="text-danger">*</span></label>
                            <input type="text" name="gst_no" class="form-control form-control-sm"
                                placeholder="GST No" value="{{ $record->gst_no }}">
                            <span id="gst_no_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Domain <span class="text-danger">*</span></label>
                            <input type="url" name="domain" class="form-control form-control-sm"
                                placeholder="Domain" value="{{ $record->domain }}">
                            <span id="domain_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-4">
                            <label> Status <span class="text-danger">*</span></label>
                            <select class="form-control form-control-sm" name="status">
                                <option value="1" @selected($record->status == '1')>Active</option>
                                <option value="0" @selected($record->status == '0')>Inactive</option>
                            </select>
                            <span id="status_msg" class="custom-text-danger"></span>
                        </div>
                        
                        <div class="col-md-4 form-group">
                            <label>Profile Image</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="profile"
                                        class="custom-file-input custom-file-input-sm" id="imgInp"
                                        accept="image/png, image/gif, image/jpeg">
                                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                            </div>
                            <span id="profile_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-2">
                            <img src="{{ $record->profile }}" style="width: 50px; height: 50px;">
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Favicon</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="fav_icon"
                                        class="custom-file-input custom-file-input-sm" id="imgInp"
                                        accept="">
                                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                            </div>
                            <span id="fav_icon_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-2">
                            <img src="{{ $record->fav_icon }}" style="width: 50px; height: 50px;">
                        </div>


                        <div class="col-md-4 form-group">
                            <label>Logo </label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="logo"
                                        class="custom-file-input custom-file-input-sm" id="imgInp"
                                        accept="image/png, image/gif, image/jpeg">
                                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                            </div>
                            <span id="logo_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="col-md-2">
                            <img src="{{ $record->logo }}" style="width: 50px; height: 50px;">
                        </div>
                    </div>

                    <h6>Bank Details</h6>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Holder Name </label>
                            <input type="text" name="holder_name" class="form-control form-control-sm"
                                placeholder="Holder Name">
                            <span id="holder_name_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Bank Name </label>
                            <input type="text" name="bank_name" class="form-control form-control-sm"
                                placeholder="Bank Name">
                            <span id="bank_name_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Account No </label>
                            <input type="text" name="account_no" class="form-control form-control-sm"
                                placeholder="Account No">
                            <span id="account_no_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>IFSC Code </label>
                            <input type="text" name="ifsc_code" class="form-control form-control-sm"
                                placeholder="IFSC Code">
                            <span id="ifsc_code_msg" class="custom-text-danger"></span>
                        </div>
                    </div>

                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-sm btn-success" id="saveBtn">Update</button>
                        <a href="{{ url('admin/franchisee') }}" class="btn btn-sm btn-warning">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('custom-script')
<script>
    /*start form submit functionality*/
    $("form#add-franchisee").submit(function(e) {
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
                    ` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Saving...`
                ).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#saveBtn').html('Submit').removeAttr('disabled');

                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                if (res.validation) {
                    $.each(res.validation, (index, msg) => {
                        $(`#${index}_msg`).html(`${msg}`);
                    });
                    return false;
                }
                /*Start Validation Error Message*/

                /*Start Status message*/
                Swal.fire(
                    `${res.status}!`,
                    res.msg,
                    `${res.status}`,
                )
                /*End Status message*/

                //for reset all field
                if (res.status) {
                    location.reload();
                }
            }
        });
    });

    /*end form submit functionality*/
</script>
@endpush

@endsection