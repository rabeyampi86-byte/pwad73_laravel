<?php 
include 'includes/config.php';
$page_title = "Contact - Rivora Hotel Booking PHP Template";
$header_class = 'transparent header-light'; 
include 'includes/header.php'; 
?>

<!-- Main Content Begin -->
        

        <section class="jarallax text-light relative rounded-1 overflow-hidden mt-80 mt-sm-70 mx-2">
            <div class="de-gradient-edge-top"></div>
            <img src="images/background/1.webp" class="jarallax-img" alt="">
            <div class="container relative z-2">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <div class="subtitle id-color wow fadeInUp mb-2">Enjoy Your Stay</div>
                        <div class="clearfix"></div>
                        <h2 class="fs-60 fs-xs-8vw wow fadeInUp" data-wow-delay=".4s">Contact</h2>
                    </div>
                </div>
            </div>
            <div class="crumb-wrapper">
                <ul class="crumb">
                    <li><a href="index.php">Home</a></li>
                    <li class="active">Contact</li>
                </ul>
            </div>
            <div class="sw-overlay op-8"></div>
        </section>

        <section class="relative">
            <div class="container">
              <div class="row align-items-center justify-content-center">
                <div class="col-lg-6">
                    <div class="subtitle">Write a Message</div>
                    <h2 class="wow fadeInUp">Get In Touch</h2>

                    <p class="col-lg-8">Have a question, suggestion, or just want to say hi? We’re here and happy to hear from you!</p>

                    <div class="spacer-single"></div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <i class="abs fs-28 p-3 bg-color text-light rounded-1 icofont-location-pin"></i>
                            <div class="ms-80px">
                                <h3 class="fs-20 mb-0">Address</h3>
                                742 Evergreen Terrace
                            </div>
                        </div>

                        <div class="col-md-6">
                            <i class="abs fs-28 p-3 bg-color text-light rounded-1 icofont-envelope"></i>
                            <div class="ms-80px">
                                <h3 class="fs-20 mb-0">Email</h3>
                                contact@rivora.com
                            </div>
                        </div>

                        <div class="col-md-6">
                            <i class="abs fs-28 p-3 bg-color text-light rounded-1 icofont-phone"></i>
                            <div class="ms-80px">
                                <h3 class="fs-20 mb-0">Phone</h3>
                                (123) 202-9296
                            </div>
                        </div>

                        <div class="col-md-6">
                            <i class="abs fs-28 p-3 bg-color text-light rounded-1 icofont-phone"></i>
                            <div class="ms-80px">
                                <h3 class="fs-20 mb-0">Instagram</h3>
                                rivora_hotel_theme
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-lg-6">
                    <div class="bg-color-op-1 rounded-1 p-40 relative">
                        <form name="contactForm" id="contact_form" method="post" action="send_contact.php">

                            <?php
                            session_start();
                            if (empty($_SESSION['csrf_token'])) {
                                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                            }
                            ?>                            
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <h3 class="fs-18">Name</h3>
                                    <input type="text" name="name" id="name" class="bg-white form-control" placeholder="Your Name" required>
                                </div>

                                <div class="col-md-6">
                                    <h3 class="fs-18">Email</h3>
                                    <input type="text" name="email" id="email" class="bg-white form-control" placeholder="Your Email" required>
                                </div>

                                <div class="col-md-12">
                                    <h3 class="fs-18">Phone</h3>
                                    <input type="text" name="phone" id="phone" class="bg-white form-control" placeholder="Your Phone" required>
                                </div>

                                <div class="col-md-12">
                                    <h3 class="fs-18">Message</h3>
                                    <textarea name="message" id="message" class="bg-white form-control h-100px" placeholder="Your Message" required></textarea>
                                </div>

                                <div class="col-md-12">
                                    <div id='submit'>
                                        <input type='submit' id='send_message' value='Send Message' class="btn-main">
                                    </div>

                                    <div id="success_message" class='success'>
                                        Your message has been sent successfully. Refresh this page if you want to send more messages.
                                    </div>
                                    <div id="error_message" class='error'>
                                        Sorry there was an error sending your form.
                                    </div>
                                </div>
                            </div>
                            
                        
                        
                    </form>
                    </div>
                </div>
              </div>
            </div>
        </section>
        
<!-- Main Content End -->

<?php include 'includes/footer.php'; ?>