@extends('retailer.layouts.app')
@section('content')
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<style type="text/css">
    .ui-autocomplete {
        z-index: 100;
    }

    .cod-parent {
        display: none;
    }

    .address-text {
        height: 40px;
    }

    .card-box {
        box-shadow: rgba(0, 0, 0, 0.15) 0px 5px 15px;
        padding: 20px;
        margin-bottom: 30px;
    }



    .card-box label {
        margin-bottom: 5px !important;
    }
</style>
<!-- Main content -->
<section class="content py-2">

    <!-- Default box -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Pre Calculate Shipment</h3>
        </div>

        <form id="form" method="post" action="{{ url('retailer/pre-shipment-calculaton') }}" class="form-horizontal form-label-left" enctype="multipart/form-data" autocomplete="off">
            <div class="card-body">
                @csrf
                <!-- <div class="card-box mb-0"> -->
                <!-- <h6>Address Information:</h6>
                    <hr class="mt-0"> -->
                <div class="row">

                    <div class="form-group col-sm-2">
                        <label for="phone">Pickup Pincode<span class="requride_cls">*</span></label>
                        <input type="text" name="pickup_address" class="form-control form-control-sm" required id="pickup_address" placeholder="Pickup Address">
                        <span class="requride_cls" id="pickup_address_msg"></span>
                    </div>

                    <div class="form-group col-sm-3">
                        <label>Destination Pincode<span class="requride_cls">*</span></label>
                        <input type="text" name="delivery_address" class="form-control form-control-sm" required placeholder="Destination Address">
                        <span class="requride_cls" id="delivery_address_msg"></span>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Actual Weight</label>
                        <input type="text" name="parcel_weight" class="parcel_weight calculate_crf_weight form-control form-control-sm" required placeholder="Actual Weight">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Risk<span class="requride_cls">*</span></label>
                        <div>
                            <label><input type="radio" name="risk_type" value="owner_risk" required checked="" />Owner Risk</label><br />
                            <label><input type="radio" name="risk_type" value="carrier_risk" required />Carrier Risk</label>
                        </div>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Payment Mode<span class="requride_cls">*</span></label>
                        <div>
                            <label> <input type="radio" name="cod" required value="prepaid" checked="" />&nbsp;Prepaid</label><br>
                            <label><input type="radio" name="cod" required value="cod" />&nbsp;COD</label>
                        </div>
                        <div class="cod-parent">
                            <!-- <label>COD Amount </label> -->
                            <input type="number" name="cod_amount" class="form-control form-control-sm" placeholder="Enter COD amount" min="1">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-2">
                        <label>Invoice Amount<span class="requride_cls">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="invoices[0][invoice_amount]" placeholder="Invoice Amount">
                        <span class="requride_cls" id="invoice_amount_msg"></span>
                    </div>
                    <div class="form-group col-md-1 mt-4">
                        <a href="javascript:void(0);" id="add-more" class="btn btn-sm btn-success"><i class="fas fa-plus-circle"></i></a>
                    </div>
                </div>
                <div id="shipper_invoice"></div>



                <h6>Dimensions:</h6>
                <hr class="mt-0">

                <div class="row">

                    <div id="qtyDiv" class="col-md-12">
                        <div class="row">
                            <div class="form-group col-md-1">
                                <div class="form-check">
                                    <label class="form-check-label">
                                        <input type="radio" name="dimensions[0][type]" value="cm" id="typecm" class="dimension_type shipment_mode form-check-input calculate_crf_weight" checked>Cm
                                    </label>
                                </div>
                            </div>

                            <div class="form-group col-md-1">
                                <div class="form-check">
                                    <label class="form-check-label" for="typeinch">
                                        <input type="radio" name="dimensions[0][type]" value="inch" id="typeinch" class="dimension_type shipment_mode form-check-input  calculate_crf_weight">Inch
                                    </label>
                                </div>
                            </div>

                        </div>


                        <div class="qty-card row">
                            <div class="form-group col-md-2">
                                <label>No. of Box</label>
                                <input type="text" name="dimensions[0][box]" class="box calculate_crf_weight form-control form-control-sm" placeholder="Box">
                            </div>
                            <!--  <div class="form-group col-md-2">
                                    <label>Actual Weight</label>
                                    <input type="text" name="dimensions[0][parcel_weight]" class="box_weight calculate_crf_weight form-control form-control-sm" placeholder="Actual Weight">
                                </div> -->
                            <div class="form-group col-md-2">
                                <label>Length(<span class="inch_cm">cm</span>)</label>
                                <input type="number" name="dimensions[0][length]" class="length calculate_crf_weight form-control form-control-sm" placeholder="Length">
                            </div>

                            <div class="form-group col-md-2">
                                <label>Height(<span class="inch_cm">cm</span>)</label>
                                <input type="number" name="dimensions[0][height]" class="height calculate_crf_weight form-control form-control-sm" placeholder="Height">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Width(<span class="inch_cm">cm</span>)</label>
                                <input type="number" name="dimensions[0][width]" class="width calculate_crf_weight form-control form-control-sm" placeholder="Width">
                            </div>
                            <div class="form-group col-md-2">
                                <label title="Without CFT">Total Weight(<span class="inch_cm">Kg</span>)</label>
                                <input type="text" name="dimensions[0][total_weight_wc]" class="total_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Weight">
                            </div>
                            <input type="hidden" readonly name="dimensions[0][volumetric_weight_box]" class="volumetric_weight_box calculate_crf_weight form-control form-control-sm" placeholder="Vol Weight/Box">
                            <input type="hidden" readonly name="dimensions[0][volumetric_weight]" class="volumetric_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Vol Weight">
                            <div class="form-group col-md-1 mt-4">
                                <a href="javascript:void(0);" id="add-more-qty" class="btn btn-sm btn-success"><i class="fas fa-plus-circle"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="form-group col-md-3">
                        <label>Total Weight</label> -->
                    <input type="hidden" name="total_weight" id="total_weight" class="form-control form-control-sm" placeholder="Total Weight">
                    <!-- </div> -->
                </div>
                <!-- </div> -->
                <!-- 

                <div class="card-box">
                    <h6>Risk:</h6>
                    <hr class="mt-2">
                   
                </div> -->
            </div>

            <!-- /.card-body -->
            <div class="card-footer text-center">
                <a href=" {{ url('retilaer/b2b-shipment') }}" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn btn-success" id="save">Calculate</button>
            </div>
        </form>
    </div>
</section>
<!-- /.content -->

@push('custom-script')
<script>
    $(document).ready(function() {
        $('body').on('change', '[name="cod"]', function() {
            var cod = $('input[name="cod"]:checked').val(); //cod-parent
            if (cod == 'cod') {
                $('.cod-parent').show();
                $('input[name="cod_amount"]').prop('required', true);
            } else {
                $('.cod-parent').hide();
                $('input[name="cod_amount"]').prop('required', false);
            }
        });

        $(document).on('change', '.shipment_mode', function() {
            $('.box').trigger('keyup')
        });

        $(document).on('keyup change', '.calculate_crf_weight,.box', function() {
            let div = 27000;
            if ($('#typeinch').is(':checked')) {
                var type = 'inch';
                div = 1728;
            } else if ($('#typecm').is(':checked')) {
                var type = 'cm';
                div = 27000;
            }
            //console.log('type ',type);
            $('#qtyDiv').find('.qty-card').each(function() {
                let box = $(this).find('.box').val();
                let l = $(this).find('.length').val();
                let w = $(this).find('.width').val();
                let h = $(this).find('.height').val();
                let total_weight = ((l * w * h) * box) / div;
                console.log('Box ', box)
                console.log('l ', l)
                console.log('w ', w)
                console.log('h ', h)
                console.log('total_weight ', total_weight);
                $(this).find('.total_weight').val(total_weight.toFixed(2));
                //let total_weight_wc = $(this).find('.box').val();
            });
            $('.inch_cm').each(function() {
                $(this).text(type);
            });
        });

        $(document).on('keyup change', '.calculate', function() {

            let selector = $(this).parent().parent();
            let qty = selector.find('.qty').val();
            let price = selector.find('.box_value').val();
            if (qty < 0 || price < 0)
                return false;

            qty = qty ? qty : 0; //qty.replace(/\s/g, '');
            price = price ? price : 0; //price.replace(/\s/g, '');

            let amount = parseInt(qty) * parseFloat(price);
            selector.find('.total_value').val(amount);

            let amountV = 0;
            $('.product-card').each(function(e) {
                let V = $(this).find('.total_value').val();
                amountV = parseFloat(amountV) + parseFloat(V);
            })
            $('#total_amount').val(amountV);
        });

        $('#pin_code').autocomplete({
            source: function(request, response) {
                $('#state').val('');
                $('#area').val('');
                $('#zone_id').val('');
                $('#distic').val('');
                $.ajax({
                    url: "{{url('retailer/b2bgetpincode')}}",
                    dataType: "json",
                    data: {
                        pincode: request.term
                    },
                    success: function(data) {
                        console.log('res', data);
                        response(data);
                    }
                });
            },
            minLength: 3,
            select: function(event, ui) {
                console.log('ui', ui);
                $('#city').val(ui.item.city);
                $('#state').val(ui.item.state);
                $('#pin_code').val(ui.item.value);
                $('#area').val(ui.item.area_name);
                $('#zone_id').val(ui.item.zone_id);
            },
            change: function(event, ui) {
                // console.log('okkkkkkkkkkk');
            },
            open: function() {
                //$( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
            },
            close: function() {
                //$( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
            }
        });

        var i = 1;
        $(document).on('click', '#add-more', function() {

            let html = `<div  class="row">
                        <div class="form-group col-md-2">
                            <input type="text" class="form-control form-control-sm" name="invoices[${i}][invoice_amount]" placeholder="Invoice Amount">
                            <span class="requride_cls" id="invoice_amount_msg"></span>
                        </div>
                        <div class="form-group col-md-1">
                        <button type="button" class="remove btn-sm btn btn-danger"><i class="fas fa-minus-circle"></i></button>
                        </div></div>`;
            i++;
            $('#shipper_invoice').append(html);
        });


        var j = 1;
        $(document).on('click', '#add-more-qty', function() {
            var type = $('.dimension_type:checked').val();
            let html = `<div class="qty-card row">
                           <input type="hidden" name="dimensions[${j}][type]" value="${type}" class="calculate_crf_weight form-control form-control-sm">
                            <div class="form-group col-md-2">
                                <input type="number" name="dimensions[${j}][box]" class="box calculate_crf_weight form-control form-control-sm" placeholder="Box">
                            </div>
                           
                            <div class="form-group col-md-2">
                                <input type="number" name="dimensions[${j}][length]" class="length calculate_crf_weight form-control form-control-sm" placeholder="Length">
                            </div>

                            <div class="form-group col-md-2">
                                <input type="number" name="dimensions[${j}][height]" class="height calculate_crf_weight form-control form-control-sm" placeholder="Height">
                            </div>
                            <div class="form-group col-md-2">
                                <input type="number" name="dimensions[${j}][width]" class="width calculate_crf_weight form-control form-control-sm" placeholder="Width">
                            </div>
                            <div class="form-group col-md-2">
                                <input type="text" name="dimensions[${j}][total_weight_wc]" class="total_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Weight">
                            </div>
                            <input type="hidden" readonly name="dimensions[${j}][volumetric_weight_box]" class="volumetric_weight_box calculate_crf_weight form-control form-control-sm" placeholder="Vol Weight/Box">
                            <input type="hidden" readonly name="dimensions[${j}][volumetric_weight]" class="volumetric_weight calculate_crf_weight form-control form-control-sm" placeholder="Total Vol Weight">
                            
                            <div class="form-group col-md-1">
                            <button type="button" class="remove btn-sm btn btn-danger"><i class="fas fa-minus-circle"></i></button>
                            </div>
                        </div>`;

            // <div class="form-group col-md-2">
            //     </div>
            //     <div class="form-group col-md-2"> 
            //     </div>
            j++;
            $('#qtyDiv').append(html);
        });

        $(document).on('click', '.remove', function() {
            let sel = $(this).parent().parent();
            sel.fadeOut('slow');
        });

        /*start form submit functionality*/
        $("#form").submit(function(e) {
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
                    $('#save').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Calculating...`).attr('disabled', true);
                },
                success: function(res) {
                    //hide loader
                    if (res.status) {
                        $('#modalBody').html(res.html);
                        $('#shipModal').find('[type="submit"]').hide();
                        $('#shipModal').find('#exampleModalLabel').html('<i class="fas fa-shipping-fast"></i>&nbsp;Pre Shipment Calculation');
                        $('#shipModal').modal('show');
                    }
                },
                complete: function() {
                    $('#save').prop('disabled', false);
                    $('#save').text('Calculate');
                }
            });
        });
        /*end form submit functionality*/

        $('#e-way-bill').click(function() {
            if ($(this).is(':checked')) {
                $('#shipper_invoice').removeClass('d-none');
            } else {
                $('#shipper_invoice').addClass('d-none');
            }
        })
        $('#pincode').keyup(function() {
            let pincode = $(this).val();

            var sel = $(this).parent().parent();

            if (pincode.length != 6)
                return false;

            $.ajax({
                url: "{{url('retailer/get-pincode')}}/" + pincode,
                method: 'GET',
                dataType: 'JSON',
                success: function(res) {
                    if (res.status) {
                        $('#area').val(res.data.area);
                        $('#state').val(res.data.state);
                        $('#distic').val(res.data.city);
                    }
                    // 
                }
            })
        })
    });
</script>
@endpush
@include('retailer.shipment.ship')
@endsection