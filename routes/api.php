<?php

use Illuminate\Http\Request;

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

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
    
// });

// Route::get('getvideo', 'ApiController@getvideo')->name('admin.api.getvideo');


// API for Student Mobile App --------------------------------------
Route::get('/vscd/{code}', 'Api\StuAppApiController@verify_school_code')->name('verify.school.code');

// -----------------------------------------------------------------

 
