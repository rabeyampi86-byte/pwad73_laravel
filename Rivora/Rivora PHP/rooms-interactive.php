<?php 
include 'includes/config.php';
$page_title = "Rooms Interactive - Rivora Hotel Booking PHP Template";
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
                        <h2 class="fs-60 fs-xs-8vw wow fadeInUp" data-wow-delay=".4s">Our Rooms</h2>
                    </div>
                </div>
            </div>
            <div class="crumb-wrapper">
                <ul class="crumb">
                    <li><a href="index.php">Home</a></li>
                    <li class="active">Rooms</li>
                </ul>
            </div>
            <div class="sw-overlay op-8"></div>
        </section>

        <section>
            <div class="container">

                <!-- Standard Room -->
                <div class="room-item rounded-1 overflow-hidden bg-white rounded-1 p-2 mb-4">
                    <div class="owl-custom-nav menu-float" data-target="#carousel-1">
                        <a class="btn-next"></a>
                        <a class="btn-prev"></a>                                

                        <div id="carousel-1" class="owl-2-cols-m10 owl-carousel owl-theme">
                            <div class="item">
                                <div class="relative">
                                    <div class="rounded-1 overflow-hidden">
                                        <img src="images/rooms/1.webp" class="w-100" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="relative">
                                    <div class="rounded-1 overflow-hidden">
                                        <img src="images/rooms/1b.webp" class="w-100" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="relative">
                                    <div class="rounded-1 overflow-hidden">
                                        <img src="images/rooms/1c.webp" class="w-100" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <div class="relative">
                                    <div class="rounded-1 overflow-hidden">
                                        <img src="images/rooms/1d.webp" class="w-100" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-40">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-4">
                                <h3 class="fs-32 m-0">Standard Room</h3>
                                <span class="d-stars id-color d-block">
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                </span>
                            </div>
                            <div class="col-md-8">
                                <div class="d-lg-flex d-sm-block flex-wrap align-items-center justify-content-between gap-4 mb-4 fw-500">
                                    <div class="me-4 d-lg-block py-2 d-sm-inline-block relative lh-1-3 ps-30"><img src="images/ui/user.webp" class="abs w-20px start-0" alt="">2 Guests</div>
                                    <div class="me-4 d-lg-block py-2 d-sm-inline-block relative lh-1-3 ps-30"><img src="images/ui/floorplan.webp" class="abs w-20px start-0" alt="">35 m²</div>
                                    <div class="me-4 d-lg-block py-2 d-sm-inline-block relative lh-1-3 ps-30"><img src="images/ui/bed.webp" class="abs w-20px start-0" alt="">Queen Bed</div>
                                    <div class="me-4 d-lg-block py-2 d-sm-inline-block relative lh-1-3 ps-30"><img src="images/ui/view.webp" class="abs w-20px start-0" alt="">City View</div>
                                    <div class="d-lg-block d-sm-inline-block"><h3 class="fs-28 m-0 lh-1">$109 <span class="fs-20">/ night</span></h3></div>
                                </div>
                            </div>
                        </div>
                        <div class="spacer-single"></div>
                        <div class="row gx-5 justify-content-between">
                            <div class="col-md-6">                                
                                <p class="mb-0-0">
                                    Designed for travelers who prioritize essential comfort and value, the Standard Room features modern furnishings and warm ambient lighting. Thoughtfully curated to provide a functional and relaxing stay, the space offers everything you need for a restful night, making it the perfect choice for solo adventurers or business travelers on the go.
                                </p>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="ul-check">
                                            <li>Free Wi-Fi</li>
                                            <li>Smart TV</li>
                                            <li>Minibar</li>
                                            <li>Tea & Coffee Maker</li> 
                                            <li>Safe Deposit Box</li>
                                        </ul>
                                    </div>

                                    <div class="col-md-6">
                                        <ul class="ul-check">
                                            <li>Queen Bed</li> 
                                            <li>Modern Bathroom</li> 
                                            <li>Workspace Desk</li> 
                                            <li>Air Conditioning</li>
                                            <li>In-Room Dining</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <a href="room-single.php" class="btn-main fx-slide hover-white"><span>Select Room</span></a>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Superior Room -->
                <div class="room-item rounded-1 overflow-hidden bg-white rounded-1 p-2 mb-4">
                    <div class="owl-custom-nav menu-float" data-target="#carousel-2">
                        <a class="btn-next"></a>
                        <a class="btn-prev"></a>                                

                        <div id="carousel-2" class="owl-2-cols-m10 owl-carousel owl-theme">
                            <div class="item"><div class="relative"><div class="rounded-1 overflow-hidden"><img src="images/rooms/2.webp" class="w-100"></div></div></div>
                            <div class="item"><div class="relative"><div class="rounded-1 overflow-hidden"><img src="images/rooms/2b.webp" class="w-100"></div></div></div>
                            <div class="item"><div class="relative"><div class="rounded-1 overflow-hidden"><img src="images/rooms/2c.webp" class="w-100"></div></div></div>
                        </div>
                    </div>

                    <div class="p-40">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-4">
                                <h3 class="fs-32 m-0">Superior Room</h3>
                                <span class="d-stars id-color d-block">
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                </span>
                            </div>
                            <div class="col-md-8">
                                <div class="d-lg-flex flex-wrap align-items-center justify-content-between gap-4 mb-4 fw-500">
                                    <div class="me-4 relative ps-30"><img src="images/ui/user.webp" class="abs w-20px start-0">2 Guests</div>
                                    <div class="me-4 relative ps-30"><img src="images/ui/floorplan.webp" class="abs w-20px start-0">28 ft</div>
                                    <div class="me-4 relative ps-30"><img src="images/ui/bed.webp" class="abs w-20px start-0">Queen Bed</div>
                                    <div class="me-4 relative ps-30"><img src="images/ui/view.webp" class="abs w-20px start-0">City View</div>
                                    <div><h3 class="fs-28 m-0 lh-1">$129 <span class="fs-20">/ night</span></h3></div>
                                </div>
                            </div>
                        </div>
                        <div class="spacer-single"></div>
                        <div class="row gx-5 justify-content-between">
                            <div class="col-md-6">
                                <p class="mb-0-0">
                                    Crafted for guests who appreciate refined comfort and upgraded details, the Superior Room blends elegant finishes with a calm, welcoming atmosphere. Carefully designed to enhance relaxation and convenience, the space delivers a smooth balance between style and practicality, making it ideal for couples or travelers seeking an elevated stay experience.
                                </p>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="ul-check">
                                            <li>Free Wi-Fi</li>
                                            <li>Smart TV</li>
                                            <li>Minibar</li>
                                            <li>Tea & Coffee Maker</li> 
                                            <li>Safe Deposit Box</li>
                                        </ul>
                                    </div>

                                    <div class="col-md-6">
                                        <ul class="ul-check">
                                            <li>Queen Bed</li> 
                                            <li>Modern Bathroom</li> 
                                            <li>Workspace Desk</li> 
                                            <li>Air Conditioning</li>
                                            <li>In-Room Dining</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <a href="room-single.php" class="btn-main fx-slide hover-white"><span>Select Room</span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Executive Room -->
                <div class="room-item rounded-1 overflow-hidden bg-white rounded-1 p-2 mb-4">
                    <div class="owl-custom-nav menu-float" data-target="#carousel-3">
                        <a class="btn-next"></a>
                        <a class="btn-prev"></a>

                        <div id="carousel-3" class="owl-2-cols-m10 owl-carousel owl-theme">
                            <div class="item"><div class="relative"><div class="rounded-1 overflow-hidden"><img src="images/rooms/3.webp" class="w-100"></div></div></div>
                            <div class="item"><div class="relative"><div class="rounded-1 overflow-hidden"><img src="images/rooms/3b.webp" class="w-100"></div></div></div>
                            <div class="item"><div class="relative"><div class="rounded-1 overflow-hidden"><img src="images/rooms/3c.webp" class="w-100"></div></div></div>
                        </div>
                    </div>

                    <div class="p-40">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-4">
                                <h3 class="fs-32 m-0">Executive Room</h3>
                                <span class="d-stars id-color d-block">
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                    <i class="icofont-star"></i>
                                </span>
                            </div>
                            <div class="col-md-8">
                                <div class="d-lg-flex flex-wrap align-items-center justify-content-between gap-4 mb-4 fw-500">
                                    <div class="me-4 relative ps-30"><img src="images/ui/user.webp" class="abs w-20px start-0">2 Guests</div>
                                    <div class="me-4 relative ps-30"><img src="images/ui/floorplan.webp" class="abs w-20px start-0">28 ft</div>
                                    <div class="me-4 relative ps-30"><img src="images/ui/bed.webp" class="abs w-20px start-0">Queen Bed</div>
                                    <div class="me-4 relative ps-30"><img src="images/ui/view.webp" class="abs w-20px start-0">City View</div>
                                    <div><h3 class="fs-28 m-0 lh-1">$149 <span class="fs-20">/ night</span></h3></div>
                                </div>
                            </div>
                        </div>
                        <div class="spacer-single"></div>
                        <div class="row gx-5 justify-content-between">
                            <div class="col-md-6">
                                <p class="mb-0-0">
                                    Designed for professionals who value productivity and comfort, the Executive Room features a quiet environment paired with smart functional design. With carefully arranged workspace elements and relaxing interiors, the room supports focused work during the day and restful relaxation at night, making it ideal for business travelers and extended stays.
                                </p>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="ul-check">
                                            <li>Free Wi-Fi</li>
                                            <li>Smart TV</li>
                                            <li>Minibar</li>
                                            <li>Tea & Coffee Maker</li> 
                                            <li>Safe Deposit Box</li>
                                        </ul>
                                    </div>

                                    <div class="col-md-6">
                                        <ul class="ul-check">
                                            <li>Queen Bed</li> 
                                            <li>Modern Bathroom</li> 
                                            <li>Workspace Desk</li> 
                                            <li>Air Conditioning</li>
                                            <li>In-Room Dining</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <a href="room-single.php" class="btn-main fx-slide hover-white"><span>Select Room</span></a>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- pagination begin -->
                <div class="col-lg-12 pt-4 text-center">
                    <div class="d-inline-block">
                        <nav aria-label="Page navigation example">
                          <ul class="pagination">
                            <li class="page-item">
                              <a class="page-link" href="#" aria-label="Previous">
                                <span aria-hidden="true"><i class="fa fa-chevron-left"></i></span>
                              </a>
                            </li>
                            <li class="page-item"><a class="page-link" href="#">1</a></li>
                            <li class="page-item active" aria-current="page"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                              <a class="page-link" href="#" aria-label="Next">
                                <span aria-hidden="true"><i class="fa fa-chevron-right"></i></span>
                              </a>
                            </li>
                          </ul>
                        </nav>
                    </div>
                </div>
                <!-- pagination end -->

            </div>
        </section>

<!-- Main Content End -->

<?php include 'includes/footer.php'; ?>