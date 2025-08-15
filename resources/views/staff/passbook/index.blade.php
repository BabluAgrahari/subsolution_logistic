@extends('staff.layouts.app')
@section('content')

<div class="row">
  <div class="col-12 mt-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Passbook List</h3>
        <div class="card-tools">
          @if(!empty($filter))
          <a href="javascript:void(0);" class="btn btn-sm btn-success mr-2" id="filter-btn"><i class="far fa-times-circle"></i>&nbsp;Close</a>
          @else
          <a href="javascript:void(0);" class="btn btn-sm btn-success mr-2" id="filter-btn"><i class="fas fa-filter"></i>&nbsp;Filter</a>
          @endif
        </div>
      </div>
      <div class="row pl-2 pr-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
        <div class="col-md-12 ml-auto">
          <form action="{{ url('staff/passbook') }}">
            <div class="form-row">

              <div class="col-md-2">
                <label>Date Range</label>
                <input type="text" class="form-control form-control-sm" value="<?= !empty($filter['date_range']) ? $filter['date_range'] : '' ?>" name="date_range" id="daterange-btn" />
              </div>
              <div class="form-group col-md-2">
                <label>Type</label>
                <select class="form-control form-control-sm" name="type">
                  <option value="">All</option>
                  <option value="credit" <?= (!empty($filter['type']) && $filter['type'] == 'credit') ? 'selected' : '' ?>>Credit</option>
                  <option value="debit" <?= (!empty($filter['type']) && $filter['type'] == 'debit') ? 'selected' : '' ?>>Debit</option>
                </select>
              </div>

              <div class="form-group col-md-2">
                <label>Outlet</label>
                <select class="form-control form-control-sm" name="outlet_id">
                  <option value="">All</option>
                  @foreach($outlets as $outlet)
                  <option value="{{ $outlet->_id}}" <?= (!empty($filter['outlet_id']) && $filter['outlet_id'] == $outlet->_id) ? 'selected' : '' ?>>{{ ucwords($outlet->outlet_name) }}</option>
                  @endforeach
                </select>
              </div>

              <div class="form-group mt-4">
                <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-search"></i>&nbsp;Search</button>
                <a href="{{ url('staff/passbook') }}" class="btn btn-danger btn-sm"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="card-body  py-4">
        <table id="table" class="table table-hover text-nowrap table-sm">
          <thead>
            <tr>
              <th>Sr No.</th>
              <th>Outlet Name</th>
              <th>Transaction Time</th>
              <th>Mode</th>
              <th>Transaction Amount</th>
              <!-- <th>Fees</th> -->
              <th>Closing Amount</th>
              <th>Credit/Debit</th>
              <!-- <th>Status</th>
                            <th>Remarks</th> -->
            </tr>
          </thead>

          @foreach($passbook as $key=>$pb)
          <?php
          $refaund = '';
          if ($pb->transaction_type == 'refund') {
            $account_no = (!empty($pb->bank_details['account_number'])) ? 'Ac No- ' . $pb->bank_details['account_number'] : '';
            $refaund = (!empty($pb->receiver_name)) ? $pb->receiver_name . ', ' . $account_no : '';
          }
          ?>
          <tr>
            <td>{{ ++$key }}</td>
            <td>{{ (!empty($pb->OutletName['outlet_name']))?$pb->OutletName['outlet_name']:'-'}}</td>
            <td>{{ date('Y-m-d H:i:s',$pb->created)}}</td>
            <td data-toggle="tooltip" data-placement="bottom" title="{{$pb->remark}}" data-original-title="{{$pb->remark}}">
              {{$pb->Shipment->ref_no??''}}
              <br>
              <small><span><b>LRN:&nbsp;</b>{{ !empty($pb->Shipment->lrn)?$pb->Shipment->lrn:'' }}</span></small>
            </td>
            <td>{!!mSign($pb->amount)!!}</td>
            <td>{!!mSign($pb->closing_amount)!!}</td>

            @if($pb->type == 'credit')
            <td class="text-success">{{ ucfirst($pb->type) }}</td>
            @elseif($pb->type == 'debit')
            <td class="text-danger">{{ ucfirst($pb->type) }}</td>
            @else
            <td class="text-danger">-</td>
            @endif
            <!-- <td>{{ ucfirst($pb->status) }}</td>
                        <td>{{ ucfirst($pb->remark) }}</td> -->
          </tr>
          @endforeach

        </table>

        {{ $passbook->appends($_GET)->links()}}
      </div>
    </div>
  </div>
</div>
</div>
@endsection