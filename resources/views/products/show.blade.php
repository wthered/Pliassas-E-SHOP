<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Product Name - My Awesome E-shop</title>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

	<link rel="stylesheet" href="{{ asset('css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('css/products/single.css') }}">

</head>
<body>
@include('partials.header')

<main>
	<section class="product-detail-section">
		<div class="container">
			<div class="breadcrumb">
				<a href="/">Home</a> / <a href="/categories">Electronics</a> / Product Name
			</div>

			<div class="product-detail-grid">
				<div class="product-image-gallery">
					<img src="https://placehold.co/600x400/007bff/FFFFFF?text=Product+Main" alt="Main Product Image" class="main-product-image" id="mainProductImage">
					<div class="thumbnail-images">
						<img src="https://placehold.co/100x70/007bff/FFFFFF?text=Thumb+1" alt="Thumbnail 1" class="thumbnail active" data-full-src="https://placehold.co/600x400/007bff/FFFFFF?text=Product+Main">
						<img src="https://placehold.co/100x70/33FF57/FFFFFF?text=Thumb+2" alt="Thumbnail 2" class="thumbnail" data-full-src="https://placehold.co/600x400/33FF57/FFFFFF?text=Product+View+2">
						<img src="https://placehold.co/100x70/FF5733/FFFFFF?text=Thumb+3" alt="Thumbnail 3" class="thumbnail" data-full-src="https://placehold.co/600x400/FF5733/FFFFFF?text=Product+View+3">
					</div>
				</div>
				<div class="product-info">
					<h1 class="product-name-detail">Premium Wireless Headphones</h1>
					<p class="product-price-detail">$199.99</p>
					<div class="product-rating">
						<i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
						<span>(4.0 Reviews)</span>
					</div>
					<p class="product-description-detail">Experience immersive audio with our premium wireless headphones. Featuring noise-cancellation, long-lasting battery, and comfortable ergonomic design. Perfect for music lovers and professionals alike.</p>

					<div class="product-options">
						<div class="option-group">
							<label for="color">Color:</label>
							<select id="color" name="color">
								<option value="black">Black</option>
								<option value="silver">Silver</option>
								<option value="white">White</option>
							</select>
						</div>
						<div class="option-group">
							<label for="quantity">Quantity:</label>
							<input type="number" id="quantity" name="quantity" value="1" min="1" max="10">
						</div>
					</div>

					<button class="btn btn-primary add-to-cart-btn" data-product-id="123" data-product-name="Premium Wireless Headphones" data-product-price="199.99">
						<i class="fas fa-shopping-cart"></i> Add to Cart
					</button>
				</div>
			</div>

			<div class="product-full-description">
				<h2>Full Description</h2>
				<p>{{ $product['description'] }}</p>
				<ul>
					<li>Advanced Noise-Cancellation</li>
					<li>Up to 30-hour Battery Life</li>
					<li>Ergonomic and Comfortable Design</li>
					<li>Intuitive On-Ear Controls</li>
					<li>Seamless Bluetooth 5.0 Connectivity</li>
					<li>High-Fidelity Audio Drivers</li>
				</ul>
			</div>

			<section class="related-products-section product-section container">
				<h2>You Might Also Like</h2>
				<div class="product-grid">
					<!-- Related Product Card 1 -->
					<div class="product-card">
						<img src="https://placehold.co/300x200/5733FF/FFFFFF?text=Related+Item+1" alt="Related Item 1" class="product-image">
						<h3 class="product-title">Headphone Stand</h3>
						<p class="product-price">$25.00</p>
						<button class="btn btn-secondary">Add to Cart</button>
					</div>
					<!-- Related Product Card 2 -->
					<div class="product-card">
						<img src="https://placehold.co/300x200/FF338D/FFFFFF?text=Related+Item+2" alt="Related Item 2" class="product-image">
						<h3 class="product-title">Portable Speaker</h3>
						<p class="product-price">$79.00</p>
						<button class="btn btn-secondary">Add to Cart</button>
					</div>
					<!-- Related Product Card 3 -->
					<div class="product-card">
						<img src="https://placehold.co/300x200/33CCFF/FFFFFF?text=Related+Item+3" alt="Related Item 3" class="product-image">
						<h3 class="product-title">Charging Dock</h3>
						<p class="product-price">$45.00</p>
						<button class="btn btn-secondary">Add to Cart</button>
					</div>
				</div>
			</section>
		</div>
	</section>
</main>

@include('partials.footer')

</body>
</html>