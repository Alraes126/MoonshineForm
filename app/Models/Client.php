<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\hasMany;

class Client extends Model
{
    
    protected $fillable =[
        'name',
        'address'
    ];


    public function orders(): hasMany
        {
         return $this->hasMany(Order::class);
        }

}
