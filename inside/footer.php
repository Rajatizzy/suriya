<!-- footer start -->


<footer class="footer-section">
  <div class="container footer-grid">

    <!-- Logo -->
    <div class="footer-item footer-logo">
      <img src="assets/img/surya-logo.png" alt="Surya Projects Logo">
    </div>

    <!-- Address -->
    <div class="footer-item footer-info">
      <i class="fa-solid fa-location-dot"></i>
      <span>
        146, Bangur Avenue,<br>
        Kolkata, West Bengal – 700055
      </span>
    </div>

    <!-- RERA -->
    <div class="footer-item">
      <strong>RERA No:</strong><br>
      WBRERA/P/KOL/2025/000123
    </div>

    <!-- Phone -->
    <div class="footer-item footer-info">
      <i class="fa-solid fa-phone"></i>
      <a href="tel:+919836379797">+91 98363 79797</a>
    </div>

  </div>
</footer>



<!-- footer End-->



<!-- <section id="section1" class="sticky-lead-bar">
  <div class="container">
    <div class="lead-wrap">

      
      <div class="lead-title">
        GET IN<br>TOUCH
      </div>

    
      <form class="lead-form">

        <div class="row align-items-center gx-2">

          <div class="col-md-3">
            <input type="text" class="form-control" placeholder="Name">
          </div>

          <div class="col-md-3">
            <input type="email" class="form-control" placeholder="Email">
          </div>

          <div class="col-md-3">
            <div class="input-group phone-box">
              <span class="input-group-text">+91</span>
              <input type="tel" class="form-control" placeholder="Phone No.">
            </div>
          </div>

          <div class="col-md-3">
            <button type="submit" class="btn lead-submit">
              SUBMIT
            </button>
          </div>

        </div>

        
        <div class="form-check lead-consent">
          <input class="form-check-input" type="checkbox" checked id="consentCheck">
          <label class="form-check-label" for="consentCheck">
            I authorise Suriya Projects & its representatives to contact me with updates and notifications via
            Email/SMS/WhatsApp/Call.
          
          </label>
        </div>

      </form>


     


    </div>
  </div>
</section> -->

<a href="https://wa.me/9836379797" target="_blank"
  class="whatsapp-float d-flex align-items-center justify-content-center">
  <i class="bi bi-whatsapp"></i>
</a>



<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- Fancybox JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>


<script src="js/wow.min.js"></script>
<script src="./js/jquery.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/SplitText.min.js"></script>

<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<!-- GLightbox JS -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>
  const lightbox = GLightbox({
    selector: '.glightbox',
    touchNavigation: true,
    loop: true,
    zoomable: true,
  });
</script>

<script>
  new WOW().init();
</script>

<script>
  Splitting();
</script>


<!-- CUSTOM JS -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const toggler = document.querySelector(".navbar-toggler");
    const desktopMenu = document.getElementById("desktopMenu");
    const mobileMenu = document.getElementById("mobileMenu");

    toggler.addEventListener("click", function() {
      if (window.innerWidth >= 992) {
        // DESKTOP → collapse menu
        desktopMenu.classList.toggle("show");
      } else {
        // MOBILE → offcanvas
        const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(mobileMenu);
        offcanvas.toggle();
      }
    });
  });
</script>


<script>
  document.addEventListener("DOMContentLoaded", function() {
    const section1 = document.getElementById("section1");

    if (!section1) return;

    window.addEventListener("scroll", function() {
      if (window.scrollY > 500) {
        section1.classList.add("fixed");
      } else {
        section1.classList.remove("fixed");
      }
    });
  });
</script>


<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Enable submenu toggle on click
    document.querySelectorAll('.dropdown-submenu > a').forEach(function(element) {
      element.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        let nextMenu = this.nextElementSibling;
        if (nextMenu && nextMenu.classList.contains('dropdown-menu')) {
          nextMenu.classList.toggle('show');
        }
      });
    });

    // Close submenu when clicking outside
    document.addEventListener('click', function() {
      document.querySelectorAll('.dropdown-submenu .dropdown-menu.show').forEach(function(menu) {
        menu.classList.remove('show');
      });
    });
  });
</script>




<!-- <script>
  window.addEventListener('scroll', function() {
    const header = document.querySelector('header');
    header.classList.toggle('sticky', window.scrollY > 50);
  });
</script> -->





<script>
  // text-animation

  // Select all text containers
  const textContainers = document.querySelectorAll('.text-container');

  // Loop through each text container
  textContainers.forEach(textContainer => {
    // Apply SplitText to split into words and characters
    const splitText = new SplitText(textContainer, {
      type: "words,chars"
    });
    const chars = splitText.chars; // Array of individual characters
    const words = splitText.words; // Array of words (useful for spacing corrections)

    // Ensure proper word breaks with wrapping CSS if needed
    textContainer.style.wordWrap = "break-word";

    // Create a ScrollTrigger animation
    gsap.from(chars, {
      duration: 1.3,
      opacity: 0,
      y: 50,
      stagger: 0.02,
      ease: "power2.out",
      scrollTrigger: {
        trigger: textContainer, // The element that triggers the animation
        start: "top bottom", // Trigger the animation when the top of the container reaches the bottom of the viewport
        end: "bottom top", // End the animation when the bottom of the container reaches the top of the viewport
        once: true, // This ensures the animation runs only once
        markers: false // Set to true if you want to see the start/end points for debugging
      }
    });
  });
</script>






<script>
  let current = 0;
  const slides = document.querySelectorAll(".testimonial-slide");
  const dots = document.querySelectorAll(".dot");

  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove("active"));
    dots.forEach(dot => dot.classList.remove("active"));

    slides[index].classList.add("active");
    dots[index].classList.add("active");
  }

  dots.forEach((dot, i) => {
    dot.addEventListener("click", () => {
      current = i;
      showSlide(current);
    });
  });

  setInterval(() => {
    current = (current + 1) % slides.length;
    showSlide(current);
  }, 4000);
</script>


<script>
  $(document).ready(function() {
    $(".testimonial-right").owlCarousel({
      loop: true,
      margin: 15,
      nav: false,
      dots: true,
      autoplay: true,
      autoplayTimeout: 3500,
      smartSpeed: 700,
      navText: [
        '<i class="fa-solid fa-chevron-left"></i>',
        '<i class="fa-solid fa-chevron-right"></i>'
      ],
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 1
        },
        1000: {
          items: 1
        },
        1400: {
          items: 1
        }
      }
    });
  });
</script>


<script>
  $(document).ready(function() {
    $(".property-carousel").owlCarousel({
      loop: true,
      margin: 25,
      nav: true,
      dots: false,
      autoplay: true,
      autoplayTimeout: 3500,
      smartSpeed: 700,
      navText: [
        '<i class="fa-solid fa-chevron-left"></i>',
        '<i class="fa-solid fa-chevron-right"></i>'
      ],
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 1
        },
        768: {
          items: 2
        },
        1400: {
          items: 2
        }
      }
    });
  });
</script>




<script>
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const btn = item.querySelector('.faq-question');
    btn.addEventListener('click', () => {
      item.classList.toggle('active');
      const span = btn.querySelector('span');
      span.textContent = item.classList.contains('active') ? '−' : '+';
    });
  });
</script>


<script>
  /* Tab switching script: place at bottom of page or in your main JS file */
  document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.featured-tabs .tab-btn');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(btn => {
      btn.addEventListener('click', function() {
        // toggle active on buttons
        tabs.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        // show matching content
        const tab = this.getAttribute('data-tab');
        contents.forEach(c => {
          c.classList.toggle('active', c.id === tab);
        });
      });
    });
  });
</script>


<script>
  $(document).ready(function() {
    $("#bannerSlider").owlCarousel({
      items: 1,
      loop: true,
      autoplay: true,
      autoplayTimeout: 5000,
      autoplayHoverPause: true,
      nav: true,
      dots: false,
      navText: [
        "<i class='fa-solid fa-arrow-left'></i>",
        "<i class='fa-solid fa-arrow-right'></i>"
      ],
      animateOut: 'fadeOut'
    });
  });
</script>




<script>
  function revealOnScroll() {
    const items = document.querySelectorAll('.reveal');

    items.forEach(item => {
      const itemPosition = item.getBoundingClientRect().top;
      const windowHeight = window.innerHeight;

      if (itemPosition < windowHeight - 100) {
        item.classList.add('show');
      }
    });
  }

  // Scroll event
  window.addEventListener('scroll', revealOnScroll);

  revealOnScroll();
</script>


<script>
  document.addEventListener("DOMContentLoaded", function() {
    const counters = document.querySelectorAll(".counter");

    counters.forEach(counter => {
      const target = Number(counter.dataset.target);
      let count = 0;

      const speed = 30; // animation speed
      const increment = target / 100;

      function updateCounter() {
        if (count < target) {
          count += increment;
          counter.innerText = Math.ceil(count);
          setTimeout(updateCounter, speed);
        } else {
          // Final formatted value
          if (target >= 1000) {
            counter.innerText = (target / 1000) + "K+";
          } else {
            counter.innerText = target + "+";
          }
        }
      }

      updateCounter();
    });
  });
</script>


<script>
  window.addEventListener('scroll', function() {
    const items = document.querySelectorAll('.reveal1'); // Use the new class

    items.forEach(item => {
      const itemPosition = item.getBoundingClientRect().top;
      const windowHeight = window.innerHeight;

      if (itemPosition < windowHeight - 100) {
        item.classList.add('show');
      }
    });
  });
</script>


<script>
  $(document).ready(function() {
    $(".clients-carousel").owlCarousel({
      loop: true,
      margin: 25,
      autoplay: true,
      autoplayTimeout: 2000,
      autoplayHoverPause: true,
      dots: true,
      nav: false,
      responsive: {
        0: {
          items: 2
        },
        600: {
          items: 3
        },
        1000: {
          items: 5
        }
      }
    });
  });
</script>


<script>
  $(document).ready(function() {
    $(".blog-carousel").owlCarousel({
      loop: true,
      margin: 25,
      autoplay: true,
      autoplayTimeout: 2000,
      autoplayHoverPause: true,
      dots: false,
      nav: true,
      navText: [
        '<i class="fa-solid fa-chevron-left"></i>',
        '<i class="fa-solid fa-chevron-right"></i>'
      ],
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 2
        },
        1000: {
          items: 3
        }
      }
    });
  });
</script>




<script>
  const tabs = document.querySelectorAll(".office-tab");
  const images = document.querySelectorAll(".office-image-full img");

  tabs.forEach(tab => {
    tab.addEventListener("click", () => {

      tabs.forEach(t => t.classList.remove("active"));
      tab.classList.add("active");

      images.forEach(img => img.classList.remove("active"));
      document.getElementById(tab.dataset.img).classList.add("active");

    });
  });
</script>


<script>
  $('.rp-carousel').owlCarousel({
    loop: true,
    margin: 20,
    nav: false,
    dots: false,
    autoplay: true,
    autoplayTimeout: 3000,
    responsive: {
      0: {
        items: 1
      },
      768: {
        items: 2
      },
      1200: {
        items: 3
      }
    }
  });
</script>

<script>
  $('.property-gallery-owl').owlCarousel({
    items: 1,
    loop: true,
    margin: 10,
    stagePadding: 80,
    nav: true,
    navText: [
      '<i class="fa-solid fa-chevron-left"></i>',
      '<i class="fa-solid fa-chevron-right"></i>'
    ],
    dots: false,
    smartSpeed: 700,
    autoplay: true,
    responsive: {
      0: {
        stagePadding: 20
      },
      576: {
        stagePadding: 40
      },
      992: {
        stagePadding: 80
      }
    }
  });
</script>



<!-- <script>
$(document).ready(function(){

  var main = $(".owl-main");
  var thumbs = $(".owl-thumbs");

  main.owlCarousel({
    items: 1,
    loop: true,
    nav: true,
    navText:[
      '<i class="fa-solid fa-chevron-left"></i>',
      '<i class="fa-solid fa-chevron-right"></i>'
    ],
    dots: false,
    autoplay: true,          // ✅ AUTO CHANGE ON
    autoplayTimeout: 3000,   // ✅ 3 seconds per slide
    autoplayHoverPause: true, // ✅ Hover করলে থামবে
    smartSpeed: 800          // ✅ Smooth animation
  });

  thumbs.owlCarousel({
    items: 4,
    margin: 10,
    nav: false,
    dots: false
  });

  // ✅ Sync main → thumbs
  main.on("changed.owl.carousel", function(e){
    let index = e.item.index - e.relatedTarget._clones.length / 2;
    let count = e.item.count;

    if(index < 0) index = count - 1;
    if(index >= count) index = 0;

    thumbs.find(".item").removeClass("active-thumb");
    thumbs.find(".item").eq(index).addClass("active-thumb");

    thumbs.trigger("to.owl.carousel",[index,300,true]);
  });

  // ✅ Click thumb → main slide change
  thumbs.find(".item").click(function(){
    let index = $(this).data("index");
    main.trigger("to.owl.carousel",[index,300,true]);
  });

});
</script> -->

<script>
  $(document).ready(function() {

    var main = $(".owl-main");
    var thumbs = $(".owl-thumbs");

    // ✅ MAIN SLIDER WITH FADE + AUTO PLAY
    main.owlCarousel({
      items: 1,
      loop: true,
      nav: true,
      navText: [
        '<i class="fa-solid fa-chevron-left"></i>',
        '<i class="fa-solid fa-chevron-right"></i>'
      ],
      dots: false,
      autoplay: true,
      autoplayTimeout: 3000,
      autoplayHoverPause: true,
      smartSpeed: 800,
      animateOut: "fadeOut", // ✅ Fade Out
      animateIn: "fadeIn" // ✅ Fade In
    });

    // ✅ THUMB SLIDER
    thumbs.owlCarousel({
      items: 2,
      margin: 10,
      nav: false,
      dots: false,
      smartSpeed: 300
    });

    // ✅ PAGE LOAD হলে FIRST THUMB AUTO ACTIVE
    thumbs.find(".item").removeClass("active-thumb");
    thumbs.find(".item").eq(0).addClass("active-thumb");

    // ✅ MAIN → THUMB SYNC
    main.on("changed.owl.carousel", function(e) {
      var index = e.item.index - e.relatedTarget._clones.length / 2;
      var count = e.item.count;

      if (index < 0) index = count - 1;
      if (index >= count) index = 0;

      thumbs.find(".item").removeClass("active-thumb");
      thumbs.find(".item").eq(index).addClass("active-thumb");

      thumbs.trigger("to.owl.carousel", [index, 300, true]);
    });

    // ✅ THUMB CLICK → MAIN SLIDE CHANGE
    thumbs.on("click", ".item", function() {
      var index = $(this).data("index");
      main.trigger("to.owl.carousel", [index, 300, true]);
    });

  });
</script>


<script>
  const nlTabs = document.querySelectorAll(".nl-tab-btn");
  const nlPanels = document.querySelectorAll(".nl-tab-panel");

  nlTabs.forEach(tab => {
    tab.addEventListener("click", () => {
      nlTabs.forEach(t => t.classList.remove("active"));
      nlPanels.forEach(p => p.classList.remove("active"));

      tab.classList.add("active");
      document.getElementById(tab.dataset.target).classList.add("active");
    });
  });
</script>


<script>
  $('.about-carousel').owlCarousel({
    items: 1,
    loop: true,
    autoplay: true,
    autoplayTimeout: 4000,
    dots: false,
    nav: true,
    navText: [
      '<i class="fa-solid fa-chevron-left"></i>',
      '<i class="fa-solid fa-chevron-right"></i>'
    ],
  });
</script>

<script>
  $(document).ready(function() {
    $(".image-carousel").owlCarousel({
      loop: true,
      margin: 25,
      nav: true,
      navText: [
        '<i class="fa-solid fa-chevron-left"></i>',
        '<i class="fa-solid fa-chevron-right"></i>'
      ],
      dots: false,
      autoplay: true,
      autoplayTimeout: 3000,
      smartSpeed: 700,
      center: true,
      stagePadding: 120,
      responsive: {
        0: {
          items: 1,
          stagePadding: 40
        },
        768: {
          items: 1,
          stagePadding: 80
        },
        1024: {
          items: 2,
          stagePadding: 120
        },

      }
    });
  });
</script>


<!-- <script>
  $(document).ready(function() {
    $(".image-carousel").owlCarousel({
      loop: true, // MUST be true
      center: true, // MUST be true
      items: 1, // 🔥 always 1 image
      margin: 60,
      stagePadding: 220, // desktop
      nav: true,
      dots: true,
      autoplay: true,
      autoplayTimeout: 3000,
      smartSpeed: 700,

      responsive: {
        0: {
          stagePadding: 40
        },
        768: {
          stagePadding: 120
        },
        1200: {
          stagePadding: 220
        }
      }
    });
  });
</script> -->



<script>
  document.addEventListener("DOMContentLoaded", function() {
    const tabs = document.querySelectorAll(".tab-item");
    const properties = document.querySelectorAll(".property-item");

    tabs.forEach(tab => {
      tab.addEventListener("click", () => {
        // Remove active from all
        tabs.forEach(t => t.classList.remove("active"));
        // Add active to clicked
        tab.classList.add("active");

        // Get selected segment
        const segment = tab.dataset.segment;

        // Filter properties
        properties.forEach(p => {
          if (p.dataset.segment === segment) {
            p.style.display = "block";
          } else {
            p.style.display = "none";
          }
        });
      });
    });

    // Initialize filter to show only active tab segment
    const activeSegment = document.querySelector(".tab-item.active").dataset.segment;
    properties.forEach(p => {
      if (p.dataset.segment === activeSegment) {
        p.style.display = "block";
      } else {
        p.style.display = "none";
      }
    });
  });
</script>




<script>
  function initPropertyCarousel() {
    $(".property-carousel").owlCarousel({
      items: 3,
      loop: true,
      margin: 20,
      nav: false,
      dots: true,
      autoplay: true,
      autoplayTimeout: 4000,
      smartSpeed: 800
    });
  }

  document.addEventListener("DOMContentLoaded", function() {
    initPropertyCarousel();

    // Re-init carousel when tab changes
    const tabs = document.querySelectorAll(".tab-item");

    tabs.forEach(tab => {
      tab.addEventListener("click", () => {
        setTimeout(() => {
          $('.property-carousel').trigger('refresh.owl.carousel');
        }, 200);
      });
    });
  });
</script>


</body>

</html>