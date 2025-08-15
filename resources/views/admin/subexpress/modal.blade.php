@push('modal')
<div class="modal fade" id="manualShipModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel"><i class="fas fa-shipping-fast"></i>&nbsp;Manual Ship</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message1"></div>
                <div class="row">
                    <div class="col-md-12">
                        <form id="manualShip" action="{{ url('admin/subexpress-manual-ship') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <!-- Form Element sizes -->
                            <input type="hidden" name="_id" id="_id">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>AWB No/LRN No</label>
                                    <input type="text" name="awb_no" class="form-control form-control-sm" placeholder="Enter AWB No/LRN No" required>
                                    <span id="awb_no_msg" class="custom-text-danger"></span>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Courier</label>
                                    <select class="form-control form-control-sm" name="courier" id="courier">
                                        <option class="row-1" value="manual">Manual</option>
                                        @foreach($api as $ap)
                                        <option value="{{$ap->name}}">{{ucwords(str_replace('_',' ',$ap->name))}}</option>
                                        @endforeach
                                    </select>
                                    <span id="courier_msg" class="custom-text-danger"></span>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Status</label>
                                    <select class="form-control form-control-sm" name="status" id="status">
                                        <option class="row-1" value="pending">Pending</option>
                                        <option class="row-1" value="shipped">Shipped</option>
                                        <option class="row-1" value="in_transit">In-Transit</option>
                                        <option class="row-1" value="ofd">OFD</option>
                                        <option class="row-1" value="delivered">Delivered</option>
                                        <option class="row-1" value="cancelled">cancelled</option>
                                        <option class="row-1" value="rto">RTO</option>
                                        <option class="row-1" value="rto_delivered">RTO Delivered</option>
                                    </select>
                                    <span id="status_msg" class="custom-text-danger"></span>
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Remarks</label>
                                    <textarea class="form-control form-control-sm" placeholder="Enter Remarks" name="remarks"></textarea>
                                </div>
                                <div class="form-group col-md-12 text-center">
                                    <button type="submit" id="shipBtn" class="btn btn-sm btn-success">Submit</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endpush

@push('cjs')
<script>
    $(document).on('click', '.manual', function() {
        $('#_id').val($(this).attr('_id'));
        $('#manualShipModal').modal('show');
    });

    /*start form submit functionality*/
    $("form#manualShip").submit(function(e) {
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
                $('#shipBtn').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;shipBtnting...`).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#shipBtn').html(`Submit`).removeAttr('disabled');

                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                $.each(res.validation, (index, msg) => {
                    $(`#${index}_msg`).html(`${msg}`);
                })
                /*Start Validation Error Message*/

                /*Start Status message*/
                status = res.status ? 'success' : 'error';
                Swal.fire(
                    `${status}!`,
                    res.msg,
                    `${status}`,
                ) /*End Status message*/

                //for reset all field
                if (res.status) {
                    $('form#manualShip')[0].reset();
                    $('#custom-file-label').html('');
                    setTimeout(function() {
                        location.reload();
                    }, 1000)
                }

            }
        });
    });
</script>
@endpush