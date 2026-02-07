<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'home-page')->name('home');
Route::livewire('/room/{name}', 'room-page')->name('room');
