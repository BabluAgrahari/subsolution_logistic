<?php

namespace App\Exports;

use App\Models\TrackB2BShipment;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;
use App\Models\B2BShipment;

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

        $query = B2BShipment::with('user', 'Pickup');
        if (!empty($retailer_id)) {
            $retailer_id =  $request->retailer_id;
            $query->where('retailer_id', $retailer_id);
        }
        $query->whereIn('_id', $request->shipment_ids);
        $records = $query->orderBy('created', 'DESC')->get();

        $result = [];
        if (!$records->isEmpty()) {
            foreach ($records as $record) {
                // pr($record->toArray());
                $total_weight = !empty($record->all_charges['weight_charge']['weight']) ? $record->all_charges['weight_charge']['weight'] : ($record->all_charges['total_weight'] ?? '0');
                $weight_chages = !empty($record->all_charges['weight_charge']['amount']) ? $record->all_charges['weight_charge']['amount'] : ($record->all_charges['weight_charge'] ?? '0');
                $total_amount = !empty($record->all_charges['total_charges']) ? $record->all_charges['total_charges'] : ($record->all_charges['grand_total'] ?? '0');
                $result[] = [
                    'master_waybill_no'      => $record->master_waybill ?? '',
                    'consigor_name'          => $record->user->full_name ?? '',
                    'consignee_name'         => $record->delivery['name'] ?? '',
                    'outlet'                 => $record->user->outlet_name ?? '',
                    'awb'                    => $record->awb ?? '',
                    'lrn'                    => $record->lrn ?? '',
                    'ref_no'                 => $record->ref_no ?? '',
                    'booking_date'           => $record->dFormat($record->created),
                    'pickupdate'             => $record->eventdate ?? '',
                    'delivery_date'          => $record->eventtime ?? '',
                    'origin_center'          => $record->pickup['city'] ?? '',
                    'destination_center'     => $record->delivery['city'] ?? '',
                    'origin_city'            => $record->delivery['city'] ?? '',
                    'destination_city'       => $record->pickup['city'] ?? '',
                    'destination_pincode'    => $record->delivery['pincode'] ?? '',
                    'billing_type'           => $record->origin_center ?? '',
                    'product_type'           => $record->origin_center ?? '',
                    'product_name'           => $record->origin_center ?? '',
                    'product_value'          => $record->origin_center ?? '0',
                    'cod_amount'             => $record->cod_amount ?? '0',
                    'status'                 => $record->status ?? '',
                    'rate'                   => $record->origin_center ?? '0',
                    'billed_weight'          => $total_weight,
                    'freight_charge'         => $weight_chages,
                    'fsc_charge'             => $record->all_charges['fsc_charge'] ?? '0',
                    'forward_freight'        => $record->origin_center ?? '0',
                    'rto_freight'            => $record->origin_center ?? '0',
                    'total_freight'          => $total_weight,
                    'rov_insurance'          => $record->origin_center ?? '0',
                    'cod_charges'            => $record->origin_center ?? '0',
                    'waybill_charges'        => $record->origin_center ?? '0',
                    'fm_cost'                => $record->all_charges['first_mile_charges'] ?? '0',
                    'lm_cost'                => $record->origin_center ?? '0',
                    'green_tax'              => $record->origin_center ?? '0',
                    'additional_charge'      => $record->origin_center ?? '0',
                    'appointment_charge'     => $record->origin_center ?? '0',
                    'handling_charge'        => $record->all_charges['handling_charges'] ?? '0',
                    'sunday_charge'          => $record->origin_center ?? '0',
                    'additional_machinery_charges' => $record->origin_center ?? '0',
                    'additional_manpower_charges'  => $record->origin_center ?? '0',
                    'adhoc_vehicle_charges'  => $record->origin_center ?? '0',
                    'mathali_union_charges'  => $record->origin_center ?? '0',
                    'special_area_charges'   => $record->origin_center ?? '0',
                    're_attampt_charge'      => $record->origin_center ?? '0',
                    'pod_charge'             => $record->origin_center ?? '0',
                    'csd_charge'             => $record->origin_center ?? '0',
                    'oda_charges'            => $record->all_charges['oda_charges']['amount'] ?? $record['oda_charges'],
                    'destination_oda'        => $record->origin_center ?? '0',
                    'fuel_charge'            => '0',
                    'demurrage_charge'       => '0',
                    'sub_total'              => $record->all_charges['sub_total'] ?? '0',
                    'discount'               => '0',
                    'igst'                   => '0',
                    'cgst'                   => '0',
                    'sgst'                   => '0',
                    'gst'                    => $record->all_charges['gst_amount'] ?? '0',
                    'total_amount'           => $total_amount,
                ];
            }
        }
        return $result;
    }

    public function headings(): array
    {
        return [
            'Master Waybill',
            'consigor_name',
            'consignee_name',
            'Outlet',
            'AWB',
            'Lr NO',
            'Ref No',
            'Booking Date',
            'Pickup Date',
            'Delivery Date',
            'Origin Center',
            'Destination Center',
            'Origin City',
            'Destination City',
            'Destination Pincode',
            'Billing Type',
            'Product Type',
            'Product Name',
            'Product Value',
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
            'Waybil Charges',
            'FM Cost',
            'LM Cost',
            'Green Tax',
            'Additional Charge',
            'Appointment Charge',
            'Handling Charge',
            'Sunday Charge',
            'Additional Machinery Charges',
            'Additional Manpower Charges',
            'Adhoc Vehicle Charges',
            'Mathali Union Charges',
            'Special Area Charges',
            'Re-Attampt Charge',
            'POD Charge',
            'CSD Charge',
            'ODA Charge',
            'Destination ODA',
            'Fuel Charge',
            'Demurrage Charge',
            'Sub Total',
            'Discount',
            'IGST',
            'CGST',
            'SGST',
            'GST',
            'Total Amount',
        ];
    }
}
