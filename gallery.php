<?php include 'inside/header.php' ?>



<section class="abou-t">
    <div class="">

        <div class="about-sec1">
            <div class="bg-zoom1" style="background-image: url('./assets/img/gallery.jpg');"></div>

            <div class="container">
                <div class="ban-cont1">
                    <h1 class="hero-h1">Gallery</h1>
                </div>
            </div>
        </div>

    </div>
</section>






<section class="gallery-section">
    <div class="container">

        <h2 class="title text-container">Discover Your Next Dream Home Here</h2>
        <p class="para wow fadeInUp text-center">
            Browse through our carefully curated selection of premium properties. Whether you’re looking for a cozy apartment, a spacious villa, or a commercial space, Surya Projects connects you with the best listings to help you find your perfect match. Start your journey to the home you’ve always dreamed of today
        </p>
        <!-- EVENT IMAGES -->
        <div class="event-list">
            <div class="event-card" data-event="vinayak">
                <img src="assets/img/vinayak/10-01 (1).jpg" alt="">
                <div class="event-title">Vinayak Project</div>
            </div>

            <div class="event-card" data-event="amara">
                <img src="assets/img/Vinayak Amara Brochure_page-0033.jpg" alt="">
                <div class="event-title">Vinayak Amara</div>
            </div>

            <div class="event-card" data-event="orbit">
                <img src="assets/img/hhh1.jpg" alt="">
                <div class="event-title">Orbit Heights</div>
            </div>

            <div class="event-card" data-event="orbit1">
                <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg" alt="">
                <div class="event-title">Anaaya Residency</div>
            </div>
        </div>


        <!-- MODAL -->
        <div class="modal" id="eventModal">
            <div class="modal-content">
                <span class="close-modal">&times;</span>

                <div class="modal-gallery">
                    <!-- Vinayak -->
                    <a href="assets/img/sansara/18-01.jpg"
                        class="gallery-item glightbox"
                        data-event="vinayak">
                        <img src="assets/img/sansara/18-01.jpg">
                    </a>

                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="vinayak">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="vinayak">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="vinayak">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>

                    <!-- Amara -->
                    <a href="assets/img/sansara/18-01.jpg"
                        class="gallery-item glightbox"
                        data-event="amara">
                        <img src="assets/img/sansara/18-01.jpg">
                    </a>

                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="amara">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="amara">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="amara">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>

                    <!-- Orbit -->
                    <a href="assets/img/sansara/18-01.jpg"
                        class="gallery-item glightbox"
                        data-event="orbit">
                        <img src="assets/img/sansara/18-01.jpg">
                    </a>

                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="orbit">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="orbit">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="orbit">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                    <!-- Orbit1 -->

                    <a href="assets/img/sansara/18-01.jpg"
                        class="gallery-item glightbox"
                        data-event="orbit1">
                        <img src="assets/img/sansara/18-01.jpg">
                    </a>

                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="orbit1">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="orbit1">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                    <a href="assets/img/Anaaya/Pi7_image_tool (22).jpeg"
                        class="gallery-item glightbox"
                        data-event="orbit1">
                        <img src="assets/img/Anaaya/Pi7_image_tool (22).jpeg">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        const eventBtns = document.querySelectorAll(".event-btn");
        const modal = document.getElementById("eventModal");
        const closeBtn = document.querySelector(".close-modal");
        const galleryItems = document.querySelectorAll(".gallery-item");

        eventBtns.forEach((btn) => {
            btn.addEventListener("click", function() {
                const selectedEvent = this.dataset.event;

                galleryItems.forEach((item) => {
                    item.style.display =
                        item.dataset.event === selectedEvent ? "block" : "none";
                });

                modal.style.display = "block";
            });
        });

        closeBtn.addEventListener("click", () => {
            modal.style.display = "none";
        });

        modal.addEventListener("click", (e) => {
            if (e.target === modal) {
                modal.style.display = "none";
            }
        });
    });
</script> -->

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const eventBtns = document.querySelectorAll(".event-card");

        // const eventBtns = document.querySelectorAll(".event-btn");
        const modal = document.getElementById("eventModal");
        const closeBtn = document.querySelector(".close-modal");
        const galleryItems = document.querySelectorAll(".gallery-item");

        let lightbox;

        eventBtns.forEach(btn => {
            btn.addEventListener("click", function() {

                const selectedEvent = this.dataset.event;

                galleryItems.forEach(item => {
                    item.style.display =
                        item.dataset.event === selectedEvent ? "block" : "none";
                });

                modal.style.display = "block";

                // 🔥 Re-init GLightbox AFTER modal opens
                if (lightbox) lightbox.destroy();
                lightbox = GLightbox({
                    selector: '.glightbox'
                });
            });
        });

        closeBtn.addEventListener("click", () => {
            modal.style.display = "none";
        });

    });
</script>







<?php include 'inside/footer.php' ?>