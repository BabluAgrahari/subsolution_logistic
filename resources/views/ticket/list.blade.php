@extends(layout())
@section('content')
<style>
    .btn-default {
        color: #444 !important;
    }
</style>
<section class="content mt-2">
    <div class="row">

        <div class="col-md-12">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        @if(Auth::user()->isRetailer())
                        <a href="{{url('ticket-create')}}" class="btn btn-success btn-block"><i class="fa-solid fa-ticket"></i>&nbsp Create Ticket</a>
                        @endif
                    </h3>
                    <!-- <div class="card-tools">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" placeholder="Search">
                            <div class="input-group-append">
                                <div class="btn btn-success">
                                    <i class="fas fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </div> -->

                </div>

                <div class="card-body p-0">
                    <!-- <div class="mailbox-controls">

                        <button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="far fa-square"></i>
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-sm">
                                <i class="far fa-trash-alt"></i>
                            </button>
                            <button type="button" class="btn btn-default btn-sm">
                                <i class="fas fa-reply"></i>
                            </button>
                            <button type="button" class="btn btn-default btn-sm">
                                <i class="fas fa-share"></i>
                            </button>
                        </div>

                        <button type="button" class="btn btn-default btn-sm">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <div class="float-right">
                            1-50/200
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button type="button" class="btn btn-default btn-sm">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>

                        </div>

                    </div> -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="mailbox-name">REQUEST ID & LRN/AWB</th>
                                    <th class="mailbox-name">RAISED BY</th>
                                    <th class="mailbox-name">ISSUE - SUB ISSUE</th>
                                    <th class="mailbox-name">ATTACHMENT</th>
                                    <th class="mailbox-name">TICKET CREATED</th>
                                    <th class="mailbox-name">LAST UPDATED</th>

                                    <th class="mailbox-name">STATUS</th>
                                    <th class="mailbox-name"> </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($records as $record)
                                <tr>
                                    <td class="mailbox-name"><a href="{{url('ticket-view')}}/{{$record->_id}}" class="text-primary">#{{ucwords($record->request_id??'')}}</a><br>
                                        @foreach($record->awbs??array() as $awb)
                                        <small class="">{{$awb}}</small>
                                        @endforeach
                                    </td>
                                    <td class="mailbox-name">{{!empty($record->User->full_name)?ucwords($record->User->full_name):''}}<br>
                                        <div class="d-flex"><i class="fa-regular fa-envelope"></i>&nbsp;{{$record->from_mail}}</div>
                                    </td>
                                    <td class="mailbox-name"><b>{{$record->issue_type}} -</b> {{$record->sub_issue_type}}</td>
                                    <td class="mailbox-attachment">
                                        @if(!empty($record->attachment))
                                        <a href="{{url($record->attachment??'')}}" target="_blank"><i class="fas fa-paperclip"></i></a>
                                        @endif
                                    </td>
                                    <td class="mailbox-subject">{{date('M d, Y H:I A',$record->created)}}</td>
                                    <td class="mailbox-subject">{{date('M d, Y H:I A',$record->updated)}}</td>
                                    <td class="mailbox-date">@if($record->status=='open')
                                        <span class="badge bg-warning">OPEN</span>
                                        @elseif($record->status=='closed')
                                        <span class="badge bg-success">CLOSED</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($record->new_reply)
                                        <i class="fa-brands fa-rocketchat text-danger"></i>
                                        @endif
                                    </td>
                                </tr>
                                <!-- mb_strimwidth($record->message,0,100,'...') -->
                                @endforeach
                            </tbody>
                        </table>
                        {{ $records->appends($_GET)->links()}}
                    </div>

                </div>

                <div class="card-footer p-0">

                </div>
            </div>

        </div>

    </div>

</section>
@endsection