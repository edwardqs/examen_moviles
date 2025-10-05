<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirebaseController;
use App\Http\Controllers\UsersController;

// Verificar ID Token de Firebase
Route::post('/auth/verify', [FirebaseController::class, 'verify']);

// Realtime Database: leer y escribir
Route::get('/db/{path}', [FirebaseController::class, 'dbGet'])->where('path', '.*');
Route::post('/db/{path}', [FirebaseController::class, 'dbPush'])->where('path', '.*');

// Firestore: colección y documentos (sin token)
Route::get('/fs/{collection}', [FirebaseController::class, 'fsList']);
Route::get('/fs/{collection}/{doc}', [FirebaseController::class, 'fsGet']);
Route::post('/fs/{collection}', [FirebaseController::class, 'fsAdd']);
Route::put('/fs/{collection}/{doc}', [FirebaseController::class, 'fsSet']);

// Users: CRUD sobre la colección Firestore 'users' (sin token)
Route::get('/users', [UsersController::class, 'index']);
Route::get('/users/{id}', [UsersController::class, 'show']);
Route::post('/users', [UsersController::class, 'store']);
Route::put('/users/{id}', [UsersController::class, 'update']);
Route::delete('/users/{id}', [UsersController::class, 'destroy']);