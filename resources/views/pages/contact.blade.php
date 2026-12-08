@extends('layouts.site')

@section('content')
  <section class="page-hero">
    <div class="container">
      @include('partials.crumbs')
      <span class="eyebrow">Contact us</span>
      <h1>Let's talk about your matter.</h1>
      <p>Call, WhatsApp or send an enquiry. We respond during office hours.</p>
      <div class="page-hero__logo" aria-hidden="true"><img src="{{ asset('assets/logo-full.png') }}" alt="" width="420" height="240"></div>
    </div>
  </section>

  <section class="section" id="book">
    <div class="container contact-grid">
      <div data-reveal>
        <span class="eyebrow">Get in touch</span>
        <h2>We are here Monday to Friday.</h2>
        <div class="person-card" data-photo-only hidden>
          <img data-src="{{ asset('assets/portrait-face.jpg') }}" alt="Rodney Amenya, Advocate of the High Court of Kenya" width="72" height="72">
          <div><strong>Rodney Amenya</strong><span>Founding &amp; Managing Partner · Advocate of the High Court of Kenya</span></div>
        </div>
        <div class="info-list" style="margin-top:var(--s-5)">
          <a class="info-item" data-cfg-href="tel" href="tel:{{ $firm['phone_intl'] }}"><div class="icon">@include('partials.icons', ['name' => 'phone'])</div><div><small>Call / WhatsApp</small><strong data-cfg="phone">{{ $firm['phone_display'] }}</strong><span>Tap to call</span></div></a>
          <a class="info-item" data-cfg-href="tel-office" href="tel:{{ $firm['phone_office_intl'] }}"><div class="icon">@include('partials.icons', ['name' => 'phone'])</div><div><small>Office</small><strong data-cfg="phone-office">{{ $firm['phone_office_display'] }}</strong><span>Tap to call {{ $firm['phone_office_raw'] }}</span></div></a>
          <a class="info-item" data-cfg-href="wa" href="https://wa.me/{{ $firm['whatsapp'] }}" target="_blank" rel="noopener"><div class="icon">@include('partials.icons', ['name' => 'wa'])</div><div><small>WhatsApp</small><strong data-cfg="phone">{{ $firm['phone_display'] }}</strong><span>Message us directly</span></div></a>
          <a class="info-item" data-needs-email hidden data-cfg-href="mail" href="#"><div class="icon">@include('partials.icons', ['name' => 'mail'])</div><div><small>Email</small><strong data-cfg="email"></strong></div></a>
          <div class="info-item"><div class="icon">@include('partials.icons', ['name' => 'pin'])</div><div><small>Office</small><strong data-cfg="address">{{ $firm['address'] }}</strong></div></div>
          <div class="info-item"><div class="icon">@include('partials.icons', ['name' => 'clock'])</div><div><small>Office hours</small><strong data-cfg="hours">{{ $firm['hours'] }}</strong><span>Closed on weekends and public holidays</span></div></div>
        </div>
      </div>

      <div class="form-card" data-reveal>
        <h2>Book a consultation</h2>
        <p class="note">Tell us briefly what you need. Please do not include confidential details here. Share those in the consultation.</p>
        <form data-contact-form method="post" action="{{ route('contact') }}" novalidate>
          @csrf
          <div class="hp" aria-hidden="true"><label>Leave this empty <input type="text" name="_honey" tabindex="-1" autocomplete="off"></label></div>
          <div class="form-row">
            <div class="field"><label for="name">Full name</label><input id="name" name="name" type="text" autocomplete="name" required aria-describedby="name-err"><span class="err" id="name-err">Please enter your name.</span></div>
            <div class="field"><label for="phone">Phone / WhatsApp</label><input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required aria-describedby="phone-err"><span class="err" id="phone-err">Please enter a phone number.</span></div>
          </div>
          <div class="field"><label for="email">Email <span class="opt">(optional)</span></label><input id="email" name="email" type="email" autocomplete="email" aria-describedby="email-err"><span class="err" id="email-err">Please enter a valid email address.</span></div>
          <div class="field"><label for="matter">What is your matter about?</label>
            <select id="matter" name="matter" required aria-describedby="matter-err">
              <option value="">Select one</option>
              @foreach(config('content.matter_options') as $option)
                <option value="{{ $option }}" @selected(($topic ?? '') === $option)>{{ $option }}</option>
              @endforeach
            </select><span class="err" id="matter-err">Please choose a topic.</span></div>
          <div class="field"><label for="message">Short message</label><textarea id="message" name="message" required aria-describedby="message-err"></textarea><span class="err" id="message-err">Please tell us briefly how we can help.</span></div>
          <div class="check"><input id="consent" name="consent" type="checkbox" required aria-describedby="consent-err"><label for="consent">I agree that the firm may use these details to respond to my enquiry, as set out in the <a href="{{ route('privacy') }}">Privacy Notice</a>.</label></div>
          <span class="err" id="consent-err" style="display:none"></span>
          <button class="btn btn--primary" type="submit" data-submit style="width:100%">@include('partials.icons', ['name' => 'chat'])<span>Send enquiry</span></button>
          <div class="form-status" data-form-status role="status" aria-live="polite"></div>
        </form>
      </div>
    </div>
  </section>

  <section class="section section--mist">
    <div class="container">
      <div class="center" data-reveal><span class="eyebrow">Find us</span><h2>Our location</h2></div>
      <div class="map-frame" data-reveal style="margin-top:var(--s-6)">
        <a href="{{ $firm['map_url'] }}" target="_blank" rel="noopener" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;width:100%;height:100%;min-height:260px;text-decoration:none;color:#0a2150;text-align:center;padding:24px">
          <strong style="font-size:1.4rem">Unit F2, Divyam Office Suites</strong>
          <span>Cedar Road, off Lantana Road, Westlands, Nairobi</span>
          <span class="btn btn--primary">Open in Google Maps</span>
        </a>
      </div>
    </div>
  </section>
@endsection
