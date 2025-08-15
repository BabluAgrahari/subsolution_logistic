<?php

namespace App\Exports;

use App\Models\TrackB2BShipment;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;
use App\Models\Shipment;

class ShipmentExport implements FromArray, WithHeadings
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


        $query = Shipment::query()->with(['Pickup', 'outlet']);

        if (!empty($request->status) && $request->status == 'ofd') {
            $query->where('courier_status', 'dispatched');
        } elseif (!empty($request->status) && $request->status == 'shipped') {
            $query->where('status', $request->status)->where('courier_status', '!=', 'dispatched');
        } elseif (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->d_date)) {
            $startdate = strtotime(trim($request->d_date) . " 00:00:00");
            $enddate   = strtotime(trim($request->d_date) . " 23:59:59");
            $startDateTime = date('Y-m-d\TH:i:s', $startdate);
            $endDateTime = date('Y-m-d\TH:i:s', $enddate);
            $query->whereBetween('exp_del_date', [$startDateTime, $endDateTime])->where('status', 'delivered');
        } else {
            if (!empty($request->date_range)) {
                list($startdate, $enddate) = explode('-', $request->date_range);
                $startdate = strtotime(trim($startdate) . " 00:00:00");
                $enddate   = strtotime(trim($enddate) . " 23:59:59");
                $query->whereBetween('created', [$startdate, $enddate]);
            }
        }
        $records = $query->userAccess()->orderBy('created', 'DESC')->get();

        $result = [];
        if (!$records->isEmpty()) {
            foreach ($records as $record) {

                $result[] = [
                    'ref_no'            => $record->ref_no ?? '',
                    'awb'               => $record->awb ?? '',
                    'lrn'               => $record->lrn ?? '',
                    'product'           => $record->product_description ?? $record->remarks,
                    'booking_date'      => $record->dFormat($record->created),
                    'customer'          => $record->delivery['name'] ?? '',
                    'customer_phone'    => $record->delivery['phone'] ?? '',
                    'delivery_date'     => $record->dFormat(strtotime($record->exp_del_date)),
                    'payment_mode'      => $record->payment_mode,
                    'cod_amount'        => $record->cod_amount ?? '0',
                    'weight'            => $record->final_weight > $record->minimum_weight ? $record->final_weight : $record->minimum_weight,
                    'shipment_charges'  => number_format($record->total_charges, 2),
                    'courier'           => $record->courier ? ucwords(str_replace('_', ' ', $record->courier)) : '',
                    'status'            => ucwords(str_replace('_', ' ', $record->courier_status)),
                    'remarks'           => $record->message,
                    'drop_pincode'      => $record->delivery['pincode'] ?? '',
                    'drop_city'         => $record->delivery['city'] ?? '',
                    'drop_state'        => $record->delivery['state'] ?? '',
                    'drop_address'      => $record->delivery['address'] ?? '',
                ];
            }
        }
        // pr($result);
        return $result;
    }

    public function headings(): array
    {
        return [
            'Ref No',
            'AWB',
            'LRN No',
            'Product',
            'Booking Date',
            'Customer',
            'Customer Phone',
            'Delivery Date',
            'Payment Mode',
            'COD Amount',
            'Weight',
            "Shipment Charge",
            'Courier',
            'Status',
            'Remakrs',
            'Drop Pincode',
            'Drop City',
            'Drop State',
            'Drop Address'
        ];
    }
}
