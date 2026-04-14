<?php

use App\Livewire\Tarefa\Create;
use App\Livewire\Tarefa\Index;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    Route::get('tarefa/create', Create::class)->name('tarefa.create');
    Route::get('tarefa', Index::class)->name('tarefa.index');
});

