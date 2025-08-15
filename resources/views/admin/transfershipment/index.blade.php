@extends('admin.layouts.app')
@section('content')

<section class="content py-2">

    <div class="card">

        <div class="card-header d-flex">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <a class="nav-link status active" type="" href="javascript:void(0);">All</a>
                </li>

                <input type="hidden" id="status" name="status">

            </ul>
            <div class="col-md-11 text-right">
                <div>
                    @if(!empty($filter))
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                    @endif

                </div>
            </div>

        </div>



        <div class="card-body table-responsive">
            <div class="row pl-2 pr-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
                <div class="col-md-12 ml-auto">
                    <form action="{{ url('admin/transfer-shipment') }}">
                        <div class="form-row">
                            <div class="form-group col-md-2">
                                <label>Outlet Name</label>
                                <select class="form-control-sm form-control" name="retailer_id">
                                    <option value="">All</option>
                                    @foreach($retailers as $outlet)
                                    <option value="{{$outlet->_id}}" {{ (!empty($filter['retailer_id']) && $filter['retailer_id'] == $outlet->_id)?"selected":""}}>{{ ucwords($outlet->outlet_name)}}</option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                                <a href="{{ url('admin/transfer-shipment') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div id="msg1"></div>
            <table class="data-table table table-sm table-hover">
                <thead>
                    <tr>
                        <th><input type="checkbox" class="" id="checkAll" name="all"></th>
                        <th>Outlet Name</th>
                        <th>Ref ID</th>
                        <th>Docketno/AWB</th>
                        <th>Box Remarks</th>
                        <th>Total Weight</th>
                        <th>Courier</th>
                        <th>Status</th>

                    </tr>
                </thead>

                <tbody>
                    @foreach($show as $keys=>$list)
                    <tr>
                        <td>{{++$keys}}</td>
                        <td>{{$list->outlet->outlet_name??''}}</td>
                        <td>{{$list->b2b->ref_no??''}}</td>
                        <td>{{$list->b2b->docketo_no ??''}}/{{$list->b2b->awb??''}}</td>
                        <td>{{$list->b2b->box_remarks??''}}</td>
                        <td>{{$list->b2b->total_weight??''}}</td>
                        <td>
                            <div class="text-info"> {{$list->b2b->courier??''}}</div> {!! !empty($list->b2b->courier_status) && $list->b2b->courier_status == 'success' ? '<span class="badge bg-success text-white">success</span>' : '<span class="badge bg-danger text-white">fail</span>'!!}
                        </td>

                        <td>{!! !empty($list->b2b->status) && $list->b2b->status == 'accepted' ? '<span class="badge bg-success text-white">accepted</span>' : '<span class="badge bg-danger text-white">unaccepted</span>'!!}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $show->appends($_GET)->links()}}
        </div>
    </div>

</section>

@endsection