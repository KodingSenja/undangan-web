<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {

    return redirect('/undangan/Tamu%20Undangan');

});

Route::get('/undangan/{nama}', function ($nama) {

    return view('invite', [
        'nama' => urldecode($nama)
    ]);

});