<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventory';
    protected $primaryKey = 'itemID';
    
    protected $fillable = [
        'itemName',
        'stockQty',
        'lastBuyDate',
        'unitPrice',
        'category',
        'brand',
        'description',
        'barNumber',
        'shelfNumber',
        'boxLevel',
    ];
}
