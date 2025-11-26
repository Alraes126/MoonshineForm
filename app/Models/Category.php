<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//para llamar la relacion
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable =[
        'name',
        'description'
    ];

    //funcion Realcion el maldito diablazo
    //products porque es a donde apunta la relacion

    public function products():HasMany
    {
        return $this->hasMany(Product::class);
    } 
}
