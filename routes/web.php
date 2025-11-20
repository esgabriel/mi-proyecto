<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EloquentController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Auth::routes();

Route::get('/', [\App\Http\Controllers\HomeController::class,'index']);

Route::get('/login', function () {
    return redirect('/dashboard/login');
});

Route::post( '/login', [ \App\Http\Controllers\UserAuthController::class, 'login' ] )->name( 'login' );

Route::post('/forgot-password', [ \App\Http\Controllers\Auth\ResetPasswordController::class, 'sendResetLink'])->name('password.email');

Route::get('/reset-password/{token}', function ($token) {
    return view('auth.passwords.reset', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

//Jobs Email
//Route::get('/jobs/emails',[\App\Http\Controllers\EmailJobController::class,'run']);
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('console')->name('console.')->group( function () {
    Route::get( '/login', [ \App\Http\Controllers\AdminUserAuthController::class, 'loginForm' ] )->name( 'login_form' );
    Route::post( '/login', [ \App\Http\Controllers\AdminUserAuthController::class, 'login' ] )->name( 'login' );

    Route::group( [ 'middleware' => [ 'auth:admin_user' ] ], function () {
        Route::get( 'logout', [ \App\Http\Controllers\AdminUserAuthController::class, 'logout' ] )->name( 'logout' );
        Route::get( '/', [ \App\Http\Controllers\Admin\AdminController::class, 'dashboard' ] )->name( 'home' );

        /** Admin users **/
        Route::prefix('admin-users')->name( 'admin-users.' )->group( function () {
            Route::get( '/', [ \App\Http\Controllers\Admin\AdminUserController::class, 'index' ] )->name( 'index' );
            Route::get( '/{admin_users}/edit', [ \App\Http\Controllers\Admin\AdminUserController::class, 'edit' ] )->name( 'edit' );
            Route::get( '/show', [ \App\Http\Controllers\Admin\AdminUserController::class, 'show' ] )->name( 'show' );
        });

        /** Log Registes routes */
        Route::prefix('log_registers')->name( 'log-registers.' )->group( function () {
            Route::get( '/', [ \App\Http\Controllers\Admin\LogRegistersController::class, 'index' ] )->name( 'index' );
            Route::get( '/show', [ \App\Http\Controllers\Admin\LogRegistersController::class, 'show' ] )->name( 'show' );
        });

        /** Log Registes routes */
        Route::prefix('log_emails')->name( 'log-emails.' )->group( function () {
            Route::get( '/', [ \App\Http\Controllers\Admin\LogEmailsController::class, 'index' ] )->name( 'index' );
            Route::get( '/show', [ \App\Http\Controllers\Admin\LogEmailsController::class, 'show' ] )->name( 'show' );
        });

        //Log Mailgun

   Route::prefix('mailgun_logs')->name( 'mailgun-logs.' )->group( function () {
    Route::get( '/', [ \App\Http\Controllers\Admin\MailgunLogsController::class, 'index' ] )->name( 'index' );
    Route::get( '/show', [ \App\Http\Controllers\Admin\MailgunLogsController::class, 'show' ] )->name( 'show' );
});

        /**Companies routes**/
        Route::prefix('companies')->name('companies.')->group( function () {
            Route::get( '/', [ \App\Http\Controllers\Admin\CompanyController::class, 'index' ] )->name( 'index' );
            Route::get( '/{company}', [ \App\Http\Controllers\Admin\CompanyController::class, 'show' ] )->name( 'show' );
            Route::get( '/{company}/edit', [ \App\Http\Controllers\Admin\CompanyController::class, 'edit' ] )->name( 'edit' );
            Route::get( '/show/json', [ \App\Http\Controllers\Admin\CompanyController::class, 'showJson' ] )->name( 'showJson' );


            /** Admin users **/
            Route::prefix('{company}/users')->name( 'users.' )->group( function () {
                Route::get( '/', [ \App\Http\Controllers\Admin\UserController::class, 'index' ] )->name( 'index' );
                Route::get( '/show', [ \App\Http\Controllers\Admin\UserController::class, 'show_users_by_company' ] )->name( 'show_users_by_company' );
                //Route::get( '/create', [ \App\Http\Controllers\Admin\UserController::class, 'create' ] )->name( 'create' );
                //Route::post( '/', [ \App\Http\Controllers\Admin\UserController::class, 'store' ] )->name( 'store' );
                //Route::get( '/{user}', [ \App\Http\Controllers\Admin\UserController::class, 'edit' ] )->name( 'edit' );
                //Route::put( '/{user}', [ \App\Http\Controllers\Admin\UserController::class, 'update' ] )->name( 'update' );
            });

            //Brands
            Route::prefix('{company}/brands')->name('brands.')->group( function (){
                Route::get( '/', [ \App\Http\Controllers\Admin\BrandController::class, 'index' ] )->name( 'index' );
                Route::get( '/show', [ \App\Http\Controllers\Admin\BrandController::class, 'show_brands_by_company' ] )->name( 'show_brands_by_company' );
            });

            //Branches
            Route::prefix('{company}/branches')->name('branches.')->group( function (){
                Route::get( '/', [ \App\Http\Controllers\Admin\BranchController::class, 'index' ] )->name( 'index' );
                Route::get( '/show', [ \App\Http\Controllers\Admin\BranchController::class, 'show_branchs_by_company' ] )->name( 'show_branchs_by_company' );
            });

            //URL Input fields
            Route::prefix( '{company}/input-fields' )->name( 'input-fields.' )->group( function () {
                Route::get( '/', [ \App\Http\Controllers\Admin\InputFieldController::class, 'index' ] )->name( 'index' );
                Route::get( '/show', [ \App\Http\Controllers\Admin\InputFieldController::class, 'show_inputs_by_company' ] )->name( 'show_inputs_by_company' );
            } );

            //Data Sources
            Route::prefix( '{company}/data-sources')->name( 'data-sources.' )->group( function () {
                Route::get('/', [\App\Http\Controllers\Admin\DataSourceController::class, 'index'])->name('index');
                Route::get('/show', [\App\Http\Controllers\Admin\DataSourceController::class, 'show_data_sources_by_company'])->name('show_data_sources_by_company');
                Route::get('/{data_source}/edit', [\App\Http\Controllers\Admin\DataSourceController::class, 'edit'])->name('edit');
                Route::get('/{data_source}/edit/notifications', [\App\Http\Controllers\Admin\DataSourceNotificationController::class, 'show_notifications'])->name('show_notifications');
                Route::get('/{data_source}', [\App\Http\Controllers\Admin\DataSourceController::class, 'show'])->name('show');
                Route::get('/{data_source}/imports', [\App\Http\Controllers\Admin\DataSourceController::class, 'show_imports_by_datasource'])->name('show');
                Route::get('/{data_source}/import/{datasource_import}', [\App\Http\Controllers\Admin\DataSourceImportController::class, 'detail_data'])->name('detail');


            });

            //Leads (Database)
            Route::prefix( '{company}/leads')->name( 'leads.' )->group( function () {
                Route::get('/', [\App\Http\Controllers\Admin\LeadController::class, 'index'])->name('index');
                Route::get('/{lead}', [\App\Http\Controllers\Admin\LeadController::class, 'show'])->name('show');
                Route::get('/show/json', [\App\Http\Controllers\Admin\LeadController::class, 'showJson'])->name('showJson');
            });

            //Email Campaign
            Route::prefix('{company}/email-campaigns')->name('email-campaigns.')->group( function () {
                Route::prefix('/triggers')->name('triggers.')->group( function () {
                    Route::get( '/', [ \App\Http\Controllers\Admin\EmailCampaignTriggerController::class, 'index' ] )->name( 'index' );
                    Route::get( '/{email_campaign}/edit', [ \App\Http\Controllers\Admin\EmailCampaignTriggerController::class, 'edit' ] )->name( 'edit' );
                    Route::get( '/show', [ \App\Http\Controllers\Admin\EmailCampaignTriggerController::class, 'show_triggers' ] )->name( 'show_triggers' );
                });

                Route::prefix('/manual')->name('manual.')->group( function () {
                    Route::get( '/', [ \App\Http\Controllers\Admin\EmailCampaignManualController::class, 'index' ] )->name( 'index' );
                     Route::get( '/{email_campaign}/edit', [ \App\Http\Controllers\Admin\EmailCampaignManualController::class, 'edit' ] )->name( 'edit' );
                    Route::get( '/show', [ \App\Http\Controllers\Admin\EmailCampaignManualController::class, 'show_manuals' ] )->name( 'show_manuals' );
                });



                Route::prefix('/jobs')->name('jobs.')->group( function () {
                    Route::get( '/', [ \App\Http\Controllers\Admin\EmailCampaignJobController::class, 'index' ] )->name( 'index' );
                    Route::get( '/{email_campaign}/edit', [ \App\Http\Controllers\Admin\EmailCampaignJobController::class, 'edit' ] )->name( 'edit' );
                    Route::get( '/show', [ \App\Http\Controllers\Admin\EmailCampaignJobController::class, 'show_jobs' ] )->name( 'show_jobs' );

                });

                Route::prefix('/programed')->name('programed.')->group( function () {
                    Route::get('/', [\App\Http\Controllers\Admin\EmailCampaignProgramedController::class,'index'])->name('index');
                    Route::get( '/{email_campaign}/edit', [ \App\Http\Controllers\Admin\EmailCampaignProgramedController::class, 'edit' ] )->name( 'edit' );
                    Route::get( '/show', [ \App\Http\Controllers\Admin\EmailCampaignProgramedController::class, 'show_programeds' ] )->name( 'show_programeds' );
                });


                Route::prefix('/blacklist')->name('blacklist.')->group( function () {
                    Route::get('/', [\App\Http\Controllers\Admin\EmailCampaignController::class,'index'])->name('index');
                    Route::get( '/{email_campaign}/edit', [ \App\Http\Controllers\Admin\EmailCampaignProgramedController::class, 'edit' ] )->name( 'edit' );

                });

                Route::get('/', [\App\Http\Controllers\Admin\EmailCampaignController::class,'index'])->name('home');
                Route::get('/emails/{email_campaign}', [\App\Http\Controllers\Admin\EmailCampaignController::class,'emails'])->name('emails');
                Route::get( '/emails/{email_campaign}/show', [ \App\Http\Controllers\Admin\EmailCampaignController::class, 'emails_by_id' ] )->name( 'emails_by_id' );
            });

        });
    } );
});

Route::prefix('dashboard')->name('dashboard.')->group( function (){
    Route::get('/login', [\App\Http\Controllers\UserAuthController::class,'loginForm'])->name('login_form');
    Route::post( '/login', [ \App\Http\Controllers\UserAuthController::class, 'login' ] )->name( 'login' );

    Route::group( [ 'middleware' => [ 'auth:user' ] ], function () {
        Route::get('logout', [\App\Http\Controllers\UserAuthController::class, 'logout'])->name('logout');
        Route::get('/', [\App\Http\Controllers\User\UserController::class, 'dashboard'])->name('home');
        Route::get('/get-dashboard-data', [\App\Http\Controllers\User\UserController::class, 'getDashboardData'])->name('dashboard.data');

        Route::prefix('data-sources')->name('data-sources.')->group( function (){
                Route::get('{datasource}/data-collected', [\App\Http\Controllers\User\UserController::class, 'data_collected'])->name('data-collected');
                Route::get('{datasource}/evaluation-questions', [\App\Http\Controllers\User\UserController::class, 'evaluation_questions'])->name('evaluation-questions');
                Route::get('{datasource}/selection-questions', [\App\Http\Controllers\User\UserController::class, 'selection_questions'])->name('selection-questions');
                Route::get('{datasource}/comments', [\App\Http\Controllers\User\UserController::class, 'comments'])->name('comments');
                Route::get('{datasource}/frecuency', [\App\Http\Controllers\User\UserController::class, 'frecuency'])->name('frecuency');
                Route::get('{datasource}/yearly', [\App\Http\Controllers\User\UserController::class, 'yearly'])->name('yearly');
                Route::get('{datasource}/perfil', [\App\Http\Controllers\User\UserController::class, 'perfil'])->name('perfil');
                Route::get('{datasource}/region', [\App\Http\Controllers\User\UserController::class, 'region'])->name('region');
                Route::get('{datasource}/profession', [\App\Http\Controllers\User\UserController::class, 'profession'])->name('profession');
                Route::get('{datasource}/preferences', [\App\Http\Controllers\User\UserController::class, 'preferences'])->name('preferences');

                // AJAX URL
                Route::get('{datasource}/get-data-comments-by-date', [\App\Http\Controllers\User\UserController::class, 'getDateCommentsFilter'])->name('getDateCommentsFilter');
                Route::get('{datasource}/yearly-get-date', [\App\Http\Controllers\User\UserController::class, 'getLeads'])->name('getLeads');
        });

        // Email Campaign
        Route::get('/email_campaigns', [\App\Http\Controllers\User\UserController::class, 'email_campaigns'])->name('email-campaigns');
        Route::get('/email_campaigns_beta', [\App\Http\Controllers\User\UserController::class, 'email_campaigns_beta'])->name('email-campaigns-beta');
        Route::get('/automatic', [\App\Http\Controllers\User\UserController::class, 'automatic'])->name('automatic');
        Route::get('/automatic/{id}/detail', [\App\Http\Controllers\User\UserController::class, 'automatic_details'])->name('automatic_details');

        Route::get('/service', [\App\Http\Controllers\User\UserController::class, 'service'])->name('service');
        
        Route::get('/questions-selection', [\App\Http\Controllers\User\UserController::class, 'questions_selection'])->name('questions-selection');
        Route::get('/contact', [\App\Http\Controllers\User\UserController::class, 'contactos'])->name('contact');
        Route::get('/compare-questions', [\App\Http\Controllers\User\UserController::class, 'compare'])->name('compare-questions');

        Route::get('/wifi', [\App\Http\Controllers\User\UserController::class, 'wifi'])->name('wifi');
        Route::get('/surveys', [\App\Http\Controllers\User\UserController::class, 'surveys'])->name('surveys');
        Route::get('/facebook', [\App\Http\Controllers\User\UserController::class, 'facebook'])->name('facebook');



    } );
});
