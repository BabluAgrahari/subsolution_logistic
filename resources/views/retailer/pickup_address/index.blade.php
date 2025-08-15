@extends('retailer.layouts.app')
@section('content')

<!-- Main content -->
<section class="content py-2">

    <!-- Default box -->
    <div class="card">
        <div class="card-header row">

            <div class="col-md-7">
                <h3 class="card-title">Pickup Address List</h3>
                {{-- <ul class="nav nav-pills">
                    @if(!empty(ShipmentOption()->b2b_shipment) && ShipmentOption()->b2b_shipment)
                    <li class="nav-item">
                        <a class="nav-link status {{$type=='b2b'?'active':''}}" href="{{url('retailer/pickup-address/b2b')}}">B2B Warehouse</a>
                </li>
                @endif
                @if(!empty(ShipmentOption()->b2c_shipment) && ShipmentOption()->b2c_shipment)
                <li class="nav-item">
                    <a class="nav-link status {{$type=='b2c'?'active':''}}" href="{{url('retailer/pickup-address/b2c')}}">B2C Warehouse</a>
                </li>
                @endif
                </ul> --}}
            </div>
            <div class="col-md-5 card-tools">
                <a href="{{ url('retailer/pickup-address/create') }}"><button class="btn btn-success" style="float:right;"><i class="fa fa-plus"></i> Add</button></a>
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover text-nowrap table-sm">
                <thead>
                    <tr>
                        <th>Sr No.</th>
                        <th>Code</th>
                        <th>Warehouse Name</th>
                        <th>Address 1</th>
                        <th>Pincode</th>
                        <th>Add Id1</th>
                        <th>Add Id2</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($lists as $key => $address)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{$address->code}}</td>
                        <td>{{ $address->warehouse_location }}</td>
                        <td>{{ $address->address_1 }}</td>
                        <td>{{ $address->pincode }}</td>
                        <td>{{$address->address_id}}</td>
                        <td>{{$address->address_id_1}}</td>
                        <td><span class="badge {{ $address->status == 1 ? 'bg-success' : 'bg-danger' }} ">{{ $address->status == 1 ? 'Active' : 'Deactive' }}</span>
                        </td>
                        <td>
                            <a class="btn btn-info btn-sm" href="{{ url('retailer/pickup-address/'.$address->_id.'/edit') }}" data-toggle="tooltip" data-placement="right" title="Edit"><i class="far fa-edit"></i></a></a>
                            <a class="btn btn-info btn-xs assignApi" href="javascript:void(0);" warehouse="{{$address->warehouse_location}}" _id="{{$address->_id}}">Assign API</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- /.card -->

</section>
<!-- /.content -->
@push('modal')
<div class="modal fade" id="assignApiModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Assign Api [<span id="warehouseName"></span>]</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="message"></div>
                <form id="assignApi" action="{{ url('retailer/warehouse-assign-apis') }}" method="post">
                    @csrf
                    <input type="hidden" id="warehouse_id" name="warehouse_id">
                    <div class="row" id="modalBody">

                    </div>
                </form>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
</div>
@endpush

@push('custom-script')
<script>
    $(document).ready(function() {

        $(document).on('click', '.assignApi', function() {
            var _id = $(this).attr('_id');
            $('#warehouse_id').val(_id);
            var url = "{{url('retailer/warehouse-apis')}}/" + _id;
            $('#warehouseName').html($(this).attr('warehouse'));
            var selector = $(this);
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'JSON',
                beforeSend: function() {
                    selector.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp`).attr('disabled', true);
                },
                success: function(res) {
                    selector.html('Api Assign').removeAttr('disabled');
                    if (res.status) {
                        $('#modalBody').html(res.html);
                        $('#assignApiModal').modal('show');
                    } else {
                        alert(res.msg);
                    }
                }
            })
        })

        $(document).on('click', '.assignCheckbox', function(e) {

            var url = "{{url('retailer/warehouse-assign-apis')}}";
            var name = $(this).attr('api_name');
            var warehouse_id = $(this).attr('warehouse_id');
            var api_id = $(this).val();
            $.ajax({
                data: {
                    name: name,
                    'api_id': api_id,
                    'warehouse_id': warehouse_id,
                    '_token': "{{csrf_token()}}"
                },
                type: "POST",
                url: url,
                dataType: 'json',
                beforeSend: function() {
                    $('#loader-' + api_id).html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp`).attr('disabled', true);
                },
                success: function(res) {

                    $('#loader-' + api_id).html('remove');

                    Swal.fire(
                        `${res.status?'Success':'Error'}!`,
                        res.msg,
                        `${res.status?'success':'error'}`,
                    )
                    /*End Status message*/
                    if (res.status) {
                        // setTimeout(function() {
                        //   location.reload();
                        //}, 3000)
                    }
                }
            });
        });

        $('body').on('click', '.changeStatus', function(e) {
            e.preventDefault();
            var status = $(this).text();
            var url = $(this).attr('href');
            swal({
                    title: `${status}`,
                    text: `Are You Sure Want ${status}`,
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        window.location = url;
                    }
                });
        })

        $('.datatable').DataTable();
    });
</script>
@endpush
@endsection