<?php

namespace App\Imports\B2B;

use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class Dimensions implements ToCollection, WithHeadingRow
{
    public function collection(\Illuminate\Support\Collection $collection)
    {
        return $collection->toArray();
    }
}
