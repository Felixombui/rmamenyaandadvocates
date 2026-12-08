@extends('layouts.site')

@section('content')
  <section class="page-hero">
    <div class="container">
      @include('partials.crumbs')
      <span class="eyebrow">Practice area</span>
      <h1>{{ $service['title'] }}</h1>
      <p>{{ $service['short'] }}</p>
      <div class="page-hero__logo" aria-hidden="true"><img src="{{ asset('assets/logo-full.png') }}" alt="" width="420" height="240"></div>
    </div>
  </section>

  <section class="section">
    <div class="container split">
      <div data-reveal>
        <div class="icon" style="width:60px;height:60px;border-radius:18px;display:grid;place-items:center;background:linear-gradient(135deg,rgba(240,213,138,.55),rgba(224,182,79,.2));color:var(--navy-900);margin-bottom:var(--s-5)">@include('partials.icons', ['name' => $service['icon']])</div>
        <h2>How we can help</h2>
        <p class="lede">{{ $service['lede'] }}</p>
        <p>R.M. Amenya &amp; Company Advocates advises from Westlands, Nairobi. You deal directly with the advocate responsible for your matter. We explain your options, the likely steps and the costs in plain language before we act.</p>
        <a class="btn btn--primary" href="{{ route('contact', ['topic' => $service['title']]) }}#book">Discuss this matter @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
      </div>
      <div class="card card--art" data-reveal>
        <h3>This can include</h3>
        <ul class="check-list" style="margin-bottom:0">
          @foreach($service['includes'] as $item)
            <li>@include('partials.icons', ['name' => 'check'])<span>{{ $item }}</span></li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>

  <section class="section section--mist">
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">Other practice areas</span>
        <h2>Related services</h2>
      </div>
      <div class="related-grid">
        @foreach($services as $s)
          @if($s['slug'] !== $service['slug'])
            <a class="card" href="{{ route('service', $s['slug']) }}" data-reveal>
              <div class="icon">@include('partials.icons', ['name' => $s['icon']])</div>
              <h3>{{ $s['title'] }}</h3>
              <p>{{ $s['short'] }}</p>
            </a>
          @endif
        @endforeach
      </div>
    </div>
  </section>

  @include('partials.cta')
@endsection
