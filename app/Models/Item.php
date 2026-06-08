<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    public function category() {
        //satu item dimiliki oleh satu kategori (belongs-to)
        return $this->belongsTo(Category::class);
    }

    protected $fillable = [
        'category_id',
        'name',
        'stock',
        'price'
    ];
}
