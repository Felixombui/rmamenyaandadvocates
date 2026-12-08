@extends('layouts.site')

@section('content')
  <section class="page-hero">
    <div class="container">
      @include('partials.crumbs')
      <span class="eyebrow">The team</span>
      <h1>The people behind the firm.</h1>
      <p>You deal directly with the advocate responsible for your matter.</p>
      <div class="page-hero__logo" aria-hidden="true"><img src="{{ asset('assets/logo-full.png') }}" alt="" width="420" height="240"></div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">Our people</span>
        <h2>Meet the team</h2>
        <p class="lede">Select a profile to read the full biography.</p>
      </div>
      <div class="people-grid">
        @foreach($people as $member)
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
        @endforeach
      </div>
    </div>
  </section>

  <section class="section section--mist">
    <div class="container split">
      <figure class="portrait" data-photo-slot data-reveal>
        <div class="portrait__fallback"><div class="plate"><img src="{{ asset('assets/logo-mark.png') }}" alt="R.M. Amenya & Company Advocates monogram" width="300" height="160" loading="lazy"></div></div>
        <img class="portrait__img" data-src="{{ asset('assets/portrait.jpg') }}" alt="Rodney Amenya, Advocate of the High Court of Kenya" width="900" height="912" hidden>
        <figcaption class="portrait__cap"><strong>Rodney Amenya</strong><span>Founding &amp; Managing Partner</span></figcaption>
      </figure>
      <div data-reveal>
        <span class="eyebrow">Founding &amp; Managing Partner</span>
        <h2>Rodney Moindi Amenya</h2>
        <p class="lede">Advocate of the High Court of Kenya</p>
        <p>Rodney Moindi Amenya is an Advocate of the High Court of Kenya and the Founding and Managing Partner of R.M. Amenya &amp; Company Advocates. He is a versatile legal practitioner with experience in litigation, arbitration and alternative dispute resolution, employment and labour relations, commercial law, debt recovery, tax disputes and civil litigation, and is committed to strategic, practical and client-focused legal solutions tailored to each client's circumstances and objectives.</p>
        <p>He holds a Bachelor of Laws (LL.B.) from the University of Embu, Second Class Honours (Upper Division), and a Postgraduate Diploma in Law from the Kenya School of Law.</p>
        <p data-practice>Rodney represents individuals, businesses and institutional clients in contentious matters. He approaches each brief with a keen appreciation of the client's commercial interests, legal rights and wider objectives, building effective litigation strategies and exploring practical avenues for resolving disputes where appropriate.</p>
        <ul class="check-list">
          <li>@include('partials.icons', ['name' => 'check'])<span>Advocate of the High Court of Kenya</span></li>
          <li>@include('partials.icons', ['name' => 'check'])<span>LL.B. (Second Class Honours, Upper Division), University of Embu</span></li>
          <li>@include('partials.icons', ['name' => 'check'])<span>Postgraduate Diploma in Law, Kenya School of Law</span></li>
        </ul>
        <div class="btn-row">
          <a class="btn btn--primary" href="{{ route('person', 'rodney-moindi-amenya') }}">Full profile @include('partials.icons', ['name' => 'arrow', 'class' => 'arrow'])</a>
          <a class="btn btn--ghost" data-cfg-href="tel" href="tel:{{ $firm['phone_intl'] }}">@include('partials.icons', ['name' => 'phone'])<span>Call <span data-cfg="phone">{{ $firm['phone_display'] }}</span></span></a>
          <a class="btn btn--ghost" data-cfg-href="tel-office" href="tel:{{ $firm['phone_office_intl'] }}">@include('partials.icons', ['name' => 'phone'])<span>Call <span data-cfg="phone-office">{{ $firm['phone_office_display'] }}</span></span></a>
        </div>
      </div>
    </div>
  </section>

  <section class="section" data-practice>
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">Experience</span>
        <h2>Matters Rodney has been involved in</h2>
        <p class="lede">A selection of the contentious work he has handled for individuals, businesses and institutions.</p>
      </div>
      <div class="grid grid--3" style="margin-top:var(--s-6)">
        @foreach($people['rodney-moindi-amenya']['matters'] as $matter)
          <article class="card card--art" data-reveal>
            <h3>{{ $matter['title'] }}</h3>
            <p>{{ $matter['text'] }}</p>
          </article>
        @endforeach
      </div>
      <p class="center" data-reveal style="margin-top:var(--s-6)">Rodney is committed to building lasting client relationships founded on integrity, diligence and clear communication, with a vision that is <em>Rooted in Africa &amp; Beyond</em>.</p>
    </div>
  </section>

  <section class="section section--mist">
    <div class="container">
      <div class="center" data-reveal>
        <span class="eyebrow">Growing together</span>
        <h2>Join the firm</h2>
        <p class="lede">We welcome enquiries from advocates, pupils and law students who share our standards of care and clarity.</p>
      </div>
      <div class="grid grid--3" style="margin-top:var(--s-6)">
        <article class="card" data-reveal><div class="icon">@include('partials.icons', ['name' => 'people'])</div><h3>Associates</h3><p>Advocates interested in joining a founder-led practice are welcome to introduce themselves.</p></article>
        <article class="card" data-reveal><div class="icon">@include('partials.icons', ['name' => 'book'])</div><h3>Pupillage</h3><p>Pupils looking for a placement can send a short letter and CV by WhatsApp or email.</p></article>
        <article class="card" data-reveal><div class="icon">@include('partials.icons', ['name' => 'badge'])</div><h3>Internships</h3><p>Law students can enquire about short placements and learning opportunities.</p></article>
      </div>
      <div class="btn-row" style="justify-content:center;margin-top:var(--s-6)">
        <a class="btn btn--primary" data-cfg-href="wa" href="https://wa.me/{{ $firm['whatsapp'] }}" target="_blank" rel="noopener">@include('partials.icons', ['name' => 'wa'])<span>Introduce yourself</span></a>
      </div>
    </div>
  </section>

  @include('partials.cta')
@endsection
