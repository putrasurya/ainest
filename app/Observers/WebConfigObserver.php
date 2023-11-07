<?php

namespace App\Observers;

use App\Models\Webconfigs;
use Illuminate\Support\Facades\Cache;

class WebConfigObserver
{
    public function updated(Webconfigs $webconfigs): void
    {
        Cache::store('file')->forget($webconfigs->key);
    }

    public function saved(Webconfigs $webconfigs): void
    {
        Cache::store('file')->forget($webconfigs->key);
    }
}
