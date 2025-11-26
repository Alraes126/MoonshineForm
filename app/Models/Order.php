<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Order extends Model
{
    protected $fillable =[
        'client_id'.
        'product_id'
    ];

    public function client():BelongsTo

    {
        return $this->belongsTo(Client::class);
    }
        
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }

    public function bill(): HasOne
    {
        return $this->hasOne(Bill::class);
    }
}
