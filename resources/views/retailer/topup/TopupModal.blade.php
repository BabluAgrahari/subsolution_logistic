@push('modal')

<!-- Modal -->
<div class="modal fade" id="add_topup_modal_" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="heading_totup">Recharge Wallet</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="cover-loader-modal d-none">
                <div class="loader-modal"></div>
            </div>

            <div class="modal-body">
                <form id="add_topup_id" action="{{ url('retailer/wallet-recharge') }}" method="post">
                    @csrf
                    <div id="put"></div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Payment Mode</label>
                            <select class="form-control form-control-sm" required id="payment_mode" name="payment_mode">
                                <option value="payWebsiteDuniya" selected>UPI</option>
                                @if(empty(Auth::user()->franchisee_id))
                                <option value="phonePe">PhonePe</option>
                                @endif
                            </select>
                            <span id="payment_mode_msg" class="custom-text-danger"></span>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Amount</label>
                            <input type="number" placeholder="Enter Amount" id="name" required name="amount" class="form-control form-control-sm">
                            <span id="amount_msg" class="custom-text-danger"></span>
                        </div>

                        <div class="form-group col-md-12 text-center">
                            <input type="submit" class="btn btn-success btn-sm" id="submit_topup_id" value="Submit">
                        </div>
                    </div>
            </div>
            </form>
        </div>
    </div>
</div>
</div>


<script>
    $('#create_topup_').click(function(e) {
        e.preventDefault();
        $('form#add_topup_id')[0].reset();
        let url = '{{ url("retailer/wallet-recharge") }}';
        $('#heading_topup').html('Wallet Recharge');
        $('#put').html('');
        $('form#add_topup_id').attr('action', url);
        $('#submit_topup_id').val('Submit');
        $('#add_topup_modal_').modal('show');
    })

    /*start form submit functionality*/
    $("form#add_topup_id").submit(function(e) {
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
                $('.cover-loader-modal').removeClass('d-none');
                $('.modal-body').hide();
            },
            success: function(res) {
                //hide loader
                $('.cover-loader-modal').addClass('d-none');
                $('.modal-body').show();


                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                $.each(res.validation, (index, msg) => {
                    $(`#${index}_msg`).html(`${msg}`);
                })
                /*Start Validation Error Message*/

                if (res.paymentStatus) {
                    location.href = res.url;
                    return true;
                }
                /*Start Status message*/
                Swal.fire(
                    `${res.status?'Success':'Error'}!`,
                    res.msg,
                    `${res.status?'success':'error'}`,
                ).then(function() {
                    location.reload();
                })

                /*End Status message*/

                //for reset all field
                if (res.status == 'success') {
                    $('form#add_topup_id')[0].reset();
                }
            }
        });
    });

    /*end form submit functionality*/
</script>
@endpush