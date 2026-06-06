<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\admin\LoginController as AdminLoginController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});


Route::group(['prefix'=>'account'],function(){

    // Guest middleware
    Route::group(['middleware'=>'guest'],function(){

          Route::get('login',[LoginController::class,'index'])->name('account.login');
          Route::post('authenticate',[LoginController::class,'authenticate'])->name('account.authenticate');

          Route::get('register',[LoginController::class,'register'])->name('account.register');
          Route::post('process-register',[LoginController::class,'processRegister'])->name('account.processRegister');
      
          Route::get('forgot-password',[LoginController::class,'forgotpassword'])->name('account.forgotpassword');
          Route::post('forgot-process',[LoginController::class,'forgotprocess'])->name('account.forgotprocess');

          Route::get('/new-password/{email}',[LoginController::class,'newpasswordcreate'])->name('account.newpasswordcreate');
          Route::post('newpassword-process',[LoginController::class,'newpasswordprocess'])->name('account.newpasswordprocess');

          
    });

    // Authenticated middleware
    Route::group(['middleware'=>'auth'],function(){
        
           Route::get('logout',[LoginController::class,'logout'])->name('account.logout');
           Route::get('dashboard',[DashboardController::class,'index'])->name('account.dashboard');
           
         // post display
         Route::post('/posts', [DashboardController::class, 'store'])->name('store');
         Route::get('/posts/{id}', [DashboardController::class, 'show'])->name('show');
         Route::get('/category/{category}', [PostController::class, 'categoryPosts'])->name('category-posts');
          
     });
});

Route::group(['prefix'=>'admin'],function(){

    // Guest middleware for admin
    Route::group(['middleware'=>'admin.guest'],function(){

         Route::get('login',[AdminLoginController::class,'index'])->name('admin.login');
         Route::post('authenticate',[AdminLoginController::class,'authenticate'])->name('admin.authenticate');

         Route::get('forgot-admin-password',[AdminLoginController::class,'forgotadminpassword'])->name('admin.forgotadminpassword');
         Route::post('forgot-admin-process',[AdminLoginController::class,'forgotprocess'])->name('admin.forgotprocess');

         Route::get('/new-password/{email}',[AdminLoginController::class,'newpasswordcreate'])->name('admin.newpasswordcreate');
         Route::post('newpassword-process',[AdminLoginController::class,'newpasswordprocess'])->name('admin.newpasswordprocess');

    });

    // Authenticated middleware for admin
    Route::group(['middleware'=>'admin.auth'],function(){
         Route::get('dashboard',[AdminDashboardController::class,'index'])->name('admin.dashboard');
         Route::get('logout',[AdminLoginController::class,'logout'])->name('admin.logout');
         Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
         //post store
         Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
         //post show
         Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
         // Delete
         Route::delete('/posts/{id}', [PostController::class, 'delete'])->name('posts.delete');
         // Edit & Update
         Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');
         Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');


         
        //  Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
         Route::get('/categories/create_category', [CategoryController::class, 'create'])->name('categories.create_category');
         Route::get('/categories', [CategoryController::class, 'show'])->name('categories.show_categories');

         Route::post('/categories-store', [CategoryController::class, 'store'])->name('categories.store');

         // Show edit form
         Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');

         // Update category
         Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');

     
         Route::delete('/categories-delete/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

     });
});



