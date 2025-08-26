<?php

	namespace Database\Seeders;

	use Carbon\Carbon;
	use Illuminate\Database\Seeder;
	use Illuminate\Support\Facades\DB;
	use Illuminate\Support\Str;

	class BrandSeeder extends Seeder {
		/**
		 * Run the database seeds.
		 */
		public function run(): void {
			$brands = [
				[
					'name'     => 'Nike',
					'category' => 'Male'
				],
				[
					'name'     => 'Adidas',
					'category' => 'Male'
				],
				[
					'name'     => 'Puma',
					'category' => 'Male'
				],
				[
					'name'     => 'Zara Women',
					'category' => 'Female'
				],
				[
					'name'     => 'H&M Ladies',
					'category' => 'Female'
				],
				[
					'name'     => 'Chanel',
					'category' => 'Female'
				],
				[
					'name'     => 'Carter\'s',
					'category' => 'Kid'
				],
				[
					'name'     => 'GAP Kids',
					'category' => 'Kid'
				],
				[
					'name'     => 'Disney',
					'category' => 'Kid'
				],
			];

			foreach ($brands as $brand) {
				DB::table('brands')->insert([
					'name'        => $brand['name'],
					'slug'        => Str::slug($brand['name']),
					'description' => $brand['category'] . ' Clothing Brand',
					'logo'        => null,
					'is_active'   => fake()->boolean(),
					'created_at'  => Carbon::now()->subSeconds(mt_rand(1, 24 * 3600)),
					'updated_at'  => Carbon::now()->addSeconds(mt_rand(1, 24 * 3600)),
				]);
			}
		}
	}
