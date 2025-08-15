@extends('admin.layouts.app')
@section('content')

    <section class="content py-2">
        <div class="container-fluid">

            <div class="card card-default color-palette-box">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-3">
                            <h6><i class="fa fa-square"></i>&nbsp;Payment Gatway List </h6>
                        </div>
                        <div class="col-md-9">
                            <div class=" product-btn-group d-flex justify-content-end">
                                <button type="button" class="btn btn-success  btn-sm mr-2" data-toggle="modal"
                                    id="add" data-target="#addBtn"><i
                                        class="fas fa-plus-circle"></i>&nbsp;Add</button>
                                @if (!empty($filter))
                                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i
                                            class="far fa-times-circle"></i>&nbsp;Close</a>
                                @else
                                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i
                                            class="fas fa-filter"></i>&nbsp;Filter</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-1">
                    <div class="row mb-2" id="filter" <?= empty($filter) ? "style='display:none'" : '' ?>>
                        <div class="col-md-12 ml-auto">
                            <form action="{{ url('admin/city') }}" method="GET">
                                <div class="row" style="margin-top: 10px;">

                                    <div class="col-md-3">

                                    </div>

                                    <div class="col-md-3">
                                        <input type="text" class="form-control form-control-sm" placeholder="City"
                                            value="<?= !empty($filter['city']) ? $filter['city'] : '' ?>" name="city" />
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-success btn-sm "><i
                                                class="fas fa-search"></i>&nbsp;Search</button>
                                        <a href="{{ url('admin/city') }}" class="btn btn-danger btn-sm"><i
                                                class="fas fa-eraser"></i>&nbsp;Clear</a>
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
                                    <th>Payment Gatway</th>
                                    <th>Credentails</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($records as $key => $list)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ !empty($list->lable) ? ucwords($list->lable) : ucwords(str_replace('_', ' ', $list->name)) }}
                                        </td>
                                        <td>
                                            @if (!empty($list->credentails))
                                                <span class="text-success"><i class="fa-solid fa-check-double"></i></span>
                                            @else
                                            @endif
                                        </td>
                                        <td>
                                            @if ($list->status)
                                                <span class="badge bg-success">Enable</span>
                                            @else
                                                <span class="badge bg-danger">Disabled</span>
                                            @endif
                                        </td>
                                        <td><a href="javascript:void(0)" _id="{{ $list->_id }}"
                                                class="editPaymentGatway btn btn-info btn-sm"><i
                                                    class="fas fa-edit"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                    {{ $records->appends($_GET)->links() }}
                </div>

            </div>

        </div>
    </section>

    @push('modal')
        <div class="modal fade" id="paymentGatwayModal" dta-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Add Payment Gatway</h5>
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
                                        <label>Payment Gatway <span class="text-danger">*</span></label>
                                        <select name="payment_gatway" class="form-control form-control-sm" id="payment_gatway"
                                            required>
                                            <option value="">Select</option>
                                            @foreach (config('global.paymentGatway') as $paymentGatway)
                                                <option selected value="{{ strtolower($paymentGatway) }}">
                                                    {{ ucwords(str_replace('_', ' ', $paymentGatway)) }}</option>
                                            @endforeach
                                        </select>
                                        <span id="payment_gatway_msg" class="text-danger"></span>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select name="status" id="status" class="form-control form-control-sm" required>
                                            <option value="1">Enable</option>
                                            <option value="0">Disable</option>
                                        </select>
                                        <span id="status_msg" class="text-danger"></span>
                                    </div>
                                    <div class="col-md-12" id="field">

                                    </div>
                                    <div class="col-md-3" style="margin-top: 3px; margin-left: 175px;">
                                        <button type="submit" id="saveBtn" class="btn btn-success btn-sm"><i
                                                class="fas fa-check-circle"></i>&nbsp;Save</button>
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

            $(document).on('change', '#payment_gatway', function() {
                var courier = $(this).val();
                optionChange(courier, []);
            });
            optionChange($('#payment_gatway').val(), []);

            function optionChange(courier, res) {
                $('#field').html('');
                if (courier == 'website_duniya') {
                    $('#field').html(`<div class="row">
                                        <div class="form-group col-md-12">
                                        <lable>Client ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.client_id??''}" name="client_id" id="client_id" placeholder="Enter Client ID" required>
                                        <span id="client_id_msg" class="text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-12">
                                        <lable>Secret Key <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.secret_key??''}" name="secret_key" id="secret_key" placeholder="Enter Secret Key" required>
                                        <span id="secret_key_msg" class="text-danger"></span>
                                        </div>
                                        <div class="form-group col-md-12">
                                        <lable>Encryption Key <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" value="${res?.credentails?.encryption_key??''}" name="encryption_key" id="encryption_key" placeholder="Enter Encryption Key" required>
                                        <span id="encryption_key_msg" class="text-danger"></span>
                                        </div>
                                        </div>`);
                }
            }

            $('#add').click(function() {
                $('#staticBackdropLabel').html('Add Payment Gatway');
                $('#saveBtn').html('Submit');
                $('form#saveForm').attr('action', '{{ url('admin/payment-gatway') }}');
                $('form#saveForm')[0].reset();
                $('#put').html('');
                $('#paymentGatwayModal').modal('show');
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
                        $('#saveBtn').html(
                            `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Saving`
                        ).attr('disabled', true);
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
            $('.editPaymentGatway').click(function(e) {
                e.preventDefault();
                let id = $(this).attr('_id');
                var sel = $(this);
                let url = "{{ url('admin/payment-gatway') }}/" + id + '/edit';
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'JSON',
                    beforeSend: function() {
                        sel.html(
                            `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                        ).attr('disabled', true);
                    },
                    success: function(res) {

                        if (res.status) {
                            $('#payment_gatway').val(res.record.name);
                            $('#status').val(res.record.status);

                            optionChange(res.record.name, res.record);
                            $('#saveBtn').html('Update');
                            $('#staticBackdropLabel').html('Edit Payment Gatway');
                            $('form#saveForm').attr('action', '{{ url('admin/payment-gatway') }}/' + id);
                            $('#put').html('<input type="hidden" name="_method" value="PUT">');
                            $('#paymentGatwayModal').modal('show');
                        }
                        sel.html('<i class="fas fa-edit"></i>').removeAttr('disabled');
                    }
                });

            });
        </script>
    @endpush
@endsection
