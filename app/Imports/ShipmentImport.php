<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ShipmentImport implements ToCollection, WithHeadingRow
{
    protected $data;
    public $status;
    public $validation;
    public function __construct($request)
    {

        $this->data = $request;
    }
    public function collection(Collection $rows)
    {

        $validator = Validator::make($rows->toArray(), [
            // '*.invoice_no'             => 'required',
            '*.invoice_amount'         => 'required|numeric',
            // '*.invoice_date'           => 'required|date_format:Y-m-d',
            // '*.dimension_typecminch'   => 'required|string',
            // '*.box'                    => 'required|numeric',
            // '*.height'                 => 'required|numeric',
            // '*.length'                 => 'required|numeric',
            // '*.width'                  => 'required|numeric',
            '*.delivery_phone_no'      => 'required|numeric|digits:10|not_in:0',
            '*.delivery_name'          => 'required|string',
            // '*.delivery_email'         => 'nullable|string|email',
            '*.delivery_address'       => 'required|string',
            '*.delivery_landmark'      => 'nullable|string',
            '*.delivery_pincode'       => 'required|numeric|digits:6|not_in:0',
            '*.delivery_area'          => 'required|string',
            '*.delivery_city'          => 'required|string',
            '*.delivery_state'         => 'required|string',
            '*.weight'                 => 'required|numeric',
            '*.payment_modecodprepaid' => 'required|string|in:cod,prepaid',
            '*.cod_amount'             => 'nullable|numeric',
            '*.product'                => "required|string"
        ]);
        if ($validator->fails()) {
            $this->validation =  $validator->errors();
            return false;
        }

        $request = (object)$this->data;
        $count = 0;
        foreach ($rows->toArray() as $row) {
            $row = (object)$row;
            $invoices[] = [
                'eway_bill_no'       => '', //$row->invoice_e_way_bill_no ?? '',
                'invoice_no'         => rand(111111, 999999), //$row->invoice_no ?? '',
                'invoice_amount'     => $row->invoice_amount ?? '',
                'invoice_date'       => date('Y-m-d'), //$row->invoice_date ?? '',
                'invoice_attachment' => '', //$row->invoice_attachments ?? ''
            ];

            $dimensions[] = [
                'type'       => 'cm', //$row->dimension_typecminch ?? '',
                'box'        => 1, //$row->box,
                'length'     => 10, //$row->length,
                'height'     => 10, //$row->height,
                'width'      => 10, //$row->width
            ];

            $delivery = [
                'phone'    => $row->delivery_phone_no ?? '',
                'name'     => $row->delivery_name ?? '',
                'email'    => $row->delivery_email ?? '',
                'address'  => $row->delivery_address ?? '',
                'landmark' => $row->delivery_landmark ?? '',
                'pincode'  => $row->delivery_pincode ?? '',
                'area'     => $row->delivery_area ?? '',
                'city'     => $row->delivery_city ?? '',
                'state'    => $row->delivery_state ?? ''
            ];

            $shipment = new Shipment();
            $shipment->pickup_address_id   = $request->pickup_address_id;
            $shipment->ref_no              = date('ymdhs') . rand(1111, 9999);
            $shipment->invoices            = $invoices;
            $shipment->dimensions          = $dimensions;
            $shipment->delivery            = $delivery;
            $shipment->total_weight        = $row->weight ?? 0;
            $shipment->retailer_id         = Auth::user()->_id;
            $shipment->outlet_id           = Auth::user()->outlet_id;
            $shipment->cod                 = $row->payment_modecodprepaid ?? 'prepaid';
            $shipment->payment_mode        = $row->payment_modecodprepaid ?? 'prepaid';
            if ($row->cod_amount)
                $shipment->cod_amount      = (float)$row->cod_amount ?? '';
            $shipment->status              = 'accepted';
            $shipment->risk_type           = 'owner_risk';
            $shipment->parcel_weight       = $row->weight ?? 0;
            $shipment->product_description = $row->product ?? '';

            $shipment->save();
            $count++;
        }

        $this->status = $count;
    }
}
