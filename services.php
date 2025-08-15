<?php 
require_once 'config/config.php';
$current_page = 'services';
$page_title = 'Services - Doniv marble';

// Get all active services
$stmt = $db->prepare("SELECT * FROM services WHERE status = 1 ORDER BY created_at DESC");
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>
<style>
    .pq-fancy-box.pq-style-1 .pq-fancy-box-icon {
    position: relative;
    font-size: 72px;
    line-height: 80px;
    margin-bottom: 15px;
    display: inline-block;
    margin-left: 15px;
    margin-top: 25px;
}
.pq-fancy-box.pq-style-1 .pq-fancy-box-info .pq-fancy-box-title {
    font-size: 26px;
    line-height: 34px;
    margin-bottom: 15px;
    margin-top: 28px;
}
</style>
<!-- Breadcrumb -->
<div class="pq-breadcrumb">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <nav aria-label="breadcrumb">
                    <div class="pq-breadcrumb-title">
                        <h1>Our Services</h1>
                    </div>
                    <div class="pq-breadcrumb-container mt-2">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home mr-2"></i>Home</a></li>
                            <li class="breadcrumb-item active">Services</li>
                        </ol>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb -->

<!-- Services -->
<section class="services pq-bg-grey">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">what we offer</span>
                    <h5 class="pq-section-main-title">Our Professional Services</h5>
                    <p class="pq-section-description">We provide comprehensive marble and tile solutions for residential and commercial properties. Our expert team ensures quality workmanship and exceptional service.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <?php if (!empty($services)): ?>
                <?php foreach($services as $index => $service): ?>
                <div class="col-lg-4 col-md-6 mt-4 <?php echo $index < 3 ? 'mt-lg-0' : ''; ?> wow animated fadeInUp">
                    <div class="pq-fancy-box pq-style-1 text-left">
                        <?php 
                        // Handle both old format (images/service/1.jpg) and new upload format (filename.jpg)
                        $service_image = '';
                        $service_image_exists = false;
                        if (!empty($service['image'])) {
                            if (strpos($service['image'], 'images/') === 0) {
                                // Old format - use as is
                                $service_image = $service['image'];
                                $service_image_exists = file_exists($service['image']);
                            } else if (strpos($service['image'], SERVICE_UPLOAD_DIR) === 0) {
                                // Full path format - convert to web URL
                                $filename = basename($service['image']);
                                $service_image = SERVICE_UPLOAD_URL . $filename;
                                $service_image_exists = file_exists($service['image']);
                            } else {
                                // New format - just filename, use upload directory
                                $service_image = SERVICE_UPLOAD_URL . $service['image'];
                                $service_image_exists = file_exists(SERVICE_UPLOAD_DIR . $service['image']);
                            }
                        }
                        ?>
                        <?php if ($service_image && $service_image_exists): ?>
                        <div class="pq-fancy-box-img">
                            <img src="<?php echo $service_image; ?>" alt="<?php echo htmlspecialchars($service['title']); ?>" class="img-fluid">
                        </div>
                        <?php endif; ?>
    
                        <div class="pq-fancy-box-info">
                            <h5 class="pq-fancy-box-title"><?php echo htmlspecialchars($service['title']); ?></h5>
                            <p class="pq-fancy-box-description"><?php echo htmlspecialchars($service['description']); ?></p>
                            <div class="pq-btn-container">
                                <a class="pq-button pq-button-link" href="contact.php">
                                    <div class="pq-button-block">
                                        <span class="pq-button-text">Get Quote</span>
                                        <div class="pq-svg">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="64.356" height="36.52" viewBox="0 0 64.356 36.52">
                                                <g transform="translate(-6.444 -1.74)">
                                                    <g data-name="Group 2">
                                                        <circle data-name="Ellipse 2" cx="17" cy="17.76" r="17.76"
                                                            transform="translate(34.78 2.24)" fill="none"
                                                            stroke="#e6af5d" stroke-width="1" opacity="0.5"></circle>
                                                        <circle data-name="Ellipse 3" cx="17" cy="17.76" r="17.76"
                                                            transform="translate(34.78 2.24)" fill="none"
                                                            stroke="#e6af5d" stroke-width="1">
                                                        </circle>
                                                    </g>
                                                    <path data-name="Path 1"
                                                        d="M49.525,14.265l-.627.779,5.583,4.5H6.444v1h48.02L48.9,24.954l.621.783L56.7,20.044Z"
                                                        fill="#e6af5d">
                                                    </path>
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="text-center">
                        <p>No services available at the moment. Please check back later.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- Services -->

<!-- Process -->
<section class="process">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">our process</span>
                    <h5 class="pq-section-main-title">How We Work</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 wow animated fadeInUp">
                <div class="pq-process-box text-center">
                    <div class="pq-process-step">01</div>
                    <div class="pq-process-icon">
                        <i class="flaticon-consultation"></i>
                    </div>
                    <h5 class="pq-process-title">Consultation</h5>
                    <p class="pq-process-description">Initial discussion to understand your requirements and vision.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mt-4 mt-md-0 wow animated fadeInUp">
                <div class="pq-process-box text-center">
                    <div class="pq-process-step">02</div>
                    <div class="pq-process-icon">
                        <i class="flaticon-design"></i>
                    </div>
                    <h5 class="pq-process-title">Design & Planning</h5>
                    <p class="pq-process-description">Creating detailed designs and project planning.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mt-4 mt-lg-0 wow animated fadeInUp">
                <div class="pq-process-box text-center">
                    <div class="pq-process-step">03</div>
                    <div class="pq-process-icon">
                        <i class="flaticon-installation"></i>
                    </div>
                    <h5 class="pq-process-title">Installation</h5>
                    <p class="pq-process-description">Professional installation by our expert team.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mt-4 mt-lg-0 wow animated fadeInUp">
                <div class="pq-process-box text-center">
                    <div class="pq-process-step">04</div>
                    <div class="pq-process-icon">
                        <i class="flaticon-completion"></i>
                    </div>
                    <h5 class="pq-process-title">Completion</h5>
                    <p class="pq-process-description">Final inspection and project handover.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Process -->

<!-- Call to Action -->
<section class="call-to-action pq-bg-grey">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="pq-section-title pq-style-1">
                    <h5 class="pq-section-main-title text-black">Ready to Transform Your Space?</h5>
                    <p class="pq-section-description text-black">Contact us today for a free consultation and quote. Our team is ready to help you create the perfect marble and tile solution for your project.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="pq-btn-container text-right">
                    <a class="pq-button pq-button-flat" href="contact.php">
                        <div class="pq-button-block">
                            <span class="pq-button-text">Contact Us</span>
                            <span class="pq-button-line-right"></span>
                            <i class="ion ion-ios-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Call to Action -->

<?php include 'includes/footer.php'; ?>
