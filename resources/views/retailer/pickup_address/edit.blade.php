@extends('retailer.layouts.app')
@section('content')
@section('page_heading', 'Spent Amount Topup List')
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<style type="text/css">
  .ui-autocomplete {
    z-index: 100;
  }
</style>
<section class="content py-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit {{strtoupper($address->type)}}</h3>
            <div class="card-tools">
                <a href="{{url('retailer/pickup-address')}}" class="btn btn-sm btn-warning"><i class="fas fa-hand-point-left"></i>&nbsp;Back</a>
            </div>
        </div>

        <div class="card-body">
            <form id="pickupAddress" method="post" action="{{ url('retailer/pickup-address') }}/{{$address->_id}}" class="form-horizontal form-label-left" autocomplete="off">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="form-group col-sm-3">
                        <label for="name">Name <span class="requride_cls">*</span></label>
                        <input type="text" name="name" value="{{$address->name??''}}" class="form-control form-control-sm" id="name" placeholder="Name">
                        <span class="requride_cls" id="name_msg"></span>
                    </div>

                    <div class="form-group col-sm-3">
                        <label for="email">E-mail <span class="requride_cls">*</span></label>
                        <input type="text" name="email" value="{{$address->email??''}}" class="form-control form-control-sm" id="email" placeholder="E-mail" />
                        <span class="requride_cls" id="email_msg"></span>
                    </div>

                    <div class="form-group col-sm-3">
                        <label for="phone">Phone<span class="requride_cls">*</span></label>
                        <input type="text" name="phone" value="{{$address->phone??''}}" class="form-control form-control-sm" id="phone" placeholder="Phone">
                        <span class="requride_cls" id="phone_msg"></span>
                    </div>

                    <div class="form-group col-sm-3">
                        <label for="gst">GST </label>
                        <input type="text" name="gst" value="{{$address->gst??''}}" class="form-control form-control-sm" id="gst" placeholder="GST">
                        <span class="requride_cls" id="gst_msg"></span>
                    </div>
                </div>

                <div class="row">
                    
                    <div class="form-group col-sm-3">
                        <label for="pincode">Pincode <span class="requride_cls">*</span></label>
                        <input type="text" name="pincode" value="{{$address->pincode??''}}" class="pincodeS form-control form-control-sm" id="pincode" placeholder="Pincode">
                        <span class="requride_cls" id="pincode_msg"></span>
                    </div>

                    <div class="form-group col-sm-3">
                        <label for="country">City <span class="requride_cls">*</span></label>
                        <input type="text" class="city form-control form-control-sm" value="{{$address->city??''}}" readonly="" name="city" id="city" placeholder="City">
                        <span class="requride_cls" id="city_msg"></span>
                    </div>

                    <div class="form-group col-sm-3">
                        <label for="area_name">Area </label>
                        <input type="text" name="area_name" class=" area_name form-control form-control-sm" readonly="" value="{{$address->area_name??''}}" id="area_name" placeholder="Area ">
                        <span class="requride_cls" id="area_name_msg"></span>
                    </div>


                    <div class="form-group col-sm-3">
                        <label for="state">State <span class="requride_cls">*</span></label>
                        <input type="text" class="state form-control form-control-sm" value="{{$address->state??''}}" readonly="" name="state" id="state" placeholder="State">
                        <span class="requride_cls" id="state_msg"></span>
                    </div>
                    <input type="hidden" name="zone_id" id="zone_id" value="{{$address->zone_id ?? '' }}">
                </div>


                <div class="row">

                <div class="form-group col-sm-3">
                        <label for="warehouse_location">Warehoue Name <span class="requride_cls">*</span></label>
                        <input type="text" name="warehouse_location" readonly value="{{$address->warehouse_location??''}}" class="form-control form-control-sm" id="title" placeholder="Warehouse Location">
                        <span class="requride_cls" id="warehouse_location_msg"></span>
                    </div>

                    <div class="form-group col-sm-3">
                        <label for="country">Country <span class="requride_cls">*</span></label>
                        <input type="text" class="country form-control form-control-sm" value="{{$address->country??''}}" name="country" id="country">
                        <span class="requride_cls" id="country_msg"></span>
                    </div>
                    <div class="form-group col-sm-3">
                        <label for="address_1">Address 1 <span class="requride_cls">*</span></label>
                        <input type="text" name="address_1" class="form-control form-control-sm" value="{{$address->address_1??''}}" id="address-1" placeholder="Address 1">
                        <span class="requride_cls" id="address_1_msg"></span>
                    </div>

                    <div class="form-group col-sm-3">
                        <label for="status">Status <span class="requride_cls">*</span></label>
                        <select name="status" class="form-control form-control-sm" id="status">
                            <option value="1" {{$address->status?'selected':''}}>Active</option>
                            <option value="0" {{!$address->status || $address->status==0 ?'selected':''}}>Deactive</option>
                        </select>
                        <span class="requride_cls" id="status_msg"></span>
                    </div>

                    <div class="form-group col-sm-12 text-center">
                        <a href=" {{ url('retailer/pickup-address') }}" class="btn btn-danger">Cancel</a>

                        <button type="submit" class="btn btn-success" id="save">Update</button>
                    </div>
                </div>
            </form>

        </div>

</section>

<!-- /.content -->



@push('custom-script')

<script>
//  $(function(){
//         $('#pincode').autocomplete({
//             source: function(request, response) {
//                 $('#state').val('');
//                 $('#city').val('');
//                 $('#zone_id').val('');
//                 $('#area_name').val('');
//               $.ajax({
//                 url: "{{url('retailer/b2bgetpincode')}}",
//                 dataType: "json",
//                 data: {
//                   pincode: request.term
//                 },
//                 success: function(data) {
//                   console.log('res', data);
//                   response(data);
//                 }
//               });
//             },
//             minLength: 3,
//             select: function(event, ui) {
//               console.log('ui', ui);
//               $('#city').val(ui.item.city);
//               $('#state').val(ui.item.state);
//               $('#pincode').val(ui.item.value);
//               $('#area_name').val(ui.item.area_name);
//               $('#zone_id').val(ui.item.zone_id);
//             },
//              change: function( event, ui ) {
//                // console.log('okkkkkkkkkkk');
//              },
//             open: function() {
//               //$( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
//             },
//             close: function() {
//               //$( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
//             }
//         });
//     });

$('#pincode').keyup(function() {
            $('#state').val('');
            $('#area').val('');
            $('#zone_id').val('');
            $('#city').val('');
            let pincode = $(this).val();
            if (pincode.length < 6)
                return false;
            $.ajax({
                url: "{{url('retailer/getpincode')}}",
                dataType: "json",
                data: {
                    pincode: pincode
                },
                success: function(res) {
                    $('#city').val(res[0].city);
                    $('#state').val(res[0].state);
                    $('#area').val(res[0].area_name);
                    $('#zone_id').val(res[0].zone_id);
                }
            });
        })
// $('#pincode').on('keyup change show', function() {
//         let pincode = $(this).val();
//         $.ajax({
//             url: "{{url('retailer/getpincode')}}",
//             method: 'GET',
//             dataType: 'JSON',
//             success: function(res) {
//                 if (res.status == 'success')
//                     $.each(res.data, (index, val) => {
//                         if (val.pincode == pincode) {
//                             $('.city').val(val.city);
//                             $('.state').val(val.state);
//                             $('.area_name').val(val.area_name);
//                         } else {
//                             $('.city').val('');
//                             $('.state').val('');
//                             $('.area_name').val('');
//                         }
//                     })
//             }
//         })
//     })

    // $('body').on('change', '#state', function() {

    //     var state = $('#state').find(':selected').val();

    //     $('body').find("#city").val('').trigger('change');

    //     var settings = {

    //         "url": `https://api.countrystatecity.in/v1/countries/IN/states/${state}/cities`,

    //         "method": "GET",

    //         "headers": {

    //             "X-CSCAPI-KEY": "TjI0c3NLbVFSUmRUckZhdlY2cmROSjNsSmFQR2RjRkR0YTEyTk5KQg=="

    //         },

    //     };



    //     $.ajax(settings).done(function(res) {

    //         $('body').find("#city").val('').trigger('change');

    //         $("#city").html('<option value=""></option>');

    //         $.each(res, (index, value) => {

    //             $('body').find('#city').append(

    //                 `<option value=${value.name}>${value.name}</option>`)

    //         });

    //     });

    // })

    /*start form submit functionality*/
    $("form#pickupAddress").submit(function(e) {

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
                $('#save').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Updating...`).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#save').html('Update').removeAttr('disabled');

                /*Start Validation Error Message*/
                $('span.requride_cls').html('');
                $.each(res.validation, (index, msg) => {
                    $(`#${index}_msg`).html(`${msg}`);
                    $(`#${index}_msg`).addClass('text-danger')
                })
                /*Start Validation Error Message*/

                /*Start Status message*/
                if (res.status == 'success' || res.status == 'error') {
                    Swal.fire(
                        `${res.status}!`,
                        res.msg,
                        `${res.status}`,
                    )
                }
                /*End Status message*/

                //for reset all field
                if (res.status == 'success')
                    $('#custom-file-label').html('');
            }
        });
    });

    /*end form submit functionality*/
    $('.pincodeS').keyup(function() {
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
                    // console.log(res.data);
                    // var demo = sel.find('.country').val();
                    // alert(demo);
                    sel.find('.city').val(res.data.city);
                    sel.find('.state').val(res.data.state);
                    sel.find('.country').val(res.data.country);
                }
                // 
            }
        })
    })
</script>

@endpush

@endsection