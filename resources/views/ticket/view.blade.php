@extends(layout())
@section('content')
<style>
    .btn-default {
        color: #444 !important;
    }
</style>

<section class="content mt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">

                <!-- <div class="card">
                    <div class="card-body p-0">
                        <ul class="nav nav-pills flex-column">
                            <li class="nav-item active">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-inbox"></i> Inbox
                                    <span class="badge bg-primary float-right">12</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="far fa-envelope"></i> Sent
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="far fa-file-alt"></i> Drafts
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-filter"></i> Junk
                                    <span class="badge bg-warning float-right">65</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="far fa-trash-alt"></i> Trash
                                </a>
                            </li>
                        </ul>
                    </div>
                </div> -->
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><a href="{{url('ticket-list')}}" class="btn btn-warning btn-sm btn-block"><i class="fas fa-hand-point-left"></i>&nbsp;Back</a></h3>
                        <div class="card-tools">
                            <a href="#" class="btn btn-tool" title="Previous"><i class="fas fa-chevron-left"></i></a>
                            <a href="#" class="btn btn-tool" title="Next"><i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="mailbox-read-info">
                            <p><b>Ticket ID:</b> {{$record->request_id}}
                                @if($record->status=='open')
                                <span class="float-right badge bg-warning">OPEN</span>
                                @elseif($record->status=='closed')
                                <span class="float-right badge bg-success">CLOSED</span>
                                @endif
                            </p>
                            <p><b>AWB/LRN(s):</b>
                                @foreach($record->awbs as $awb)
                                <span class="badge bg-secondary">{{$awb}}</span>
                                @endforeach
                            </p>
                            <p><b>{{$record->issue_type??''}} -</b> {{$record->sub_issue_type}}</p>
                            <p><b>Retailer :</b> {{($record->User->full_name??'')}}<span class="mailbox-read-time float-right">{{date('M d, Y',$record->created)}}. {{date('I:s A',$record->created)}}</span>
                            </p>
                            @if(!empty($record->to_mails))
                            <p><b>To: </b>

                                @foreach($record->to_mails as $mail)
                                <span class="badge bg-secondary">{{$mail}}</span>
                                @endforeach
                                @if(Auth::user()->isAdmin() && $record->status !='closed')
                                <a href="javascript:void(0);" _id="{{$record->_id}}" class="btn btn-info btn-sm closed float-right">Close Ticket</a>
                                @endif
                            </p>
                            @endif
                            @if(!empty($record->cc_mail))
                            <p><b>CC Mail: </b>
                                <span class="badge bg-secondary">{{$record->from_mail}}</span>
                                @foreach($record->cc_mail as $mail)
                                <span class="badge bg-secondary">{{$mail}}</span>
                                @endforeach

                            </p>
                            @endif
                        </div>

                        <div class="mailbox-controls with-border text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm" data-container="body" title="Reply">
                                    <i class="fas fa-reply"></i>
                                </button>
                                <button type="button" class="btn btn-default btn-sm" data-container="body" title="Forward">
                                    <i class="fas fa-share"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mailbox-read-message" style="background-color: #edecec;">
                            {!!$record->message!!}
                        </div>
                        <hr class="m-0">
                        <div class="mailbox-read-message">
                            <?php //pr($record->ReplyMessage);?>
                            @foreach($record->ReplyMessage as $msg)
                            @if($msg->replay_by=='admin')
                            <div class="row">
                                <div class="mr-auto col-md-10">
                                    <div class="card border-warning mb-3" style="border: 1px solid;">
                                        <div class="card-header" style="padding: 4px!important;">
                                            <div class="row">
                                                <div class="col-md-6"><b><i class="fa-regular fa-user"></i>&nbsp;{{$msg->User->full_name}}</b></div>
                                                <div class="col-md-6 text-right text-secondary"><i class="fa-regular fa-clock"></i>&nbsp;{{date('M d, Y H:I:A',$msg->created)}}</div>
                                            </div>
                                        </div>
                                        <div class="card-body" style="padding: 6px!important;">
                                            <p class="card-text">{!! $msg->message !!}</p>
                                            @if(!empty($msg->attachment))
                                            <p><i class="fas fa-paperclip"></i>&nbsp;Attachment<br><a href="{{$msg->attachment}}" target="_blank" class="text-primary">{{$msg->attachment}}</a></p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if($msg->replay_by=='retailer')
                            <div class="row">
                                <div class="ml-auto col-md-10">
                                    <div class="card border-{{!empty($msg->message_id)?'primary':'success'}} mb-3" style="border: {{!empty($msg->message_id)?2:1}}px solid;">
                                        <div class="card-header" style="padding: 4px!important;">
                                            <div class="row">
                                                <div class="col-md-6"><b><i class="fa-regular fa-user"></i>&nbsp;{{$msg->User->full_name}}</b>   </div>
                                                <div class="col-md-6 text-right text-secondary"><i>{{!empty($msg->message_id)?' Replay By Mail':''}}</i>&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa-regular fa-clock"></i>&nbsp;{{date('M d, Y H:I:A',$msg->created)}}</div>
                                            </div>
                                        </div>
                                        <div class="card-body" style="padding: 6px!important;">
                                            <p class="card-text">{!! $msg->message !!}</p>
                                            @if(!empty($msg->attachment))
                                            <p><i class="fas fa-paperclip"></i>&nbsp;Attachment<br><a href="{{$msg->attachment}}" target="_blank" class="text-primary">{{$msg->attachment}}</a></p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>

                    </div>

                    <!-- <div class="card-footer bg-white">
                        <ul class="mailbox-attachments d-flex align-items-stretch clearfix">
                            <li>
                                <span class="mailbox-attachment-icon"><i class="far fa-file-pdf"></i></span>
                                <div class="mailbox-attachment-info">
                                    <a href="#" class="mailbox-attachment-name"><i class="fas fa-paperclip"></i> Sep2014-report.pdf</a>
                                    <span class="mailbox-attachment-size clearfix mt-1">
                                        <span>1,245 KB</span>
                                        <a href="#" class="btn btn-default btn-sm float-right"><i class="fas fa-cloud-download-alt"></i></a>
                                    </span>
                                </div>
                            </li>
                            <li>
                                <span class="mailbox-attachment-icon"><i class="far fa-file-word"></i></span>
                                <div class="mailbox-attachment-info">
                                    <a href="#" class="mailbox-attachment-name"><i class="fas fa-paperclip"></i> App Description.docx</a>
                                    <span class="mailbox-attachment-size clearfix mt-1">
                                        <span>1,245 KB</span>
                                        <a href="#" class="btn btn-default btn-sm float-right"><i class="fas fa-cloud-download-alt"></i></a>
                                    </span>
                                </div>
                            </li>
                            <li>
                                <span class="mailbox-attachment-icon has-img"><img src="../../dist/img/photo1.png" alt="Attachment"></span>
                                <div class="mailbox-attachment-info">
                                    <a href="#" class="mailbox-attachment-name"><i class="fas fa-camera"></i> photo1.png</a>
                                    <span class="mailbox-attachment-size clearfix mt-1">
                                        <span>2.67 MB</span>
                                        <a href="#" class="btn btn-default btn-sm float-right"><i class="fas fa-cloud-download-alt"></i></a>
                                    </span>
                                </div>
                            </li>
                            <li>
                                <span class="mailbox-attachment-icon has-img"><img src="../../dist/img/photo2.png" alt="Attachment"></span>
                                <div class="mailbox-attachment-info">
                                    <a href="#" class="mailbox-attachment-name"><i class="fas fa-camera"></i> photo2.png</a>
                                    <span class="mailbox-attachment-size clearfix mt-1">
                                        <span>1.9 MB</span>
                                        <a href="#" class="btn btn-default btn-sm float-right"><i class="fas fa-cloud-download-alt"></i></a>
                                    </span>
                                </div>
                            </li>
                        </ul>
                    </div> -->


                    <div class="card-footer">
                        <form id="saveForm" action="{{url('ticket-reply')}}" method="post">
                            @csrf
                            <input type="hidden" name="id" value="{{$record->_id}}">
                            <input type="hidden" name="shipment_id" value="{{$record->shipment_id}}">
                            <div class="row replyMsg d-none">
                                <div class="col-md-9 ml-auto mr-auto mb-2">
                                    <textarea class="form-control" name="message" id="message" rows="3" placeholder="Please Enter Message"></textarea>
                                </div>
                                <div class="form-group col-md-9 ml-auto mr-auto">
                                    <div class="btn btn-default btn-file">
                                        <i class="fas fa-paperclip"></i> Attachment
                                        <input type="file" name="attachment">
                                    </div>
                                    <p class="help-block mb-0">Max. 5MB</p>
                                </div>
                            </div>
                            @if($record->status!='closed')
                            <div class="text-center">
                                <button type="button" class="btn btn-default reply"><i class="fas fa-reply"></i> Reply</button>
                                <button type="submit" class="btn btn-default d-none replyMsg" id="sendBtn"><i class="fa-solid fa-paper-plane"></i>Send</button>
                                <button type="button" class="btn btn-default d-none replyMsg cencel"><i class="fa-solid fa-xmark"></i>Cencel</button>
                                <!-- <button type="button" class="btn btn-default"><i class="fas fa-share"></i> Forward</button> -->
                            </div>
                            @endif
                        </form>
                        <!-- <button type="button" class="btn btn-default"><i class="far fa-trash-alt"></i> Delete</button>
                        <button type="button" class="btn btn-default"><i class="fas fa-print"></i> Print</button> -->
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

@push('custom-script')
<script>
    $(document).ready(function() {

        $(document).on('click', '.reply', function() {
            $('.replyMsg').removeClass('d-none');
            $('.reply').addClass('d-none');
        });
        $(document).on('click', '.cencel', function() {
            $('.replyMsg').addClass('d-none');
            $('.reply').removeClass('d-none');
        })
    });


    $(document).on('click', '.closed', function() {
        var ticket_id = $(this).attr('_id');;
        var _this = $(this);
        if (confirm('Are you sure you want to closed Ticket')) {
            $.ajax({
                url: "{{url('ticket-close')}}/" + ticket_id,
                method: 'GET',
                dataType: 'JSON',
                beforeSend: function() {
                    _this.html(` <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`).addClass('disabled');
                },
                success: function(res) {
                    _this.html(`<i class="fas fa-truck-pickup"></i>`).removeClass('disabled');
                    Swal.fire(
                        `${res.status}!`,
                        res.msg,
                        `${res.status}`,
                    ).then(function() {
                        location.reload();
                    })
                }
            });
        }
    })

    /*start form submit functionality*/
    $("form#saveForm").submit(function(e) {
        e.preventDefault();
        formData = new FormData(this);
        var url = $(this).attr('action');
        $.ajax({
            data: formData,
            type: "POST",
            url: url,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $('#sendBtn').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#sendBtn').html(`Save`).removeAttr('disabled');
                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                $.each(res.validation, (index, msg) => {
                    $(`#${index}_msg`).html(`${msg}`);
                })
                /*Start Validation Error Message*/
                if (res.status) {
                    $('.replyMsg').addClass('d-none');
                    $('.reply').removeClass('d-none');
                }
                /*Start Status message*/
                Swal.fire(
                    `${res.status?'Success':'Error'}!`,
                    res.msg,
                    `${res.status?'success':'error'}`,
                )
                /*End Status message*/
            }
        });
    });
    /*end form submit functionality*/
</script>
@endpush
@endsection