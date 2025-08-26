<?php

	namespace App\Providers;

	use App\View\Composers\MainComposer;
	use Illuminate\Support\Facades\View;
	use Illuminate\Support\ServiceProvider;

	class PageProvider extends ServiceProvider {
		/**
		 * Register services.
		 */
		public function register(): void {
			//
		}

		/**
		 * Bootstrap services.
		 */
		public function boot(): void {
			View::composer('products.index', MainComposer::class);
		}
	}
