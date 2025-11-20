<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailgunWebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return 'Client View';
});

Route::post('mailgun/webhook', [MailgunWebhookController::class, 'handle']);

Route::prefix('webhook')->name('api.webhook.')->group( function() {
    Route::prefix('company/{company}')->name('company.')->group( function () {
        Route::prefix('data-source/{data_source}')->name('data-source.')->group( function () {
            Route::prefix('typeform')->name('typeform.')->group( function () {
                Route::post('/store', [\App\Http\Controllers\Webhook\TypeFormController::class, 'store'])->name('store');
            });
        });
    });
    Route::prefix('aiwifi')->name('aiwifi.')->group( function () {
        Route::post('/store', [\App\Http\Controllers\Webhook\AiWifiController::class, 'store'])->name('store');
    });
    Route::prefix('api')->name('api.')->group( function () {
        Route::post('/store', [\App\Http\Controllers\Webhook\ApiWebhookController::class, 'store'])->name('store');
    });
    Route::post('/mailgun', [\App\Http\Controllers\Webhook\MailgunController::class,'process_request'])->name('mailgun');


}); //End webhook group api/console/
Route::prefix('console')->name('api.console.')->group( function () {

    Route::get('/', function (){
        return '<h1>Console api</h1>';
    } )->name('home');
    /*TO clean url, remove unused urls*/
    //Route::apiResource('/admin_users',\App\Http\Controllers\Admin\AdminUserController::class);
    //Route::apiResource('/companies',\App\Http\Controllers\Admin\CompanyController::class);
   // Route::apiResource('/brands',\App\Http\Controllers\Admin\BrandController::class);
   // Route::apiResource('/branches',\App\Http\Controllers\Admin\BranchController::class);

    /*Companies routes  */
    Route::prefix('companies')->name('companies.')->group( function () {
        Route::get('/', [ \App\Http\Controllers\Admin\CompanyController::class, 'api_list' ])->name('home');
        Route::delete( '/{company}', [ \App\Http\Controllers\Admin\CompanyController::class, 'destroy' ] )->name( 'delete' );
        Route::put( '/{company}', [ \App\Http\Controllers\Admin\CompanyController::class, 'update' ] )->name( 'update' );
        Route::post( '/', [ \App\Http\Controllers\Admin\CompanyController::class, 'store' ] )->name( 'store' );

        //Users
        Route::prefix('{company}/users')->name('users.')->group( function () {
            Route::post( '/', [ \App\Http\Controllers\Admin\UserController::class, 'store' ] )->name( 'store' );
            Route::delete( '/{user}', [ \App\Http\Controllers\Admin\UserController::class, 'destroy' ] )->name( 'delete' );
            Route::put( '/{user}', [ \App\Http\Controllers\Admin\UserController::class, 'update' ] )->name( 'update' );
        });

        //Brands
        Route::prefix('{company}/brands')->name('brands.')->group( function () {
            Route::get('/', [ \App\Http\Controllers\Admin\BrandController::class, 'api_list' ])->name('home');
            Route::delete( '/{brand}', [ \App\Http\Controllers\Admin\BrandController::class, 'destroy' ] )->name( 'delete' );
            Route::put( '/{brand}', [ \App\Http\Controllers\Admin\BrandController::class, 'update' ] )->name( 'update' );
            Route::post( '/', [ \App\Http\Controllers\Admin\BrandController::class, 'store' ] )->name( 'store' );
            Route::get( '/{brand}/branches', [ \App\Http\Controllers\Admin\BrandController::class, 'list_branches_by_brand' ] )->name( 'branches' );
            Route::get( '/brand_list', [ \App\Http\Controllers\Admin\BrandController::class, 'brand_list' ] )->name( 'brand.list' );
        });
        // Data error

        /*Route::prefix('{company}/error_show')->name('error_show.')->group( function () {
            Route::get('/{datasource_import}/', [ \App\Http\Controllers\Admin\DataSourceImportController::class, 'api_list' ])->name('home');
        });*/

        Route::prefix('{company}/ruta')->name('ruta.')->group( function () {
            Route::get('/{datasource_imports}', [ \App\Http\Controllers\Admin\DataSourceImportController::class, 'api_list' ])->name('home');

         });

        //Branches
        Route::prefix('{company}/branches')->name('branches.')->group( function () {
            Route::get('/', [ \App\Http\Controllers\Admin\BranchController::class, 'api_list' ])->name('home');
            Route::get('/{branch}', [ \App\Http\Controllers\Admin\BranchController::class, 'show' ])->name('show');
            Route::delete( '/{branch}', [ \App\Http\Controllers\Admin\BranchController::class, 'destroy' ] )->name( 'delete' );
            Route::put( '/{branch}', [ \App\Http\Controllers\Admin\BranchController::class, 'update' ] )->name( 'update' );
            Route::post( '/', [ \App\Http\Controllers\Admin\BranchController::class, 'store' ] )->name( 'store' );
        });

        //Inputs Fields
        Route::prefix('{company}/input-fields')->name( 'input-fields.') ->group( function () {
            Route::get('/',[ \App\Http\Controllers\Admin\InputFieldController::class, 'api_list' ])->name('home');
            Route::get('/{input_field}',[ \App\Http\Controllers\Admin\InputFieldController::class, 'show' ])->name('show');
            Route::post('/',[ \App\Http\Controllers\Admin\InputFieldController::class, 'store' ])->name('store');
            Route::delete( '/{input_field}', [ \App\Http\Controllers\Admin\InputFieldController::class, 'destroy' ] )->name( 'delete' );
            Route::put( '/{input_field}', [ \App\Http\Controllers\Admin\InputFieldController::class, 'update' ] )->name( 'update' );
        });

        Route::prefix('{company}/integrations/')->name('type-form.')->group( function (){
            Route::get('type-form/forms/{id}', [\App\Http\Controllers\Admin\TypeFormController::class,'detail'])->name('type-form.forms.get');
        });

        // Data Sources
        Route::prefix('{company}/data-sources')->name('data-sources.')->group( function () {
            Route::get('/',[ \App\Http\Controllers\Admin\DataSourceController::class, 'api_list' ])->name('home');
            Route::post('/',[ \App\Http\Controllers\Admin\DataSourceController::class, 'store' ])->name('store');
            Route::put( '/{data_source}', [ \App\Http\Controllers\Admin\DataSourceController::class, 'update' ] )->name( 'update' );
            Route::get('/{data_source}',[ \App\Http\Controllers\Admin\DataSourceController::class, 'api_show' ])->name('show');
            Route::get('/{data_source}/fields',[ \App\Http\Controllers\Admin\DataSourceController::class, 'fields' ])->name('fields');
            Route::get('/{data_source}/import', [\App\Http\Controllers\Admin\DataSourceImportController::class, 'api_show'])->name('datasource_import.home');
            Route::get('/{data_source}/import/{datasource_import}', [\App\Http\Controllers\Admin\DataSourceImportController::class, 'show'])->name('datasource_import.show');
            Route::delete('/{data_source}/import/{datasource_import}', [\App\Http\Controllers\Admin\DataSourceImportController::class, 'destroy'])->name('datasource_import.destroy');
            Route::put('/{data_source}/import/{datasource_import}', [\App\Http\Controllers\Admin\DataSourceImportController::class, 'update'])->name('datasource_import.update');
            Route::post('/{data_source}/import', [\App\Http\Controllers\Admin\DataSourceImportController::class, 'store'])->name('datasource_import.store');
            Route::get('/{data_source}/import/{datasource_import}', [\App\Http\Controllers\Admin\DataSourceImportController::class, 'api_list'])->name('home');
        });
        Route::prefix('{company}/data-sources-registers')->name('data-sources-registers.')->group( function (){
            //Route::get('/')->name('')
            Route::delete('/{data_source_register}', [\App\Http\Controllers\Admin\DataSourceRegisterController::class, 'destroy'])->name('destroy');
        });


        // Data Sources
        Route::prefix('{company}/leads')->name('leads.')->group( function () {
            Route::get('/',[ \App\Http\Controllers\Admin\LeadController::class, 'api_list' ])->name('home');
            Route::post('/',[ \App\Http\Controllers\Admin\DataSourceController::class, 'store' ])->name('store');
            //Route::put( '/{data_source}', [ \App\Http\Controllers\Admin\DataSourceController::class, 'update' ] )->name( 'update' );*/
        });

        // Data Sources Notifications
        Route::prefix('{company}/data-source/{data_source}/data-sources-notifications')->name('data-sources-notifications.')->group( function () {
            Route::get('/',[ \App\Http\Controllers\Admin\DataSourceNotificationController::class, 'api_list' ])->name('home');
            Route::post('/',[ \App\Http\Controllers\Admin\DataSourceNotificationController::class, 'store' ])->name('store');
            Route::get('/{notification}',[ \App\Http\Controllers\Admin\DataSourceNotificationController::class, 'show' ])->name('show');
            Route::put( '/{notification}', [ \App\Http\Controllers\Admin\DataSourceNotificationController::class, 'update' ] )->name( 'update' );
            Route::delete( '/{notification}', [ \App\Http\Controllers\Admin\DataSourceNotificationController::class, 'destroy' ] )->name( 'delete' );
        });

        /*
         * EMAIL CAMPAIGNS
         * */
        //Email campaign triggers
        Route::prefix('{company}/email-campaigns')->name('email-campaigns.')->group( function () {

            Route::prefix('/triggers')->name('triggers.')->group( function () {
                Route::get( '/', [ \App\Http\Controllers\Admin\EmailCampaignTriggerController::class, 'api_list' ] )->name( 'home' );
                Route::post( '/', [ \App\Http\Controllers\Admin\EmailCampaignTriggerController::class, 'store' ] )->name( 'store' );
                Route::put( '/{email_campaign}/', [ \App\Http\Controllers\Admin\EmailCampaignTriggerController::class, 'update' ] )->name( 'update' );
                Route::delete( '/{email_campaign}/', [ \App\Http\Controllers\Admin\EmailCampaignTriggerController::class, 'destroy' ] )->name( 'delete' );
            });

            Route::prefix('/manual')->name('manual.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\EmailCampaignManualController::class, 'api_list'])->name('home');
                Route::post('/', [\App\Http\Controllers\Admin\EmailCampaignManualController::class, 'store'])->name('store');
                Route::put( '/{email_campaign}/', [ \App\Http\Controllers\Admin\EmailCampaignManualController::class, 'update' ] )->name( 'update' );
                 Route::delete( '/{email_campaign}/', [ \App\Http\Controllers\Admin\EmailCampaignManualController::class, 'destroy' ] )->name( 'delete' );
            });

            Route::prefix('/manual-detalle')->name('manual-detalle.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\EmailCampaignManualDetailsController::class, 'api_list'])->name('home');
                Route::post('/', [\App\Http\Controllers\Admin\EmailCampaignManualDetailsController::class, 'store'])->name('store');
                Route::put( '/{email_campaign}/', [ \App\Http\Controllers\Admin\EmailCampaignManualDetailsController::class, 'update' ] )->name( 'update' );
                Route::delete( '/{email_campaign}/', [ \App\Http\Controllers\Admin\EmailCampaignManualDetailsController::class, 'destroy' ] )->name( 'delete' );
            });


            Route::prefix('/jobs')->name('jobs.')->group( function () {
                Route::get( '/', [ \App\Http\Controllers\Admin\EmailCampaignJobController::class, 'api_list' ] )->name( 'home' );
                Route::post( '/', [ \App\Http\Controllers\Admin\EmailCampaignJobController::class, 'store' ] )->name( 'store' );
                Route::put( '/{email_campaign}/', [ \App\Http\Controllers\Admin\EmailCampaignJobController::class, 'update' ] )->name( 'update' );
                Route::delete( '/{email_campaign}', [ \App\Http\Controllers\Admin\EmailCampaignJobController::class, 'destroy' ] )->name( 'delete' );
            });

            Route::prefix('/{email_campaign}/rules')->name('rules.')->group( function () {
                Route::get( '/', [ \App\Http\Controllers\Admin\EmailCampaignRulesController::class, 'api_list' ] )->name( 'home' );
                Route::get( '/{rule}', [ \App\Http\Controllers\Admin\EmailCampaignRulesController::class, 'show' ] )->name( 'show' );
                Route::post( '/', [ \App\Http\Controllers\Admin\EmailCampaignRulesController::class, 'store' ] )->name( 'store' );
                Route::put( '/{rule}', [ \App\Http\Controllers\Admin\EmailCampaignRulesController::class, 'update' ] )->name( 'update' );
                Route::delete( '/{rule}', [ \App\Http\Controllers\Admin\EmailCampaignRulesController::class, 'delete' ] )->name( 'delete' );
            });
            Route::get('/{email_campaign}/emails', [\App\Http\Controllers\Admin\EmailCampaignController::class,'api_list'])->name('home');
        });


    });

    Route::prefix('admin-users')->name( 'admin-users.')->group( function () {
        Route::get('/', [ \App\Http\Controllers\Admin\AdminUserController::class, 'api_list' ])->name('home');
        Route::delete( '/{adminUser}', [ \App\Http\Controllers\Admin\AdminUserController::class, 'destroy' ] )->name( 'delete' );
        Route::put( '/{adminUser}', [ \App\Http\Controllers\Admin\AdminUserController::class, 'update' ] )->name( 'update' );
        Route::post( '/', [ \App\Http\Controllers\Admin\AdminUserController::class, 'store' ] )->name( 'store' );
    });

    /**Dashboard**/
    Route::prefix('dashboard')->name( 'dashboard.') ->group( function () {

        Route::get('/companies',[ \App\Http\Controllers\Admin\AdminController::class, 'companies_data' ])->name('companies_data');


        /** Log Registes routes */
        Route::prefix('log_registers')->name( 'log-registers.' )->group( function () {
            Route::get( '/', [ \App\Http\Controllers\Admin\LogRegistersController::class, 'api_list' ] )->name( 'home' );
        });

        /** Log Emails routes */
        Route::prefix('log_emails')->name( 'log-emails.' )->group( function () {
            Route::get( '/', [ \App\Http\Controllers\Admin\LogEmailsController::class, 'api_list' ] )->name( 'home' );
        });

         /** Log Mailgun routes */
         Route::prefix('mailgun_logs')->name( 'mailgun-logs.' )->group( function () {
            Route::get( '/', [ \App\Http\Controllers\Admin\MailgunLogsController::class, 'api_list' ] )->name( 'home' );
        });


    });



});
