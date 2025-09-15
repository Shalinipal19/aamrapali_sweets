<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // App\Models\Category.php

    public function subcategories()
    {
        return $this->hasMany(SubCategory::class, 'category_id');
    }

     public function products() {
        return $this->hasMany(Products::class, 'category_id');
    }
    
}
