@extends('layouts.site')

@section('content')
  <section class="page-hero">
    <div class="container">
      @include('partials.crumbs')
      <span class="eyebrow">{{ $person['role'] }}</span>
      <h1>{{ $person['name'] }}</h1>
      <p>{{ $person['credential'] }}</p>
      <div class="page-hero__logo" aria-hidden="true"><img src="{{ asset('assets/logo-full.png') }}" alt="" width="420" height="240"></div>
    </div>
  </section>

  <section class="section">
    <div class="container split bio-layout">
      <figure class="portrait" data-photo-slot data-reveal>
        <div class="portrait__fallback"><div class="plate"><img src="{{ asset('assets/logo-mark.png') }}" alt="R.M. Amenya & Company Advocates monogram" width="300" height="160" loading="lazy"></div></div>
        <img class="portrait__img" data-src="{{ asset($person['photo']) }}" alt="{{ $person['alt'] }}" width="900" height="1125" hidden>
        <figcaption class="portrait__cap"><strong>{{ $person['short_name'] }}</strong><span>{{ $person['role'] }}</span></figcaption>
      </figure>
      <div class="bio-prose" data-reveal>
        @foreach($person['paragraphs'] as $paragraph)
          <p @if($loop->first) class="lede" @endif>{{ $paragraph }}</p>
        @endforeach
        <ul class="check-list bio-meta">
          @foreach($person['education'] as $item)
            <li>@include('partials.icons', ['name' => 'check'])<span>{{ $item }}</span></li>
          @endforeach
        </ul>
        <div class="btn-row">
          <a class="btn btn--primary" href="{{ route('contact') }}#book">Book a consultation @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
          <a class="btn btn--ghost" href="{{ route('team') }}">Back to the team</a>
        </div>
      </div>
    </div>
  </section>

  @if(!empty($person['matters']))
  <section class="section section--mist" data-practice>
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">Experience</span>
        <h2>Matters {{ explode(' ', $person['short_name'])[0] }} has been involved in</h2>
      </div>
      <div class="grid grid--3" style="margin-top:var(--s-6)">
        @foreach($person['matters'] as $matter)
          <article class="card card--art" data-reveal>
            <h3>{{ $matter['title'] }}</h3>
            <p>{{ $matter['text'] }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <section class="section">
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">The team</span>
        <h2>Also at the firm</h2>
      </div>
      <div class="people-grid">
        @foreach($people as $member)
          @if($member['slug'] !== $person['slug'])
            <a class="person-tile" href="{{ route('person', $member['slug']) }}" data-reveal>
              <figure class="person-tile__photo">
                <img src="{{ asset($member['photo']) }}" alt="{{ $member['alt'] }}" width="640" height="800" loading="lazy">
              </figure>
              <div class="person-tile__body">
                <h3>{{ $member['name'] }}</h3>
                <span class="person-tile__role">{{ $member['role'] }}</span>
                <p>{{ $member['excerpt'] }}</p>
                <span class="more">View profile @include('partials.icons', ['name' => 'arrow'])</span>
              </div>
            </a>
          @endif
        @endforeach
      </div>
    </div>
  </section>

  @include('partials.cta')
@endsection
