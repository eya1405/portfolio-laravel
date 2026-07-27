<!-- Add this in <head> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<header id="header" class="header d-flex align-items-center light-background sticky-top">
  <div class="container-fluid d-flex align-items-center justify-content-between">

    <!-- Logo -->
    <a href="{{ route('index') }}" class="logo">
     
    </a>

    <!-- Nav -->
    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="{{ route('index') }}" class="{{ request()->routeIs('index') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('resume') }}" class="{{ request()->routeIs('resume') ? 'active' : '' }}">Resume</a></li>
        <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a></li>
        <li><a href="{{ route('certificate') }}" class="{{ request()->routeIs('certificate') ? 'active' : '' }}">Certificate</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>
    

  </div>
</header>