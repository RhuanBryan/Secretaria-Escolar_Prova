<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/cadastro_aluno', function () {
    return view('cadastro.cadastro_aluno');
})->name('cadastro_aluno');

Route::get('/cadastro_horario', function () {
    return view('cadastro.cadastro_horario');
})->name('cadastro_horario');

Route::get('/cadastro_professor', function () {
    return view('cadastro.cadastro_professor');
})->name('cadastro_professor');

Route::get('/cadastro_turma', function () {
    return view('cadastro.cadastro_turma');
})->name('cadastro_turma');

Route::get('/tela_login', function () {
    return view('telas.tela_login');
})->name('tela_login');

Route::get('/', function () {
    return view('telas.tela_principal');
})->name('tela_principal');

Route::get('/tela_professor', function () {
    return view('telas.tela_professor');
})->name('tela_professor');

Route::get('/listagem_turma', function () {
    return view('telas.listagem_turma');
})->name('listagem_turma');



// use Illuminate\Support\Facades\Route;

// Route::get('/cadastro-aluno', function () {
//     return view('cadastro-aluno');
// })->name('cadastro-aluno');

// Route::get('/cadastro-professor', function () {
//     return view('cadastro-professor');
// })->name('cadastro-professor');

// Route::get('/cadastro-horario', function () {
//     return view('cadastro-horario');
// })->name('cadastro-horario');

// Route::get('/cadastro-turma', function () {
//     return view('cadastro-turma');
// })->name('cadastro-turma');

// Route::get('/tela_login', function () {
//     return view('tela_login');
// })->name('tela_login');
