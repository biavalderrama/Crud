<?php

use Illuminate\Support\Facades\Route;

Route::get('/',['as'=>'home','uses'=>'App\Http\Controllers\homeController@index']);

/*Route::get('/', function () {
    return view('welcome'); 
})->name('home');*/

Route::middleware('auth')->group(function () {
    Route::get('/admin/cursos',['as' =>'admin.cursos','uses'=>'App\Http\Controllers\admin\cursoController@index']);

    Route::get('/admin/cursos/adicionar',['as' =>'admin.cursos.adicionar','uses'=>'App\Http\Controllers\admin\cursoController@adicionar']);

    Route::post('/admin/cursos/salvar',['as' =>'admin.cursos.salvar','uses'=>'App\Http\Controllers\admin\cursoController@salvar']);

    Route::get('/admin/cursos/editar/{id}',['as' =>'admin.cursos.editar','uses'=>'App\Http\Controllers\admin\cursoController@editar']);

    Route::get('/admin/cursos/excluir/{id}',['as' =>'admin.cursos.excluir','uses'=>'App\Http\Controllers\admin\cursoController@excluir']);

    Route::put('/admin/cursos/atualizar/{id}',['as'=>'admin.cursos.atualizar','uses'=>'App\Http\Controllers\Admin\cursoController@atualizar']);//put=atualizar, n existe no html
});



Route::middleware('auth')->group(function () {
    Route::get('/admin/alunos',['as' =>'admin.alunos','uses'=>'App\Http\Controllers\admin\alunoController@index']);

    Route::get('/admin/alunos/adicionar',['as' =>'admin.alunos.adicionar','uses'=>'App\Http\Controllers\admin\alunoController@adicionar']);

    Route::post('/admin/alunos/salvar',['as' =>'admin.alunos.salvar','uses'=>'App\Http\Controllers\admin\alunoController@salvar']);

    Route::get('/admin/alunos/editar/{id}',['as' =>'admin.alunos.editar','uses'=>'App\Http\Controllers\admin\alunoController@editar']);

    Route::get('/admin/alunos/excluir/{id}',['as' =>'admin.alunos.excluir','uses'=>'App\Http\Controllers\admin\alunoController@excluir']);

    Route::put('/admin/alunos/atualizar/{id}',['as'=>'admin.alunos.atualizar','uses'=>'App\Http\Controllers\Admin\alunoController@atualizar']);
});

//Login
Route::get('/login', ['as' => 'login',
'uses'=>'App\Http\Controllers\loginController@index']);

Route::post('/login/entrar',['as'=>'login.entrar',
'uses'=>'App\Http\Controllers\loginController@entrar']);

Route::get('/login/sair',['as'=>'login.sair',
'uses'=>'App\Http\Controllers\loginController@sair']);