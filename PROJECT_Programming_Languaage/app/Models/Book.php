<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'type_id',
        'title',
        'author',
        'quantity',
        'price',
        'description',
        'image',
    ];
    public function type()
    {
        return $this->belongsTo(type::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
