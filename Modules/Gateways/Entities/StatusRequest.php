<?php

namespace Modules\Gateways\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Gateways\Traits\HasUuid;

class StatusRequest extends Model
{
    use HasFactory;

    protected $table = 'status_requests';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'request_id',
        'client_id',
        'transaction_id',
    ];

    
}
