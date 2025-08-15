<?php 
require_once 'config/config.php';
$current_page = 'home';
$page_title = 'Home - Doniv marble';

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

<!-- Banner -->
<div class="banner py-0">
    <?php if (empty($slider_items)): ?>
    <!-- Static Hero Section - Fallback when no slider items -->
    <div class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/background-Images/bg-img-1.jpg') center/cover; height: 650px; display: flex; align-items: center;">
        <div class="container text-center text-white">
            <h1 class="display-4 mb-3">Welcome to Doniv marble</h1>
            <p class="lead mb-4">Premium Marble & Tiles Solutions</p>
            <a href="contact.php" class="btn btn-primary btn-lg">Get Started</a>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($slider_items)): ?>
    <!-- Dynamic Bootstrap Carousel Slider -->
    <div id="heroCarousel" class="carousel slide" data-ride="carousel" data-interval="5000">
        <ol class="carousel-indicators">
            <?php foreach($slider_items as $index => $slide): ?>
            <li data-target="#heroCarousel" data-slide-to="<?php echo $index; ?>" <?php echo $index === 0 ? 'class="active"' : ''; ?>></li>
            <?php endforeach; ?>
        </ol>
        <div class="carousel-inner">
            <?php foreach($slider_items as $index => $slide): ?>
            <?php 
            // Handle both new filename-only format and old full-path format
            $image_path = (strpos($slide['background_image'], '/') !== false || strpos($slide['background_image'], '\\') !== false) 
                ? $slide['background_image'] 
                : SLIDER_UPLOAD_URL . $slide['background_image'];
            $full_image_path = (strpos($slide['background_image'], '/') !== false || strpos($slide['background_image'], '\\') !== false) 
                ? $slide['background_image'] 
                : SLIDER_UPLOAD_DIR . $slide['background_image'];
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
        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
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
                            <span class="pq-button-text">View All Services</span>
                            <i class="ion ion-plus-round"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Services content here - keeping existing structure -->
            <?php
            // Get services for display
            $stmt = $db->prepare("SELECT * FROM services WHERE status = 1 ORDER BY created_at DESC LIMIT 6");
            $stmt->execute();
            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($services)):
                foreach($services as $service):
                    $service_image = !empty($service['image']) ? SERVICE_UPLOAD_URL . $service['image'] : 'images/service/default.jpg';
            ?>
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="pq-service-box pq-style-1">
                    <div class="pq-service-media">
                        <img src="<?php echo $service_image; ?>" alt="<?php echo htmlspecialchars($service['title']); ?>" style="width: 100%; height: 250px; object-fit: cover;">
                    </div>
                    <div class="pq-service-info">
                        <h5 class="pq-service-title">
                            <a href="services.php#service-<?php echo $service['id']; ?>"><?php echo htmlspecialchars($service['title']); ?></a>
                        </h5>
                        <p class="pq-service-description"><?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?></p>
                        <div class="pq-btn-container">
                            <a class="pq-button pq-button-link" href="services.php#service-<?php echo $service['id']; ?>">
                                <span class="pq-button-text">Read More</span>
                                <i class="ion ion-ios-arrow-thin-right"></i>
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
        
        <div class="row">
            <?php if (!empty($gallery_items)): ?>
                <?php foreach($gallery_items as $gallery): ?>
                    <?php $gallery_image = !empty($gallery['image']) ? GALLERY_UPLOAD_URL . $gallery['image'] : 'images/gallery/default.jpg'; ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="pq-portfolio-block">
                            <div class="pq-portfolio-media">
                                <img src="<?php echo $gallery_image; ?>" alt="<?php echo htmlspecialchars($gallery['title']); ?>" style="width: 100%; height: 200px; object-fit: cover;">
                                <div class="pq-portfolio-info">
                                    <h5><?php echo htmlspecialchars($gallery['title']); ?></h5>
                                    <?php if (!empty($gallery['description'])): ?>
                                    <span><?php echo htmlspecialchars($gallery['description']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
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
