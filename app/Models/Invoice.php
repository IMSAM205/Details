<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'invoice_number', 'amount', 'due_date', 'status', 'tax_amount', 'discount_amount'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
