@extends('admin.layouts.app')
@section('content')

<!-- Main content -->
<section class="content py-2">
    <div class="card">
        <div class="card-header d-flex">
            <div class="col md-6">
                <h6>Staff List</h6>
            </div>
            <div class="col md-6 text-right">
                <a href="{{url('admin/staff')}}" class="btn btn-danger btn-sm">Back</a>
            </div>
        </div>
        <form id="staff" method="post" action="{{url('admin/staff')}}" class="form-horizontal form-label-left" enctype="multipart/form-data" autocomplete="off">
            <div class="card-body">
                @csrf

                <div class="row mb-2">
                    <div class="form-group col-md-3">
                        <label>Name<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="name" placeholder="Name">
                        <span class="requride_cls" id="name_msg"></span>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Email<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="email" placeholder="Email">
                        <span class="requride_cls" id="email_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Phone<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="phone" placeholder="Enter Phone">
                        <span class="requride_cls" id="phone_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Address<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="address" placeholder="Enter Address">
                        <span class="requride_cls" id="address_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>City<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="city" placeholder="Enter City">
                        <span class="requride_cls" id="city_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Pin Code<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="pincode" placeholder="Enter Pin Code">
                        <span class="requride_cls" id="pincode_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>State<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="state" placeholder="Enter State">
                        <span class="requride_cls" id="state_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Country<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="country" placeholder="Enter Country">
                        <span class="requride_cls" id="country_msg"></span>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Password<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="password" placeholder="Enter Password">
                        <span class="requride_cls" id="password_msg"></span>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Status<span class="requride_cls">*</span></label>
                        <select class="form-control form-control-sm" name="status" placeholder="Select status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <span class="requride_cls" id="status_msg"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Role<span class="requride_cls">*</span></label>
                        <select class="form-control form-control-sm" name="role" placeholder="Select role">
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                            <option value="franchisee">Franchisee</option>
                        </select>
                        <span class="requride_cls" id="role_msg"></span>
                    </div>

                </div>

            </div>
            <div class="card-footer text-center">
                <a href=" {{ url('admin/staff') }}" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn btn-success" id="save">Save</button>
            </div>
        </form>
    </div>
    </div>
</section>
<!-- /.content -->

@push('custom-script')
<script>
    $(document).ready(function() {

        /*start form submit functionality*/
        $("#staff").submit(function(e) {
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
                        $(`#${index}_msg`).addClass('text-danger')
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
                        $('#staff')[0].reset();
                        $('#custom-file-label').html('');
                    }
                }
            });
        });
        /*end form submit functionality*/

    });
</script>
@endpush
@endsection