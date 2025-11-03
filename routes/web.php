<?php

use App\Mail\ProductAddedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
/* Route::get('/send', function () {
     Mail::to('yousefkelany92@gmail.com')
            ->send(new ProductAddedMail());
    return response("Sending");
}); */
