@extends(layout())

@section('content')
@section('page_heading', 'Outlet List')

<div class="row">
    <div class="col-12 mt-2">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Outlet List</h3>
                <div class="card-tools">
                    <!-- <a href="javascript:void(0);" class="btn btn-sm btn-warning mr-2"><i class="fas fa-cloud-download-alt"></i>&nbsp;Export</a> -->
                    <!-- <a href="javascript:void(0);" id="import" class="btn btn-sm btn-success mr-2"><i class="fas fa-cloud-upload-alt"></i>&nbsp;Import</a> -->

                    <a href="{{ url('admin/outlets/create') }}" class="btn btn-sm btn-success mr-2"><i
                            class="fas fa-plus-circle"></i>&nbsp;Add</a>

                </div>
            </div>

            <!-- /.card-header -->
            <div class="card-body  py-4">
                <table id="table" class="table table-hover text-nowrap table-sm">
                    <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>Outlet Name</th>
                            <th>Name</th>
                            {{-- <th>Mobile No</th>
                            <th>Email</th> --}}

                            <th>State/City</th>
                            <th>Available Balance</th>
                            <th>Created Date</th>
                            <th>KYC</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>

                </table>
            </div>
            <!-- /.card-body -->

        </div>
        <!-- /.card -->
    </div>
</div>
<!-- /.row -->



@push('modal')
<!-- The Modal -->
<div class="modal" id="packageModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Assign Package</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form class="package-form-class" id="assignPackage" action="{{ url('admin/assign-package') }}">
                    @csrf
                    <div class="form-row">
                        <input type="hidden" id="outlet_id" name="outlet_id" value="">
                        <div class="col-md-12" id="packageData"></div>
                        <div class="form-group col-12 text-center mt-3">
                            <button type="submit" class="btn btn-sm btn-success" id="savePackage">Save</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer">

            </div>
        </div>
    </div>
</div>

<div class="modal" id="staffCommissionModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Staff Commission</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form class="package-form-class" id="saveStaffCommission"
                    action="{{ url('admin/save-staff-commission') }}">
                    @csrf
                    <div class="form-row">
                        <input type="hidden" id="outlet_id_" name="outlet_id" value="">
                        <div class="col-md-6">
                            <label>Type</label>
                            <select name="commission_type" class="form-control form-control-sm" id="commission_type">
                                <option value="flat">Flat</option>
                                <option value="persantage">Persantage</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Amount</label>
                            <input type="text" value="" id="commission_amount" name="commission_amount"
                                placeholder="Amount" class="form-control form-control-sm">
                        </div>
                        <div class="form-group col-12 text-center mt-3">
                            <button type="submit" class="btn btn-sm btn-success" id="saveCommission">Save</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer"></div>
        </div>
    </div>
</div>


<div class="modal" id="franchiseeCommissionModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Franchisee Commission</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form class="package-form-class" id="saveFranCommission"
                    action="{{ url('admin/save-franchisee-commission') }}">
                    @csrf
                    <div class="form-row">
                        <input type="hidden" id="outlet_id_1" name="outlet_id" value="">
                        <div class="col-md-6">
                            <label>Type</label>
                            <select name="type" class="form-control form-control-sm" id="type">
                                <option value="flat">Flat</option>
                                <option value="persantage">Persantage</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Amount</label>
                            <input type="text" value="" id="amount" name="amount"
                                placeholder="Amount" class="form-control form-control-sm">
                        </div>
                        <div class="form-group col-12 text-center mt-3">
                            <button type="submit" class="btn btn-sm btn-success" id="saveFranCommission">Save</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer"></div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.assignCheckbox', function() {

        var id = $(this).attr('_checkboxFlag');
        if ($(this).is(':checked')) {
            $('#' + id).prop('checked', true);
        } else {
            $('#' + id).prop('checked', false);
        }
    });

    $(document).on('click', '.package-form', function() {
        var _id = $(this).attr('data-id');
        $('#outlet_id').val(_id);
        var url = "{{ url('admin/outlet-packages') }}/" + _id;
        $.ajax({
            url: url,
            dataType: 'JSON',
            type: 'GET',
            success: function(res) {
                if (res.status) {
                    $('#packageData').html(res.data);
                    $('#packageModal').modal('show');
                } else {
                    alert(res, msg)
                }
            }
        })
    })

    /*start form submit functionality*/
    $("form#assignPackage").submit(function(e) {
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
                $('#savePackage').html(
                    `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`
                ).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#savePackage').html(`Save`).removeAttr('disabled');
                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                $.each(res.validation, (index, msg) => {
                    $(`#${index}_msg`).html(`${msg}`);
                })
                /*Start Validation Error Message*/

                /*Start Status message*/
                Swal.fire(
                    `${res.status?'Success':'Error'}!`,
                    res.msg,
                    `${res.status?'success':'error'}`,
                )
                /*End Status message*/
            }
        });
    });

    /*end form submit functionality*/
</script>
@endpush

@push('modal')
<!-- Modal -->
<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Import Csv File</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Download sample lead Import(CSV) file : <a href="{{ url('admin/order-sample') }}"
                        class="text-green">Download</a></p>
                <form id="import_form" action="{{ url('admin/outlet-import') }}" method="post">
                    @csrf

                    <div class="form-row">
                        <div class="form-group col-md-10">
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="file"
                                        class="custom-file-input custom-file-input-sm" id="imgInp" accept=".csv">
                                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                            </div>
                            <span id="file_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-2">
                            <input type="submit" class="btn btn-success btn-sm" id="saveFranCommissionBtn"
                                value="Import">
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.franchiseeComm', function() {
        $('#outlet_id_1').val($(this).attr('outlet_id'));

        $('#amount').val($(this).attr('amount'));
        $('#type').val($(this).attr('type'));
        $('#franchiseeCommissionModal').modal('show');
    });

    /*start form submit functionality*/
    $("form#saveFranCommission").submit(function(e) {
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
                $('#saveFranCommissionBtn').html(
                    `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`
                ).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#saveFranCommissionBtn').html(`Save`).removeAttr('disabled');
                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                $.each(res.validation, (index, msg) => {
                    $(`#${index}_msg`).html(`${msg}`);
                })
                /*Start Validation Error Message*/

                dataTableFun();
                /*Start Status message*/
                Swal.fire(
                    `${res.status?'Success':'Error'}!`,
                    res.msg,
                    `${res.status?'success':'error'}`,
                )
                /*End Status message*/
            }
        });
    });
    /*end form submit functionality*/

    $('#import').click(function(e) {
        e.preventDefault();
        $('form#import_form')[0].reset();
        let url = "{{ url('admin/outlet-import ') }}";
        $('form#import_form').attr('action', url);
        $('#importModal').modal('show');
    })
</script>
@endpush

@push('custom-script')
<script type="text/javascript">
    $(document).ready(function() {

        $(document).on('click', '.staffCommission', function() {
            var _id = $(this).attr('outlet_id');
            $('#outlet_id_').val(_id);

            $('#commission_amount').val($(this).attr('commission_amount'));
            $('#commission_type').val($(this).attr('commission_type'));
            $('#staffCommissionModal').modal('show');
        });

        /*start form submit functionality*/
        $("form#saveStaffCommission").submit(function(e) {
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
                    $('#saveCommission').html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`
                    ).attr('disabled', true);
                },
                success: function(res) {
                    //hide loader
                    $('#saveCommission').html(`Save`).removeAttr('disabled');
                    /*Start Validation Error Message*/
                    $('span.custom-text-danger').html('');
                    $.each(res.validation, (index, msg) => {
                        $(`#${index}_msg`).html(`${msg}`);
                    })
                    /*Start Validation Error Message*/

                    dataTableFun();
                    /*Start Status message*/
                    Swal.fire(
                        `${res.status?'Success':'Error'}!`,
                        res.msg,
                        `${res.status?'success':'error'}`,
                    )
                    /*End Status message*/
                }
            });
        });
        /*end form submit functionality*/

        dataTableFun();

        function dataTableFun() {
            $('#table').DataTable().clear().destroy();
            $('#table').DataTable({
                lengthMenu: [
                    [10, 30, 50, 100, 500],
                    [10, 30, 50, 100, 500]
                ], // page length options

                bProcessing: true,
                serverSide: true,
                scrollY: "auto",
                scrollCollapse: true,
                'ajax': {
                    "dataType": "json",
                    url: "{{ url('admin/outlets-ajax') }}",
                    data: {}
                },
                columns: [{
                        data: "sl_no"
                    },
                    {
                        data: 'outlet_name'
                    },
                    {
                        data: "name"
                    },
                    {
                        data: "state"
                    },
                    {
                        data: "available_blance"
                    },
                    {
                        data: "created_date"
                    },
                    {
                        data: "kyc"
                    },
                    {
                        data: "status"
                    },
                    {
                        data: "action"
                    }
                ],

                columnDefs: [{
                    orderable: false,
                    targets: [0, 1, 2, 3, 4, 5, 6, 7,8]
                }],
            });
        }



        $(document).on('click', '.activeVer', function() {
            var id = $(this).attr('_id');
            var val = $(this).attr('val');
            $.ajax({
                'url': "{{ url('admin/outlets-status') }}",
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
<script>
    $(document).ready(function() {

        $(document).on('click', '#generate_bill', function() {

            var url = "{{ url('admin/generate-bill') }}";
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to Generate Bill!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, generate it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#filter-form').prop('action', url).submit();
                }
            })

            // $('#submitBtn').trigger('submit');
        })
    })
</script>
@endpush

@push('modal')
<!-- The Modal -->
<div class="modal" id="package-modal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Shipment Package</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form class="package-form-class" id="assign-package-form">
                    <div class="package-response"></div>
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-12">
                            <label>Select Package</label>
                            <select class="form-control" name="package_id" required="">
                                <option value="">Select Package</option>
                                <option value="1">Silver</option>
                                <option value="2">Gold</option>
                            </select>
                        </div>
                        <div class="form-group col-12">
                            <input type="submit" name="submit" value="Assign" class="btn  btn-info">
                        </div>
                    </div>
                    <div class="outlet-container">

                    </div>
                </form>
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="banckModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Bank Charges/Commission</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="bankModal" action="{{ url('admin/outlet-bank') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" id="outlet_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>From KM</label>
                                    <input type="number" name="from_amount" id="from_amount" required
                                        class="form-control form-control-sm" placeholder="Enter Amount">
                                    <span id="from_amount_msg" class="custom-text-danger"></span>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>To KM</label>
                                    <input type="number" name="to_amount" id="to_amount" required
                                        class="form-control form-control-sm" placeholder="Enter Amount">
                                    <span id="to_amount_msg" class="custom-text-danger"></span>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Type</label>
                                    <select class="form-control form-control-sm" id="type" name="type">
                                        <option value="persantage">Persantage(%)</option>
                                        <option value="inr">INR</option>
                                    </select>
                                    <span id="type_msg" class="custom-text-danger"></span>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Charges</label>
                                    <input type="number" required name="charges" id="charges"
                                        class="form-control form-control-sm" placeholder="Enter Charges">
                                    <span id="charges_msg" class="custom-text-danger"></span>
                                </div>
                            </div>

                            <div class="form-group text-center">
                                <input type="submit" class="btn btn-success btn-sm" value="Submit" t>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.banckModal', function() {
        var id = $(this).attr('outlet_id');
        $.ajax({
            url: "{{ url('admin/outlet-bank-get') }}/" + id,
            type: "GET",
            data: {},
            dataType: "JSON",
            success: function(res) {
                $('#outlet_id').val(id);
                $('#sl').val(res.data.sl);
                $('#to_amount').val(res.data.to_amount);
                $('#from_amount').val(res.data.from_amount);
                $('#type').val(res.data.type);
                $('#charges').val(res.data.charges);
                $('#banckModal').modal('show');
            }
        })

    })

    /*start form submit functionality*/
    $("form#bankModal").submit(function(e) {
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
                $('.has-loader').addClass('has-loader-active');
            },
            success: function(res) {
                //hide loader
                $('.has-loader').removeClass('has-loader-active');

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
                    $('form#add-outlet')[0].reset();
                }
            }
        });
    });

    /*end form submit functionality*/
</script>
@endpush


@endsection