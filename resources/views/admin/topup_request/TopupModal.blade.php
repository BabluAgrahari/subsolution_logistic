@push('modal')

<!-- Modal -->
<div class="modal fade" id="add_topup_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="heading_totup">Request For Topup</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="cover-loader-modal d-none">
                <div class="loader-modal"></div>
            </div>

            <div class="modal-body">
                <form id="add_topup_id" action="{{ url('admin/topup') }}" method="post">
                    @csrf
                    <div id="put"></div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Payment Mode</label>
                            <select class="form-control form-control-sm" required id="payment_mode" name="payment_mode">
                                <option value="phone_pay" selected>Phone Pay</option>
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
    $('#create_topup').click(function(e) {
        e.preventDefault();
        $('form#add_topup_id')[0].reset();
        let url = '{{ url("admin/topup") }}';
        $('#heading_topup').html('Request For Topup');
        $('#put').html('');
        $('form#add_topup_id').attr('action', url);
        $('#submit_topup_id').val('Submit');
        $('#add_topup_modal').modal('show');
    })


    $(document).on('click', '.edit_topup_id', function(e) {
        e.preventDefault();
        var id = $(this).attr('topup_id_id');
        var url = "{{ url('retailer/topup') }}/" + id + "/edit";
        $.ajax({
            url: url,
            method: 'GET',
            dataType: "JSON",
            data: {
                id: id,
            },
            success: function(res) {
                // var url = "{{ asset('attachment/payment_mode/')}}/" + res.topup_id;
                $('#name').val(res.name);
                $('#topup_id').val(res.topup_id);
                $('#status').val(res.status);

                let urlU = '{{ url("retailer/topup") }}/' + id;
                $('#heading_topup').html('Edit topup ID');
                $('#put').html('<input type="hidden" name="_method" value="PUT">');
                $('form#add_topup_id').attr('action', urlU);
                $('#submit_topup_id').val('Update');
                $('#add_topup_modal').modal('show');
            },

            error: function(error) {
                console.log(error)
            }
        });
    });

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
                if (res.status == 'success' || res.status == 'error') {
                    Swal.fire(
                        `${res.status}!`,
                        res.msg,
                        `${res.status}`,
                    )
                    setTimeout(function() {
                        location.reload();
                    }, 100)
                }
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