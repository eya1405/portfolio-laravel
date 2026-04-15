<!-- Add this in <head> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<header id="header" class="header d-flex align-items-center light-background sticky-top">
  <div class="container-fluid d-flex align-items-center justify-content-between">

    <!-- Logo -->
    <a href="{{ route('index') }}" class="logo">
      <h1 class="sitename">Portfolio</h1>
    </a>

    <!-- Nav + Login -->
    <div class="d-flex align-items-center gap-3">

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('index') }}">Home</a></li>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="{{ route('resume') }}">Resume</a></li>
          <li><a href="{{ route('services') }}">Services</a></li>
          <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </nav>

      <a href="{{ route('login') }}" class="login">
        <i class="bi bi-box-arrow-in-right fs-5"></i>
      </a>

    </div>

  </div>
</header>