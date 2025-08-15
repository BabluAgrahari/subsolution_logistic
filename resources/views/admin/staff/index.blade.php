@extends('admin.layouts.app')
@section('content')

<section class="content py-2">

    <div class="card">

        <div class="card-header d-flex">
            <div class="col md-6">
                <h6>Staff List</h6>
            </div>
            <div class="col md-6 text-right">
                <a href="{{url('admin/staff/create')}}" class="btn btn-success btn-sm">Add</a>
            </div>
        </div>

        <div class="card-body table-responsive">
            <div id="msg1"></div>
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th><input type="checkbox" name="all_check" id="all-lable-check" /></th>
                        <th>Role</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Pincode</th>
                        <th>State</th>
                        <th>Country</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($lists as $keys => $list)

                    <tr>
                        <td>{{++$keys}}</td>
                        <td>{{ucwords($list->role)}}</td>
                        <td>{{$list->name}}</td>
                        <td>{{$list->email}}</td>
                        <td>{{$list->phone}}</td>
                        <td>{{$list->city}}</td>
                        <td>{{$list->pincode}}</td>
                        <td>{{$list->state}}</td>
                        <td>{{$list->country}}</td>
                        <td>{!!$list->status == 1 ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-warning">InActive</span>'!!}</td>
                        <td>{{date('d M,Y',strtotime($list->created_at))}}</td>
                        <td>
                          
                              <a href="{{ url('admin/staff-commission/'.$list->_id) }}" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="bottom" title="Add Commission Slab"><i class="fas fa-solid fa-money-bill-trend-up"></i></a>
                            <a href="{{url('admin/staff/'.$list->_id)}}/edit" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                            @if($list->role == 'staff')
                            <a href="javascript:void(0)" _id="{{$list->_id}}" class="btn btn-success btn-sm assign" data-toggle="tooltip" data-placement="right" title="Assign"><i class="fas fa-users"></i></a>
                            @endif
                            <a href="javascript:void(0)" _id="{{$list->_id}}" class="btn btn-danger btn-sm remove"><i class="fas fa-trash"></i></a>
                          
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</section>


@push('custom-script')
<script>
    $(document).on('click', '.remove', function(e) {
        e.preventDefault(0);
        let id = $(this).attr('_id');
        let url = "{{url('admin/staff')}}/" + id;
        let tr = $(this).parent().parent();
        removeRecord(tr, url);
    })
</script>

@endpush

@include('admin.staff.assign')

@endsection