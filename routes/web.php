<?php

	use App\Http\Controllers\CategoryController;
	use App\Http\Controllers\ProductController;
	use App\Http\Middleware\BlockIpMiddleware;
	use Illuminate\Support\Facades\Route;

	Route::middleware(BlockIpMiddleware::class)->group(function () {

		Route::get('/', [
			ProductController::class,
			'index'
		])->name('products.index');

		Route::prefix('products')->name('products.')->group(function () {
			Route::get('/product/{sku}', [ProductController::class, 'show'])->name('show');
		});

		Route::prefix('categories')->name('categories.')->group(function () {
			Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
		});
	});
