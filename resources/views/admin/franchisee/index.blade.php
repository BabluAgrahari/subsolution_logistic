@extends('admin.layouts.app')

@section('content')
    <div class="row mt-2">
        <div class="col-12 mt-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Franchisee List</h3>
                    <div class="card-tools">
                        <a href="{{ url('admin/franchisee/create') }}" class="btn btn-sm btn-success mr-4"
                            id="create_employee"><i class="fas fa-plus-circle"></i>&nbsp;Add</a>
                    </div>
                </div>

                <!-- /.card-header -->
                <div class="card-body table-responsive ">
                    <table id="table" class="table table-hover table-sm text-nowrap">
                        <thead>
                            <tr>
                                <th>Sr No.</th>
                                <th>Profile</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Franchisee</th>
                                <th>Address</th>
                                <th>Domain</th>
                                <th>Created Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $key => $record)
                                <?php if ($record->status == 1) {
                                    $status = ' <a href="javascript:void(0);"><span class="badge badge-success activeVer" id="active_' . $record->_id . '" _id="' . $record->_id . '" val="0">Active</span></a>';
                                } else {
                                    $status = ' <a href="javascript:void(0)"><span class="badge badge-danger activeVer" id="active_' . $record->_id . '" _id="' . $record->_id . '" val="1">Inactive</span></a>';
                                } ?>
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>
                                        <div class="image">
                                            <img src="{{ $record->profile ?? '' }}" style="width: 50px; height: 50px;"
                                                class="" alt="">
                                        </div>
                                    </td>
                                    <td>{{ $record->name }}
                                        <br>
                                        <small>{{ $record->email }}</small><br>
                                        <small>{{ $record->mobile_no }}</small>
                                    </td>
                                    <td>{{ ucwords($record->gender) }}</td>
                                    <td>{{ $record->franchisee_name }}
                                        <br>
                                        <small>{{ $record->franchisee_email }}</small>
                                    </td>
                                    <td>{{ $record->address }}</td>
                                    <td>{{ $record->domain }}</td>
                                    <td>{{ date('d,M Y', $record->created) }}</td>
                                    <td>{!! $status !!}</td>
                                    <td>

                                        <a href="{{ url('admin/payment-gatway/' . $record->_id) }}"
                                            _id="{{ $record->_id }}" class="paymentGatway text-warning"
                                            data-toggle="tooltip" data-placement="bottom"
                                            title="Payment Gatway Integrate"><i class="fa-solid fa-money-bill"></i></a>

                                        <a href="{{ url('admin/franchisee-channel/' . $record->_id) }}" class="text-info"
                                            data-toggle="tooltip" data-placement="bottom" title="Shopify Channel"><i
                                                class="fas fa-store"></i></a>

                                        <a href="javascript:void(0);" _id="{{ $record->_id }}"
                                            class="assignCourier text-success" data-toggle="tooltip" data-placement="bottom"
                                            title="Assign Courier"><i class="fas fa-swatchbook"></i></a>

                                        <a href="{{ url('admin/franchisee/' . $record->_id . '/edit') }}" class="text-info"
                                            data-toggle="tooltip" data-placement="bottom" title="Edit"><i
                                                class="far fa-edit"></i></a>
                                        <a href="{{ url('admin/franchisee-courier/' . $record->_id) }}" class="text-info"
                                            data-toggle="tooltip" data-placement="bottom" title="Add Courier"><i
                                                class="fa-solid fa-link-slash"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $records->appends(request()->toArray())->links() }}
                </div>
                <!-- /.card-body -->

            </div>
            <!-- /.card -->
        </div>
    </div>
    <!-- /.row -->

    @push('modal')
        <div class="modal fade" id="courierModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="exampleModalLabel">Assign Courier</h6>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="message22"></div>
                        <form id="saveAssignCourier" action="{{ url('admin/save-assign-courier') }}" method="post">
                            @csrf
                            <input type="hidden" name="franchisee_id" id="franchisee_id_">
                            <div class="row">
                                <div class="col-md-12" id="tableRow"></div>
                            </div>

                            <div class="col-md-12 text-center mt-3">
                                <button type="submit" class="btn btn-primary btn-sm" id="assignBtn">Assign Courier</button>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                    </div>
                </div>

            </div>
        </div>
    @endpush

    @push('custom-script')
        <script type="text/javascript">
            $(document).ready(function() {

                $(document).on('click', '.assignCourier', function() {
                    var _id = $(this).attr('_id');
                    $('#franchisee_id_').val(_id);
                    var url = "{{ url('admin/assign-courier-to-franchisee') }}/" + _id;
                    var sel = $(this);
                    $.ajax({
                        url: url,
                        type: "GET",
                        dataType: "JSON",
                        beforeSend: function() {
                            sel.html(
                                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                            ).attr('disabled', true)
                        },
                        success: function(res) {
                            sel.html(`<i class="fas fa-swatchbook"></i>`);
                            if (res.status) {
                                $('#tableRow').html(res.html);
                                $('#courierModal').modal('show');
                            } else {
                                Swal.fire(res.msg);
                            }
                        }
                    });
                });


                $("form#saveAssignCourier").submit(function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    const url = $(this).attr('action');

                    $('#assignBtn').html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Saving...`
                    ).attr('disabled', true);
                    $.ajax({
                            data: formData,
                            type: "POST",
                            url: url,
                            dataType: 'json',
                            cache: false,
                            contentType: false,
                            processData: false
                        })
                        .done(function(res) {
                            // Hide loader
                            $('#assignBtn').html('Assign Courier').removeAttr('disabled');
                            Swal.fire(
                                `${res.status?'Success':'Error'}!`,
                                res.msg,
                                `${res.status?'success':'error'}`,
                            )
                        });
                });



                $(document).on('click', '.remove_upi_id', function() {
                    var id = $(this).attr('upi_id_id');
                    var url = "{{ url('admin/upi') }}/" + id;
                    var tr = $(this).parent().parent();
                    removeRecord(tr, url);
                })

                $(document).on('click', '.activeVer', function() {
                    var id = $(this).attr('_id');
                    var val = $(this).attr('val');
                    $.ajax({
                        'url': "{{ url('admin/employee-status') }}",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            'id': id,
                            'status': val
                        },
                        type: 'POST',
                        dataType: 'json',
                        success: function(res) {
                            if (res.val == 1) {
                                $('#active_' + id).text('Active');
                                $('#active_' + id).attr('val', '0');
                                $('#active_' + id).removeClass('badge-danger');
                                $('#active_' + id).addClass('badge-success');
                            } else {
                                $('#active_' + id).text('Inactive');
                                $('#active_' + id).attr('val', '1');
                                $('#active_' + id).removeClass('badge-success');
                                $('#active_' + id).addClass('badge-danger');
                            }
                            Swal.fire(
                                `${res.status}!`,
                                res.msg,
                                `${res.status}`,
                            )
                        }
                    })

                })

            });
        </script>
    @endpush
@endsection
