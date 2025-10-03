<nav class="custom-navbar custom-overflow">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="custom-logo">
            <a href="index.php">
                <img src="images/logo.png" alt="logo" class="embroid-logo" style="filter: brightness(0) invert(1);">
            </a>
        </div>

        <!-- Mobile toggle -->
        <button class="nav-toggle d-md-none" onclick="toggleMobileNav()">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Desktop Nav -->
        <div class="d-none d-md-flex gap-4 align-items-center">
            <a href="index.php" class="nav-link-caps text-white text-decoration-none">Home</a>
            <a href="about.php" class="nav-link-caps text-white text-decoration-none">About</a>
            <a href="products.php" class="nav-link-caps text-white text-decoration-none">Products</a>
            <a href="infrastructure.php" class="nav-link-caps text-white text-decoration-none">Infrastructure</a>
            <a href="sustainability.php" class="nav-link-caps text-white text-decoration-none">Sustainability</a>
            <a href="contact.php" class="nav-link-caps text-white text-decoration-none">Contact</a>

            <!-- From Uiverse.io by mrhyddenn -->
            <a class="main-btn" href="contact.php">
                <span> <i class="fa-solid fa-paper-plane me-2"></i>Enquiry Now</span>
            </a>

        </div>
        <!--  Mobile Menu -->
        <div class="mobile-nav" id="mobileNav">
            <!-- Close Button -->
            <button class="close-btn" onclick="closeMobileNav()">×</button>
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="products.php">Products</a>
            <a href="infrastructure.php">Infrastructure</a>
            <a href="sustainability.php">Sustainability</a>
            <a href="contact.php">Contact</a>
            <a class="main-btn px-3" href="contact.php">
                <span> <i class="fa-solid fa-paper-plane me-2"></i>Enquiry Now</span>
            </a>
        </div>
    </div>
</nav>