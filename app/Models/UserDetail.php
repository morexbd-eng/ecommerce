<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    protected $table = 'user_details';
    protected $fillable = ['user_id','employee_id','phone','address','city','postal_code','country'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
