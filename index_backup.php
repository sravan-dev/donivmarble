<?php 
require_once 'config/config.php';
$current_page = 'home';
$page_title = 'Home - Doniv marble';

// Get slider items for display
$stmt = $db->prepare("SELECT * FROM slider WHERE status = 1 ORDER BY sort_order ASC, created_at ASC");
$stmt->execute();
$slider_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get services for display
$stmt = $db->prepare("SELECT * FROM services WHERE status = 1 LIMIT 6");
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    <!-- Dynamic Revolution Slider -->
    <div>
        <p class="rs-p-wp-fix"></p>
        <rs-module-wrap id="rev_slider_5_1_wrapper" data-alias="home-11" data-source="gallery"
            style="background:transparent;padding:0;margin:0px auto;margin-top:0;margin-bottom:0;">
            <rs-module id="rev_slider_5_1" data-version="6.5.31">
                <rs-slides>
                    <?php foreach($slider_items as $index => $slide): ?>
                    <rs-slide style="position: absolute;" data-key="rs-<?php echo $index + 1; ?>" data-title="<?php echo htmlspecialchars($slide['title']); ?>"
                        data-anim="adpr:false;ms:300;" data-in="o:0;" data-out="a:false;">
                        
                        <?php if (!empty($slide['background_image'])): ?>
                            <?php 
                            // Handle both new filename-only format and old full-path format
                            $image_path = (strpos($slide['background_image'], '/') !== false || strpos($slide['background_image'], '\\') !== false) 
                                ? $slide['background_image'] 
                                : SLIDER_UPLOAD_URL . $slide['background_image'];
                            $full_image_path = (strpos($slide['background_image'], '/') !== false || strpos($slide['background_image'], '\\') !== false) 
                                ? $slide['background_image'] 
                                : SLIDER_UPLOAD_DIR . $slide['background_image'];
                            ?>
                            <?php if (file_exists($full_image_path)): ?>
                        <img src="rev/assets/dummy.png" alt="<?php echo htmlspecialchars($slide['title']); ?>"
                            title="<?php echo htmlspecialchars($slide['title']); ?>" width="1080" height="450"
                            class="rev-slidebg tp-rs-img rs-lazyload"
                            data-lazyload="<?php echo $image_path; ?>" data-no-retina>
                            <?php else: ?>
                        <img src="rev/assets/dummy.png" alt="<?php echo htmlspecialchars($slide['title']); ?>"
                            title="<?php echo htmlspecialchars($slide['title']); ?>" width="1080" height="450"
                            class="rev-slidebg tp-rs-img rs-lazyload"
                            data-lazyload="images/background-Images/bg-img-1.jpg" data-no-retina>
                            <?php endif; ?>
                        <?php else: ?>
                        <img src="rev/assets/dummy.png" alt="<?php echo htmlspecialchars($slide['title']); ?>"
                            title="<?php echo htmlspecialchars($slide['title']); ?>" width="1080" height="450"
                            class="rev-slidebg tp-rs-img rs-lazyload"
                            data-lazyload="images/background-Images/bg-img-1.jpg" data-no-retina>
                        <?php endif; ?>
                        
                        <?php if (!empty($slide['background_video'])): ?>
                            <?php 
                            // Handle both new filename-only format and old full-path format for video
                            $video_path = (strpos($slide['background_video'], '/') !== false || strpos($slide['background_video'], '\\') !== false) 
                                ? $slide['background_video'] 
                                : SLIDER_UPLOAD_URL . $slide['background_video'];
                            ?>
                        <rs-bgvideo
                            data-video="w:100%;h:100%;nse:false;l:true;ptimer:false;vfc:true;do:1;doca:rgba(0, 0, 0, <?php echo $slide['overlay_opacity']; ?>);docb:rgba(0, 0, 0, <?php echo $slide['overlay_opacity']; ?>);"
                            data-mp4="<?php echo $video_path; ?>"></rs-bgvideo>
                        <?php endif; ?>
                        
                        <?php if (!empty($slide['subtitle'])): ?>
                        <rs-layer id="slider-<?php echo $index + 1; ?>-slide-layer-1" class="rs-subtitle-font" data-type="text"
                            data-color="#e6af5d" data-rsp_ch="on" data-xy="x:c;y:m,m,m,t;yo:-70px,-50px,-70px,180px;"
                            data-text="w:normal;s:16,14,14,12;l:24,22,22,20;ls:1.6px,1.6px,1.6px,0px;fw:600;"
                            data-frame_0="y:50,41,31,19;" data-frame_1="st:300;sp:1000;sR:300;"
                            data-frame_999="o:0;st:w;sR:7700;" style="z-index:10;text-transform:uppercase;">
                            <?php echo htmlspecialchars($slide['subtitle']); ?>
                        </rs-layer>
                        <?php endif; ?>
                        
                        <rs-layer id="slider-<?php echo $index + 1; ?>-slide-layer-3" class="rs-title-font" data-type="text"
                            data-color="#ffffff" data-rsp_ch="on" data-xy="x:c;y:m,m,m,t;yo:-10px,10px,-10px,240px;"
                            data-text="w:normal;s:60,50,40,30;l:65,55,45,35;fw:700;"
                            data-frame_0="x:-50,0,0,0;y:100,0,0,0;o:0;" data-frame_1="st:600;sp:1200;sR:600;"
                            data-frame_999="o:0;st:w;sR:7200;" style="z-index:11;">
                            <?php echo htmlspecialchars($slide['title']); ?>
                        </rs-layer>
                        
                        <?php if (!empty($slide['description'])): ?>
                        <rs-layer id="slider-<?php echo $index + 1; ?>-slide-layer-4" data-type="text" data-color="#ffffff" data-rsp_ch="on"
                            data-xy="x:c;y:m,m,m,t;yo:80px,90px,80px,320px;"
                            data-text="w:normal;s:18,16,14,12;l:30,28,24,20;"
                            data-frame_0="x:50,0,0,0;y:100,0,0,0;o:0;" data-frame_1="st:900;sp:1200;sR:900;"
                            data-frame_999="o:0;st:w;sR:6900;" style="z-index:12;">
                            <?php echo htmlspecialchars($slide['description']); ?>
                        </rs-layer>
                        <?php endif; ?>
                        
                        <?php if (!empty($slide['button_text']) && !empty($slide['button_link'])): ?>
                        <rs-layer id="slider-<?php echo $index + 1; ?>-slide-layer-5" data-type="button" data-color="#000000" data-rsp_ch="on"
                            data-xy="x:c;y:m,m,m,t;yo:160px,170px,160px,400px;" data-text="w:normal;s:16,14,12,10;l:20,18,16,14;fw:600;"
                            data-dim="minh:0px,none,none,none;" data-padding="t:18,15,11,7;r:35,29,22,14;b:18,15,11,7;l:35,29,22,14;"
                            data-border="bor:30px,30px,30px,30px;" data-frame_0="y:100,82,62,38;"
                            data-frame_1="st:1200;sp:1200;sR:1200;" data-frame_999="o:0;st:w;sR:6600;"
                            data-frame_hover="bgc:#e6af5d;boc:#e6af5d;bor:30px,30px,30px,30px;"
                            style="z-index:13;background-color:#e6af5d;border-color:#e6af5d;cursor:pointer;"
                            data-actions="o:click;a:simplelink;target:_self;url:<?php echo htmlspecialchars($slide['button_link']); ?>;">
                            <?php echo htmlspecialchars($slide['button_text']); ?>
                        </rs-layer>
                        <?php endif; ?>
                    </rs-slide>
                    <?php endforeach; ?>
                </rs-slides>
            </rs-module>
        </rs-module-wrap>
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
                            <span class="pq-button-text">view all services</span>
                            <span class="pq-button-line-right"></span>
                            <i class="ion ion-ios-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach(array_slice($services, 0, 3) as $service): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="pq-fancy-box pq-style-1 text-left h-100">
                    <div class="pq-fancy-box-icon">
                        <i class="<?php echo $service['icon'] ?? 'flaticon-marble'; ?>"></i>
                    </div>
                    <div class="pq-fancy-box-right-icon">
                        <i class="<?php echo $service['icon'] ?? 'flaticon-marble'; ?>" aria-hidden="true"></i>
                    </div>
                    <div class="pq-fancy-box-info">
                        <h5 class="pq-fancy-box-title"><?php echo htmlspecialchars($service['title']); ?></h5>
                        <p class="pq-fancy-box-description"><?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?></p>
                        <div class="pq-btn-container">
                            <a class="pq-button pq-button-link" href="services.php">
                                <div class="pq-button-block">
                                    <div class="pq-svg"><svg xmlns="http://www.w3.org/2000/svg" width="64.356"
                                            height="36.52" viewBox="0 0 64.356 36.52">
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
        </div>
    </div>
</section>
<!-- Services -->

<!-- About Us -->
<section class="about-us py-5">
    <div class="floating-image floating-image-right floating-image-1">
        <img src="images/floating-images/1.png" alt="floating-image">
    </div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6 col-lg-6 mb-5 mb-lg-0">
                <div class="pq-about-us-img">
                    <img src="images/about-us/about-img.jpg" class="pq-about-us-img-1 img-fluid" alt="about">
                    <img src="images/about-us/about-2.png" class="pq-about-us-img-2" alt="about">
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="pq-section-title pq-style-1 text-left">
                    <span class="pq-section-sub-title">About Company</span>
                    <h5 class="pq-section-main-title">We Are Doniv marble Industry</h5>
                    <p class="pq-section-description">We are the leading provider of premium marble and tile solutions. With years of experience in the industry, we specialize in delivering high-quality marble installation, restoration, and custom design services.</p>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-6">
                        <div class="pq-list-item">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    <span>Quality Materials</span>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    <span>Expert Installation</span>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    <span>Custom Design</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="pq-list-item">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    <span>Professional Team</span>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    <span>Timely Delivery</span>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-primary me-2"></i>
                                    <span>After Sales Support</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="pq-btn-container mt-4">
                    <a class="pq-button pq-button-flat" href="about.php">
                        <div class="pq-button-block">
                            <span class="pq-button-text">read more</span>
                            <span class="pq-button-line-right"></span>
                            <i class="ion ion-ios-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Us -->

<!-- Gallery -->
<section class="portfolio pq-bg-grey py-5">
    <div class="container-fluid p-0">
        <div class="row no-gutters align-items-center">
            <div class="col-xl-6 col-lg-6">
                <div class="pq-section-title pq-style-1 text-left px-4 px-lg-5 py-5">
                    <span class="pq-section-sub-title">Gallery</span>
                    <h5 class="pq-section-main-title">Our Recent Work</h5>
                    <p class="pq-section-description">Browse through our portfolio of completed projects showcasing our expertise in marble and tile installations.</p>
                    <div class="pq-btn-container mt-4">
                        <a class="pq-button pq-button-flat" href="gallery.php">
                            <div class="pq-button-block">
                                <span class="pq-button-text">view gallery</span>
                                <span class="pq-button-line-right"></span>
                                <i class="ion ion-ios-arrow-right"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="row no-gutters">
                    <?php foreach(array_slice($gallery_items, 0, 4) as $item): ?>
                    <div class="col-md-6">
                        <div class="pq-portfoliobox pq-style-1">
                            <div class="pq-portfolio-block">
                                <div class="pq-portfolio-img">
                                    <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="img-fluid">
                                </div>
                                <div class="pq-portfolio-info">
                                    <h5><?php echo htmlspecialchars($item['title']); ?></h5>
                                    <span><?php echo htmlspecialchars($item['category']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Gallery -->

<?php include 'includes/footer.php'; ?>
