@extends('admin.layouts.app')
@section('content')

<!-- Main content -->
<section class="content py-2">

    <!-- Default box -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Zone List</h3>

             <div class="card-tools d-flex" style="margin-left: 200px;">
                <!-- <div id="bluckAssignBlock" class="mr-1" style="pointer-events:none !important;">
                        <button class="btn btn-sm btn-success" aria-haspopup="true" id="bluckAssignBtn" disabled>
                            <i class="fas fa-radiation-alt"></i>&nbsp;Bulk Label
                        </button>
                    </div> -->
                <a href="{{ url('admin/zone/create') }}"><button class="btn btn-success btn-sm"><i class="fa fa-plus"></i>&nbsp;Add</button></a>
                <!-- <a href="javascript:void(0);" id="import"><button class="btn btn-success btn-sm ml-2 ">Import</button></a> -->
            </div>
        </div>

          <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $j=1;
                        @endphp
                        @foreach($zones as $zone)
                        @php
                            $status = $zone->status == 1 ? 'Active' : 'Inactive';
                        @endphp
                        <tr>
                            <td>{{$j++}}</td>
                            <td>{{$zone->name}}</td>
                            <td>{{$status}}</td>
                            <td>
                            <a href="{{url('admin/zone/')}}/{{$zone->_id}}/edit"class="btn btn-info btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Edit"><i class="far fa-edit"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
          </div>

 
    </div>
</section>
<!-- /.content -->

@push('custom-script')
<script>

</script>
@endpush
@include('admin.zone.import')
@endsection