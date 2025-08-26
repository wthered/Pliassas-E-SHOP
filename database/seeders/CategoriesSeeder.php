<?php

	namespace Database\Seeders;

	use App\Models\Category;
	use Illuminate\Database\Seeder;

	class CategoriesSeeder extends Seeder {
		/**
		 * Run the database seeds.
		 */
		public function run(): void {
				// Create parent categories
				$electronics = Category::query()->create([
					'name'        => 'Electronics',
					'slug'        => 'electronics',
					'description' => 'All electronic devices and accessories.',
				]);

				$clothing = Category::query()->create([
					'name'        => 'Clothing',
					'slug'        => 'clothing',
					'description' => 'Men, women, and kids clothing.',
				]);

				// Create child categories
				Category::query()->create([
					'name'        => 'Smartphones',
					'slug'        => 'smartphones',
					'description' => 'Latest smartphones and accessories.',
					'parent_id'   => $electronics->id,
				]);

				Category::query()->create([
					'name'        => 'Laptops',
					'slug'        => 'laptops',
					'description' => 'Laptops, notebooks, and ultrabooks.',
					'parent_id'   => $electronics->id,
				]);

				Category::query()->create([
					'name'        => 'Men\'s Clothing',
					'slug'        => 'mens-clothing',
					'description' => 'Clothing for men.',
					'parent_id'   => $clothing->id,
				]);

				Category::query()->create([
					'name'        => 'Women\'s Clothing',
					'slug'        => 'women\'s-clothing',
					'description' => 'Clothing for women.',
					'parent_id'   => $clothing->id,
				]);

				Category::query()->create([
					'name'        => 'Children Clothing',
					'slug'        => 'children-clothing',
					'description' => 'Clothing for women.',
					'parent_id'   => $clothing->id,
				]);
			}
		}
