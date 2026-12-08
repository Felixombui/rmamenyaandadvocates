@extends('layouts.site')

@section('content')
  <section class="page-hero">
    <div class="container">
      @include('partials.crumbs')
      <h1>Privacy Notice</h1>
      <p>How we handle personal data collected through this website.</p>
      <div class="page-hero__logo" aria-hidden="true"><img src="{{ asset('assets/logo-full.png') }}" alt="" width="420" height="240"></div>
    </div>
  </section>
  <section class="section">
    <div class="container prose">
      <div class="draft-banner"><strong>Draft for the firm's review.</strong> This notice is a starting point written for the Data Protection Act, 2019 (Kenya). The advocate should read it, correct it and confirm whether the firm must register with the Office of the Data Protection Commissioner before it goes live.</div>
      <h2>Who we are</h2>
      <p>{{ $firm['legal_name'] }}, based in {{ $firm['address'] }} ("the firm", "we"), is the data controller for personal data collected through this website. Contact: <span data-cfg="phone">{{ $firm['phone_display'] }}</span> or office <span data-cfg="phone-office">{{ $firm['phone_office_display'] }}</span>. Website: rmamenyaandcoadvocates.com.</p>
      <h2>What we collect</h2>
      <ul>
        <li>Details you give in the enquiry form: name, phone number, email address (optional), the topic of your matter and your message.</li>
        <li>If you contact us by WhatsApp or phone, the details you choose to share.</li>
        <li>Basic technical data your browser sends to the website host, such as IP address and pages visited, for security and reliability.</li>
      </ul>
      <h2>Why we use it</h2>
      <p>We use your details to respond to your enquiry, to arrange a consultation and, if you instruct us, to act for you. We do not sell your data and we do not use it for unrelated marketing.</p>
      <h2>Confidentiality</h2>
      <p>Please do not send confidential or sensitive details through the website form. Share them with us during a consultation. Sending an enquiry does not create an advocate–client relationship.</p>
      <h2>Who we share it with</h2>
      <p>Only with service providers who help us run the website, enquiry handling or communication tools, and where the law requires. Where an enquiry is sent through WhatsApp, WhatsApp's own privacy terms apply to that message.</p>
      <h2>How long we keep it</h2>
      <p>We keep enquiry details only as long as needed to deal with your enquiry and for any period the law or the rules of the profession require.</p>
      <h2>Your rights</h2>
      <p>You may ask to see the personal data we hold about you, to correct it, to have it deleted where the law allows, or to object to how we use it. You may also complain to the Office of the Data Protection Commissioner of Kenya.</p>
      <h2>Cookies</h2>
      <p>This website does not use advertising cookies. If analytics tools are added later, this notice and a cookie choice will be updated first.</p>
      <p class="note">Last updated: <span data-year>{{ date('Y') }}</span>.</p>
    </div>
  </section>
@endsection
