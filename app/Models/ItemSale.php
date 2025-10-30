<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemSale extends Model
{
    use HasFactory;

    // Explicitly specify the table name
    protected $table = 'item_sale';

    // Columns that can be mass-assigned
    protected $fillable = [
        'item_code',
        'item_name',
        'quantity',
        'expired_date',
        'note',
    ];
}
