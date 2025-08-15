<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ZoneImport implements WithMultipleSheets
{
    public function sheets(): array
    {

        return [
            'Order' => new Order(),
            
        ];

        // print_r($data);
    }
}
