<?php

use App\Http\Controllers\HelloController;
use App\Http\Controllers\FromController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return "hello Laravel";
});

Route::get('/hello',[HelloController::class,'greet']);

// Route::get('/student/{name}/{age}',function($name,$age){
//     return "hello ".$name. " age is ".$age; 
// });

// Route::get('/student/{name}/{age}',[StudentController::class,'show']);

Route::get('/form' ,function(){
    return view('form');
});

// routw with requesst validton
// Route::get('/submit',function(Request $req){
//  $req->validate(
//     [
//         'username'=>'required|min:3',
//         'email'=>'required|email'
//     ]
//  );
//  $name = $req->input('username');
//  $email = $req->input('email');
//  return "hello ".$name .", email is ".$email;
// });

Route::get('/registration',function(){
 return view('regForm');
});

// route to get details with validation
Route::post('/register',[StudentController::class,'show']);

// get all records
Route::get('/display',[StudentController::class,'display']);
Route::get('/admin',function()
{
    return view('admin');
});
// details of a particular student
Route::get('/display/{student}',[StudentController::class,'details']);
Route::get('/display/{student}/edit_form',[StudentController::class,'edit_form']);
Route::get('/display/{student}/edit_form/change',[StudentController::class,'make_change']);
Route::delete('display/{student}',[StudentController::class,'destroy']);