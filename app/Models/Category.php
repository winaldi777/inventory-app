<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function items() {
        //satu kategori punya banyak item (one-to-many)
        return $this->hasMany(Item::class);
    }

    protected $fillable = ['name'];
}
