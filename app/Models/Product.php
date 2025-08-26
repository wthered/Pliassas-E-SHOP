<?php

	namespace App\Models;

	use Illuminate\Database\Eloquent\Model;
	use Illuminate\Database\Eloquent\Relations\BelongsTo;

	class Product extends Model {
		protected $fillable = [
			'name',
			'slug',
			'description',
			'price',
			'sale_price',
			'sku',
			'quantity',
			'in_stock',
			'is_active',
			'category_id',
			'brand_id'
		];

		public function category(): BelongsTo {
			return $this->belongsTo(Category::class);
		}

		public function brand(): BelongsTo {
			return $this->belongsTo(Brand::class);
		}
	}
