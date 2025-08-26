<?php

	namespace Database\Seeders;

	use App\Models\Brand;
	use App\Models\Category;
	use App\Models\Product;
	use Illuminate\Database\Seeder;
	use Illuminate\Http\Client\ConnectionException;
	use Illuminate\Support\Facades\Http;
	use Illuminate\Support\Str;

	class ProductsSeeder extends Seeder {
		/**
		 * Run the database seeds.
		 * @throws ConnectionException
		 */
		public function run(): void {
			$categories = Category::all();
			$brands = Brand::all();
			for ($i = 1; $i <= 16; $i++) {
				$headers = [
					'X-API-Key' => '9a523780',
					'Accept'    => 'application/json',
				];

				// Make the GET request with headers
				$response = Http::withHeaders($headers)->get('https://my.api.mockaroo.com/shop_products.json');

				// Check if the request was successful
				if ($response->successful()) {
					$new_product = new Product();
					foreach ($response->json() as $product) {
						$category = fake()->randomElement($categories);
						$brand = fake()->randomElement($brands);
						$product_name = $product['name'] . " " . fake()->unique()->ean8();
						$new_product = Product::query()->create([
							'name'        => $product_name,
							'slug'        => Str::slug($product_name),
							'description' => $product['description'],
							'price'       => $product['price'],
							'sale_price'  => fake()->randomFloat(2, 0, 999),
							'sku'         => fake()->unique()->ean13(),
							'quantity'    => $product['quantity'],
							'in_stock'    => fake()->boolean(),
							'is_active'   => fake()->boolean(),
							'category_id' => $category['id'],
							'brand_id'    => $brand['id'],
						]);
						print "[" . $category['name'] . " - " . $brand['name'] . "] Created " . $new_product['name'] . "\n";
					}
					Product::query()->where('sale_price', '>', $new_product['price'])->each(function ($product) {
						$product->update(['sale_price' => fake()->randomFloat(2, 1, $product['price'])]);
					});
				} else {
					// Handle the error
					$statusCode = $response->status();
					$errorMessage = $response->body();
					dd("Error: $statusCode - $errorMessage");
				}
			}
		}
	}
