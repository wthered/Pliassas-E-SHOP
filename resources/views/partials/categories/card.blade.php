<a href="{{ route('categories.category.show', ['slug' => $category['slug']]) }}" class="category-card">
	<img src="{{"https://placehold.co/200x150/".ltrim(fake()->hexColor(), '#')."/FFFFFF?text=".$category['name']}}" alt="{{ $category['name'] }}" class="category-image">
	<h3 class="category-title">{{ $category['name'] }}</h3>
</a>