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

        Piece::Created(function ($piece) {

            $piecehistory                       = new Log();
            $inspection                         = $this->app->request->inspection;
            $piecehistory ->loggable_id         = $piece->id;
            $piecehistory ->loggable_type       = 'Piece';
            $piecehistory ->action_type         = "Add New Piece";
            $piecehistory ->action_description  = "Add New Piece";
            $piecehistory ->action_date         = Carbon::now()->toDateTimeString();
            $piecehistory ->additional_data     = json_encode( $piece);
            $piecehistory ->user_id             = Auth::id();
            $piecehistory ->save();
            $piecehistory ->save();

        });
        Piece::Updated(function ($piece) {
            $piecehistory                    = new Log();
            $inspection                      = $this->app->request->inspection;
            $piecehistory ->loggable_id      = $piece->id;
            $piecehistory ->loggable_type    = 'Piece';
//            dd($this->app->request->all());
            switch ( $this->app->request->action ){
                case 'preparation':
                    if($inspection){
                        switch ($inspection)
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Preparation QC";
                                $piecehistory ->action_description = "Preparation QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Preparation QC";
                                $piecehistory ->action_description = "Preparation QC Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Preparation QC";
                                $piecehistory ->action_description = "Preparation QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Preparation QC";
                                $piecehistory ->action_description = "Preparation QC Sent For ReWork";
                                break;
                        }
                    }else{
                        $piecehistory ->action_type        = "Preparation Completed";
                        $piecehistory ->action_description = "Preparation Completed";
                    }
                    break;
                case 'fitup':
                    if($inspection){
                        switch ($inspection)
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Fitup QC";
                                $piecehistory ->action_description = "Fitup QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Fitup QC";
                                $piecehistory ->action_description = "Fitup QC Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Fitup QC";
                                $piecehistory ->action_description = "Fitup QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Fitup QC";
                                $piecehistory ->action_description = "Fitup QC Sent For ReWork";
                                break;
                        }
                    }else{
                        $piecehistory ->action_type        = "Fitup Completed";
                        $piecehistory ->action_description = "Fitup Completed";
                    }
                    break;
                case 'welding':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Welding QC";
                                $piecehistory ->action_description = "Welding QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Welding QC";
                                $piecehistory ->action_description = "Welding QC Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Welding QC";
                                $piecehistory ->action_description = "Welding QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Welding QC";
                                $piecehistory ->action_description = "Welding QC Sent For ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Welding Completed";
                        $piecehistory ->action_description  = "Welding Completed";
                    }
                    break;
                case 'galvanization_send':
                if ($inspection)
                {
                    switch ($inspection )
                    {
                        case '1' :
                            $piecehistory ->action_type        = "Send For Galvanization QC";
                            $piecehistory ->action_description = "Send For Galvanization QC Accepted";
                            break;
                        case '2' :
                            $piecehistory ->action_type        = "Send For Galvanization QC";
                            $piecehistory ->action_description = "Send For GalvanizationQC Rejected";
                            break;
                        case '3' :
                            $piecehistory ->action_type        = "Send For Galvanization QC";
                            $piecehistory ->action_description = "Send For Galvanization QC Put On Hold";
                            break;
                        case '4' :
                            $piecehistory ->action_type        = "Send For Galvanization QC";
                            $piecehistory ->action_description = "Send For Galvanization QC Sent For ReWork";
                            break;
                    }
                }else
                {
                    $piecehistory ->action_type         = "Send For Galvanization Completed";
                    $piecehistory ->action_description  = "Send For Galvanization Completed";
                }
                    break;
                case 'galvanization_receive':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Receive From Galvanization QC";
                                $piecehistory ->action_description = "Receive From Galvanization QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Receive From Galvanization QC";
                                $piecehistory ->action_description = "Receive From Galvanization QC Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Receive From Galvanization QC";
                                $piecehistory ->action_description = "Receive From Galvanization QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Receive From Galvanization QC";
                                $piecehistory ->action_description = "Receive From Galvanization QC Sent For ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Galvanized Piece Received";
                        $piecehistory ->action_description  = "Piece Received After Galvanization";
                    }
                    break;
                case 'paint':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Paint QC";
                                $piecehistory ->action_description = "Paint QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Paint QC";
                                $piecehistory ->action_description = "Paint QC Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Paint QC";
                                $piecehistory ->action_description = "Paint QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Paint QC";
                                $piecehistory ->action_description = "Paint QC Sent For ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Paint Completed";
                        $piecehistory ->action_description  = "Paint Completed";
                    }
                    break;
                case 'packing':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Packing QC";
                                $piecehistory ->action_description = "Packing QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Packing QC";
                                $piecehistory ->action_description = "Packing QC Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Packing QC";
                                $piecehistory ->action_description = "Packing QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Packing QC";
                                $piecehistory ->action_description = "Packing QC Sent For ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Packing Completed";
                        $piecehistory ->action_description  = "Packing Completed";
                    }
                    break;
                case 'storing':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Storing QC";
                                $piecehistory ->action_description = "Storing QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Storing QC";
                                $piecehistory ->action_description = "Storing QC Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Storing QC";
                                $piecehistory ->action_description = "Storing QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Storing QC";
                                $piecehistory ->action_description = "Storing QC Sent For ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Storing Completed";
                        $piecehistory ->action_description  = "Storing Completed";
                    }
                    break;
                case 'shipping':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Shipping QC";
                                $piecehistory ->action_description = "Shipping QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Shipping QC";
                                $piecehistory ->action_description = "Shipping Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Shipping QC";
                                $piecehistory ->action_description = "Shipping QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Shipping QC";
                                $piecehistory ->action_description = "Shipping QC Sent For ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Shipping Completed";
                        $piecehistory ->action_description  = "Shipping Completed";
                    }
                    break;
                case 'delivery':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Delivery QC";
                                $piecehistory ->action_description = "Delivery QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Delivery QC";
                                $piecehistory ->action_description = "Delivery Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Delivery QC";
                                $piecehistory ->action_description = "Delivery QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Delivery QC";
                                $piecehistory ->action_description = "Delivery QC Sent For ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Delivery Completed";
                        $piecehistory ->action_description  = "Delivery Completed";
                    }
                    break;
                case 'return':
                    if ($inspection)
                    {
                        switch ($inspection )
                        {
                            case '1' :
                                $piecehistory ->action_type        = "Returned QC";
                                $piecehistory ->action_description = "Returned QC Accepted";
                                break;
                            case '2' :
                                $piecehistory ->action_type        = "Returned QC";
                                $piecehistory ->action_description = "Returned Rejected";
                                break;
                            case '3' :
                                $piecehistory ->action_type        = "Returned QC";
                                $piecehistory ->action_description = "Returned QC Put On Hold";
                                break;
                            case '4' :
                                $piecehistory ->action_type        = "Returned QC";
                                $piecehistory ->action_description = "Returned QC Sent For ReWork";
                                break;
                        }

                    }else
                    {
                        $piecehistory ->action_type         = "Piece Returned";
                        $piecehistory ->action_description  = "Piece Has Been Returned";
                    }
                    break;
                default:
//              if ($routeAction = "PUT"){
//                  $piecehistory ->action_type           = "Edit Piece";
//                  $piecehistory ->action_description    = "Edit Piece";
//              }
//              else if ($routeAction = "POST"){
                    $piecehistory ->action_type        = "Piece Updated";
                    $piecehistory ->action_description = "Piece Updated";
//                }
                    break;
            }
            $piecehistory ->action_date                    = Carbon::now()->toDateTimeString();
            $piecehistory ->additional_data                = json_encode( $piece);
            $piecehistory ->user_id = Auth::id();
            $piecehistory ->save();
        });

        Piece::deleted(function ($piece){
            $piecehistory  = new Log();
            $piecehistory ->loggable_id        = $piece->id;
            $piecehistory ->loggable_type      = 'Piece';
            $piecehistory ->action_type        = "Piece Deleted";
            $piecehistory ->action_description = "Piece Deleted";
            $piecehistory ->action_date        = Carbon::now()->toDateTimeString();
            $piecehistory ->additional_data    = json_encode( $piece);
            $piecehistory ->user_id = Auth::id();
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
