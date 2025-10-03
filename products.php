<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shri Jagdamba Dyeing Mills Pvt Ltd | Products</title>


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
    <section class="prod-hero-container custom-overflow">
        <div class="container h-100">
            <div class="inner-brodcam">
                <h1 data-aos="fade-right" data-aos-duration="1500" data-aos-delay="200">Products</h1>
                <p><a href="index.php">Home</a> &gt; <span>Products</span></p>
            </div>
        </div>
    </section>

    <!-- product card container -->
    <section class="product-card-container section-padding custom-overflow">
        <div class="container">
            <h2 class="main-heading text-center">Products & Services</h2>
            <p class="para-text text-center" data-aos="fade-down-left" data-aos-duration="700">At Shri Jagdamba Dyeing
                Mills, we provide job
                work dyeing services to our
                customers where
                the fabric is provided by customer and we do only dyeing.

                We also have a sale model where we provide ready to cut dyed & finished fabric to our customers.

                We offer a diverse range of high-quality polyester fabrics to meet the needs of our discerning
                clientele.
                Our Polyester fabrics stands out for its sturdy construction and exceptional durability and is greatly
                used
                in High Fashion beaded and Embroidery Garments.</p>

            <div class="inner-container-product-card mt-4">
                <div class="row g-3">
                    <?php
                    $products = [
                        [
                            'title' => 'Cotton Cambrics, Voiles & Popline',
                            'image' => 'images/p1.webp',
                            'link' => 'product-details.php', // No link
                        ],
                        [
                            'title' => 'Cotton Dobbys of various weights(GSM100-GSM200)',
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
                            'title' => 'Cotton Schiffly Embroidery Fabric',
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
                        [
                            'title' => 'Rayon Plain (different weights)',
                            'image' => 'images/p1.webp',
                            'link' => 'product-details.php', // No link
                        ],
                        [
                            'title' => 'Rayon Dobbys',
                            'image' => 'images/p2.webp',
                            'link' => 'product-details.php',
                        ],
                        [
                            'title' => 'Rayon Twills',
                            'image' => 'images/p3.jpg',
                            'link' => 'product-details.php',
                        ],
                        [
                            'title' => 'Polyester Satins',
                            'image' => 'images/p4.jpg',
                            'link' => 'product-details.php',
                        ],
                        [
                            'title' => 'Polyester Mesh',
                            'image' => 'images/polyester mesh.jpg',
                            'link' => 'product-details.php',
                        ],
                        [
                            'title' => 'Polyester Knit (GSM 80-GSM 180)',
                            'image' => 'images/p6.jpeg',
                            'link' => 'product-details.php',
                        ],
                        [
                            'title' => 'Polyester Moss Fabrics',
                            'image' => 'images/p7.jpeg',
                            'link' => 'product-details.php',
                        ],
                        [
                            'title' => 'Polyester Georgettes',
                            'image' => 'images/p8.jpg',
                            'link' => 'product-details.php',
                        ],
                        [
                            'title' => 'Polyester Chiffons',
                            'image' => 'images/p4.jpg',
                            'link' => 'product-details.php',
                        ],
                    ];
                    ?>
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-4 col-lg-3 col-12">
                            <div class="pro-card">
                                <div class="custom-product-image">
                                    <img src="<?= $product['image'] ?>" alt="Product" class="img-fluid">
                                    <div class="product-title"><?= $product['title'] ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>





    <!-- all service -->
    <?php include_once 'all-service.php'; ?>


    <!-- footer -->
    <?php include 'footer.php' ?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/typeit@8.7.1/dist/index.umd.js"></script>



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



    </script>
</body>

</html>