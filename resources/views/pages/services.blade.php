@extends('layouts.site')

@section('content')
  <section class="page-hero">
    <div class="container">
      @include('partials.crumbs')
      <span class="eyebrow">Our services</span>
      <h1>Legal help, explained plainly.</h1>
      <p>Focused areas of practice, each handled with care and clear communication.</p>
      <div class="page-hero__logo" aria-hidden="true"><img src="{{ asset('assets/logo-full.png') }}" alt="" width="420" height="240"></div>
    </div>
  </section>

  <section class="section">
    <div class="container prose center">
      <h2>Speak to us about your matter.</h2>
      <p class="lede">The firm advises clients from Westlands, Nairobi. Call or WhatsApp <span data-cfg="phone">{{ $firm['phone_display'] }}</span> or call the office on <span data-cfg="phone-office">{{ $firm['phone_office_display'] }}</span> during office hours to discuss how we can help.</p>
      <div class="btn-row"><a class="btn btn--primary" href="{{ route('contact') }}#book">Book a Consultation @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a></div>
    </div>
  </section>

  <section class="section section--mist" data-practice>
    <div class="container">
      <div class="service-list">
        @foreach($services as $s)
          <a class="service-row" href="{{ route('service', $s['slug']) }}" data-reveal>
            <div class="icon">@include('partials.icons', ['name' => $s['icon']])</div>
            <div>
              <h3>{{ $s['title'] }}</h3>
              <p>{{ $s['short'] }}</p>
            </div>
            <span class="more">Learn more @include('partials.icons', ['name' => 'arrow'])</span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  @foreach($services as $s)
  <section class="section {{ $loop->odd ? '' : 'section--mist' }}" id="{{ $s['id'] }}" data-practice>
    <div class="container split {{ $loop->even ? 'split--rev' : '' }}">
      <div data-reveal>
        <div class="icon" style="width:60px;height:60px;border-radius:18px;display:grid;place-items:center;background:linear-gradient(135deg,rgba(240,213,138,.55),rgba(224,182,79,.2));color:var(--navy-900);margin-bottom:var(--s-5)">@include('partials.icons', ['name' => $s['icon']])</div>
        <span class="eyebrow">Practice area</span>
        <h2>{{ $s['title'] }}</h2>
        <p class="lede">{{ $s['lede'] }}</p>
        <a class="btn btn--primary" href="{{ route('contact', ['topic' => $s['title']]) }}#book">Discuss this matter @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
      </div>
      <div class="card {{ $s['card'] === 'art' ? 'card--art' : '' }}" data-reveal>
        <h3>This can include</h3>
        <ul class="check-list" style="margin-bottom:0">
          @foreach($s['includes'] as $item)
            <li>@include('partials.icons', ['name' => 'check'])<span>{{ $item }}</span></li>
          @endforeach
        </ul>
        <p style="margin-top:var(--s-4)"><a class="more" href="{{ route('service', $s['slug']) }}">Open dedicated page @include('partials.icons', ['name' => 'arrow'])</a></p>
      </div>
    </div>
  </section>
  @endforeach

  <section class="section">
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">Questions</span>
        <h2>Common questions</h2>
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

  @include('partials.cta', ['ctaTitle' => 'Not sure where your matter fits?', 'ctaText' => 'Tell us what has happened. We will tell you honestly whether we can help and what the sensible next step is.'])
@endsection
