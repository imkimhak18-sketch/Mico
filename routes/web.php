<?php

use Illuminate\Support\Facades\Route;
use App\Models\Contact;
use App\Http\Controllers\Api\ContactController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/contact', function () {
    return view('contact');
});

Route::get('/contact-list', function () {
    $contacts = Contact::latest()->get();
    return view('contact-list', compact('contact'));
});


Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contact-list', [ContactController::class, 'list'])->name('contact.list');

Route::get('/about', function () {
    return view('about');
});
Route::get('/index', function () {
    return view('index');
});
Route::get('/testimonial', function () {
    return view('testimonial');
});
Route::get('/treatment', function () {
    return view('treatment');
});
Route::get('/doctor', function () {
    return view('doctor');
});