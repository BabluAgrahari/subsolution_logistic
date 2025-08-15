<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\City;

class State extends BaseModel
{
	use HasFactory;

	public function city(){

        return $this->hasMany(City::class,'state_id','_id');
    }
}