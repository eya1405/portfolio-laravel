<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  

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
        <h2>certificate</h2>
        <p>My recent certifications and achievements</p>
      </div>

      <div class="container">

        <div class="isotope-layout" data-default-filter=".filter-certification" data-layout="masonry" data-sort="original-order">

        

   @php
    $certifications = [
        1 => 'Introduction to Ethical Hacking and IoT Cybersecurity',
        2 => 'Data Engineering',
        3 => 'Cloud Security Foundations',
        4 => 'Foundations of Cybersecurity',
        5 => 'Connect and Protect: Networks and Network Security',
        6 => 'Cybersecurity Tools and Network Security',
        7 => 'Tools of the Trade: Linux and SQL',
    ];

    $projects = [
        [
            'name' => 'PharmaFlow',
            'description' => 'Microservices-based pharmacy management platform.',
            'url' => 'https://github.com/eya1405/phone-accessories-app-2',
            'icon' => 'bi-github'
        ],
        [
            'name' => 'DevOps & Cloud Project',
            'description' => 'DevOps project using Docker, Kubernetes and CI/CD.',
            'url' => 'https://github.com/',
            'icon' => 'bi-github'
        ],
        [
            'name' => 'Portfolio Website',
            'description' => 'My personal portfolio website built with Laravel.',
            'url' => '#',
            'icon' => 'bi-globe'
        ],
    ];
@endphp


<!-- Filters -->
<ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">

    <!-- Show Certifications -->
    <li data-filter=".filter-certification" class="filter-active">
        Certifications
    </li>

    <!-- Show Projects -->
    <li data-filter=".filter-projects">
        Projects
    </li>

</ul>


<!-- Portfolio Items -->
<div class="row gy-4 isotope-container"
     data-aos="fade-up"
     data-aos-delay="200">


    {{-- ========================= --}}
    {{-- CERTIFICATIONS --}}
    {{-- ========================= --}}

    @foreach ($certifications as $i => $name)

        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-certification">

            <div class="certification-card text-center">

                <!-- PDF Icon -->
                <i class="bi bi-file-earmark-pdf-fill"
                   style="font-size: 60px; color: #e74c3c;">
                </i>

                <!-- Certification Name -->
                <h4 class="mt-3">
                    {{ $name }}
                </h4>

                <p>
                    Certificate of completion
                </p>

                <!-- View Certificate -->
                <a href="#"
                   class="btn btn-primary"
                   data-bs-toggle="modal"
                   data-bs-target="#certificationModal{{ $i }}">

                    <i class="bi bi-eye"></i>
                    View Certificate

                </a>

            </div>

        </div>


        {{-- PDF MODAL --}}

        <div class="modal fade"
             id="certificationModal{{ $i }}"
             tabindex="-1"
             aria-hidden="true">

            <div class="modal-dialog modal-xl modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            {{ $name }}
                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close">
                        </button>

                    </div>

                    <div class="modal-body p-0">

                        <iframe
                            src="{{ asset('build/assets/certification/certification-'.$i.'.pdf') }}"
                            width="100%"
                            height="700px"
                            style="border: none;">
                        </iframe>

                    </div>

                </div>

            </div>

        </div>

    @endforeach


    {{-- ========================= --}}
    {{-- PROJECTS --}}
    {{-- ========================= --}}

    @foreach ($projects as $project)

        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-projects">

            <div class="project-card text-center">

                <!-- Project Icon -->
                <i class="{{ $project['icon'] }}"
                   style="font-size: 60px;">
                </i>

                <!-- Project Name -->
                <h4 class="mt-3">
                    {{ $project['name'] }}
                </h4>

                <!-- Project Description -->
                <p>
                    {{ $project['description'] }}
                </p>

                <!-- Project Link -->
                <a href="{{ $project['url'] }}"
                   target="_blank"
                   class="btn btn-primary">

                    <i class="bi bi-box-arrow-up-right"></i>
                    View Project

                </a>

            </div>

        </div>

    @endforeach


</div>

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