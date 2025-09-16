<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-submit', function () {
    return view('test-submit');
});

Route::post('/submit', function () {
    return 'Form has been Submitted';
});

Route::put('/update', function () {
    return 'send update data';
});
Route::delete('/remove', function () {
    return 'send remove data';
});

// Route Group
// 3 halaman admin / nambahin dosen / nambahin mahasiswa
//nambahin karyawan
Route::prefix('/admin')->group(function(){
    route::get('/dosen',function(){
        return view('admin.dosen');
    });
    route::get('/mahasiswa',function(){
        return view('admin.mahasiswa');
    });
});

route::get('/admin/karyawan',function(){
    return view('admin.karyawan');
});

Route::match (['get','post'],'/feedback',function(Request $request){
    if($request->isMethod('post')){
        return 'Form Submitted';
    }
    return view('feedback');
});