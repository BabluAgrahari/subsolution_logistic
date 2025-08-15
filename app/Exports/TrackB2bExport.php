<?php

namespace App\Exports;

use App\Models\TrackB2BShipment;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;

class TrackB2bExport implements FromArray, WithHeadings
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

        $query = TrackB2BShipment::with('User');

        if (Auth::user()->role == 'retailer') {
            $query->where('retailer_id', Auth::user()->_id);
        } elseif (!empty($request->retailer_id)) {
            $query->where('retailer_id', $request->retailer_id);
        }

        $records = $query->orderBy('created', 'DESC')->get();

        $result = [];
        if (!$records->isEmpty()) {
            foreach ($records as $record) {
                $result[] = [
                    'name'           => $record->User->outlet_name ?? '',
                    'awb'            => $record->awb_no,
                    'ref_no'         => $record->ref_no,
                    'booking_date'   => $record->booking_date,
                    'origin'         => $record->origin,
                    'no_of_pieces'   => $record->no_of_pieces,
                    'pincode'        => $record->pincode,
                    'destination'    => $record->destination,
                    'product'        => $record->product,
                    'service_type'   => $record->service_type,
                    'charged_weight' => $record->charged_weight,
                    'current_status' => $record->current_status,
                    'current_city'   => $record->current_city,
                    'tracking_code'  => $record->tracking_code,
                    'ndr_reason'     => $record->ndr_reason,
                    'eventdate'      => $record->eventdate,
                    'eventtime'      => $record->eventtime
                ];
            }
        }
        return $result;
    }

    public function headings(): array
    {
        return [
            'Outlet',
            'AWB',
            'Ref No',
            'Booking Date',
            'Origin',
            'No of Peices',
            'Pincode',
            'Destination',
            'Product',
            'Service Type',
            'Charged Weight',
            'Current Status',
            'Current City',
            'Tracking Code',
            'NDR Reason',
            'Event Date',
            'Event Time',
        ];
    }
}
