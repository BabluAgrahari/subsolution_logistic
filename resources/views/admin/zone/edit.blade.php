@extends('admin.layouts.app')
@section('content')

<!-- Main content -->
<section class="content py-2">

    <!-- Default box -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Create Zone</h3>

            <div class="card-tools">
                <a href="{{url('admin/zone')}}" class="btn btn-sm btn-warning">Back</a>
            </div>
        </div>

        <form id="form" method="post" action="{{ url('admin/zone') }}/{{$zone->_id}}" class="form-horizontal form-label-left"  autocomplete="off">
            <div class="card-body">
                @csrf
                 @method('PUT')
                <div class="form-row">
                	<div class="form-group col-6">
                		<div class="">
                			<label>Zone</label>
                			<input type="text" name="name" placeholder="Enter zone " class="form-control" required="" value="{{$zone->name}}">
                		</div>
                	</div>
                	<div class="form-group col-6">
                		<div class="">
                			<label>Status</label>
                			<select class="form-control"  name="status">
                				<option value="1" {{ $zone->status == 1 ? 'selected' : '' }}>Active</option>
                				<option value="0" {{ $zone->status == 0 ? 'selected' : '' }}>Inactive</option>
                			</select>
                		</div>
                	</div>
                </div>

            </div>

            <!-- /.card-body -->
            <div class="card-footer text-center">
                <a href=" {{ url('admin/zone') }}" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn btn-success" id="save">Save</button>
            </div>
        </form>
    </div>
</section>
<!-- /.content -->

@push('custom-script')
<script>
	$('#form').submit(function(e){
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
@endpush
@endsection