@extends('retailer.layouts.app')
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
                <div class="card-tools">


                </div>
            </div>

        </div>

        <div class="card-body table-responsive">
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
                    <?php  //if($list->outlet->user_id == Auth::user()->_id); 
                    //  {?>
                    <tr>
                        <td>{{++$keys}}</td>
                        <td>{{$list->outlet->outlet_name}}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td> <div class="text-info"> </div> <span class="badge bg-success text-white">success</span><span class="badge bg-danger text-white">fail</span></td>

                        <td><span class="badge bg-success text-white">accepted</span><span class="badge bg-danger text-white"></span></td>
                    </tr>
                    <!-- <?php //} ?> -->
                    @endforeach
                </tbody>
            </table>
            {{ $show->appends($_GET)->links()}}
        </div>
    </div>

</section>

@endsection