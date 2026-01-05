<!-- Top Banners Section -->
<style>
  :root {
    --max-width: 89%;
    --gap: 1px;
  }

  .top_banner {
    margin: 18px auto;
    width: 100%;
    max-width: var(--max-width);
    overflow: hidden;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
  }

  /* Desktop: 3 in a row */
  .banner-row {
    display: flex;
    gap: var(--gap);
    padding: var(--gap);
    box-sizing: border-box;
    align-items: stretch;
  }

  .banner-card {
    flex: 1 1 0;
    min-width: 0;
    overflow: hidden;
    position: relative;
    aspect-ratio: 10/13;
    background: #111;
  }

  .banner-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    -webkit-user-drag: none;
  }

  /* MOBILE horizontal scroll */
  @media(max-width:899px) {

    .banner-row {
      display: flex;
      overflow-x: auto;
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
      gap: 0;
      padding: 0;
    }

    .banner-card {
      min-width: 100%;
      /* FULL width for swipe */
      flex: 0 0 100%;
      scroll-snap-align: center;
      aspect-ratio: 10/13;
      border-radius: 0;
    }

    .banner-card+.banner-card {
      margin-left: var(--gap);
    }
  }
</style>
<section class="top_banner" role="region" aria-label="Featured product banners">
  <div class="banner-row" id="bannerRow">

    <div class="banner-card">
      <img src="assets/images/slideshow-banners/banner_01.jpg" alt="Oversized tees styled on hanger and model">
    </div>

    <div class="banner-card">
      <img src="assets/images/slideshow-banners/banner_02.jpg" alt="Model wearing Chicago 23 black oversized tee">
    </div>

    <div class="banner-card">
      <img src="assets/images/slideshow-banners/banner_03.jpg" alt="Stack of regular tee shirts with mountain print">
    </div>

  </div>
</section>
<script>
  (function () {
    const bannerRow = document.getElementById('bannerRow');

    function adapt() {
      if (window.matchMedia('(max-width:899px)').matches) {
        // Horizontal mobile scroll
        bannerRow.classList.add('mobile-horizontal');
      } else {
        bannerRow.classList.remove('mobile-horizontal');
      }
    }

    window.addEventListener('resize', adapt);
    window.addEventListener('load', adapt);
    adapt();
  })();
</script>
<!-- End Top Banners Section -->
<script>
  (function () {
    const bannerRow = document.getElementById('bannerRow');
    const scrollDelay = 2500; // 2.5 seconds
    let autoScrollTimer;
    let currentIndex = 0;

    function getCards() {
      return bannerRow.querySelectorAll('.banner-card');
    }

    function startAutoScroll() {
      stopAutoScroll();

      autoScrollTimer = setInterval(() => {
        const cards = getCards();
        if (!cards.length) return;

        currentIndex++;

        if (currentIndex >= cards.length) {
          currentIndex = 0;
        }

        bannerRow.scrollTo({
          left: cards[currentIndex].offsetLeft,
          behavior: 'smooth'
        });

      }, scrollDelay);
    }

    function stopAutoScroll() {
      if (autoScrollTimer) {
        clearInterval(autoScrollTimer);
        autoScrollTimer = null;
      }
    }

    function adapt() {
      if (window.matchMedia('(max-width:899px)').matches) {
        startAutoScroll();
      } else {
        stopAutoScroll();
        bannerRow.scrollTo({ left: 0 });
        currentIndex = 0;
      }
    }

    // Pause on touch (better UX)
    bannerRow.addEventListener('touchstart', stopAutoScroll, { passive: true });
    bannerRow.addEventListener('touchend', startAutoScroll);

    window.addEventListener('resize', adapt);
    window.addEventListener('load', adapt);
    adapt();
  })();
</script>