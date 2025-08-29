<?php

namespace Modules\Company\Entities;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
class Company extends Authenticatable
{
    use Notifiable;

    protected $table = 'companies';
  use SoftDeletes;
    protected $fillable = [
        'business_name',
        'business_email',
        'business_phone',
        'business_address',
        'business_registration_document',
        'tin_number',
        'contact_person_name',
        'fleet_type',
        'password',
        'company_request_status',
        'is_active',
        'deny_note',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}

