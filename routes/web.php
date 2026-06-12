<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\EntidadeController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\TicketStatusController;
use App\Http\Controllers\TicketTypeController;
use App\Http\Controllers\InboxOperatorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth'])->group(function () {

    Route::get('/inboxes', [InboxController::class, 'index'])
        ->name('inboxes.index');

    Route::get('/inboxes/{inbox}/tickets', [InboxController::class, 'tickets'])
        ->middleware('inbox.access')
        ->name('inboxes.tickets');

    Route::get('/tickets/create', [TicketController::class, 'create'])
        ->name('tickets.create');

    Route::post('/tickets', [TicketController::class, 'store'])
        ->name('tickets.store');

    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
        ->name('tickets.show');

    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])
        ->name('tickets.reply');

    Route::get('/ticket-attachments/{attachment}/download', [TicketController::class, 'downloadAttachment'])
        ->name('ticket-attachments.download');

    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])
        ->name('tickets.update');

    Route::resource('entidades', EntidadeController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::resource('contactos', ContactoController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::resource('ticket-statuses', TicketStatusController::class)
        ->only(['index', 'store', 'destroy']);

    Route::resource('ticket-types', TicketTypeController::class)
        ->only(['index', 'store', 'destroy']);

    Route::get('/inboxes/{inbox}/operators', [InboxOperatorController::class, 'index'])
        ->middleware('inbox.access')
        ->name('inboxes.operators');

    Route::post('/inboxes/{inbox}/operators', [InboxOperatorController::class, 'store'])
        ->name('inboxes.operators.store');

    Route::delete('/inboxes/{inbox}/operators/{user}', [InboxOperatorController::class, 'destroy'])
        ->name('inboxes.operators.destroy');

    Route::get('/client/tickets', [TicketController::class, 'clientIndex'])
        ->name('client.tickets');

    Route::get('/tickets', [TicketController::class, 'index'])
        ->name('tickets.index');

});

Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
