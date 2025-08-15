@extends('admin.layouts.app')
@section('content')
<style type="text/css">
  .ui-autocomplete {
    z-index: 100;
  }
</style>
<!-- Main content -->
<section class="content py-2">

  <!-- Default box -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Create Zone Area</h3>

      <div class="card-tools">
        <a href="{{url('admin/zone-area')}}" class="btn btn-sm btn-warning">Back</a>
      </div>
    </div>

    <form id="form" method="post" action="{{ url('admin/zone-area') }}" class="form-horizontal form-label-left" autocomplete="off">
      <div class="card-body">
        @csrf

        <div class="form-row">
          <div class="form-group col-4">
            <div class="">
              <label>Zone</label>
              <select name="zone_id" class="form-control" required="">
                <option value="">Select Zone</option>
                @foreach($zones as $zone)
                <option value="{{$zone->_id}}">{{$zone->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-group col-4">
            <div>
              <label>City name</label>
              <input type="text" name="city" id="city" class="form-control" placeholder="Enter City Name">
            </div>
          </div>

          <div class="form-group col-4">
            <div class="">
              <label>Area Name</label>
              <input type="text" name="area_name" id="area_name" class="form-control" placeholder="Enter Area Name">
            </div>
          </div>

          <div class="form-group col-md-4">
            <label>State</label>
            <input type="text" name="state" class="form-control" placeholder="State Name" id="state">

          </div>

          <div class="form-group col-4">
            <div>
              <label>Pincode</label>
              <input type="text" name="pincode" id="pincode" class="form-control" placeholder="Enter Pincode">
            </div>
          </div>
          <div class="form-group col-4">
            <div>
              <label>O.D.A</label>
              <select class="form-control" name="is_oda">
                <option value="1">Yes</option>
                <option value="0">No</option>
              </select>
            </div>
          </div>

          <div class="form-group col-4">
            <div class="">
              <label>Hill Status</label>
              <select class="form-control" name="hill_status">
                <option value="1">Yes</option>
                <option value="0">No</option>
              </select>
            </div>
          </div>
        </div>

      </div>

      <!-- /.card-body -->
      <div class="card-footer text-center">
        <a href=" {{ url('admin/zone-area') }}" class="btn btn-danger">Cancel</a>
        <button type="submit" class="btn btn-success" id="save">Save</button>
      </div>
    </form>
  </div>
</section>
<!-- /.content -->

@push('custom-script')
<script>
  $('#city').autocomplete({
    source: function(request, response) {
      $.ajax({
        url: "{{url('zone-area/postal-name')}}",
        dataType: "json",
        data: {
          name: request.term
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
      $('#city').val(ui.item.value);
      $('#state').val(ui.item.state);
      $('#pincode').val(ui.item.pincode);
      $('#area_name').val(ui.item.dist);
      console.log('ui item', ui.pincode);
      console.log('ui item', ui.pincode);
      // log( ui.item ?
      //   "Selected: " + ui.item.label :
      //   "Nothing selected, input was " + this.value);
    },
    open: function() {
      //$( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
    },
    close: function() {
      //$( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
    }
  });

  $('#pincode').autocomplete({
    source: function(request, response) {
      $.ajax({
        url: "{{url('zone-area/postal-pincode')}}",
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
      $('#pincode').val(ui.item.value);
      $('#area_name').val(ui.item.dist);
      console.log('ui item', ui.pincode);
      console.log('ui item', ui.pincode);
      // log( ui.item ?
      //   "Selected: " + ui.item.label :
      //   "Nothing selected, input was " + this.value);
    },
    open: function() {
      //$( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
    },
    close: function() {
      //$( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
    }
  });

  // $('body').on('keyup','#city',function(){
  // 	var cityname = $(this).val();
  // 	console.log('cityname ',cityname);
  // 	if(cityname.length > 2){
  // 		$.ajax({
  // 			type:"get",
  // 			url:"{{url('admin/zone-area/postal-name/')}}/"+cityname,
  // 			// dataType : 'json',
  // 			success:function(res){
  // 				console.log('res ',res);
  // 			}


  // 		});
  // 	}

  // });
  $('#form').submit(function(e) {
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
        $('#save').html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Saving...`).attr('disabled', true);
      },
      success: function(res) {
        //hide loader
        $('#save').html('Save').removeAttr('disabled');

        /*Start Validation Error Message*/
        $('span.custom-text-danger').html('');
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
        if (res.status == 'success') {
          //$('#form')[0].reset();
          $('#custom-file-label').html('');
        }
      }
    });
  });
</script>


<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#city').on('keyup', function() {
            var city = $(this).val();
            $.ajax({
                url: '/get-pincode',
                method: 'POST',
                data: {
                    _token: $('input[name="_token"]').val(),
                    city: city
                },
                success: function(response) {
                    if (response.pincode) {
                        $('#pincode').val(response.pincode);
                    } else {
                        $('#pincode').val('');
                    }
                }
            });
        });
    });
</script> -->
@endpush
@endsection