import React from 'react';
import Navbar from '@/Components/Navbar';

function About() {
  return (
    <>
      <Navbar />

      {/* Hero Section */}
      <section className="text-light no-top no-bottom relative rounded-1 overflow-hidden mt-80 mt-sm-50 mx-2">
        <div className="mh-800">
          <div className="abs bottom-10 w-100 p-5 mt-3 z-3">
            <div className="container-fluid">
              <div className="row g-4 justify-content-between align-items-end">
                <div className="col-md-10">
                  <h1 className="fs-96 lh-1 fs-xs-10vw wow fadeInUp mb-2">
                    Experience the Ultimate Harmony of Luxury
                  </h1>
                </div>

                <div className="col-md-6 offset-md-1">
                  <p className="col-md-8 text-white wow fadeInUp" data-wow-delay=".4s">
                    Make your vacation unforgettable with the perfect blend of luxury and comfort designed for total relaxation.
                  </p>

                  <a href="/rooms" className="btn-main fx-slide hover-white wow fadeInUp" data-wow-delay=".8s">
                    <span>Explore Room</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div className="swiper">
            <div className="swiper-wrapper">
              <div className="swiper-slide text-light">
                <div
                  className="swiper-inner"
                  style={{ backgroundImage: "url('/images/slider/3.webp')" }}
                >
                  <div className="sw-overlay op-6"></div>
                </div>
              </div>

              <div className="swiper-slide text-light">
                <div
                  className="swiper-inner"
                  style={{ backgroundImage: "url('/images/slider/4.webp')" }}
                >
                  <div className="sw-overlay op-6"></div>
                </div>
              </div>
            </div>

            <div className="swiper-pagination"></div>
          </div>
        </div>
      </section>

      {/* Explore Rooms */}
      <section>
        <div className="container">
          <div className="row g-4 mb-4 justify-content-center">
            <div className="col-lg-6 text-center">
              <div className="subtitle mb-0 id-color wow fadeInUp">
                Enjoy Your Stay
              </div>

              <h2 className="wow fadeInUp" data-wow-delay=".2s">
                Explore Room
              </h2>

              <p className="wow fadeInUp" data-wow-delay=".4s">
                Discover a curated selection of elegant rooms designed for comfort.
                From cozy spaces to refined suites, every detail is crafted for a relaxing stay.
              </p>
            </div>
          </div>

          <div className="row g-4">
            {[
              { image: '1', price: '109', name: 'Standard Room' },
              { image: '2', price: '129', name: 'Superior Room', badge: 'Best Selling' },
              { image: '3', price: '149', name: 'Executive Room' },
              { image: '4', price: '179', name: 'Premium Suite' },
            ].map((room) => (
              <div className="col-md-6" key={room.image}>
                <a href="/room-single" className="d-block h-100 hover relative">
                  <div className="rounded-1 overflow-hidden">
                    {room.badge && (
                      <h3 className="abs bg-color rounded-3 text-white fs-20 lh-1 p-2 px-3 m-4 top-0 start-0 z-3">
                        {room.badge}
                      </h3>
                    )}

                    <img
                      src={`/images/rooms/${room.image}.webp`}
                      className="w-100 hover-scale-1-2"
                      alt={room.name}
                    />
                  </div>

                  <div className="pt-4">
                    <div className="d-flex mb-2 fs-15 justify-content-between">
                      <div className="d-flex">
                        <div className="d-flex align-items-center me-3">
                          <img src="/images/ui/user.webp" className="w-15px me-2" alt="" />
                          2 guests
                        </div>

                        <div className="d-flex align-items-center">
                          <img src="/images/ui/floorplan.webp" className="w-15px me-2" alt="" />
                          28 ft
                        </div>
                      </div>

                      <div className="d-flex">
                        <div className="fs-20 fw-bold">${room.price}</div>
                        <span>/night</span>
                      </div>
                    </div>

                    <h3 className="mb-2">{room.name}</h3>
                  </div>
                </a>
              </div>
            ))}

            <div className="col-lg-12 text-center">
              <a href="/rooms" className="btn-main fx-slide hover-white">
                <span>View More Rooms</span>
              </a>
            </div>
          </div>
        </div>
      </section>

      {/* Reviews Section */}
      <section className="text-light jarallax mx-2 rounded-1 overflow-hidden">
        <img src="/images/background/1.webp" className="jarallax-img" alt="" />

        <div className="sw-overlay op-6"></div>

        <div className="container relative z-2">
          <div className="row g-4 gx-5 align-items-center">
            <div className="col-lg-5 text-center">
              <h2 className="fs-96 mb-0">4.9</h2>

              <span className="d-stars id-color d-block wow fadeInUp">
                <i className="icofont-star"></i>
                <i className="icofont-star"></i>
                <i className="icofont-star"></i>
                <i className="icofont-star"></i>
                <i className="icofont-star"></i>
              </span>

              (300+ Reviews)
            </div>

            <div className="col-lg-7">
              <div className="owl-single-dots owl-carousel owl-theme">
                {[
                  ['A truly outstanding stay — warm service, beautiful rooms, and an atmosphere that feels unforgettable.', 'Anna L., Paris'],
                  ['Everything exceeded expectations — from the amenities to the staff, truly a memorable hotel experience.', 'Michael H., Toronto'],
                  ['Impeccable attention to detail. Every moment felt personal and thoughtfully crafted during our stay.', 'Nadia R., Dubai'],
                  ['From check-in to check-out, the experience was effortless and luxurious. Highly recommended.', 'Tom S., Los Angeles'],
                  ['Beautiful interiors, friendly staff, and great location. We loved every moment of our vacation.', 'Elise K., Amsterdam'],
                  ['Exceptional hospitality and comfort. The perfect choice for a relaxing and refreshing getaway.', 'David M., Singapore'],
                ].map(([review, author]) => (
                  <div className="item" key={author}>
                    <span className="d-stars id-color d-block mb-3">
                      {[1, 2, 3, 4, 5].map((star) => (
                        <i className="icofont-star" key={star}></i>
                      ))}
                    </span>

                    <h3 className="mb-4 wow fadeInUp fs-40">{review}</h3>
                    <span className="wow fadeInUp">{author}</span>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>
      
      {/* Hotel Facilities */}
      <section>
        <div className="container">
          <div className="row g-4 mb-4 justify-content-center">
            <div className="col-lg-6 text-center">
              <div className="subtitle id-color wow fadeInUp">
                Welcome to Rivora
              </div>

              <h2 className="wow fadeInUp" data-wow-delay=".2s">
                Hotel Facilities
              </h2>

              <p className="wow fadeInUp" data-wow-delay=".4s">
                From premium rooms to full-service amenities, our team ensures
                a comfortable and memorable stay from check-in to check-out.
              </p>
            </div>
          </div>

          <div className="row g-4">
            <div className="col-md-6">
              <div
                className="h-100 rounded-1 mh-300 wow fadeInUp"
                style={{
                  backgroundImage: "url('/images/misc/s1.webp')",
                  backgroundPosition: 'center',
                  backgroundSize: 'cover',
                }}
              ></div>
            </div>

            <div className="col-md-6">
              <div className="row g-4">
                {[
                  { title: 'TOTAL ROOMS', number: '180', description: 'luxury rooms & suites' },
                  { title: 'YEARLY VISITORS', number: '8500', description: 'happy guests' },
                  { title: 'SIGNATURE MENU', number: '65', description: 'curated dishes & beverages' },
                ].map((item, index) => (
                  <div
                    className="col-md-6 wow fadeInUp"
                    data-wow-delay={`.${index * 2}s`}
                    key={item.title}
                  >
                    <div className="p-30 bg-white rounded-1 h-100">
                      <small className="text-uppercase border-bottom d-block">
                        {item.title}
                      </small>

                      <div className="sm-hide spacer-double"></div>
                      <div className="spacer-double"></div>

                      <h2 className="mb-0">
                        <span className="timer" data-to={item.number} data-speed="3000">
                          {item.number}
                        </span>
                        <span className="id-color">+</span>
                      </h2>

                      {item.description}
                    </div>
                  </div>
                ))}

                <div
                  className="col-md-6 wow fadeInUp sm-hide d-md-block d-xs-none"
                  data-wow-delay=".6s"
                >
                  <div
                    className="p-30 bg-dark-2 rounded-1 h-100"
                    style={{
                      backgroundImage: "url('/images/misc/s2.webp')",
                      backgroundPosition: 'center',
                      backgroundSize: 'cover',
                    }}
                  ></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* About Description */}
      <section className="bg-color-op-1 rounded-1 mx-2">
        <div className="container">
          <div className="row g-4 gx-5 align-items-center justify-content-between">
            <div className="col-lg-6">
              <div className="subtitle wow fadeInUp">Welcome</div>

              <h2 className="wow fadeInUp" data-wow-delay=".2s">
                Experience Comfort, Elegance, and Exceptional Hospitality
              </h2>
            </div>

            <div className="col-lg-6">
              <p className="wow fadeInUp" data-wow-delay=".4s">
                Welcome to our hotel, where comfort meets refined elegance in
                a setting designed for relaxation and unforgettable stays.
                Located in a prime destination, our property offers thoughtfully
                designed rooms, modern amenities, and warm hospitality tailored
                to every traveler. From peaceful mornings to restful nights,
                every detail is carefully crafted to ensure your stay is seamless,
                comfortable, and truly memorable.
              </p>
            </div>
          </div>

          <div className="spacer-single"></div>

          {/* Gallery Filters */}
          <div className="row">
            <div className="col-md-12 text-center">
              <ul id="filters" className="wow fadeInUp">
                <li>
                  <a href="#" data-filter="*" className="selected">
                    View All
                  </a>
                </li>
                <li>
                  <a href="#" data-filter=".rooms">Rooms</a>
                </li>
                <li>
                  <a href="#" data-filter=".dining">Dining</a>
                </li>
                <li>
                  <a href="#" data-filter=".facilities">Facilities</a>
                </li>
              </ul>
            </div>
          </div>

          {/* Gallery Images */}
          <div id="gallery" className="row g-3 wow fadeIn" data-wow-delay=".3s">
            {[
              { image: 1, category: 'rooms' },
              { image: 6, category: 'dining' },
              { image: 9, category: 'facilities' },
              { image: 3, category: 'rooms' },
              { image: 8, category: 'dining' },
              { image: 5, category: 'rooms' },
              { image: 11, category: 'facilities' },
              { image: 2, category: 'rooms' },
              { image: 10, category: 'facilities' },
              { image: 4, category: 'rooms' },
              { image: 7, category: 'dining' },
              { image: 12, category: 'facilities' },
            ].map((item) => (
              <div
                className={`col-md-3 col-sm-6 col-12 item ${item.category}`}
                key={item.image}
              >
                <a
                  href={`/images/gallery/${item.image}.webp`}
                  className="image-popup d-block hover"
                >
                  <div className="relative overflow-hidden rounded-1">
                    <div className="absolute start-0 w-100 hover-op-1 p-5 abs-middle z-3 text-center text-white">
                      View
                    </div>

                    <div className="absolute start-0 w-100 h-100 overlay-black-5 hover-op-1 z-2"></div>

                    <img
                      src={`/images/gallery/${item.image}.webp`}
                      className="w-100 hover-scale-1-2"
                      alt={`Hotel ${item.category} ${item.image}`}
                    />
                  </div>
                </a>
              </div>
            ))}
          </div>
        </div>
      </section>
      
      {/* Booking Availability Section */}
      <section aria-label="Booking availability">
        <div className="container">
          <div className="row">
            <div className="col-lg-12">
              <div className="bg-white p-40 rounded-1">
                <form
                  name="contactForm"
                  id="contact_form"
                  onSubmit={(e) => {
                    e.preventDefault();
                  }}
                >
                  <div className="row g-4 align-items-end">
                    <div className="col-md-1-5">
                      <div className="fs-18 text-dark fw-500 mb-10">
                        Check In
                      </div>
                      <input
                        type="date"
                        id="checkin"
                        className="form-control"
                        required
                      />
                    </div>

                    <div className="col-md-1-5">
                      <div className="fs-18 text-dark fw-500 mb-10">
                        Check Out
                      </div>
                      <input
                        type="date"
                        id="checkout"
                        className="form-control"
                        required
                      />
                    </div>

                    <div className="col-md-1-5">
                      <div className="fs-18 text-dark fw-500 mb-10">
                        Rooms
                      </div>
                      <select name="rooms" id="rooms" className="form-control">
                        {[1, 2, 3, 4, 5, 6, 7, 8, 9, 10].map((num) => (
                          <option value={num} key={num}>
                            {num}
                          </option>
                        ))}
                      </select>
                    </div>

                    <div className="col-md-1-5">
                      <div className="fs-18 text-dark fw-500 mb-10">
                        Guests
                      </div>
                      <select name="guests" id="guests" className="form-control">
                        {[1, 2, 3, 4, 5, 6, 7, 8, 9, 10].map((num) => (
                          <option value={num} key={num}>
                            {num}
                          </option>
                        ))}
                      </select>
                    </div>

                    <div className="col-md-1-5">
                      <button
                        type="submit"
                        id="send_message"
                        className="btn-main w-100"
                      >
                        Check Availability
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Latest Hotel Offers */}
      <section className="bg-color-op-1 rounded-1 mx-2">
        <div className="container">
          <div className="row g-4 mb-2 justify-content-center">
            <div className="col-lg-6 text-center">
              <div className="subtitle id-color wow fadeInUp">
                Exclusive Deals
              </div>
              <h2 className="wow fadeInUp" data-wow-delay=".2s">
                Latest Hotel Offers
              </h2>
            </div>
          </div>

          <div className="row g-4">
            <div className="col-lg-4 wow fadeInUp" data-wow-delay=".2s">
              <div className="overflow-hidden rounded-1">
                <div className="hover relative">
                  <h3 className="abs bg-color rounded-3 text-white fs-20 lh-1 p-2 px-3 m-4 top-0 start-0 z-3">
                    20% OFF
                  </h3>
                  <img
                    src="/images/offers/1.webp"
                    className="w-100 hover-scale-1-1"
                    alt="Romantic Stay Offer"
                  />
                  <a
                    href="/offer-single"
                    className="d-block abs w-100 h-100 top-0 start-0"
                  ></a>
                </div>

                <div className="p-40 bg-dark-2 text-light relative">
                  <a className="text-white" href="/offers">
                    <h3>Romantic Stay</h3>
                    <p>20% Off Weekend Packages</p>
                  </a>
                </div>
              </div>
            </div>

            <div className="col-lg-4 wow fadeInUp" data-wow-delay=".4s">
              <div className="overflow-hidden rounded-1">
                <div className="p-40 bg-dark-2 text-light relative">
                  <a className="text-white" href="/offers">
                    <h3>Early Bird Deal</h3>
                    <p>Save Up to 30% on Rooms</p>
                  </a>
                </div>

                <div className="hover relative">
                  <h3 className="abs bg-color rounded-3 text-white fs-20 lh-1 p-2 px-3 m-4 bottom-0 start-0 z-3">
                    30% OFF
                  </h3>
                  <img
                    src="/images/offers/2.webp"
                    className="w-100 hover-scale-1-1"
                    alt="Early Bird Deal"
                  />
                  <a
                    href="/offer-single"
                    className="d-block abs w-100 h-100 top-0 start-0"
                  ></a>
                </div>
              </div>
            </div>

            <div className="col-lg-4 wow fadeInUp" data-wow-delay=".6s">
              <div className="overflow-hidden rounded-1">
                <div className="hover relative">
                  <img
                    src="/images/offers/3.webp"
                    className="w-100 hover-scale-1-1"
                    alt="Family Getaway"
                  />
                  <a
                    href="/offer-single"
                    className="d-block abs w-100 h-100 top-0 start-0"
                  ></a>
                </div>

                <div className="p-40 bg-dark-2 text-light relative">
                  <a className="text-white" href="/offers">
                    <h3>Family Getaway</h3>
                    <p>Kids Stay & Eat Free</p>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      {/* FAQ Section */}
      <section>
        <div className="container">
          <div className="row g-4 gx-5 justify-content-center">
            <div className="col-lg-6">
              <div className="subtitle id-color">FAQ</div>
              <h2 className="wow fadeInUp">
                Everything You Need to Know About Staying With Us
              </h2>
            </div>

            <div className="col-lg-6">
              <div className="accordion title-boxed wow fadeInUp">
                <div className="accordion-section">

                  <div
                    className="accordion-section-title"
                    data-tab="#accordion-b1"
                  >
                    What time is check-in and check-out?
                  </div>
                  <div
                    className="accordion-section-content"
                    id="accordion-b1"
                  >
                    <p className="mb-0">
                      Check-in starts at 2:00 PM and check-out is at 12:00 PM.
                      Early check-in and late check-out are available upon
                      request and subject to availability.
                    </p>
                  </div>

                  <div
                    className="accordion-section-title"
                    data-tab="#accordion-b2"
                  >
                    Do you offer airport pick-up or shuttle service?
                  </div>
                  <div
                    className="accordion-section-content"
                    id="accordion-b2"
                  >
                    <p className="mb-0">
                      Yes, we provide airport transfers and private shuttle
                      services. Please contact us in advance to arrange
                      transportation.
                    </p>
                  </div>

                  <div
                    className="accordion-section-title"
                    data-tab="#accordion-b3"
                  >
                    Are pets allowed in the hotel?
                  </div>
                  <div
                    className="accordion-section-content"
                    id="accordion-b3"
                  >
                    <p className="mb-0">
                      We welcome small pets in designated pet-friendly rooms.
                      Additional cleaning fees may apply.
                    </p>
                  </div>

                  <div
                    className="accordion-section-title"
                    data-tab="#accordion-b4"
                  >
                    Do you have free Wi-Fi?
                  </div>
                  <div
                    className="accordion-section-content"
                    id="accordion-b4"
                  >
                    <p className="mb-0">
                      Yes, complimentary high-speed Wi-Fi is available
                      throughout the hotel, including rooms and public areas.
                    </p>
                  </div>

                  <div
                    className="accordion-section-title"
                    data-tab="#accordion-b5"
                  >
                    What facilities are available for guests?
                  </div>
                  <div
                    className="accordion-section-content"
                    id="accordion-b5"
                  >
                    <p className="mb-0">
                      Guests can enjoy our swimming pool, fitness center,
                      spa, restaurant, lounge bar, and business center.
                      Facility access varies by room type.
                    </p>
                  </div>

                  <div
                    className="accordion-section-title"
                    data-tab="#accordion-b6"
                  >
                    Do you offer breakfast?
                  </div>
                  <div
                    className="accordion-section-content"
                    id="accordion-b6"
                  >
                    <p className="mb-0">
                      Yes, we offer daily breakfast with continental and
                      international options. Breakfast is included for
                      certain room packages.
                    </p>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Hotel Video Section */}
      <section className="p-0 mx-2" aria-label="Hotel video">
        <div className="container-fluid">
          <div className="row">
            <div className="col-lg-12">
              <a
                className="d-block hover popup-youtube overflow-hidden rounded-1"
                href="https://www.youtube.com/watch?v=C6rf51uHWJg"
                target="_blank"
                rel="noreferrer"
              >
                <div className="relative overflow-hidden">
                  <div className="absolute start-0 w-100 abs-middle fs-36 text-white text-center z-2">
                    <div className="player bg-color no-border circle wow scaleIn">
                      <span></span>
                    </div>
                  </div>

                  <div className="absolute w-100 h-100 top-0 bg-dark hover-op-05"></div>

                  <img
                    src="/images/background/2.webp"
                    className="w-100 hover-scale-1-1"
                    alt="Hotel video preview"
                  />
                </div>
              </a>
            </div>
          </div>
        </div>
      </section>

      {/* Blog Section */}
      <section>
        <div className="container">
          <div className="row g-4 mb-2 justify-content-center">
            <div className="col-lg-6 text-center">
              <div className="subtitle id-color wow fadeInUp">
                Our Blog
              </div>
              <h2 className="wow fadeInUp" data-wow-delay=".2s">
                News &amp; Articles
              </h2>
            </div>
          </div>

          <div className="row g-4">
            {[
              {
                image: 1,
                date: '20',
                title: 'Top Hotel Amenities That Guests Love in 2025 Trends',
                description:
                  'From smart-room technology to wellness features that elevate guest comfort and overall satisfaction.',
              },
              {
                image: 2,
                date: '19',
                title: 'How to Choose the Perfect Room for Your Stay',
                description:
                  'Learn how to choose the ideal hotel room based on comfort, layout, and travel needs for a better stay.',
              },
              {
                image: 3,
                date: '18',
                title: 'The Art of Hospitality: Behind Our Signature Services',
                description:
                  'Discover the thoughtful services and attention to detail that define exceptional hospitality experiences.',
              },
              {
                image: 4,
                date: '17',
                title: 'Why Location Matters: Choosing a Hotel for Your Next Trip',
                description:
                  'See how hotel location impacts convenience, accessibility, and overall travel experience.',
              },
            ].map((post) => (
              <div className="col-xl-3 col-lg-6" key={post.image}>
                <div className="overflow-hidden">
                  <div className="hover relative">
                    <div className="abs z-2 bg-blur text-white p-3 pb-2 m-4 text-center fw-600 rounded-3">
                      <div className="fs-36 fw-bold lh-1">
                        {post.date}
                      </div>
                      <span>Jun</span>
                    </div>

                    <div className="rounded-1 overflow-hidden">
                      <img
                        src={`/images/blog/${post.image}.jpg`}
                        className="w-100 hover-scale-1-1"
                        alt={post.title}
                      />
                    </div>

                    <a
                      href="/blog-single"
                      className="d-block abs w-100 h-100 top-0 start-0"
                    ></a>
                  </div>

                  <div className="pt-4 relative">
                    <a href="/blog-single">
                      <h3>{post.title}</h3>
                    </a>
                    <p>{post.description}</p>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>
      
      {/* Footer Section */}
      <footer className="text-light bg-dark-2">
        <div className="container">
          <div className="row g-4">
            <div className="col-lg-4">
              <h3 className="text-white">Rivora Hotel</h3>
              <p>
                Experience luxury, comfort, and exceptional hospitality.
                We make every stay memorable with premium rooms and
                outstanding services.
              </p>
            </div>

            <div className="col-lg-4">
              <h4 className="text-white">Quick Links</h4>
              <ul className="list-unstyled">
                <li><a href="/">Home</a></li>
                <li><a href="/about">About Us</a></li>
                <li><a href="/rooms">Our Rooms</a></li>
                <li><a href="/contact">Contact</a></li>
              </ul>
            </div>

            <div className="col-lg-4">
              <h4 className="text-white">Contact Us</h4>
              <p>Email: info@rivorahotel.com</p>
              <p>Phone: +880 1234-567890</p>
              <p>Address: Dhaka, Bangladesh</p>
            </div>
          </div>

          <hr />

          <div className="text-center py-3">
            <p className="mb-0">
              © {new Date().getFullYear()} Rivora Hotel. All Rights Reserved.
            </p>
          </div>
        </div>
      </footer>
    </>
  );
}

export default About;

