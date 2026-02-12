<?php include 'inside/header.php' ?>


<section class="ban">
  <div class="">

    <div>

      <!-- SLIDE 1 -->
      <div class="item">
        <div class="ban-sec">
          <div class="bg-zoom" style="background-image: url('./assets/img/kolkata-skyline2.jpg');"></div>
          <div class="container">
            <div class="ban-cont">
              <!-- LOGO -->
              <a class="navbar-brand" href="index.php">
                <img src="assets/img/surya logo (2).png" alt="Logo" class="logo123">
              </a>
              <h1 class="hero-h2">Homes That Match Your Lifestyle, Not Just Your Budget</h1>
              <p class="h-para wow fadeInUp d-md-block d-none">Discover spaces designed for comfort, convenience, and community, making every property a place you’re proud to call home.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- SLIDE 2 -->
      <!-- <div class="item">
        <div class="ban-sec">
          <div class="bg-zoom" style="background-image: url('./assets/img/Vinayak\ Amara\ Brochure_page-0033.jpg');"></div>
          <div class="container">
            <div class="ban-cont">
              <h1 class="hero-h1">Find Your Ideal Space in Kolkata’s Growing Neighbourhoods</h1>
              <p class="h-para wow fadeInUp d-md-block d-none">We help you find the right properties with genuine listings, transparent guidance, and complete buying support.</p>
            </div>
          </div>
        </div>
      </div> -->

    </div>

    <!-- ✅ ONE SINGLE SEARCH FORM FOR ALL SLIDES -->
    <!-- <div class="property-search-wrapper banner-search-fixed">
      <form class="property-search-box">

        <div class="search-field">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" placeholder="Search for properties">
        </div>

        <button class="search-btn">Search</button>

        <div class="select-field">
          <i class="fa-solid fa-location-dot"></i>
          <select>
            <option>Location</option>
            <option>Kolkata</option>
            <option>Mumbai</option>
            <option>Delhi</option>
          </select>
        </div>

        <div class="select-field">
          <i class="fa-solid fa-building"></i>
          <select>
            <option>Property</option>
            <option>Flat</option>
            <option>Villa</option>
            <option>Plot</option>
          </select>
        </div>

        <div class="select-field">
          <i class="fa-solid fa-tag"></i>
          <select>
            <option>Type</option>
            <option>Buy</option>
            <option>Rent</option>
          </select>
        </div>

      </form>
    </div> -->

    <div class="property-search-wrapper banner-search-fixed">
      <form class="property-search-box">

        <!-- ✅ CITY -->
        <div class="select-field">
          <i class="fa-solid fa-city"></i>
          <select>
            <option value="">Select City</option>
            <option>Kolkata</option>
            <option>Mumbai</option>
            <option>Delhi</option>
            <option>Bangalore</option>
          </select>
        </div>

        <!-- ✅ PROPERTY TYPE -->
        <div class="select-field">
          <i class="fa-solid fa-building"></i>
          <select>
            <option value="">Property Type</option>
            <option>Flat</option>
            <option>Villa</option>
            <option>Plot</option>
            <option>Commercial</option>
          </select>
        </div>

        <!-- ✅ LOCATION / AREA -->
        <div class="search-field">
          <i class="fa-solid fa-location-dot"></i>
          <input type="text" placeholder="Enter Location / Area">
        </div>

        <!-- ✅ BUDGET -->
        <div class="search-field">
          <i class="fa-solid fa-indian-rupee-sign"></i>
          <input type="number" placeholder="Enter Budget">
        </div>

        <!-- ✅ SEARCH BUTTON -->
        <button class="search-btn" type="submit">Search</button>

      </form>
    </div>

  </div>
</section>


<!-- image carousel start -->


<section class="image-carousel-sec">
  <div class="container">
    <h2 class="title text-container text-center">Ultra Luxury Properties We Deal In</h2>
    <p class="para wow fadeInUp text-center">Explore our exclusive ultra-luxury offerings, curated for elite lifestyles and discerning clients.</p>
    <div class="owl-carousel image-carousel mt-04">
      <div class="item"><img src="assets/img/property-5.jpg" alt="img"></div>
      <div class="item"><img src="assets/img/property-7.jpg" alt="img"></div>
      <div class="item"><img src="assets/img/palladina/1-01 (3).jpg" alt="img"></div>
      <div class="item"><img src="assets/img/tatsam/2-01.jpg" alt="img"></div>
    </div>
  </div>
</section>
<!-- image carousel End -->




<!-- feature start -->


<!-- Tabbed Featured Properties (paste where you want the section) -->
<section class="featured-section tabbed-featured-section">
  <div class="container">

    <div class="featured-header">
      <div class="featured-left">
        <h2 class="title text-container">Featured Properties </h2>
        <p class="para wow fadeInUp">
          Whether you’re upgrading your home, securing a long-term investment, or launching a new business space, explore listings that meet every need and budget.
        </p>
      </div>

      <div class="tab-buttons featured-tabs">
        <button class="tab-btn active" data-tab="residential">Residential</button>
        <button class="tab-btn" data-tab="commercial">Commercial</button>
      </div>
    </div>

    <!-- Tabs content wrapper -->
    <div class="featured-grid-wrap">

      <div class="reside tab-content active" id="residential">

        <!-- Residential Tab -->
        <div class="featured-grid">

          <!-- PROPERTY CARD 1 -->
          <a href="paladina.php">
            <div class="property-card">
              <div class="property-image">
                <img src="assets/img/palladina/10-01 (2).jpg" alt="">
                <span class="sale-badge">
                  <i class="fa-solid fa-key"></i> For Sale
                </span>
                <div class="overlay-content">
                  <span class="location"><i class="fa-solid fa-location-dot"></i> Kolkata</span>
                  <h3>Palladina</h3>
                </div>
              </div>

              <div class="property-meta bgbgq1">

                <span><i class="fa-solid fa-ruler-combined vfc"></i> 4900 sqft</span>

                <span><i class="fa-solid fa-bed vfc"></i> 2, 3 BHK</span>
                <span><i class="fa-solid fa-layer-group vfc"></i> B+G+31</span>

              </div>
              <div class="price-actions">
                <div class="property-price">₹ 5.7 Cr Onwards</div>
                <span class="view-details-btn">View Details</span>
              </div>

            </div>
          </a>

          <!-- PROPERTY CARD 2 -->
          <a href="tatsam.php">
            <div class="property-card">
              <div class="property-image">
                <img src="assets/img/tatsam/1-01.jpg" alt="">
                <span class="sale-badge">
                  <i class="fa-solid fa-key"></i> For Sale
                </span>
                <div class="overlay-content">
                  <span class="location"><i class="fa-solid fa-location-dot"></i> Kolkata</span>
                  <h3>Tatsam</h3>



                </div>
              </div>

              <div class="property-meta bgbgq1">

                <span><i class="fa-solid fa-ruler-combined vfc"></i> 1788 sqft</span>

                <span><i class="fa-solid fa-bed vfc"></i> 2, 3 BHK</span>
                <span><i class="fa-solid fa-layer-group vfc"></i> B+G+12</span>

              </div>
              <div class="price-actions">
                <div class="property-price">₹ 5.7 Cr Onwards</div>
                <span class="view-details-btn">View Details</span>
              </div>
            </div>
          </a>

          <!-- PROPERTY CARD 3 -->
          <a href="">
            <div class="property-card">
              <div class="property-image">
                <img src="assets/img/visaaya/1.jpg" alt="">
                <span class="sale-badge">
                  <i class="fa-solid fa-key"></i> For Sale
                </span>
                <div class="overlay-content">
                  <span class="location"><i class="fa-solid fa-location-dot"></i> Kolkata</span>
                  <h3>Visaaya</h3>


                </div>
              </div>

              <div class="property-meta bgbgq1">

                <span><i class="fa-solid fa-ruler-combined vfc"></i> 4,821 sqft</span>

                <span><i class="fa-solid fa-bed vfc"></i> 2, 3 BHK</span>
                <span><i class="fa-solid fa-layer-group vfc"></i> B+G+19</span>

              </div>
              <div class="price-actions">
                <div class="property-price">₹ 5.7 Cr Onwards</div>
                <span class="view-details-btn">View Details</span>
              </div>
            </div>
          </a>


          <!-- PROPERTY CARD 4 -->
          <a href="">
            <div class="property-card ">

              <div class="property-image">
                <img src="assets/img/vinayak/1-01 (2).jpg" alt="">
                <span class="sale-badge">
                  <i class="fa-solid fa-key"></i> For Sale
                </span>
                <div class="overlay-content">
                  <span class="location"><i class="fa-solid fa-location-dot"></i> Kolkata</span>
                  <h3>Vinayak Amara</h3>

                </div>
              </div>

              <div class="property-meta bgbgq1">

                <span><i class="fa-solid fa-ruler-combined vfc"></i> 2363 sqft</span>

                <span><i class="fa-solid fa-bed vfc"></i> 2, 3 BHK</span>
                <span><i class="fa-solid fa-layer-group vfc"></i> G+27</span>

              </div>
              <div class="price-actions">
                <div class="property-price">₹ 5.7 Cr Onwards</div>
                <span class="view-details-btn">View Details</span>
              </div>
            </div>
          </a>

          <!-- PROPERTY CARD 5 -->
          <a href="">
            <div class="property-card">

              <div class="property-image">
                <img src="assets/img/Quant/1-01 (4).jpg" alt="">
                <span class="sale-badge">
                  <i class="fa-solid fa-key"></i> For Sale
                </span>
                <div class="overlay-content">
                  <span class="location"><i class="fa-solid fa-location-dot"></i> Kolkata</span>
                  <h3>Quintessa</h3>



                </div>
              </div>

              <div class="property-meta bgbgq1">

                <span><i class="fa-solid fa-ruler-combined vfc"></i> 3208 sqft</span>

                <span><i class="fa-solid fa-bed vfc"></i> 2, 3 BHK</span>
                <span><i class="fa-solid fa-layer-group vfc"></i> G+16</span>

              </div>
              <div class="price-actions">
                <div class="property-price">₹ 5.7 Cr Onwards</div>
                <span class="view-details-btn">View Details</span>
              </div>
            </div>
          </a>


          <!-- PROPERTY CARD 6 -->
          <a href="">
            <div class="property-card">

              <div class="property-image">
                <img src="assets/img/sansara/4-01 (1).jpg" alt="">
                <span class="sale-badge">
                  <i class="fa-solid fa-key"></i> For Sale
                </span>
                <div class="overlay-content">
                  <span class="location"><i class="fa-solid fa-location-dot"></i> Kolkata</span>
                  <h3>Sansara</h3>



                </div>
              </div>

              <div class="property-meta bgbgq1">

                <span><i class="fa-solid fa-ruler-combined vfc"></i> 4885 sqft</span>

                <span><i class="fa-solid fa-bed vfc"></i> 2, 3 BHK</span>
                <span><i class="fa-solid fa-layer-group vfc"></i> G+44</span>

              </div>
              <div class="price-actions">
                <div class="property-price">₹ 5.7 Cr Onwards</div>
                <span class="view-details-btn">View Details</span>
              </div>
            </div>
          </a>



        </div>
        <!-- Browse button -->
        <div class="featured-btn-wrap text-center mt-5">
          <a href="residential.php" class="btn-animated btn-light">
            <div class="btn-text-wrap">
              <div class="btn-text">Browse all properties</div>
              <div class="btn-text-hover">Browse all properties</div>
            </div>
            <div class="btn-icon-wrap">
              <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
              <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
            </div>
          </a>
        </div>
      </div>

      <!-- Commercial Tab -->
      <div class="comer tab-content" id="commercial">
        <div class="featured-grid">
          <!-- reuse card structure but different data/images -->
          <a href="">
            <div class="property-card ">

              <div class="property-image">
                <img src="assets/img/The_Dominion/domini.jpg" alt="">
                <span class="sale-badge">
                  <i class="fa-solid fa-key"></i> For Sale
                </span>
              </div>
              <div class="overlay-content">
                <span class="location"><i class="fa-solid fa-location-dot"></i> Kolkata</span>
                <h3>The Dominion</h3>
                <!-- <p>Premium commercial space with modern facilities.</p> -->


              </div>
              <div class="property-meta bgbgq1">
                <span><i class="fa-solid fa-key vfc"></i> For Sale</span>
                <span><i class="fa-solid fa-ruler-combined vfc"></i> 10,000 sqft</span>
                <span><i class="fa-solid fa-car vfc"></i> Loading bays</span>
              </div>
              <div class="price-actions">
                <div class="property-price">₹ 5.7 Cr Onwards</div>
                <span class="view-details-btn">View Details</span>
              </div>
            </div>
          </a>

          <a href="">
            <div class="property-card ">
              <div class="property-image">
                <img src="assets/img/sri-po.webp" alt="">
                <span class="sale-badge">
                  <i class="fa-solid fa-key"></i> For Sale
                </span>
              </div>
              <div class="overlay-content">
                <span class="location"><i class="fa-solid fa-location-dot"></i> Kolkata</span>
                <h3>Srijan Industrial Logistic Park, BT Road</h3>
                <!-- <p>Large-format logistics units close to arterial roads.</p> -->


              </div>
              <div class="property-meta bgbgq1">
                <span><i class="fa-solid fa-key vfc"></i> For Sale</span>
                <span><i class="fa-solid fa-ruler-combined vfc"></i> 25,000 sqft</span>
                <span><i class="fa-solid fa-car vfc"></i> Heavy vehicle access</span>
              </div>
              <div class="price-actions">
                <div class="property-price">₹ 5.7 Cr Onwards</div>
                <span class="view-details-btn">View Details</span>
              </div>
            </div>
          </a>

        </div>
        <!-- Browse button -->
        <div class="featured-btn-wrap text-center mt-5">
          <a href="commercial.php" class="btn-animated btn-light">
            <div class="btn-text-wrap">
              <div class="btn-text">Browse all properties</div>
              <div class="btn-text-hover">Browse all properties</div>
            </div>
            <div class="btn-icon-wrap">
              <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
              <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
            </div>
          </a>
        </div>
      </div>
    </div>



  </div>
</section>


<!-- feature End -->



<!-- About start -->

<section class="overview-section">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h2 class="title">
          About Us
        </h2>

        <p class="para">At our core we believe Real Estate Consultancy should be rooted in trust and
          transparency. As one of the most trusted/dedicated Real Estate Brokerage &amp;
          Marketing Firm we specialize in residential and Commercial properties, offering
          curated solutions to our clients over a decade now.
          <br>
          <br>
          We possess extensive market expertise and based on our enriched experience we
          ensure that property buying/ selling is always a smooth and pleasant journey for our
          clients. Understanding each client&#39;s unique requirement and aligning them with the
          precise opportunities, that suits their requirement in totality, our commitment lies
          in delivering unparalleled services, with our experts presence in every step of a
          property buying/ selling transaction, ensuring a 100% success.
        </p>

        <a href="about.php" class="btn-animated btn-light">
          <div class="btn-text-wrap">
            <div class="btn-text">Read More</div>
            <div class="btn-text-hover">Read More</div>
          </div>
          <div class="btn-icon-wrap">
            <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
            <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
          </div>
        </a>
      </div>
      <div class="col-md-6">
        <img src="assets/img/about (7).png" alt="" class="img-fluid-o">
      </div>
    </div>


  </div>


  </div>
</section>

<!-- About End -->




<!-- hero-start -->

<!-- <section class="cta-se">
  <div class="hero">
    <div class="hero-content">
      <div class="row">
        <div class="col-md-6">
          <h3 class="title  text-container">
            Let’s Find Your Ideal <br class="d-none d-lg-block">Property Together
          </h3>
          <p class="para text-white wow fadeInUp">
            Whether you’re searching for a dream home or a smart investment in Kolkata, our experts are here to guide you with trusted recommendations and seamless support.
          </p>

          <br>
          <div class="ban-btn">

            <a href="contact.php" class="btn-animated btn-light1 mt-0">
              <div class="btn-text-wrap">
                <div class="btn-text">Contact Us</div>
                <div class="btn-text-hover">Contact Us</div>
              </div>
              <div class="btn-icon-wrap">
                <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
                <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
              </div>
            </a>
          </div>
          <div class="col-md-6"></div>
        </div>
        <div class="hero-left">
          <h3 class="title text-white text-container">
            All services are offered without charging any brokerage or commission to clients.
          </h3>

          <br>
          <div class="ban-btn">




          </div>

        </div>
      </div>
    </div>
</section> -->


<!-- hero-End -->





<!-- category start -->

<section id="property-section">
  <div class="container">

    <h2 class="title text-center text-container">
      Project Categories
    </h2>

    <p class="para text-center wow fadeInUp">
      Choose from offices, showrooms, and retail spaces in high-footfall locations.
    </p>

    <div class="resi">
      <h2 class="title-sm text-container">
        Residential
      </h2>
      <div class="property-grid">

        <a href="">
          <div class="category-card">
            <img src="assets/img/palladina/1-01 (3).jpg" alt="">
            <div class="category-overlay">
              <h4>Flats & Penthouses</h4>
              <!-- <span>Latest Projects</span> -->
            </div>
          </div>
        </a>


        <!-- Ready to Move Flats -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/palladina/10-01 (2).jpg" alt="">
            <div class="category-overlay">
              <h4>Ultra Luxury Residences</h4>
              <!-- <span>Instant Possession</span> -->
            </div>
          </div>
        </a>


        <!-- Bungalows -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/godrej/2 (1).jpeg" alt="">
            <div class="category-overlay">
              <h4>Bunglows</h4>
              <!-- <span>Luxury Living</span> -->
            </div>
          </div>
        </a>


        <!-- Commercial -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/vinayak/1-01 (2).jpg" alt="">
            <div class="category-overlay">
              <h4>Residential Plots</h4>
              <!-- <span>Office & Retail</span> -->
            </div>
          </div>
        </a>




      </div>
    </div>
    <div class="resi mt-4">
      <h3 class="title-sm text-container">
        Commercial
      </h3>
      <div class="property-grid">


        <!-- Land -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/Utpalaa-Brochure/1 (12).jpeg" alt="">
            <div class="category-overlay">
              <h4>Offices</h4>

            </div>
          </div>
        </a>


        <!-- Investment -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/tatsam/1-01.jpg" alt="">
            <div class="category-overlay">
              <h4>Showrooms</h4>

            </div>
          </div>
        </a>


        <!-- Industrial Land & Warehouse -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/sri-po.webp" alt="">
            <div class="category-overlay">
              <h4>Warehouse</h4>

            </div>
          </div>
        </a>


        <!-- Under Construction -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/sansara/4-01 (1).jpg" alt="">
            <div class="category-overlay">
              <h4>Industrial Lands & Sheds</h4>

            </div>
          </div>
        </a>


      </div>
    </div>
    <div class="resi mt-4">
      <h2 class="title-sm text-container">
        Others
      </h2>
      <div class="property-grid">

        <!-- Investment -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/tatsam/1-01.jpg" alt="">
            <div class="category-overlay">
              <h4>Investments</h4>
              <!-- <span>Latest Projects</span> -->
            </div>
          </div>
        </a>


        <!-- Land -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/Utpalaa-Brochure/1 (12).jpeg" alt="">
            <div class="category-overlay">
              <h4>Lands </h4>
              <!-- <span>Instant Possession</span> -->
            </div>
          </div>
        </a>


        <!-- Bungalows -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/sri-po.webp" alt="">
            <div class="category-overlay">
              <h4>Prelease Properties for Rental Income </h4>
              <!-- <span>Luxury Living</span> -->
            </div>
          </div>
        </a>


        <!-- Commercial -->
        <a href="">
          <div class="category-card">
            <img src="assets/img/vinayak/1-01 (2).jpg" alt="">
            <div class="category-overlay">
              <h4>Project Investments</h4>
              <!-- <span>Office & Retail</span> -->
            </div>
          </div>
        </a>


      </div>
    </div>




    <!-- Button -->
    <div class="text-center mt-5">
      <a href="#" class="btn-animated btn-light">
        <div class="btn-text-wrap">
          <div class="btn-text">Browse all properties</div>
          <div class="btn-text-hover">Browse all properties</div>
        </div>
        <div class="btn-icon-wrap">
          <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" class="btn-icon">
          <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" class="btn-icon-hover">
        </div>
      </a>
    </div>

  </div>
</section>

<!-- category start -->


<!-- brokarege start -->
<section class="brokarage">
  <div class="container">
    <div class="row">
      <div class="col-md-3">
        <!-- <h2 class="condi">*Conditions Apply</h2> -->
      </div>
      <div class="col-md-4">
        <!-- <h2 class="condi">*Conditions Apply</h2> -->
      </div>
      <div class="col-md-3">
        <!-- <h2 class="condi">*Conditions Apply</h2> -->
        <!-- <p class="para">Terms and conditions apply. Please read them carefully before proceeding.</p> -->
      </div>
      <div class="col-md-2">
        <h2 class="condi">*Conditions Apply</h2>
        <!-- <p class="para">Terms and conditions apply. Please read them carefully before proceeding.</p> -->
      </div>
    </div>
  </div>
</section>
<!-- brokarege start -->



<!-- segment reday start -->
<section class="segments-section">
  <div class="container">

    <!-- SEGMENTS -->
    <h2 class="title text-container text-center">Segments We Deal In</h2>
    <p class="para wow fadeInUp text-center">Choose from the segments below</p>

    <div class="tabs-grid">
      <a href="">
        <div class="category-card">
          <img src="assets/img/sri-po.webp" alt="">
          <div class="category-overlay">
            <h4>New Launches </h4>
            <!-- <span>Luxury Living</span> -->
          </div>
        </div>
      </a>
      <a href="">
        <div class="category-card">
          <img src="assets/img/sri-po.webp" alt="">
          <div class="category-overlay">
            <h4>Under Construction </h4>
            <!-- <span>Luxury Living</span> -->
          </div>
        </div>
      </a>
      <a href="">
        <div class="category-card">
          <img src="assets/img/sri-po.webp" alt="">
          <div class="category-overlay">
            <h4>Ready to Move </h4>
            <!-- <span>Luxury Living</span> -->
          </div>
        </div>
      </a>
      <a href="">
        <div class="category-card">
          <img src="assets/img/sri-po.webp" alt="">
          <div class="category-overlay">
            <h4>Resale </h4>
            <!-- <span>Luxury Living</span> -->
          </div>
        </div>
      </a>

    </div>



  </div>
</section>
<!-- segment reday End -->



<!-- client section start -->


<section class="clients-section">
  <div class="container">

    <div class="clients-heading text-center">
      <h2 class="title text-container">Building Value With Trusted Partner</h2>
      <p class="para wow fadeInUp text-center">We collaborate with reputable developers and industry professionals to ensure <br> every client receives quality, transparency, and a seamless property experience. Our trusted partners help us deliver excellence at every step.</p>
    </div>

    <div class="owl-carousel clients-carousel mt-p">

      <div class="client-logo">
        <img src="assets/img/client1.png" alt="">
      </div>

      <div class="client-logo">
        <img src="assets/img/client2.png" alt="">
      </div>

      <div class="client-logo">
        <img src="assets/img/client3.png" alt="">
      </div>

      <div class="client-logo">
        <img src="assets/img/client4.jpg" alt="">
      </div>

      <div class="client-logo">
        <img src="assets/img/client5.png" alt="">
      </div>

      <div class="client-logo">
        <img src="assets/img/client6.jpg" alt="">
      </div>
      <!-- <div class="client-logo">
        <img src="assets/img/client7.png" alt="">
      </div> -->
      <div class="client-logo">
        <img src="assets/img/client8.png" alt="">
      </div>

    </div>

  </div>
</section>



<!-- client section End -->






<!-- testimonial start -->


<section class="testimonial-section">
  <div class="container">

    <div class="row">
      <div class="col-md-6">
        <!-- LEFT SIDE -->
        <div class="testimonial-left">
          <h3 class="title text-container">What Our <br class="d-none d-lg-block">Clients Say</h3>
          <p class="para wow fadeInUp">
            Our clients choose us for our transparency, market knowledge, and genuine support throughout the entire property journey. Here’s what they have to say.
          </p>
        </div>
      </div>
      <div class="col-md-6">
        <!-- RIGHT OWL CAROUSEL -->
        <div class="testimonial-right owl-carousel">

          <!-- ITEM 1 -->
          <div class="testimonial-card">
            <div class="testimonial-user">
              <img src="https://i.pravatar.cc/80?img=32">
              <div>
                <h4>Ritu Sharma</h4>
                <span>Kolkata</span>
              </div>
            </div>

            <h3>
              “Surya Projects helped me find the perfect home within my budget. The entire process felt smooth, and absolutely stress-free.”
            </h3>

            <!-- <p>
              Lorem ipsum dolor sit amet consectetur nunc non ultrices sed eu enim nisi
              semper sit sit condimentum accumsan id quis pretium .
            </p> -->
          </div>

          <!-- ITEM 2 -->
          <div class="testimonial-card">
            <div class="testimonial-user">
              <img src="https://i.pravatar.cc/80?img=15">
              <div>
                <h4>Abhishek Dutta</h4>
                <span>Kolkata</span>
              </div>
            </div>

            <h3>“They gave me clear guidance and showed only verified properties. I truly appreciate the honesty and attention to detail.”</h3>
            <!-- <p>
              Lorem ipsum dolor sit amet consectetur nunc non ultrices sed eu enim nisi
              semper sit condimentum accumsan id quis pretium sit arcu.
            </p> -->
          </div>

          <!-- ITEM 3 -->
          <div class="testimonial-card">
            <div class="testimonial-user">
              <img src="https://i.pravatar.cc/80?img=45">
              <div>
                <h4>Soumya Ghosh</h4>
                <span>Kolkata</span>
              </div>
            </div>

            <h3>“As a first-time investor, I needed proper direction — and they delivered. Great commercial options and valuable insights.”</h3>
            <!-- <p>
              Lorem ipsum dolor sit amet consectetur nunc non ultrices sed eu enim nisi
              semper sit condimentum accumsan id quis pretium sit arcu.
            </p> -->
          </div>

          <!-- ITEM 4 -->
          <div class="testimonial-card">
            <div class="testimonial-user">
              <img src="https://i.pravatar.cc/80?img=45">
              <div>
                <h4>Pallavi Chatterjee</h4>
                <span>Kolkata</span>
              </div>
            </div>

            <h3>“Fantastic service! They understood what I needed and helped me close the deal quickly. Highly recommended for homebuyers.”</h3>
            <!-- <p>
              Lorem ipsum dolor sit amet consectetur nunc non ultrices sed eu enim nisi
              semper sit condimentum accumsan id quis pretium sit arcu.
            </p> -->
          </div>

        </div>
      </div>
    </div>




  </div>
</section>



<!-- testimonial End -->

<!-- why chose start -->


<!-- <section class="why-buy-section">
  <div class="container">

    <h2 class="title text-container text-center">Why Buy From Us</h2>
    <p class="para wow fadeInUp text-center">
      We have the expertise and experience to make your dream of owning a home a reality.
    </p>

    <div class="why-grid">


      <div class="why-card blue">
        <div class="why-icon">
          <i class="fa-solid fa-wallet"></i>
        </div>
        <h4>Financing Made Easy</h4>
        <p>
          Our representatives are trained to guide you through every step of getting your home financed and
          ensure that you get home-loans on the best possible terms.
        </p>
      </div>


      <div class="why-card pink">
        <div class="why-icon">
          <i class="fa-solid fa-hands-holding"></i>
        </div>
        <h4>Always Available To Help</h4>
        <p>
          Our expert team is just a phone call away for any help or advice you need.
          We will help you resolve even the smallest problem when you are buying a home.
        </p>
      </div>


      <div class="why-card purple">
        <div class="why-icon">
          <i class="fa-solid fa-handshake"></i>
        </div>
        <h4>Trusted By Thousands</h4>
        <p>
          Our representatives are trained to guide you through every step of getting your home financed and
          ensure that you get home-loans on the best possible terms.
        </p>
      </div>


      <div class="why-card light-blue">
        <div class="why-icon">
          <i class="fa-solid fa-building"></i>
        </div>
        <h4>Wide Range Of Properties</h4>
        <p>
          A home is where you would spend your life. Our wide range of available properties ensures that you
          buy only the home that best suits your requirements.
        </p>
      </div>

    </div>

  </div>
</section> -->




<!-- why chose End -->





<!-- blog start -->



<!-- <section class="blog-section">
  <div class="container">

    <h3 class="title text-container text-center">Read our latest articles</h3>
    <p class="para wow fadeInUp text-center">
      Stay informed with market trends, expert advice, and in-depth articles crafted to help you make confident real estate choices. <br class="d-none d-md-block"> Our blogs bring clarity, knowledge, and updates from across the Kolkata property landscape.
    </p>

    <div class="row g-4 align-items-stretch mt-4">

   
      <div class="col-lg-8">
        <div class="blog-left" style="background-image:url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c');">
          <div class="blog-overlay-card">
            <h3>Here’s how to decorate your new home from scratch</h3>
            <p>Lorem ipsum dolor sit amet consectetur pretium consectetur nulla est in dui ornare nulla quis.</p>

            <div class="blog-meta">
              <span><i class="fa-regular fa-star"></i> Resources</span>
              <span><i class="fa-regular fa-calendar"></i> Jan 10, 2025</span>
            </div>
          </div>
        </div>
      </div>

   
      <div class="col-lg-4">
        <div class="blog-right">

          <a href="blog-details.php">
            <div class="blog-list-item">
              <h4>Home buying basics: How many bedrooms and bathrooms?</h4>
              <div class="blog-meta">
                <span><i class="fa-regular fa-newspaper"></i> News</span>
                <span><i class="fa-regular fa-calendar"></i> Jan 10, 2025</span>
              </div>
            </div>
          </a>
          <a href="blog-details.php">
            <div class="blog-list-item">
              <h4>First-time homebuyer’s guide: Steps for beginners</h4>
              <div class="blog-meta">
                <span><i class="fa-regular fa-file-lines"></i> Articles</span>
                <span><i class="fa-regular fa-calendar"></i> Jan 10, 2025</span>
              </div>
            </div>
          </a>
          <a href="blog-details.php">

            <div class="blog-list-item">
              <h4>How to negotiate a house price effectively: 101 guide</h4>
              <div class="blog-meta">
                <span><i class="fa-regular fa-star"></i> Resources</span>
                <span><i class="fa-regular fa-calendar"></i> Jan 10, 2025</span>
              </div>
            </div>
          </a>

        </div>
      </div>

    </div>


    <div class="text-center mt-5">
     
      <a href="blog.php" class="btn-animated btn-light">
        <div class="btn-text-wrap">
          <div class="btn-text">Browse all articles</div>
          <div class="btn-text-hover">Browse all articles</div>
        </div>
        <div class="btn-icon-wrap">
          <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
          <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
        </div>
      </a>
    </div>
  </div>
</section> -->


<!-- blog End -->


<!-- faq start -->


<section class="faq-section">
  <div class="container">
    <div class="row">
      <div class="col-md-5">
        <div class="faq-left">
          <h2 class="title text-container">Questions? We’ve Got You Covered</h2>
          <p class="para wow fadeInUp">Here are quick answers to help you move forward with clarity and confidence. Still unsure? We’re just one call away.</p>
          <!-- <button class="browse-btn nbn">Contact us</button> -->
          <a href="contact.php" class="btn-animated btn-light mt-4 mt-md-4">
            <div class="btn-text-wrap">
              <div class="btn-text">Contact us</div>
              <div class="btn-text-hover">Contact us</div>
            </div>
            <div class="btn-icon-wrap">
              <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
              <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
            </div>
          </a>
        </div>
      </div>
      <div class="col-md-7">
        <div class="faq-right">
          <div class="faq-item">
            <button class="faq-question">Do you only work with specific developers? <span class="ic-o">+</span></button>
            <div class="faq-answer">
              <p>We partner with trusted builders who deliver on quality, timelines, and promised amenities.</p>
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question">Can you help me shortlist properties based on my needs? <span class="ic-o">+</span></button>
            <div class="faq-answer">
              <p>Yes — tell us your budget and preferences, and we’ll filter the best options for you.</p>
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question">Are your listings verified? <span class="ic-o">+</span></button>
            <div class="faq-answer">
              <p>Every property we show is pre-checked for legality, pricing accuracy, and developer credentials.</p>
            </div>
          </div>
          <div class="faq-item">
            <button class="faq-question">Do you assist NRIs with property buying? <span class="ic-o">+</span></button>
            <div class="faq-answer">
              <p>Absolutely — from documentation to property visits, we manage everything on behalf of NRI buyers.</p>
            </div>
          </div>
        </div>
      </div>
    </div>


  </div>
</section>






<!-- faq End -->






<a href="tel:+91 98363 79797" class="floating-call-btn" aria-label="Call Us">
  <i class="fa-solid fa-phone"></i>
</a>






<?php include 'inside/footer.php' ?>