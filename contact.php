<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shri Jagdamba Dyeing Mills Pvt Ltd | Contact Us</title>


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
    <section class="contact-hero-container custom-overflow">
        <div class="container h-100">
            <div class="inner-brodcam">
                <h1 data-aos="fade-right" data-aos-duration="1500" data-aos-delay="200">Contact Us</h1>
                <p><a href="index.php">Home</a> &gt; <span>Contact Us</span></p>
            </div>
        </div>
    </section>

    <style>
        .contact-section {
            background: linear-gradient(135deg, #fff 60%, #ffe5d6 100%);
            position: relative;
            z-index: 1;
        }

        .contact-section::before {
            content: "";
            position: absolute;
            top: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            /* background: radial-gradient(circle, #de7e5d33 60%, transparent 100%); */
            z-index: 0;
            pointer-events: none;
        }

        .contact-section .main-heading {
            color: var(--primary-color);
            font-size: 2.7rem;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 8px #de7e5d22;
        }

        .contact-section .para-text {
            color: #555;
            font-size: 1.15rem;
            margin-bottom: 0;
        }

        .contact-info-box,
        .contact-form-box {
            background: #fff;
            box-shadow: 0 8px 32px rgba(222, 126, 93, 0.10), 0 2px 16px rgba(0, 0, 0, 0.07);
            border-radius: 18px;
            border-top: 5px solid var(--primary-color);
            padding: 2.2rem 2rem 2rem 2rem;
            height: 100%;
            position: relative;
            z-index: 2;
            transition: box-shadow 0.3s;
        }

        .contact-info-box:hover,
        .contact-form-box:hover {
            box-shadow: 0 12px 36px rgba(222, 126, 93, 0.18), 0 4px 24px rgba(0, 0, 0, 0.10);
        }

        .contact-info-box h5,
        .contact-form-box h5 {
            color: var(--primary-color);
            font-weight: 800;
            letter-spacing: 0.5px;
            font-size: 1.3rem;
        }

        .contact-info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            gap: 1.1rem;
            position: relative;
        }

        .contact-info-item:last-child {
            margin-bottom: 0;
        }

        .contact-info-icon {
            /* background: linear-gradient(135deg, var(--primary-color) 60%, #fff0e7 100%); */
            background: var(--primary-color);
            color: #fff;
            font-size: 1.7rem;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px #de7e5d22;
            margin-top: 2px;
            flex-shrink: 0;
            transition: background 0.2s, color 0.2s;
        }

        .contact-info-item:hover .contact-info-icon {
            background: #fff;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .contact-info-link {
            color: var(--primary-color);
            /* text-decoration: underline; */
            word-break: break-all;
            font-weight: 600;
            transition: color 0.2s;
        }

        .contact-info-link:hover {
            color: #c96a4a;
            text-decoration: underline;
        }

        .contact-info-box strong {
            font-size: 1.08rem;
            color: #222;
            font-weight: 700;
        }

        .contact-form-box .form-label {
            font-weight: 600;
            color: var(--primary-color);
            letter-spacing: 0.2px;
        }

        .contact-form-box .form-control {
            border-radius: 8px;
            border: 1.5px solid #f3d2c2;
            background: #fff9f6;
            font-size: 1rem;
            padding: 0.7rem 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .contact-form-box .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.18rem rgba(222, 126, 93, .13);
            background: #fff;
        }

        .contact-form-box .btn {
            background: linear-gradient(90deg, var(--primary-color) 60%, #c96a4a 100%);
            color: #fff;
            font-weight: 700;
            border: none;
            border-radius: 25px;
            padding: 0.7rem 2.2rem;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px #de7e5d22;
            transition: background 0.2s, box-shadow 0.2s, transform 0.15s;
            margin-top: 0.5rem;
        }

        .contact-form-box .btn:hover {
            background: linear-gradient(90deg, #c96a4a 60%, var(--primary-color) 100%);
            box-shadow: 0 4px 16px #de7e5d33;
            transform: translateY(-2px) scale(1.03);
        }

        .contact-form-box .form-control,
        .contact-form-box .form-label {
            margin-bottom: 0.5rem;
        }

        .contact-form-box textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .contact-form-box .input-group {
            margin-bottom: 1rem;
        }

        .contact-map-box {
            border-top: 5px solid var(--primary-color);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(222, 126, 93, 0.10), 0 2px 16px rgba(0, 0, 0, 0.07);
            margin-top: 0.5rem;
            position: relative;
            z-index: 2;
        }

        .contact-map-box iframe {
            filter: grayscale(0.15) contrast(1.08) brightness(1.05);
            transition: filter 0.3s;
        }

        .contact-map-box:hover iframe {
            filter: grayscale(0) contrast(1.15) brightness(1.08);
        }

        /* Decorative shapes */
        .contact-section .decor-shape {
            position: absolute;
            z-index: 0;
            opacity: 0.13;
            pointer-events: none;
        }

        .contact-section .decor-shape.shape1 {
            top: 10%;
            left: 2%;
            width: 80px;
            height: 80px;
            background: url('images/shape1.svg') no-repeat center/contain;
        }

        .contact-section .decor-shape.shape2 {
            bottom: 5%;
            right: 3%;
            width: 100px;
            height: 100px;
            background: url('images/shape2.svg') no-repeat center/contain;
        }

        @media (max-width: 991.98px) {

            .contact-info-box,
            .contact-form-box {
                padding: 1.2rem;
            }

            .contact-section .main-heading {
                font-size: 2.1rem;
            }
        }

        @media (max-width: 767.98px) {
            .contact-section .main-heading {
                font-size: 1.5rem;
            }

            .contact-map-box {
                height: 220px;
            }

            .contact-section .decor-shape {
                display: none;
            }
        }
    </style>
    <section class="contact-section section-padding custom-overflow position-relative">
        <span class="decor-shape shape1"></span>
        <span class="decor-shape shape2"></span>
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="main-heading animate__animated animate__fadeInDown" data-aos="fade-right"
                        data-aos-duration="1200" data-aos-delay="100">Get in Touch</h2>
                    <p class="para-text animate__animated animate__fadeInUp" data-aos="fade-left"
                        data-aos-duration="1200" data-aos-delay="200">
                        We'd love to hear from you! Reach out for any queries, feedback, or business inquiries.
                    </p>
                </div>
            </div>
            <div class="row g-5 align-items-stretch">
                <!-- Contact Info -->
                <div class="col-lg-5">
                    <div class="contact-info-box h-100 animate__animated animate__fadeInLeft" data-aos="fade-up"
                        data-aos-duration="1200" data-aos-delay="200">
                        <h5 class="mb-4">Contact Information</h5>
                        <p class="para-text mb-5">We'd love to hear from you! Reach out for any queries, feedback, or
                            business inquiries.</p>
                        <div class="contact-info-item">
                            <span class="contact-info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </span>
                            <div>
                                <strong>Address</strong>
                                <div>14/5, Mathura Road, Mile Stone Sector 31, Faridabad, Haryana-121003</div>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <span class="contact-info-icon">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <div>
                                <strong>Email</strong>
                                <div>
                                    <a href="mailto:shrijagdamba@gmail.com"
                                        class="contact-info-link">shrijagdamba@gmail.com</a>
                                </div>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <span class="contact-info-icon">
                                <i class="fas fa-phone"></i>
                            </span>
                            <div>
                                <strong>Phone</strong>
                                <div>
                                    <a href="tel:01294127004" class="contact-info-link">0129-4127004</a>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="contact-info-item">
                            <span class="contact-info-icon">
                                <i class="fas fa-clock"></i>
                            </span>
                            <div>
                                <strong>Working Hours</strong>
                                <div>Mon - Sat: 9:00 AM - 7:00 PM</div>
                            </div>
                        </div> -->
                    </div>
                </div>
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form-box h-100 animate__animated animate__fadeInRight" data-aos="fade-up"
                        data-aos-duration="1200" data-aos-delay="300">
                        <h5 class="mb-4">Send Us a Message</h5>
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Your Name</label>
                                    <input type="text" class="form-control" id="name" placeholder="Enter your name"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Your Email</label>
                                    <input type="email" class="form-control" id="email" placeholder="Enter your email"
                                        required>
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" placeholder="Subject" required>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" rows="3"
                                        placeholder="Type your message here..." required></textarea>
                                </div>
                                <div class="col-12 ">
                                    <button type="submit" class="main-btn">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            <!-- Map Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="contact-map-box animate__animated animate__fadeInUp" data-aos="fade-up"
                        data-aos-duration="1200" data-aos-delay="400">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3508.043399164439!2d77.31527229999999!3d28.4481081!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cdd7c29732733%3A0x2115f813ea3c4302!2sShri%20jagdamba%20dyeing%20mills%20pvt%20ltd!5e0!3m2!1sen!2sin!4v1759491495887!5m2!1sen!2sin"
                            width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" title="Our Location"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>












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