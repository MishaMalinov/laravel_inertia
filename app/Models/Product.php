<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'description'];

    protected $appends = ['vat_price'];

    public function getVatPriceAttribute(){

        return $this->price * 0.8;
    }
}
