@extends('admin.layouts.app')
@section('content')

<!-- Main content -->
<section class="content py-2">

    <!-- Default box -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Zone Area List</h3>

             <div class="card-tools d-flex" style="margin-left: 200px;">
                <!-- <div id="bluckAssignBlock" class="mr-1" style="pointer-events:none !important;">
                        <button class="btn btn-sm btn-success" aria-haspopup="true" id="bluckAssignBtn" disabled>
                            <i class="fas fa-radiation-alt"></i>&nbsp;Bulk Label
                        </button>
                    </div> -->
                <a href="{{ url('admin/zone-area/create') }}"><button class="btn btn-success btn-sm"><i class="fa fa-plus"></i>&nbsp;Add</button></a>
                 @if(!empty($filter))
                            <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn" style="margin-left: 10px;"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                            @else
                            <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn" style="margin-left: 10px;"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                            @endif
        
            </div>
        </div>
        @include('admin.zonearea.filter')
          <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Zone</th>
                            <th>Area Name</th>
                            <th>State</th>
                            <th>City</th>
                            <th>pincode</th>
                            <th>Hill Status</th>
                            <th>O.D.A</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $j=1;
                        @endphp
                        @foreach($zoneareas as $zonearea)
                        <tr>
                            <td>{{$j++}}</td>
                            <td>{{$zonearea->zone->name}}</td>
                            <td>{{$zonearea->area_name}}</td>
                            <td>{{$zonearea->state}}</td>
                            <td>{{$zonearea->city}}</td>
                            <td>{{$zonearea->pincode}}</td>
                            <td>{{$zonearea->hill_status == 1 ? 'Yes' : 'No' }}</td>
                            <td>{{$zonearea->is_oda == 1 ? 'Yes' : 'No' }}</td>
                            <td>
                                <a href="{{url('admin/zone-area/'.$zonearea->_id)}}/edit"class="btn btn-info btn-sm ml-1" data-toggle="tooltip" data-placement="right" title="Edit"><i class="far fa-edit"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $zoneareas->appends($_GET)->links()}}
          </div>

 
    </div>
</section>
<!-- /.content -->

@push('custom-script')
<script>

</script>
@endpush
@endsection