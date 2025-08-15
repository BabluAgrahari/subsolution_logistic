@push('modal')
<div class="modal fade" id="shipModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel"><i class="fas fa-shipping-fast"></i>&nbsp;Ship Order Here</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message"></div>
                <form id="shipOrder" action="{{ url('admin/subexpress-ship') }}" method="post">
                    @csrf
                    <input type="hidden" id="order_id" name="order_id">
                    <div class="row" id="modalBody">

                    </div>
                    <div class="col-md-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-sm" id="save"><i class="fas fa-shipping-fast"></i>&nbsp;Ship</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
            </div>
        </div>
    </div>
</div>
@endpush

@push('cjs')
<script>
    $(document).ready(function() {

        $(document).on('click', '.ship', function() {
            let _id = $(this).attr('_id');
            let that = (this);

            $('#order_id').val(_id);
            var url = "{{url('admin/subexpress-courier-list')}}/" + _id;
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'JSON',
                beforeSend: function() {

                },
                success: function(res) {
                    if (res.status) {
                        $('#modalBody').html(res.html);
                        $('#shipModal').modal('show');
                    }
                },
                complete: function() {

                }
            });

        });

        /*start form submit functionality*/
        $("form#shipOrder").submit(function(e) {
            e.preventDefault();

            formData = new FormData(this);
            var url = $(this).attr('action');
            let update = $('#putInput').val();
            let label1 = update == 'PUT' ? 'Update' : `Ship`;
            let label2 = update == 'PUT' ? 'Updating...' : 'Shipping...';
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
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;${label2}`
                    ).attr('disabled', true);
                },
                success: function(res) {

                    $('#save').html(label1).removeAttr('disabled');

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
                    if (res.status || !res.status) {
                        alertMsg(res.status, res.msg, 2000);
                    }
                    /*End Status message*/

                    //  window.location.href = "https://ship.subsolution.in/retailer/b2b-shipment";

                    //for reset all field
                    if (res.status && update != 'PUT')
                        $('form#shipOrder').trigger('reset');


                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                }
            });
        });
    })
</script>
@endpush