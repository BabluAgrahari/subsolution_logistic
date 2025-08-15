@extends('admin.layouts.app')
@section('content')

    <section class="content py-2">
        <div class="container-fluid">

            <div class="card card-default color-palette-box">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-3">
                            <h6><i class="fa fa-square"></i>&nbsp;Channel List </h6>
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
                            <form action="{{ url('admin/franchisee-channel') }}" method="GET">
                                <div class="row" style="margin-top: 10px;">
                                    <div class="col-md-3">
                                        <input type="text" class="form-control form-control-sm"
                                            placeholder="Channel Name"
                                            value="<?= !empty($filter['name']) ? $filter['name'] : '' ?>" name="name" />
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-success btn-sm "><i
                                                class="fas fa-search"></i>&nbsp;Search</button>
                                        <a href="{{ url('admin/franchisee-channel') }}" class="btn btn-danger btn-sm"><i
                                                class="fas fa-eraser"></i>&nbsp;Clear</a>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                    <div class="table-responsive p-0">
                        <div id="message"></div>
                        <table class="table table-head-fixed text-nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Channel Name</th>
                                    <th>Outlet</th>
                                    <th>Credentails</th>
                                    <th>Webhook Status</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($record as $key => $list)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ ucwords(str_replace('_', ' ', $list->name)) }}

                                        </td>
                                        <td>{{ $list->outlet_no }}
                                            <br>
                                            <small>{{ ucwords($list->outlet->outlet_name) }}</small>
                                        </td>
                                        <td>
                                            @if (!empty($list->credentails))
                                                <span class="text-success"><i class="fa-solid fa-check-double"></i></span>
                                            @else
                                            @endif
                                        </td>
                                        <td>
                                            @if (!empty($list->webhook_id) && !empty($list->webhook_address))
                                                <span class="text-success"><i class="fa-solid fa-check-double"></i></span>
                                                <br>
                                                <small>{{ $list->webhook_address }}</small>
                                            @else
                                                <span class="text-danger"><i class="fa-solid fa-xmark"></i></span>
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
                                                class="editCourier btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                                            @if (empty($list->webhook_id))
                                                <a href="javascript:void(0)" _id="{{ $list->_id }}"
                                                    class="setWebhook btn btn-info btn-sm" title="Set Webhook"><i
                                                        class="fas fa-link-slash"></i></a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                    {{ $record->appends($_GET)->links() }}
                </div>

            </div>

        </div>
    </section>

    @push('modal')
        <div class="modal fade" id="courierModal" dta-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Add Channel</h5>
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
                                        <label>Outlet <span class="text-danger">*</span></label>
                                        <select name="outlet_id" class="form-control form-control-sm" id="outlet_id" required>
                                            <option value="">Select</option>
                                            @foreach ($outlets as $outlet)
                                                <option value="{{ $outlet->_id }}">{{ $outlet->outlet_name }}</option>
                                            @endforeach
                                        </select>
                                        <span id="outlet_id_msg" class="text-danger"></span>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Channel Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" value="Shopify"
                                            name="name" id="name" placeholder="Enter Channel Name" required>
                                        <span id="name_msg" class="text-danger"></span>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Access Token <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="access_token"
                                            id="access_token" placeholder="Enter Access Token" required>
                                        <span id="access_token_msg" class="text-danger"></span>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Domain <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" name="domain"
                                            id="domain" placeholder="Enter Domain" required>
                                        <span id="domain_msg" class="text-danger"></span>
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

            $('#add').click(function() {
                $('#staticBackdropLabel').html('Add Channel');
                $('#saveBtn').html('Submit');
                $('form#saveForm').attr('action', '{{ url('admin/franchisee-channel') }}');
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
            $('.editCourier').click(function(e) {
                e.preventDefault();
                let id = $(this).attr('_id');
                var sel = $(this);
                let url = "{{ url('admin/franchisee-channel') }}/" + id + "/edit";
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
                            $('#outlet_id').val(res.record.outlet_id);
                            $('#name').val(res.record.name);
                            $('#access_token').val(res.record.credentails.access_token);
                            $('#domain').val(res.record.credentails.domain);
                            $('#status').val(res.record.status);

                            $('#saveBtn').html('Update');
                            $('#staticBackdropLabel').html('Edit Channel');
                            $('form#saveForm').attr('action', '{{ url('admin/franchisee-channel') }}/' +
                                id);
                            $('#put').html('<input type="hidden" name="_method" value="PUT">');
                            $('#courierModal').modal('show');
                        }
                        sel.html('<i class="fas fa-edit"></i>').removeAttr('disabled');
                    }
                });

            });

            $(document).on('click', '.setWebhook', function(e) {
                e.preventDefault();
                var sel = $(this);
                let id = $(this).attr('_id');
                let url = "{{ url('admin/franchisee-channel') }}/" + id + "/set-webhook";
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
                        sel.html(`<i class="fas fa-link-slash"></i>`).attr('disabled', false);
                        alertMsg(res.status, res.msg, 2000);
                        if (res.status == true) {
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        }
                    }
                });
            });
        </script>

        <script>
            $(document).on('click', '.remove', function(e) {
                e.preventDefault(0);
                let id = $(this).attr('_id');
                let url = "{{ url('admin/franchisee-channel') }}/" + id;
                let tr = $(this).parent().parent();
                removeRecord(tr, url);

                setTimeout(() => {
                    location.reload();
                }, 1000);
            })
        </script>
    @endpush
@endsection
