<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
    'customer_full_name',
    'inn',
    'product_type',
    'amount',
    'status',
    'employee_comment',
];

}
