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

        Piece::saved(function ($piece ) {
            $piecehistory                    = new Log();
            $inspection                      = $this->app->request->inspection;
            $piecehistory ->loggable_id      = $piece->id;
            $piecehistory ->loggable_type    = 'Piece';
            $piece_exist = Piece::findOrFail($piece->id);
            switch ( $this->app->request->action ){
                case 'fitup':
                    if($inspection){
                        switch ($inspection)
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Piece Fitup QC ";
                                $piecehistory ->action_description = "Piece Fitup QC Status Accept";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Piece Fitup QC ";
                                $piecehistory ->action_description = "Piece Fitup QC Status Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Piece Fitup QC ";
                                $piecehistory ->action_description = "Piece Fitup QC Status On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Piece Fitup QC ";
                                $piecehistory ->action_description = "Piece Fitup QC Status ReWork";
                                break;
                        }
                    }else{
                        $piecehistory ->action_type        = "Piece Fitup Completed";
                        $piecehistory ->action_description = "Piece Fitup Completed";
                    }
                    break;
                case 'welding':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Piece Welding QC ";
                                $piecehistory ->action_description = "Piece Welding QC Status Accept";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Piece Welding QC ";
                                $piecehistory ->action_description = "Piece Welding QC Status Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Piece Welding QC ";
                                $piecehistory ->action_description = "Piece Welding QC Status On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Piece Welding QC ";
                                $piecehistory ->action_description = "Piece Welding QC Status ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Piece Welding Completed";
                        $piecehistory ->action_description  = "Piece Welding Completed";
                    }
                    break;
                case 'galvanization_send':
                if ($inspection)
                {
                    switch ($inspection )
                    {
                        case '1' :
                            $piecehistory ->action_type        = "Piece Send Galvanization QC ";
                            $piecehistory ->action_description = "Piece Send Galvanization QC Status Accept";
                            break;
                        case '2' :
                            $piecehistory ->action_type        = "Piece Send Galvanization  QC ";
                            $piecehistory ->action_description = "Piece Send GalvanizationQC Status Rejected";
                            break;
                        case '3' :
                            $piecehistory ->action_type        = "Piece Send Galvanization  QC ";
                            $piecehistory ->action_description = "Piece Send Galvanization QC Status On Hold";
                            break;
                        case '4' :
                            $piecehistory ->action_type        = "Piece Send Galvanization  QC ";
                            $piecehistory ->action_description = "Piece Send Galvanization QC Status ReWork";
                            break;
                    }
                }else
                {
                    $piecehistory ->action_type         = "Piece Send Galvanization Completed";
                    $piecehistory ->action_description  = "Piece Send Galvanization Completed";
                }
                    break;
                case 'galvanization_receive':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Receive Piece  Galvanization QC ";
                                $piecehistory ->action_description = "Receive Piece  Galvanization QC Status Accept";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Piece Send Galvanization  QC ";
                                $piecehistory ->action_description = "Piece Send GalvanizationQC Status Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Receive Piece  Galvanization  QC ";
                                $piecehistory ->action_description = "Receive Piece  GalvanizationQC Status On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Receive Piece  Galvanization QC ";
                                $piecehistory ->action_description = "Receive Piece  Galvanization QC Status ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Receive Piece  Galvanization Completed";
                        $piecehistory ->action_description  = "Receive Piece After Galvanization Completed";
                    }
                    break;
                case 'paint':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Piece Paint QC ";
                                $piecehistory ->action_description = "Piece Paint QC Status Accept";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Piece Paint QC ";
                                $piecehistory ->action_description = "Piece Paint Status Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Piece Paint QC ";
                                $piecehistory ->action_description = "Piece Paint QC Status On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Piece Paint  QC ";
                                $piecehistory ->action_description = "Piece Paint QC Status ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Piece Paint Completed";
                        $piecehistory ->action_description  = "Piece Paint Completed";
                    }
                    break;
                case 'shipping':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Piece Shipping QC ";
                                $piecehistory ->action_description = "Piece Shipping QC Status Accept";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Piece Shipping QC ";
                                $piecehistory ->action_description = "Piece Shipping Status Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Piece Shipping QC ";
                                $piecehistory ->action_description = "Piece Shipping QC Status On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Piece Shipping  QC ";
                                $piecehistory ->action_description = "Piece Shipping QC Status ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Piece Shipping Completed";
                        $piecehistory ->action_description  = "Piece Shipping Completed";
                    }
                    break;
                case 'delivery':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Piece Delivery QC ";
                                $piecehistory ->action_description = "Piece Delivery QC Status Accept";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Piece Delivery QC ";
                                $piecehistory ->action_description = "Piece Delivery Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Piece Delivery QC ";
                                $piecehistory ->action_description = "Piece Delivery QC Status On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Piece Delivery  QC ";
                                $piecehistory ->action_description = "Piece Delivery QC Status ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Piece Delivery Completed";
                        $piecehistory ->action_description  = "Piece Delivery Completed";
                    }
                    break;
                case 'return':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Piece Returned QC ";
                                $piecehistory ->action_description = "Piece Returned QC Status Accept";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Piece Returned QC ";
                                $piecehistory ->action_description = "Piece Returned Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Piece Returned QC ";
                                $piecehistory ->action_description = "Piece Returned QC Status On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Piece Returned  QC ";
                                $piecehistory ->action_description = "Piece Returned QC Status ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Piece Returned Completed";
                        $piecehistory ->action_description  = "Piece Returned Completed";
                    }
                    break;
                default:
              if ($piece_exist){
                  $piecehistory ->action_type           = "Edit Piece";
                  $piecehistory ->action_description    = "Edit Piece";
              }
                else
                {
                    $piecehistory ->action_type           = "Add New Piece";
                    $piecehistory ->action_description    = "Add New Piece";
                }
                    break;
            }
            $piecehistory ->action_date                    = Carbon::now()->toDateTimeString();
            $piecehistory ->additional_data                = json_encode( $piece);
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
