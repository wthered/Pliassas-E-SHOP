<?php

	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Support\Facades\Schema;

	return new class extends Migration {
		/**
		 * Run the migrations.
		 */
		public function up(): void {
			Schema::create('products', function (Blueprint $table) {
				$table->increments('id'); // Auto-incrementing primary key
				$table->string('name');
				$table->string('slug')->unique();
				$table->text('description')->nullable();
				$table->string('image')->nullable();
				$table->decimal('price', 10); // Price with 10 digits and 2 decimal places
				$table->decimal('sale_price', 10)->nullable(); // Optional sale price
				$table->string('sku')->unique(); // Unique SKU for inventory management
				$table->integer('quantity')->default(0); // Stock quantity
				$table->boolean('in_stock')->default(true); // Whether the product is in stock
				$table->boolean('is_active')->default(true); // Whether the product is active
				$table->unsignedInteger('category_id')->nullable(); // UNSIGNED INT foreign key
				$table->unsignedInteger('brand_id')->nullable(); // UNSIGNED INT foreign key
				$table->timestamps(); // created_at and updated_at timestamps
				$table->softDeletes();

				// Foreign key constraints
				$table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
				$table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
			});
		}

		/**
		 * Reverse the migrations.
		 */
		public function down(): void {
			Schema::dropIfExists('products');
		}
	};
