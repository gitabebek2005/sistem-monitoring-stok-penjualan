@extends('layouts.marketplace')

@section('content')
<!-- Hero Banner Carousel -->
<section class="hero-carousel-section mb-4">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="1000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="hero-slide" style="background: linear-gradient(135deg, #00aa5b 0%, #155724 100%);">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <h1 class="hero-title animated fadeInLeft">Promo Spesial!</h1>
                                <p class="hero-subtitle animated fadeInLeft">Diskon hingga 50% untuk produk elektronik pilihan</p>
                                <a href="#products" class="btn btn-light btn-lg animated fadeInUp">
                                    <i class="fas fa-shopping-bag"></i> Belanja Sekarang
                                </a>
                            </div>
                            <div class="col-lg-6 text-center animated fadeInRight">
                                <i class="fas fa-laptop fa-8x text-white opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-slide" style="background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <h1 class="hero-title animated fadeInLeft">Produk Original</h1>
                                <p class="hero-subtitle animated fadeInLeft">Jaminan 100% original dengan garansi resmi</p>
                                <a href="#categories" class="btn btn-light btn-lg animated fadeInUp">
                                    <i class="fas fa-th-large"></i> Lihat Kategori
                                </a>
                            </div>
                            <div class="col-lg-6 text-center animated fadeInRight">
                                <i class="fas fa-shield-alt fa-8x text-white opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-slide" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <h1 class="hero-title animated fadeInLeft">Pengiriman Cepat</h1>
                                <p class="hero-subtitle animated fadeInLeft">Gratis ongkir untuk pembelian di atas Rp 500.000</p>
                                <a href="#products" class="btn btn-light btn-lg animated fadeInUp">
                                    <i class="fas fa-truck"></i> Cek Produk
                                </a>
                            </div>
                            <div class="col-lg-6 text-center animated fadeInRight">
                                <i class="fas fa-shipping-fast fa-8x text-white opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Animated Statistics Section -->
<section class="stats-section py-5 bg-white mb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-users fa-3x"></i>
                    </div>
                    <div class="stat-number animated-counter" data-target="1000">0</div>
                    <div class="stat-label">Pelanggan Puas</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-box fa-3x"></i>
                    </div>
                    <div class="stat-number animated-counter" data-target="10000">0</div>
                    <div class="stat-label">Produk Terjual</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-star fa-3x"></i>
                    </div>
                    <div class="stat-number animated-counter" data-target="98">0</div>
                    <div class="stat-label">% Kepuasan</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card text-center">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-headset fa-3x"></i>
                    </div>
                    <div class="stat-number animated-counter" data-target="24">0</div>
                    <div class="stat-label">Jam Support</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Badges Section -->
<section class="trust-badges-section py-4 mb-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-2 col-md-4 col-6 mb-3 mb-md-0">
                <div class="trust-badge">
                    <i class="fas fa-shield-alt fa-2x"></i>
                    <span>Garansi 100%</span>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3 mb-md-0">
                <div class="trust-badge">
                    <i class="fas fa-certificate fa-2x"></i>
                    <span>Original</span>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3 mb-md-0">
                <div class="trust-badge">
                    <i class="fas fa-shipping-fast fa-2x"></i>
                    <span>Pengiriman Cepat</span>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3 mb-md-0">
                <div class="trust-badge">
                    <i class="fas fa-lock fa-2x"></i>
                    <span>Pembayaran Aman</span>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3 mb-md-0">
                <div class="trust-badge">
                    <i class="fas fa-headset fa-2x"></i>
                    <span>Support 24/7</span>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-3 mb-md-0">
                <div class="trust-badge">
                    <i class="fas fa-undo fa-2x"></i>
                    <span>Easy Return</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-us-section py-5 bg-light mb-4">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Kenapa Memilih Kami?</h2>
            <p class="section-subtitle">Kami berkomitmen memberikan pengalaman belanja terbaik untuk Anda</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-check-circle fa-3x"></i>
                    </div>
                    <h4>Produk Refurbish 100%</h4>
                    <p>Semua produk yang kami jual dijamin original dengan garansi resmi dari pabrik</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tags fa-3x"></i>
                    </div>
                    <h4>Harga Terbaik</h4>
                    <p>Kami menawarkan harga kompetitif dengan promo menarik setiap minggunya</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-truck fa-3x"></i>
                    </div>
                    <h4>Pengiriman Cepat</h4>
                    <p>Pengiriman ke seluruh Indonesia dengan tracking real-time</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset fa-3x"></i>
                    </div>
                    <h4>Support 24/7</h4>
                    <p>Tim customer service kami siap membantu Anda kapan saja</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt fa-3x"></i>
                    </div>
                    <h4>Pembayaran Aman</h4>
                    <p>Berbagai metode pembayaran yang aman dan terpercaya</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-undo fa-3x"></i>
                    </div>
                    <h4>Garansi Pengembalian</h4>
                    <p>Garansi pengembalian 7 hari jika produk tidak sesuai</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Flash Sale Section -->
<div class="container mb-4">
    <div class="flash-sale">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-2"><i class="fas fa-bolt"></i> FLASH SALE</h4>
                <p class="mb-0">Diskon hingga 50% untuk produk terpilih!</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="flash-sale-timer justify-content-end">
                    <span>Berakhir dalam:</span>
                    <div class="timer-box" id="hours">23</div>
                    <span>:</span>
                    <div class="timer-box" id="minutes">59</div>
                    <span>:</span>
                    <div class="timer-box" id="seconds">59</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Category Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="category-sidebar">
                <h6 class="mb-3"><i class="fas fa-th-large"></i> Kategori</h6>
                <div id="categoryList">
                    <div class="category-item active" data-category="all">
                        <i class="fas fa-border-all"></i> Semua Produk
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Filter Bar -->
            <div class="filter-bar">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap">
                            <button class="filter-btn active" data-sort="newest">Terbaru</button>
                            <button class="filter-btn" data-sort="popular">Terlaris</button>
                            <button class="filter-btn" data-sort="price-low">Harga Terendah</button>
                            <button class="filter-btn" data-sort="price-high">Harga Tertinggi</button>
                            <button class="filter-btn" data-stock="available">Tersedia</button>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="text-muted">
                            <span class="real-time-indicator"></span>
                            <span id="productCount">0</span> produk ditemukan
                        </span>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="row g-3" id="productsGrid">
                <!-- Loading Spinner -->
                <div class="col-12">
                    <div class="loading-spinner show">
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat produk...</p>
                    </div>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-4">
                <button class="btn btn-outline-success" id="loadMoreBtn" onclick="loadMoreProducts()" style="display: none;">
                    <i class="fas fa-plus"></i> Muat Lebih Banyak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Featured Categories Section -->
<section class="py-5 bg-white mt-5" id="categories">
    <div class="container">
        <h3 class="text-center mb-4">Kategori Populer</h3>
        <div class="row g-3" id="featuredCategories">
            <!-- Categories will be loaded here -->
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section py-5 bg-white mb-4">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Apa Kata Pelanggan Kami?</h2>
            <p class="section-subtitle">Testimoni nyata dari pelanggan yang puas dengan layanan kami</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Produk original dan pengiriman sangat lambat. Sangat puas dengan pelayanan Netsolutions!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div class="author-info">
                            <h6>Budi Santoso</h6>
                            <small>Jakarta</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="testimonial-text">"Harga sangat kompetitif dan customer service sangat responsif. Recommended!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div class="author-info">
                            <h6>Siti Rahayu</h6>
                            <small>Surabaya</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Garansi resmi dan after-sales service yang excellent. Akan belanja lagi di sini!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div class="author-info">
                            <h6>Ahmad Wijaya</h6>
                            <small>Bandung</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section py-5 mb-4" style="background: linear-gradient(135deg, #00aa5b 0%, #155724 100%);">
    <div class="container text-center">
        <h3 class="mb-3 text-white">Dapatkan Penawaran Terbaik</h3>
        <p class="text-white-50 mb-4">Daftar newsletter kami dan dapatkan diskon 10% untuk pembelian pertama</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Masukkan email Anda">
                    <button class="btn btn-light" type="button">Daftar</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Detail Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="productModalLabel">Detail Produk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5">
                        <div class="text-center">
                            <img id="modalProductImage" src="" alt="" class="img-fluid rounded mb-3" style="max-height: 300px;">
                            <div id="modalProductStockBadge" class="badge"></div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <h4 id="modalProductName" class="mb-2"></h4>
                        <p class="text-muted mb-3">SKU: <span id="modalProductSku"></span></p>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Harga Jual:</label>
                            <div id="modalProductSellingPrice" class="fs-4 text-success fw-bold"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Stok Tersedia:</label>
                            <div id="modalProductStock" class="fs-5"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Kategori:</label>
                            <div id="modalProductCategory"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Deskripsi:</label>
                            <p id="modalProductDescription" class="text-muted"></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="fw-bold">Satuan:</label>
                            <span id="modalProductUnit"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success" id="modalAddToCartBtn">
                    <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- WhatsApp Floating Button -->
<a href="https://wa.me/62082361835682" class="whatsapp-float" target="_blank" rel="noopener noreferrer">
    <i class="fab fa-whatsapp"></i>
    <span class="whatsapp-tooltip">Chat dengan kami!</span>
</a>

<!-- Back to Top Button -->
<button id="backToTop" class="back-to-top" onclick="scrollToTop()">
    <i class="fas fa-arrow-up"></i>
</button>
@endsection

@section('scripts')
<script>
    let currentPage = 1;
    let hasMoreProducts = true;
    let currentCategory = 'all';
    let currentSort = 'newest';
    let searchQuery = '';

    // Animated Counters
    function animateCounters() {
        const counters = document.querySelectorAll('.animated-counter');
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            
            updateCounter();
        });
    }

    // Back to Top Button
    function handleScroll() {
        const backToTop = document.getElementById('backToTop');
        if (backToTop) {
            if (window.scrollY > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        }
    }

    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // Initialize animated counters when stats section is visible
    function initCountersOnScroll() {
        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(statsSection);
        }
    }

    // Render categories
    function renderCategories(categories) {
        const categoryList = document.getElementById('categoryList');
        const featuredCategories = document.getElementById('featuredCategories');
        
        // Clear existing categories (keep 'All Products')
        const allProductsItem = categoryList.querySelector('[data-category="all"]');
        categoryList.innerHTML = '';
        if (allProductsItem) {
            categoryList.appendChild(allProductsItem);
            // Add click handler for All Products
            allProductsItem.onclick = () => filterByCategory('all');
        }
        
        // Sidebar categories
        categories.forEach(category => {
            const categoryItem = document.createElement('div');
            categoryItem.className = 'category-item';
            categoryItem.setAttribute('data-category', category.id);
            categoryItem.innerHTML = `
                <i class="fas fa-${getCategoryIcon(category.name)}"></i> ${category.name}
            `;
            categoryItem.onclick = () => filterByCategory(category.id);
            categoryList.appendChild(categoryItem);
        });
        
        // Featured categories
        featuredCategories.innerHTML = categories.slice(0, 6).map(category => `
            <div class="col-md-2 col-sm-4">
                <div class="text-center p-3 border rounded category-card" onclick="filterByCategory('${category.id}')" style="cursor: pointer;">
                    <div class="mb-2">
                        <i class="fas fa-${getCategoryIcon(category.name)} fa-2x" style="color: ${category.color}"></i>
                    </div>
                    <h6>${category.name}</h6>
                    <small class="text-muted">${category.product_count || 0} produk</small>
                </div>
            </div>
        `).join('');
    }

    // Get category icon
    function getCategoryIcon(categoryName) {
        const icons = {
            'Elektronik': 'tv',
            'Komputer & Aksesoris': 'laptop',
            'Networking': 'wifi',
            'Software': 'compact-disc',
            'Aksesoris': 'headphones'
        };
        return icons[categoryName] || 'box';
    }

    // Render products
    function renderProducts(productsData, append = false) {
        const productsGrid = document.getElementById('productsGrid');
        const loadingSpinner = document.querySelector('.loading-spinner');
        
        if (!append) {
            productsGrid.innerHTML = '';
        }
        
        const productsHTML = productsData.map(product => {
            const stockStatus = getStockStatus(product.current_stock, product.min_stock);
            const discount = calculateDiscount(product.purchase_price, product.selling_price);
            
            return `
                <div class="col-lg-4 col-md-6">
                    <div class="product-card" data-product-id="${product.id}">
                        ${product.image ? 
                            `<img src="/storage/products/${product.image}" alt="${product.name}" class="product-image">` :
                            `<div class="product-image">
                                <i class="fas fa-box fa-3x text-muted"></i>
                            </div>`
                        }
                        
                        ${stockStatus === 'out' ? '<div class="product-badge">Habis</div>' : ''}
                        ${stockStatus === 'low' ? '<div class="stock-badge low">Stok Rendah</div>' : ''}
                        ${stockStatus === 'normal' ? `<div class="stock-badge" data-stock-product-id="${product.id}">${product.current_stock} tersisa</div>` : ''}
                        
                        <div class="product-info">
                            <h6 class="product-name">${product.name}</h6>
                            <div class="product-rating">
                                <span class="stars">${generateStars(4.5)}</span>
                                <span class="rating-count">(12)</span>
                            </div>
                            <div class="product-price">Rp ${formatNumber(product.selling_price)}</div>
                            ${discount > 0 ? `<div class="product-original-price">Rp ${formatNumber(product.purchase_price)}</div>` : ''}
                            <div class="product-location">
                                <i class="fas fa-map-marker-alt"></i> Jakarta
                            </div>
                            <div class="d-flex gap-2">
                                <button class="view-btn" onclick="viewProduct(${product.id})">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                                <button class="cart-btn" onclick="addToCart(${product.id})" ${stockStatus === 'out' ? 'disabled' : ''}>
                                    <i class="fas fa-shopping-cart"></i> 
                                    ${stockStatus === 'out' ? 'Stok Habis' : 'Tambah'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        
        // Render immediately without delay
        if (append) {
            productsGrid.insertAdjacentHTML('beforeend', productsHTML);
        } else {
            productsGrid.innerHTML = productsHTML;
        }
        
        loadingSpinner.classList.remove('show');
        updateProductCount(productsData.length);
    }

    // Get stock status
    function getStockStatus(currentStock, minStock) {
        if (currentStock <= 0) return 'out';
        if (currentStock <= minStock) return 'low';
        return 'normal';
    }

    // Calculate discount
    function calculateDiscount(purchasePrice, sellingPrice) {
        return purchasePrice > sellingPrice ? 
            Math.round(((purchasePrice - sellingPrice) / purchasePrice) * 100) : 0;
    }

    // Generate stars
    function generateStars(rating) {
        const fullStars = Math.floor(rating);
        const halfStar = rating % 1 >= 0.5;
        let stars = '';
        
        for (let i = 0; i < fullStars; i++) {
            stars += '★';
        }
        if (halfStar) {
            stars += '☆';
        }
        
        return stars;
    }

    // Format number
    function formatNumber(num) {
        return num.toLocaleString('id-ID');
    }

    // Update product count
    function updateProductCount(count) {
        document.getElementById('productCount').textContent = count;
    }

    // View product details
    function viewProduct(productId) {
        fetch(`/api/products/public?product_id=${productId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const product = data.data;
                    
                    // Populate modal with product data
                    document.getElementById('modalProductImage').src = product.image ? `/storage/products/${product.image}` : '/images/no-image.png';
                    document.getElementById('modalProductImage').alt = product.name;
                    document.getElementById('modalProductName').textContent = product.name;
                    document.getElementById('modalProductSku').textContent = product.sku;
                    document.getElementById('modalProductSellingPrice').textContent = `Rp ${formatNumber(product.selling_price)}`;
                    document.getElementById('modalProductStock').textContent = `${product.current_stock} ${product.unit}`;
                    document.getElementById('modalProductCategory').textContent = product.category;
                    document.getElementById('modalProductDescription').textContent = product.description || 'Tidak ada deskripsi';
                    document.getElementById('modalProductUnit').textContent = product.unit;
                    
                    // Update stock badge
                    const stockBadge = document.getElementById('modalProductStockBadge');
                    if (product.current_stock <= 0) {
                        stockBadge.textContent = 'Habis';
                        stockBadge.className = 'badge bg-danger';
                    } else if (product.current_stock <= product.min_stock) {
                        stockBadge.textContent = 'Stok Rendah';
                        stockBadge.className = 'badge bg-warning';
                    } else {
                        stockBadge.textContent = 'Tersedia';
                        stockBadge.className = 'badge bg-success';
                    }
                    
                    // Update add to cart button
                    const addToCartBtn = document.getElementById('modalAddToCartBtn');
                    addToCartBtn.onclick = () => addToCart(product.id);
                    addToCartBtn.disabled = product.current_stock <= 0;
                    
                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('productModal'));
                    modal.show();
                }
            })
            .catch(error => {
                console.error('Error fetching product details:', error);
            });
    }

    // Add product to cart
    function addToCart(productId) {
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', 1);
        
        fetch('/cart/add', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Berhasil', data.message || 'Produk ditambahkan ke keranjang', 'success');
                // Update cart count immediately from response
                const cartCount = document.getElementById('cartCount');
                if (cartCount && data.cart_count !== undefined) {
                    cartCount.textContent = data.cart_count;
                    cartCount.style.display = data.cart_count > 0 ? 'inline-block' : 'none';
                }
            } else {
                showNotification('Gagal', data.message || 'Gagal menambahkan produk ke keranjang', 'error');
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            showNotification('Error', 'Terjadi kesalahan saat menambahkan produk', 'error');
        });
    }

    // Update cart count in navbar
    function updateCartCount() {
        fetch('/cart')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const cartCount = document.getElementById('cartCount');
                    if (cartCount) {
                        const count = data.cart_count || 0;
                        cartCount.textContent = count;
                        // Show/hide badge based on count
                        if (count > 0) {
                            cartCount.style.display = 'inline-block';
                        } else {
                            cartCount.style.display = 'none';
                        }
                    }
                }
            })
            .catch(error => console.error('Error updating cart count:', error));
    }

    // Show notification
    function showNotification(title, message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            <strong>${title}</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Filter by category
    function filterByCategory(categoryId) {
        currentCategory = categoryId;
        currentPage = 1;
        
        // Update active state
        document.querySelectorAll('.category-item').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelector(`[data-category="${categoryId}"]`).classList.add('active');
        
        loadProducts(false);
    }

    // Sort products
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const sortAttr = this.getAttribute('data-sort');
            const stockAttr = this.getAttribute('data-stock');
            
            if (sortAttr) {
                currentSort = sortAttr;
            }
            
            if (stockAttr === 'available') {
                // Filter by available stock (in stock)
                // This will be handled in the API
                currentSort = 'available';
            }
            
            currentPage = 1;
            loadProducts(false);
        });
    });

    // Load products with filters
    function loadProducts(append = false) {
        const loadingSpinner = document.querySelector('.loading-spinner');
        loadingSpinner.classList.add('show');
        
        let url = `/api/products/public?page=${currentPage}`;
        
        if (currentCategory !== 'all') {
            url += `&category=${currentCategory}`;
        }
        
        if (currentSort) {
            url += `&sort=${currentSort}`;
        }
        
        if (searchQuery) {
            url += `&search=${searchQuery}`;
        }
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderProducts(data.data, append);
                    hasMoreProducts = data.data.length === 15;
                    document.getElementById('loadMoreBtn').style.display = hasMoreProducts ? 'block' : 'none';
                }
            })
            .catch(error => {
                console.error('Error loading products:', error);
                loadingSpinner.classList.remove('show');
            });
    }

    // Load more products
    function loadMoreProducts() {
        currentPage++;
        loadProducts(true);
    }

    // Search functionality
    function searchProducts() {
        searchQuery = document.getElementById('searchInput').value;
        currentPage = 1;
        loadProducts(false);
    }

    // Update search input from navbar when page loads with search parameter
    function updateSearchInputFromURL() {
        const urlParams = new URLSearchParams(window.location.search);
        const searchParam = urlParams.get('search');
        const categoryParam = urlParams.get('category');
        
        if (searchParam) {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = searchParam;
                searchQuery = searchParam;
            }
        }
        
        if (categoryParam && categoryParam !== 'all') {
            currentCategory = categoryParam;
        }
    }

    // Flash sale timer
    function startFlashSaleTimer() {
        let hours = 23;
        let minutes = 59;
        let seconds = 59;
        
        setInterval(() => {
            seconds--;
            if (seconds < 0) {
                seconds = 59;
                minutes--;
                if (minutes < 0) {
                    minutes = 59;
                    hours--;
                    if (hours < 0) {
                        hours = 23;
                    }
                }
            }
            
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        }, 1000);
    }

    // Load categories from API
    function loadCategories() {
        fetch('/api/categories/public')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderCategories(data.data);
                }
            })
            .catch(error => console.error('Error loading categories:', error));
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        startFlashSaleTimer();
        loadCategories();
        updateSearchInputFromURL();
        loadProducts();
        initCountersOnScroll();
        
        // Add scroll event listener for back to top button
        window.addEventListener('scroll', handleScroll);
    });

    // Real-time product updates (images and stock)
    let previousProductsData = [];

    function updateProductsRealtime(productsData) {
        productsData.forEach(product => {
            const productCard = document.querySelector(`.product-card[data-product-id="${product.id}"]`);
            
            if (productCard) {
                const prevProduct = previousProductsData.find(p => p.id === product.id);
                
                // Update image if changed
                const imageContainer = productCard.querySelector('.product-image');
                if (imageContainer) {
                    const currentImage = imageContainer.tagName === 'IMG' ? imageContainer.src : null;
                    const newImageUrl = product.image ? `/storage/products/${product.image}` : null;
                    
                    if (product.image && (!currentImage || !currentImage.includes(product.image))) {
                        // Image changed or added - update with animation
                        const newImg = document.createElement('img');
                        newImg.src = `${newImageUrl}?t=${Date.now()}`;
                        newImg.alt = product.name;
                        newImg.className = 'product-image product-image-update';
                        newImg.style.opacity = '0';
                        newImg.style.transform = 'scale(0.8)';
                        newImg.style.transition = 'all 0.5s ease';
                        
                        imageContainer.parentNode.replaceChild(newImg, imageContainer);
                        
                        // Fade in animation
                        setTimeout(() => {
                            newImg.style.opacity = '1';
                            newImg.style.transform = 'scale(1)';
                        }, 50);
                    } else if (!product.image && currentImage) {
                        // Image removed - show placeholder
                        const placeholder = document.createElement('div');
                        placeholder.className = 'product-image';
                        placeholder.innerHTML = '<i class="fas fa-box fa-3x text-muted"></i>';
                        imageContainer.parentNode.replaceChild(placeholder, imageContainer);
                    }
                }
                
                // Update stock badge
                const stockBadge = productCard.querySelector('.stock-badge, [data-stock-product-id]');
                if (stockBadge) {
                    const oldStock = parseInt(stockBadge.textContent) || 0;
                    const newStock = product.current_stock;
                    
                    if (oldStock !== newStock) {
                        const stockStatus = newStock <= 0 ? 'out' : (newStock <= product.min_stock ? 'low' : 'normal');
                        
                        stockBadge.textContent = stockStatus === 'out' ? 'Habis' : 
                                                (stockStatus === 'low' ? 'Stok Rendah' : `${newStock} tersisa`);
                        stockBadge.className = `stock-badge ${stockStatus === 'out' ? 'out' : (stockStatus === 'low' ? 'low' : '')}`;
                        stockBadge.setAttribute('data-stock-product-id', product.id);
                        
                        // Add animation
                        stockBadge.style.transform = 'scale(1.2)';
                        setTimeout(() => stockBadge.style.transform = 'scale(1)', 300);
                        
                        // Update button state
                        const cartBtn = productCard.querySelector('.cart-btn');
                        if (cartBtn) {
                            if (stockStatus === 'out') {
                                cartBtn.disabled = true;
                                cartBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Stok Habis';
                            } else {
                                cartBtn.disabled = false;
                                cartBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Tambah ke Keranjang';
                            }
                        }
                        
                        // Show notification
                        if (stockStatus === 'low' && prevProduct && prevProduct.current_stock > product.min_stock) {
                            showNotification('Stok Rendah', `Stok ${product.name} tersisa ${newStock} unit`, 'warning');
                        }
                    }
                }
            }
        });
        
        previousProductsData = productsData;
    }

    // Fetch and update products periodically
    function fetchProductsUpdate() {
        fetch('/api/products/public?realtime=1')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateProductsRealtime(data.data);
                }
            })
            .catch(error => console.error('Error updating products:', error));
    }

    // Initial load
    fetch('/api/products/public?realtime=1')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                previousProductsData = data.data;
            }
        });

    // Update every 5 seconds for real-time feel
    setInterval(fetchProductsUpdate, 5000);

    // Add CSS for image update animation and view button
    const style = document.createElement('style');
    style.textContent = `
        .product-image-update {
            animation: imageUpdatePulse 0.5s ease;
        }
        
        @keyframes imageUpdatePulse {
            0% { opacity: 0; transform: scale(0.8); }
            50% { transform: scale(1.05); }
            100% { opacity: 1; transform: scale(1); }
        }
        
        .stock-badge {
            transition: all 0.3s ease;
        }
        
        .view-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            flex: 1;
        }
        
        .view-btn:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .view-btn:active {
            transform: translateY(0);
        }
    `;
    document.head.appendChild(style);
</script>
@endsection
