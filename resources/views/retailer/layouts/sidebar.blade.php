<!-- Sidebar Menu -->

<nav class="mt-2">

    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <li class="nav-item">
            <a href="{{ url('retailer/dashboard') }}"
                class="nav-link {{ url()->full() == url('retailer/dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p class="text">Dashboard</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('retailer/topup-history') }}"
                class="nav-link {{ url()->full() == url('retailer/topup-history') ? 'active' : '' }}">
                <i class="fas fa-wallet nav-icon"></i>
                <p>Topup List</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('retailer/passbook') }}"
                class="nav-link {{ url()->full() == url('retailer/passbook') ? 'active' : '' }}">
                <i class="fas fa-solid fa-book nav-icon"></i>
                <p>Passbook</p>
            </a>
        </li>


        <!--   <li class="nav-item">
      <a href="{{ url('retailer/transaction') }}" class="nav-link {{ url()->full() == url('retailer/transaction') ? 'active' : '' }}">
        <i class="fas fa-solid fa-book nav-icon text-warning"></i>
        <i class="fas fa-money-bill-wave nav-icon"></i>
        <p>Transaction</p>
      </a>
    </li>
 -->

        <li class="nav-item">
            <a href="{{ url('retailer/pickup-address') }}"
                class="nav-link {{ url()->full() == url('retailer/pickup-address') ? 'active' : '' }}">
                <i class="fas fa-warehouse nav-icon"></i>
                <p>Warehouse</p>
            </a>
        </li>

        <li class="nav-item">

            <a href="{{ url('retailer/pickup-request') }}"
                class="nav-link {{ url()->full() == url('retailer/pickup-request') ? 'active' : '' }}">
                <!-- <i class="fas fa-map-marked-alt nav-icon"></i> -->
                <i class="fa-solid fa-truck-pickup nav-icon " style="color: white;"></i>
                <p>Pickup Request</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('retailer/shipment') }}"
                class="nav-link {{ url()->full() == url('retailer/shipment') ? 'active' : '' }}">
                <i class="fab fa-first-order nav-icon"></i>
                <p>Shipment</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('retailer/dispute-shipment') }}"
                class="nav-link {{ url()->full() == url('retailer/dispute-shipment') ? 'active' : '' }}">
                <i class=" nav-icon fas fa-box"></i>
                <p>Dispute Ship.<sup class="dispute">{{ disputeCount() }}</sup></p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('retailer/pre-shipment-check') }}"
                class="nav-link {{ url()->full() == url('retailer/pre-shipment-check') ? 'active' : '' }}">
                <i class="fa-solid fa-calculator nav-icon"></i>
                <p>Ship Calculator</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('retailer/remittance') }}"
                class="nav-link {{ url()->full() == url('retailer/remittance') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-usd nav-icon"></i>
                <p>Remittance</p>
            </a>
        </li>


        @if (!empty(ShipmentOption()->bill_history) && ShipmentOption()->bill_history)
            <li class="nav-item">
                <a href="{{ url('retailer/shipment-bill') }}"
                    class="nav-link {{ url()->full() == url('retailer/shipment-bill') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-money-bill-wave"></i>
                    <p>Invoice</p>
                </a>
            </li>
        @endif


        @if (!empty(ShipmentOption()->e_collection) && ShipmentOption()->e_collection == 1)
            <!--  <li class="nav-item">

      <a href="{{ url('retailer/e-collection') }}" class="nav-link {{ url()->full() == url('retailer/e-collection') ? 'active' : '' }}">

        <i class="fas fa-ethernet  nav-icon"></i>

        <p>E-Collection</p>

      </a>

    </li> -->
        @endif


        <!--
    <li class="nav-item {{ url()->full() == url('retailer/webhook-api') || url()->full() == url('retailer/pin-password') ? 'menu-is-opening menu-open' : '' }}">

      <a href="javascript:void(0);" class="nav-link ">

        <i class="fas fa-cogs nav-icon"></i>

        <p>Setting

          <i class="right fas fa-angle-left"></i>

        </p>

      </a>

      <ul class="nav nav-treeview">

        <li class="nav-item">

          <a href="{{ url('retailer/webhook-api') }}" class="nav-link {{ url()->full() == url('retailer/webhook-api') ? 'active' : '' }}">

            <i class="fas fa-swatchbook  nav-icon"></i>

            <p>Webhook & Api</p>

          </a>

        </li> -->




        <li class="nav-item">
            <a href="{{ url('retailer/pincode-service') }}"
                class="nav-link {{ url()->full() == url('retailer/pincode-service') ? 'active' : '' }}">
                <i class="fas fa-swatchbook  nav-icon"></i>
                <p>Pincode Service</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ url('retailer/pin-password') }}"
                class="nav-link {{ url()->full() == url('retailer/pin-password') ? 'active' : '' }}">
                <i class="fas fa-key nav-icon"></i>
                <p>Reset Password</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('retailer/webhook-api') }}"
                class="nav-link {{ url()->full() == url('retailer/webhook-api') ? 'active' : '' }}">
                <i class="fas fa-swatchbook  nav-icon"></i>
                <p>Webhook & Api</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('ticket-list') }}"
                class="nav-link {{ url()->full() == url('ticket-list') ? 'active' : '' }}">
                <i class="fa-solid fa-headset nav-icon"></i>
                <p>Support</p>
            </a>
        </li>

    </ul>

    </li>

    </ul>

</nav>
<!--pre order calculation order modal-->
<!-- The Modal -->
<div class="modal" id="preorder-calculate">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Modal Heading</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                Modal body..
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<!--Pre order calculation form modal end-->
<!-- /.sidebar-menu -->
