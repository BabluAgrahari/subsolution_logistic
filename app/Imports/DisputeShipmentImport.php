<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DisputeShipmentImport implements ToCollection, WithHeadingRow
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
            '*.awb_no'         => 'required|string',
            '*.applied_weight' => 'required|numeric',
        ], [
            '*.awb_no.numeric' => 'Row :attribute: AWB No is Required.',
            '*.awb_no.string' => 'Row :attribute: AWB No should be string.',
            '*.applied_weight.numeric' => 'Row :attribute: The applied weight must be a number.',
            '*.applied_weight.required' => 'Row :attribute: Applied weight is Required.',
        ]);
        $validator->setAttributeNames(collect($rows->toArray())->mapWithKeys(function ($item, $index) {
            return [
                "$index"         => "No. " . ($index + 1),
                "$index" => "No. " . ($index + 1),
            ];
        })->toArray());
        if ($validator->fails()) {
            $this->validation =  $validator->errors();
            return false;
        }

        $request = (object)$this->data;
        $count = 0;
        foreach ($rows->toArray() as $row) {
            $row = (object)$row;
            $awb = trim($row->awb_no, '#');

            $shipment = Shipment::where('awb', $awb)->first();
            if (empty($shipment))
                continue;

            $final_weight = $shipment->final_weight;
            $applied_weight = $row->applied_weight ?? 0;

            $shipment->courier_applied_weight = $applied_weight;
            $shipment->is_dispute = 0;
            if ($final_weight < $applied_weight) { //for mark shipment is dispute or not
                $diffWeight = $applied_weight - $final_weight;
                // if (($diffWeight * 1000) >= 500)
                $shipment->is_dispute = 1;
            }
            $shipment->save();
            $count++;
        }

        $this->status = $count;
    }
}
