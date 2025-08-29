<?php

namespace Modules\Plan\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanDescription extends Model
{
    use HasFactory;
    protected $fillable = ['plan_id', 'description'];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Modules\Plan\Database\factories\PlanDescriptionFactory::new();
    }
}
