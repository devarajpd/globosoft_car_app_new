<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = ['name', 'phone', 'serviceType', 'amount', 'assigned_to'];

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
