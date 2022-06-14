<?php

namespace Modules\Production\Providers;

use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\Log;
use Modules\Production\Entities\Piece;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Factory;

use Carbon\Carbon;
use Illuminate\Http\Request;
class ProductionServiceProvider extends ServiceProvider
{
    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->registerFactories();
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        Piece::saved(function ($model ) { 
            $piecehistory = new Log();
            $piecehistory ->loggable_id                   = $model->id;
            $piecehistory ->loggable_type                 = 'Piece';  
            switch ( $this->app->request->action){
                case 'fitup':
                       $piecehistory ->action_type        = "Piece Fitup";    
                       $piecehistory ->action_description = "Piece Fitup";    
                    break;
                case 'welding':
                      $piecehistory ->action_type         = "Piece Welding";
                      $piecehistory ->action_description  = "Piece Welding";
                    break;
                case 'galvanization':
                      $piecehistory ->action_type         = "Piece Galvanization";
                      $piecehistory ->action_description  = "Piece Galvanization";
                    break;
                case 'paint':
                      $piecehistory ->action_type         = "Piece Paint";
                      $piecehistory ->action_description  = "Piece Paint";
                    break;
                case 'delivery':
                      $piecehistory ->action_type         = "Piece Delivery";
                      $piecehistory ->action_description  = "Piece Delivery";
                    break;
                default:
                     $piecehistory ->action_type           = "Add New Piece"; 
                     $piecehistory ->action_description    = "Add New Piece"; 
                    break;
            }
            $piecehistory ->action_date                    = Carbon::now()->toDateTimeString();
            $piecehistory ->additional_data                = json_encode( $model);
            $piecehistory ->save();
        });
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            __DIR__.'/../Config/config.php' => config_path('production.php'),
        ], 'config');
        $this->mergeConfigFrom(
            __DIR__.'/../Config/config.php', 'production'
        );
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/production');

        $sourcePath = __DIR__.'/../Resources/views';

        $this->publishes([
            $sourcePath => $viewPath
        ],'views');

        $this->loadViewsFrom(array_merge(array_map(function ($path) {
            return $path . '/modules/production';
        }, \Config::get('view.paths')), [$sourcePath]), 'production');
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
    {
        $langPath = resource_path('lang/modules/production');

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, 'production');
        } else {
            $this->loadTranslationsFrom(__DIR__ .'/../Resources/lang', 'production');
        }
    }

    /**
     * Register an additional directory of factories.
     * 
     * @return void
     */
    public function registerFactories()
    {
        if (! app()->environment('production')) {
            app(Factory::class)->load(__DIR__ . '/../Database/factories');
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
