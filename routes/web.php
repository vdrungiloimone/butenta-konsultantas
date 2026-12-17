<?php

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'chat');

Route::get('/instrukcijos', function (Request $request) {
    $articles = Article::query()
        ->select(['id', 'title', 'url', 'section', 'category'])
        ->when($request->section, fn ($q, $v) => $q->where('section', $v))
        ->when($request->q, function ($q, $v) {
            $v = mb_strtolower($v);
            $q->where('search_text', 'like', '%'.$v.'%');
        })
        ->orderBy('section')->orderBy('category')->orderBy('title')
        ->limit(300)
        ->get();

    $groups = $articles->groupBy(fn ($a) => trim($a->section.' / '.($a->category ?: 'Kita'), ' /'));

    return view('listings', compact('groups'));
});

Route::view('/kontaktai', 'contacts');

Route::post('/chat', \App\Http\Controllers\ChatController::class)->middleware('throttle:20,1');
Route::post('/chat/reset', [\App\Http\Controllers\ChatController::class, 'reset']);
