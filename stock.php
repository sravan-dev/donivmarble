<?php 
require_once 'config/config.php';
$current_page = 'stock';
$page_title = 'Our Stock - Doniv marble';

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="pq-breadcrumb">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <nav aria-label="breadcrumb">
                    <div class="pq-breadcrumb-title">
                        <h1>Our Stock</h1>
                    </div>
                    <div class="pq-breadcrumb-container mt-2">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home mr-2"></i>Home</a></li>
                            <li class="breadcrumb-item active">Our Stock</li>
                        </ol>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb -->
<style>
    section {
    padding: 21px 0;
    position: relative;
}
</style>
<!-- Stock Introduction -->
<section class="stock-intro">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">available materials</span>
                    <h5 class="pq-section-main-title">Our Current Stock</h5>
                    <p class="pq-section-description">We maintain a diverse inventory of premium marble, granite, and stone products ready for your projects. Browse our current stock below or contact us for specific requirements.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Stock Introduction -->

<!-- Stock Categories -->
<section class="stock-categories">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-filter-button-group">
                    <button data-filter="*" class="active">All</button>
                    <button data-filter=".marble">Marble</button>
                    <button data-filter=".granite">Granite</button>
                    <button data-filter=".quartz">Quartz</button>
                    <button data-filter=".limestone">Limestone</button>
                </div>
            </div>
        </div>
        <div class="row stock-grid">
            <?php
            // Get all stock items from database
            $stmt = $db->prepare("SELECT * FROM stock ORDER BY created_at DESC");
            $stmt->execute();
            $stock_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Check if we have stock items
            if (!empty($stock_items)) {
                foreach ($stock_items as $item) {
                    // Handle image path
                    $image_path = '';
                    if (!empty($item['image'])) {
                        if (strpos($item['image'], '/') !== false) {
                            // Full path provided
                            $image_path = $item['image'];
                        } else if (strpos($item['image'], 'uploads/') !== false) {
                            // Path starts with uploads/
                            $image_path = $item['image'];
                        } else {
                            // Just filename provided
                            $image_path = 'uploads/stock/' . $item['image'];
                        }
                    } else {
                        // No image, use placeholder
                        $image_path = 'images/stock/placeholder.jpg';
                    }
                    
                    // Get the category CSS class
                    $category_class = strtolower($item['category']);
                    
                    // Availability badge class
                    $badge_class = ($item['in_stock'] > 0) ? 'badge-success' : 'badge-danger';
                    $availability = ($item['in_stock'] > 0) ? 'In Stock' : 'Out of Stock';
            ?>
                <div class="col-lg-4 col-md-6 stock-item <?php echo $category_class; ?> mb-4">
                    <div class="pq-stock-box">
                        <div class="pq-stock-image">
                            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="img-fluid">
                            <span class="badge <?php echo $badge_class; ?>"><?php echo $availability; ?></span>
                        </div>
                        <div class="pq-stock-info">
                            <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="pq-stock-details">
                                <div class="row">
                                    <div class="col-6">
                                        <strong>Category:</strong> <?php echo htmlspecialchars($item['category']); ?>
                                    </div>
                                    <div class="col-6">
                                        <strong>Origin:</strong> <?php echo htmlspecialchars($item['origin']); ?>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-6">
                                        <strong>Thickness:</strong> <?php echo htmlspecialchars($item['thickness']); ?>
                                    </div>
                                    <div class="col-6">
                                        <strong>Finish:</strong> <?php echo htmlspecialchars($item['finish']); ?>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <a href="contact.php" class="pq-button">
                                            <div class="pq-button-block">
                                                <span class="pq-button-text">Inquire Now</span>
                                                <i class="ion ion-ios-arrow-right"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
                // No stock items found
                echo '<div class="col-12"><div class="alert alert-info text-center">Currently updating our stock inventory. Please check back soon or contact us for current availability.</div></div>';
            }
            ?>
        </div>
    </div>
</section>
<!-- Stock Categories -->

<!-- Stock Request -->
<section class="stock-request pq-bg-grey">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">custom orders</span>
                    <h5 class="pq-section-main-title">Looking for Something Specific?</h5>
                    <p class="pq-section-description">Don't see what you're looking for? We can source specific materials for your project needs.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="pq-contact-box text-center">
                    <p>Contact our team with your requirements and we'll help you find the perfect material for your project.</p>
                    <a href="contact.php" class="pq-button pq-button-flat">
                        <div class="pq-button-block">
                            <span class="pq-button-text">Request Custom Order</span>
                            <span class="pq-button-line-right"></span>
                            <i class="ion ion-ios-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Stock Request -->

<!-- Add custom styles for stock page -->
<style>
.pq-stock-box {
    border: 1px solid #eaeaea;
    border-radius: 5px;
    overflow: hidden;
    background-color: #fff;
    box-shadow: 0 0 15px rgba(0,0,0,0.05);
    height: 100%;
    transition: all 0.3s ease;
}

.pq-stock-box:hover {
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    transform: translateY(-5px);
}

.pq-stock-image {
    position: relative;
    overflow: hidden;
}

.pq-stock-image img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}

.pq-stock-image .badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 5px 10px;
    font-size: 12px;
    border-radius: 3px;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-danger {
    background-color: #dc3545;
    color: white;
}

.pq-stock-info {
    padding: 20px;
}

.pq-stock-info h5 {
    margin-bottom: 10px;
    font-weight: 600;
    font-size: 18px;
}

.pq-stock-info p {
    margin-bottom: 15px;
    color: #666;
    font-size: 14px;
}

.pq-stock-details {
    border-top: 1px solid #eee;
    padding-top: 15px;
    font-size: 14px;
}

.pq-filter-button-group {
    text-align: center;
    margin-bottom: 30px;
}

.pq-filter-button-group button {
    background: none;
    border: 2px solid #eaeaea;
    padding: 8px 20px;
    margin: 0 5px 10px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    color: #333;
    transition: all 0.3s ease;
    cursor: pointer;
}

.pq-filter-button-group button.active,
.pq-filter-button-group button:hover {
    background-color: #c5a47e;
    border-color: #c5a47e;
    color: #fff;
}

.stock-item {
    margin-bottom: 30px;
}
</style>

<!-- Add isotope script for filtering -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize isotope for filtering
    var grid = document.querySelector('.stock-grid');
    var iso = new Isotope(grid, {
        itemSelector: '.stock-item',
        layoutMode: 'fitRows'
    });

    // Filter buttons
    var filterButtons = document.querySelectorAll('.pq-filter-button-group button');
    filterButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            // Remove active class
            document.querySelector('.pq-filter-button-group button.active').classList.remove('active');
            // Add active class to clicked button
            this.classList.add('active');
            
            // Filter items
            var filterValue = this.getAttribute('data-filter');
            iso.arrange({ filter: filterValue });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
