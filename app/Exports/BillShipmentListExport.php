<?php

namespace App\Exports;

use App\Models\TrackB2BShipment;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;
use App\Models\Shipment;

class BillShipmentListExport implements FromArray, WithHeadings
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

        $outlet_id = $request->outlet_id;
        $query = Shipment::userAccess()->whereNotIn('status', ['fail', 'failed', 'cancelled'])->whereNotNull('awb')->where('outlet_id', $outlet_id);
        if ($request->type == 'generated') {
            $query->whereNotNull('bill_generated');
        } else {
            $query->whereNull('bill_generated');
        }
        if (!empty($request->status))
            $query->where('status', strtoupper($request->status));

        $records = $query->dateRange($request->date_range??'')->orderBy('created', 'DESC')->get();

        $result = [];
        if (!$records->isEmpty()) {
            foreach ($records as $record) {

                $deliveryWeight = $record->track_response['data']['wbns'][0]['charged_weight'] ?? 0;
                $totalDelPer = 0;
                if (!empty($record->track_response)) {
                    $deliveryCharges = $record->track_response['data']['wbns'][0]['freight_charges'] ?? 0;
                    $chargePer = getPerValue(10, $deliveryCharges);
                    $totalDelPer = number_format($deliveryCharges + $chargePer, 2, '.', '');
                }
                $result[] = [
                    'ref_no'            => $record->ref_no ?? '',
                    'awb'               => $record->awb ?? '',
                    'lrn'               => $record->lrn ?? '',
                    'product'           => $record->product_description ?? $record->remarks,
                    'booking_date'      => $record->dFormat($record->created),
                    'customer'          => $record->delivery['name'] ?? '',
                    'customer_phone'    => $record->delivery['phone'] ?? '',
                    'delivery_date'     => $record->dFormat(strtotime($record->exp_del_date)),
                   // 'payment_mode'      => $record->payment_mode,
                    'client_weight'     => $record->final_weight > $record->minimum_weight ? $record->final_weight : $record->minimum_weight,
                    'client_charges'    => $record->total_charges,
                    'courier_weight'    => $deliveryWeight,
                    'courier_charges'   => $totalDelPer,
                    'courier'           => $record->courier ? ucwords(str_replace('_', ' ', $record->courier)) : '',
                    'status'            => ucwords(str_replace('_', ' ', $record->status))
                ];
            }
        }
        return $result;
    }

    public function headings(): array
    {
        return [
            'Ref No',
            'Docketno/AWB',
            'LRN No',
            'Product',
            'Booking Date',
            'Customer',
            'Customer Phone',
            'Delivery Date',
            //'Payment Mode',
            'Client Weight(KG)',
            "Client Charges",
            'Courier Weight(KG)',
            "Courier Charges",
            'Courier',
            'Status'
        ];
    }
}
