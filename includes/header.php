<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title><?php echo isset($page_title) ? $page_title : getSetting('site_name', 'Doniv marble') . ' - Premium Marble & Tiles'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Doniv marble - Premium quality marble, granite, and tiles supplier. Discover our extensive collection of natural stones, marble flooring, and premium tiles for residential and commercial projects.'; ?>">
    <meta name="keywords" content="<?php echo isset($page_keywords) ? $page_keywords : 'marble, granite, tiles, natural stone, marble flooring, premium tiles, stone supplier, marble dealer, granite slabs, marble installation, interior design, construction materials'; ?>">
    <meta name="author" content="<?php echo getSetting('site_name', 'Doniv marble'); ?>">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title : getSetting('site_name', 'Doniv marble') . ' - Premium Marble & Tiles'; ?>">
    <meta property="og:description" content="<?php echo isset($page_description) ? $page_description : 'Premium quality marble, granite, and tiles supplier. Discover our extensive collection for your residential and commercial projects.'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:image" content="<?php echo 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . '/' . getSetting('site_logo', 'images/Logo/logo.png'); ?>">
    <meta property="og:site_name" content="<?php echo getSetting('site_name', 'Doniv marble'); ?>">
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo isset($page_title) ? $page_title : getSetting('site_name', 'Doniv marble') . ' - Premium Marble & Tiles'; ?>">
    <meta name="twitter:description" content="<?php echo isset($page_description) ? $page_description : 'Premium quality marble, granite, and tiles supplier. Discover our extensive collection for your projects.'; ?>">
    <meta name="twitter:image" content="<?php echo 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . '/' . getSetting('site_logo', 'images/Logo/logo.png'); ?>">
    
    <!-- Additional SEO Tags -->
    <link rel="canonical" content="<?php echo 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta name="geo.region" content="IN">
    <meta name="geo.placename" content="India">
    <meta name="theme-color" content="#7f1a19">
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="images/favicon.ico">
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <link rel="apple-touch-icon" href="images/favicon.ico">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Rev-slider -->
    <link rel="stylesheet" href="rev/css/rs6.css">
    <link rel="stylesheet" href="rev/fonts/font-awesome/css/font-awesome.css">
    <link rel="stylesheet" href="rev/fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
    <link rel="stylesheet" href="rev/fonts/pe-icon-7-stroke/css/helper.css">
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <!-- Animation -->
    <link rel="stylesheet" href="css/animations.min.css">
    <!-- Icons -->
    <link rel="stylesheet" href="fonts/font-awesome/css/all.min.css">
    <link rel="stylesheet" href="css/ionicons.min.css">
    <link rel="stylesheet" href="fonts/themify-icons/themify-icons.css">
    <link rel="stylesheet" href="fonts/flaticon/flaticon.css">
    <!-- Magnefic Popup -->
    <link rel="stylesheet" href="css/magnific-popup.min.css">
    <!-- Style -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Responsive -->
    <link rel="stylesheet" href="css/responsive.css">
    <style>
        header#pq-header .pq-bottom-header .navbar .navbar-brand img {
    height: 97px;
}
.btn-primary {
    --bs-btn-color: #fff;
    --bs-btn-bg: #7f1a19;
    --bs-btn-border-color: #7f1a19;
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #7f1a19;
    --bs-btn-hover-border-color: #7f1a19;
    --bs-btn-focus-shadow-rgb: 49,132,253;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #7f1a19;
    --bs-btn-active-border-color: #7f1a19;
    --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
    --bs-btn-disabled-color: #fff;
    --bs-btn-disabled-bg: #7f1a19;
    --bs-btn-disabled-border-color: #7f1a19;
}

footer#pq-footer .pq-footer-top {
    padding: 0px 0 40px 0px;
    position: relative;
    z-index: 9;
    margin: 17px;
}

@media (max-width: 767px) {
    header#pq-header .pq-bottom-header .navbar .navbar-brand img {
        height: 52px;
    }
    header#pq-header .pq-bottom-header .navbar-toggler {
    font-size: 20px;
    padding: 12px 18px;
    line-height: normal;
    float: right;
    outline: none;
    margin: 0 0 0 15px;
    color: var(--white-color);
    box-shadow: none;
    background: #30373f00;
}
}

    </style>
    
    <!-- Structured Data (JSON-LD) for SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?php echo getSetting('site_name', 'Doniv marble'); ?>",
        "url": "<?php echo 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST']; ?>",
        "logo": "<?php echo 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . '/' . getSetting('site_logo', 'images/Logo/logo.png'); ?>",
        "description": "Premium quality marble, granite, and tiles supplier. Extensive collection of natural stones for residential and commercial projects.",
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "Customer Service",
            "availableLanguage": "English"
        },
        "sameAs": [],
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "IN"
        },
        "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Marble and Tiles Catalog",
            "itemListElement": [
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Product",
                        "name": "Premium Marble",
                        "category": "Building Materials"
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Product",
                        "name": "Granite Slabs",
                        "category": "Building Materials"
                    }
                },
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Product",
                        "name": "Premium Tiles",
                        "category": "Building Materials"
                    }
                }
            ]
        }
    }
    </script>
</head>

<body>
    <!-- Loading -->
    <div id="pq-loading">
        <div id="pq-loading-center">
            <img src="<?php echo getSetting('site_logo', 'images/Logo/logo.png'); ?>" alt="Loading">
        </div>
    </div>
    <!-- Loading -->

    <!-- Header -->
    <header id="pq-header" class="pq-header-default pq-has-sticky">
        <div class="pq-bottom-header">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg navbar-light">
                            <a class="navbar-brand" href="index.php">
                                <img class="img-fluid logo" src="<?php echo getSetting('site_logo', 'images/Logo/logo.png'); ?>" alt="<?php echo getSetting('site_name', 'Doniv marble'); ?>">
                            </a>
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <div id="pq-menu-contain" class="pq-menu-contain">
                                    <ul id="pq-main-menu" class="navbar-nav ml-auto">
                                        <li class="menu-item <?php echo ($current_page == 'home') ? 'current-menu-item' : ''; ?>">
                                            <a href="index.php">Home</a>
                                        </li>
                                        <li class="menu-item <?php echo ($current_page == 'about') ? 'current-menu-item' : ''; ?>">
                                            <a href="about.php">About</a>
                                        </li>
                                        <li class="menu-item <?php echo ($current_page == 'services') ? 'current-menu-item' : ''; ?>">
                                            <a href="services.php">Services</a>
                                        </li>
                                        <li class="menu-item <?php echo ($current_page == 'gallery') ? 'current-menu-item' : ''; ?>">
                                            <a href="gallery.php">Gallery</a>
                                        </li>
                                        <li class="menu-item <?php echo ($current_page == 'stock') ? 'current-menu-item' : ''; ?>">
                                            <a href="stock.php">Our Stock</a>
                                        </li>
                                        <li class="menu-item <?php echo ($current_page == 'contact') ? 'current-menu-item' : ''; ?>">
                                            <a href="contact.php">Contact</a>
                                        </li>
                                    </ul>
                                </div>
                           
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
