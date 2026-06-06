Tambahkan ke routes/web.php:
Route::resource('profiles', ProfileController::class);
Route::resource('categories', CategoryController::class);
Route::resource('articles', ArticleController::class);

Relasi:
User hasOne Profile (One-to-One)
Category hasMany Articles (One-to-Many)

Integrasikan view ke layout SB Admin 2 pada resources/views/layouts/app.blade.php
