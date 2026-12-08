@extends('layouts.site')

@section('content')
  <section class="page-hero">
    <div class="container">
      @include('partials.crumbs')
      <h1>Terms &amp; Disclaimer</h1>
      <p>Please read these notes about how to use this website.</p>
      <div class="page-hero__logo" aria-hidden="true"><img src="{{ asset('assets/logo-full.png') }}" alt="" width="420" height="240"></div>
    </div>
  </section>
  <section class="section">
    <div class="container prose">
      <div class="draft-banner"><strong>Draft for the firm's review.</strong> The advocate should confirm this wording suits the firm before it goes live.</div>
      <h2>General information only</h2>
      <p>The content of this website is general information about the firm and its services. It is not legal advice and should not be relied on as such. Your situation will depend on its own facts, so please speak to an advocate.</p>
      <h2>No advocate–client relationship</h2>
      <p>Visiting this website, sending an enquiry or contacting the firm through any channel does not create an advocate–client relationship. That relationship begins only when the firm confirms that it has accepted your instructions.</p>
      <h2>Advertising rules</h2>
      <p>This website is intended to comply with the Advocates (Marketing and Advertising) Rules, 2014. It does not name clients, promise outcomes or compare the firm with other advocates.</p>
      <h2>Accuracy</h2>
      <p>We try to keep this site accurate and current but give no guarantee that it is complete. The law changes, so please confirm the position with an advocate.</p>
      <h2>Links and third parties</h2>
      <p>Links to other websites, maps and messaging services are provided for convenience. We are not responsible for their content or privacy practices.</p>
      <h2>Intellectual property</h2>
      <p>The firm's name, logo and the content of this website belong to the firm. Please do not copy or reuse them without permission.</p>
      <h2>Contact</h2>
      <p>Questions about these terms can be sent to us on <span data-cfg="phone">{{ $firm['phone_display'] }}</span> or the office line <span data-cfg="phone-office">{{ $firm['phone_office_display'] }}</span>.</p>
    </div>
  </section>
@endsection
