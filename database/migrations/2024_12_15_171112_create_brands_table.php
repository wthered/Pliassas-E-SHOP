<?php

	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Support\Facades\Schema;

	return new class extends Migration {
		/**
		 * Run the migrations.
		 */
		public function up(): void {
			Schema::create('brands', function (Blueprint $table) {
				$table->increments('id'); // Auto-incrementing primary key
				$table->string('name'); // Name of the brand
				$table->string('slug')->unique(); // URL-friendly version of the brand name
				$table->text('description')->nullable(); // Optional description of the brand
				$table->string('logo')->nullable(); // Path or URL to the brand logo
				$table->boolean('is_active')->default(true); // Whether the brand is active
				$table->timestamps(); // created_at and updated_at timestamps
			});
		}

		/**
		 * Reverse the migrations.
		 */
		public function down(): void {
			Schema::dropIfExists('brands');
		}
	};
