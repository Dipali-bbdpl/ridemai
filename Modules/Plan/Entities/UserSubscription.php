<?php

namespace Modules\Plan\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\AdminModule\Entities\ActivityLog;


class UserSubscription extends Model
{
    use HasFactory;
  use SoftDeletes;
    protected $table = 'user_subscriptions';

    protected $fillable = [
        'id',
        'plan_id',
        'transaction_id',
        'amount',
        'status',
        'starts_at',
        'ends_at',
        'request_id',
        'subscription_status',
        'deleted_at '
    ];

    protected $dates = ['starts_at', 'ends_at'];
public function user()
{
    return $this->belongsTo(\Modules\UserManagement\Entities\User::class);
}


    public function plan()
    {
        return $this->belongsTo('Modules\Plan\Entities\Plan');
    }
       public function logs ()
    {
        return $this->morphMany(ActivityLog::class, 'logable');
    }
      protected static function boot()
    {
        parent::boot();

        static::creating(function ($item){
            $item->ref_id = (static::withTrashed()->max('ref_id') ?? 100000) + 1;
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
