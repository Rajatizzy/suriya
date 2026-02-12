<?php include 'inside/header.php' ?>


<style>
  /* ================= POPUP STYLE ================= */
  .popup-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: 0.3s ease;
    z-index: 9999;
  }

  .popup-overlay.active {
    opacity: 1;
    visibility: visible;
  }

  .popup-modal {
    background: #fff;
    padding: 30px;
    width: 100%;
    max-width: 600px;
    border-radius: 8px;
    position: relative;
    transform: scale(0.9);
    transition: 0.3s ease;
  }

  .popup-overlay.active .popup-modal {
    transform: scale(1);
  }

  .popup-close {
    position: absolute;
    top: 12px;
    right: 15px;
    font-size: 26px;
    cursor: pointer;
    color: #000;
  }

  .popup-lock {
    overflow: hidden;
  }

  .form-row {
    display: flex;
    gap: 15px;
  }

  .form-group {
    width: 100%;
    margin-bottom: 15px;
  }

  .form-group input,
  .form-group textarea {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
  }

  h3.popup-title {
    font-size: 30px;
    color: var(--primary-color);
    margin-bottom: 20px;
  }

  .popup-btn {
    width: 100%;
    margin-top: 10px;
  }
</style>


<section class="abou-t">
  <div class="">

    <div class="about-sec1">
      <div class="bg-zoom1" style="background-image: url('./assets/img/in-ban/retail.jpg\ \(1\).jpeg');"></div>

      <div class="container">
        <div class="ban-cont1">
          <h1 class="hero-h1">Retail</h1>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- inte start -->

<section class="inte">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-md-6">
        <h2 class="title text-container">Retail Spaces</h2>

        <p class="para wow fadeInUp">
          Our retail developments are thoughtfully planned to support modern businesses
          in high-visibility and high-footfall locations. Each space is designed to offer
          flexibility, efficient layouts, and seamless customer movement, ensuring an
          engaging retail experience.
        </p>

        <p class="para wow fadeInUp" data-wow-delay="0.2s">
          From boutique stores to larger commercial outlets, the retail units are crafted
          to balance functionality with contemporary design. Strategic placement, easy
          accessibility, and a well-planned environment help brands establish a strong
          presence and grow sustainably.
        </p>

        <p class="para wow fadeInUp" data-wow-delay="0.4s">
          Our approach focuses on long-term value by integrating practical planning,
          aesthetic appeal, and operational convenience—creating retail spaces that meet
          both current market needs and future business aspirations.
        </p>
      </div>

      <div class="col-md-6">
        <!-- <img src="assets/img/property-7.jpg" alt="Retail Property" class="img-fluid"> -->

        <div class="card contact-card1">
          <div class="card-body">
            <form id="forcedForm">

              <h3 class="popup-title pb-4">
                Please submit this form to continue
              </h3>

              <div class="form-row">
                <div class="form-group">
                  <label>First Name *</label>
                  <input type="text" required>
                </div>

                <div class="form-group">
                  <label>Last Name *</label>
                  <input type="text" required>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Email *</label>
                  <input type="email" required>
                </div>

                <div class="form-group">
                  <label>Phone *</label>
                  <input type="text" required>
                </div>
              </div>

              <div class="form-group">
                <label>Message *</label>
                <textarea required></textarea>
              </div>

              <button type="submit" class="btn-animated btn-light popup-btn">
                <div class="btn-text-wrap">
                  <div class="btn-text">Submit </div>
                  <div class="btn-text-hover">Submit</div>
                </div>
                <div class="btn-icon-wrap">
                  <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg">
                </div>
              </button>

            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- inte End -->


<!-- Popup Overlay -->
<!-- <div class="popup-overlay" id="contactPopup">
  <div class="popup-modal">

    <span class="popup-close" id="closePopup">&times;</span>


  </div>
</div> -->










<?php include 'inside/footer.php' ?>