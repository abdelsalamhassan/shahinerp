<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Modules\Management\Entities\module;

class ComposerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Using Closure based composers...
        View::composer('partials.sideBarLeft', function ($view) {
            $modules = Module::whereHas('units.pages.sections.groups',function($query){
                $query->whereIn('group_id',Auth::user()->groupsIds());
            })->with('units.pages.sections.groups')->get();
            $view->with('modules_items', $modules);
        });
    }

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
