<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    //
    protected $fillable = [
        "name",
        "price",
        "qty",
        "category_id"
    ];

    public function category() {
        return $this -> BelongsTo(Category::class);
    }
}
