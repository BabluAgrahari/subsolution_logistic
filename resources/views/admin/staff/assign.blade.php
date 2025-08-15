@push('modal')

<!-- The Modal -->
<div class="modal fade" id="allocate_retailer_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="heading_bank">Outlet List</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="cover-loader-modal d-none">
        <div class="loader-modal"></div>
      </div>

      <div class="modal-body" id="allocate_retailer">
        <form id="allocate_retailer_account" action="{{ url('admin/update-outlet') }}" method="post">
          @csrf
          <div class="row">
            <div class="col-md-12" id="">
              <input type="hidden" id="r_id" name="id">
              <div id="retailer1"></div>
              <div class="form-group mt-3 text-center">
                <input type="submit" class="btn btn-success btn-sm" id="update-outlet" value="Assign">
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
     $(document).on('click', '.assign', function(e) {
    e.preventDefault();
    var id = $(this).attr('_id');
    var url = "{{ url('admin/show-outlet') }}";
    $.ajax({
      url: url,
      method: 'GET',
      dataType: "JSON",
      data: {
        'id': id
      },
      success: function(res) {
        console.log(res);
        $('#retailer1').html(res);
        $('#r_id').val(id);
        $('#allocate_retailer_modal').modal('show');
      },

      error: function(error) {
        console.log(error)
      }
    });
  });
    $("form#allocate_retailer_account").submit(function(e) {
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

            success: function(res) {

                if (res.status == 'success' || res.status == 'error') {
                    Swal.fire(
                        `${res.status}!`,
                        res.msg,
                        `${res.status}`,
                    )
                }
                /*End Status message*/

                if (res.status == 'success') {
                    setTimeout(function() {
                        location.reload();
                    }, 1000)
                }
            }
        });
    });
</script>
@endpush