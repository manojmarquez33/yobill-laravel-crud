<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_number',
        'bill_date',
        'customer_name',
        'customer_email',
        'total_amount',
        'items_description',
        'status',
    ];
}