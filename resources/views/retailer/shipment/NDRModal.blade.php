@push('modal')
<div class="modal fade" id="NDRModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">NDR Shipment</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message12"></div>
                <form id="NDROrder" action="{{ url('retailer/ndr-action') }}" method="post">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>AWB</label>
                            <input type="text" name="awb" id="awb" readonly required class="form-control form-control-sm" placeholder="Enter AWB">
                            <span id="awb_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Action</label>
                            <select name="action" id="action" class="form-control form-control-sm" required>
                                <option value="">Select</option>
                                <option value="DEFER_DLV">Deffered Delivery</option>
                                <option value="EDIT_DETAILS">Edit Details</option>
                                <option value="RE-ATTEMPT">Re-Attempt</option>
                            </select>
                            <span id="action_msg" class="custom-text-danger"></span>
                        </div>
                    </div>

                    <div class="form-row" id="fieldHtml">
                    </div>

                    <div class="col-md-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-sm" id="saveNDR">Save</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
            </div>
        </div>

    </div>
</div>
</div>
@endpush

@push('cjs')
<script>
    $(document).ready(function() {

        $(document).on('change', '#action', function() {

            var action = $(this).val();
            var html = '';
            if (action == 'DEFER_DLV') {
                html = `<div class="form-group col-md-12">
                            <label>Deffered Date</label>
                            <input type="date" name="deferred_date" id="deferred_date" class="form-control-sm form-control" required>
                            <span id="deferred_date_msg" class="custom-text-danger"></span>
                        </div>`;
            } else if (action == 'EDIT_DETAILS') {
                html = `<div class="form-group col-md-6">
                            <label>Name</label>
                            <input type="text" name="name" id="name" class="form-control-sm form-control" placeholder="Enter Name">
                            <span id="name_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Phone</label>
                            <input type="numeric" name="phone" id="phone" class="form-control-sm form-control" placeholder="Enter Phone">
                            <span id="phone_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-12">
                            <label>Address</label>
                            <textarea name="address" id="address" class="form-control-sm form-control" placeholder="Enter Address"></textarea>
                            <span id="address_msg" class="custom-text-danger"></span>
                        </div>`;
            } else if (action == 'RE-ATTEMPT') {
                html = ``;;
            }
            $('#fieldHtml').html(html);
        })


        $(document).on('click', '.ndr', function() {
            var awb = $(this).attr('awb');
            $('#awb').val(awb);
            $('#NDRModal').modal('show');
        });

        /*start form submit functionality*/
        $("form#NDROrder").submit(function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const url = $(this).attr('action');
            const update = $('#putInput').val();

            $('#saveNDR').html(
                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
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
                    $('#saveNDR').html('Save').removeAttr('disabled');
                    $('span.text-danger').html('');

                    // Handle validation errors
                    if (res.validation) {
                        $.each(res.validation, (index, msg) => {
                            $(`#${index}_msg`).html(`${msg}`);
                        });
                        return false;
                    }

                    // Show status message
                    alertMsg(res.status, res.msg, 4000,'','message12');
                    // Reset form and reload page if necessary
                    if (res.status) {
                        setTimeout(() => {
                            location.reload();
                        }, 4000);
                    }
                })
                .fail(function(xhr, status, error) {
                    // Handle AJAX errors here
                    console.log(xhr.responseText);
                    alertMsg(true, xhr.responseText, 10000);
                    $('#saveNDR').html('Save').removeAttr('disabled');
                });
        });

    })
</script>
@endpush