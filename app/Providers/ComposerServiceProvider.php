<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Modules\Management\Entities\Module;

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
            $modules = Module::whereHas('units.pages.sections',function($query){//['units','units.pages','units.pages.sections']
                $query->whereHas('groups',function ($q){
                    $q->whereIn('group_id',Auth::user()->groupsIds());
                });
            })->with([
                'units'=>function($q){
                    $q->whereHas('pages',function($qq){
                        $qq->whereHas('sections',function($qqq){
                            $qqq->whereHas('groups',function($qqqq){
                                $qqqq->whereIn('group_id',Auth::user()->groupsIds());
                            });
                        });
                    });
                },
                'units.pages'=>function($qq){
                    $qq->whereHas('sections',function($qqq){
                        $qqq->whereHas('groups',function($qqqq){
                            $qqqq->whereIn('group_id',Auth::user()->groupsIds());
                        });
                    });
                },
                'units.pages.sections' => function($query){//'units.pages.sections'
                    $query->whereHas('groups',function ($q){
                        $q->whereIn('group_id',Auth::user()->groupsIds());
                    });
                }
            ])->get();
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
