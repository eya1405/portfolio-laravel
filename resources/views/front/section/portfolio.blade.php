<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Portfolio - Kelly Bootstrap Template</title>

  <!-- Favicons -->
  <link href="{{ asset('build/assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('build/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;300;400;500;700;900&family=Raleway:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('build/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('build/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('build/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('build/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
  <link href="{{ asset('build/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('build/assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="portfolio-page">

  <main class="main">

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
        <p>My recent works and projects</p>
      </div>

      <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <!-- Filters -->
          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">All</li>
            <li data-filter=".filter-app">App</li>
            <li data-filter=".filter-product">Card</li>
            <li data-filter=".filter-branding">Web</li>
          </ul>

          <!-- Items -->
          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

            @for ($i = 1; $i <= 9; $i++)
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
              <img src="{{ asset('build/assets/img/masonry-portfolio/masonry-portfolio-'.$i.'.jpg') }}" class="img-fluid" alt="">
              <div class="portfolio-info">
                <h4>Project {{ $i }}</h4>
                <p>Sample description</p>

                <a href="{{ asset('build/assets/img/masonry-portfolio/masonry-portfolio-'.$i.'.jpg') }}"
                   class="glightbox preview-link"
                   data-gallery="portfolio-gallery">
                  <i class="bi bi-zoom-in"></i>
                </a>

                <a href="#" class="details-link">
                  <i class="bi bi-link-45deg"></i>
                </a>
              </div>
            </div>
            @endfor

          </div>

        </div>

      </div>

    </section>

  </main>

  <!-- ======= Footer ======= -->
 

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

 

  <!-- Vendor JS Files -->
  <script src="{{ asset('build/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('build/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('build/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('build/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('build/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('build/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('build/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('build/assets/vendor/waypoints/noframework.waypoints.js') }}"></script>

  <!-- Main JS -->
  <script src="{{ asset('build/assets/js/main.js') }}"></script>

</body>
</html>