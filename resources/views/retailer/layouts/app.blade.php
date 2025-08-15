<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ franchisee()->franchisee_name ?? 'Ship Subsolution' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ franchisee()->fav_icon ?? asset('shortLogo.png') }}">
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('assets') }}/dist/css/adminlte.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/summernote/summernote-bs4.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />

    <link rel="stylesheet" href="{{ asset('assets') }}/custom/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css"
        integrity="sha512-8D+M+7Y6jVsEa7RD6Kv/Z7EImSpNpQllgaEIQAtqHcI0H6F4iZknRj0Nx1DCdB+TwBaS+702BGWYC0Ze2hpExQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style>
        .dispute {
            padding: 3px 6px 3px 6px;
            border-radius: 50%;
            background: #e86767;
            border: 1px solid #b30e0e;
            color: white;
            font-weight: 600;
        }

        .requride_cls {
            color: red;
        }

        label {
            font-size: 14px;
            margin: 0rem !important;
        }

        .form-group {
            margin-bottom: 0.5rem !important;
        }

        span.custom-text-danger {
            font-weight: 500;
            color: red !important;
            font-size: 14px;
        }

        .bg-custom-sidebar {
            background: #191b2a !important;
        }

        .card-custom-header {
            background: #2fc296 !important;
        }

        .card-primary.card-outline-tabs>.card-header a.active {
            border-top: 3px solid #2fc296;
        }

        .add-btn {
            position: absolute;
            right: 9px;
            top: 5px;
        }

        .btn-danger {
            background-color: #e26005 !important;
            border-color: #e26005 !important;
        }

        .otp {
            -moz-appearance: textfield;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .def {
            font-weight: 600;
            font-size: 13px;
            color: black;
            background: #facece;
            padding: 4px;
            border-radius: 4px;
        }

        .select2-container--default {
            width: 100% !important;
        }
    </style>
    <style>
        input {
            font-family: IBM Plex Sans, sans-serif !important;
            font-size: 12px !important;
            letter-spacing: 0.01em;
            height: auto;
        }

        select {
            font-family: IBM Plex Sans, sans-serif !important;
            font-size: 12px !important;
            letter-spacing: 0.01em;
            height: auto;
        }

        label {
            font-family: IBM Plex Sans, sans-serif !important;
            font-size: 12px !important;
            letter-spacing: 0.01em;
            height: auto;
        }

        .card-title {
            font-family: IBM Plex Sans, sans-serif !important;
            font-size: 14px !important;
            letter-spacing: 0.01em;
            height: auto;
        }

        .btn {
            font-family: IBM Plex Sans, sans-serif !important;
            font-size: 12px !important;
            letter-spacing: 0.01em;
            height: auto;
        }

        .modal-title {
            font-family: IBM Plex Sans, sans-serif !important;
            font-size: 14px !important;
            letter-spacing: 0.01em;
            height: auto;
        }

        .sidebar-mini .main-sidebar .nav-link,
        .sidebar-mini-md .main-sidebar .nav-link,
        .sidebar-mini-xs .main-sidebar .nav-link {
            width: calc(180px - 0.5rem * 2);

        }

        .main-sidebar,
        .main-sidebar::before {
            transition: margin-left .3s ease-in-out, width .3s ease-in-out;
            width: 180px;
        }

        @media (min-width: 768px) {

            body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .content-wrapper,
            body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .main-footer,
            body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .main-header {
                transition: margin-left .3s ease-in-out;
                margin-left: 180px;
            }
        }

        span {
            text-transform: capitalize;
            font-weight: bold;
        }

        .badge.bg-success {
            background-color: #2fc296 !important;
            font-weight: 500;
            letter-spacing: 1px;
            color: #000;
            padding: 6px 15px;
            border-radius: 50px;
        }

        .badge.bg-info {
            background-color: #6be4f8 !important;
            font-weight: 500x;
            color: #000;
            letter-spacing: 1px;
            padding: 6px 15px;
            border-radius: 50px;
        }

        .badge.bg-secondary {
            background-color: #9d9c97 !important;
            font-weight: 500;
            letter-spacing: 1px;
            color: #000;
            padding: 6px 15px;
            border-radius: 50px;
        }

        .badge.bg-primary {
            background-color: #82a5fd !important;
            font-weight: 500;
            letter-spacing: 1px;
            color: #000;
            padding: 6px 15px;
            border-radius: 50px;
        }

        .badge.bg-warning {
            background-color: #e6b216 !important;
            font-weight: 500;
            letter-spacing: 1px;
            color: #000;
            padding: 6px 15px;
            border-radius: 50px;
        }

        .badge.bg-danger {
            background-color: #e9818b !important;
            font-weight: 500;
            letter-spacing: 1px;
            color: #000;
            padding: 6px 15px;
            border-radius: 50px;
        }


        table.dataTable thead th,
        table.dataTable tfoot th {
            font-weight: 600 !important;
        }

        #DataTables_Table_0 {
            width: 100% !important;
        }

        table.dataTable tbody th,
        table.dataTable tbody td {
            padding: 5px;
        }
    </style>
    <style type="text/css">
        .ui-autocomplete {
            z-index: 100;
        }

        .cod-parent {
            display: none;
        }

        .address-text {
            height: 40px;
        }

        .card-box {
            box-shadow: rgba(0, 0, 0, 0.15) 0px 5px 15px;
            padding: 20px;
            margin-bottom: 30px;
        }



        .card-box label {
            margin-bottom: 5px !important;
        }
    </style>
</head>

<body class="sidebar-mini layout-fixed"
    style="font-family: IBM Plex Sans,sans-serif!important;
    font-size: 12px !important;
    letter-spacing: 0.01em;
    height: auto;">
    <div class="wrapper">

        <!-- Preloader -->
        <!-- <div class="preloader flex-column justify-content-center align-items-center">
      <img class="" src="{{ asset('assets/profile/loader.gif') }}" alt="AdminLTELogo" style="height: 140px;
    width: 144px;">
    </div> -->

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">

                <li class="nav-item">
                    <div class="inline-form">
                        <label>
                            <select class="w-100 form-control form-control-sm lrnNo" id="lrnNo">
                                <option value="" selected>Search by LRN No</option>
                            </select>
                        </label>
                    </div>
                </li>

                @push('custom-script')
                    <script>
                        $(document).ready(function() {
                            $('#lrnNo').select2({
                                ajax: {
                                    url: "{{ url('retailer/getLrn') }}",
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    delay: 250,
                                    type: 'GET',
                                    data: function(params) {
                                        return {
                                            para: params.term, // search term
                                        };
                                    },
                                    processResults: function(data) {
                                        var arr = []
                                        $.each(data, function(index, value) {
                                            arr.push({
                                                id: value?.id,
                                                text: value?.value
                                            })
                                        })
                                        return {
                                            results: arr
                                        };
                                    },
                                    cache: true
                                },
                                escapeMarkup: function(markup) {
                                    return markup;
                                },
                                minimumInputLength: 2,
                                templateSelection: function(selected) {
                                    if (selected) {
                                        return selected.text;
                                    }
                                    return 'Search By LRN';
                                }
                            }).on('select2:open', function(e) {
                                if ($('#lrnNo').val().length > 2) {
                                    $('.select2-dropdown').html(
                                        '<div class="select2-results__message">Please Enter LRN No minimum 2 Characters.</div>'
                                    );
                                }
                            }).on('select2:select', function(e) {
                                var selectedData = e.params.data;
                                let id = selectedData.id;
                                window.location.href = "{{ url('retailer/shipment-view') }}/" + id;
                            });

                        });
                    </script>
                @endpush
                <li class="nav-item">
                    <h6 class="nav-link text-dark"><b>Balance: {!! mSign(Auth::user()->available_amount) !!}</b></h6>
                </li>

                <li class="nav-item">
                    <h6 class="nav-link text-dark"><b>Balance: <x-show-balance /></b></h6> 
                </li>

                <li class="text-center mt-2">
                    <a href="javascript:void(0);" id="create_topup_" class=" btn-sm btn btn-success"><i
                            class="fas fa-hand-holding-usd"></i>&nbsp;Recharge Wallet</a>
                </li>

                @if (!empty(outlet()->refer_earn))
                    <li class="text-center mt-2 ml-2">
                        <a href="{{ url('retailer/refer-login') }}/{{ Auth::user()->_id }}"
                            class=" btn-sm btn btn-warning"><i class="fas fa-hand-holding-usd"></i>&nbsp;Refer &
                            Earn</a>
                    </li>
                @endif

                <!-- Messages Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <span><i class="far fa-user"></i></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                        <!-- Message Start -->

                        <a href="javascript:void(0);" class="pro-li dropdown-item"><span><img
                                    class="profile-small img-fluid img-circle" id="avatar"
                                    src="{{ profileImage() }}" alt="User profile picture"></span>
                            <span>{{ ucwords(Auth::user()->full_name) }}</span></a>

                        <a href="{{ url('retailer/profile') }}" class="pro-li dropdown-item">
                            <span><i class="far fa-user"></i></span> Profile
                        </a>
                        <a class="dropdown-item" href="{{ url('retailer/logout') }}"
                            onclick="event.preventDefault();
                     document.getElementById('logout-form').submit();">
                            <button class="btn btn-danger logout-button w-100"><span class="icon is-small"> <i
                                        data-feather="log-out"></i> </span>
                                <form id="logout-form" action="{{ url('retailer/logout') }}" method="POST"
                                    class="d-none">
                                    @csrf
                                </form>
                                <span>Logout</span>
                            </button>
                        </a>
                        <!-- <div class="dropdown-divider"></div> -->
                    </div>
                </li>


                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4 bg-custom-sidebar">
            <!-- Brand Logo -->
            <!-- <a class="brand-link">
        <img src="{{ asset('assets') }}/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Ship Subsolution</span>
      </a> -->

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="{{ franchisee()->logo ?? asset('shortLogo.png') }}"
                            class="img-circle elevation-2" alt="">
                    </div>
                    <div class="info">
                        <a href="#"
                            class="d-block">{{ ucwords(franchisee()->franchisee_name ?? Auth::user()->full_name) }}</a>
                        <span class="text-secondary">{{ ucwords(Auth::user()->role) }}</span>
                    </div>
                </div>

                @include('retailer.layouts.sidebar')

            </div>
            <!-- /.sidebar -->
        </aside>


        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">

            <!-- /.content-header -->
            <section class="content">
                <div class="container-fluid">

                    @yield('content')
                </div>
            </section>
        </div>


        <footer class="main-footer">
            <strong>Copyright &copy; 2021-{{ date('Y') }} <a href="url('/')">Ship Subsolution</a>.</strong>
            All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 1.0.0-rc
            </div>
        </footer>


    </div>
    @include('retailer.topup.TopupModal');
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="{{ asset('assets') }}/plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset('assets') }}/plugins/jquery-ui/jquery-ui.min.js"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('assets') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- ChartJS -->
    <script src="{{ asset('assets') }}/plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="{{ asset('assets') }}/plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="{{ asset('assets') }}/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="{{ asset('assets') }}/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{ asset('assets') }}/plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="{{ asset('assets') }}/plugins/moment/moment.min.js"></script>
    <script src="{{ asset('assets') }}/plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset('assets') }}/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Summernote -->
    <script src="{{ asset('assets') }}/plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset('assets') }}/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('assets') }}/dist/js/adminlte.js"></script>
    <!-- AdminLTE for demo purposes -->
    <!-- <script src="{{ asset('assets') }}/dist/js/demo.js"></script> -->
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <!-- <script src="{{ asset('assets') }}/dist/js/pages/dashboard.js"></script> -->

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- <script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script> -->

    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"
        integrity="sha512-zlWWyZq71UMApAjih4WkaRpikgY9Bz1oXIW5G0fED4vk14JjGlQ1UmkGM392jEULP8jbNMiwLWdM8Z87Hu88Fw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        //filter open and close
        $('#filter-btn').click(function() {
            $('#filter').toggle();
            if ($(this).text().trim() === "Filter") {
                $(this).html('<i class="far fa-times-circle"></i>&nbsp;Close');
            } else if ($(this).text().trim() === 'Close') {
                $(this).html('<i class="fas fa-filter"></i>&nbsp;Filter');
            }
        })

        $(document).ready(function() {
            $('[data-toggle="popover"]').popover();
        });

        $('.select2').select2({
            placeholder: "Select"
        });

        $(document).ready(function() {
            $('.select2').select2()
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })
            $('[data-toggle="tooltip"]').tooltip();
        });

        //popover
        $(document).ready(function() {
            $('[data-toggle="popover"]').popover();
        });


        //show uploaded file name in input field
        $(document).on('change', 'input[type=file]', function() {
            var fileName = this.files[0].name;
            $(this).parent().find('label').html(fileName);
        })

        /*start single image preview*/
        $(document).on('change', '#imgInp', function() {
            var fileName = imgInp.files[0].name;
            $('.file-name').html(fileName);
            const [file] = imgInp.files
            if (file) {
                $('#avatar').show();
                avatar.src = URL.createObjectURL(file)
            }
        });
        /*end single image preview*/

        //Date range as a button
        // $('#daterange-btn').daterangepicker({
        //     ranges: {
        //       'Today': [moment(), moment()],
        //       'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        //       'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        //       'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        //       'This Month': [moment().startOf('month'), moment().endOf('month')],
        //       'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        //     },
        //     startDate: moment().subtract(29, 'days'),
        //     endDate: moment()
        //   },
        //   function(start, end) {
        //     $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
        //   });

        //Date range as a button
        $('#daterange-btn').daterangepicker({
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf(
                        'month')],
                    'All Time': ['01/01/2023', moment()],
                },
                // startDate: moment().subtract(365, 'days'),
                // endDate: moment()
            },
            function(start, end) {
                $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
            }
        )


        function alertMsg(status, msg, delay = 1000, remove = false, id = false) {
            let classN = status ? 'success' : 'danger';
            let selector = remove ? 'messageRemove' : (id ? id : 'message');
            let icon = status ? '<i class="fa-regular fa-circle-check"></i>' : '<i class="fa-regular fa-circle-xmark"></i>';
            $('#' + selector).html(`<div class="alert alert-box alert-${classN} d-flex align-items-center w-100" role="alert">
      ${icon}
      <div class="alr-mgs"> <p>${msg}</p></div></div>`).fadeIn();
            setTimeout(function() {
                $('#' + selector).fadeOut('slow');
            }, delay)
        }
    </script>
    @if (disputeCount() > 0)
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
        <script>
            $(document).ready(function() {
                // showPopup();
                $(document).on('click', '.skip', function() {
                    Swal.close();
                });

                function showPopup() {
                    Swal.fire({
                        icon: "warning",
                        title: "Dispute Shipment",
                        text: "Kindly accept the disputed shipment at your earliest convenience.",
                        footer: '<a href="javascript:void(0);" class="skip">Skip</a>',
                        confirmButtonText: 'Accept'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ url('retailer/dispute-shipment') }}";
                        }
                    });
                }
                let lastPopupTime = $.cookie('popupShownAt');
                let currentTime = new Date().getTime();
                if (!lastPopupTime || (currentTime - lastPopupTime) > 3600000) {

                    setTimeout(function() {
                        showPopup();
                        $.cookie('popupShownAt', new Date().getTime(), {
                            expires: 1,
                            path: '/'
                        });

                        // Schedule the next popup to show every hour after that
                        setInterval(function() {
                            showPopup();
                            $.cookie('popupShownAt', new Date().getTime(), {
                                expires: 1,
                                path: '/'
                            });
                        }, 3600000); // Every hour
                    }, 60000); // 1 minute delay for the first popup


                    // showPopup();
                    // $.cookie('popupShownAt', currentTime, {
                    //   expires: 1,
                    //   path: '/'
                    // });
                    // setTimeout(function() {
                    //   showPopup();
                    //   $.cookie('popupShownAt', new Date().getTime(), {
                    //     expires: 1,
                    //     path: '/'
                    //   });
                    // }, 3600000); // 3600000 ms = 1 hour
                } else {
                    let remainingTime = 3600000 - (currentTime - lastPopupTime);
                    setTimeout(function() {
                        showPopup();
                        $.cookie('popupShownAt', new Date().getTime(), {
                            expires: 1,
                            path: '/'
                        });
                        setTimeout(showPopup, 3600000);
                    }, remainingTime);
                }
            });
        </script>
    @endif

    @stack('custom-script')
    @stack('modal')
    @stack('cjs')

    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
</body>

</html>
