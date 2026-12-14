        </main>
        <!-- content end -->

        <!-- footer begin -->
        <footer class="text-light section-dark m-2 mt-0 rounded-1">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-12">
                        <div class="d-lg-flex align-items-center justify-content-between text-center">
                            <div>
                                <h3 class="fs-20">Address</h3>
                                742 Evergreen Terrace<br>
                                Brooklyn, NY 11201
                            </div>
                            <div>
                                <img src="images/logo-white.webp" class="w-150px" alt=""><br>
                                <div class="social-icons mb-sm-30 mt-4">
                                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                                </div>

                            </div>
                            <div>
                                <h3 class="fs-20">Contact Us</h3>
                                T. +929 333 9296<br>
                                M. contact@rivora.com
                            </div>
                        </div>
                    </div>                    
                </div>
            </div>
            <div class="subfooter">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            Copyright 2026 - Rivora by Designesia
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- footer end -->

    <!-- Javascript Files
    ================================================== -->
    <script src="js/vendors.js"></script>
    <script src="js/designesia.js"></script>
    <script src="js/select2.js"></script>
    <script>
        (function($) {
            $('.room-type').select2({
              minimumResultsForSearch: Infinity,
              templateResult: formatState,
              templateSelection: formatState,
              width: '100%'
            });
        });
    </script>

    <!-- swiper slider -->
    <script src="js/swiper.js"></script>
    <script src="js/custom-swiper-1.js"></script>
    <script src="js/moment.js"></script>
    <script src="js/daterangepicker.js"></script>

    <!-- form -->
    <script src="js/custom-datepicker-in-out.js"></script>
    <?php if (basename($_SERVER['PHP_SELF']) == 'contact.php'): ?>
    <script src="js/validation-contact.js"></script>
    <?php endif; ?>
    <?php if (basename($_SERVER['PHP_SELF']) == 'reservation.php'): ?>
    <script src="js/validation-reservation.js"></script>
    <?php endif; ?>

    

  </body>
</php>
