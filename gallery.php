<?php 
require_once 'config/config.php';
$current_page = 'gallery';
$page_title = 'Gallery - Doniv marble';

// Get all active gallery items
$stmt = $db->prepare("SELECT * FROM gallery WHERE status = 1 ORDER BY created_at DESC");
$stmt->execute();
$gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique categories
$stmt = $db->prepare("SELECT DISTINCT category FROM gallery WHERE status = 1 AND category IS NOT NULL");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="pq-breadcrumb">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <nav aria-label="breadcrumb">
                    <div class="pq-breadcrumb-title">
                        <h1>Gallery</h1>
                    </div>
                    <div class="pq-breadcrumb-container mt-2">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home mr-2"></i>Home</a></li>
                            <li class="breadcrumb-item active">Gallery</li>
                        </ol>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb -->

<!-- Gallery -->
<section class="portfolio pq-bg-grey">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">our work</span>
                    <h5 class="pq-section-main-title">Project Gallery</h5>
                    <p class="pq-section-description">Explore our portfolio of completed projects showcasing our expertise in marble and tile installations across various categories.</p>
                </div>
            </div>
        </div>
        
        <?php if (!empty($categories)): ?>
        <!-- Filter Buttons -->
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-filter-box text-center mb-4">
                    <ul class="pq-masonry-filter" style="display: flex; justify-content: center; align-items: center; list-style: none; padding: 0; margin: 0; flex-wrap: wrap;">
                        <li style="margin: 0 10px;"><a data-filter="*" class="current" style="display: inline-block; padding: 10px 20px; background: #e6af5d; color: white; text-decoration: none; border-radius: 25px; transition: all 0.3s ease; font-weight: 500;">All</a></li>
                        <?php foreach($categories as $category): ?>
                        <li style="margin: 0 10px;"><a data-filter=".<?php echo strtolower(str_replace(' ', '-', $category)); ?>" style="display: inline-block; padding: 10px 20px; background: #f8f9fa; color: #333; text-decoration: none; border-radius: 25px; transition: all 0.3s ease; font-weight: 500; border: 1px solid #dee2e6;"><?php echo htmlspecialchars($category); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Gallery Items -->
        <div class="row pq-masonry">
            <?php if (!empty($gallery_items)): ?>
                <?php foreach($gallery_items as $item): ?>
                <?php 
                // Handle different image path formats
                $gallery_image = '';
                $gallery_image_exists = false;
                
                if (!empty($item['image'])) {
                    if (strpos($item['image'], 'images/') === 0) {
                        // Old format - use as is
                        $gallery_image = $item['image'];
                        $gallery_image_exists = file_exists($item['image']);
                    } else if (strpos($item['image'], GALLERY_UPLOAD_DIR) === 0) {
                        // Full path format - extract filename
                        $filename = basename($item['image']);
                        $gallery_image = GALLERY_UPLOAD_URL . $filename;
                        $gallery_image_exists = file_exists($item['image']);
                    } else {
                        // New format - just filename
                        $gallery_image = GALLERY_UPLOAD_URL . $item['image'];
                        $gallery_image_exists = file_exists(GALLERY_UPLOAD_DIR . $item['image']);
                    }
                } else {
                    $gallery_image = 'images/gallery/1.jpg'; // Default fallback
                    $gallery_image_exists = file_exists($gallery_image);
                }
                ?>
                <div class="col-xl-4 col-lg-6 col-md-6 pq-masonry-item <?php echo strtolower(str_replace(' ', '-', $item['category'])); ?>">
                    <?php if ($gallery_image_exists): ?>
                    <div class="pq-portfoliobox pq-style-1">
                        <div class="pq-portfolio-block">
                            <div class="pq-portfolio-img">
                                <img src="<?php echo $gallery_image; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                                <div class="pq-portfolio-info">
                                    <div class="pq-portfolio-info-text">
                                        <h5><?php echo htmlspecialchars($item['title']); ?></h5>
                                        <span><?php echo htmlspecialchars($item['category']); ?></span>
                                        <?php if (!empty($item['description'])): ?>
                                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <a class="pq-portfolio-link" href="<?php echo $gallery_image; ?>" data-fancybox="gallery">
                                        <i class="ion ion-ios-plus-outline"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <!-- Hidden item with missing image -->
                    <div style="display: none;" title="Image missing: <?php echo htmlspecialchars($item['image']); ?>"></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="text-center">
                        <p style="color: black !important;">No gallery items available at the moment. Please check back later.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- Gallery -->

<!-- Call to Action -->
<section class="call-to-action">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="pq-section-title pq-style-1">
                    <h5 class="pq-section-main-title text-black">Inspired by Our Work?</h5>
                    <p class="pq-section-description text-black">Let us create something beautiful for your space. Contact us today to discuss your marble and tile project requirements.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="pq-btn-container text-right">
                    <a class="pq-button pq-button-flat" href="contact.php">
                        <div class="pq-button-block">
                            <span class="pq-button-text">Start Your Project</span>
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
<!-- Additional JavaScript for gallery filtering -->
<style>
.pq-masonry-filter a:hover {
    background: #e6af5d !important;
    color: white !important;
    border: 1px solid #e6af5d !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(230, 175, 93, 0.3);
}

.pq-masonry-filter a.current {
    background: #e6af5d !important;
    color: white !important;
    border: 1px solid #e6af5d !important;
}

@media (max-width: 768px) {
    .pq-masonry-filter {
        flex-direction: column !important;
    }
    .pq-masonry-filter li {
        margin: 5px 0 !important;
    }
}
</style>

<script>
// Wait for DOM to be ready and ensure jQuery is available
function initializeGallery() {
    // Check if jQuery is available
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.isotope !== 'undefined') {
        var $ = jQuery;
        
        // Initialize isotope
        var $grid = $('.pq-masonry').isotope({
            itemSelector: '.pq-masonry-item',
            layoutMode: 'fitRows',
            percentPosition: true
        });
        
        // Filter items on button click
        $('.pq-masonry-filter').on('click', 'a', function(e) {
            e.preventDefault();
            var filterValue = $(this).attr('data-filter');
            $grid.isotope({ filter: filterValue });
            
            // Update active class and styling
            $('.pq-masonry-filter a').removeClass('current').css({
                'background': '#f8f9fa',
                'color': '#333',
                'border': '1px solid #dee2e6'
            });
            $(this).addClass('current').css({
                'background': '#e6af5d',
                'color': 'white',
                'border': '1px solid #e6af5d'
            });
        });
        
        // Initialize fancybox for gallery if available
        if (typeof $.fancybox !== 'undefined') {
            $('[data-fancybox="gallery"]').fancybox({
                buttons: [
                    "slideShow",
                    "thumbs",
                    "zoom",
                    "fullScreen",
                    "close"
                ],
                loop: true,
                protect: true
            });
        } else {
            // Fallback to magnific popup if available
            if (typeof $.magnificPopup !== 'undefined') {
                $('[data-fancybox="gallery"]').magnificPopup({
                    type: 'image',
                    gallery: {
                        enabled: true
                    }
                });
            }
        }
        
        console.log('Gallery initialized with jQuery and Isotope');
        
    } else {
        // Fallback for when jQuery or Isotope is not available
        console.log('jQuery or Isotope not available, using vanilla JavaScript fallback');
        
        // Simple filter functionality without isotope
        var filterButtons = document.querySelectorAll('.pq-masonry-filter a');
        var galleryItems = document.querySelectorAll('.pq-masonry-item');
        
        filterButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                var filter = this.getAttribute('data-filter');
                
                // Update active button
                filterButtons.forEach(function(btn) {
                    btn.classList.remove('current');
                    btn.style.background = '#f8f9fa';
                    btn.style.color = '#333';
                    btn.style.border = '1px solid #dee2e6';
                });
                
                this.classList.add('current');
                this.style.background = '#e6af5d';
                this.style.color = 'white';
                this.style.border = '1px solid #e6af5d';
                
                // Filter items
                galleryItems.forEach(function(item) {
                    if (filter === '*' || item.classList.contains(filter.substring(1))) {
                        item.style.display = 'block';
                        item.style.opacity = '1';
                    } else {
                        item.style.display = 'none';
                        item.style.opacity = '0';
                    }
                });
            });
        });
        
        // Simple lightbox functionality
        var galleryLinks = document.querySelectorAll('[data-fancybox="gallery"]');
        galleryLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Create modal overlay
                var overlay = document.createElement('div');
                overlay.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.9);z-index:9999;display:flex;align-items:center;justify-content:center;cursor:pointer;';
                
                var img = document.createElement('img');
                img.src = this.href;
                img.style.cssText = 'max-width:90%;max-height:90%;border-radius:8px;box-shadow:0 0 20px rgba(0,0,0,0.5);';
                
                overlay.appendChild(img);
                document.body.appendChild(overlay);
                
                // Close on click
                overlay.addEventListener('click', function(e) {
                    if (e.target === overlay) {
                        document.body.removeChild(overlay);
                    }
                });
                
                // Close on escape key
                var closeOnEscape = function(e) {
                    if (e.key === 'Escape') {
                        document.body.removeChild(overlay);
                        document.removeEventListener('keydown', closeOnEscape);
                    }
                };
                document.addEventListener('keydown', closeOnEscape);
            });
        });
    }
}

// Try to initialize immediately
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeGallery);
} else {
    initializeGallery();
}

// Fallback: try again after a short delay to ensure all scripts are loaded
setTimeout(function() {
    if (typeof jQuery === 'undefined' || typeof jQuery.fn.isotope === 'undefined') {
        console.log('Retrying gallery initialization...');
        initializeGallery();
    }
}, 1000);
</script>


