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
                    <a href="{{ url('admin/staff') }}" class="btn btn-danger btn-sm">Back</a>
                </div>
            </div>

            <div class="card-body">
                <form id="form" method="post" action="{{ url('admin/staff/' . $res->_id) }}"
                    class="form-horizontal form-label-left" enctype="multipart/form-data" autocomplete="off">
                    @method('put')
                    @csrf

                    <div class="row mb-2">
                        <div class="form-group col-md-3">
                            <label>Name<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" value="{{ $res->name }}"
                                name="name" placeholder="Name">
                            <span class="requride_cls" id="name_msg"></span>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Email<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" value="{{ $res->email }}"
                                name="email" placeholder="Email">
                            <span class="requride_cls" id="email_msg"></span>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Phone<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" value="{{ $res->phone }}"
                                name="phone" placeholder="Enter Phone">
                            <span class="requride_cls" id="phone_msg"></span>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Address<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" value="{{ $res->address }}"
                                name="address" placeholder="Enter Address">
                            <span class="requride_cls" id="address_msg"></span>
                        </div>

                        <div class="form-group col-md-3">
                            <label>City<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" value="{{ $res->city }}"
                                name="city" placeholder="Enter City">
                            <span class="requride_cls" id="city_msg"></span>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Pin Code<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" value="{{ $res->pincode }}"
                                name="pincode" placeholder="Enter Pin Code">
                            <span class="requride_cls" id="pincode_msg"></span>
                        </div>

                        <div class="form-group col-md-3">
                            <label>State<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" value="{{ $res->state }}"
                                name="state" placeholder="Enter State">
                            <span class="requride_cls" id="state_msg"></span>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Country<span class="requride_cls">*</span></label>
                            <input type="text" class="form-control form-control-sm" value="{{ $res->country }}"
                                name="country" placeholder="Enter Country">
                            <span class="requride_cls" id="country_msg"></span>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Status</label>
                            <select class="form-control" name="status" id="status">
                                <option value="1" {{ $res->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $res->status == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <span id="status_msg" class="text-danger"></span>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Role<span class="requride_cls">*</span></label>
                            <select class="form-control form-control-sm" name="role" placeholder="Select role">
                                <option value="admin" {{ $res->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="staff" {{ $res->role == 'staff' ? 'selected' : '' }}>Staff</option>
                                <option value="franchisee" {{ $res->role == 'franchisee' ? 'selected' : '' }}>Franchisee
                                </option>
                            </select>
                            <span class="requride_cls" id="role_msg"></span>
                        </div>

                        <div class="col-md-12 text-center">
                            <a href=" {{ url('admin/staff') }}" class="btn btn-danger">Cancel</a>
                            <button type="submit" class="btn btn-success" id="save">Update</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
        </div>
    </section>
    <!-- /.content -->

    @push('custom-script')
        <script>
            $(document).ready(function() {

                /*start form submit functionality*/
                $("#form").submit(function(e) {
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
                            $('#save').html(
                                ` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Saving...`
                            ).attr('disabled', true);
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
                                $('#form')[0].reset();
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
