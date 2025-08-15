<!-- Sidebar Menu -->

<nav class="mt-2">

  <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">



    <li class="nav-item">
      <a href="{{ url('staff/dashboard') }}" class="nav-link {{ (url()->full() == url('staff/dashboard'))? 'active':''}}">
        <i class="nav-icon fas fa-tachometer-alt"></i>
        <p class="text">Dashboard</p>
      </a>
    </li>

    <li class="nav-item">
      <a href="{{ url('admin/outlets') }}" class="nav-link {{ (url()->full() == url('admin/outlets'))? 'active':''}}">
        <i class="fas fa-map-marked-alt nav-icon"></i>
        <p>Outlet</p>
      </a>
    </li>


    <li class="nav-item">
      <a href="{{ url('admin/passbook') }}" class="nav-link {{ (url()->full() == url('admin/passbook'))? 'active':''}}">
        <i class="fas fa-solid fa-book nav-icon"></i>
        <p>Passbook</p>
      </a>
    </li>

    <li class="nav-item">
      <a href="{{ url('retailer/shipment') }}" class="nav-link {{ (url()->full() == url('retailer/shipment'))? 'active':''}}">
        <i class="fab fa-first-order nav-icon"></i>
        <p>Shipment</p>
      </a>
    </li>

    <li class="nav-item">
      <a href="{{ url('retailer/dispute-shipment') }}" class="nav-link {{ (url()->full() == url('retailer/dispute-shipment'))? 'active':''}}">
        <i class=" nav-icon fas fa-box"></i>
        <p>Dispute Shipment</p>
      </a>
    </li>
    
    <!-- <li class="nav-item">
      <a href="{{ url('staff/b2b-bill-history') }}" class="nav-link {{ (url()->full() == url('staff/b2b-bill-history'))? 'active':''}}">
        <i class="fas fa-wallet nav-icon"></i>
        <p>B2b Bill History</p>
      </a>
    </li> -->

    <li class="nav-item">
      <a href="{{ url('admin/remittance-history') }}" class="nav-link {{ (url()->full() == url('admin/b2c-remittance'))? 'active':''}}">
        <i class="fas fa-hand-holding-usd nav-icon"></i>
        <p>Remittance
          <!-- <i class="right fas fa-angle-left"></i> -->
        </p>
      </a>
    </li>

    <li class="nav-item">
      <a href="{{ url('admin/bill-history') }}" class="nav-link {{ (url()->full() == url('admin/invoice'))? 'active':''}}">
        <i class="nav-icon fas fa-money-bill-wave"></i>
        <p>Invoice
          <!-- <i class="right fas fa-angle-left"></i> -->
        </p>
      </a>

    </li>

    <li class="nav-item">
      <a href="{{ url('admin/pickup-request') }}" class="nav-link {{ (url()->full() == url('admin/pickup-request'))? 'active':''}}">
        <i class="fas fa-map-marked-alt nav-icon"></i>
        <p>Pickup Request</p>
      </a>
    </li>


    <li class="nav-item">
      <a href="{{ url('admin/earn-history') }}" class="nav-link {{ (url()->full() == url('admin/earn-history'))? 'active':''}}">
        <i class="fas fa-solid fa-filter-circle-dollar nav-icon"></i>
        <p class="text">Earned History</p>
      </a>
    </li>

    <li class="nav-item">
      <a href="{{ url('admin/withdrawal') }}" class="nav-link {{ (url()->full() == url('admin/withdrawal'))? 'active':''}}">
        <i class="fas fa-solid fa-money-bill-transfer nav-icon" style="color: white;"></i>
        <p>Payment Req</p>
      </a>
    </li>

    <!-- <li class="nav-item">
      <a href="{{ url('retailer/bill-history') }}" class="nav-link {{ (url()->full() == url('retailer/bill-history'))? 'active':''}}">
        <i class="nav-icon fas fa-money-bill-wave"></i>
        <p>Bill History</p>
      </a>
    </li> -->


    <!-- <li class="nav-item">

      <a href="{{ url('retailer/pickup-address') }}" class="nav-link {{ (url()->full() == url('retailer/pickup-address'))? 'active':''}}">
        <i class="fas fa-map-marked-alt nav-icon"></i>
        <p>Pickup Address</p>
      </a>
    </li>

   

    @if(!empty(ShipmentOption()->b2b_shipment) && ShipmentOption()->b2b_shipment)
    <li class="nav-item">
      <a href="{{ url('retailer/b2b-shipment') }}" class="nav-link {{ (url()->full() == url('retailer/b2b-shipment'))? 'active':''}}">
        <i class="fab fa-first-order nav-icon"></i>
        <p>B2B Shipment</p>
      </a>
    </li>
    @endif

    @if(!empty(ShipmentOption()->track_b2b_shipment) && ShipmentOption()->track_b2b_shipment)
    <li class="nav-item">
      <a href="{{ url('retailer/track-b2b') }}" class="nav-link {{ (url()->full() == url('retailer/track-b2b'))? 'active':''}}">
        <i class=" nav-icon fas fa-box"></i>
        <p>Track B2B Ship</p>
      </a>
    </li>
    @endif -->



    <!--  <li class="nav-item">
      <a href="{{ url('retailer/tra-shipment') }}" class="nav-link {{ (url()->full() == url('retailer/tra-shipment'))? 'active':''}}">
        <i class="fab fa-first-order nav-icon"></i>
        <p>Tx. Shipment</p>
      </a>
    </li> -->

    <!--  <li class="nav-item">

      <a href="{{ url('retailer/e-collection') }}" class="nav-link {{ (url()->full() == url('retailer/e-collection'))? 'active':''}}">

        <i class="fas fa-ethernet  nav-icon"></i>

        <p>E-Collection</p>

      </a>

    </li> -->


    <!-- 
    <li class="nav-item {{ (url()->full() == url('retailer/webhook-api') || url()->full() == url('retailer/pin-password'))?'menu-is-opening menu-open':''}}">

      <a href="javascript:void(0);" class="nav-link ">

        <i class="fas fa-cogs nav-icon"></i>

        <p>Setting

          <i class="right fas fa-angle-left"></i>

        </p>

      </a>

      <ul class="nav nav-treeview">

        <li class="nav-item">

          <a href="{{ url('retailer/webhook-api') }}" class="nav-link {{ (url()->full() == url('retailer/webhook-api'))? 'active':''}}">

            <i class="fas fa-swatchbook  nav-icon"></i>

            <p>Webhook & Api</p>

          </a>

        </li> -->

    <!-- <li class="nav-item">
      <a href="{{ url('retailer/pin-password') }}" class="nav-link {{ (url()->full() == url('retailer/pin-password'))? 'active':''}}">
        <i class="fas fa-key nav-icon"></i>
        <p>Reset Password</p>
      </a>
    </li> -->

  </ul>

</nav>

<!-- /.sidebar-menu -->