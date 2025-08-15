    <!-- Footer -->
    <footer id="pq-footer">
        <div class="pq-footer-style-1">
            <div class="pq-footer-top">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="pq-footer-block">
                                <img src="images/Logo/logo.png" class="pq-footer-logo" alt="Doniv marble">
                                <p>We are the leading provider of premium marble and tile solutions. Quality craftsmanship and customer satisfaction are our top priorities.</p>
                                <div class="pq-footer-social">
                                    <ul class="mt-2">
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="pq-footer-block">
                                <h4 class="footer-title">Quick Links</h4>
                                <div class="menu-useful-links-container">
                                    <ul>
                                        <li><a href="index.php">Home</a></li>
                                        <li><a href="about.php">About Us</a></li>
                                        <li><a href="services.php">Our Services</a></li>
                                        <li><a href="gallery.php">Gallery</a></li>
                                        <li><a href="contact.php">Contact Us</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="pq-footer-block">
                                <h4 class="footer-title">Our Services</h4>
                                <div class="menu-useful-links-container">
                                    <ul>
                                        <li><a href="#">Marble Installation</a></li>
                                        <li><a href="#">Marble Restoration</a></li>
                                        <li><a href="#">Custom Design</a></li>
                                        <li><a href="#">Tile Installation</a></li>
                                        <li><a href="#">Maintenance</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="pq-footer-block">
                                <h4 class="footer-title">Contact Info</h4>
                                <div class="pq-footer-contact">
                                    <ul>
                                        <li>
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span>
                                                DONIV MARBLE W.L.L SHOWROOM<br>
                                                Shop No. 1675, Road 432, 0704 Salmabad,<br>
                                                Kingdom of Bahrain
                                            </span> 
                                            <br>
                                        </li>
                                        <li>
                                            <i class="fas fa-phone"></i>
                                            <span><a href="tel:+97317785525">+973-17785525</a></span>
                                        </li>
                                        <li>
                                            <i class="fas fa-envelope"></i>
                                            <span><a href="mailto:vinod0doniv@gmail.com">vinod0doniv@gmail.com</a></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pq-footer-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="pq-footer-copyright">
                                <span>Copyright © <?php echo date('Y'); ?> Doniv marble. All Rights Reserved.</span>
                            </div>
                        </div>
                   
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to top -->
    <div id="back-to-top" class="active">
        <a id="top" class="top" href="#"><i class="ion-android-arrow-up"></i></a>
    </div>

    <!-- Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/jquery.countTo.min.js"></script>
    <script src="js/progressbar.js"></script>
    <script src="js/isotope.pkgd.min.js"></script>
    
    <!-- Revolution Slider -->
    <script src="rev/js/rbtools.min.js"></script>
    <script src="rev/js/rs6.min.js"></script>
    <script src="js/rev-custom.js"></script>
    
    <script src="js/custom.js"></script>
    
    <!-- Simple fallback script for Revolution Slider -->
    <script>
    jQuery(document).ready(function($) {
        // Initialize Revolution Slider if it exists
        if ($("#rev_slider_5_1").length > 0) {
            // Call the slider initialization
            if (typeof RS_MODULES !== 'undefined' && RS_MODULES.modules && RS_MODULES.modules["revslider51"]) {
                RS_MODULES.modules["revslider51"].init();
            }
        }
        
        // Wait for Revolution Slider to initialize, if it fails show fallback
        setTimeout(function() {
            if ($("#rev_slider_5_1_wrapper").is(':visible') && $("#rev_slider_5_1_wrapper").css('visibility') === 'hidden') {
                // If slider wrapper is hidden (meaning it didn't initialize), show fallback
                console.log('Revolution Slider failed to initialize, using fallback content');
                $("#rev_slider_5_1_wrapper").hide();
                // You could show a fallback banner here if needed
            }
        }, 3000); // Wait 3 seconds for initialization
        
        // Enhanced back to top functionality (in addition to custom.js)
        var backToTop = $('#back-to-top');
        
        // Ensure back to top button works even if custom.js fails
        $('#top, .top').on('click', function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, 800, 'swing');
            return false;
        });
        
        // Additional scroll handler to ensure visibility with active class
        $(window).scroll(function() {
            if ($(this).scrollTop() > 250) {
                backToTop.addClass('active').fadeIn(400);
            } else {
                backToTop.removeClass('active').fadeOut(400);
            }
        });
        
        // Make sure it starts without active class
        backToTop.removeClass('active').hide();
        
        // Trigger scroll to set initial state
        $(window).trigger('scroll');
    });
    </script>
</body>
</html>
