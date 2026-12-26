<?php

namespace App\Providers;

use App\Models\Inventory;
use App\Models\InventoryLot;
use App\Models\Order;
use App\Observers\InventoryObserver;
use App\Observers\InventoryLotObserver;
use App\Observers\OrderObserver;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Carbon::setLocale('es');
        Inventory::observe(InventoryObserver::class);
        InventoryLot::observe(InventoryLotObserver::class);
        Order::observe(OrderObserver::class);
    }
}
