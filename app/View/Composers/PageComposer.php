<?php

	namespace App\View\Composers;
	use Illuminate\View\View;

	class PageComposer {

		public function compose(View $view): void {
			// Data common to ALL pages that use PageComposer (or its children)
			// e.g., current active route, some global settings, metadata, etc.
			$view->with([
				'currentPageTitle' => 'Default Page Title'
			]);
		}
	}