@push('modal')
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Import B2B Shipment Here</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message"></div>
                <p>Download sample CSV/Xlsx file : <a href="{{ asset('B2BOrderSample.xlsx') }}" class="text-green">Download</a></p>
                <form id="importOrder" action="{{ url('retailer/import-b2b') }}" method="post">
                    @csrf
                    <div class="form-group mt-1 col-md-10">
                        <label>Uploade CSV File&nbsp;<span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" name="file" class="custom-file-input custom-file-input-sm" required id="imgInp" accept=".csv,.xlsx">
                                <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                            </div>
                        </div>
                        <span id="file_msg" class="custom-text-danger"></span>
                    </div>

                    <div class="col-md-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-sm" id="saveImp">Import</button>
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

        $(document).on('click', '#import', function() {
            $('#importModal').modal('show');
        });

        /*start form submit functionality*/
        $("form#importOrder").submit(function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const url = $(this).attr('action');
            const update = $('#putInput').val();

            $('#saveImp').html(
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
                    $('#saveImp').html('Import').removeAttr('disabled');
                    $('span.text-danger').html('');

                    // Handle validation errors
                    if (res.validation) {
                        $.each(res.validation, (index, msg) => {
                            $(`#${index}_msg`).html(`${msg}`);
                        });
                        return false;
                    }

                    // Show status message
                    alertMsg(res.status, res.msg, 4000);

                    if (res.error)
                        alertMsg(false, res.msg2, 4000);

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
                    $('#saveImp').html('Import').removeAttr('disabled');
                });
        });

    })
</script>
@endpush