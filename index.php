<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shri Jagdamba Dyeing Mills Pvt Ltd</title>


    <!--  Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- font awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <!-- animated css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <link rel="shortcut icon" href="images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- navbar -->
    <?php include_once 'navbar.php'; ?>


    <!-- hero section -->
    <section class="hero-section custom-overflow ">
        <!-- Swiper -->
        <div class="swiper my-swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide my-swiper-slide">
                    <!-- <img src="images/bg1.webp" alt="Banner 1"> -->
                    <!--  Background Video -->
                    <video class="hero-video" autoplay muted loop playsinline>
                        <source src="images/JDD DRAFT 1.1.mp4" type="video/mp4" />
                        Your browser does not support HTML5 video.
                    </video>
                </div>
                <!-- <div class="swiper-slide my-swiper-slide">
                    <img src="images/bg1.webp" alt="Banner 2">
                </div>
                <div class="swiper-slide my-swiper-slide">
                    <img src="images/bg1.webp" alt="Banner 3">
                </div> -->

            </div>

            <!-- Navigation & Pagination -->
            <!-- <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-pagination"></div> -->
        </div>

        <!-- Overlay -->
        <div class="overlay"></div>

        <!-- Hero Text -->
        <div class="hero-content container">
            <div class="inner-hero">
                <h1 id="fadeDownText" class="animate__animated animate__backInRight">Shri Jagdamba </h1>
                <h2 id="typed-h2" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1200"><span>
                        Dyeing Mills</span> Pvt Ltd</h2>
                <p data-aos="fade-right" data-aos-delay="500" data-aos-duration="1500" class="text-center">Trusted by
                    Leading Brands for
                    Quality Dyeing & Finishing</p>

                <!-- From Uiverse.io by mrhyddenn -->
                <a class="main-btn" href="contact.php">
                    <span>Contact Us</span>
                </a>


            </div>
        </div>
    </section>

    <!-- all service -->
    <?php include_once 'all-service.php'; ?>

    <!-- about us -->
    <div class="about-us section-padding custom-overflow">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-12" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="400">
                    <img src="images/about-img.jpg" alt="" class="img-fluid rounded shadow-lg"
                        style="object-fit: cover; width: 100%;">
                </div>
                <div class="col-md-6 col-12 d-flex flex-column justify-content-center align-items-start gap-3"
                    data-aos="fade-left" data-aos-easing="linear" data-aos-duration="400">
                    <h2 class="main-heading">About Us</h2>
                    <p>
                        Established in 2000 under Mr R.K Sachdeva’s leadership, Shri Jagdamba Dyeing Mills has become a
                        leading name in fabric dyeing, handling over 100,000 meters of Solid Dyed fabric daily. Located
                        strategically in the NCR Region, our state of the art facility processes diverse fabrics – from
                        cotton to polyester to rayon to nylon with great precision and efficiency.
                    </p>
                    <p>Trusted by vendors of
                        global and domestic brands like Target, Zara (Inditex) and W , we are known for our unwavering
                        commitment to quality and customer satisfaction. Our dedication to innovation ensures that we
                        deliver tailored solutions and build lasting partnerships based on trust and professionalism.
                    </p>
                    <!-- From Uiverse.io by mrhyddenn -->
                    <a class="main-btn" href="about.php">
                        <span>View More <i class="fa-solid fa-arrow-right-long ms-2"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- our client -->
    <section class="our-client-sec section-padding custom-overflow">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 col-12">
                    <h2 class="main-heading" data-aos="fade-right" data-aos-duration="800">Our <span>Client</span> </h2>
                    <p class="para-text" data-aos="fade-right" data-aos-duration="800">Over the years, Shri Jagdamba
                        Dyeing Mills has had the esteemed privilege of serving a prestigious clientele that encompasses
                        some of the most prominent names in the garment manufacturing & export industry. </p>
                </div>
                <div class="col-md-9 col-12">
                    <div class="client-container">
                        <?php
                        $clientImages = [];

                        // Add images from 1.png to 12.png
                        for ($i = 1; $i <= 12; $i++) {
                            $clientImages[] = "images/client/{$i}.png";
                        }

                        $delay = 0;
                        foreach ($clientImages as $index => $src) {
                            // Apply data-aos-delay every third image (optional logic, modify as needed)
                            $aosDelay = $index > 1 ? ' data-aos-delay="' . $delay . '"' : '';
                            echo '<div class="client-box" data-aos="fade-up-left" data-aos-duration="1000"' . $aosDelay . '>';
                            echo '<img src="' . $src . '" alt="img" class="img-fluid"' . ($index == 0 ? ' style="height:100%;"' : '') . '>';
                            echo '</div>';

                            // Increase delay every image (optional)
                            $delay += 200;
                        }
                        ?>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- product section -->

    <section class="section-padding product-container custom-overflow">
        <div class="container">
            <h2 class="main-heading text-center" data-aos="fade-right" data-aos-duration="700">Products & Services
                </span></h2>
            <p class="para-text text-center mx-auto" data-aos="fade-left" data-aos-duration="1200">
                World class Fabric Dyeing Services that meet the demand of global fashion buyers etc. Additionally, we have a sales model that supplies ready-to-cut, dyed and finished fabric. Our diverse range of high-quality polyester fabrics is known for its sturdy
                construction and exceptional durability, making them ideal for high fashion, beaded, and embroidery
                garments.
            </p>
        </div>

        <?php
        $products = [
            [
                'title' => 'Cotton Cambrics, Voiles & Popline(GSM100-GSM200)',
                'image' => 'images/p1.webp',
                'link' => 'product-details.php', // No link
            ],
            [
                'title' => 'Cotton Dobbys of various weights',
                'image' => 'images/p2.webp',
                'link' => 'product-details.php',
            ],
            [
                'title' => 'Cotton Double Cloth',
                'image' => 'images/p3.jpg',
                'link' => 'product-details.php',
            ],
            [
                'title' => 'Cotton Crepes',
                'image' => 'images/p4.jpg',
                'link' => 'product-details.php',
            ],
            [
                'title' => 'Cotton Fabric Dyeing',  // Cotton Fabric Dyeing
                'image' => 'images/p5.webp',
                'link' => 'product-details.php',
            ],
            [
                'title' => 'Viscose Georgettes',
                'image' => 'images/p6.jpeg',
                'link' => 'product-details.php',
            ],
            [
                'title' => 'Viscose Satins',
                'image' => 'images/p7.jpeg',
                'link' => 'product-details.php',
            ],
            [
                'title' => 'Viscose Crepes',
                'image' => 'images/p8.jpg',
                'link' => 'product-details.php',
            ],
        ];
        ?>

        <div class="product-card-box">
            <div class="custom-product-slider-section container">
                <div class="custom-swiper-container swiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($products as $product): ?>
                            <div class="swiper-slide">
                                <div class="custom-product-card">
                                    <?php if (!empty($product['link'])): ?>
                                        <a href="javascript:void(0);">
                                        <?php endif; ?>
                                        <div class="custom-product-image">
                                            <img src="<?= $product['image'] ?>" alt="Product" class="img-fluid">
                                            <div class="product-title"><?= $product['title'] ?></div>
                                            <div class="custom-overlay">
                                                <div class="custom-overlay-text">
                                                    <?= $product['title'] ?><br>
                                                    <span class="mt-2"><i class="fa-solid fa-arrow-right"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if (!empty($product['link'])): ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center">
                <a class="main-btn" href="products.php">
                    <span>View All <i class="fa-solid fa-arrow-right-long ms-2"></i></span>
                </a>
            </div>

        </div>

    </section>


    <!-- certificates -->
    <section class="certificates-container section-padding custom-overflow">
        <div class="container">
            <h2 class="main-heading text-center" data-aos="fade-right" data-aos-duration="700">
                <span>COMPLIANCE
                    CERTIFIED</span>
            </h2>
            <p class="para-text text-center" data-aos="fade-left" data-aos-duration="1200">
                At Shri Jagdmaba Dyeing Mills we are committed to creating a bright and sustainable future. We embrace
                environmental friendly practices in our operations which reduce our carbon footprint.
            </p>
            <div class="certificate-card-box">
                <div class="cr-card" data-aos="fade-up-left" data-aos-duration="1000">
                    <img src="images/cr1.png" alt="img" class="img-fluid">
                </div>
                <div class="cr-card" data-aos="fade-up-left" data-aos-duration="1000" data-aos-delay="200">
                    <img src="images/cr2.jpg" alt="img" class="img-fluid">
                </div>
                <div class="cr-card" data-aos="fade-up-left" data-aos-duration="1000" data-aos-delay="400">
                    <img src="images/cr3.jpg" alt="img" class="img-fluid">
                </div>
                <div class="cr-card" data-aos="fade-up-left" data-aos-duration="1000" data-aos-delay="600">
                    <img src="images/cr4.png" alt="img" class="img-fluid">
                </div>
                <div class="cr-card" data-aos="fade-up-left" data-aos-duration="1000" data-aos-delay="800">
                    <img src="images/cr5.png" alt="img" class="img-fluid">
                </div>
                <div class="cr-card" data-aos="fade-up-left" data-aos-duration="1000" data-aos-delay="800">
                    <img src="images/cr6.png" alt="img" class="img-fluid">
                </div>


            </div>
        </div>
    </section>

    <!-- footer code -->
    <?php include_once 'footer.php'; ?>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/typeit@8.7.1/dist/index.umd.js"></script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    <!-- AOS JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();

        function closeMobileNav() {
            const nav = document.getElementById("mobileNav");
            nav.classList.toggle("show");
        }

        function toggleMobileNav() {
            const nav = document.getElementById("mobileNav");
            nav.classList.toggle("show");
        }

        // Hero banner swiper
        const heroSwiper = new Swiper('.my-swiper-container', {
            slidesPerView: 1,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            }
        });

        // Product slider swiper
        const productSwiper = new Swiper('.custom-swiper-container', {
            loop: true,
            speed: 3000, // Increase speed for smoother scroll
            slidesPerView: 4,
            spaceBetween: 20,
            autoplay: {
                delay: 3000, // No delay between transitions
                disableOnInteraction: false,
            },
            freeMode: true,
            freeModeMomentum: false,
            grabCursor: true,
            allowTouchMove: true,
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                992: {
                    slidesPerView: 3
                },
                1200: {
                    slidesPerView: 4
                }
            }
        });
    </script>
</body>

</html>