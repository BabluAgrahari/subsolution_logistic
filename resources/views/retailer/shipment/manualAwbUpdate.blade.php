@push('modal')
<div class="modal fade" id="AwbUpdate" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Update LRN/AWB</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message123"></div>
                <form id="saveAwb" action="{{ url('retailer/update-awb') }}" method="post">
                    @csrf
                    <div class="form-row">
                        <input type="hidden" id="_id" name="_id">
                        <div class="form-group col-md-12">
                            <label>Courier</label>
                            <select id="courier_id" name="courier_id" class="form-control form-control-sm select2" style="width: 100%;">

                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>LRN</label>
                            <input type="text" name="lrn" id="lrn" class="form-control form-control-sm" placeholder="Enter LRN">
                            <span id="lrn_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>AWB</label>
                            <input type="text" name="awb" id="awb" class="form-control form-control-sm" placeholder="Enter AWB">
                            <span id="awb_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Status</label>
                            <select name="status" id="status" class="form-control form-control-sm" required>
                                <option value="">Select</option>
                                @foreach(config('global.status') as $status)
                                <option value="{{strtolower($status)}}">{{ucwords(str_replace('_',' ',$status))}}</option>
                                @endforeach
                            </select>
                            <span id="status_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Message</label>
                            <textarea class="form-control" name="message" id="message" placeholder="Enter Message"></textarea>
                        </div>

                    </div>

                    <div class="col-md-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-sm" id="saveBtn">Save</button>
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

        $(document).on('click', '.updateAwb', function() {
            var _id = $(this).attr('_id');
            $('#_id').val(_id);
            var url = "{{url('retailer/courier')}}/" + _id;
            $.ajax({
                url: url,
                type: 'GET',
                dataType: "JSON",
                success: function(res) {
                    if (res.status) {
                        $('#courier_id').html(res.html).select2();
                        $('#AwbUpdate').modal('show');
                    }
                }
            })

        });

        /*start form submit functionality*/
        $("form#saveAwb").submit(function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const url = $(this).attr('action');

            $('#saveBtn').html(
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
                    $('#saveBtn').html('Save').removeAttr('disabled');
                    $('span.text-danger').html('');

                    // Handle validation errors
                    if (res.validation) {
                        $.each(res.validation, (index, msg) => {
                            $(`#${index}_msg`).html(`${msg}`);
                        });
                        return false;
                    }

                    // Show status message
                    alertMsg(res.status, res.msg, 4000, '', 'message123');
                    // Reset form and reload page if necessary
                    if (res.status) {
                        setTimeout(() => {
                            location.reload();
                        }, 4000);
                    }
                })
                .fail(function(xhr, status, error) {
                    // Handle AJAX errors here
                    alertMsg(true, xhr.responseText, 10000);
                    $('#saveAwb').removeAttr('disabled');
                });
        });

    })
</script>
@endpush