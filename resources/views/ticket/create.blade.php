@extends(layout())
@section('content')
<style>
    .btn-default {
        color: #444 !important;
    }


    .tags-input-wrapper {
        background: transparent;
        padding: 3px;
        border-radius: 3px;
        border: 1px solid #ccc;
    }

    .tags-input-wrapper input {
        border: none;
        background: transparent;
        outline: none;
        width: 140px;
        margin-left: 8px;
    }

    .tags-input-wrapper .tag {
        display: inline-block;
        background-color: #e4e7ea;
        color: black;
        border-radius: 40px;
        padding: 0px 3px 0px 7px;
        margin-right: 5px;
        margin-bottom: 5px;
        /* box-shadow: 0 5px 15px -2px rgba(250, 14, 126, .7) */
    }

    .tags-input-wrapper .tag a {
        margin: 0 7px 3px;
        display: inline-block;
        cursor: pointer;
    }
</style>

<section class="content mt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <a href="{{url('ticket-list')}}" class="btn btn-success btn-block mb-3">Back to Ticket</a>
                <div class="card">
                    <!-- <div class="card-header">
                        <h3 class="card-title">Folders</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div> -->
                    <!-- <div class="card-body p-0">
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
                    </div> -->
                </div>

            </div>

            <?php
            $issue_type = [
                'Delay in delivery / return', 'Delivery instructions (Reattempt / Hold / Cancel / Self collect)', 'Merchant / Seller pickup related issues',
                'Shipment not delivered / need POD / Fake remark', 'Issue with delivered/returned shipment (damage, missing, wrong, partial, etc.)',
                'Update shipment details', 'Claims / Finance (disputes, remittance, bank details, etc.)', 'Request weight re-QC/weight dispute',
                'Tech Support', 'Account'
            ];
            ?>
            <div class="col-md-9">
                <form id="saveTicket" action="{{url('ticket-save')}}" method="post">
                    @csrf
                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Create Ticket</h3>
                        </div>

                        <div class="card-body">
                            <div class="form-group">
                                <select name="issue_type" class="form-control form-control-sm" id="issue_type">
                                    <option value="">Select Issue</option>
                                    @foreach($issue_type as $issue)
                                    <option value="{{$issue}}">{{$issue}}</option>
                                    @endforeach
                                </select>
                                <span class="custom-text-danger" id="issue_type_msg"></span>
                            </div>

                            <div class="form-group sub_issue_type d-none">
                                <select name="sub_issue_type" class="form-control form-control-sm" id="sub_issue_type">
                                    <option value="">Select Sub Issue</option>
                                </select>
                                <span class="custom-text-danger" id="sub_issue_type_msg"></span>
                            </div>
                            <div class="form-group">
                                <span>AWB/LRNs Separated by commas</span>
                                <input class="form-control form-control-sm" name="awb" id="awb" placeholder="AWB/LR">
                                <!-- <select name="selectedValues[]" class="form-control form-control-sm" multiple id="selectBox">

                                </select> -->
                                <span class="custom-text-danger" id="awb_msg"></span>
                            </div>
                            <div class="form-group">
                                <span>CC. Email</span>
                                <input class="form-control form-control-sm" name="cc_mail" id="cc_mail" placeholder="Add More Email in CC:">
                                <span class="custom-text-danger" id="cc_mail_msg"></span>
                            </div>
                            <div class="form-group">
                                <span>Please add a detailed description of the problems you are facing.You can also add images (or) files to support your query</span>
                                <textarea id="compose-textarea" name="message" class="form-control" placeholder="Please describe issue here."></textarea>
                                <span class="custom-text-danger" id="message_msg"></span>
                            </div>
                            <div class="form-group">
                                <div class="btn btn-default btn-file">
                                    <i class="fas fa-paperclip"></i> Attachment
                                    <input type="file" name="attachment">
                                </div>
                                <p class="help-block">Max. 5MB</p>
                                <span class="custom-text-danger" id="attachment_msg"></span>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="float-right">
                                <!-- <button type="button" class="btn btn-default"><i class="fas fa-pencil-alt"></i> Draft</button> -->
                                <button type="submit" class="btn btn-success text-white" id="saveBtn"><i class="far fa-envelope"></i> Send</button>
                            </div>
                            <button type="reset" class="btn btn-default"><i class="fas fa-times"></i> Discard</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </div>
</section>
@push('custom-script')
<script>
    //     $(document).ready(function() {
    //         $('#selectBox').select2({
    //     placeholder: 'Select options',
    //     minimumResultsForSearch: Infinity, // this line hides the search box by default
    //     ajax: {
    //         url: 'data.php',
    //         dataType: 'json',
    //         processResults: function(data) {
    //             return {
    //                 results: data
    //             };
    //         },
    //         cache: true,
    //         // error: function(xhr, status, error) {
    //         //     console.error('Select2 AJAX Error:', status, error);
    //         // }
    //     }
    // });

    // // Show search box on dropdown open
    // $('#selectBox').on('select2:open', function (e) {
    //     $(this).data('select2').$dropdown.find('.select2-search__field').prop('focus',true);
    // });

    //     });

    $(document).on('change', '#issue_type', function() {
        var issue_type = $(this).val();
        var url = "{{url('ticket-sub-issue')}}";
        $.ajax({
            url: url,
            data: {
                'issue_type': issue_type
            },
            dataType: 'JSON',
            type: 'GET',
            success: function(res) {
                if (res.status) {
                    $('.sub_issue_type').removeClass('d-none');
                    $('#sub_issue_type').html(res.options);
                } else {
                    $('.sub_issue_type').addClass('d-none');
                }
            }
        })
    });


    /*start form submit functionality*/
    $("form#saveTicket").submit(function(e) {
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
                $('#saveBtn').html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;saving`).attr('disabled', true);
            },
            success: function(res) {
                //hide loader
                $('#saveBtn').html(`Save`).removeAttr('disabled');
                /*Start Validation Error Message*/
                $('span.custom-text-danger').html('');
                if (res.validation) {
                    $.each(res.validation, (index, msg) => {
                        $(`#${index}_msg`).html(`<small><b>${msg}</b></small>`);
                    })
                    return false;
                }
                /*Start Validation Error Message*/

                /*Start Status message*/
                Swal.fire(
                    `${res.status?'Success':'Error'}!`,
                    res.msg,
                    `${res.status?'success':'error'}`,
                ).then(function() {
                    if (res.status)
                        location.reload();
                })
                /*End Status message*/
            }
        });
    });
    /*end form submit functionality*/
</script>

<script>
    (function() {

        function validateAwb(awbs) {
            var url = "{{url('ticket/validate-awb')}}";
            $.ajax({
                url: url,
                data: {
                    'awbs': awbs
                },
                dataType: 'JSON',
                type: 'GET',
                success: function(res) {
                    $('#awb_msg').html('');
                    $('#saveBtn').removeAttr('disabled');
                    if (res.status) {
                        $('#awb_msg').html(res.msg);
                        $('#saveBtn').attr('disabled', true);
                    }
                }
            })
        }
        "use strict"
        // Plugin Constructor
        var TagsInput = function(opts) {
            this.options = Object.assign(TagsInput.defaults, opts);
            this.init();
        }

        // Initialize the plugin
        TagsInput.prototype.init = function(opts) {
            this.options = opts ? Object.assign(this.options, opts) : this.options;

            if (this.initialized)
                this.destroy();
            if (!(this.orignal_input = document.getElementById(this.options.selector))) {
                return this;
            }

            this.arr = [];
            this.wrapper = document.createElement('div');
            this.input = document.createElement('input');
            init(this);
            initEvents(this, this.options.selector, this.arr); // Pass selector name to initEvents

            this.initialized = true;
            return this;
        }

        // Add Tags
        TagsInput.prototype.addTag = function(string) {

            if (this.anyErrors(string))
                return;

            this.arr.push(string);
            var tagInput = this;

            var tag = document.createElement('span');
            tag.className = this.options.tagClass;
            tag.innerText = string;

            var closeIcon = document.createElement('a');
            closeIcon.innerHTML = '&times;';

            // delete the tag when icon is clicked
            closeIcon.addEventListener('click', function(e) {
                e.preventDefault();
                var tag = this.parentNode;

                for (var i = 0; i < tagInput.wrapper.childNodes.length; i++) {
                    if (tagInput.wrapper.childNodes[i] == tag)
                        tagInput.deleteTag(tag, i);
                }
                // validateAwb(this.arr);
            })


            tag.appendChild(closeIcon);
            this.wrapper.insertBefore(tag, this.input);
            this.orignal_input.value = this.arr.join(',');

            awbs = this.arr;
            // validateAwb(awbs);

            return this;
        }

        // Delete Tags
        TagsInput.prototype.deleteTag = function(tag, i) {
            tag.remove();
            this.arr.splice(i, 1);
            this.orignal_input.value = this.arr.join(',');
            return this;
        }

        // Make sure input string have no error with the plugin
        TagsInput.prototype.anyErrors = function(string) {
            if (this.options.max != null && this.arr.length >= this.options.max) {
                alert('max tags limit reached');
                return true;
            }

            if (!this.options.duplicate && this.arr.indexOf(string) != -1) {
                alert('duplicate found " ' + string + ' " ')
                return true;
            }

            return false;
        }

        // Add tags programmatically 
        TagsInput.prototype.addData = function(array) {
            var plugin = this;

            array.forEach(function(string) {
                plugin.addTag(string);
            })
            return this;
        }

        // Get the Input String
        TagsInput.prototype.getInputString = function() {
            return this.arr.join(',');
        }


        // destroy the plugin
        TagsInput.prototype.destroy = function() {
            this.orignal_input.removeAttribute('hidden');

            delete this.orignal_input;
            var self = this;

            Object.keys(this).forEach(function(key) {
                if (self[key] instanceof HTMLElement)
                    self[key].remove();

                if (key != 'options')
                    delete self[key];
            });

            this.initialized = false;
        }

        // Private function to initialize the tag input plugin
        function init(tags) {
            tags.wrapper.append(tags.input);
            tags.wrapper.classList.add(tags.options.wrapperClass);
            tags.orignal_input.setAttribute('hidden', 'true');
            tags.orignal_input.parentNode.insertBefore(tags.wrapper, tags.orignal_input);
        }

        // initialize the Events
        function initEvents(tags, selectorName, awbs) {
            tags.wrapper.addEventListener('click', function() {
                tags.input.focus();

                if (selectorName == 'awb') {
                    validateAwb(this.arr);
                }
            });

            tags.input.addEventListener('keydown', function(e) {
                var str = tags.input.value.trim();

                if (!!(~[9, 13, 188].indexOf(e.keyCode))) {
                    e.preventDefault();
                    tags.input.value = "";
                    if (str != "")
                        tags.addTag(str);

                    if (selectorName == 'awb') {
                        validateAwb(this.arr);
                    }
                }

            });

            tags.input.addEventListener('blur', function() {
                var str = tags.input.value.trim();
                tags.input.value = "";
                if (str !== "")
                    tags.addTag(str);
                console.log('awbs', awbs);
                if (selectorName == 'awb') {
                    validateAwb(awbs);
                }
            });
        }


        // Set All the Default Values
        TagsInput.defaults = {
            selector: '',
            wrapperClass: 'tags-input-wrapper',
            tagClass: 'tag',
            max: null,
            duplicate: false
        }

        window.TagsInput = TagsInput;

    })();

    var awb = new TagsInput({
        selector: 'awb',
        duplicate: false,
        max: 50
    });
    awb.addData([])
    var ccMail = new TagsInput({
        selector: 'cc_mail',
        duplicate: false,
        max: 50
    });
    ccMail.addData([])
</script>
@endpush
@endsection