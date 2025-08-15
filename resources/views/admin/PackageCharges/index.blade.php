@extends('admin.layouts.app')
@section('content')

<section class="content py-2">
  <div class="container-fluid">

    <div class="card card-default color-palette-box">
      <div class="card-header">
        <div class="row">
          <div class="col-md-3">
            <h6><i class="fa fa-square"></i>&nbsp;Package Charges </h6>
          </div>
          <div class="col-md-9">
            <div class=" product-btn-group d-flex justify-content-end">
              <button type="button" class="btn btn-success  btn-sm mr-2" id="add"><i class="fas fa-plus-circle"></i>&nbsp;Add</button>
              @if(!empty($filter))
              <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
              @else
              <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
              @endif
            </div>
          </div>
        </div>
      </div>

      <div class="card-body pt-1">
        <div class="row mb-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
          <div class="col-md-12 ml-auto">
            <form action="{{url('admin/package-charges')}}" method="GET">
              <div class="row" style="margin-top: 10px;">

                <div class="col-md-3">
                  <label>Select Courier</label>
                  <select class="form-control form-control-sm api_id select2" name="api_id" style="width: 100%;">
                    @foreach($apis as $api)
                    <option value="{{$api->_id}}" {{ !empty($filter['api_id']) && $filter['api_id']== $api->_id?'selected':''}}>{{ucwords(str_replace('_',' ',$api->name))}}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-3">
                  <label>Select Package</label>
                  <select class="form-control form-control-sm package_id select2" name="package_id" style="width: 100%;">
                    @foreach($packages as $package)
                    <option value="{{$package->_id}}" {{ !empty($filter['package_id']) && $filter['package_id']== $package->_id?'selected':''}}>{{ucwords(str_replace('_',' ',$package->name))}}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-2 mt-4">
                  <button type="submit" class="btn btn-success btn-sm "><i class="fas fa-search"></i>&nbsp;Search</button>
                  <a href="{{ url('admin/package-charges') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                </div>
              </div>
            </form>

          </div>
        </div>
        <div class="table-responsive p-0">
          <!-- <h5>Weight</h5> -->
          <table class="table table-hover table-sm text-nowrap">
            <thead>
              <tr>
                <th>#</th>
                <th>Package</th>
                <th>Courier</th>
                <th>CFT</th>
                <th>FromZone</th>
                <th>ToZone</th>
                <th>Minimum Weight</th>
                <th>Weight Charge</th>
                <th>Addon Weight</th>
                <th>Addon Charge</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @php
              $i = 1;
              @endphp
              @foreach($records as $record)
              @php
              $status = (int)$record->status == 1 ? 'Active' : 'Inactive';
              @endphp
              <tr>
                <td>{{$i++}}</td>
                <td>{{ucwords(str_replace('_',' ',$record->Package->name??''))}}</td>
                <td>{{ucwords(str_replace('_',' ',$record->Api->name??''))}}</td>
                <td>{{$record->cft}}</td>
                <td>{{$record->FromZone->name??''}}</td>
                <td>{{$record->ToZone->name??''}}</td>
                <td>{{$record->minimum_weight}}</td>
                <td>{{$record->weight_charge}}</td>
                <td>{{$record->addon_weight}}</td>
                <td>{{$record->addon_charge}}</td>
                <td>{{$status}}</td>
                <td><a href="javascript:void(0);" class="edit" _id="{{$record->_id}}"><i class="fas fa-edit"></i></a>
                  <a href="javascript:void(0)" _id="{{$record->_id}}" class="text-danger remove"><i class="fas fa-trash"></i></a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  </div>
</section>
<!-- The Modal -->
<div class="modal" id="modal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title" id="addHeading">Weight Charge</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <div id="message"></div>
        <form class="weight-charge-form" id="saveForm" action="{{url('admin/package-charges')}}" method="post">
          <div class="form-response"></div>
          @csrf
          <div id="put"></div>
          <div class="form-row">
            <div class="form-group col-6">
              <label>Select Package</label>
              <select class="form-control form-control-sm" name="package_id" id="package_id">
                <option value="">Select</option>
                @foreach($packages as $package)
                <option value="{{$package->_id}}">{{$package->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group col-6">
              <label>CFT</label>
              <select class="form-control form-control-sm" id="cft" name="cft">
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-6">
              <label>From Zone</label>
              <select class="form-control form-control-sm" name="from_zone_id" id="from_zone_id" required="">

              </select>
            </div>
            <div class="form-group col-6">
              <label>To Zone</label>
              <select class="form-control form-control-sm select2" name="to_zone_ids[]" id="to_zone_id" multiple required data-dropdown-css-class="select2-purple" style="width: 100%;" required="">

              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-6">
              <label>Minimum Weight(Kg)</label>
              <input type="text" name="minimum_weight" class="form-control form-control-sm" id="minimum_weight" placeholder="Minimum Weight" required="" />
            </div>
            <div class="form-group col-6">
              <label>Addon Weight(kg)</label>
              <input type="text" name="addon_weight" class="form-control form-control-sm" id="addon_weight" placeholder="Addon Weight" required="" />
            </div>

          </div>
          <div class="form-row">
            <div class="form-group col-6">
              <label>Weight Charges</label>
              <input type="text" name="weight_charge" id="weight_charge" class="form-control form-control-sm" placeholder="Weight Charge" required="" />
            </div>
            <div class="form-group col-6">
              <label>Addon Charges</label>
              <input type="text" name="addon_charge" id="addon_charge" class="form-control form-control-sm" placeholder="Addon Charges" required="" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-6 ">
              <label>Status</label>
              <select class="form-control form-control-sm" name="status" id="state">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>
            <div class="form-group col-12 mt-4 text-center">
              <button type="submit" class="btn btn-sm btn-info" id="save">Save</button>
            </div>
          </div>
        </form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">

      </div>

    </div>
  </div>
</div>

@push('custom-script')
<script>
  $('.select2').select2();
  $('#add').click(function() {
    $('#addHeading').html('Add Package Charges');
    $('#save').html('Save');
    $('form#saveForm').attr('action', '{{url("admin/package-charges")}}');
    $('form#saveForm')[0].reset();
    $('#put').html('');
    $('#to_zone_id').attr('multiple', true).select2();
    $('#modal').modal('show');
  });


  $(document).on('change', '.api_id', function() {
    getPackageByApi();
  });

  getPackageByApi();


  function getPackageByApi() {
    var api_id = $('.api_id').val();
    var package_id = $('.package_id').val();
    var url = "{{url('admin/get-package-by-api')}}/" + api_id;
    $.ajax({
      url: url,
      data: {
        'package_id': package_id
      },
      type: 'GET',
      dataType: "JSON",
      success: function(res) {

        if (res.status) {
          $('.package_id').html(res.option).select2();
        }
      }
    })
  }

  $(document).on('change', '#package_id', function() {
    var package_id = $(this).val();
    getPackageZone(package_id, '', '');
  });

  function getPackageZone(package_id, from_zone_id, to_zone_id) {

    var url = '{{url("admin/get-zone-by-package")}}/' + package_id;
    $.ajax({
      url: url,
      data: {
        'from_zone_id': from_zone_id,
        'to_zone_id': to_zone_id
      },
      dataType: 'JSON',
      success: function(res) {
        if (res.status) {
          $('#from_zone_id').html(res.form_zone);
          $('#to_zone_id').html(res.to_zone).select2();
        }
      }
    })
  }


  $('form#saveForm').submit(function(e) {
    e.preventDefault();
    formData = new FormData(this);
    let url = $(this).attr('action');
    var put = $('#putField').val();
    $.ajax({
      type: "POST",
      url: url,
      data: formData,
      dataType: 'json',
      cache: false,
      contentType: false,
      processData: false,
      beforeSend: function() {
        $('#save').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`).attr('disabled', true);
      },
      success: function(res) {
        //hide loader
        $('#save').html('Save').removeAttr('disabled');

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

        if (res.status) {
          if (put != 'PUT')
            $('form#saveForm').trigger('reset');
        }
      }
    });
  });


  //for edit

  $('.edit').click(function(e) {
    e.preventDefault();
    let id = $(this).attr('_id');
    var sel = $(this);
    let url = "{{url('admin/package-charges')}}/" + id + '/edit';
    $.ajax({
      url: url,
      type: 'GET',
      dataType: 'JSON',
      beforeSend: function() {
        sel.html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).attr('disabled', true);
      },
      success: function(res) {
        if (res.status) {
          $('#package_id').val(res.record.package_id);
          getPackageZone(res.record.package_id, res.record.from_zone_id, res.record.to_zone_id);
          $('#to_zone_id').select2();
          $('#cft').val(res.record.cft);

          $('#minimum_weight').val(res.record.minimum_weight);
          $('#addon_weight').val(res.record.addon_weight);
          $('#weight_charge').val(res.record.weight_charge);
          $('#addon_charge').val(res.record.addon_charge);
          $('#state').val(res.record.status);
          $('#save').html('Update');
          $('#addHeading').html('Edit Package');
          $('form#saveForm').attr('action', '{{url("admin/package-charges")}}/' + id);
          $('#put').html('<input type="hidden" id="putField" name="_method" value="PUT">');
          $('#to_zone_id').removeAttr('multiple');
          $('#modal').modal('show');
        }

        sel.html('<i class="fas fa-edit"></i>').removeAttr('disabled');
      }
    });

  });
</script>

<script>
  $(document).on('click', '.remove', function(e) {
    e.preventDefault(0);
    let id = $(this).attr('_id');
    let url = "{{url('admin/package-charges')}}/" + id;
    let tr = $(this).parent().parent();
    removeRecord(tr, url);

    // setTimeout(() => {
    //   location.reload();
    // }, 1000);
  })
</script>

@endpush
@endsection