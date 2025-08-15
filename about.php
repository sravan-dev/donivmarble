<?php 
require_once 'config/config.php';
$current_page = 'about';
$page_title = 'About Us - Doniv marble';

include 'includes/header.php';
?>
<style>
.pq-fancy-box.pq-style-2 .pq-fancy-box-title {
    font-size: 26px;
    line-height: 34px;
    margin-bottom: 10px;
    margin-top: 25px;
}
</style>
<!-- Breadcrumb -->
<div class="pq-breadcrumb">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <nav aria-label="breadcrumb">
                    <div class="pq-breadcrumb-title">
                        <h1>About Us</h1>
                    </div>
                    <div class="pq-breadcrumb-container mt-2">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home mr-2"></i>Home</a></li>
                            <li class="breadcrumb-item active">About Us</li>
                        </ol>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb -->

<!-- About Us -->
<section class="about-us pq-bg-grey">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6 col-lg-6 wow animated fadeInLeft">
                <div class="pq-about-us-img">
                    <img src="images/about-us/about-img.jpg" class="pq-about-us-img-1" alt="about">
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 mt-4 mt-lg-0 wow animated fadeInRight">
                <div class="pq-section-title pq-style-1">
                    <span class="pq-section-sub-title">About Company</span>
                    <h5 class="pq-section-main-title">We are doniv marble industry</h5>
                    <p class="pq-section-description">Welcome to Doniv marble, where we transform spaces with the timeless beauty of natural stone. With over a decade of experience in the marble and tile industry, we have established ourselves as a trusted partner for residential and commercial projects.</p>
                    <p class="pq-section-description">Our commitment to excellence is reflected in every project we undertake. From the initial consultation to the final installation, we ensure that our clients receive nothing but the best quality materials and craftsmanship.</p>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="pq-list-item">
                            <ul>
                                <li>
                                    <i class="fas fa-check"></i>
                                    <span>Premium Quality Materials</span>
                                </li>
                                <li>
                                    <i class="fas fa-check"></i>
                                    <span>Expert Installation Team</span>
                                </li>
                                <li>
                                    <i class="fas fa-check"></i>
                                    <span>Custom Design Solutions</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="pq-list-item">
                            <ul>
                                <li>
                                    <i class="fas fa-check"></i>
                                    <span>Professional Project Management</span>
                                </li>
                                <li>
                                    <i class="fas fa-check"></i>
                                    <span>Timely Project Delivery</span>
                                </li>
                                <li>
                                    <i class="fas fa-check"></i>
                                    <span>Comprehensive After-Sales Support</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Us -->

<!-- Our Mission & Vision -->
<section class="mission-vision py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">Our Purpose</span>
                    <h5 class="pq-section-main-title">Mission & Vision</h5>
                    <p class="pq-section-description">Our commitment to excellence drives everything we do, from sourcing the finest materials to delivering exceptional results.</p>
                </div>
            </div>
        </div>
        
        <div class="row align-items-center mb-5">
            <!-- Mission Section -->
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0 wow animated fadeInLeft">
                <div class="mission-box" style="background: linear-gradient(135deg, #e6af5d, #d49d47); padding: 50px 40px; border-radius: 20px; color: white; position: relative; overflow: hidden;">
                    <div class="mission-bg-icon" style="position: absolute; top: -30px; right: -30px; font-size: 8rem; opacity: 0.1;">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div class="mission-content" style="position: relative; z-index: 2;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="mission-icon-wrapper" style="width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 25px;">
                                <i class="fas fa-bullseye" style="font-size: 2rem; color: white;"></i>
                            </div>
                            <h3 style="margin: 0; font-weight: 700; font-size: 2.2rem;">Our Mission</h3>
                        </div>
                        <p style="line-height: 1.8; font-size: 1.1rem; margin: 0; opacity: 0.95;">
                            To go beyond producing and selling natural stone by providing innovative and 
                            technologically advanced solutions tailored to market demands and trends.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Vision Section -->
            <div class="col-lg-6 col-md-12 wow animated fadeInRight">
                <div class="vision-box" style="background: linear-gradient(135deg, #17a2b8, #138496); padding: 50px 40px; border-radius: 20px; color: white; position: relative; overflow: hidden;">
                    <div class="vision-bg-icon" style="position: absolute; top: -30px; right: -30px; font-size: 8rem; opacity: 0.1;">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div class="vision-content" style="position: relative; z-index: 2;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="vision-icon-wrapper" style="width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 25px;">
                                <i class="fas fa-lightbulb" style="font-size: 2rem; color: white;"></i>
                            </div>
                            <h3 style="margin: 0; font-weight: 700; font-size: 2.2rem;">Our Vision</h3>
                        </div>
                        <p style="line-height: 1.8; font-size: 1.1rem; margin-bottom: 20px; opacity: 0.95;">
                            To be a global benchmark in the natural stone sector by:
                        </p>
                        <ul style="line-height: 1.8; font-size: 1rem; padding-left: 0; margin: 0; list-style: none;">
                            <li style="margin-bottom: 12px; display: flex; align-items: center;">
                                <i class="fas fa-check-circle" style="margin-right: 12px; color: rgba(255,255,255,0.8);"></i>
                                Strengthening leadership in the industry
                            </li>
                            <li style="margin-bottom: 12px; display: flex; align-items: center;">
                                <i class="fas fa-check-circle" style="margin-right: 12px; color: rgba(255,255,255,0.8);"></i>
                                Maximizing growth opportunities in avant-garde segments
                            </li>
                            <li style="margin-bottom: 0; display: flex; align-items: center;">
                                <i class="fas fa-check-circle" style="margin-right: 12px; color: rgba(255,255,255,0.8);"></i>
                                Supporting rural employment opportunities
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Core Values -->
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center mb-4">
                    <h5 class="pq-section-main-title">Our Core Values</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4 wow animated fadeInUp">
                <div class="pq-fancy-box pq-style-2 text-center" style="background: white; padding: 40px 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 100%;">
                    <div class="pq-fancy-box-icon" style="margin-bottom: 25px;">
                        <i class="flaticon-quality" style="font-size: 4rem; color: #e6af5d;"></i>
                    </div>
                    <div class="pq-fancy-box-info">
                        <h5 class="pq-fancy-box-title" style="color: #2c2c2c; margin-bottom: 15px;">Quality Excellence</h5>
                        <p class="pq-fancy-box-description" style="color: #666; line-height: 1.7;">We source our materials directly from the finest quarries and manufacturers to ensure exceptional quality in every project.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4 wow animated fadeInUp" data-wow-delay="0.2s">
                <div class="pq-fancy-box pq-style-2 text-center" style="background: white; padding: 40px 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 100%;">
                    <div class="pq-fancy-box-icon" style="margin-bottom: 25px;">
                        <i class="flaticon-customer-service" style="font-size: 4rem; color: #17a2b8;"></i>
                    </div>
                    <div class="pq-fancy-box-info">
                        <h5 class="pq-fancy-box-title" style="color: #2c2c2c; margin-bottom: 15px;">Customer Satisfaction</h5>
                        <p class="pq-fancy-box-description" style="color: #666; line-height: 1.7;">Our dedicated team works closely with clients to understand their vision and deliver results that exceed expectations.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 mb-4 wow animated fadeInUp" data-wow-delay="0.4s">
                <div class="pq-fancy-box pq-style-2 text-center" style="background: white; padding: 40px 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 100%;">
                    <div class="pq-fancy-box-icon" style="margin-bottom: 25px;">
                        <i class="flaticon-innovation" style="font-size: 4rem; color: #28a745;"></i>
                    </div>
                    <div class="pq-fancy-box-info">
                        <h5 class="pq-fancy-box-title" style="color: #2c2c2c; margin-bottom: 15px;">Innovation</h5>
                        <p class="pq-fancy-box-description" style="color: #666; line-height: 1.7;">We stay updated with the latest trends and technologies in the industry to provide innovative solutions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Our Mission & Vision -->

<!-- Why Choose Us -->
<section class="why-choose-us pq-bg-grey">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">Why Choose Us</span>
                    <h5 class="pq-section-main-title">Your Trusted Marble Partner</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-6 wow animated fadeInLeft">
                <div class="pq-fancy-box pq-style-3">
                    <div class="pq-fancy-box-icon">
                        <i class="flaticon-experience"></i>
                    </div>
                    <div class="pq-fancy-box-info">
                        <h5 class="pq-fancy-box-title">10+ Years Experience</h5>
                        <p class="pq-fancy-box-description">Our extensive experience in the marble industry ensures professional handling of projects of all sizes.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 mt-4 mt-md-0 wow animated fadeInRight">
                <div class="pq-fancy-box pq-style-3">
                    <div class="pq-fancy-box-icon">
                        <i class="flaticon-team"></i>
                    </div>
                    <div class="pq-fancy-box-info">
                        <h5 class="pq-fancy-box-title">Expert Team</h5>
                        <p class="pq-fancy-box-description">Our skilled craftsmen and designers bring years of expertise to every project.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 mt-4 wow animated fadeInLeft">
                <div class="pq-fancy-box pq-style-3">
                    <div class="pq-fancy-box-icon">
                        <i class="flaticon-warranty"></i>
                    </div>
                    <div class="pq-fancy-box-info">
                        <h5 class="pq-fancy-box-title">Warranty & Support</h5>
                        <p class="pq-fancy-box-description">We provide comprehensive warranty and ongoing support for all our installations.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 mt-4 wow animated fadeInRight">
                <div class="pq-fancy-box pq-style-3">
                    <div class="pq-fancy-box-icon">
                        <i class="flaticon-price"></i>
                    </div>
                    <div class="pq-fancy-box-info">
                        <h5 class="pq-fancy-box-title">Competitive Pricing</h5>
                        <p class="pq-fancy-box-description">We offer transparent pricing with no hidden costs, ensuring the best value for your investment.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Why Choose Us -->

<?php include 'includes/footer.php'; ?>
