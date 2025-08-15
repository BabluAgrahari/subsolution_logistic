@extends('staff.layouts.app')
@section('content')

<div class="row">
  <div class="col-12 mt-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Outlet List</h3>
        <div class="card-tools">
          @if(!empty($filter))
          <a href="javascript:void(0);" class="btn btn-success btn-sm" style="margin-left: 837px;" id="filter-btn"><span class="mdi mdi-filter-outline-remove"></span>&nbsp;Close</a>
          @else
          <a href="javascript:void(0);" class="btn btn-success btn-sm" style="margin-left: 837px;" id="filter-btn"><span class="mdi mdi-filter-outline"></span>&nbsp;Filter</a>
          @endif
        </div>
      </div>
      <div class="row mt-2 pl-2 pr-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
        <div class="col-md-12 ml-auto">
          <form action="{{ url('staff/outlet') }}">
            <div class="form-row">

              <div class="col-md-2">
                <label>Outlet Name</label>
                <input type="text" class="form-control form-control-sm" name="outletname" value="{{ !empty($filter['outletname']) ? $filter['outletname'] : ''}}" placeholder="Enter Outlet Name">
              </div>

              <div class="form-group col-md-2">
                <label>Email</label>
                <input type="text" class="form-control form-control-sm" name="email" value="{{ !empty($filter['email']) ? $filter['email'] : ''}}" placeholder="Enter Email Id">
              </div>

              <div class="form-group col-md-2">
                <label>Retailer Name</label>
                <input type="text" class="form-control form-control-sm" name="name" value="{{ !empty($filter['name']) ? $filter['name'] : ''}}" placeholder="Enter Name">
              </div>

              <div class="form-group col-md-2">
                <label>City/State</label>
                <input type="text" class="form-control form-control-sm" name="city" value="{{ !empty($filter['city']) ? $filter['city'] : ''}}" placeholder="Enter City/State">
              </div>

              <div class="form-group mt-2">
                <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-search"></i>&nbsp;Search</button>
                <a href="{{ url('staff/outlet') }}" class="btn btn-warning btn-sm"><i class="mdi mdi-eraser-variant"></i>&nbsp;Clear</a>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="card-body  py-4">
        <table id="table" class="table table-hover text-nowrap table-sm ">
          <thead>
            <tr>
              <th>Sr No.</th>
              <th>Outlet No./Code</th>
              <th>Retailer Name</th>
              <th>Mobile No.</th>
              <th>Email</th>
              <th>Outlet Name</th>
              <th>Type</th>
              <th>State/City</th>
              <th>Created Date</th>

            </tr>
          </thead>
          <tbody>
            @foreach($lists as $key=>$list)
            <tr>
              <td>{{++$key}}</td>
              <td>{{$list->outlet_no}}</td>
              <td>{{$list->retailer_name}}</td>
              <td>{{$list->mobile_no}}</td>
              <td>{{$list->email}}</td>
              <td>{{$list->outlet_name}}</td>
              <td>{{$list->outlet_type}}</td>
              <td>{{$list->state}}/{{$list->city}}</td>
              <td>{{date('d-m-y',$list->created)}}</td>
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