<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sub_categories';

    /**
     * Scope a query to only include active subcategories.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope a query to only include inactive subcategories.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 0);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'slug', 'description', 'status', 'meta_title', 'meta_keywords', 'image', 'category_id'
    ];

    // relationships -- one to many
    public function category(){
        return $this->belongsTo(Category::class);
    }

    // accessors
    public function getImageUrlAttribute(){
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
    }
    // date hidden
    protected $hidden = ['created_at', 'updated_at'];
}
