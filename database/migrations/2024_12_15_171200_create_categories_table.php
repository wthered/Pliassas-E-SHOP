<?php

	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Support\Facades\Schema;

	return new class extends Migration {
		/**
		 * Run the migrations.
		 */
		public function up(): void {
			Schema::create('categories', function (Blueprint $table) {
				$table->increments('id'); // UNSIGNED INT auto-incrementing primary key
				$table->string('name');
				$table->string('slug')->unique();
				$table->text('description')->nullable();
				$table->unsignedInteger('parent_id')->nullable(); // Use unsignedInteger for consistency
				$table->boolean('is_active')->default(true);
				$table->timestamps();
			});
		}

		/**
		 * Reverse the migrations.
		 */
		public function down(): void {
			Schema::dropIfExists('categories');
		}
	};
