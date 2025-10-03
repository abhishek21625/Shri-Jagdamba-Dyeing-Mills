<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shri Jagdamba Dyeing Mills Pvt Ltd | About Us</title>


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
    <section class="brodcam-container custom-overflow">
        <div class="container h-100">
            <div class="inner-brodcam">
                <h1 data-aos="fade-right" data-aos-duration="1500" data-aos-delay="200">About Us</h1>
                <p><a href="index.php">Home</a> &gt; <span>About Us</span></p>
            </div>
        </div>
    </section>

    <!-- about us -->
    <div class="about-us section-padding custom-overflow">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-12" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="400">
                    <img src="images/aboutus-img.jpg" alt="" class="img-fluid rounded shadow-lg"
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
                        global and domestic brands like Target, Zara (Inditex) and W we are known for our unwavering
                        commitment to quality and customer satisfaction. Our dedication to innovation ensures that we
                        deliver tailored solutions and build lasting partnerships based on trust and professionalism.
                    </p>

                </div>
            </div>
        </div>
    </div>

    <style>
        .why-choose-us {
            background: #fff;
        }

        .why-choose-us .main-heading {
            color: var(--primary-color);
        }

        .why-choose-us .para-text {
            font-size: 1rem;
        }

        .why-choose-us .capability-card {
            border-top: 4px solid var(--primary-color);
            background: #faf7f6;
            transition:
                transform 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                background 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                color 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 16px rgba(222, 126, 93, 0.07);
            color: #333;
        }

        .why-choose-us .capability-card:hover {
            transform: translateY(-10px) scale(1.02);
            background: var(--primary-color);
            color: #fff;
        }

        .why-choose-us .capability-card .icon-circle {
            background: var(--primary-color);
            color: #fff;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            transition:
                background 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                color 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .why-choose-us .capability-card:hover .icon-circle {
            background: #fff;
            color: var(--primary-color);
        }

        .why-choose-us .capability-card h5 {
            color: var(--primary-color);
            font-weight: 700;
            transition: color 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .why-choose-us .capability-card:hover h5 {
            color: #fff;
        }

        .why-choose-us .capability-card p {
            transition: color 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .why-choose-us .capability-card:hover p {
            color: #fff;
        }

        .why-choose-us .trusted-partner-box {
            background: var(--primary-color);
            color: #fff;
            display: inline-block;
            font-size: 1.08rem;
            font-weight: 500;
            border-radius: 8px;
        }

        @media (max-width: 767px) {
            .why-choose-us .capability-card {
                margin-bottom: 20px;
            }

            .why-choose-us .para-text {
                font-size: 14px;
            }

        }
    </style>
    <section class="why-choose-us section-padding custom-overflow" data-aos="fade-up" data-aos-duration="1000">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8 text-center" data-aos="fade-down" data-aos-duration="1000">
                    <h2 class="main-heading">Why Choose Us</h2>
                    <p class="para-text">
                        Choosing Shri Jagdamba Dyeing Mills means choosing quality, reliability, and innovation. We go
                        above and beyond to exceed expectations, offering customized solutions, strategic planning, and
                        a relentless focus on customer care. With us, you gain a trusted partner committed to your
                        success.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="capability-card h-100 p-4 rounded">
                        <div class="mb-3">
                            <span class="icon-circle">
                                <i class="fas fa-certificate"></i>
                            </span>
                        </div>
                        <h5 class="mb-2">Uncompromising Quality</h5>
                        <p class="mb-0">Stringent quality control at every stage ensures our fabrics meet the highest
                            standards, giving you peace of mind and confidence in every product.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="capability-card h-100 p-4 rounded">
                        <div class="mb-3">
                            <span class="icon-circle">
                                <i class="fas fa-clock"></i>
                            </span>
                        </div>
                        <h5 class="mb-2">Reliability</h5>
                        <p class="mb-0">We deliver consistently high-quality products on time, every time, thanks to
                            efficient processes and meticulous attention to detail.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="capability-card h-100 p-4 rounded">
                        <div class="mb-3">
                            <span class="icon-circle">
                                <i class="fas fa-lightbulb"></i>
                            </span>
                        </div>
                        <h5 class="mb-2">Innovation</h5>
                        <p class="mb-0">We continuously improve and innovate, adopting new technologies and developing
                            customized solutions to stay ahead in the industry.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="capability-card h-100 p-4 rounded">
                        <div class="mb-3">
                            <span class="icon-circle">
                                <i class="fas fa-sliders-h"></i>
                            </span>
                        </div>
                        <h5 class="mb-2">Customized Solutions</h5>
                        <p class="mb-0">Every client is unique. We tailor our services to your specific needs, ensuring
                            flexibility and satisfaction with every order.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="capability-card h-100 p-4 rounded">
                        <div class="mb-3">
                            <span class="icon-circle">
                                <i class="fas fa-project-diagram"></i>
                            </span>
                        </div>
                        <h5 class="mb-2">Strategic Planning</h5>
                        <p class="mb-0">Our strategic manufacturing planning maximizes efficiency and minimizes lead
                            times, delivering superior results to our clients.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="capability-card h-100 p-4 rounded">
                        <div class="mb-3">
                            <span class="icon-circle">
                                <i class="fas fa-headset"></i>
                            </span>
                        </div>
                        <h5 class="mb-2">Customer Care</h5>
                        <p class="mb-0">Our dedicated team provides prompt, personalized support, building strong,
                            long-lasting relationships based on trust and respect.</p>
                    </div>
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


        // Add smooth scrolling and additional interactions
        document.addEventListener('DOMContentLoaded', function () {
            // Add hover effects for better interactivity
            const cards = document.querySelectorAll('.capability-card');

            cards.forEach(card => {
                card.addEventListener('mouseenter', function () {
                    this.style.transform = 'translateY(-10px) scale(1.02)';
                });

                card.addEventListener('mouseleave', function () {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>

</html>