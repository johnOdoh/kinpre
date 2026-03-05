@extends('layouts.public')

@section('content')
    <main class="main">

    <!-- Hero Section -->
    <section id="home" class="hero section dark-background">

        <img src="assets/img/hero-bg.jpg" alt="" data-aos="fade-in">

        <div class="container d-flex flex-column align-items-center">
        <h2 data-aos="fade-up" data-aos-delay="100">PLAN. LAUNCH. GROW.</h2>
        <p data-aos="fade-up" data-aos-delay="200">Empowering young, energetic, and enterprising minds in Nigeria</p>
        <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
            <a href="#about" class="btn-get-started">Get Started</a>
            <a href="https://www.youtube.com/watch?v=Y7f98" class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Watch Video</span></a>
        </div>
        </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
        <h2>About Us</h2>
        <p>About Kinpre Global Ventures<br></p>
        </div><!-- End Section Title -->

        <div class="container">

        <div class="row gy-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <img src="assets/img/about.jpg" class="img-fluid rounded-4 mb-4" alt="">
            <h3 class="keyword">Overview</h3>
            <p>Born out of passion to enable and empower the young, energetic, and enterprising minds in nigeria, relatively bridging the unemployment gap and meaningfully contributing to the gross domestic product of the country, and improving its global outlook. <span class="text-uppercase">Kinpre Global Ventures</span> is a conglomerate that embodies various concepts and corporate attributes.</p>
            <p>Temporibus nihil enim deserunt sed ea. Provident sit expedita aut cupiditate nihil vitae quo officia vel. Blanditiis eligendi possimus et in cum. Quidem eos ut sint rem veniam qui. Ut ut repellendus nobis tempore doloribus debitis explicabo similique sit. Accusantium sed ut omnis beatae neque deleniti repellendus.</p>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
            <div class="content ps-0 ps-lg-5">
                <h3 class="keyword">Objectives</h3>
                <p class="fst-italic">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                magna aliqua.
                </p>
                <ul>
                <li><i class="bi bi-check-circle-fill"></i> <span>Ullamco laboris nisi ut aliquip ex ea commodo consequat.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Duis aute irure dolor in reprehenderit in voluptate velit.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate trideta storacalaperda mastiro dolore eu fugiat nulla pariatur.</span></li>
                </ul>
                <p>
                Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident
                </p>

                <div class="position-relative mt-4">
                <img src="assets/img/together.png" class="img-fluid rounded-4" alt="">
                {{-- <a href="https://www.youtube.com/watch?v=Y7f98" class="glightbox pulsating-play-btn"></a> --}}
                </div>
            </div>
            </div>
        </div>

        </div>

    </section><!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section light-background">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

            <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
                <i class="bi bi-emoji-smile color-blue flex-shrink-0"></i>
                <div>
                <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1" class="purecounter"></span>
                <p>Happy Clients</p>
                </div>
            </div>
            </div><!-- End Stats Item -->

            <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
                <i class="bi bi-journal-richtext color-orange flex-shrink-0"></i>
                <div>
                <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="1" class="purecounter"></span>
                <p>Projects</p>
                </div>
            </div>
            </div><!-- End Stats Item -->

            <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
                <i class="bi bi-headset color-green flex-shrink-0"></i>
                <div>
                <span data-purecounter-start="0" data-purecounter-end="1463" data-purecounter-duration="1" class="purecounter"></span>
                <p>Hours Of Support</p>
                </div>
            </div>
            </div><!-- End Stats Item -->

            <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
                <i class="bi bi-people color-pink flex-shrink-0"></i>
                <div>
                <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1" class="purecounter"></span>
                <p>Hard Workers</p>
                </div>
            </div>
            </div><!-- End Stats Item -->

        </div>

        </div>

    </section><!-- /Stats Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
        <h2>Services</h2>
        <p>Featured Services<br></p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-5">

                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="service-item">
                        <div class="img">
                            <img src="{{ asset('assets/img/service-1.png') }}" class="img-fluid" alt="">
                        </div>
                        <div class="details position-relative">
                            <div class="icon">
                                <i class="bi bi-activity"></i>
                            </div>
                            <a href="{{ route('service.ngo') }}" class="stretched-link">
                                <h3>NGO</h3>
                            </a>
                            <p>As a non-governmental organisation, the Kinpre Group has an array of unique endeavours aimed at poverty alleviation and improved living standard of the populace.</p>
                        </div>
                    </div>
                </div><!-- End Service Item -->

                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="300">
                    <div class="service-item">
                        <div class="img">
                            <img src="{{ asset('assets/img/service-2.png') }}" class="img-fluid" alt="">
                        </div>
                        <div class="details position-relative">
                            <div class="icon">
                                <i class="bi bi-briefcase"></i>
                            </div>
                            <a href="{{ route('service.business-franchise') }}" class="stretched-link">
                                <h3>Business Franchise</h3>
                            </a>
                            <p>This aspect entails obtaining proprietary business knowledge, process and trademark of local and international business brands; thereby ensuring the sale and distribution of premium goods at affordable prices.</p>
                        </div>
                    </div>
                </div><!-- End Service Item -->

                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
                    <div class="service-item">
                        <div class="img">
                            <img src="{{ asset('assets/img/service-3.png') }}" class="img-fluid" alt="">
                        </div>
                        <div class="details position-relative">
                            <div class="icon">
                                <i class="bi bi-building"></i>
                            </div>
                            <a href="{{ route('service.real-estate') }}" class="stretched-link">
                                <h3>Real Estate</h3>
                            </a>
                            <p>Kinpre Group also has subsidiaries involved in the acquisition and management of properties - consistiong of lands and the buildings on them, along with their natural resources.</p>
                        </div>
                    </div>
                </div><!-- End Service Item -->

                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="400">
                    <div class="service-item">
                        <div class="img">
                            <img src="{{ asset('assets/img/service-4.png') }}" class="img-fluid" alt="">
                        </div>
                        <div class="details position-relative">
                            <div class="icon">
                                <i class="bi bi-cash"></i>
                            </div>
                            <a href="{{ route('service.financial-services') }}" class="stretched-link">
                                <h3>Financial Services</h3>
                            </a>
                            <p>The venture also offers a wide range of financial administration and support services.</p>
                        </div>
                    </div>
                </div><!-- End Service Item -->

            </div>

        </div>

    </section><!-- /Services Section -->

    <!-- Clients Section -->
    <section id="clients" class="clients section light-background">

        <div class="container" data-aos="fade-up">

        <div class="row gy-4">

            <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="{{ asset('assets/img/clients/client-1.png') }}" class="img-fluid" alt="">
            </div><!-- End Client Item -->

            <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="{{ asset('assets/img/clients/client-2.png') }}" class="img-fluid" alt="">
            </div><!-- End Client Item -->

            <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="{{ asset('assets/img/clients/client-3.png') }}" class="img-fluid" alt="">
            </div><!-- End Client Item -->

            <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="{{ asset('assets/img/clients/client-4.png') }}" class="img-fluid" alt="">
            </div><!-- End Client Item -->

            <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="{{ asset('assets/img/clients/client-5.png') }}" class="img-fluid" alt="">
            </div><!-- End Client Item -->

            <div class="col-xl-2 col-md-3 col-6 client-logo">
            <img src="{{ asset('assets/img/clients/client-6.png') }}" class="img-fluid" alt="">
            </div><!-- End Client Item -->

        </div>

        </div>

    </section><!-- /Clients Section -->

    <!-- Features Section -->

    <!-- /Features Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section dark-background">

        <img src="{{ asset('assets/img/testimonials-bg.jpg') }}" class="testimonials-bg" alt="">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
            <script type="application/json" class="swiper-config">
            {
                "loop": true,
                "speed": 600,
                "autoplay": {
                "delay": 5000
                },
                "slidesPerView": "auto",
                "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
                }
            }
            </script>
            <div class="swiper-wrapper">

            <div class="swiper-slide">
                <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/placeholder.jpg') }}" class="testimonial-img" alt="">
                <h3>John Doe</h3>
                <h4>CEO &amp; Founder</h4>
                <div class="stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                    <i class="bi bi-quote quote-icon-left"></i>
                    <span>Proin iaculis purus consequat sem cure digni ssim donec porttitora entum suscipit rhoncus. Accusantium quam, ultricies eget id, aliquam eget nibh et. Maecen aliquam, risus at semper.</span>
                    <i class="bi bi-quote quote-icon-right"></i>
                </p>
                </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
                <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/placeholder.jpg') }}" class="testimonial-img" alt="">
                <h3>Jane Doe</h3>
                <h4>Designer</h4>
                <div class="stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                    <i class="bi bi-quote quote-icon-left"></i>
                    <span>Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.</span>
                    <i class="bi bi-quote quote-icon-right"></i>
                </p>
                </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
                <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/placeholder.jpg') }}" class="testimonial-img" alt="">
                <h3>John Doe</h3>
                <h4>Store Owner</h4>
                <div class="stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                    <i class="bi bi-quote quote-icon-left"></i>
                    <span>Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.</span>
                    <i class="bi bi-quote quote-icon-right"></i>
                </p>
                </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
                <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/placeholder.jpg') }}" class="testimonial-img" alt="">
                <h3>Jane Doe</h3>
                <h4>Freelancer</h4>
                <div class="stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                    <i class="bi bi-quote quote-icon-left"></i>
                    <span>Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore labore illum veniam.</span>
                    <i class="bi bi-quote quote-icon-right"></i>
                </p>
                </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
                <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/placeholder.jpg') }}" class="testimonial-img" alt="">
                <h3>John Doe</h3>
                <h4>Entrepreneur</h4>
                <div class="stars">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                    <i class="bi bi-quote quote-icon-left"></i>
                    <span>Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat legam esse veniam culpa fore nisi cillum quid.</span>
                    <i class="bi bi-quote quote-icon-right"></i>
                </p>
                </div>
            </div><!-- End testimonial item -->

            </div>
            <div class="swiper-pagination"></div>
        </div>

        </div>

    </section><!-- /Testimonials Section -->

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
        <p>CHECK OUR PORTFOLIO</p>
        </div><!-- End Section Title -->

        <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

            <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">All</li>
            <li data-filter=".filter-estate">Real Estate</li>
            <li data-filter=".filter-outreach">Outreach</li>
            <li data-filter=".filter-construction">Construction</li>
            </ul><!-- End Portfolio Filters -->

            <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-estate">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Real Estate 1</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Real Estate 1" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-outreach">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Outreach 1</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Outreach 1" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-construction">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Construction 1</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Construction 1" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-construction">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Construction 2</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Construction ." data-gallery="portfolio-gallery-book" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-estate">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Real Estate 2</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Real Estate 2" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-outreach">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Outreach 2</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Outreach 2" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-construction">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Construction 2</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Construction 2" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-construction">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Construction 2</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Construction 2" data-gallery="portfolio-gallery-book" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-estate">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Real Estate 3</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Real Estate 3" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-outreach">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Outreach 3</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Outreach 3" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-construction">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Construction 3</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Construction 2" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-construction">
                <div class="portfolio-content h-100">
                <img src="{{ asset('assets/img/portfolio/placeholder.jpg') }}" class="img-fluid" width="100%" alt="">
                <div class="portfolio-info">
                    <h4>Construction 3</h4>
                    <p>Lorem ipsum, dolor sit amet consectetur</p>
                    <a href="{{ asset('assets/img/portfolio/placeholder.jpg') }}" title="Construction 3" data-gallery="portfolio-gallery-book" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="{{ route('portfolio-details') }}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
                </div>
            </div><!-- End Portfolio Item -->

            </div><!-- End Portfolio Container -->

        </div>

        </div>

    </section><!-- /Portfolio Section -->

    <!-- Team Section -->
    <section id="team" class="team section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
        <h2>Team</h2>
        <p>MEET OUR TEAM</p>
        </div><!-- End Section Title -->

        <div class="container">

        <div class="row gy-5">

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
                <div class="pic"><img src="assets/img/team/placeholder.jpg" width="100%" class="img-fluid" alt=""></div>
                <div class="member-info">
                <h4>Paul Olubo</h4>
                <span>Chief Executive Officer</span>
                <div class="social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
                </div>
            </div>
            </div><!-- End Team Member -->

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
                <div class="pic"><img src="assets/img/team/placeholder.jpg" width="100%" class="img-fluid" alt=""></div>
                <div class="member-info">
                <h4>Jane Doe</h4>
                <span>Branding Manager</span>
                <div class="social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
                </div>
            </div>
            </div><!-- End Team Member -->

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
                <div class="pic"><img src="assets/img/team/placeholder.jpg" width="100%" class="img-fluid" alt=""></div>
                <div class="member-info">
                <h4>John Doe</h4>
                <span>CTO</span>
                <div class="social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
                </div>
            </div>
            </div><!-- End Team Member -->

        </div>

        </div>

    </section><!-- /Team Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
        <h2>Contact Us</h2>
        <p>Get in touch with Us</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
            <div class="col-lg-6 ">
            <div class="row gy-4">

                <div class="col-lg-12">
                <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="200">
                    <i class="bi bi-geo-alt"></i>
                    <h3>Address</h3>
                    <p>No 6 Adams Street, Abuja, Nigeria</p>
                </div>
                </div><!-- End Info Item -->

                <div class="col-md-6">
                <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="300">
                    <i class="bi bi-telephone"></i>
                    <h3>Call Us</h3>
                    <p>+234 812 3456 789</p>
                </div>
                </div><!-- End Info Item -->

                <div class="col-md-6">
                <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="400">
                    <i class="bi bi-envelope"></i>
                    <h3>Email Us</h3>
                    <p>info@sitename.com</p>
                </div>
                </div><!-- End Info Item -->

            </div>
            </div>

            <div class="col-lg-6">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="500">
                <div class="row gy-4">

                <div class="col-md-6">
                    <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>

                <div class="col-md-6 ">
                    <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>

                <div class="col-md-12">
                    <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                </div>

                <div class="col-md-12">
                    <textarea class="form-control" name="message" rows="4" placeholder="Message" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                    <div class="loading">Loading</div>
                    <div class="error-message"></div>
                    <div class="sent-message">Your message has been sent. Thank you!</div>

                    <button type="submit">Send Message</button>
                </div>

                </div>
            </form>
            </div><!-- End Contact Form -->

        </div>

        </div>

    </section><!-- /Contact Section -->

    </main>
@endsection
