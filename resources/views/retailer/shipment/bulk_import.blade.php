@push('modal')
<div class="modal fade" id="bulkImportModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel"><i class="fa-solid fa-cloud-arrow-up"></i>&nbsp;Bulk Import</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message1234"></div>
                <form id="bulkImport" action="{{ url('retailer/bulk-import') }}" method="post">
                    @csrf
                    <div class="form-row">
                        <div class="col-md-12 mb-2"><a href="{{asset('shipment_bulkimport.csv')}}" class="text-primary">Click Here</a> to Download Import sample File.</div>
                        <div class="form-group col-sm-12">
                            <label>Select Pickup Address<span class="requride_cls">*</span></label>
                            <select id="pickup_address_pincode" class="form-control form-control-sm" name="pickup_address_id" style="width: 100% !important; height:auto !important">
                                @if (!empty($addresses))
                                <option value="{{ $addresses->_id }}">
                                    {{ $addresses->warehouse_location }}/{{ $addresses->pincode }}
                                </option>

                                @endif
                            </select>

                            <span class="requride_cls cl" id="pickup_address_id_msg"></span>
                        </div>
                        <div class="card col-sm-12 p-2">
                            <div class="pickup-address">
                                @if (!empty($addresses))
                                <div>
                                    <span><b>Warehouse:</b></span><span>{{ $addresses->warehouse_location }}</span>
                                </div>
                                <div>{{ $addresses->city }}, {{ $addresses->state }},
                                    {{ $addresses->pincode }}
                                </div>
                                <div>{{ $addresses->address_1 }}</div>
                                @endif
                            </div>

                        </div>

                        <div class="form-group col-md-12">
                            <label for="">Upload File (CSV Only)<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="file" required class="form-control-sm custom-file-input" id="exampleInputFile"  accept=".xlsx, .xls,.csv">
                                    <label class="custom-file-label" style="height: 34px;" for="exampleInputFile">Choose file</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <p><b>Note*</b> All shipments are sent at the owner's risk.</p>
                    </div>
                    <div class="col-md-12 text-center mt-3">
                        <button type="submit" class="btn btn-success btn-sm" id="saveBtn1"><i class="fa-solid fa-cloud-arrow-up"></i>&nbsp;Upload</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
            </div>
        </div>

    </div>
</div>
</div>
@endpush

@push('cjs')
<script>
    $(document).ready(function() {

        $(document).on('click', '.bulk-import-btn', function() {
            $('#bulkImportModal').modal('show');
        });

        /*start form submit functionality*/
        $("form#bulkImport").submit(function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const url = $(this).attr('action');

            $('#saveBtn1').html(
                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Uploading...`
            ).attr('disabled', true);
            $.ajax({
                    data: formData,
                    type: "POST",
                    url: url,
                    dataType: 'json',
                    cache: false,
                    contentType: false,
                    processData: false
                })
                .done(function(res) {
                    // Hide loader
                    $('#saveBtn1').html('Upload').removeAttr('disabled');
                    $('span.text-danger').html('');

                    // Handle validation errors
                    if (res.validation) {
                        $.each(res.validation, (index, msg) => {
                            $(`#${index}_msg`).html(`${msg}`);
                        });
                        return false;
                    }

                    // Show status message
                    alertMsg(res.status, res.msg, 20000, '', 'message1234');
                    // Reset form and reload page if necessary
                    if (res.status) {
                        setTimeout(() => {
                            location.reload();
                        }, 4000);
                    }
                })
                .fail(function(xhr, status, error) {
                    // Handle AJAX errors here
                    alertMsg(true, xhr.responseText, 10000);
                    $('#saveAwb').removeAttr('disabled');
                });
        });



        $('#pickup_address_pincode').select2({
            ajax: {
                url: "{{ url('retailer/getpickup-address') }}",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                delay: 250,
                type: 'GET',
                data: function(params) {
                    return {
                        pincode: params.term, // search term
                    };
                },
                processResults: function(data) {
                    var arr = []
                    $.each(data, function(index, value) {
                        arr.push({
                            id: value?.pickup_id,
                            text: value?.value + '<br>' + value?.city + ', ' + value?.state + ', ' + value.address + ', ' + value?.pincode
                        })
                    })
                    return {
                        results: arr
                    };
                },
                cache: true
            },
            escapeMarkup: function(markup) {
                return markup;
            },
            minimumInputLength: 0,
            templateSelection: function(selected) {
                if (selected) {
                    return selected.text;
                }
                return 'Select pickup address';
            }
        }).on('select2:open', function(e) {
            // alert($('#pickup_address_pincode').val());
            if ($('#pickup_address_pincode').val() != null) {
                if ($('#pickup_address_pincode').val().length <= 2) {
                    $('.select2-dropdown').html(
                        '<div class="select2-results__message">Please enter Warehouse/Pincode minimum 2 Characters.</div>'
                    );
                }
            }
        }).on('select2:select', function(e) {
            var selectedData = e.params.data;
            let id = selectedData.id;
            $.ajax({
                url: "{{ url('retailer/get-pickup-detail') }}/" + id,
                type: 'GET',
                dataType: 'JSON',
                beforeSend: function() {
                    $('.pickup-address').html(
                        `<div class="text-center"><span class="text-center spinner-border spinner-border-sm" role="status" aria-hidden="true"></span></div>`
                    );
                },
                success: function(res) {
                    if (res.status) {
                        $('.pickup-address').html(`
                        <div><span><b>Warehouse: </b></span><span>${res.record.warehouse_location}</span></div>
                        <div>${res.record.city}, ${res.record.state}, ${res.record.pincode}</div>
                        <div>${res.record.address_1}</div>
                    `);
                    } else {
                        $('.pickup-address').html(`${res.msg}`);
                    }
                }
            })
        });


    })
</script>
@endpush