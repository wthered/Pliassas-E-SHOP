<?php

	namespace App\View\Composers\SectionComposers;

	use Illuminate\View\View;

	class FooterComposer {
		public function compose(View $view): void {
			$view->with([
				'copyrightYear' => date('Y'),
				'footerLinks'   => [
					[
						'url'  => '/about',
						'text' => 'About Us'
					],
					[
						'url'  => '/contact',
						'text' => 'Contact Us'
					],
					[
						'url'  => '/privacy',
						'text' => 'Privacy Policy'
					],
				],
			]);
		}
	}