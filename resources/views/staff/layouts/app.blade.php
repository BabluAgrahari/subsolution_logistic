<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Ship Subsolution</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('assets')}}/profile/logo.PNG">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets') }}/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="{{ asset('assets') }}/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css" integrity="sha512-8D+M+7Y6jVsEa7RD6Kv/Z7EImSpNpQllgaEIQAtqHcI0H6F4iZknRj0Nx1DCdB+TwBaS+702BGWYC0Ze2hpExQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <style>
    .requride_cls {
      color: red;
    }

    label {
      font-size: 14px;
      margin: 0rem !important;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple,
    .select2-container--default.select2-container .select2-selection--single {
      height: 34px !important;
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

    .badge.bg-primary {
      background-color: #82a5fd !important;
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
</head>

<body class="sidebar-mini layout-fixed" style="font-family: IBM Plex Sans,sans-serif!important;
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
      <ul class="navbar-nav uto">
        <li class="nav-item">
          <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button">
           @if(Auth::user()->retailer_id)<h5>Refer & Earn Panel</h5>@else <h5>Staff Panel</h5>@endif
          </a>
        </li>
      </ul>
      <ul class="navbar-nav ml-auto">

        @if(Auth::user()->retailer_id)
        <li class="text-center mt-2 ml-2">
          <a href="{{url('staff/retailer-login')}}/{{Auth::user()->retailer_id}}" class=" btn-sm btn btn-warning"><i class="fas fa-sign-in-alt"></i>&nbsp;Retailer Panel</a>
        </li>
        @endif


        <!-- Messages Dropdown Menu -->
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <span><i class="far fa-user"></i></span>
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

            <!-- Message Start -->

            <a href="javascript:void(0);" class="pro-li dropdown-item"><span><img class="profile-small img-fluid img-circle" id="avatar" src="{{ profileImage() }}" alt="User profile picture"></span> <span>{{ ucwords(Auth::user()->name)}}</span></a>

            <!-- <a href="{{ url('staff/profile') }}" class="pro-li dropdown-item">
              <span><i class="far fa-user"></i></span> Profile
            </a> -->
            <a class="dropdown-item" href="{{ url('staff/logout') }}" onclick="event.preventDefault();
                     document.getElementById('logout-form').submit();">
              <button class="btn btn-danger logout-button w-100"><span class="icon is-small"> <i data-feather="log-out"></i> </span>
                <form id="logout-form" action="{{ url('staff/logout') }}" method="POST" class="d-none">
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
        <li class="nav-item">
          <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button">
            <i class="fas fa-th-large"></i>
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
            <img src="{{profileImage()}}" class="img-circle elevation-2" alt="User Image">
          </div>
          <div class="info">
            <a href="{{ url('staff/profile') }}" class="d-block">{{ ucwords(Auth::user()->name) }}</a>
          </div>
        </div>

        @include('staff.layouts.sidebar')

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
      <strong>Copyright &copy; 2021-{{ date('Y') }} <a href="url('admin/money-transter')">Ship Subsolution</a>.</strong>
      All rights reserved.
      <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 1.0.0-rc
      </div>
    </footer>


  </div>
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
  <script src="{{ asset('assets') }}/dist/js/pages/dashboard.js"></script>

  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

  <!-- <script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script> -->

  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>

  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js" integrity="sha512-zlWWyZq71UMApAjih4WkaRpikgY9Bz1oXIW5G0fED4vk14JjGlQ1UmkGM392jEULP8jbNMiwLWdM8Z87Hu88Fw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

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
    $('#daterange-btn').daterangepicker({
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate: moment()
      },
      function(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      });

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