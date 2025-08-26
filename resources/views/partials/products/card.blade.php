<div class="product-card">
	<img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="product-image">
	<a href="{{ route('products.show', ['sku' => $product['sku']]) }}" class="product-title">{{ $product['name'] }}</a>
	<p class="product-price">${{ number_format($product['price'], 2) }}</p>
	<button type="button" class="btn btn-secondary" data-product="{{ $product['id'] }}">Add to Cart</button>
</div>