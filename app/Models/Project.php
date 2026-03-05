<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\Models\Performer;

class Project extends Model
{
    //
    protected $guarded = []; 

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function performer()
    {
        return $this->belongsTo(Performer::class);
    }
}
