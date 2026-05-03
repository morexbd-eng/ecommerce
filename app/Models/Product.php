<?php

namespace App\Models;

use App\Models\Brand;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'subcategory_id',
        'brand_id',
        'name',
        'slug',
        'price',
        'cost_price',
        'stock',
        'image',
        'short_description',
        'description',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'sku',
        'status',
        'is_featured'
    ];

     
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    
    public function scopeInactive($query)
    {
        return $query->where('status', 0);
    }
    
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', 1);
    }
    
    public function scopeNotFeatured($query)
    {
        return $query->where('is_featured', 0);
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class);
    }
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
