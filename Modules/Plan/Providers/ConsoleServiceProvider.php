<?php
namespace Modules\Plan\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Plan\Console\SendActiveSubscriptionReceipt;

class ConsoleServiceProvider extends ServiceProvider
{
    protected $commands = [
        SendActiveSubscriptionReceipt::class,
    ];

    public function register()
    {
        $this->commands($this->commands);
    }
}
