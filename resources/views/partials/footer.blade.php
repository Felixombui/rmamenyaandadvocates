<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="plate"><img src="{{ asset('assets/logo-full.png') }}" alt="{{ $firm['legal_name'] }}" width="150" height="54" loading="lazy"></div>
        <p>Rooted in Africa and Beyond. A founder-led law firm serving clients from Westlands, Nairobi.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('about') }}">About Us</a></li>
          <li><a href="{{ route('team') }}">The Team</a></li>
          <li><a href="{{ route('services') }}">Our Services</a></li>
          <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
      </div>
      <div data-practice>
        <h4>Practice areas</h4>
        <ul>
          @foreach(config('content.footer_services') as $slug)
            @php $s = config("content.services.$slug"); @endphp
            <li><a href="{{ route('service', $s['slug']) }}">{{ $s['nav'] }}</a></li>
          @endforeach
          <li><a href="{{ route('services') }}">All practice areas</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul class="footer-contact">
          <li>@include('partials.icons', ['name' => 'pin'])<span data-cfg="address">{{ $firm['address'] }}</span></li>
          <li>@include('partials.icons', ['name' => 'phone'])<a data-cfg-href="tel" href="tel:{{ $firm['phone_intl'] }}"><span data-cfg="phone">{{ $firm['phone_display'] }}</span></a></li>
          <li>@include('partials.icons', ['name' => 'phone'])<a data-cfg-href="tel-office" href="tel:{{ $firm['phone_office_intl'] }}"><span data-cfg="phone-office">{{ $firm['phone_office_display'] }}</span></a></li>
          <li data-needs-email hidden>@include('partials.icons', ['name' => 'mail'])<a data-cfg-href="mail" href="#"><span data-cfg="email"></span></a></li>
          <li>@include('partials.icons', ['name' => 'clock'])<span data-cfg="hours">{{ $firm['hours'] }}</span></li>
        </ul>
      </div>
    </div>
    <div class="footer-legal">
      <p>The information on this website is general and is not legal advice. Contacting the firm, including through this site, does not create an advocate–client relationship until the firm confirms that it has accepted instructions. Please do not send confidential details through the website.</p>
      <div class="footer-bottom">
        <span>© <span data-year>{{ date('Y') }}</span> {{ $firm['legal_name'] }}. All rights reserved.</span>
        <span><a href="{{ route('privacy') }}">Privacy Notice</a> · <a href="{{ route('terms') }}">Terms &amp; Disclaimer</a></span>
      </div>
    </div>
  </div>
</footer>
