@extends('admin.layouts.app')
@section('content')
<style>
    .stateScroll {
        height: 200px;
        overflow-y: auto;

    }
</style>
<!-- Main content -->
<section class="content py-2">

    <!-- Default box -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Create Courier Zone</h3>

            <div class="card-tools">
                <a href="{{url('admin/courier-zone')}}" class="btn btn-sm btn-warning">Back</a>
            </div>
        </div>

        <form id="form" method="post" action="{{ url('admin/courier-zone') }}" class="form-horizontal form-label-left" autocomplete="off">
            <div class="card-body">
                @csrf
                <div class="form-row">
                    <div class="form-group col-md-10">
                        <label>Courier(Apis)</label>
                        <select name="api_ids[]" id="api_ids" class="form-control form-control-sm select2" multiple required data-dropdown-css-class="select2-purple" style="width: 100%;">
                            @foreach ($apis as $api)
                            <option value="{{ $api->_id }}">{{ ucwords(str_replace('_',' ',$api->name)) }}</option>
                            @endforeach
                        </select>
                        <span id="api_ids_msg" class="custom-text-danger"></span>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Zone</label>
                        <input type="text" class="form-control form-control-sm" name="zone" placeholder="Enter Zone">
                        <span id="zone_msg" class="custom-text-danger"></span>

                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control form-control-sm" name="status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Select States</label>
                        <div><label><input type="checkbox" class="allState">&nbsp;All</label></div>
                        <div class="stateScroll" id="stateCheckbox">
                            @foreach($states as $state)
                            <div><label><input type="checkbox" name="state_ids[]" class="checkboxState" value="{{$state->_id}}">&nbsp;{{$state->state??''}}</label></div>
                            @endforeach
                        </div>

                        <span id="state_ids_msg" class="custom-text-danger"></span>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Select City</label>
                        <div id="citySelect" class="d-none"><label><input type="checkbox" class="allCity">&nbsp;All</label></div>
                        <div class="stateScroll" id="cityCheckbox">

                        </div>
                        <span id="city_ids_msg" class="custom-text-danger"></span>
                    </div>
                </div>

            </div>

            <!-- /.card-body -->
            <div class="card-footer text-center">
                <a href=" {{ url('admin/courier-zone') }}" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn btn-success" id="save">Save</button>
            </div>
        </form>
    </div>
</section>
<!-- /.content -->

@push('custom-script')
<script>
    $('#select2').select2();

    $(document).on('click', '.checkboxState', function() {

        cityCheckbox()
    });

    function cityCheckbox() {
        var ids = [];
        $("#stateCheckbox input[type=checkbox]:checked").each(function(i) {
            if ($(this).val() != 'on')
                ids.push($(this).val());
        });

        var url = "{{url('admin/get-city')}}";
        $.ajax({
            url: url,
            data: {
                'ids': ids,
                '_token': '{{csrf_token()}}'
            },
            dataType: 'JSON',
            type: "POST",
            success: function(res) {
                if (res.status) {
                    $('#cityCheckbox').html(res.checkbox);
                    $('#citySelect').removeClass('d-none');
                    $('.allCity').prop('checked', false);
                } else {
                    Swal.fire(
                        `${res.status?'Success':'Error'}!`,
                        res.msg,
                        `${res.status?'success':'error'}`,
                    )
                }
            }
        })
    }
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
                    $('#form')[0].reset();
                    $('#custom-file-label').html('');
                }
            }
        });
    });

    $(document).on('click', '.allCity', function() {
        $('.cityCheckbox').prop('checked', this.checked);

    });
    $(document).on('click', '.allState', function() {
        $('.checkboxState').prop('checked', this.checked);
        $('.allCity').prop('checked', false);
        cityCheckbox();
    });
</script>
@endpush
@endsection