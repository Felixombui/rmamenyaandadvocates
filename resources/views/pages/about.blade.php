@extends('layouts.site')

@section('content')
  <section class="page-hero">
    <div class="container">
      @include('partials.crumbs')
      <span class="eyebrow">About us</span>
      <h1>Rooted in Africa and Beyond.</h1>
      <p>A founder-led law firm that puts clear advice and client care first.</p>
      <div class="page-hero__logo" aria-hidden="true"><img src="{{ asset('assets/logo-full.png') }}" alt="" width="420" height="240"></div>
    </div>
  </section>

  <section class="section">
    <div class="container split">
      <div data-reveal>
        <span class="eyebrow">Our story</span>
        <h2>One advocate, one standard of care.</h2>
        <p>R.M. Amenya &amp; Company Advocates was founded by Rodney Moindi Amenya, an Advocate of the High Court of Kenya. He holds an LL.B. (Second Class Honours, Upper Division) from the University of Embu and a Postgraduate Diploma in Law from the Kenya School of Law.</p>
        <p>The firm is based in Westlands, Nairobi. It was built around a straightforward promise: you will understand where you stand, what your options are and what happens next, and you will be able to reach the advocate handling your matter.</p>
        <p>The firm acts for individuals, businesses and institutions in civil litigation, arbitration, employment and labour relations, commercial disputes, debt recovery and tax disputes with KRA, offering strategic, practical advice tailored to each client's objectives.</p>
        <p>The name and the logo reflect the firm's outlook: grounded in Kenya and Africa, and ready to act for clients wherever their matter takes them.</p>
        <a class="btn btn--primary" href="{{ route('team') }}">Meet the team @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
      </div>
      <figure class="portrait" data-photo-slot data-reveal>
        <div class="portrait__fallback"><div class="plate"><img src="{{ asset('assets/logo-mark.png') }}" alt="R.M. Amenya & Company Advocates monogram" width="300" height="160" loading="lazy"></div></div>
        <img class="portrait__img" data-src="{{ asset('assets/portrait.jpg') }}" alt="Rodney Amenya, Advocate of the High Court of Kenya" width="900" height="912" hidden>
        <figcaption class="portrait__cap"><strong>Rodney Amenya</strong><span>Founding &amp; Managing Partner</span></figcaption>
      </figure>
    </div>
  </section>

  <section class="section section--mist">
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">Our approach</span>
        <h2>Principles we practise by</h2>
      </div>
      <div class="grid grid--3" style="margin-top:var(--s-6)">
        <article class="card" data-reveal><div class="icon">@include('partials.icons', ['name' => 'shield'])</div><h3>Integrity</h3><p>We give honest advice and say so plainly when a course of action is unlikely to help you.</p></article>
        <article class="card" data-reveal><div class="icon">@include('partials.icons', ['name' => 'eye'])</div><h3>Clarity</h3><p>Legal language is explained. You will always know your position, your options and the next step.</p></article>
        <article class="card" data-reveal><div class="icon">@include('partials.icons', ['name' => 'compass'])</div><h3>Discretion</h3><p>Your matter is handled in confidence and discussed only with the people who need to be involved.</p></article>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container split split--rev">
      <div class="card card--art" data-reveal style="padding:var(--s-7)">
        <span class="eyebrow">At a glance</span>
        <ul class="check-list" style="color:#dfe6f5">
          <li>@include('partials.icons', ['name' => 'check'])<span>Advocate of the High Court of Kenya</span></li>
          <li>@include('partials.icons', ['name' => 'check'])<span>LL.B., University of Embu</span></li>
          <li>@include('partials.icons', ['name' => 'check'])<span>Postgraduate Diploma in Law, Kenya School of Law</span></li>
          <li>@include('partials.icons', ['name' => 'check'])<span>Admitted to the Roll of Advocates: <span data-cfg="admitted">{{ $firm['admitted'] }}</span></span></li>
          <li>@include('partials.icons', ['name' => 'check'])<span>Based in <span data-cfg="address">{{ $firm['address'] }}</span></span></li>
          <li>@include('partials.icons', ['name' => 'check'])<span>Office hours: <span data-cfg="hours">{{ $firm['hours'] }}</span></span></li>
        </ul>
      </div>
      <div data-reveal>
        <span class="eyebrow">Working with us</span>
        <h2>What to expect.</h2>
        <p class="lede">A first conversation to understand your matter, an honest assessment, and a clear plan.</p>
        <p>We explain the likely steps and the costs before we act, keep you informed as the matter moves, and involve you in every decision. If we are not the right firm for your problem, we will tell you.</p>
        <a class="btn btn--ghost" href="{{ route('contact') }}#book">Book a consultation @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
      </div>
    </div>
  </section>

  @include('partials.cta')
@endsection
