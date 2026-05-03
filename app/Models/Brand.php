<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'brands';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name', 'slug', 'status', 'image'];

    /**
     * Scope a query to only include active brands.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope a query to only include inactive brands.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 0);
    }
    
    // date hidden
    protected $hidden = ['created_at', 'updated_at'];
}
