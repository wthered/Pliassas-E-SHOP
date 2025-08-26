<?php

	namespace App\View\Composers;

	use App\Models\Category;
	use App\Models\Product;
	use Illuminate\Support\Collection;
	use Illuminate\View\View;

	class MainComposer extends PageComposer {
		/**
		 * Bind data specifically for the main/homepage view.
		 */
		public function compose(View $view): void {
			// Call the parent compose method if PageComposer also binds data
			parent::compose($view);

			// Data specific to the homepage (e.g., featured products, special offers)
			$view->with([
				'heroTitle'        => 'Discover Your Next Favorite Item',
				'heroSubtitle'     => 'Explore our curated collection of unique products',
				'featuredProducts' => $this->getFeaturedProducts()->map(function ($product) {
					return view('partials.products.card', ['product' => $product]);
				}),
				'categories' => Category::query()->where('is_active', true)->whereNull('parent_id')->get()->map(function ($category) {
					return view('partials.categories.card', ['category' => $category]);
				}),
			]);
		}

		/**
		 * Fake method to simulate fetching featured products.
		 * In a real application, this would query a database or a service.
		 */
		protected function getFeaturedProducts(): Collection {
			return Product::query()->limit(12)->get()->each(function ($product) {
				if(empty($product['image'])) {
					$product['image'] = "https://placehold.co/300x200/".ltrim(fake()->hexColor(), '#')."/FFFFFF?text=Product+".$product['id'];
				}
			});
		}
	}