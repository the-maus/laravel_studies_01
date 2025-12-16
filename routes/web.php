<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\OnlyAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ------------------------------------------
// ROUTE PARAMETERS WITH ANONYMOUS FUNCTIONS
// ------------------------------------------
Route::get('/rota', function(){
    return '<h1>Olá, Laravel!</h1>';
});

Route::get('/user', function(){
    return '<h1>Aqui está o usuário!</h1>';
});

Route::get('/injection', function(Request $request){
    dd($request);
});

Route::match(['get', 'post'], '/match', function(Request $request){
    return '<h1>Aceita GET e POST</h1>';
});

Route::any('/any', function(Request $request){
    return '<h1>Aceita qualquer HTTP</h1>';
});

Route::get('/index', [MainController::class, 'index']);
Route::get('/about', [MainController::class, 'about']);

Route::redirect('/skip', '/index');
Route::permanentRedirect('/skip2', '/index');

Route::view('/view', 'home');
Route::view('/view2', 'home', ['myName' => "maus"]);


// ------------------------------------------
// ROUTE PARAMETERS
// ------------------------------------------

Route::get('/value/{value}', [MainController::class, 'showValue']);
Route::get('/values/{value1}/{value2}', [MainController::class, 'showValues']);
Route::get('/values2/{value1}/{value2}', [MainController::class, 'showValues2']);

Route::get('/optional/{value?}', [MainController::class, 'showOptionalValue']);
Route::get('/optional2/{value1}/{value2?}', [MainController::class, 'showOptionalValue2']);

Route::get('/user/{user_id}/post/{post_id}', [MainController::class, 'showPost']);


// ------------------------------------------
// ROUTE PARAMETERS WITH CONSTRAINTS
// ------------------------------------------
Route::get('/exp1/{value}', function($value){
    echo $value;
})->where('value', '[0-9]+'); 

Route::get('/exp2/{value}', function($value){
    echo $value;
})->where('value', '[A-Za-z0-9]+');

Route::get('/exp3/{value1}/{value2}', function($value){
    echo $value;
})->where([
    'value1'=> '[0-9]+',
    'value2'=> '[A-Za-z0-9]+'
]);


// ------------------------------------------
// ROUTE NAMES
// ------------------------------------------
Route::get('/rota_abc', function(){
    return 'Rota nomeada';
})->name('rota_nomeada');

Route::get('/rota_referenciada', function(){
    return redirect()->route('rota_nomeada');
});

Route::prefix('admin')->group(function(){
    Route::get('/home', [MainController::class, 'index']); // /admin/home
    Route::get('/about', [MainController::class, 'about']); // /admin/about
    Route::get('/management', [MainController::class, 'showValue']); // /admin/management
});

Route::get('/admin/only', function(){
    echo 'Admin users only!';
})->middleware([OnlyAdmin::class]);

Route::middleware([OnlyAdmin::class])->group(function(){
    Route::get('/admin/only2', function(){
        return 'Admin users only 1';
    });
    Route::get('/admin/only3', function(){
        return 'Admin users only 2';
    });
});

// EQUIVALENT
// Route::get('/new', [UserController::class, 'new']);
// Route::get('/edit', [UserController::class, 'edit']);
// Route::get('/delete', [UserController::class, 'delete']);
Route::controller(UserController::class)->group(function(){
    Route::get('/user/new', 'new');
    Route::get('/user/edit', 'edit');
    Route::get('/user/delete', 'delete');
});

Route::fallback(function(){
    echo "Página não encontrada";
});