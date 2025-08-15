<?php

namespace App\Exports;

use App\Models\TrackB2BShipment;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;
use App\Models\Shipment;

class BillShipmentExport implements FromArray, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        // parent::__construct();
        $this->request = $request;
    }

    public function array(): array
    {
        $request = (object)$this->request;

        $query = Shipment::with('user', 'Pickup');
        if (!empty($retailer_id)) {
            $retailer_id =  $request->retailer_id;
            $query->where('retailer_id', $retailer_id);
        }
        $query->whereIn('_id', $request->shipment_ids??array());
        $records = $query->userAccess()->orderBy('created', 'DESC')->get();

        $result = [];
        if (!$records->isEmpty()) {
            foreach ($records as $record) {
                // pr($record->toArray());
                $total_weight = !empty($record->all_charges['weight_charge']['weight']) ? $record->all_charges['weight_charge']['weight'] : ($record->all_charges['total_weight'] ?? '0');
                $weight_chages = !empty($record->all_charges['weight_charge']['amount']) ? $record->all_charges['weight_charge']['amount'] : ($record->all_charges['weight_charge'] ?? '0');
                $total_amount = !empty($record->all_charges['total_charges']) ? $record->all_charges['total_charges'] : ($record->all_charges['grand_total'] ?? '0');
                $result[] = [
                    'master_waybill_no'            => $record->master_waybill ?? '',
                    'consigor_name'                => $record->user->full_name ?? '',
                    'consignee_name'               => $record->delivery['name'] ?? '',
                    'outlet'                       => $record->user->outlet_name ?? '',
                    'awb'                          => $record->awb ?? '',
                    'lrn'                          => $record->lrn ?? '',
                    'ref_no'                       => $record->ref_no ?? '',
                    'booking_date'                 => $record->dFormat($record->created),
                    'pickupdate'                   => $record->eventdate ?? '',
                    'delivery_date'                => !empty($record->exp_del_date) ? date('d M, Y', strtotime($record->exp_del_date)) : '',
                    // 'destination_center'           => $record->delivery['city'] ?? '',
                    'destination_city'             => $record->delivery['city'] ?? '',
                    'destination_pincode'          => $record->delivery['pincode'] ?? '',
                    'destination_zone'             => '', //$record->delivery['area'] ?? '',
                    // 'origin_center'                => $record->pickup['city'] ?? '',
                    'origin_city'                  => $record->pickup['city'] ?? '',
                    'origin_pincode'               => $record->pickup['pincode'] ?? '',
                    'origin_zone'                  => '', //$record->pickup['area_name'] ?? '',
                    // 'billing_type'                 => '',
                    // 'product_type'                 => '',
                    'product_name'                 => $record->product_description ?? '',
                    'product_value'                => $record->invoices[0]['amount'] ?? '0',
                    'pod_links'                    => $record->pod_url ?? '',
                    'cod_amount'                   => $record->cod_amount ?? '0',
                    'status'                       => $record->status ?? '',
                    'rate'                         => '0',
                    'billed_weight'                => $total_weight,
                    'freight_charge'               => $weight_chages,
                    'fsc_charge'                   => $record->all_charges['fsc_charge'] ?? '0',
                    'forward_freight'              => '0',
                    'rto_freight'                  => '0',
                    'total_freight'                => $total_weight,
                    'rov_insurance'                => '0',
                    'cod_charges'                  => $record->all_charges['cod_charge'] ?? '0',
                    'docket_charges'               => $record->all_charges['docket_charge'] ?? '0',
                    // 'waybill_charges'              => $record->origin_center ?? '0',
                    'fm_cost'                      => $record->all_charges['first_mile_charges'] ?? '0',
                    'lm_cost'                      => '0',
                    'green_tax'                    => '0',
                    // 'additional_charge'            => '0',
                    'appointment_charge'           => '0',
                    'handling_charge'              => $record->all_charges['handling_charges'] ?? '0',
                    'sunday_charge'                => '0',
                    // 'additional_machinery_charges' => '0',
                    // 'additional_manpower_charges'  => '0',
                    // 'adhoc_vehicle_charges'        => '0',
                    // 'mathali_union_charges'        => '0',
                    'special_area_charges'         => '0',
                    're_attampt_charge'            => '0',
                    'pod_charge'                   => '0',
                    'csd_charge'                   => '0',
                    'oda_charges'                  => $record->all_charges['oda_charges']['amount'] ?? $record['oda_charges'],
                    // 'destination_oda'              => '0',
                    'demurrage_charge'             => '0',
                    'sub_total'                    => $record->all_charges['sub_total'] ?? '0',
                    // 'discount'                     => '0',
                    'igst'                         => '0',
                    'cgst'                         => '0',
                    'sgst'                         => '0',
                    'gst'                          => $record->all_charges['gst_amount'] ?? '0',
                    'total_amount'                 => $total_amount,
                ];
            }
        }
        return $result;
    }

    public function headings(): array
    {
        return [
            'Master Waybill',
            'Consignor Name',
            'Consignee Name',
            'Outlet',
            'AWB',
            'Lr No',
            'Ref No',
            'Booking Date',
            'Pickup Date',
            'Delivery Date',
            // 'Destination Center',
            'Destination City',
            'Destination Pincode',
            'Destination Zone',
            // 'Origin Center',
            'Origin City',
            'Origin Pincode',
            'Origin Zone',
            // 'Billing Type',
            // 'Product Type',
            'Product Name',
            'Product Value',
            'POD Links',
            'COD Amount',
            'Status',
            'Rate',
            'Billed Weight',
            'Freight Charge',
            'FSC Charge',
            'Forward Freight',
            'RTO Freight',
            'Total Freight',
            'Rov Insurance',
            'COD Charges',
            // 'Waybil Charges',
            'FM Cost',
            'LM Cost',
            'Green Tax',
            // 'Additional Charge',
            'Appointment Charge',
            'Handling Charge',
            'Sunday Charge',
            // 'Additional Machinery Charges',
            // 'Additional Manpower Charges',
            // 'Adhoc Vehicle Charges',
            // 'Mathali Union Charges',
            'Special Area Charges',
            'Re-Attampt Charge',
            'POD Charge',
            'CSD Charge',
            'ODA Charge',
            // 'Destination ODA',
            'Demurrage Charge',
            'Sub Total',
            // 'Discount',
            'IGST',
            'CGST',
            'SGST',
            'GST',
            'Total Amount',
        ];
    }
}
