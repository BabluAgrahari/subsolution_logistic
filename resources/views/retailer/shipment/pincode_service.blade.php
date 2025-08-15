@extends('retailer.layouts.app')
@section('content')
<section class="content py-2">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Check Serviceable Pincode</h3>

                </div>
                <div class="card-body">
                    <div>
                        <form class="pincode-service" id="pincode-service-form">
                            @csrf
                            <div class="form-row">
                                <div class="form-group col-3">
                                    <label>Select Courier</label>
                                    <select class="form-control form-control-sm" name="api_name" required>
                                        @foreach($apiLists as $list)
                                        <option value="{{strtolower($list->name)}}">{{ ucwords(str_replace('_', ' ', str_replace('in_targos', 'int_', $list->name))) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-3">
                                    <label>Pincode</label>
                                    <input type="text" name="pincode" class="form-control form-control-sm" placeholder="Enter pincode" required>
                                </div>
                                <div class="form-group col-3 mt-4">
                                    <button type="submit" name="submit" id="searchBtn" class="btn btn-success btn-sm">Search</button>
                                </div>
                            </div>

                        </form>
                    </div>
                    <div class="row">
                        <div class="col-md-12 htmlData" id="htmlData"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('custom-script')
<script type="text/javascript">
    $('#pincode-service-form').submit(function(e) {
        var _this = $(this);
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: "{{url('retailer/get-pincode-service')}}",
            data: _this.serialize(),
            beforeSend: function() {
                $('#searchBtn').html(
                    `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`
                ).addClass('disabled');
            },
            dataType: 'json',
            success: function(res) {
                var html = '';
                if (res.status) {
                    html += `<div>
                   <table>
                    <tr>
                        <td><b>City</b> : </td>
                        <td>${res.record.city}</td>
                    </tr>
                    <tr>
                        <td><b>State </b> : </td>
                        <td>${res.record.state}</td>
                    </tr>
                    <tr>
                        <td><b>Pincode</b> : </td>
                        <td>${res.record.pincode}</td>
                    </tr>
                    <tr>
                        <td><b>Center</b></td>
                        <td>${res.record.center}</td>
                    </tr>
                    <tr>
                        <td><b>Payment Mode</b> : </td>
                        <td>${res.record.payment_type}</td>
                    </tr>
                    <tr>
                        <td><b>Msg</b> : </td>
                        <td>${res.record.msg}</td>
                    </tr>
                    </table>
                   </div>`;
                } else {
                    html = res.record.msg;
                }
                $('.htmlData').html(html);
            },
            complete: function() {
                $('#searchBtn').html('Search').removeAttr('disabled');
            }
        });
    });
</script>

@endpush
@endsection