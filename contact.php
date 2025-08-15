<?php 
require_once 'config/config.php';
$current_page = 'contact';
$page_title = 'Contact Us - Doniv marble';

$message = '';
$message_type = '';

// Handle form submission
if ($_POST) {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $user_message = sanitize($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($user_message)) {
        $message = 'Please fill in all required fields.';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $message_type = 'error';
    } else {
        // Here you can add email functionality or save to database
        // For now, we'll just show a success message
        $message = 'Thank you for your message! We will get back to you soon.';
        $message_type = 'success';
        
        // You can add email sending code here
        // mail($to, $subject, $user_message, $headers);
    }
}

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="pq-breadcrumb">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <nav aria-label="breadcrumb">
                    <div class="pq-breadcrumb-title">
                        <h1>Contact Us</h1>
                    </div>
                    <div class="pq-breadcrumb-container mt-2">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home mr-2"></i>Home</a></li>
                            <li class="breadcrumb-item active">Contact Us</li>
                        </ol>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb -->

<!-- Contact Information -->
<section class="contact-info pq-bg-grey">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">get in touch</span>
                    <h5 class="pq-section-main-title">Contact Information</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 wow animated fadeInUp">
                <div class="pq-contact-box text-center">
                    <div class="pq-contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="pq-contact-info">
                        <h5>Showroom Location</h5>
                        <p>Shop no. 1675, Road 432<br>0704 Salmabad<br>Kingdom of Bahrain</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mt-4 mt-md-0 wow animated fadeInUp">
                <div class="pq-contact-box text-center">
                    <div class="pq-contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="pq-contact-info">
                        <h5>Phone Numbers</h5>
                        <p><a href="tel:+97317785525">+973-17785525</a><br>
                        <a href="tel:+97336630306">+973-36630306</a><br>
                        <a href="tel:+97334030306">+973-34030306</a></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 mt-4 mt-lg-0 wow animated fadeInUp">
                <div class="pq-contact-box text-center">
                    <div class="pq-contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="pq-contact-info">
                        <h5>Email Address</h5>
                        <p><a href="mailto:vinod0doniv@gmail.com">vinod0doniv@gmail.com</a><br><a href="mailto:donivmar@batelco.com.bh">donivmar@batelco.com.bh</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact Information -->

<!-- Factory Information -->
<section class="factory-info">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">manufacturing facility</span>
                    <h5 class="pq-section-main-title">Factory Information</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 wow animated fadeInUp">
                <div class="pq-contact-box text-center">
                    <div class="pq-contact-icon">
                        <i class="fas fa-industry"></i>
                    </div>
                    <div class="pq-contact-info">
                        <h5>Factory Location</h5>
                        <p>Building no. 1359, Road 5136<br>0951 Askar<br>Kingdom of Bahrain</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mt-4 mt-md-0 wow animated fadeInUp">
                <div class="pq-contact-box text-center">
                    <div class="pq-contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="pq-contact-info">
                        <h5>Factory Contact</h5>
                        <p><a href="tel:+97317785525">+973-17785525</a><br>
                        <a href="tel:+97336730306">+973-36730306</a></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 mt-4 mt-lg-0 wow animated fadeInUp">
                <div class="pq-contact-box text-center">
                    <div class="pq-contact-icon">
                        <i class="fas fa-hammer"></i>
                    </div>
                    <div class="pq-contact-info">
                        <h5>Manufacturing</h5>
                        <p>Custom marble processing<br>Quality stone fabrication<br>Precision cutting & finishing</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Factory Information -->

<!-- Contact Form -->
<section class="contact-form">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">send message</span>
                    <h5 class="pq-section-main-title">Get In Touch</h5>
                    <p class="pq-section-description">Have a question or want to discuss your project? Fill out the form below and we'll get back to you as soon as possible.</p>
                </div>
                
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo $message; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <?php endif; ?>
                
                <form method="POST" class="pq-contact-form">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="pq-form-group">
                                <input type="text" name="name" class="form-control" placeholder="Your Name *" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="pq-form-group">
                                <input type="email" name="email" class="form-control" placeholder="Your Email *" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="pq-form-group">
                                <input type="tel" name="phone" class="form-control" placeholder="Your Phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="pq-form-group">
                                <input type="text" name="subject" class="form-control" placeholder="Subject" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="pq-form-group">
                                <textarea name="message" class="form-control" rows="6" placeholder="Your Message *" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="pq-btn-container text-center">
                                <button type="submit" class="pq-button pq-button-flat">
                                    <div class="pq-button-block">
                                        <span class="pq-button-text">Send Message</span>
                                        <span class="pq-button-line-right"></span>
                                        <i class="ion ion-ios-arrow-right"></i>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!-- Contact Form -->

<!-- Map Section -->
<section class="map-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center mb-5">
                    <span class="pq-section-sub-title">find us</span>
                    <h5 class="pq-section-main-title">Our Locations</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="pq-map-container">
                    <h6 class="text-center mb-3"><i class="fas fa-store mr-2"></i>Showroom Location - Salmabad</h6>
                    <div class="pq-map">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3580.54119864602!2d50.52794647541435!3d26.17906757709206!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjbCsDEwJzQ0LjYiTiA1MMKwMzEnNDkuOSJF!5e0!3m2!1sen!2sin!4v1754474343509!5m2!1sen!2sin" 
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="text-center mt-3">
                        <p><strong>Shop no. 1675, Road 432<br>0704 Salmabad, Kingdom of Bahrain</strong></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="pq-map-container">
                    <h6 class="text-center mb-3"><i class="fas fa-industry mr-2"></i>Factory Location - Askar</h6>
                    <div class="pq-map">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3583.8418499884656!2d50.5912284754107!3d26.071424477158622!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjbCsDA0JzE3LjEiTiA1MMKwMzUnMzcuNyJF!5e0!3m2!1sen!2sin!4v1754474285756!5m2!1sen!2sin" 
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="text-center mt-3">
                        <p><strong>Building no. 1359, Road 5136<br>0951 Askar, Kingdom of Bahrain</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Map Section -->

<!-- Business Hours -->
<section class="business-hours pq-bg-grey">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pq-section-title pq-style-1 text-center">
                    <span class="pq-section-sub-title">working hours</span>
                    <h5 class="pq-section-main-title">Business Hours</h5>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="pq-business-hours">
                    <ul>
                        <li>
                            <span class="day">Monday - Friday</span>
                            <span class="time">8:00 AM - 6:00 PM</span>
                        </li>
                        <li>
                            <span class="day">Saturday</span>
                            <span class="time">9:00 AM - 4:00 PM</span>
                        </li>
                        <li>
                            <span class="day">Sunday</span>
                            <span class="time">Closed</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Business Hours -->

<?php include 'includes/footer.php'; ?>
