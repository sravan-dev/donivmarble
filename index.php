<?php 
require_once 'config/config.php';
$current_page = 'home';
$page_title = 'Doniv Marble';

// Get slider items for display
$stmt = $db->prepare("SELECT * FROM slider WHERE status = 1 ORDER BY sort_order ASC, created_at ASC");
$stmt->execute();
$slider_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get gallery items for display
$stmt = $db->prepare("SELECT * FROM gallery WHERE status = 1 LIMIT 8");
$stmt->execute();
$gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<style>
.pq-service-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2) !important;
}
.pq-service-box:hover .pq-service-media img {
    transform: scale(1.05);
}
.pq-service-box .pq-button-link:hover {
    border-bottom-color: #e6af5d;
    color: #d49d47 !important;
}
.pq-portfolio-block:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.25) !important;
}
.pq-portfolio-block:hover .pq-portfolio-media img {
    transform: scale(1.1);
}
.pq-section-title {
    margin-bottom: 3rem;
}
/* Better text contrast for service titles */
.pq-service-title a:hover {
    color: #e6af5d !important;
    transition: color 0.3s ease;
}
.display-4 {
    font-size: calc(1.475rem + 2.7vw);
    font-weight: 300;
    line-height: 1.2;
    color: #e5a113;
}
/* Ensure proper text spacing and readability */
.pq-service-info {
    border-top: 3px solid #f0f0f0;
}
.pq-service-title,
.pq-service-description {
    position: relative;
    z-index: 10;
}
/* Force proper sentence case for service descriptions */
.pq-service-description {
    text-transform: lowercase;
}
.pq-service-description::first-letter {
    text-transform: uppercase;
}
/* Better card structure */
.pq-service-box {
    border: 1px solid #f0f0f0;
}
/* Carousel improvements */
.carousel-indicators {
    bottom: 20px;
}
.carousel-indicators li {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin: 0 5px;
    background-color: rgba(255,255,255,0.5);
    border: none;
}
.carousel-indicators .active {
    background-color: #e6af5d;
}
.carousel-control-prev, .carousel-control-next {
    width: 5%;
    opacity: 0.8;
}
.carousel-control-prev:hover, .carousel-control-next:hover {
    opacity: 1;
}
</style>

<script>
// Initialize carousel with custom settings - compatible with Bootstrap 4 & 5
document.addEventListener('DOMContentLoaded', function() {
    var carousel = document.getElementById('heroCarousel');
    if (carousel) {
        var heroCarousel;
        
        // Check if Bootstrap 5 is available
        if (typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
            // Bootstrap 5
            heroCarousel = new bootstrap.Carousel(carousel, {
                interval: 5000,
                ride: 'carousel',
                pause: 'hover',
                touch: true,
                wrap: true
            });
        } else if (typeof $ !== 'undefined' && $.fn.carousel) {
            // Bootstrap 4 with jQuery
            $(carousel).carousel({
                interval: 5000,
                ride: 'carousel',
                pause: 'hover',
                wrap: true
            });
            
            // Create object with next/prev methods for consistency
            heroCarousel = {
                next: function() { $(carousel).carousel('next'); },
                prev: function() { $(carousel).carousel('prev'); },
                cycle: function() { $(carousel).carousel('cycle'); }
            };
        }
        
        // Add touch/swipe support for mobile
        let startX = null;
        let startY = null;
        
        carousel.addEventListener('touchstart', function(e) {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
        }, { passive: true });
        
        carousel.addEventListener('touchend', function(e) {
            if (!startX || !startY) return;
            
            let endX = e.changedTouches[0].clientX;
            let endY = e.changedTouches[0].clientY;
            
            let diffX = startX - endX;
            let diffY = startY - endY;
            
            // Only react to horizontal swipes that are longer than vertical
            if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 50) {
                if (diffX > 0) {
                    // Swipe left - next slide
                    if (heroCarousel && heroCarousel.next) heroCarousel.next();
                } else {
                    // Swipe right - previous slide
                    if (heroCarousel && heroCarousel.prev) heroCarousel.prev();
                }
            }
            
            startX = null;
            startY = null;
        }, { passive: true });
        
        // Ensure autoplay starts
        if (heroCarousel && heroCarousel.cycle) {
            heroCarousel.cycle();
        }
        
        // Fallback: Force autoplay with plain JavaScript if Bootstrap isn't working
        setTimeout(function() {
            var items = carousel.querySelectorAll('.carousel-item');
            var indicators = carousel.querySelectorAll('.carousel-indicators li');
            var currentIndex = 0;
            
            function showSlide(index) {
                // Remove active class from all items and indicators
                items.forEach(function(item) { item.classList.remove('active'); });
                indicators.forEach(function(indicator) { indicator.classList.remove('active'); });
                
                // Add active class to current item and indicator
                if (items[index]) items[index].classList.add('active');
                if (indicators[index]) indicators[index].classList.add('active');
            }
            
            function nextSlide() {
                currentIndex = (currentIndex + 1) % items.length;
                showSlide(currentIndex);
            }
            
            // Only use fallback if Bootstrap carousel isn't working
            if (items.length > 1 && !heroCarousel) {
                setInterval(nextSlide, 5000);
            }
        }, 1000);
    }
});
</script>

<!-- Banner -->
<div class="banner py-0">
    <?php if (empty($slider_items)): ?>
    <!-- Static Hero Section - Fallback when no slider items -->
    <div class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/background-Images/bg-img-1.jpg') center/cover; height: 650px; display: flex; align-items: center;">
        <div class="container text-center text-white">
            <h1 class="display-4 mb-3">Welcome to <?php echo getSetting('site_name', 'Doniv marble'); ?></h1>
            <p class="lead mb-4" style="color:white !important;"><?php echo html_entity_decode(getSetting('site_tagline', 'Premium Marble & Tiles Solutions')); ?></p>
            <a href="contact.php" class="btn btn-primary btn-lg">Get Started</a>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($slider_items)): ?>
    <!-- Dynamic Bootstrap Carousel Slider -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-ride="carousel" data-bs-interval="5000" data-interval="5000" data-bs-pause="hover" data-pause="hover" data-bs-touch="true">
        <ol class="carousel-indicators">
            <?php foreach($slider_items as $index => $slide): ?>
            <li data-bs-target="#heroCarousel" data-target="#heroCarousel" data-bs-slide-to="<?php echo $index; ?>" data-slide-to="<?php echo $index; ?>" <?php echo $index === 0 ? 'class="active"' : ''; ?>></li>
            <?php endforeach; ?>
        </ol>
        <div class="carousel-inner">
            <?php foreach($slider_items as $index => $slide): ?>
            <?php 
            // Handle both new filename-only format and old full-path format (consistent with services/gallery)
            if (!empty($slide['background_image'])) {
                if (strpos($slide['background_image'], 'images/') === 0) {
                    // Old format with images/ prefix
                    $image_path = $slide['background_image'];
                    $full_image_path = $slide['background_image'];
                } else {
                    // New format with filename only
                    $image_path = SLIDER_UPLOAD_URL . $slide['background_image'];
                    $full_image_path = SLIDER_UPLOAD_DIR . $slide['background_image'];
                }
            } else {
                $image_path = 'images/background-Images/bg-img-1.jpg'; // Default fallback
                $full_image_path = 'images/background-Images/bg-img-1.jpg';
            }
            ?>
            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                <?php if (!empty($slide['background_image']) && file_exists($full_image_path)): ?>
                <div class="hero-section" style="background: linear-gradient(rgba(0,0,0,<?php echo $slide['overlay_opacity'] ?? 0.7; ?>), rgba(0,0,0,<?php echo $slide['overlay_opacity'] ?? 0.7; ?>)), url('<?php echo $image_path; ?>') center/cover; height: 650px; display: flex; align-items: center;">
                <?php else: ?>
                <div class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/background-Images/bg-img-1.jpg') center/cover; height: 650px; display: flex; align-items: center;">
                <?php endif; ?>
                    <div class="container text-center text-white">
                        <?php if (!empty($slide['subtitle'])): ?>
                        <p class="lead mb-2 text-warning" style="font-size: 1.1rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;"><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                        <?php endif; ?>
                        <h1 class="display-4 mb-3"><?php echo htmlspecialchars($slide['title']); ?></h1>
                        <?php if (!empty($slide['description'])): ?>
                        <p class="lead mb-4"><?php echo htmlspecialchars($slide['description']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($slide['button_text']) && !empty($slide['button_link'])): ?>
                        <a href="<?php echo htmlspecialchars($slide['button_link']); ?>" class="btn btn-primary btn-lg"><?php echo htmlspecialchars($slide['button_text']); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (count($slider_items) > 1): ?>
        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden sr-only">Next</span>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<!-- Banner -->

<!-- Services -->
<section class="services pq-bg-grey py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-8 col-md-8">
                <div class="pq-section-title pq-style-1 text-left">
                    <span class="pq-section-sub-title">what we offer</span>
                    <h5 class="pq-section-main-title">Provides Best Services</h5>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 text-right">
                <div class="button-align">
                    <a class="pq-button pq-button-flat" href="services.php">
                        <div class="pq-button-block">
                            <span class="pq-button-text">View All Services</span>&nbsp;
                            <i class="ion ion-plus-round"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <!-- Services content here - keeping existing structure -->
            <?php
            // Get services for display
            $stmt = $db->prepare("SELECT * FROM services WHERE status = 1 ORDER BY created_at DESC LIMIT 6");
            $stmt->execute();
            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($services)):
                foreach($services as $service):
                    // Handle different image path formats (consistent with services.php)
                    $service_image = '';
                    $service_image_exists = false;
                    
                    if (!empty($service['image'])) {
                        if (strpos($service['image'], 'images/') === 0) {
                            // Old format - use as is
                            $service_image = $service['image'];
                            $service_image_exists = file_exists($service['image']);
                        } else if (strpos($service['image'], SERVICE_UPLOAD_DIR) === 0) {
                            // Full path format - extract filename
                            $filename = basename($service['image']);
                            $service_image = SERVICE_UPLOAD_URL . $filename;
                            $service_image_exists = file_exists($service['image']);
                        } else {
                            // New format - just filename
                            $service_image = SERVICE_UPLOAD_URL . $service['image'];
                            $service_image_exists = file_exists(SERVICE_UPLOAD_DIR . $service['image']);
                        }
                    } else {
                        $service_image = 'images/service/1.jpg'; // Default fallback
                        $service_image_exists = file_exists($service_image);
                    }
            ?>
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="pq-service-box pq-style-1 h-100" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.15); transition: transform 0.3s ease;">
                    <?php if ($service_image && $service_image_exists): ?>
                    <div class="pq-service-media" style="overflow: hidden; position: relative;">
                        <img src="<?php echo $service_image; ?>" alt="<?php echo htmlspecialchars($service['title']); ?>" style="width: 100%; height: 250px; object-fit: cover; transition: transform 0.3s ease;" title="DB Path: <?php echo htmlspecialchars($service['image']); ?>">
                    </div>
                    <?php else: ?>
                    <div class="pq-service-media" style="overflow: hidden; position: relative; background: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 250px;" title="Image not found: <?php echo htmlspecialchars($service['image']); ?>">
                        <div style="text-align: center; color: #6c757d;">
                            <i class="fas fa-image" style="font-size: 3rem; margin-bottom: 10px;"></i>
                            <p style="margin: 0; font-size: 0.9rem;">Image not available</p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="pq-service-info" style="padding: 35px 25px 30px; text-align: center; background: white; margin-top: 0; position: relative; z-index: 2;">
                        <h5 class="pq-service-title" style="margin-bottom: 18px; font-size: 1.25rem; margin-top: 0;">
                            <a href="services.php#service-<?php echo $service['id']; ?>" style="text-decoration: none; color: #2c2c2c; font-weight: 700; line-height: 1.3;"><?php echo htmlspecialchars($service['title']); ?></a>
                        </h5>
                        <p class="pq-service-description" style="color: #666; line-height: 1.7; margin-bottom: 25px; font-size: 0.95rem; margin-top: 0;">
                            <?php 
                                $desc = substr($service['description'], 0, 120);
                                $desc = trim($desc); // Remove any leading/trailing whitespace
                                echo htmlspecialchars(ucfirst(strtolower($desc))) . '...'; 
                            ?>
                        </p>
                        <div class="pq-btn-container">
                            <a class="pq-button pq-button-link" href="services.php#service-<?php echo $service['id']; ?>" style="color: #e6af5d; text-decoration: none; font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; padding: 8px 0; border-bottom: 2px solid transparent; transition: all 0.3s ease;">
                                <span class="pq-button-text">Read More</span>
                                <i class="ion ion-ios-arrow-thin-right" style="margin-left: 8px; font-size: 1.2em;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                endforeach;
            else:
            ?>
            <div class="col-12 text-center">
                <p>No services available at the moment.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- Services -->

<!-- About Section -->
<section class="about py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                <div class="pq-about-img" style="position: relative;">
                    <img src="images/about-us/about-img.jpg" alt="About Doniv marble" class="img-fluid rounded shadow-lg">
                    <div class="pq-about-experience" style="position: absolute; bottom: 20px; left: 20px; background: #e6af5d; color: white; padding: 20px; border-radius: 10px; text-align: center; min-width: 120px;">
                        <div class="pq-experience-content">
                            <h3 class="pq-experience-number" style="margin: 0; font-size: 2.5rem; font-weight: bold;">15+</h3>
                            <span class="pq-experience-text" style="font-size: 0.9rem; text-transform: uppercase; font-weight: 600;">Years Experience</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="pq-section-title pq-style-1 text-left">
                    <span class="pq-section-sub-title">about us</span>
                    <h5 class="pq-section-main-title">Crafting Excellence in Marble & Tiles</h5>
                    <p class="pq-section-description mb-4">
                        At Doniv marble, we bring over 15 years of expertise in the marble and tile industry. 
                        We specialize in providing premium quality natural stones, marble, granite, and ceramic tiles 
                        for both residential and commercial projects.
                    </p>
                    <p class="mb-4">
                        Our commitment to excellence, combined with our extensive product range and skilled craftsmanship, 
                        makes us the preferred choice for architects, contractors, and homeowners seeking the finest 
                        marble and tile solutions.
                    </p>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="pq-fancy-box-icon-text" style="display: flex; align-items: center; padding: 15px; border-radius: 8px; background: #f8f9fa;">
                            <div class="pq-fancy-box-icon" style="margin-right: 15px;">
                                <i class="flaticon-marble text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <div class="pq-fancy-box-content">
                                <h6 style="margin-bottom: 5px; font-weight: 600;">Premium Quality</h6>
                                <p class="mb-0" style="font-size: 0.9rem; color: #666;">Sourced from the finest quarries worldwide</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="pq-fancy-box-icon-text" style="display: flex; align-items: center; padding: 15px; border-radius: 8px; background: #f8f9fa;">
                            <div class="pq-fancy-box-icon" style="margin-right: 15px;">
                                <i class="flaticon-tools text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <div class="pq-fancy-box-content">
                                <h6 style="margin-bottom: 5px; font-weight: 600;">Expert Installation</h6>
                                <p class="mb-0" style="font-size: 0.9rem; color: #666;">Professional installation by skilled craftsmen</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="pq-fancy-box-icon-text" style="display: flex; align-items: center; padding: 15px; border-radius: 8px; background: #f8f9fa;">
                            <div class="pq-fancy-box-icon" style="margin-right: 15px;">
                                <i class="flaticon-diamond text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <div class="pq-fancy-box-content">
                                <h6 style="margin-bottom: 5px; font-weight: 600;">Custom Design</h6>
                                <p class="mb-0" style="font-size: 0.9rem; color: #666;">Tailored solutions for your unique vision</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="pq-fancy-box-icon-text" style="display: flex; align-items: center; padding: 15px; border-radius: 8px; background: #f8f9fa;">
                            <div class="pq-fancy-box-icon" style="margin-right: 15px;">
                                <i class="flaticon-customer-service text-primary" style="font-size: 2rem;"></i>
                            </div>
                            <div class="pq-fancy-box-content">
                                <h6 style="margin-bottom: 5px; font-weight: 600;">24/7 Support</h6>
                                <p class="mb-0" style="font-size: 0.9rem; color: #666;">Comprehensive after-sales support</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="pq-btn-container mt-4">
                    <a class="pq-button pq-button-flat" href="about.php">
                        <div class="pq-button-block">
                            <span class="pq-button-text">Learn More About Us</span>
                            <i class="ion ion-ios-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Section -->

<!-- Mission & Vision Section -->
<section class="mission-vision py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">our purpose</span>
                    <h5 class="pq-section-main-title">Mission & Vision</h5>
                </div>
            </div>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                <!-- Mission Section -->
                <div class="mission-box" style="background: white; padding: 40px 35px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px; position: relative; overflow: hidden;">
                    <div class="mission-icon" style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: linear-gradient(135deg, #e6af5d, #d49d47); border-radius: 50%; opacity: 0.1;"></div>
                    <div class="mission-content" style="position: relative; z-index: 2;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="mission-icon-wrapper" style="width: 60px; height: 60px; background: linear-gradient(135deg, #e6af5d, #d49d47); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 20px;">
                                <i class="fas fa-bullseye" style="font-size: 1.5rem; color: white;"></i>
                            </div>
                            <h3 style="margin: 0; color: #2c2c2c; font-weight: 700; font-size: 2rem;">Our Mission</h3>
                        </div>
                        <p style="color: #666; line-height: 1.8; font-size: 1.05rem; margin: 0;">
                            To go beyond producing and selling natural stone by providing innovative and 
                            technologically advanced solutions tailored to market demands and trends.
                        </p>
                    </div>
                </div>
                
                <!-- Vision Section -->
                <div class="vision-box" style="background: white; padding: 40px 35px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); position: relative; overflow: hidden;">
                    <div class="vision-icon" style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: linear-gradient(135deg, #17a2b8, #138496); border-radius: 50%; opacity: 0.1;"></div>
                    <div class="vision-content" style="position: relative; z-index: 2;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="vision-icon-wrapper" style="width: 60px; height: 60px; background: linear-gradient(135deg, #17a2b8, #138496); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 20px;">
                                <i class="fas fa-lightbulb" style="font-size: 1.5rem; color: white;"></i>
                            </div>
                            <h3 style="margin: 0; color: #2c2c2c; font-weight: 700; font-size: 2rem;">Our Vision</h3>
                        </div>
                        <p style="color: #666; line-height: 1.8; font-size: 1.05rem; margin-bottom: 20px;">
                            To be a global benchmark in the natural stone sector by:
                        </p>
                        <ul style="color: #666; line-height: 1.8; font-size: 1rem; padding-left: 20px; margin: 0;">
                            <li style="margin-bottom: 8px;">Strengthening leadership in the industry</li>
                            <li style="margin-bottom: 8px;">Maximizing growth opportunities in avant-garde segments</li>
                            <li style="margin-bottom: 0;">Supporting rural employment opportunities</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 col-md-12">
                <div class="mission-vision-image" style="position: relative;">
                    <!-- Modern geometric design with marble texture -->
                    <div class="geometric-design" style="position: relative; height: 600px; background: linear-gradient(45deg, #2c2c2c 0%, #1a1a1a 50%, #2c2c2c 100%); border-radius: 20px; overflow: hidden;">
                        <!-- Geometric shapes -->
                        <div style="position: absolute; top: 50px; right: 50px; width: 200px; height: 200px; background: url('images/about-us/marble.png') center/cover; clip-path: polygon(50% 0%, 0% 100%, 100% 100%); opacity: 0.9;"></div>
                        <div style="position: absolute; bottom: 80px; left: 80px; width: 150px; height: 150px; background: linear-gradient(135deg, #e6af5d, #d49d47); clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%); opacity: 0.8;"></div>
                        <div style="position: absolute; top: 200px; left: 100px; width: 120px; height: 120px; background: linear-gradient(135deg, #17a2b8, #138496); border-radius: 50%; opacity: 0.7;"></div>
                        
                        <!-- Content overlay -->
                        <div style="position: absolute; bottom: 60px; right: 60px; background: rgba(255,255,255,0.95); padding: 30px; border-radius: 15px; max-width: 280px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                            <h4 style="color: #2c2c2c; font-weight: 700; margin-bottom: 15px; font-size: 1.3rem;">Quality Commitment</h4>
                            <p style="color: #666; line-height: 1.6; font-size: 0.95rem; margin: 0;">
                                Our high-quality products, sourced from renowned quarries worldwide, are backed by cutting-edge 
                                machinery and a skilled team dedicated to customer satisfaction.
                            </p>
                        </div>
                        
                        <!-- Decorative elements -->
                        <div style="position: absolute; top: 100px; left: 50px; width: 2px; height: 100px; background: linear-gradient(to bottom, transparent, #e6af5d, transparent);"></div>
                        <div style="position: absolute; top: 300px; right: 120px; width: 2px; height: 80px; background: linear-gradient(to bottom, transparent, #17a2b8, transparent);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Mission & Vision Section -->

<!-- Gallery Section -->
<section class="gallery py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">Our Gallery</span>
                    <h5 class="pq-section-main-title">Latest Projects</h5>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <?php if (!empty($gallery_items)): ?>
                <?php foreach($gallery_items as $gallery): ?>
                    <?php 
                    // Handle different gallery image path formats (consistent with gallery.php)
                    $gallery_image = '';
                    $gallery_image_exists = false;
                    
                    if (!empty($gallery['image'])) {
                        if (strpos($gallery['image'], 'images/') === 0) {
                            // Old format - use as is
                            $gallery_image = $gallery['image'];
                            $gallery_image_exists = file_exists($gallery['image']);
                        } else if (strpos($gallery['image'], GALLERY_UPLOAD_DIR) === 0) {
                            // Full path format - extract filename
                            $filename = basename($gallery['image']);
                            $gallery_image = GALLERY_UPLOAD_URL . $filename;
                            $gallery_image_exists = file_exists($gallery['image']);
                        } else {
                            // New format - just filename
                            $gallery_image = GALLERY_UPLOAD_URL . $gallery['image'];
                            $gallery_image_exists = file_exists(GALLERY_UPLOAD_DIR . $gallery['image']);
                        }
                    } else {
                        $gallery_image = 'images/gallery/1.jpg'; // Default fallback
                        $gallery_image_exists = file_exists($gallery_image);
                    }
                    ?>
                    <?php if ($gallery_image_exists): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="pq-portfolio-block" style="position: relative; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.15); transition: transform 0.3s ease;">
                            <div class="pq-portfolio-media" style="position: relative; overflow: hidden;">
                                <img src="<?php echo $gallery_image; ?>" alt="<?php echo htmlspecialchars($gallery['title']); ?>" style="width: 100%; height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                                <div class="pq-portfolio-info" style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.9)); color: white; padding: 25px 20px 20px; text-align: center;">
                                    <h5 style="margin-bottom: 8px; font-size: 1.1rem; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.5);"><?php echo htmlspecialchars($gallery['title']); ?></h5>
                                    <?php if (!empty($gallery['description'])): ?>
                                    <span style="font-size: 0.9rem; opacity: 0.95; text-shadow: 0 1px 2px rgba(0,0,0,0.5); line-height: 1.4;"><?php echo htmlspecialchars($gallery['description']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>No gallery items available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="gallery.php" class="btn btn-primary">View All Gallery</a>
            </div>
        </div>
    </div>
</section>
<!-- Gallery Section -->

<?php include 'includes/footer.php'; ?>
