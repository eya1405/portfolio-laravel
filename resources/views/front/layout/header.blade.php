<header id="header" class="header d-flex align-items-center light-background sticky-top">
  <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

    <!-- Logo -->
    <a href="{{ route('index') }}" class="logo">
      <h1 class="sitename">Portfolio</h1>
    </a>

    <!-- Navigation -->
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

    <!-- Bouton Login vers le dashboard admin -->
    <a href="{{ route('login') }}" class="login">
      <i class="bi bi-box-arrow-in-right" style="font-size: 1.2em"></i>
    </a>

  </div>
</header>