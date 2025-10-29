<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
        protected $fillable = [
        'lead_id', 'amount', 'paid_amount', 'balance', 'due_date', 'status', 'created_by'
    ];

    protected $dates = ['due_date'];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function updatePaymentStatus()
    {
        $paid = $this->payments()->sum('amount');
        $this->paid_amount = $paid;
        $this->balance = $this->amount - $paid;

        if ($this->balance <= 0) {
            $this->status = 'paid';
        } elseif ($this->due_date && $this->due_date->isPast()) {
            $this->status = 'overdue';
        } else {
            $this->status = 'pending';
        }

        $this->save();
    }

}
