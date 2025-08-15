@push('modal')
<div class="modal fade" id="charge" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel"><i class="fas fa-shipping-fast"></i>&nbsp;All Charges</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body other-charges-list">
            </div>
            <div class="modal-footer"></div>
        </div>
    </div>
</div>
@endpush

@push('cjs')
<script>
    $(document).ready(function() {

        $(document).on('click', '.charge', function() {
            var _id = $(this).attr('_id');
            var selector = $(this);
            $.ajax({
                type: 'GET',
                url: "{{url('retailer/get-charges')}}/" + _id,
                dataType: 'json',
                beforeSend: function() {
                    selector.append(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).attr('disabled', true);
                },
                success: function(res) {
                    $('.spinner-border').remove().attr('disabled', false);
                    if (res.status) {
                        $('.other-charges-list').html(res.html);
                        $('#charge').modal('show');
                    }

                },
                complete: function() {

                }
            });
        });

        /*start form submit functionality*/
    })
</script>
@endpush