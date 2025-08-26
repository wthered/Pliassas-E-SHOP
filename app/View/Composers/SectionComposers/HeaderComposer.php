<?php

	namespace App\View\Composers\SectionComposers;

	use Illuminate\Support\Facades\Auth;
	use Illuminate\View\View;

	class HeaderComposer {
		public function compose(View $view): void {
			$view->with([
				'appName'  => 'MyShop',
				'navLinks' => [
					[
						'url'  => '/new-arrivals',
						'text' => 'New Arrivals'
					],
					[
						'url'  => '/categories',
						'text' => 'Shop Categories'
					],
					[
						'url'  => '/sale',
						'text' => 'Sale'
					],
					[
						'url'  => '/contact',
						'text' => 'Contact'
					],
				],
				[
					'isLoggedIn'   => Auth::check(),
					'signedInUser' => Auth::check() ? Auth::user() : null,
				],
			]);
		}
	}