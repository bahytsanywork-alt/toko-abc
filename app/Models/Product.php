<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'stock',
        'description'
    ];
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
