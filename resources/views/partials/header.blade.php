<header class="main-header">
	<div class="header-content container">
		<a href="/" class="logo">My<span>Shop</span></a>
		<nav class="main-nav">
			<ul class="nav-list" id="navList">
				<li><a href="#">New Arrivals</a></li>
				<li><a href="#">Shop Categories</a></li>
				<li><a href="#">Sale</a></li>
				<li><a href="#">Contact</a></li>
			</ul>
		</nav>
		<div class="header-actions">
			<!-- Search Bar -->
			<div class="search-bar-container">
				<input type="text" id="headerSearchInput" placeholder="Search..." class="header-search-input">
				<button class="action-btn search-submit-btn" aria-label="Submit Search">
					<i class="fas fa-search"></i>
				</button>
			</div>
			<!-- End Search Bar -->

			<!-- User Account/Avatar Placeholder -->
			<div class="user-account-menu">
				<!-- This could dynamically switch based on login status -->
				<!-- If logged in, show avatar -->
				<a href="/profile" class="user-avatar-link" aria-label="View Profile">
					<img src="https://placehold.co/32x32/007bff/FFFFFF?text=JP" alt="User Avatar" class="user-avatar">
				</a>
				<!-- If logged out, show user icon -->
				<!-- <button class="action-btn" aria-label="User Account"><i class="fas fa-user"></i></button> -->
			</div>

			<button class="action-btn" aria-label="Shopping Cart"><i class="fas fa-shopping-cart"></i></button>
			<button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation menu">
				<i class="fas fa-bars"></i>
			</button>
		</div>
	</div>
</header>