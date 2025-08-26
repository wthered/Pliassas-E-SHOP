<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>Document</title>
	<link rel="stylesheet" href="{{ asset('css/style.css') }}"/>
</head>
<body>
@include('partials.header')

@include('partials.heroic')

<section id="new-arrivals" class="product-section container">
	<h2>✨ New Arrivals</h2>
	<div class="product-grid">
		@foreach($featuredProducts as $product)
			{{ $product }}
		@endforeach
	</div>
</section>

<section id="categories" class="category-section container">
	<h2>Browse Categories</h2>
	<div class="category-grid">
		@foreach($categories as $category)
			{{ $category }}
		@endforeach
	</div>
</section>

@include('partials.footer')
</body>
</html>