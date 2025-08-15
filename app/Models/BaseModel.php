<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Eloquent\SoftDeletes;

class BaseModel extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();

        self::observe(\App\Observers\AttachTimeStamp::class);
    }

    public function scopeDesc($query)
    {

        return $query->orderBy('created', 'DESC');
    }

    public function dFormat($date)
    {
        if (empty($date))
            return false;

        return date('d M Y', $date);
    }

    public function isActive($status)
    {
        return ($status) ? 'Active' : 'Inactive';
    }


    public function scopeDateRange($query, $dateRange = '')
    {
        if (!empty($dateRange)) {
            $date = explode('-', $dateRange);
            list($start_date, $end_date) = $date;
            $start_date = strtotime(trim($start_date) . " 00:00:00");
            $end_date   = strtotime(trim($end_date) . " 23:59:59");
        } else {
            $crrMonth = (date('Y-m-d'));
            $start_date = strtotime(trim(date("d-m-Y", strtotime('-30 days', strtotime($crrMonth)))) . " 00:00:00");
            $end_date   = strtotime(trim(date('Y-m-d')) . " 23:59:59");
        }

        $query->whereBetween('created', [$start_date, $end_date]);
    }


    public function scopeDateRang($query, $dateRange = '', $type = false)
    {
        if (!empty($dateRange)) {
            $date = explode('-', $dateRange);
            list($start_date, $end_date) = $date;
            // echo $start_date;
            // echo "/";
            // echo $end_date;die;
            $start_date = strtotime(trim($start_date) . " 00:00:00");
            $end_date = strtotime(trim($end_date) . " 23:59:59");
            $query->whereBetween('created', [$start_date, $end_date]);
        } else {
            $crrMonth = (date('Y-m-d'));
            $days = '-29';
            if ($type)
                $days = '-365';
            $start_date = strtotime(trim(date("d-m-Y", strtotime($days . ' days', strtotime($crrMonth)))) . " 00:00:00");
            $end_date = strtotime(trim(date('Y-m-d')) . " 23:59:59");
        }

        // $query->whereBetween('created', [$start_date, $end_date]);
    }


    public function getPincode(Request $request)
    {
        $city = $request->input('city');
        // You can implement your logic to retrieve the pincode for the given city here
        // For this example, we'll use a static mapping.
        $pincode = $this->getPincodeForCity($city);
        return response()->json(['pincode' => $pincode]);
    }

    // Define your logic to map cities to pincodes here
    private function getPincodeForCity($city)
    {
        $cityToPincode = [
            'New York' => '10001',
            'Los Angeles' => '90001',
            'Chicago' => '60601',
            // Add more city-pincode pairs as needed
        ];

        return $cityToPincode[$city] ?? null;
    }
}
