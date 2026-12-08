<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ $firm['legal_name'] }} — home">
      <img src="{{ asset('assets/logo-mark.png') }}" alt="{{ $firm['short_name'] }} logo" width="80" height="42">
      <span class="brand-text"><strong>R.M. Amenya &amp; Co.</strong><span>Advocates</span></span>
    </a>
    <nav class="nav" aria-label="Main">
      <ul>
          <li><a href="{{ route('home') }}" @if(($nav ?? '') === 'home') aria-current="page" @endif>Home</a></li>
          <li><a href="{{ route('about') }}" @if(($nav ?? '') === 'about') aria-current="page" @endif>About Us</a></li>
          <li><a href="{{ route('team') }}" @if(($nav ?? '') === 'team') aria-current="page" @endif>The Team</a></li>
          <li><a href="{{ route('services') }}" @if(($nav ?? '') === 'services') aria-current="page" @endif>Our Services</a></li>
          <li><a href="{{ route('contact') }}" @if(($nav ?? '') === 'contact') aria-current="page" @endif>Contact Us</a></li>
      </ul>
    </nav>
    <a class="btn btn--primary header-cta" href="{{ route('contact') }}#book">Book a Consultation</a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav" aria-label="Open menu"><span></span></button>
  </div>
</header>
<nav class="mobile-nav" id="mobile-nav" aria-label="Mobile">
    <a class="m-link" href="{{ route('home') }}" @if(($nav ?? '') === 'home') aria-current="page" @endif>Home</a>
    <a class="m-link" href="{{ route('about') }}" @if(($nav ?? '') === 'about') aria-current="page" @endif>About Us</a>
    <a class="m-link" href="{{ route('team') }}" @if(($nav ?? '') === 'team') aria-current="page" @endif>The Team</a>
    <a class="m-link" href="{{ route('services') }}" @if(($nav ?? '') === 'services') aria-current="page" @endif>Our Services</a>
    <a class="m-link" href="{{ route('contact') }}" @if(($nav ?? '') === 'contact') aria-current="page" @endif>Contact Us</a>
    <a class="btn btn--primary" href="{{ route('contact') }}#book">Book a Consultation</a>
    <a class="btn btn--ghost" data-cfg-href="tel" href="tel:{{ $firm['phone_intl'] }}">@include('partials.icons', ['name' => 'phone'])<span>Call <span data-cfg="phone">{{ $firm['phone_display'] }}</span></span></a>
    <a class="btn btn--ghost" data-cfg-href="tel-office" href="tel:{{ $firm['phone_office_intl'] }}">@include('partials.icons', ['name' => 'phone'])<span>Call <span data-cfg="phone-office">{{ $firm['phone_office_display'] }}</span></span></a>
</nav>
