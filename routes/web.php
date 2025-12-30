<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AddonserviceController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\MappingController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\OccasionController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\GiftCardTemplateController;
use App\Http\Controllers\CloverController; 
use App\Http\Controllers\ClientController; 
use App\Http\Controllers\AppointmentController; 
use App\Http\Controllers\UserHistoryController;
use App\Http\Middleware\Active;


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
Route::get('/', function () {
        return view('user.gift-certificate');
    });

Route::group(['prefix' => '/user'], function()
{
    Route::middleware(['active'])->group(function (){
        Route::get('/payment', function () {
            return view('user.user-payment');
        });

        Route::get('/payment-appointment', function () {
            return view('user.user-payment-appointment');
        });

        Route::get('/update', function () {
            return view('user.user-update');
        });

        Route::get('dashboard', [CustomAuthController::class, 'userDashboard']); 

        Route::get('change-password', function () {
            return view('user.user-change-password');
        })->name('user.change-password');
        Route::get('appointment', [AppointmentController::class, 'appointmentBook'])->name('user.appointment');
    });

    //  Route::get('/', function () {
    //     return view('user.user-index');
    // }); 

    Route::get('/', function () {
        return view('user.gift-certificate');
    });

    Route::get('/gift-certificate', function () {
        return view('user.gift-certificate');
    });

    Route::get('/login-history', function () {
        return view('user.login-history');
    });

    Route::get('/previous-appointment', function () {
        return view('user.previous-appointment');
    })->name('user.previous-appointment');
    Route::get('/old/appointment', [AppointmentController::class, 'appointmentBook_old']);

    
    Route::get('/previous-Gift-Card', [UserHistoryController::class, 'get_gift_card_history']);
    Route::get('/transaction-history', [UserHistoryController::class, 'get_transaction_history']);
    
    
    Route::post('add-appointment', [AppointmentController::class, 'addAppointment'])->name('user.add-appointment');
 

    // Route::get('/', [GiftCardTemplateController::class, 'get_template']);
    Route::post('/create-gift_card', [GiftCardTemplateController::class, 'create_gift_card'])->name('create.gift_card');
    Route::post('/get-data-via-occasion_id', [GiftCardTemplateController::class, 'get_template'])->name('get-data-via-occasion_id');
    
    Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');

    Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post'); 

    Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');

    Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

    Route::post('update', [CustomAuthController::class, 'updateUserDetails'])->name('update.user');

    Route::get('/login', [CustomAuthController::class, 'indexUser'])->name('user.login');

    Route::post('/custom-login', [CustomAuthController::class, 'customUserLogin'])->name('user-login.custom');

    Route::get('/registration', [CustomAuthController::class, 'registrationUser'])->name('user.user-registration');

    Route::post('/user-registration', [CustomAuthController::class, 'userRegistration'])->name('user-register.custom'); 

    Route::get('signout', [CustomAuthController::class, 'signOutUser'])->name('user.signout');

    Route::put("password-update", [ChangePasswordController::class, 'updatePassword']);

    Route::post('/charge', [CloverController::class, 'chargeOrder']); 
    Route::post('/chargeWithCustomerId', [CloverController::class, 'chargeOrderWithCustomerId']); 

    Route::prefix('ajax')->group(function () {
        Route::post('/createCustomerId', [CloverController::class, 'createCustomerId']);
        Route::post('/user-service-list-old', [ServiceController::class, 'allUserServiceListOld']);
        Route::post('/total-service-amount', [AppointmentController::class, 'totalApointmentAmount']);
        Route::post('/user-service-list', [ServiceController::class, 'allUserServiceList']);
        Route::post('/user-addOnService-list', [AddonserviceController::class, 'userAddonServiceList']);
        Route::get('/get_user_gift_card', [UserHistoryController::class, 'Show_All_Gift_Card']);
        Route::get('/get_user_appointment', [UserHistoryController::class, 'getUserAppointment']);

        Route::get('/get_category_list', [CategoriesController::class, 'get_category_list_ajax']);
        Route::get('/get_all_service_via_category_id', [ServiceController::class, 'get_all_service_via_category_id']);
        Route::get('/get_addonservice_appointment_page', [AddonserviceController::class, 'get_addonservice_appointment_page']);
    });
});

Route::group(['prefix' => '/manage'], function()
{
    Route::get('/', function () {
        return view('auth.login');
    });
    Route::get('/dashboard', [CustomAuthController::class, 'dashboard']); 

    

    Route::get('/create-service', function () {
        return view('create-service');
    });

    Route::get('/all-service', function () {
        return view('all-service');
    });

    Route::get('/create-addon-service', function () {
        return view('create-addon-service');
    });

    Route::get('/all-addon-service', function () {
        return view('all-addon-service');
    });

    Route::get('/create-tag', function () {
        return view('create-tag');
    });

    Route::get('/all-tag', function () {
        return view('all-tag');
    });

    Route::get('/create-mapping', function () {
        return view('create-mapping');
    });

    Route::get('/all-mapping', function () {
        return view('all-mapping');
    });

    Route::get('/create-categories', function () {
        return view('create-categories');
    });

    Route::get('/all-categories', function () {
        return view('all-categories');
    });

    Route::get('/create-occasions', function () {
        return view('create-occasions');
    });

    Route::get('/create-template', function () {
        return view('create-template');
    });

    Route::get('/all-occasions', function () {
        return view('all-occasions');
    });

    Route::get('/all-template', function () {
        return view('all-template');
    });

    Route::get('/all-clients', function () {
        return view('all-clients');
    });
    Route::get('/all-mapping-data', function () {
        return view('/all-mapping');
    });

    Route::get('/all-appointments', function () {
        return view('/all-appointments');
    });

    // Route::GET('/all-mapping-data', [MappingController::class, 'get_mapp_list']);  

    Route::post('/create-tag', [TagController::class, 'create_tag'])->name('create.tag');

    Route::post('/create-service', [ServiceController::class, 'createService'])->name('create.service');
    Route::get("/show-all-service", [ServiceController::class, 'showAllService']);

    Route::post('/create-addon-service', [AddonserviceController::class, 'create_addon_Service'])->name('create-addon-service');


    Route::post('/create-categories', [CategoriesController::class, 'createCategories'])->name('create.categories');

    Route::post('/create-occasion', [OccasionController::class, 'createOccasion'])->name('create.occasion');
    Route::post('/create-template', [TemplateController::class, 'createTemplate'])->name('create.template');
    

    Route::prefix('/ajax')->group(function () {

        Route::post('/all-service-list', [ServiceController::class, 'allServiceList']);
        Route::post('/all-addon-service-list', [AddonserviceController::class, 'allAddonServiceList']);
        Route::post('/all-tag-list', [TagController::class, 'all_Tag']); 
        Route::post('/all-occasions-list', [OccasionController::class, 'all_Occasion']); 
        Route::post('/all-template-list', [TemplateController::class, 'allTemplateList']);

        Route::get('/mapping-table', [MappingController::class, 'get_mapp_list']);
        Route::get('/delete_mapping', [MappingController::class, 'delete_mapp']);
        Route::POST('/edite_mapp', [MappingController::class, 'edite_mapp']);   

        Route::post('/all-client-list', [ClientController::class, 'allClientList']);
        Route::POST('/update_user_details', [ClientController::class, 'update_user_details']);
        Route::get('/get_user_details', [ClientController::class, 'get_user_details']);
        Route::get('/Show_All_Gift_Card', [ClientController::class, 'Show_All_Gift_Card']);
        Route::get('/Show_Gift_Card_detail', [ClientController::class, 'Show_Gift_Card_detail']);

        Route::get('/Get_all_appointments', [AppointmentController::class, 'Get_all_appointments']);
        Route::post('/appointment_edit_details', [AppointmentController::class, 'appointment_edit_details']);
        Route::post('/get_categories_list', [CategoriesController::class, 'get_categories_list']);
    });
    Route::get('/get_tag_list', [TagController::class, 'get_tag_list']);
    Route::get('/get_categories_list', [CategoriesController::class, 'get_category_list_ajax']);
    Route::get('/get_occasion_list', [OccasionController::class, 'get_occasion_list']);
    Route::get('/get_srvice_list', [MappingController::class, 'get_srvice_list']);
    Route::get('/get_addon_srvice_list', [MappingController::class, 'get_addon_srvice_list']);
    Route::post('/set_mapping', [MappingController::class, 'set_mapping']);
    Route::post('/update_mapping', [MappingController::class, 'update_mapping']);
    
    Route::get('/get_gift_card_number', [GiftCardTemplateController::class, 'get_gift_card_number']);
    Route::get('/get_gift_card_number_temp', [CloverController::class, 'get_gift_card_number_unique']);
    
    Route::post("/edit-ajax-service", [ServiceController::class, 'editService']);
    Route::post("/update-service-details", [ServiceController::class, 'updateService']);
    Route::post("/delete-ajax-service", [ServiceController::class, 'deleteService']);
    Route::get('/login', [CustomAuthController::class, 'index'])->name('login');

    Route::post("/delete-ajax-categories", [CategoriesController::class, 'deleteCategories']);
    Route::post("/edit-ajax-categories", [CategoriesController::class, 'editCategories']);
    Route::post("/update-categories-details", [CategoriesController::class, 'updateCategories']);

    Route::post("/edit-ajax-addon-service", [AddonserviceController::class, 'editAddonService']);
    Route::post("/update-addon-service-details", [AddonserviceController::class, 'updateAddonService']);
    Route::post("/delete-ajax-addon-service", [AddonserviceController::class, 'deleteAddonService']);

    Route::post("/edit-ajax-tag", [TagController::class, 'editTag']);
    Route::post("/update-tag", [TagController::class, 'updateTag']);
    Route::post("/delete-ajax-tag", [TagController::class, 'deleteTag']);

    Route::post("/occasions-ajax-edit", [OccasionController::class, 'editOccasion']);
    Route::post("/update-occasion", [OccasionController::class, 'updateOccasion']);
    Route::post("/delete-ajax-occasions", [OccasionController::class, 'DeleteOccasions']);

    Route::post("/edit-ajax-template", [TemplateController::class, 'editTemplate']);
    Route::post("/update-template", [TemplateController::class, 'updateTemplate']);
    Route::post("/delete-ajax-template", [TemplateController::class, 'DeleteTemplate']);

    Route::post('/custom-login', [CustomAuthController::class, 'customLogin'])->name('login.custom'); 
    Route::get('/registration', [CustomAuthController::class, 'registration'])->name('register-user');
    Route::post('/custom-registration', [CustomAuthController::class, 'customRegistration'])->name('register.custom'); 
    Route::get('/signout', [CustomAuthController::class, 'signOut'])->name('signout');

    Route::post("/user-detail", [ClientController::class, 'view_single_Client']);
});
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
