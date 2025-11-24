<?php

use App\Livewire\PostManager;
use App\Livewire\PostDocument;
use Illuminate\Support\Facades\Route;

Route::get('/', PostManager::class);
Route::get('/document/{post}', PostDocument::class)->name('post.document');
