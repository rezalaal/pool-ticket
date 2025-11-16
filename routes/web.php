<?php

use App\Livewire\Home;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class);

Route::get('/tickets/print', function () {
    $tickets = session('tickets_to_print', []);
    return view('print_ticket', compact('tickets'));
})->name('tickets.print');
