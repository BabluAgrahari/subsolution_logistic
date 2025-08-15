<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PgIntegration extends BaseModel
{
    use HasFactory;

    public function Api()
    {
        return $this->hasOne(ApiList::class, '_id', 'api_id');
    }
}
