@extends('layouts.site')

@section('content')
  <section class="hero hero--bg">
    <video class="hero-video" autoplay muted loop playsinline preload="auto" poster="{{ asset('assets/hero-poster.jpg') }}" aria-hidden="true" tabindex="-1">
      <source src="{{ asset('assets/hero-video.mp4') }}" type="video/mp4">
    </video>
    <div class="hero-scrim" aria-hidden="true"></div>
    <div class="container hero-inner">
      <span class="eyebrow">Advocates of the High Court of Kenya · Westlands, Nairobi</span>
      <h1>Your Legal Matters, <em>Our Priority.</em></h1>
      <p class="lede">R.M. Amenya &amp; Company Advocates is a founder-led Nairobi law firm. We listen first, explain your position clearly and act with care on civil litigation, arbitration, employment, commercial, debt recovery and tax matters.</p>
      <div class="btn-row" style="justify-content:center">
        <a class="btn btn--gold" href="{{ route('contact') }}#book">Book a Consultation @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
        <a class="btn btn--ghost-light" data-cfg-href="tel" href="tel:{{ $firm['phone_intl'] }}">@include('partials.icons', ['name' => 'phone'])<span>Call <span data-cfg="phone">{{ $firm['phone_display'] }}</span></span></a>
      </div>
    </div>
  </section>

  <div class="container facts-wrap">
    <div class="facts" data-reveal>
      <div>@include('partials.icons', ['name' => 'badge'])<p><small>Admitted to the Roll</small><strong data-cfg="admitted">{{ $firm['admitted'] }}</strong></p></div>
      <div>@include('partials.icons', ['name' => 'pin'])<p><small>Our office</small><strong data-cfg="address">{{ $firm['address'] }}</strong></p></div>
      <div>@include('partials.icons', ['name' => 'clock'])<p><small>Office hours</small><strong data-cfg="hours">{{ $firm['hours'] }}</strong></p></div>
      <div>@include('partials.icons', ['name' => 'chat'])<p><small>Call or WhatsApp</small><strong data-cfg="phone">{{ $firm['phone_display'] }}</strong></p></div>
      <div>@include('partials.icons', ['name' => 'phone'])<p><small>Office</small><strong data-cfg="phone-office">{{ $firm['phone_office_display'] }}</strong></p></div>
    </div>
  </div>

  <section class="section">
    <div class="container split">
      <div data-reveal>
        <span class="eyebrow">About the firm</span>
        <h2>A founder-led firm, rooted in Africa and beyond.</h2>
        <p class="lede">R.M. Amenya &amp; Company Advocates was founded by Rodney Amenya, an Advocate of the High Court of Kenya. He holds an LL.B. from the University of Embu and a Postgraduate Diploma in Law from the Kenya School of Law.</p>
        <p>The firm rests on a simple idea: every client deserves to understand their legal position and to be kept informed at every stage. You deal directly with the advocate responsible for your matter.</p>
        <ul class="check-list">
          <li>@include('partials.icons', ['name' => 'check'])<span>Plain-language advice, without unnecessary jargon</span></li>
          <li>@include('partials.icons', ['name' => 'check'])<span>Your matter handled in confidence</span></li>
          <li>@include('partials.icons', ['name' => 'check'])<span>Easy to reach by phone and WhatsApp during office hours</span></li>
        </ul>
        <a class="btn btn--ghost" href="{{ route('about') }}">About the firm @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
      </div>
      <figure class="portrait" data-photo-slot data-reveal>
        <div class="portrait__fallback"><div class="plate"><img src="{{ asset('assets/logo-mark.png') }}" alt="R.M. Amenya & Company Advocates monogram" width="300" height="160" loading="lazy"></div></div>
        <img class="portrait__img" data-src="{{ asset('assets/portrait.jpg') }}" alt="Rodney Amenya, Advocate of the High Court of Kenya" width="900" height="912" hidden>
        <figcaption class="portrait__cap"><strong>Rodney Amenya</strong><span>Founding &amp; Managing Partner</span></figcaption>
      </figure>
    </div>
  </section>

  <section class="section section--mist" data-practice>
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">Our services</span>
        <h2>How we can help</h2>
        <p class="lede">Focused areas of practice, explained plainly, so you know where to start.</p>
      </div>
      <div class="grid grid--4" style="margin-top:var(--s-7)">
        @foreach(config('content.home_services') as $i => $slug)
          @php $s = $services[$slug]; @endphp
          <article class="card {{ $i === 0 ? 'card--art' : '' }}" data-reveal>
            <div class="icon">@include('partials.icons', ['name' => $s['icon']])</div>
            <h3>{{ $s['title'] }}</h3>
            <p>{{ $s['short'] }}</p>
            <a class="more" href="{{ route('service', $s['slug']) }}">Learn more @include('partials.icons', ['name' => 'arrow'])</a>
          </article>
        @endforeach
      </div>
      <div class="btn-row" style="justify-content:center;margin-top:var(--s-6)">
        <a class="btn btn--ghost" href="{{ route('services') }}">See all practice areas @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
      </div>
    </div>
  </section>

  <section class="section section--navy">
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">How we work</span>
        <h2>From first call to final step</h2>
        <p class="lede" style="color:#b9c6e4">A clear process, so you always know what happens next.</p>
      </div>
      <div class="steps" style="margin-top:var(--s-7)">
        <div class="step" data-reveal><h3>Consultation</h3><p>We listen to the facts, your goals and any deadlines.</p></div>
        <div class="step" data-reveal><h3>Assessment</h3><p>We explain your options, the likely steps and the costs, in plain language.</p></div>
        <div class="step" data-reveal><h3>Action</h3><p>With your instructions, we prepare, file and represent you.</p></div>
        <div class="step" data-reveal><h3>Updates</h3><p>You are kept informed at every stage, and every decision stays yours.</p></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">What we stand for</span>
        <h2>The way we practise</h2>
      </div>
      <div class="grid grid--4" style="margin-top:var(--s-6)">
        <div class="value" data-reveal>@include('partials.icons', ['name' => 'shield'])<h4>Integrity</h4><p>Honest advice, even when it is not what you hope to hear.</p></div>
        <div class="value" data-reveal>@include('partials.icons', ['name' => 'eye'])<h4>Clarity</h4><p>Your position and your options, explained in words you can use.</p></div>
        <div class="value" data-reveal>@include('partials.icons', ['name' => 'phone'])<h4>Accessibility</h4><p>Reach us by phone or WhatsApp, Mon – Fri, 8am – 5pm.</p></div>
        <div class="value" data-reveal>@include('partials.icons', ['name' => 'compass'])<h4>Discretion</h4><p>What you share with us is handled in confidence.</p></div>
      </div>
    </div>
  </section>

  <section class="section section--mist">
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">Questions</span>
        <h2>Before you get in touch</h2>
      </div>
      <div style="margin-top:var(--s-6)">
        <div class="faq" data-reveal>
          @foreach($faqs as $faq)
            <details @if($loop->last) data-practice @endif>
              <summary>{{ $faq['q'] }}</summary>
              <div class="answer">
                @if($loop->first)
                  <p>Call or WhatsApp <a data-cfg-href="tel" href="tel:{{ $firm['phone_intl'] }}"><span data-cfg="phone">{{ $firm['phone_display'] }}</span></a>, call the office on <a data-cfg-href="tel-office" href="tel:{{ $firm['phone_office_intl'] }}"><span data-cfg="phone-office">{{ $firm['phone_office_display'] }}</span></a>, or use the form on the <a href="{{ route('contact') }}#book">Contact page</a>. We confirm a time during office hours (Mon – Fri, 8am – 5pm).</p>
                @else
                  <p>{{ $faq['a'] }}</p>
                @endif
              </div>
            </details>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container split">
      <div data-reveal>
        <span class="eyebrow">Visit us</span>
        <h2>Find us in Westlands, Nairobi.</h2>
        <div class="info-list">
          <div class="info-item"><div class="icon">@include('partials.icons', ['name' => 'pin'])</div><div><small>Office</small><strong data-cfg="address">{{ $firm['address'] }}</strong></div></div>
          <div class="info-item"><div class="icon">@include('partials.icons', ['name' => 'clock'])</div><div><small>Office hours</small><strong data-cfg="hours">{{ $firm['hours'] }}</strong></div></div>
          <a class="info-item" data-cfg-href="tel" href="tel:{{ $firm['phone_intl'] }}"><div class="icon">@include('partials.icons', ['name' => 'phone'])</div><div><small>Call or WhatsApp</small><strong data-cfg="phone">{{ $firm['phone_display'] }}</strong></div></a>
          <a class="info-item" data-cfg-href="tel-office" href="tel:{{ $firm['phone_office_intl'] }}"><div class="icon">@include('partials.icons', ['name' => 'phone'])</div><div><small>Office</small><strong data-cfg="phone-office">{{ $firm['phone_office_display'] }}</strong></div></a>
        </div>
      </div>
      <div class="map-frame" data-reveal>
        <a href="{{ $firm['map_url'] }}" target="_blank" rel="noopener" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;width:100%;height:100%;min-height:260px;text-decoration:none;color:#0a2150;text-align:center;padding:24px">
          <strong style="font-size:1.4rem">Unit F2, Divyam Office Suites</strong>
          <span>Cedar Road, off Lantana Road, Westlands, Nairobi</span>
          <span class="btn btn--primary">Open in Google Maps</span>
        </a>
      </div>
    </div>
  </section>

  @include('partials.cta')
@endsection
