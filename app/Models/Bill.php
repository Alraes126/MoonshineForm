<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bill extends Model
{
    protected $fillable =[
        'order_id',
        'client_id'
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
        return $this->belongsTo(Client::class);
    }
}
