<style>
   /* Enhanced Modern Styling */
   :root {
      --primary-color: #007bff;
      --success-color: #28a745;
      --warning-color: #ffc107;
      --danger-color: #dc3545;
      --info-color: #17a2b8;
      --dark-color: #343a40;
      --light-color: #f8f9fa;
   }

   /* Card Enhancements */
   .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
   }

   .card:hover {
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
      transform: translateY(-2px);
   }

   .card-header {
      border-radius: 12px 12px 0 0 !important;
      border-bottom: none;
   }

   /* Gradient Backgrounds */
   .bg-gradient-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
   }

   .bg-gradient-success {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
   }

   .bg-gradient-info {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
   }

   /* Button Enhancements */
   .btn {
      border-radius: 8px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: none;
   }

   .btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
   }

   .btn-outline-primary {
      border: 2px solid var(--primary-color);
      color: var(--primary-color);
   }

   .btn-outline-primary:hover {
      background: var(--primary-color);
      color: white;
   }

   /* Table Enhancements */
   .table {
      border-radius: 8px;
      overflow: hidden;
   }

   .table th {
      border: none;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
   }

   .table td {
      border: none;
      border-bottom: 1px solid #f0f0f0;
      vertical-align: middle;
   }

   .table-hover tbody tr:hover {
      background-color: rgba(0,123,255,0.05);
      transform: scale(1.01);
      transition: all 0.2s ease;
   }

   /* Form Controls */
   .form-control, .form-select {
      border-radius: 8px;
      border: 2px solid #e9ecef;
      transition: all 0.3s ease;
   }

   .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
   }

   /* Badge Enhancements */
   .badge {
      border-radius: 20px;
      font-weight: 500;
      padding: 8px 16px;
   }

   /* Alert Enhancements */
   .alert {
      border-radius: 12px;
      border: none;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
   }

   /* Collapsible Sections */
   tbody.collapse.in {
      display: table-row-group;
   }

   .childtb {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-left: 4px solid var(--success-color);
   }

   .parentRw {
      background: white !important;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
   }

   .parentRw:hover {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
   }

   .active-null {
      background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%) !important;
      border-left: 4px solid var(--warning-color);
   }

   /* Responsive Design */
   @media (max-width: 768px) {
      .card-body {
         padding: 1rem;
      }
      
      .btn-group {
         flex-direction: column;
         width: 100%;
      }
      
      .btn-group .btn {
         margin-bottom: 0.5rem;
      }
   }

   /* Print Styles */
   @media print {
      body {
         -webkit-print-color-adjust: exact;
      }
      
      .card {
         box-shadow: none;
         border: 1px solid #ddd;
      }
      
      .btn-group {
         display: none;
      }
   }

   /* Animation Classes */
   .fade-in {
      animation: fadeIn 0.5s ease-in;
   }

   @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
   }

   /* Custom Scrollbar */
   .table-responsive::-webkit-scrollbar {
      width: 8px;
      height: 8px;
   }

   .table-responsive::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 4px;
   }

   .table-responsive::-webkit-scrollbar-thumb {
      background: var(--primary-color);
      border-radius: 4px;
   }

   .table-responsive::-webkit-scrollbar-thumb:hover {
      background: #0056b3;
   }

   /* Loading Animation */
   .loading {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 3px solid rgba(255,255,255,.3);
      border-radius: 50%;
      border-top-color: #fff;
      animation: spin 1s ease-in-out infinite;
   }

   @keyframes spin {
      to { transform: rotate(360deg); }
   }
</style>

<div class="container-fluid">
   <div class="inner-dashboard-page">
      <?php $this->load->view('admin/layout/common/headerNew', ['title' => 'Billing Report Summary', 'breadcrumb' => ['Report' => '']]); ?>
      
      <!-- Enhanced Header Section -->
      <div class="row mb-4">
         <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
               <div class="page-header">
                  <h2 class="mb-0 text-primary">
                     <i class="fas fa-chart-line me-2"></i>Billing Report Summary
                  </h2>
                  <p class="text-muted mb-0">Comprehensive financial overview and analysis</p>
               </div>
               <div class="action-buttons">
                  <button class="btn btn-outline-primary me-2" onclick="reload_table(this)">
                     <i class="fas fa-sync-alt me-1"></i>Reload
                  </button>
                  <button class="btn btn-success" onclick="print_detail('pdetail')">
                     <i class="fas fa-print me-1"></i>Print Report
                  </button>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Main content -->
<section class="content-box">
   <div class="container-fluid">
      <div class="main-content-wrapper">
         <?php $this->load->view('admin/layout/common/sidebarNew'); ?>
         
         <div class="sidecontent-container">
            <div class="table-container">
               <!-- Enhanced Control Panel -->
               <div class="card shadow-sm mb-4" id="collapseExample">
                  <div class="card-header bg-gradient-primary text-white">
                     <h5 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>Report Controls
                     </h5>
                  </div>
                  <div class="card-body">
                     
                     <?php if (!empty($this->uri->segment(3))) { ?>
                        <!-- Enhanced Month Range Selector -->
                        <div class="row mb-4">
                           <div class="col-md-12">
                              <div class="card border-primary">
                                 <div class="card-header bg-light">
                                    <h6 class="mb-0 text-primary">
                                       <i class="fas fa-calendar-alt me-2"></i>Generate Multi-Month Report
                                    </h6>
                                 </div>
                                 <div class="card-body">
                                    <div class="row align-items-end">
                                       <div class="col-md-3">
                                          <label class="form-label fw-bold">Start Month:</label>
                                          <input type="month" id="start_month" class="form-control month-range-start">
                                       </div>
                                       <div class="col-md-3">
                                          <label class="form-label fw-bold">End Month:</label>
                                          <input type="month" id="end_month" class="form-control month-range-end">
                                       </div>
                                       <div class="col-md-3">
                                          <button id="generateReport" class="btn btn-primary w-100">
                                             <i class="fas fa-play me-1"></i>Generate Report
                                          </button>
                                       </div>
                                       <div class="col-md-3">
                                          <div id="reportMsg" class="text-muted small"></div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     <?php } ?>

                     <!-- Enhanced Store Selector -->
                     <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="form-label fw-bold text-primary">
                                 <i class="fas fa-store me-1"></i>Select Store
                              </label>
                              <select name="branch_id" id="branch_id" class="form-select select2-show-search" onchange="setBranchName()">
                                 <option value="">-- Select State/City/Store Name --</option>
                                 <?php foreach ($branch as $branchVal) { ?>
                                    <option value="<?php echo $branchVal->id; ?>" <?= ($this->uri->segment(3) == $branchVal->id) ? "selected" : '' ?>>
                                       <?php echo ucfirst($branchVal->state_name) . " / " . ucfirst($branchVal->city_name) . " / " . ucfirst($branchVal->branch_name); ?>
                                    </option>
                                 <?php } ?>
                              </select>
                           </div>
                        </div>

                        <div class="col-md-6">
                           <!-- Enhanced Month Navigation -->
                           <div class="card border-info">
                              <div class="card-header bg-light">
                                 <h6 class="mb-0 text-info">
                                    <i class="fas fa-calendar me-2"></i>Month Navigation
                                 </h6>
                              </div>
                              <div class="card-body">
                                 <?php
                                 $date = !empty($this->uri->segment(4)) ? $this->uri->segment(4) : date('Y-m');
                                 $branchId = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '0';
                                 ?>
                                 <input type="hidden" name="date" id="dateIs" value="<?php echo $date; ?>">
                                 
                                 <div class="row align-items-center">
                                    <div class="col-md-8">
                                       <div class="d-flex align-items-center justify-content-between">
                                          <a href="<?php echo base_url(); ?>report/billingReport/<?php echo $branchId; ?>/<?php echo date("Y-m", strtotime(date("Y-m", strtotime($date)) . " -1 month")) ?>" 
                                             class="btn btn-outline-info btn-sm">
                                             <i class="fas fa-chevron-left me-1"></i>Previous
                                          </a>
                                          <span class="badge bg-primary fs-6 px-3 py-2">
                                             <?php echo date("F Y", strtotime($date)); ?>
                                          </span>
                                          <a href="<?php echo base_url(); ?>report/billingReport/<?php echo $branchId; ?>/<?php echo date("Y-m", strtotime(date("Y-m", strtotime($date)) . " +1 month")) ?>" 
                                             class="btn btn-outline-info btn-sm">
                                             Next<i class="fas fa-chevron-right ms-1"></i>
                                          </a>
                                       </div>
                                    </div>
                                    <div class="col-md-4">
                                       <label class="form-label fw-bold">Quick Select:</label>
                                       <input type="month" name="month" id="monthField" class="form-control form-control-sm" 
                                          value="<?= date('Y-m', strtotime($date)) ?>">
                                    </div>
                                 </div>
                                 <input type="hidden" name="date" id="dateIs" value="<?php echo $date . "-" . '0'; ?>">
                              </div>
                           </div>
                        </div>
                     </div>

                  </div>
               </div>

               <?php if (!empty($this->uri->segment(3)) && !empty($this->uri->segment(4))) { ?>
                  <?php
                  $storeTotalAmount = 0;
                  $vendorTotalAmount = 0;
                  $branchStaffsum = 0;
                  $spentAmount = 0;
                  $spentAmounts = 0;
                  $totalreceivedAmount = 0;
                  $totalSaleSchoolAmount = 0;
                  $totalOtherExpenses = 0;
                  $totalCashViaScrap = 0;
                  $arrayData = [];
                  ?>

                  <!-- Enhanced Report Header -->
                  <div class="text-center mb-4">
                     <?php if (!empty($this->session->flashdata('branchname'))) { ?>
                        <div class="alert alert-info">
                           <h4 class="mb-0">
                              <i class="fas fa-building me-2"></i><?php echo $branchname; ?>
                           </h4>
                        </div>
                     <?php } ?>
                  </div>

                  <!-- Enhanced Report Table -->
                  <div class="card shadow">
                     <div class="card-header bg-gradient-success text-white">
                        <h5 class="mb-0">
                           <i class="fas fa-chart-bar me-2"></i>Financial Report Details
                        </h5>
                     </div>
                     <div class="card-body p-0">
                        <div class="table-responsive" id="pdetail">
                           <table id="example22" class="table table-hover mb-0">

                           <thead class="table-dark">
                              <tr class="text-center">
                                 <th class="bg-primary text-white" style="vertical-align: middle;">
                                    <a href="javascript:void(0)" id="salestoggles" class="text-white text-decoration-none">
                                       <i class="fas fa-shopping-cart me-1"></i>Sales
                                    </a>
                                 </th>
                                 <th class="bg-primary text-white" id="salesTotal" colspan="5"></th>
                              </tr>

                              <tr class="text-center sales_items bg-light">
                                 <th class="bg-success text-white" style="vertical-align: middle;" colspan="2">
                                    <a href="javascript:void(0)" id="salestogglesBranch" class="text-white text-decoration-none">
                                       <i class="fas fa-store me-1"></i>Branch POS Detail
                                    </a>
                                 </th>
                                 <th class="bg-success text-white" id="schooltotal" colspan="2"></th>
                              </tr>

                              <tr class="sales_items_branch table-secondary">
                                 <th class="fw-bold">S.No.</th>
                                 <th class="fw-bold">POS</th>
                                 <th class="fw-bold">Total Plate Serve</th>
                                 <th class="fw-bold" colspan="2">Total Generated /Received Amount</th>
                              </tr>

                              <?php

                              if (!empty($branchSchoolDetail)) {

                                 $totalreceivedAmount = 0;

                                 $totalSaleSchoolAmount = 0;

                                 $i = 1;

                                 $branch_pos_details = 0;

                                 foreach ($branchSchoolDetail as $branchSchool) {

                                    ?>

                                    <tr class="sales_items_branch">

                                       <td><?php echo $i++; ?></td>

                                       <td>

                                          <a href="<?php echo base_url("account/bill") . '/' . $branchSchool->school_id; ?>">

                                             <?php echo $branchSchool->school_name; ?></a>

                                       </td>

                                       <td>

                                          <?php echo $branchSchool->no_of_plate; ?>

                                       </td>

                                       <td>

                                          <?php

                                          if (empty($branchSchool->gst_percentage_value)) {

                                             echo $branchSchool->total_bill;

                                             echo " Rs";

                                          } else {

                                             $totalBill = round($branchSchool->total_bill, 2);

                                             $percentageVal = $branchSchool->gst_percentage_value;

                                             $getPercentageData = ($totalBill * $percentageVal / 100);

                                             $centeralPercent = round(($getPercentageData / 2), 2);

                                             $statePercent = round(($getPercentageData / 2), 2);

                                             $total = ($totalBill + $centeralPercent + $statePercent);

                                             echo $total;

                                          }

                                          ?>

                                          <?php

                                          $recivedAmountIs = school_payment_detail($branchSchool->id, $date);

                                          echo $recivedAmountIs;

                                          echo " Rs";

                                          $totalreceivedAmount = $totalreceivedAmount + $recivedAmountIs;

                                          $totalSaleSchoolAmount = ($totalSaleSchoolAmount + $branchSchool->total_bill);

                                          ?>

                                       </td>

                                    </tr>

                                 <?php } ?>

                                 <tr class="sales_items_branch">

                                    <td></td>

                                    <td class="text-bold">Total Received Amount From POS</td>

                                    <td>

                                       <?php echo $totalreceivedAmount;

                                       echo " Rs";

                                       $branch_pos_details = ($totalSaleSchoolAmount - $totalreceivedAmount);

                                       ?>

                                       <input type="hidden"
                                          value="<?php echo ($totalSaleSchoolAmount - $totalreceivedAmount); ?>"
                                          id="school_total">

                                    </td>

                                 </tr>

                              <?php } else { ?>

                                 <tr class="sales_items_branch">

                                    <td class="text-danger" style="vertical-align: middle;" colspan="4">No Data Found</td>

                                 </tr>

                              <?php } ?>

                              <tr class="text-center sales_items ">

                                 <th style="vertical-align: middle;"><a href="javascript:void(0)"
                                       id="salestogglesBranchCash">Branch Cash Via

                                       Scrap</a>

                                 </th>

                                 <th style="vertical-align: middle;" id="viatotal" colspan="4"></th>

                              </tr>

                              <tr class="sales_items_branch_scrap">

                                 <th>S.No.</th>

                                 <th>Branch Name</th>

                                 <th>Created Date</th>

                                 <th>Cash Via Scrap</th>

                              </tr>

                              <?php

                              $branch_cash_via_scrap = 0;

                              if (!empty($branchCashViaScrapDetail)) {

                                 $totalCashViaScrap = 0;

                                 $i = 1;

                                 foreach ($branchCashViaScrapDetail as $cashViaScrap) {

                                    ?>

                                    <tr class="sales_items_branch_scrap">

                                       <td><?php echo $i++; ?></td>

                                       <td>

                                          <a
                                             href="<?php echo base_url("cash-via-scrap") . "/" . $cashViaScrap->year . "-" . $cashViaScrap->month; ?>">

                                             <?php echo $cashViaScrap->branch_name; ?></a>

                                       </td>

                                       <td>

                                          <?php echo date('d-M Y', strtotime($cashViaScrap->created_date)); ?>

                                       </td>

                                       <td> <?php

                                       echo $cashViaScrap->scrap_cash;

                                       $totalCashViaScrap = $totalCashViaScrap + $cashViaScrap->scrap_cash;

                                       ?></td>

                                    </tr>

                                 <?php } ?>

                                 <tr class="sales_items_branch_scrap">

                                    <td></td>

                                    <td class="text-bold">Total Cash Via Scrap</td>

                                    <td>

                                    <td></td>

                                    <?php

                                    // echo $totalCashViaScrap;
                              
                                    // echo " Rs";
                              
                                    $branch_cash_via_scrap = $totalCashViaScrap;

                                    ?>

                                    <input type="hidden" value="<?php echo $totalCashViaScrap; ?>" id="via_total">

                                    </td>

                                 </tr>

                              <?php } else { ?>

                                 <tr class="sales_items_branch_scrap">

                                    <td class="text-danger" style=" vertical-align: middle;" colspan="4">No Data Found</td>

                                 </tr>

                              <?php } ?>

                              <input type="hidden"
                                 value="<?php echo ($totalreceivedAmount + $totalCashViaScrap + $totalSaleSchoolAmount); ?>"
                                 id="sales_total">

                              <tr class="" style="height: 66px;">

                                 <th style="vertical-align: middle;"><a href="javascript:void(0);"
                                       id="materialtoggles">Material & Staff cost

                                    </a>

                                 </th>

                                 <th style="vertical-align: middle;" id="meterialTotal" colspan="4"></th>

                              </tr>

                              <tr class="material_items ">

                                 <th style=" vertical-align: middle;"><a href="javascript:void(0);"
                                       id="materialtogglesCentral">Central Store

                                       Item Detail</a>

                                 </th>

                                 <th style="vertical-align: middle;" id="centotal" colspan="4"></th>

                              </tr>

                           </thead>

                           <tbody>

                              <tr class="cen_items material_items_central">

                                 <th>S.No.</th>

                                 <th>Sku/Product Name/Brand Name/Category Name</th>

                                 <th>Quantity</th>

                                 <th> Total Amount</th>

                              </tr>

                              <?php if (!empty($store_item_detail)) { ?>

                                 <?php

                                 $storeTotalAmount = 0;

                                 $i = 1;

                                 foreach ($store_item_detail as $storeDetail) {

                                    ?>

                                    <tr class="cen_items material_items_central">

                                       <td><?php echo $i++; ?></td>

                                       <td>
                                          <?php echo $storeDetail->sku . " / " . $storeDetail->product_name . " / " . $storeDetail->brand_name . " / " . $storeDetail->category_name; ?>

                                       </td>

                                       <td><?php echo $storeDetail->qty . " " . $storeDetail->unit; ?></td>

                                       <td><?php

                                       echo $storeDetail->price . " Rs";
                                       ;

                                       $storeTotalAmount = $storeTotalAmount + $storeDetail->price

                                          ?></td>

                                    </tr>

                                 <?php } ?>

                                 <tr class="cen_items material_items_central">

                                    <td></td>

                                    <td class="text-bold">

                                       Central Store Product Total Amount

                                    </td>

                                    <td><?php

                                    echo $storeTotalAmount . " Rs";
                                    ;

                                    ?>

                                       <input type="hidden" id="cen_total" value="<?php echo $storeTotalAmount; ?>">

                                    </td>

                                 </tr>

                              <?php } else { ?>

                                 <tr class="cen_items material_items_central">

                                    <td class="text-danger" style="" colspan="4">No
                                       Data Found</td>

                                 </tr>

                              <?php } ?>

                              <tr class="material_items">

                                 <th style=""><a href="javascript:void(0)"
                                       id="materialtogglesVendor"><b>Vendor Item</b></a>

                                 </th>

                                 <th style="" id="subtotal" colspan="4"></th>

                              </tr>

                              <tr class="vendor_items material_items_vendor">

                                 <th>S.No.</th>

                                 <th>Sku/Product Name/Brand Name/Category Name/Vendor Name </th>

                                 <th>Quantity</th>

                                 <th>Rate</th>

                                 <th>Price</th>

                              </tr>

                              <?php

                              $vendorTotalAmount = 0;

                              if (!empty($vendorItemDetail)) {

                                 $totalPriceCurrentStock = 0;

                                 $i = 1;

                                 foreach ($vendorItemDetail as $vendorDet) {

                                    $totalPriceCurrentStock = sprintf('%0.2f', $vendorDet['total_price']); //($vendorDet['pro_price']*$vendorDet['totalIssueQty']);
                           
                                    if ($totalPriceCurrentStock == 0) {

                                       $rowClass = "active-null";

                                    } else {

                                       $rowClass = "";

                                    }

                                    ?>

                                    <tr class="vendor_items material_items_vendor clickable parentRw <?php echo $rowClass; ?>"
                                       data-toggle="collapse" data-target="#group-of-rows-<?php echo $i; ?>"
                                       aria-expanded="false" aria-controls="group-of-rows-<?php echo $i; ?>">

                                       <td><?php echo $i; ?> &nbsp; <img src="<?php echo base_url('assets/open.png'); ?>"
                                             class="tab_open" width="15px"></td>

                                       <td><?php echo $vendorDet['productInfo']; ?></td>

                                       <td><?php echo $vendorDet['totalIssueQty'] . " " . $vendorDet['unit']; ?></td>

                                       <td><?php echo ''; ?></td>

                                       <td><?php

                                       echo $totalPriceCurrentStock . " Rs";

                                       $vendorTotalAmount = $vendorTotalAmount + $totalPriceCurrentStock

                                          ?></td>

                                    </tr>

                                 <tbody id="group-of-rows-<?php echo $i; ?>" class="collapse childtb">

                                    <?php

                                    if (isset($vendorDet['child']) && !empty($vendorDet['child'])) {

                                       $k = 1;

                                       foreach ($vendorDet['child'] as $vChild) {

                                          $childtotalPriceCurrentStock = sprintf('%0.2f', (sprintf('%0.2f', $vChild['pro_price']) * $vChild['totalIssueQty']));

                                          ?>

                                          <tr class="<?php echo $rowClass; ?>">

                                             <td><?php echo $i . '.' . $k; ?></td>

                                             <td><?php echo $vChild['productInfo']; ?></td>

                                             <td><?php echo $vChild['totalIssueQty'] . " " . $vChild['unit']; ?></td>

                                             <td><?php echo sprintf('%0.2f', $vChild['pro_price']) . '-/'; ?></td>

                                             <td><?php

                                             echo $childtotalPriceCurrentStock . " Rs";

                                             ?>

                                             </td>

                                          </tr>

                                          <?php

                                          $k++;

                                       }

                                    } else {

                                       ?>

                                       <tr>

                                          <td colspan="5">

                                             No data found

                                          </td>

                                       </tr>

                                    <?php }

                                    $i++; ?>

                                 </tbody>

                              <?php } ?>

                              <tr class=" vendor_items material_items_vendor">

                                 <td></td>

                                 <td></td>

                                 <td class="text-bold">Vendor Product Total Amount</td>

                                 <td></td>

                                 <td><?php

                                 echo $vendorTotalAmount . " Rs";
                                 ;

                                 ?>

                                    <input type="hidden" value="<?php echo $vendorTotalAmount; ?>" id="subtotal_amount">

                                 </td>

                              </tr>

                           <?php } else { ?>

                              <tr class=" vendor_items material_items_vendor">

                                 <td class="text-danger" style="" colspan="4"></td>

                              </tr>

                           <?php } ?>

                           <?php

                           $totalSale = ($totalSaleSchoolAmount - $totalreceivedAmount);

                           $issuePrice = isset($issuePrice) && !empty($issuePrice) ? $issuePrice : 0;

                           if ($totalSale != 0) {

                              $foodCost = ($issuePrice / $totalSale) * 100;

                           } else {

                              $foodCost = 0;

                           }

                           ?>

                           <tr class="material_items ">

                              <th style=""><a href="javascript:void(0)"
                                    id="materialtogglesConsuption"><b>Consumption Item Price</b></a></th>

                              <th style="" id="subtotal">

                                 <?php echo "Rs." . $vendorTotalAmount . ' /-'; ?>

                              </th>

                              <td></td>

                           </tr>

                           <tr class="vendor_items material_items_consuption">

                              <td>Food Cost:</td>

                              <td class="text-bold"><?php echo round($foodCost, 2) . " %"; ?></td>

                           </tr>

                           <tr class="vendor_items material_items_consuption">

                              <td>Opening Stock Price:</td>

                              <td class="text-bold">Sub Total: <?php echo "Rs." . $openingStockPrice . ' /-'; ?>

                              </td>

                           </tr>

                           <tr class="vendor_items material_items_consuption">

                              <td>Recieving Price:</td>

                              <td class="text-bold">Sub Total: <?php echo "Rs." . $recievePrice . ' /-'; ?></td>

                           </tr>

                           <tr class="vendor_items material_items_consuption">

                              <td>Recieving By Transfer Price:</td>

                              <td class="text-bold">Sub Total: <?php echo "Rs." . $receiveByTransfer . ' /-'; ?></td>

                           </tr>

                           <tr class="vendor_items material_items_consuption">

                              <td>Issue Item Price:</td>

                              <td class="text-bold">Sub Total: <?php echo "Rs." . $vendorTotalAmount . ' /-'; ?>

                              </td>

                           </tr>

                           <tr class="vendor_items material_items_consuption">

                              <td>Spoloied Item Price:</td>

                              <td class="text-bold">Sub Total: <?php echo "Rs." . $spoloiedPrice . ' /-'; ?></td>

                           </tr>

                           <tr class="vendor_items material_items_consuption">

                              <td>Return Item Price:</td>

                              <td class="text-bold"><?php echo "Rs." . $returnPrice . ' /-'; ?></td>

                           </tr>

                           <tr class="vendor_items material_items_consuption">

                              <td>Transfer Item Price:</td>

                              <td class="text-bold">Sub Total: <?php echo "Rs." . $transferPrice . ' /-'; ?></td>

                           </tr>

                           <tr class="vendor_items material_items_consuption">

                              <?php

                              $closingStockPrice = (($openingStockPrice + $recievePrice + $receiveByTransfer) - ($vendorTotalAmount + $spoloiedPrice + $returnPrice + $transferPrice))

                                 ?>

                              <td>Closing Stock Price:</td>

                              <td class="text-bold">Sub Total: <?php echo "Rs." . $closingStockPrice . ' /-'; ?>

                              </td>

                           </tr>

                           <tr class="material_items ">

                              <th style=""><a href="javascript:void(0)"
                                    id="materialtogglesStaff">Branch Staff Detail</a></th>

                              <th id="branchtotal" style="" colspan="4">Total
                                 Generated Salary</th>

                           </tr>

                           <tr class="branch_items material_items_staff">

                              <th>S.No.</th>

                              <th>Staff Name /Mobile /Monthly salary</th>

                              <th>No of Days Present</th>

                              <th>Salary</th>

                           </tr>

                           <?php

                           if (!empty($branchStaffDetail)) {

                              $branchStaffsum = 0;

                              $i = 1;

                              foreach ($branchStaffDetail as $branchStaff) {

                                 ?>

                                 <tr class="branch_items material_items_staff">

                                    <td><?php echo $i++; ?></td>

                                    <td>
                                       <?php echo $branchStaff->emp_name . " / " . $branchStaff->mobile . " / " . $branchStaff->monthly_salary; ?>

                                    </td>

                                    <td><?php echo $branchStaff->present_count; ?></td>

                                    <td><?php echo $branchStaff->salary_genrated . " Rs"; ?></td>

                                 </tr>

                                 <?php

                                 $branchStaffsum = $branchStaffsum + $branchStaff->salary_genrated;

                                 // echo " Rs";
                        
                              }

                              ?>

                              <tr class="branch_items material_items_staff">

                                 <td></td>

                                 <td></td>

                                 <td class="text-bold">Branch Staff Total Paid Salary</td>

                                 <td><?php echo $branchStaffsum; ?>

                                    <input type="hidden" value="<?php echo $branchStaffsum; ?>" id="total_salary">

                                 </td>

                              </tr>

                           <?php } else { ?>

                              <tr class="branch_items material_items_staff">

                                 <td class="text-danger" style="" colspan="5">No
                                    Data Found</td>

                              </tr>

                           <?php } ?>

                           <tr class="material_items ">

                              <th style=""><a href="javascript:void(0);"
                                    id="materialtogglesCashSpend">Cash Spend

                                    Detail </a>

                              </th>

                              <th id="cashtotal" style="" colspan="3">

                              </th>

                           </tr>

                           <tr class="cash_items material_items_cash_spend">

                              <th>S.No.</th>

                              <!-- <th>Issue Cash</th> -->

                              <th>Approval Spend Cash</th>

                              <!-- <th>Remaining Cash</th> -->

                           </tr>

                           <tr class="cash_items material_items_cash_spend">

                              <td>1</td>

                              <!-- <td><?php

                              $issueAmount = !empty($cashissueDeatil[0]->issueAmount) ? $cashissueDeatil[0]->issueAmount : 0;

                              echo $issueAmount . ' Rs';

                              ?></td> -->

                              <td><?php

                              $spentAmount = !empty($cashSpendDetail[0]->approve_amount) ? $cashSpendDetail[0]->approve_amount : 0;

                              echo $spentAmount . " Rs";

                              ?></td>

                              <?php

                              $spentAmounts = $issueAmount - $spentAmount;

                              //echo $spentAmounts;
                           
                              // echo ' Rs'
                           
                              ?>

                              <input type="hidden" value="<?php echo abs($spentAmount); ?>" id="total_cash">

                           </tr>

                           <tr class="cash_items material_items_cash_spend">

                              <td class="text-bold">Total Spend Cash </td>

                              <td><?php echo $spentAmount;

                              echo ' Rs';

                              ?>

                                 <?php

                                 $totalLeftSpentsAmount = abs($spentAmounts);

                                 ?>

                                 <input type="hidden" value="<?php echo $totalLeftSpentsAmount; ?>">

                              </td>

                           </tr>

                           <tr class="text-center material_items ">

                              <th style="vertical-align: middle;"><a href="javascript:void(0);"
                                    id="materialtogglesOtherExp">Branch Other

                                    Expenses</a>

                              </th>

                              <th style="vertical-align: middle;" id="othertotal" colspan="3">

                              </th>

                           </tr>

                           <tr class="other_items material_items_other_exp">

                              <th>S.No.</th>

                              <th>Branch Name</th>

                              <th>Created Date</th>

                              <th>Other Expenses</th>

                           </tr>

                           <?php

                           if (!empty($branchOtherExpensesDetail)) {

                              $totalOtherExpenses = 0;

                              $i = 1;

                              foreach ($branchOtherExpensesDetail as $otherExpenses) {

                                 ?>

                                 <tr class="other_items material_items_other_exp">

                                    <td><?php echo $i++; ?></td>

                                    <td>

                                       <a
                                          href="<?php echo base_url("other-expences") . "/" . $otherExpenses->year . "-" . $otherExpenses->month; ?>"><?php echo $otherExpenses->branch_name; ?></a>

                                    </td>

                                    <td>

                                       <?php echo date('d-M Y', strtotime($otherExpenses->created_date)); ?>

                                    </td>

                                    <td> <?php

                                    echo $otherExpenses->expenses;

                                    $totalOtherExpenses = $totalOtherExpenses + $otherExpenses->expenses;

                                    ?></td>

                                 </tr>

                              <?php } ?>

                              <tr class="other_items material_items_other_exp">

                                 <td></td>

                                 <td class="text-bold">Total Other Expenses</td>

                                 <td></td>

                                 <td>

                                    <?php echo $totalOtherExpenses;

                                    echo " Rs";

                                    ?>

                                    <input type="hidden" value="<?php echo $totalOtherExpenses; ?>" id="other_total">

                                 </td>

                              </tr>

                           <?php } else { ?>

                              <tr class="other_items material_items_other_exp">

                                 <td class="text-danger" style="vertical-align: middle;" colspan="4">No Data Found</td>

                              </tr>

                           <?php } ?>

                           <?php

                           $meterialTotal = ($storeTotalAmount + $vendorTotalAmount + $branchStaffsum + $totalLeftSpentsAmount + $totalOtherExpenses);

                           ?>

                           <input type="hidden" id="meterial_totals" value="<?php echo $meterialTotal; ?>">

                           <tr class="" style="height: 66px;">

                              <th style=" vertical-align: middle;"><a href="javascript:void(0);"
                                    id="prtoggles">Profit/Loss</a></th>

                              <th style="vertical-align: middle;" id="proloss" colspan="3">

                              </th>

                           </tr>

                           <tr class="pro_items">

                              <td colspan="2"><b class="text-success">(Total Sale Amount From POS + Total Cash

                                    Via Scrap)<br>-(Central Store Product Total Amount + Vendor Product Total

                                    Amount<br> + Branch Staff Total Paid Salary + Total Spend Cash +Total Other

                                    Expenses)</b>

                              </td>

                              <td>
                                 <?php echo "(" . $totalSaleSchoolAmount . "+" . $totalCashViaScrap . ")-(" . $storeTotalAmount . "+" . $vendorTotalAmount . "+" . $branchStaffsum . "+" . $spentAmount . "+" . "$totalOtherExpenses" . ")"; ?>

                              </td>

                              <td>

                                 <?php

                                 $sumTotal = $totalSaleSchoolAmount + $totalCashViaScrap;

                                 // echo $sumTotal;
                              
                                 $sumTotslOther = $storeTotalAmount + $vendorTotalAmount + $branchStaffsum + $totalLeftSpentsAmount + $totalOtherExpenses;

                                 // echo $sumTotslOther;
                              
                                 $Total = $sumTotal - $sumTotslOther;

                                 echo $Total;

                                 // ($totalSaleSchoolAmount + $totalOtherExpenses ) - ($storeTotalAmount + $vendorTotalAmount + $branchStaffsum + $spentAmounts + $totalCashViaScrap);
                              
                                 ?>

                                 Rs

                                 <input type="hidden" id="pro_loss" value="<?php echo $Total; ?>">

                              </td>

                           </tr>

                           </tbody>

                        </table>

                     </div>

                        </div>
                     </div>
                  </div>

                  <!-- Enhanced Action Buttons -->
                  <div class="d-flex justify-content-end mt-3 mb-4">
                     <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="exportToExcel()">
                           <i class="fas fa-file-excel me-1"></i>Export Excel
                        </button>
                        <button type="button" class="btn btn-outline-info" onclick="exportToPDF()">
                           <i class="fas fa-file-pdf me-1"></i>Export PDF
                        </button>
                        <button type="button" class="btn btn-success" onclick="print_detail('pdetail')">
                           <i class="fas fa-print me-1"></i>Print Report
                        </button>
                     </div>
                  </div>

                     <?php

                     //  echo "<pre>";
                  
                     // print_r($arrayData);
                  
                     // echo "</pre>";
                  
                     ?>

                     <!-- /.col -->

                  </div>

                  <!-- /.row -->

               <?php } ?>

            </div>

            <div class="footer-box mt-5">

               <span>© 2025 PGTS All rights reserved.</span>

            </div>

         </div>

      </div>

   </div>

   <!-- /.row -->

</section>

<!-- /.content -->

<script>

   $(document).on('click', '#generateReport', function () {

      let start_month = $('#start_month').val();

      let end_month = $('#end_month').val();

      if (start_month == '' || end_month == '') {

         alertMsg('Please select Month range.', 'warning', false);

         return false;

      }

      let branchId = $('#branch_id').val();

      var months = getMonthsBetween(start_month, end_month);

      $('#generateReport').html('<span class="glyphicon glyphicon-refresh glyphicon-refresh-animate"></span> Loading...').prop('disabled', true);

      $('#reportMsg').html('<span class="text-danger">*</span>Please wait - this might take a few minutes.');

      processMonthsSequentially(months, branchId, 0);

   });

   function processMonthsSequentially(months, branchId) {

      let index = 0;

      function processNextMonth() {

         if (index >= months.length) {

            $('#generateReport').html('Generate Report').removeAttr('disabled');

            $('#reportMsg').html('');

            let url = "<?= base_url('AddStaff/generateReport') ?>/" + branchId;

            location.href = url;

            console.log('All months processed');

            return;

         }

         let currentMonth = months[index];

         console.log('Processing month:', currentMonth);

         generateReport(currentMonth, branchId, index, function () {

            index++;

            processNextMonth(); // Process next month after current one completes

         });

      }

      processNextMonth(); // Start processing

   }

   function generateReport(month, branchId, index, callback) {

      var url = "<?= base_url('report/billingReport/') ?>" + branchId + '/' + month;

      $.ajax({

         url: url,

         data: {

            'index': index

         },

         type: "GET",

         dataType: "json",

         success: function (res) {

            if (res.msg) {

               alertMsg(res.msg, 'error', false);

            }

            if (callback) callback();

         },

         error: function (xhr, status, error) {

            console.log('Error for month', month, ':', error);

            if (callback) callback(); // Continue to next month even if there's an error

         }

      });

   }

   function getMonthsBetween(startMonth, endMonth) {

      const start = new Date(startMonth + '-01');

      const end = new Date(endMonth + '-01');

      const months = [];

      let current = new Date(start);

      while (current <= end) {

         const year = current.getFullYear();

         const month = String(current.getMonth() + 1).padStart(2, '0');

         months.push(`${year}-${month}`);

         current.setMonth(current.getMonth() + 1);

      }

      return months;

   }

   $(document).on('change', '#monthField', function () {

      var value = $(this).val();

      var branch_id = $('#branch_id').val();

      location.href = "<?= base_url('report/billingReport') ?>/" + branch_id + "/" + value;

   });

   $('.sales_items_branch,.sales_items_branch,.sales_items_branch_scrap,.material_items_central,.material_items_vendor,.material_items_consuption,.material_items_other_exp,.material_items_staff,.material_items_cash_spend').hide();
   // $(document).ready(function () {

   //    $(".sales_items,.material_items,.pro_items,.sales_items_branch,.sales_items_branch_scrap,.material_items_central,.material_items_vendor,.material_items_staff,.material_items_cash_spend,.material_items_other_exp,.material_items_consuption")
   //       .hide();

   //    $("#salestoggles").click(function () {
   //       $(".sales_items").slideToggle();
   //    });

   //    $("#materialtoggles").click(function () {
   //       $(".material_items").slideToggle();
   //    });

   //    $("#prtoggles").click(function () {
   //       $(".pro_items").slideToggle();
   //    });

      $("#salestogglesBranch").click(function () {
        $(".sales_items_branch").toggle(300);
       });

       $("#salestogglesBranchCash").click(function () {
          $(".sales_items_branch_scrap").slideToggle();
       });

   //    $("#materialtogglesCentral").click(function () {
   //       $(".material_items_central").slideToggle();
   //    });

   //    $("#materialtogglesVendor").click(function () {
   //       $(".material_items_vendor").slideToggle();
   //    });

   //    $("#materialtogglesStaff").click(function () {
   //       $(".material_items_staff").slideToggle();
   //    });

   //    $("#materialtogglesCashSpend").click(function () {
   //       $(".material_items_cash_spend").slideToggle();
   //    });

   //    $("#materialtogglesOtherExp").click(function () {
   //       $(".material_items_other_exp").slideToggle();
   //    });

   //    $("#materialtogglesConsuption").click(function () {
   //       $(".material_items_consuption").slideToggle();
   //    });

   // });

   //-------------Added for slide by vp dixit--------------

   $(document).ready(function () {

      //    $(".vendor_items, .branch_items, .cash_items, .school_items, .other_items, .via_items, .pro_items, .cen_items").hide();

      //    $(".toggles").click(function(){

      //      $(".vendor_items").slideToggle();

      //   });

      //    $(".btoggles").click(function(){

      //      $(".branch_items").slideToggle();

      //   });

      //    $("#ctoggles").click(function(){

      //      $(".cash_items").slideToggle();

      //   });

      //    $("#stoggles").click(function(){

      //      $(".school_items").slideToggle();

      //   });

      //    $("#otoggles").click(function(){

      //      $(".other_items").slideToggle();

      //   });

      //    $("#vtoggles").click(function(){

      //      $(".via_items").slideToggle();

      //   });

      //    $("#prtoggles").click(function(){

      //      $(".pro_items").slideToggle();

      //   });

      //    $("#cetoggles").click(function(){

      //      $(".cen_items").slideToggle();

      //   });

   });

   //-------------/Added for slide by vp dixit--------------

</script>

<script>

   $(document).ready(function () {

      var subtotal = $("#subtotal_amount").val();

      var branchtotal = $("#total_salary").val();

      var cashtotal = $("#total_cash").val();

      var totalschool = $("#school_total").val();

      var othertotal = $("#other_total").val();

      var viatotal = $("#via_total").val();

      var proloss = $("#pro_loss").val();

      var centotal = $("#cen_total").val();

      var salesTotal = $("#sales_total").val();

      var meterialTotal = $("#meterial_totals").val();

      if (!subtotal) {

         subtotal = 0;

      }

      if (!branchtotal) {

         branchtotal = 0;

      }

      if (!cashtotal) {

         cashtotal = 0;

      }

      if (!totalschool) {

         totalschool = 0;

      }

      if (!othertotal) {

         othertotal = 0;

      }

      if (!viatotal) {

         viatotal = 0;

      }

      if (!proloss) {

         proloss = 0;

      }

      if (!centotal) {

         centotal = 0;

      }

      if (!salesTotal) {

         salesTotal = 0;

      }

      if (!meterialTotal) {

         meterialTotal = 0;

      }

      $("#subtotal").html('Sub Total : Rs. ' + subtotal + '/-');

      $("#branchtotal").html('Sub Total : Rs. ' + branchtotal + '/-');

      $("#cashtotal").html('Sub Total : Rs. ' + cashtotal + '/-');

      $("#schooltotal").html('Sub Total : Rs. ' + totalschool + '/-');

      $("#othertotal").html('Sub Total : Rs. ' + othertotal + '/-');

      $("#viatotal").html('Sub Total : Rs. ' + viatotal + '/-');

      $("#proloss").html('Total : Rs. ' + proloss + '/-');

      $("#centotal").html('Sub Total : Rs. ' + centotal + '/-');

      $("#salesTotal").html('Sub Total : Rs. ' + salesTotal + '/-');

      $("#meterialTotal").html('Sub Total : Rs. ' + meterialTotal + '/-');

   });

</script>

<script>

   var controllerListUrl = '';

   $(function () {

      $('#example22').DataTable({

         'paging': false,

         'lengthChange': false,

         'searching': false,

         'ordering': false,

         'info': false,

         'autoWidth': false,

         dom: 'Bfrtip',

         buttons: [

            'copy', 'csv', 'excel', 'pdf', 'print'

         ]

      })

   })

   function setBranchName() {

      var id = $("#branch_id").val();

      var dateIs = $("#dateIs").val();

      if (id != '') {

         url = "<?php echo site_url() ?>report/billingReport/" + id + "/" + dateIs;

      } else {

         url = "<?php echo site_url() ?>report/billingReport/0/" + dateIs;

      }

      window.location.replace(url);

   }

</script>

<script>

   function print_detail(divName) {
      var printContents = document.getElementById(divName).innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
      window.print();
      document.body.innerHTML = originalContents;
   }

   // Enhanced Export Functions
   function exportToExcel() {
      const table = document.getElementById('example22');
      const wb = XLSX.utils.table_to_book(table, {sheet: "Billing Report"});
      XLSX.writeFile(wb, 'billing_report_' + new Date().toISOString().split('T')[0] + '.xlsx');
   }

   function exportToPDF() {
      const element = document.getElementById('pdetail');
      html2pdf()
         .from(element)
         .save('billing_report_' + new Date().toISOString().split('T')[0] + '.pdf');
   }

   // Enhanced Loading States
   function showLoading(button) {
      button.innerHTML = '<span class="loading"></span> Loading...';
      button.disabled = true;
   }

   function hideLoading(button, originalText) {
      button.innerHTML = originalText;
      button.disabled = false;
   }

   // Enhanced Alert Function
   function showAlert(message, type = 'info') {
      const alertDiv = document.createElement('div');
      alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
      alertDiv.innerHTML = `
         ${message}
         <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      `;
      document.querySelector('.container-fluid').insertBefore(alertDiv, document.querySelector('.container-fluid').firstChild);
      
      setTimeout(() => {
         alertDiv.remove();
      }, 5000);
   }

</script>