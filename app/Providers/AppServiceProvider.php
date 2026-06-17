<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use App\Models\AgentActivity;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\GpsPosition::observe(\App\Observers\GpsPositionObserver::class);

        Event::listen(function (Login $event) {
            if ($event->user->isAgent()) {
                AgentActivity::create([
                    'user_id' => $event->user->id,
                    'session_debut' => Carbon::now(),
                    'nb_operations' => 0,
                    'matricules_traites' => []
                ]);
            }
        });

        Event::listen(function (Logout $event) {
            if ($event->user && $event->user->isAgent()) {
                $activity = AgentActivity::where('user_id', $event->user->id)
                                         ->whereNull('session_fin')
                                         ->orderBy('session_debut', 'desc')
                                         ->first();
                if ($activity) {
                    $activity->update(['session_fin' => Carbon::now()]);
                }
            }
        });
    }
}
