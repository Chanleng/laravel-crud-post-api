<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Models\Category;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('user', [AuthController::class, 'user']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::apiResource('category', CategoryController::class);
    Route::apiResource('post', PostController::class);
    Route::get('statistic-dashboard', function () {
        $todayPostCount = Post::where('status', 'published')->whereDate('published_at', Carbon::today())->count();
        if ($todayPostCount == 0) {
            $todayPostCount = 'no change';
        }

        return response()->json([
            'today_published' => $todayPostCount,
            'total_posts' => Post::count(),
            'total_categories' => Category::count()
        ]);
    });
});
