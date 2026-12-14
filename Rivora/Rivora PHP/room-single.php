<?php 
include 'includes/config.php';
$page_title = "Room Single - Rivora Hotel Booking PHP Template";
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
                        <h2 class="fs-60 fs-xs-8vw wow fadeInUp" data-wow-delay=".4s">Standard Room</h2>
                    </div>
                </div>
            </div>
            <div class="crumb-wrapper">
                <ul class="crumb">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="rooms.php">Rooms</a></li>
                    <li class="active">Standard Room</li>
                </ul>
            </div>
            <div class="sw-overlay op-8"></div>
        </section>

        <section>
            <div class="container">
                <div class="row g-4 gx-5">

                    <div class="col-lg-12">

                        <div class="p-4 fs-18 rounded-1 bg-color-op-1 d-lg-flex d-sm-block flex-wrap align-items-center justify-content-between gap-4 mb-4 fw-500">
                            <div class="me-4 d-lg-block py-2 d-sm-inline-block relative lh-1-3 ps-30"><img src="images/ui/user.webp" class="abs w-20px start-0" alt="">2 Guests</div>
                            <div class="me-4 d-lg-block py-2 d-sm-inline-block relative lh-1-3 ps-30"><img src="images/ui/floorplan.webp" class="abs w-20px start-0" alt="">35 m²</div>
                            <div class="me-4 d-lg-block py-2 d-sm-inline-block relative lh-1-3 ps-30"><img src="images/ui/bed.webp" class="abs w-20px start-0" alt="">Queen Bed</div>
                            <div class="me-4 d-lg-block py-2 d-sm-inline-block relative lh-1-3 ps-30"><img src="images/ui/view.webp" class="abs w-20px start-0" alt="">City View</div>
                            <div class="d-lg-block d-sm-inline-block"><h2 class="fs-40 m-0 lh-1">$109 <span class="fs-20">/ night</span></h2></div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="owl-custom-nav menu-float" data-target="#room-carousel">
                            <a class="btn-next"></a>
                            <a class="btn-prev"></a>                                

                            <div id="room-carousel" class="owl-single-static owl-carousel owl-theme">
                                <!-- item begin -->
                                <div class="item">
                                    <div class="relative">
                                        <div class="overflow-hidden rounded-1">
                                            <img src="images/room-single/1.webp" class="w-100" alt="">
                                        </div>
                                    </div>
                                </div>
                                <!-- item end -->
                                                        
                                <!-- item begin -->
                                <div class="item">
                                    <div class="relative">
                                        <div class="overflow-hidden rounded-1">
                                            <img src="images/room-single/2.webp" class="w-100" alt="">
                                        </div>
                                    </div>
                                </div>
                                <!-- item end -->
                                
                                <!-- item begin -->
                                <div class="item">
                                    <div class="relative">
                                        <div class="overflow-hidden rounded-1">
                                            <img src="images/room-single/3.webp" class="w-100" alt="">
                                        </div>
                                    </div>
                                </div>
                                <!-- item end -->

                                <!-- item begin -->
                                <div class="item">
                                    <div class="relative">
                                        <div class="overflow-hidden rounded-1">
                                            <img src="images/room-single/4.webp" class="w-100" alt="">
                                        </div>
                                    </div>
                                </div>
                                <!-- item end -->

                            </div>
                        </div>

                        <div class="spacer-single"></div>
                        <p>
                            Designed for travelers who prioritize essential comfort and value, the Standard Room features modern furnishings and warm ambient lighting. Thoughtfully curated to provide a functional and relaxing stay, the space offers everything you need for a restful night, making it the perfect choice for solo adventurers or business travelers on the go.                        </p>
                        <h3 class="mt-4 mb-3">Room Amenities</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="ul-check">
                                    <li>Free Wi-Fi</li>
                                    <li>Smart TV</li>
                                    <li>Minibar</li>
                                    <li>Tea & Coffee Maker</li> <li>Safe Deposit Box</li>
                                    <li>Standard Shower</li> 
                                </ul>
                            </div>

                            <div class="col-md-6">
                                <ul class="ul-check">
                                    <li>Queen Bed</li> 
                                    <li>Modern Bathroom</li> 
                                    <li>Essential Toiletries</li> 
                                    <li>Workspace Desk</li> 
                                    <li>Air Conditioning</li>
                                    <li>In-Room Dining</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4" id="booking">
                        <div class="p-40 bg-white rounded-1">
                            <form name="contactForm" id="contact_form" method="post" action="#">
                                <div class="row g-4 align-items-end">
                                    
                                    <div class="col-lg-12">
                                        <div class="fs-18 text-dark fw-500 mb-10">Check In</div>
                                        <input type="text" id="checkin" class="form-control" required>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="fs-18 text-dark fw-500 mb-10">Check Out</div>
                                        <input type="text" id="checkout" class="form-control" required>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="fs-18 text-dark fw-500 mb-10">Rooms</div>
                                        <select name="rooms" id="rooms" class="form-control">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="fs-18 text-dark fw-500 mb-10">Guests</div>
                                        <select name="guests" id="guests" class="form-control">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                        </select>
                                    </div>


                                    <div class="col-lg-12">
                                        <div id='submit'>
                                            <input type='submit' id='send_message' value='Check Availability' class="btn-main w-100">
                                        </div>
                                    </div>

                                </div>

                            </form>

                            <div class="mt-4">
                                <small>Risk-free booking: Free cancellation available.</small>
                            </div>
                        </div>
                    </div>
                    
                </div>

                <div class="spacer-single"></div>

                <div class="mt-5">
                    <h2 class="mb-4 fs-40">Other Rooms</h2>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <a href="room-single.php" class="d-block h-100 hover relative">
                                <div class="rounded-1 overflow-hidden">
                                    <h3 class="abs bg-color rounded-3 text-white fs-20 lh-1 p-2 px-3 m-4 top-0 start-0 z-3">Best Selling</h3>
                                    <img src="images/rooms/2.webp" class="w-100 hover-scale-1-2" alt="">
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex mb-2 fs-15 justify-content-between">
                                        <div class="d-flex">    
                                            <div class="d-flex align-items-center me-3">
                                                <img src="images/ui/user.webp" class="w-15px me-2" alt="">2 guests
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <img src="images/ui/floorplan.webp" class="w-15px me-2" alt="">28 ft
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <div class="fs-20 fw-bold">$129</div><span>/night</span>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <h3 class="mb-2">Superior Room</h3>
                                    </div>
                                </div>
                            </a>
                        </div>           

                        <div class="col-md-4">
                            <a href="room-single.php" class="d-block h-100 hover relative">
                                <div class="rounded-1 overflow-hidden">
                                    <img src="images/rooms/3.webp" class="w-100 hover-scale-1-2" alt="">
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex mb-2 fs-15 justify-content-between">
                                        <div class="d-flex">    
                                            <div class="d-flex align-items-center me-3">
                                                <img src="images/ui/user.webp" class="w-15px me-2" alt="">2 guests
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <img src="images/ui/floorplan.webp" class="w-15px me-2" alt="">28 ft
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <div class="fs-20 fw-bold">$149</div><span>/night</span>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <h3 class="mb-2">Executive Room</h3>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="room-single.php" class="d-block h-100 hover relative">
                                <div class="rounded-1 overflow-hidden">
                                    <img src="images/rooms/4.webp" class="w-100 hover-scale-1-2" alt="">
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex mb-2 fs-15 justify-content-between">
                                        <div class="d-flex">    
                                            <div class="d-flex align-items-center me-3">
                                                <img src="images/ui/user.webp" class="w-15px me-2" alt="">2 guests
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <img src="images/ui/floorplan.webp" class="w-15px me-2" alt="">28 ft
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <div class="fs-20 fw-bold">$179</div><span>/night</span>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <h3 class="mb-2">Premium Suite</h3>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </section>
<!-- Main Content End -->

<?php include 'includes/footer.php'; ?>