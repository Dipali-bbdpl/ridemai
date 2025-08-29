<?php

namespace Modules\Plan\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Plan\Database\factories\PlanFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\AdminModule\Entities\ActivityLog;


class Plan extends Model
{
    use HasFactory;
    use SoftDeletes;

    // Fillable fields for the driver management subscription plan
    protected $fillable = [
        'label',
        'name',
        'description',
        'price',
        'duration',
        'commission_rate',
        'priority_dispatch',
        'recommended',
        'frontend_show',
        'status',
        'free_trial',
        'service_categories',
    ];

    // Cast boolean fields appropriately
    protected $casts = [
        'priority_dispatch' => 'boolean',
        'recommended'       => 'boolean',
        'frontend_show'     => 'boolean',
        'status'            => 'boolean',
    ];

    // Scope to retrieve only plans marked for frontend display
    public function scopeActive($query)
    {
        return $query->where('frontend_show', true);
    }

    // Bind the new factory for generating fake data
    protected static function newFactory()
    {
        return PlanFactory::new();
    }
public function descriptions()
{
    return $this->hasMany(PlanDescription::class);
}
   public function logs ()
    {
        return $this->morphMany(ActivityLog::class, 'logable');
    }
      protected static function boot()
    {
        parent::boot();

        static::creating(function ($item){
            $item->id = (static::withTrashed()->max('id') ?? 100000) + 1;
        });

        static::updated(function($item) {
            $array = [];
            foreach ($item->changes as $key => $change){
                $array[$key] = $item->original[$key];
            }
            if(!empty($array)) {
                $log = new ActivityLog();
                $log->edited_by = auth()->user()->id ?? 'user_update';
                $log->before = $array;
                $log->after = $item->changes;
                $item->logs()->save($log);
            }
        });

        static::deleted(function($item) {
            $log = new ActivityLog();
            $log->edited_by = auth()->user()->id;
            $log->before = $item->original;
            $item->logs()->save($log);
        });

    }

}
