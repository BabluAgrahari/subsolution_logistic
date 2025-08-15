<?php

namespace App\Imports\B2B;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class B2BShipmentImport implements WithMultipleSheets
{
    public function sheets(): array
    {

        return [
            'Order' => new Order(),
            'Invoices' => new Invoices(),
            'Dimensions' => new Dimensions()
        ];

        // print_r($data);
    }
}
