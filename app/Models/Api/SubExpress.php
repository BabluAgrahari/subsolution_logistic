<?php

namespace App\Models\Api;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class SubExpress extends BaseModel
{
    use HasFactory;
  
    public function subexpress()
   {
       return $this->hasOne('App\Models\User','_id', 'retailer_id')->select('_id','full_name');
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

}
