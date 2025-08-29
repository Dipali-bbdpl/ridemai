<?php

namespace Modules\Plan\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Plan\Database\factories\SubscriptionFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
class Subscription extends Model
{
    use HasFactory;
use SoftDeletes;
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'plan_name', 
        'description', 
        'service_categories', 
        'duration', 
        'price', 
        'status'
    ];

    protected $casts = [
        'service_categories' => 'array',
        'status' => 'boolean',
    ];

    
    protected static function newFactory(): SubscriptionFactory
    {
        //return SubscriptionFactory::new();
    }
}
