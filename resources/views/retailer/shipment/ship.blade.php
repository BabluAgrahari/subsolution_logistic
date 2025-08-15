<style>
    .bg-success {
        color: #fff;
        background-color: #2fc296 !important;
    }
</style>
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
                <form id="shipOrder" action="{{ url('retailer/ship-order') }}" method="post">
                    @csrf
                    <input type="hidden" id="order_id" name="order_id">
                    <div class="row" id="modalBody">

                    </div>

                    <div class="row" id="parcelxHtml">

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

        $(document).on('click', '.pxClass', function() {
            let type = $(this).attr('type_');
            let charge = $(this).attr('charge');
            let weight = $(this).attr('weight');
            $('#px_type').val(type);
            $('#px_weight').val(weight);
            $('#px_charge').val(charge);
        });

        $(document).on('click', '.docsApi_', function() {
            $('#docsAddress').removeClass('d-none');
            $('.addressRadion').attr('required', true);
        })

        $(document).on('click', '.api-class_', function() {
            $('#docsAddress').addClass('d-none');
            $('.addressRadion').attr('required', false);
        })

        $(document).on('click', '.docsApi', function() {
            if ($(this).is(':checked')) {
                var apiN = $(this).attr('keyN');
                $('.sub_api').val(apiN);
                // sub_api
            } else {
                $('#').val('');
            }
        })

        $(document).on('click', '.ship', function() {
            let _id = $(this).attr('_id');
            $('#order_id').val(_id);
            var selector = $(this);
            var url = "{{url('retailer/courier-list')}}/" + _id;
            $.ajax({
                type: 'GET',
                url: url,
                data: {},
                dataType: 'JSON',
                beforeSend: function() {
                    selector.html(
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                    ).addClass('disabled');
                },
                success: function(res) {
                    selector.html('<i class="fas fa-shipping-fast"></i>').removeClass('disabled');
                    if (res.status) {
                        $('#modalBody').html(res.html);
                        $('#shipModal').modal('show');
                        getParcelX(_id);
                        var chargesArray = [];
                        $(".allCharge").each(function() {
                            var charge = parseFloat($(this).val());
                            var id = $(this).attr("_id");
                            chargesArray.push({
                                id: id,
                                charge: charge
                            });
                        });
                        var lowestChargeObj = chargesArray.reduce(function(prev, curr) {
                            return prev.charge < curr.charge ? prev : curr;
                        });
                        $('#cardHeader' + lowestChargeObj.id).addClass('bg-success');
                    }
                }
            });
        });


        function getParcelX(id) {

            var url = "{{url('retailer/get-parcelx')}}/" + id;
            $.ajax({
                url: url,
                dataType: 'JSON',
                type: 'GET',
                beforeSend: function() {
                    $('#parcelxHtml').html(
                        `<div class="col-md-1 m-auto"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span></div>`
                    );
                },
                success: function(res) {
                    if (res.status) {
                        $('#parcelxHtml').html(res.html);

                        $('.card-header').removeClass('bg-info');
                        var chargesArray = [];
                        $(".allCharge").each(function() {
                            var charge = parseFloat($(this).val());
                            var id = $(this).attr("_id");
                            chargesArray.push({
                                id: id,
                                charge: charge
                            });
                        });

                        var lowestChargeObj = chargesArray.reduce(function(prev, curr) {
                            return prev.charge < curr.charge ? prev : curr;
                        });
                        $('#cardHeader' + lowestChargeObj.id).addClass('bg-success');
                    } else {
                        $('#parcelxHtml').html(``);
                    }
                }
            })

        }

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

                    //hide loader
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
                        var time = 70000;
                        if (res.type == 'warehouse')
                            time = 500000;

                        if (res.status) {
                            Swal.fire({
                                title: "Success",
                                text: res.msg,
                                icon: "success"
                            }).then(function() {
                                location.reload();
                            });
                            $('#modalBody').html('');
                            $('#shipModal').modal('hide');
                        } else {
                            alertMsg(res.status, res.msg, time);
                        }
                    }
                    /*End Status message*/

                    //for reset all field
                    if (res.status && update != 'PUT')
                        $('form#shipOrder').trigger('reset');

                    if (res.type != 'warehouse' && res.status) {
                        setTimeout(function() {
                            window.location.reload();
                        }, time);
                    }
                }
            });
        });
    })
</script>
@endpush