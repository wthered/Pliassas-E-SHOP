document.addEventListener('DOMContentLoaded', () => {
	// --- Mobile Navigation Toggle (Copied from Homepage JS) ---
	const menuToggle = document.getElementById('menuToggle');
	const navList = document.getElementById('navList');
	const mainNav = document.querySelector('.main-nav');

	if (menuToggle && navList && mainNav) {
		menuToggle.addEventListener('click', () => {
			navList.classList.toggle('active');
			mainNav.classList.toggle('active');
			menuToggle.querySelector('i').classList.toggle('fa-bars');
			menuToggle.querySelector('i').classList.toggle('fa-times');
		});

		navList.querySelectorAll('a').forEach(link => {
			link.addEventListener('click', () => {
				if (navList.classList.contains('active')) {
					navList.classList.remove('active');
					mainNav.classList.remove('active');
					menuToggle.querySelector('i').classList.add('fa-bars');
					menuToggle.querySelector('i').classList.remove('fa-times');
				}
			});
		});
	} else {
		console.warn("Mobile navigation elements not found.");
	}

	// --- Smooth Scrolling for Anchor Links (Copied from Homepage JS) ---
	document.querySelectorAll('a[href^="#"]').forEach(anchor => {
		anchor.addEventListener('click', function (e) {
			e.preventDefault();
			document.querySelector(this.getAttribute('href')).scrollIntoView({
				behavior: 'smooth'
			});
		});
	});

	// --- Header Search Input (Copied from Homepage JS) ---
	const headerSearchInput = document.getElementById('headerSearchInput');
	const searchSubmitBtn = document.querySelector('.search-submit-btn');

	if (headerSearchInput && searchSubmitBtn) {
		searchSubmitBtn.addEventListener('click', () => {
			const searchTerm = headerSearchInput.value.trim();
			if (searchTerm) {
				console.log(`Searching for: "${searchTerm}"`);
				alert(`Simulating search for: "${searchTerm}"`); // Replace with actual search logic
			} else {
				alert('Please enter a search term.');
			}
		});

		headerSearchInput.addEventListener('keydown', (event) => {
			if (event.key === 'Enter') {
				searchSubmitBtn.click();
			}
		});
	} else {
		console.warn("Header search elements not found.");
	}

	// --- User Login Status / Avatar Display Logic (Copied from Homepage JS) ---
	const userAccountMenu = document.querySelector('.user-account-menu');
	const isLoggedIn = checkUserLoginStatus();

	if (userAccountMenu) {
		if (isLoggedIn) {
			console.log("User is logged in. Avatar displayed.");
		} else {
			console.log("User is logged out. Showing login icon.");
			userAccountMenu.innerHTML = `<button class="action-btn" aria-label="User Account">
                                           <i class="fas fa-user"></i>
                                       </button>`;
			userAccountMenu.querySelector('.action-btn').addEventListener('click', () => {
				alert('Redirecting to login page...');
			});
		}
	}

	function checkUserLoginStatus() {
		return true; // Assume logged in for now, so avatar shows by default
	}


	// --- Product Page Specific JS ---

	// 1. Product Image Gallery Logic
	const mainProductImage = document.getElementById('mainProductImage');
	const thumbnails = document.querySelectorAll('.thumbnail-images .thumbnail');

	if (mainProductImage && thumbnails.length > 0) {
		thumbnails.forEach(thumbnail => {
			thumbnail.addEventListener('click', () => {
				// Remove 'active' class from all thumbnails
				thumbnails.forEach(t => t.classList.remove('active'));

				// Add 'active' class to the clicked thumbnail
				thumbnail.classList.add('active');

				// Change the main product image source
				mainProductImage.src = thumbnail.dataset.fullSrc;
				mainProductImage.alt = thumbnail.alt; // Update alt text
			});
		});
	} else {
		console.warn("Product image gallery elements not found. Image switching may not function.");
	}

	// 2. Add to Cart Logic for Product Page
	const addToCartButton = document.querySelector('.product-detail-section .add-to-cart-btn');
	const quantityInput = document.getElementById('quantity');
	const colorSelect = document.getElementById('color');

	if (addToCartButton && quantityInput) { // Color select is optional
		addToCartButton.addEventListener('click', (event) => {
			const productId = event.target.dataset.productId || 'UNKNOWN_ID';
			const productName = event.target.dataset.productName || 'Unnamed Product';
			const productPrice = parseFloat(event.target.dataset.productPrice) || 0;
			const quantity = parseInt(quantityInput.value, 10);
			const selectedColor = colorSelect ? colorSelect.value : 'N/A';

			if (quantity > 0) {
				console.log(`Adding to cart: ID=${productId}, Name=${productName}, Price=$${productPrice}, Quantity=${quantity}, Color=${selectedColor}`);
				// In a real e-shop, you'd send an AJAX request to your backend
				// to add this product with its selected options to the user's cart.
				alert(`Added ${quantity} x "${productName}" (${selectedColor}) to cart for $${(quantity * productPrice).toFixed(2)}!`);

				// Optional: Provide temporary visual feedback on the button
				const originalText = addToCartButton.innerHTML; // Store full HTML including icon
				addToCartButton.innerHTML = '<i class="fas fa-check"></i> Added!';
				addToCartButton.disabled = true;
				addToCartButton.style.backgroundColor = '#28a745';

				setTimeout(() => {
					addToCartButton.innerHTML = originalText;
					addToCartButton.disabled = false;
					addToCartButton.style.backgroundColor = ''; // Reset to default via CSS
				}, 2000);
			} else {
				alert('Please select a quantity greater than 0.');
			}
		});
	} else {
		console.warn("Add to cart button or quantity input not found. Add to cart functionality may not work.");
	}
});