<?php






/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

// Password reset
Route::controllers([
    'password' => 'Auth\PasswordController',
]);

Route::get('/', 'WelcomeController@index');

Route::get('home', 'HomeController@index');

// Auth Routes
Route::get('auth/login', 'Auth\AuthController@getLogin');
Route::post('auth/login', 'Auth\AuthController@postLogin');
Route::get('auth/logout', 'Auth\AuthController@getLogout');

Route::get('auth/register', 'Auth\AuthController@getRegister');
Route::post('auth/register', 'Auth\AuthController@postRegister');


Route::get('auth/reset', 'Auth\AuthController@forgotPass');
Route::post('/reset-pass', 'Auth\AuthController@resetPass');

// Dashboard
Route::get('/dashboard', 'ErpController@dashboard');
Route::get('/inventory', 'InventoryController@index');
Route::post('/inventory', 'InventoryController@store');
Route::get('/inventory/delete/{id}', 'InventoryController@delete');
Route::post('/inventory/edit/{id}', 'InventoryController@update');

// Google OAuth
Route::get('auth/google', 'Auth\AuthController@redirectToGoogle');
Route::get('auth/google/callback', 'Auth\AuthController@handleGoogleCallback');


Route::get('/sales', 'SalesController@index');



Route::get('/purchases', 'PurchasesController@index');


Route::get('/hr', 'HrController@index');


Route::get('/reports', 'ReportsController@index');


Route::get('/settings', 'SettingsController@index');


