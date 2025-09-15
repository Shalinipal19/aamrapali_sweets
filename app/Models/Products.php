<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{

public function categories() {
  return $this->belongsToMany(Category::class );
}

public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
public function subcategories() {
  return $this->belongsToMany(SubCategory::class);
}


public function productPrice()
{
    return $this->hasMany(ProductPrice::class, 'product_id', 'id');
}

public function latestPrice()
{
    return $this->hasOne(ProductPrice::class, 'product_id', 'id')->latestOfMany();
}

}
