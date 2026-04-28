<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TodoController; // ToDo用のコントローラーを読み込み
use Illuminate\Support\Facades\Route;

// 1. トップページにアクセスしたらログイン画面（またはwelcome）へ
Route::get('/', function () { // ログイン済みなら todos.index へ、そうでなければ welcome へ
 if (auth()->check()) { 
return redirect()->route('todos.index'); 
} 
return view('welcome');
});

// 2. ログイン後の「Dashboard」にアクセスしたら、自動的にToDo一覧へ飛ばす
Route::get('/dashboard', function () {
    return redirect()->route('todos.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. ログインしている人だけが使える機能（グループ）
Route::middleware('auth')->group(function () {
    
    // --- ToDoアプリのルート（画像の内容を移植） ---
    Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');      // 一覧表示
    Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');     // 新規作成
    Route::put('/todos/{id}', [TodoController::class, 'update'])->name('todos.update'); // 更新
    Route::delete('/todos/{id}', [TodoController::class, 'destroy'])->name('todos.destroy'); // 削除
    
    // --- Breezeのプロフィール機能 ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';