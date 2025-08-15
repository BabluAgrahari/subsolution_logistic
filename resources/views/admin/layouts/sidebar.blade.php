<!-- Sidebar Menu -->
<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

        <li class="nav-item">
            <a href="{{ url('admin/dashboard') }}"
                class="nav-link {{ url()->full() == url('admin/dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p class="text">Dashboard</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('admin/outlets') }}"
                class="nav-link {{ url()->full() == url('admin/outlets') ? 'active' : '' }}">
                <i class=" nav-icon fas fa-store"></i>
                <p>Outlets</p>
            </a>
        </li>

        @if (Auth::user()->isSupperAdmin())
            <li class="nav-item">
                <a href="{{ url('admin/franchisee') }}"
                    class="nav-link {{ url()->full() == url('admin/franchisee') ? 'active' : '' }}">
                    <i class=" nav-icon fas fa-store"></i>
                    <p>Franchisee</p>
                </a>
            </li>

            <li
                class="nav-item {{ url()->full() == url('admin/staff') || url()->full() == url('admin/staff') ? 'menu-is-opening menu-open' : '' }}">
                <a href="javascript:void(0);" class="nav-link">
                    <i class="fas fa-users nav-icon"></i>
                    <p>Staff
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ url('admin/staff') }}"
                            class="nav-link {{ url()->full() == url('admin/staff') ? 'active' : '' }}">
                            <p>Staff List</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('admin/earn-history') }}"
                            class="nav-link {{ url()->full() == url('admin/earn-history') ? 'active' : '' }}">
                            <p class="text">Earned History</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/withdrawal') }}"
                            class="nav-link {{ url()->full() == url('admin/withdrawal') ? 'active' : '' }}">
                            <p>Payment Req</p>
                        </a>
                    </li>
                </ul>
            </li>
        @endif


        <!-- <li class="nav-item">
        <a href="{{ url('admin/transport') }}" class="nav-link {{ url()->full() == url('admin/transport') ? 'active' : '' }}">
          <i class=" nav-icon fas fa-box"></i>
          <p>Transport</p>
        </a>
      </li> -->

        <!-- <li class="nav-item">
      <a href="{{ url('admin/b2c-order') }}" class="nav-link {{ url()->full() == url('admin/b2c-order') ? 'active' : '' }}">
        <i class=" nav-icon fas fa-box"></i>
        <p>B2C Order</p>
      </a>
    </li> -->

        <li class="nav-item">
            <a href="{{ url('retailer/shipment') }}"
                class="nav-link {{ url()->full() == url('retailer/shipment') ? 'active' : '' }}">
                <i class=" nav-icon fas fa-box"></i>
                <p>Shipment</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('retailer/dispute-shipment') }}"
                class="nav-link {{ url()->full() == url('retailer/dispute-shipment') ? 'active' : '' }}">
                <i class=" nav-icon fas fa-box"></i>
                <p>Dispute Shipment</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="" class="nav-link {{ url()->full() == url('admin/b2c-remittance') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-usd nav-icon"></i>
                <p>Remittance
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item {{ url()->full() == url('admin/remittance') ? 'd-block' : '' }}">
                    <a href="{{ url('admin/remittance') }}"
                        class="nav-link {{ url()->full() == url('admin/remittance') ? 'active' : '' }}">
                        <!-- <i class="fas fa-map-marker nav-icon"></i> -->
                        &nbsp;&nbsp;<p>Pending Remittance</p>
                    </a>
                </li>

                <li class="nav-item {{ url()->full() == url('admin/remittance-history') ? 'd-block' : '' }}">
                    <a href="{{ url('admin/remittance-history') }}"
                        class="nav-link {{ url()->full() == url('admin/remittance-history') ? 'active' : '' }}">
                        <!-- <i class="fas fa-map-marker nav-icon"></i> -->
                        &nbsp;&nbsp;<p>Remittance History</p>
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a href="" class="nav-link {{ url()->full() == url('admin/invoice') ? 'active' : '' }}">
                <i class="nav-icon fas fa-money-bill-wave"></i>
                <p>Invoice
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ url('admin/shipment-bill/pending') }}"
                        class="nav-link {{ url()->full() == url('admin/shipment-bill') ? 'active' : '' }}">
                        <!-- <i class=" nav-icon fas fa-box"></i> -->
                        &nbsp;&nbsp; &nbsp;&nbsp;<p>Gen. Invoice</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('admin/bill-history') }}"
                        class="nav-link {{ url()->full() == url('admin/bill-history') ? 'active' : '' }}">
                        <!-- <i class="nav-icon fas fa-money-bill-wave"></i> -->
                        &nbsp;&nbsp; &nbsp;&nbsp;<p>Invoice History</p>
                    </a>
                </li>
            </ul>
        </li>

        {{-- <li class="nav-item">
      <a href="{{ url('admin/b2b-order') }}" class="nav-link {{ (url()->full() == url('admin/b2b-order'))? 'active':''}}">
        <i class=" nav-icon fas fa-box"></i>
        <p>Shipment</p>
        </a>
        </li> --}}

        {{-- <li class="nav-item">
      <a href="" class="nav-link {{ (url()->full() == url('admin/b2b-remittance'))? 'active':''}}">
        <i class="fas fa-hand-holding-usd nav-icon"></i>
        <p>B2B Remittance
            <i class="right fas fa-angle-left"></i>
        </p>
        </a>
        <ul class="nav nav-treeview">
            <li class="nav-item {{ (url()->full() == url('admin/b2b-remittance'))?'d-block':''}}">
                <a href="{{ url('admin/b2b-remittance') }}" class="nav-link {{ (url()->full() == url('admin/b2b-remittance'))?'active':''}}">
                    <!-- <i class="fas fa-map-marker nav-icon"></i> -->
                    &nbsp;&nbsp; &nbsp;&nbsp;<p>Pending Remittance</p>
                </a>
            </li>

            <li class="nav-item {{ (url()->full() == url('admin/b2b-remittance-history'))?'d-block':''}}">
                <a href="{{ url('admin/b2b-remittance-history') }}" class="nav-link {{ (url()->full() == url('admin/b2b-remittance-history'))? 'active':''}}">
                    <!-- <i class="fas fa-map-marker nav-icon"></i> -->
                    &nbsp;&nbsp; &nbsp;&nbsp;<p>Remittance History</p>
                </a>
            </li>
        </ul>
        </li> --}}

        {{--
    <li class="nav-item">
      <a href="" class="nav-link {{ (url()->full() == url('admin/b2b-invoice'))? 'active':''}}">
        <i class="nav-icon fas fa-money-bill-wave"></i>
        <p>B2B Invoice
            <i class="right fas fa-angle-left"></i>
        </p>
        </a>
        <ul class="nav nav-treeview">
            <li class="nav-item">
                <a href="{{ url('admin/b2b-shipment-bill/pending') }}" class="nav-link {{ (url()->full() == url('admin/b2b-shipment-bill'))? 'active':''}}">
                    <!-- <i class=" nav-icon fas fa-box"></i> -->
                    &nbsp;&nbsp; &nbsp;&nbsp;<p>Gen. Invoice</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('admin/b2b-bill-history') }}" class="nav-link {{ (url()->full() == url('admin/b2b-bill-history'))? 'active':''}}">
                    <!-- <i class="nav-icon fas fa-money-bill-wave"></i> -->
                    &nbsp;&nbsp; &nbsp;&nbsp;<p>Invoice History</p>
                </a>
            </li>
        </ul>
        </li> --}}

        <!-- <li class="nav-item">
      <a href="{{ url('admin/b2b-shipment-bill/pending') }}" class="nav-link {{ url()->full() == url('admin/b2b-shipment-bill') ? 'active' : '' }}">
        <i class=" nav-icon fas fa-box"></i>
        <p>Gen. Invoice</p>
      </a>
    </li>

    <li class="nav-item">
      <a href="{{ url('admin/b2b-bill-history') }}" class="nav-link {{ url()->full() == url('admin/bill-history') ? 'active' : '' }}">
        <i class="nav-icon fas fa-money-bill-wave"></i>
        <p>Invoice History</p>
      </a>
    </li> -->

        {{-- <li class="nav-item">
            <a href="{{ url('admin/transfer-shipment') }}"
        class="nav-link {{ url()->full() == url('admin/transfer-shipment') ? 'active' : '' }}">
        <i class=" nav-icon fas fa-box"></i>
        <p>Tx. Shipment</p>
        </a>
        </li> --}}

        <!-- <li class="nav-item">
      <a href="{{ url('admin/track-b2b') }}" class="nav-link {{ url()->full() == url('admin/track-b2b') ? 'active' : '' }}">
        <i class=" nav-icon fas fa-box"></i>
        <p>Track B2B Ship</p>
      </a>
    </li> -->



        <!-- <li class="nav-item">
        <a href="{{ url('admin/shipments ') }}" class="nav-link {{ url()->full() == url('admin/shipments') ? 'active' : '' }}">
          <i class=" nav-icon fas fa-box"></i>
          <p>Shipments</p>
        </a>
      </li> -->


        <li class="nav-item">
            <a href="{{ url('admin/passbook') }}"
                class="nav-link {{ url()->full() == url('admin/passbook') ? 'active' : '' }}">
                <i class="fas fa-solid fa-book nav-icon"></i>
                <p>Passbook</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('admin/topup-list') }}"
                class="nav-link {{ url()->full() == url('admin/topup-list') ? 'active' : '' }}">
                <i class="fas fa-wallet nav-icon"></i>
                <p class="text">Topup Request</p>
            </a>
        </li>


        <!-- <li class="nav-item">
      <a href="{{ url('admin/a-transaction') }}" class="nav-link {{ url()->full() == url('admin/a-transaction') ? 'active' : '' }}">
        <i class="fas fa-money-bill-wave nav-icon"></i>
        <p>Transaction</p>
      </a>
    </li> -->




        <!-- <li class="nav-item">
      <a href="{{ url('admin/comment') }}" class="nav-link {{ url()->full() == url('admin/comment') ? 'active' : '' }}">
        <i class="fas fa-regular nav-icon fa-comment-medical" style="color: white;"></i>
        <p>Comment List</p>
      </a>
    </li> -->

        <!-- <li class="nav-item">
      <a href="{{ url('admin/zone') }}" class="nav-link {{ url()->full() == url('admin/zone') ? 'active' : '' }}">
        <i class="fas fa-regular nav-icon fa-comment-medical" style="color: white;"></i>
        <p>Zone</p>
      </a>
    </li>

    <li class="nav-item">
      <a href="{{ url('admin/zone-area') }}" class="nav-link {{ url()->full() == url('admin/zone-area') ? 'active' : '' }}">
        <i class="fas fa-regular nav-icon fa-comment-medical" style="color: white;"></i>
        <p>Zone Area</p>
      </a>
    </li> -->

        <li class="nav-item">
            <a href="{{ url('admin/pickup-request') }}"
                class="nav-link {{ url()->full() == url('admin/pickup-request') ? 'active' : '' }}">
                <i class="fa-solid fa-truck-pickup nav-icon " style="color: white;"></i>
                <p>Pickup Request</p>
            </a>
        </li>
        <!-- <li class="nav-item">
      <a href="{{ url('admin/package2') }}" class="nav-link {{ url()->full() == url('admin/package2') ? 'active' : '' }}">
        <i class="fas fa-regular nav-icon fa-comment-medical" style="color: white;"></i>
        <p>Package2</p>
      </a>
    </li> -->



        <!-- <li class="nav-item">
      <a href="{{ url('admin/cod-amount') }}" class="nav-link {{ url()->full() == url('admin/cod-amount') ? 'active' : '' }}">
        <i class="fas fa-regular nav-icon fa-comment-medical" style="color: white;"></i>
        <p>Cod Amount</p>
      </a>
    </li> -->

        @if (Auth::user()->isSupperAdmin())
            <li
                class="nav-item {{ url()->full() == url('admin/credit') || url()->full() == url('admin/debit') ? 'menu-is-opening menu-open' : '' }}">
                <a href="javascript:void(0);" class="nav-link">
                    <i class="fas fa-map-marker nav-icon"></i>
                    <p>Location
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li
                        class="nav-item {{ url()->full() == url('admin/state') || url()->full() == url('admin/state') ? 'd-block' : '' }}">
                        <a href="{{ url('admin/state') }}"
                            class="nav-link {{ url()->full() == url('admin/state') ? 'active' : '' }}">
                            &nbsp;&nbsp;<p>State</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('admin/city') }}"
                            class="nav-link {{ url()->full() == url('admin/city') ? 'active' : '' }}">
                            &nbsp;&nbsp;<p>
                                City
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/pincode') }}"
                            class="nav-link {{ url()->full() == url('admin/pincode') ? 'active' : '' }}">
                            &nbsp;&nbsp;<p>
                                Pincode
                            </p>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        @if (Auth::user()->isSupperAdmin())
            <li class="nav-item">
                <a href="{{ url('admin/courier-zone') }}"
                    class="nav-link {{ url()->full() == url('admin/courier-zone') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt nav-icon"></i>
                    <p>Courier Zone</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('admin/package') }}"
                    class="nav-link {{ url()->full() == url('admin/package') ? 'active' : '' }}">
                    <!-- <i class="fas fa-regular nav-icon fa-comment-medical" style="color: white;"></i> -->
                    <i class="fa-solid fa-cube nav-icon"></i>
                    <p>Package</p>
                </a>
            </li>
        @endif
        @if (Auth::user()->isSupperAdmin())
            <li class="nav-item">
                <a href="{{ url('admin/package-charges') }}"
                    class="nav-link {{ url()->full() == url('admin/package-charges') ? 'active' : '' }}">
                    <i class="fa-solid fa-cube nav-icon"></i>
                    <p>Package Chagres</p>
                </a>
            </li>
        @endif
        @if (Auth::user()->isSupperAdmin() || Auth::user()->isFranchisee())
            <li class="nav-item">
                <a href="{{ url('admin/distance-charge') }}"
                    class="nav-link {{ url()->full() == url('admin/distance-charge') ? 'active' : '' }}">
                    <i class="fas fa-ethernet  nav-icon"></i>
                    <p>Distance Charge</p>
                </a>
            </li>
        @endif

        @if (Auth::user()->isSupperAdmin())
            <li class="nav-item">
                <a href="{{ url('admin/weight-discount') }}"
                    class="nav-link {{ url()->full() == url('admin/weight-discount') ? 'active' : '' }}">
                    <i class="fas fa-ethernet  nav-icon"></i>
                    <p>Weight Discount</p>
                </a>
            </li>
        @endif
        <li class="nav-item">
            <a href="{{ url('admin/api-list') }}"
                class="nav-link {{ url()->full() == url('admin/api-list') ? 'active' : '' }}">
                <i class="fas fa-swatchbook  nav-icon"></i>
                <p>Our Partner</p>
            </a>
        </li>


        @if (Auth::user()->isSupperAdmin())
            <li class="nav-item">
                <a href="{{ url('admin/sub-express') }}"
                    class="nav-link {{ url()->full() == url('admin/sub-express') ? 'active' : '' }}">
                    <i class="fas fa-swatchbook  nav-icon"></i>
                    <p>Sub Express</p>
                </a>
            </li>
        @endif

        @if (Auth::user()->isSupperAdmin())
            <li class="nav-item">
                <a href="{{ url('admin/payment-channel') }}"
                    class="nav-link {{ url()->full() == url('admin/payment-channel') ? 'active' : '' }}">

                    <i class="fas fa-regular fa-dice nav-icon"></i>
                    <p>Payment Channel</p>
                </a>
            </li>


            <li
                class="nav-item {{ url()->full() == url('admin/bank-account') || url()->full() == url('admin/upi') || url()->full() == url('admin/qr-code') ? 'menu-is-opening menu-open' : '' }}">
                <a href="javascript:void(0);" class="nav-link">
                    <i class="nav-icon fas fa-money-bill-wave"></i>
                    <p>Payment Mode
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li
                        class="nav-item {{ url()->full() == url('admin/bank-account') || url()->full() == url('admin/upi') || url()->full() == url('admin/qr-code') ? 'd-block' : '' }}">
                        <a href="{{ url('admin/bank-account') }}"
                            class="nav-link {{ url()->full() == url('admin/bank-account') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-university"></i>
                            <p>Bank Account</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('admin/upi') }}"
                            class="nav-link {{ url()->full() == url('admin/upi') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-rupee-sign"></i>
                            <p>
                                UPI
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('admin/qr-code') }}"
                            class="nav-link {{ url()->full() == url('admin/qr-code') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-qrcode"></i>
                            <p>QR Code</p>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        @if (Auth::user()->isSupperAdmin() || Auth::user()->isAdmin())
            <li
                class="nav-item {{ url()->full() == url('admin/credit') || url()->full() == url('admin/debit') ? 'menu-is-opening menu-open' : '' }}">
                <a href="javascript:void(0);" class="nav-link">
                    <i class="fas fa-list nav-icon"></i>
                    <p>Action
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li
                        class="nav-item {{ url()->full() == url('admin/credit') || url()->full() == url('admin/debit') ? 'd-block' : '' }}">
                        <a href="{{ url('admin/credit') }}"
                            class="nav-link {{ url()->full() == url('admin/credit') ? 'active' : '' }}">
                            <i class="fas fa-money-bill nav-icon"></i>
                            <p>Manual Credit</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('admin/debit') }}"
                            class="nav-link {{ url()->full() == url('admin/debit') ? 'active' : '' }}">
                            <i class="fas fa-money-bill nav-icon"></i>
                            <p>
                                Manual Debit
                            </p>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        <li class="nav-item">
            <a href="{{ url('ticket-list') }}"
                class="nav-link {{ url()->full() == url('ticket-list') ? 'active' : '' }}">
                <i class="fa-solid fa-headset nav-icon"></i>
                <p>Support</p>
            </a>
        </li>

    </ul>
</nav>
<!-- /.sidebar-menu -->
