@extends('staff.layouts.app')
@section('content')

<div class="row">
    <div class="col-12 mt-2">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">B2b Bill History List</h3>
                <div class="card-tools">

                    @if(!empty($filter))
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
                    @else
                    <a href="javascript:void(0);" class="btn btn-sm btn-success " id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
                    @endif

                </div>
            </div>
            <div class="row pl-2 pr-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
                <div class="col-md-12 ml-auto">
                    <form action="{{ url('staff/b2b-bill-history') }}">
                        <div class="form-row">

                            <div class="col-md-2">
                                <label>Date Range</label>
                                <input type="text" class="form-control form-control-sm" value="<?= !empty($filter['date_range']) ? $filter['date_range'] : '' ?>" name="date_range" id="daterange-btn" />
                            </div>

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
                                <a href="{{ url('staff/b2b-bill-history') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body  py-4">
                <table class="data-table table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Retailer</th>
                            <th>Bill No.</th>
                            <th>Generate Date</th>
                            <th>Modified Date</th>
                            <th>No of Shipment</th>
                            <th>Bill Amount</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($lists as $key=>$list)
                        <tr>
                            <td>{{++$key}}</td>
                            <td>{{$list->outlet->outlet_name??''}}</td>
                            <td>{{$list->bill_no??''}}</td>
                            <td>{{$list->dFormat($list->created)}}</td>
                            <td>@if($list->created !=$list->updated)
                                {{$list->dFormat($list->updated)}}
                                @endif
                            </td>
                            <td>{{count($list->shipment_ids??array())}}</td>
                            <td>{!! mSign($list->bill_amount)!!}</td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $lists->appends($_GET)->links()}}
            </div>
        </div>
    </div>
</div>
@endsection